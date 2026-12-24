<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Outils d'exploitation, en LIGNE DE COMMANDE uniquement (jamais par le web).
 *
 *   php index.php outils mots_de_passe_par_defaut C:/chemin/hors/site/mdp_temporaires.csv
 *   php index.php outils verifier_schema   (colonnes, tables et AUTO_INCREMENT attendus ; code 1 si un manque)
 *
 * Bloc 02 - AUDIT-004 : les comptes encore sur le mot de passe par defaut "password"
 * recoivent un mot de passe temporaire aleatoire (hache), avec changement obligatoire
 * a la prochaine connexion. Le fichier CSV produit est a transmettre aux utilisateurs
 * par MESDHASA puis a SUPPRIMER. Il ne doit jamais etre place dans le dossier du site.
 */
class Outils extends MY_Controller {

	protected $acces_defaut = NULL;

	protected $acces = array(
		'mots_de_passe_par_defaut' => self::CRON,
		'verifier_schema' => self::CRON,
	);

	/** Compare la base a ce que l'application attend, a lancer apres chaque import de base ou migration. */
	public function verifier_schema()
	{
		if ( ! is_cli())
		{
			show_404();
		}
		$trace = array('cree_par_id', 'cree_par_nom', 'cree_entreprise', 'cree_ville', 'cree_localisation', 'cree_le', 'modif_par_id', 'modif_par_nom', 'modif_le');
		$colonnes = array(
			'awbl' => $trace, 'manifeste' => array_merge($trace, array('point_of_loading', 'country_unloading')), 'warehouse' => $trace,
			'awbl_archive' => array('cree_localisation', 'archive_le'), 'entreprise' => array('localisation', 'mdp_a_changer'),
			'point_of_loading' => array('code', 'nom', 'statut'), 'country_of_unloading' => array('code', 'nom', 'statut'),
			'groupe_user' => array('a40', 'a41', 'a42'), 'sigco_historique' => array('type_doc', 'reference', 'champ'),
			'sigco_journal_securite' => array('action'), 'sigco_tentative_connexion' => array('ip'),
		);
		$auto = array('segment' => 'id', 'buil' => 'id', 'manifeste' => 'id_manifeste', 'warehouse' => 'id_warehouse', 'warehouse_colis' => 'id_wc',
			'awbl' => 'id_awbl', 'awbl_archive' => 'id_archive', 'tbl_other_charges' => 'id', 'degroupage' => 'iddeg', 'sigco_historique' => 'id_historique');

		$manques = array();
		foreach ($colonnes as $table => $liste)
		{
			if ( ! $this->db->table_exists($table))
			{
				$manques[] = 'table '.$table.' absente';
				continue;
			}
			foreach (array_diff($liste, $this->db->list_fields($table)) as $c)
			{
				$manques[] = 'colonne '.$table.'.'.$c.' absente';
			}
		}
		foreach ($auto as $table => $cle)
		{
			$q = $this->db->query('SELECT extra FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = ? AND column_name = ?', array($table, $cle))->row_array();
			if ($q && stripos((string) reset($q), 'auto_increment') === FALSE)
			{
				$manques[] = 'AUTO_INCREMENT absent sur '.$table.'.'.$cle.' (base importee en partie : les enregistrements se melangent)';
			}
		}
		echo $manques ? "SCHEMA INCOMPLET :\n - ".implode("\n - ", $manques)."\n" : "Schema conforme.\n";
		exit($manques ? 1 : 0);
	}

	public function mots_de_passe_par_defaut()
	{
		if ( ! is_cli())
		{
			show_404();
		}
		// Argument brut : CodeIgniter decoupe les arguments CLI sur "/" (chemins Windows et Linux)
		$fichier = isset($_SERVER['argv'][3]) ? (string) $_SERVER['argv'][3] : '';
		if ($fichier === '')
		{
			echo "Usage : php index.php outils mots_de_passe_par_defaut <fichier.csv hors du site>\n";
			exit(1);
		}
		$reel_site = realpath(FCPATH);
		$dossier = realpath(dirname($fichier));
		if ($dossier === FALSE)
		{
			echo "Dossier introuvable : ".dirname($fichier)."\n";
			exit(1);
		}
		if (stripos($dossier.DIRECTORY_SEPARATOR, $reel_site.DIRECTORY_SEPARATOR) === 0)
		{
			echo "Refuse : le fichier doit etre HORS du dossier du site ($reel_site).\n";
			exit(1);
		}

		$comptes = $this->db->select('identreprise, uadmin, nompers, prenompers, mpasse')
			->where('letat', '1')
			->get('entreprise')
			->result();

		$csv = fopen($fichier, 'x');
		if ( ! $csv)
		{
			echo "Impossible de creer $fichier (existe deja ?)\n";
			exit(1);
		}
		fputcsv($csv, array('identifiant', 'nom', 'prenom', 'mot_de_passe_temporaire'), ';');

		$n = 0;
		foreach ($comptes as $c)
		{
			if ( ! $this->auth->verifier_mot_de_passe('password', $c))
			{
				continue;
			}
			$temporaire = $this->auth->mot_de_passe_temporaire();
			$this->db->where('identreprise', $c->identreprise)->update('entreprise', array(
				'mpasse'        => $this->auth->hacher($temporaire),
				'mdp_a_changer' => 1,
			));
			fputcsv($csv, array($c->uadmin, $c->nompers, $c->prenompers, $temporaire), ';');
			$this->auth->journaliser('mot_de_passe_reinitialise', $c->identreprise, 'outil ligne de commande (AUDIT-004)', 'cli');
			$n++;
		}
		fclose($csv);
		echo "$n compte(s) reinitialise(s). Fichier : $fichier\n";
		echo "Transmettre les mots de passe aux utilisateurs, puis SUPPRIMER ce fichier.\n";
	}
}
