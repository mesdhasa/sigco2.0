<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Historique des modifications (table sigco_historique) : qui, quand, quel champ,
 * ancienne et nouvelle valeur. Complete les colonnes cree_* / modif_* des documents,
 * qui ne gardent que le createur et le DERNIER modificateur.
 *
 * Utilisation dans un modele : l'ecriture est passee dans une fonction ; les lignes
 * concernees sont lues avant et apres, et seules les vraies differences sont notees.
 *
 *   return $this->historique->suivre('awbl', 'id_awbl', $id, function () use ($id, $data) {
 *       return $this->db->where('id_awbl', $id)->update('awbl', $data);
 *   });
 *
 * L'ecriture et son historique sont dans la meme transaction.
 */
class Historique
{
	const LOT = 500;

	/** table => cle primaire, colonne de reference affichee, type de document */
	private $tables = array(
		'awbl'              => array('pk' => 'id_awbl',      'ref' => 'awb_number',   'type' => 'awb_export'),
		'tbl_other_charges' => array('pk' => 'id',           'ref' => 'id_other',     'type' => 'awb_export', 'prefixe' => 'other charges'),
		'manifeste'         => array('pk' => 'id_manifeste', 'ref' => 'flight',       'type' => 'manifeste'),
		'warehouse'         => array('pk' => 'id_warehouse', 'ref' => 'no_warehouse', 'type' => 'warehouse'),
		'warehouse_colis'   => array('pk' => 'id_wc',        'ref' => 'id_warehouse', 'type' => 'warehouse', 'prefixe' => 'colis'),
		'segment'           => array('pk' => 'id',           'ref' => 'custum',       'type' => 'vol_import'),
		'buil'              => array('pk' => 'id',           'ref' => 'awbl',         'type' => 'awb_import'),
		'degroupage'        => array('pk' => 'iddeg',        'ref' => 'idbuil',       'type' => 'awb_import', 'prefixe' => 'degroupage'),
		'tbl_facture'       => array('pk' => 'idtx',         'ref' => 'awbl',         'type' => 'facture'),
		'entreprise'        => array('pk' => 'identreprise', 'ref' => 'uadmin',       'type' => 'utilisateur'),
	);

	/** Colonnes techniques : leur changement n'est pas une modification du document. */
	private $ignorees = array('modif_par_id', 'modif_par_nom', 'modif_le', 'token', 'datelimitetoken', 'typetoken', 'logo');

	/** Colonnes dont la valeur ne doit jamais etre recopiee. */
	private $secretes = array('mpasse', 'key_admin_connect');

	private $CI;
	private $disponible = NULL;

	public function __construct()
	{
		$this->CI =& get_instance();
	}

	/**
	 * FALSE si la migration 2026-12-23 n'est pas appliquee. L'activite n'est pas bloquee,
	 * mais le manque est journalise et signale sur la page Tracabilite.
	 */
	public function disponible()
	{
		if ($this->disponible === NULL)
		{
			$this->disponible = $this->CI->db->table_exists('sigco_historique');
			if ( ! $this->disponible)
			{
				log_message('error', 'SIGCO : table sigco_historique absente, historique non enregistre (appliquer application/sql/2026-12-23_corrections_tests.sql).');
			}
		}
		return $this->disponible;
	}

	/**
	 * Execute une ecriture et note ce qu'elle a change.
	 *
	 * @param string       $table     table suivie
	 * @param string       $colonne   colonne qui designe les lignes touchees
	 * @param mixed        $valeurs   valeur ou liste de valeurs de cette colonne
	 * @param callable     $ecriture  fait l'ecriture ; sa valeur de retour est renvoyee
	 */
	public function suivre($table, $colonne, $valeurs, $ecriture)
	{
		if ( ! $this->disponible())
		{
			// meme garantie sans historique : tout est ecrit, ou rien
			$this->CI->db->trans_start();
			$resultat = $ecriture();
			$this->CI->db->trans_complete();
			return $this->CI->db->trans_status() ? $resultat : FALSE;
		}
		$pk = $this->tables[$table]['pk'];
		$valeurs = array_values(array_unique(array_map('strval', (array) $valeurs)));

		$this->CI->db->trans_start();
		$avant = $this->_lignes($table, $colonne, $valeurs);
		$resultat = $ecriture();
		$apres = $this->_lignes($table, $pk, array_map('strval', array_keys($avant)));
		// lignes ajoutees par l'ecriture (creation)
		$apres += $this->_lignes($table, $colonne, $valeurs);

		$notes = array();
		foreach ($avant as $id => $ligne)
		{
			$notes = array_merge($notes, isset($apres[$id])
				? $this->_differences($table, $ligne, $apres[$id])
				: array($this->_note($table, $ligne, 'suppression', NULL, $this->_resume($ligne), NULL)));
		}
		foreach (array_diff_key($apres, $avant) as $ligne)
		{
			$notes[] = $this->_note($table, $ligne, 'creation', NULL, NULL, $this->_resume($ligne));
		}
		$this->_enregistrer($notes);
		$this->CI->db->trans_complete();
		return $this->CI->db->trans_status() ? $resultat : FALSE;
	}

	/**
	 * Createur et dernier modificateur d'un document, d'apres l'historique.
	 * @return array('creation' => ligne|NULL, 'modification' => ligne|NULL)
	 */
	public function resume($type, $reference)
	{
		$resume = array('creation' => NULL, 'modification' => NULL);
		if ( ! $this->disponible())
		{
			return $resume;
		}
		foreach (array('creation' => 'ASC', 'modification' => 'DESC') as $action => $sens)
		{
			$resume[$action] = $this->CI->db->query(
				'SELECT nom, date_action FROM sigco_historique WHERE type_doc = ? AND reference = ? AND action = ? ORDER BY id_historique '.$sens.' LIMIT 1',
				array($type, (string) $reference, $action))->row();
		}
		return $resume;
	}

	private function _where($filtre)
	{
		$sql = ' FROM sigco_historique WHERE 1 = 1';
		$bind = array();
		if ($filtre['type'] !== '')      { $sql .= ' AND type_doc = ?'; $bind[] = $filtre['type']; }
		if ($filtre['reference'] !== '') { $sql .= ' AND reference LIKE ?'; $bind[] = '%'.$this->CI->db->escape_like_str($filtre['reference'])."%"; }
		if ($filtre['nom'] !== '')       { $sql .= ' AND nom LIKE ?'; $bind[] = '%'.$this->CI->db->escape_like_str($filtre['nom']).'%'; }
		if ($filtre['date1'] !== '')     { $sql .= ' AND date_action >= ?'; $bind[] = sigco_date($filtre['date1']).' 00:00:00'; }
		if ($filtre['date2'] !== '')     { $sql .= ' AND date_action <= ?'; $bind[] = sigco_date($filtre['date2']).' 23:59:59'; }
		return array(str_replace('LIKE ?', "LIKE ? ESCAPE '!'", $sql), $bind);
	}

	public function compter($filtre)
	{
		list($sql, $bind) = $this->_where($filtre);
		return (int) $this->CI->db->query('SELECT COUNT(*) AS n'.$sql, $bind)->row()->n;
	}

	public function page($filtre, $limit, $offset)
	{
		list($sql, $bind) = $this->_where($filtre);
		return $this->CI->db->query('SELECT *'.$sql.' ORDER BY id_historique DESC LIMIT '.(int) $offset.', '.(int) $limit, $bind)->result();
	}

	/* ------------------------------------------------------------------ */

	private function _lignes($table, $colonne, array $valeurs)
	{
		$pk = $this->tables[$table]['pk'];
		$lignes = array();
		foreach (array_chunk($valeurs, self::LOT) as $lot)
		{
			$q = $this->CI->db->query('SELECT * FROM `'.$table.'` WHERE `'.$colonne.'` IN ?', array($lot));
			foreach ($q ? $q->result_array() : array() as $l)
			{
				$lignes[$l[$pk]] = $l;
			}
		}
		return $lignes;
	}

	private function _differences($table, array $avant, array $apres)
	{
		$notes = array();
		foreach ($apres as $champ => $valeur)
		{
			if (in_array($champ, $this->ignorees, TRUE) OR (string) $valeur === (string) $avant[$champ])
			{
				continue;
			}
			// vide, NULL et date nulle sont la meme absence de valeur
			$vides = array('', '0000-00-00', '0000-00-00 00:00:00');
			if (in_array((string) $valeur, $vides, TRUE) && in_array((string) $avant[$champ], $vides, TRUE))
			{
				continue;
			}
			$secret = in_array($champ, $this->secretes, TRUE);
			$notes[] = $this->_note($table, $apres, 'modification', $champ, $secret ? '***' : $avant[$champ], $secret ? '***' : $valeur);
		}
		return $notes;
	}

	private function _resume(array $ligne)
	{
		$garde = array();
		foreach ($ligne as $champ => $valeur)
		{
			if ((string) $valeur === '' OR in_array($champ, $this->ignorees, TRUE) OR in_array($champ, $this->secretes, TRUE) OR strpos($champ, 'cree_') === 0)
			{
				continue;
			}
			$garde[] = $champ.'='.$valeur;
		}
		return mb_substr(implode(' ; ', $garde), 0, 4000, 'UTF-8');
	}

	private function _note($table, array $ligne, $action, $champ, $avant, $apres)
	{
		$def = $this->tables[$table];
		$type = $def['type'];
		if ($table === 'buil' && $ligne['typeawbl'] !== 'import')
		{
			$type = 'awb_export';
		}
		if (isset($def['prefixe']))
		{
			$champ = $def['prefixe'].($champ === NULL ? '' : ' : '.$champ);
		}
		return array(
			'type_doc'  => $type,
			'reference' => mb_substr((string) $ligne[$def['ref']], 0, 60, 'UTF-8'),
			'id_doc'    => (string) $ligne[$def['pk']],
			'action'    => $action,
			'champ'     => $champ,
			'avant'     => $avant,
			'apres'     => $apres,
		);
	}

	private function _enregistrer(array $notes)
	{
		if ( ! $notes)
		{
			return;
		}
		$t = sigco_traceur(TRUE);
		$qui = array('date_action' => $t['modif_le'], 'identreprise' => $t['modif_par_id'], 'nom' => $t['modif_par_nom']);
		foreach ($notes as $i => $note)
		{
			$notes[$i] = $qui + $note;
		}
		$this->CI->db->insert_batch('sigco_historique', $notes, NULL, self::LOT);
	}
}
