<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Lecture d'un manifeste XML (format douane Awmds) en une seule passe.
 *
 * Chaque AWB (Bol_segment) est lu d'un bloc : un element absent donne une valeur vide pour
 * CET AWB. (Avant, chaque colonne etait lue dans son propre tableau : un seul <Notify>
 * manquant decalait les donnees de tous les AWB suivants.)
 */
class Manifeste_xml
{
	/**
	 * @return array(
	 *   'erreurs'  => string[]  (vide si le fichier est importable)
	 *   'segment'  => colonnes de la table segment
	 *   'awbl'     => liste de lignes (colonnes de buil, plus 'ligne' = Line_number)
	 *   'calcule'  => array(awb, colis, poids) d'apres les lignes
	 *   'declare'  => array(awb, colis, poids) d'apres Totals_segment, ou NULL)
	 */
	public function lire($xml)
	{
		$r = array('erreurs' => array(), 'segment' => array(), 'awbl' => array(),
			'calcule' => array('awb' => 0, 'colis' => 0, 'poids' => 0.0), 'declare' => NULL);

		if (trim((string) $xml) === '')
		{
			$r['erreurs'][] = 'Le fichier est vide.';
			return $r;
		}

		$ancien = libxml_use_internal_errors(TRUE);
		libxml_clear_errors();
		$a = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NONET);
		foreach (array_slice(libxml_get_errors(), 0, 10) as $e)
		{
			if ($a === FALSE)
			{
				$r['erreurs'][] = 'Ligne '.$e->line.' : '.trim($e->message);
			}
		}
		libxml_clear_errors();
		libxml_use_internal_errors($ancien);
		if ($a === FALSE)
		{
			array_unshift($r['erreurs'], 'Le fichier n\'est pas un XML valide.');
			return $r;
		}
		if ( ! isset($a->General_segment->General_segment_id) OR ! isset($a->Bol_segment))
		{
			$r['erreurs'][] = 'Ce XML n\'est pas un manifeste (General_segment ou Bol_segment absent).';
			return $r;
		}

		$g = $a->General_segment;
		foreach (array('Customs_office_code', 'Voyage_number', 'Date_of_departure', 'Date_of_arrival', 'Time_of_arrival') as $c)
		{
			$r['segment'][$c] = $this->_v($g->General_segment_id->$c);
		}
		foreach (array('Carrier_code', 'Carrier_name', 'Carrier_address') as $c)
		{
			$r['segment'][$c] = $this->_v($g->Transport_information->Carrier->$c);
		}
		foreach (array('Mode_of_transport_code', 'Identity_of_transporter', 'Nationality_of_transporter_code', 'Place_of_transporter',
			'Registration_number_of_transport_code', 'Date_of_registration', 'Master_information') as $c)
		{
			$r['segment'][$c] = $this->_v($g->Transport_information->$c);
		}
		foreach (array('Place_of_departure_code', 'Place_of_destination_code') as $c)
		{
			$r['segment'][$c] = $this->_v($g->Load_unload_place->$c);
		}

		$n = 0;
		foreach ($a->Bol_segment as $bol)
		{
			$n++;
			$colis = 0; $poids = 0.0; $marchandises = array();
			foreach ($bol->Goods_segment as $m)
			{
				$colis += (int) $m->Number_of_packages;
				$poids += (float) $m->Gross_mass;
				$marchandises[] = $this->_v($m->Goods_description);
			}
			$ligne = array(
				'ligne'         => $this->_v($bol->Bol_id->Line_number),
				'awbl'          => $this->_v($bol->Bol_id->Bol_reference),
				'qty'           => $colis,
				'qtytotal'      => $colis,
				'package'       => implode(' / ', array_unique(array_filter($marchandises, 'strlen'))),
				'weight'        => round($poids, 2),
				'consignee'     => $this->_v($bol->Traders_segment->Consignee->Consignee_name),
				'freight'       => (float) $bol->Value_segment->Freight_segment->Freight_value,
				'currency'      => $this->_v($bol->Value_segment->Freight_segment->Freight_currency),
				'notify_code'   => $this->_v($bol->Traders_segment->Notify->Notify_code),
				'notify_name'   => $this->_v($bol->Traders_segment->Notify->Notify_name),
				'notify_adress' => $this->_v($bol->Traders_segment->Notify->Notify_address),
			);
			if ($ligne['awbl'] === '')
			{
				$r['erreurs'][] = 'AWB n° '.$n.' du fichier : numero (Bol_reference) absent.';
			}
			$r['awbl'][] = $ligne;
			$r['calcule']['colis'] += $colis;
			$r['calcule']['poids'] += $poids;
		}
		$r['calcule']['awb'] = $n;
		$r['calcule']['poids'] = round($r['calcule']['poids'], 2);

		if (isset($g->Totals_segment))
		{
			$t = $g->Totals_segment;
			$r['declare'] = array('awb' => (int) $t->Total_number_of_bols, 'colis' => (int) $t->Total_number_of_packages,
				'poids' => round((float) $t->Total_gross_mass, 2));
		}
		if ($r['declare'] === NULL)
		{
			$r['erreurs'][] = 'Totaux du manifeste (Totals_segment) absents.';
		}
		else
		{
			foreach (array('awb' => 'nombre d\'AWB', 'colis' => 'nombre de colis', 'poids' => 'poids total') as $k => $nom)
			{
				// tolerance d'un centieme : les poids sont des nombres decimaux additionnes
				if (abs($r['declare'][$k] - $r['calcule'][$k]) > 0.011)
				{
					$r['erreurs'][] = 'Total different ('.$nom.') : '.$r['declare'][$k].' declare, '.$r['calcule'][$k].' dans les AWB.';
				}
			}
		}
		return $r;
	}

	private function _v($noeud)
	{
		return trim((string) $noeud);
	}
}
