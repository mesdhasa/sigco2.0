<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controle d'acces cote serveur (Bloc 02 - AUDIT-002/003/007, voir MY_Controller).
 * Livraison : a12 pour toutes les methodes, livraisons en POST.
 */
class Livraison extends MY_Controller {

	protected $acces_defaut = 'a12';

	protected $acces = array();

	protected $post_requis = array(
		'recherche', 'livrer', 'livrer2',
	);


	/**
	 * Page de livraison, toujours vierge : la liste des colis choisis vit dans la page
	 * (champs "deja"), pas en session. Actualiser la page repart donc de zero.
	 */
	public function index()
	{
		$this->_page();
	}

	private function _page($livraison = NULL)
	{
		$data['act']		=	'l';
		$data['y']			=	'liv';
		$data['livraison']	=	$livraison;
		$this->load->view('livraison',$data);
	}
	public function index_degroup()
	{
		redirect('livraison/index/l/liv'); // les deux formulaires sont sur la meme page
	}

	/**
	 * Colis d'un code saisi (AWB, facture, autorisation de livraison, AWB degroupe), ajoutes a ceux
	 * deja dans la page. En AJAX (saisie du code) : seulement les formulaires, sinon toute la page.
	 */
	public function recherche()
	{
		$code = (string) $this->input->post('noawbl');
		$livraison = $this->Parser->rechercher_livraison($code, (array) $this->input->post('deja'));
		if ($this->input->is_ajax_request())
		{
			$this->load->view('livraison_colis', array('livraison' => $livraison));
			return;
		}
		$this->_page($livraison);
	}
	public function vider_nolivraison()
	{
		unset($_SESSION['lesno']); // ancienne liste gardee en session
		redirect('livraison/index/l/liv');
	}

	private function _refuser_livraison($message)
	{
		$this->session->set_flashdata('sms', $message);
		redirect('livraison/index/l/liv');
	}

	/** Date de livraison = jour du rapport de caisse ouvert (comme avant), sinon la date du jour. */
	private function _date_livraison()
	{
		return $this->session->ladate ? $this->session->ladate : date('Y-m-d');
	}

	private function _livreur()
	{
		return mb_substr(trim($_SESSION['account']['prenom'].' '.$_SESSION['account']['nom']), 0, 50, 'UTF-8');
	}

	public function livrer()
	{
		$receveur = mb_substr(trim((string) $this->input->post('receveur')), 0, 50, 'UTF-8');
		if (mb_strlen($receveur, 'UTF-8') < 2)
		{
			$this->_refuser_livraison('Veuillez saisir un receveur. Aucun colis n\'a ete livre.');
		}
		$n = $this->Parser->livrer_colis((array) $this->input->post('colis'), array(
			'datelivre'	=> $this->_date_livraison(),
			'livrepar'	=> $this->_livreur(),
			'recupar'	=> $receveur,
			'nif'		=> mb_substr(trim((string) $this->input->post('nif')), 0, 50, 'UTF-8'),
		));
		if ($n === 0)
		{
			$this->_refuser_livraison('Aucun colis a livrer : ils sont deja livres ou n\'ont pas d\'autorisation de livraison.');
		}
		$this->session->set_flashdata('sms_ok', $n.' colis livre(s) a '.$receveur.'.');
		redirect('livraison/index/l/liv');
	}
	public function livrer2()
	{
		$lignes = array();
		foreach ((array) $this->input->post('livrer') as $id)
		{
			$id = (int) $id;
			$receveur = mb_substr(trim((string) $this->input->post('receveur'.$id)), 0, 50, 'UTF-8');
			if (mb_strlen($receveur, 'UTF-8') < 2)
			{
				$this->_refuser_livraison('Veuillez saisir le receveur de chaque colis coche. Aucun colis n\'a ete livre.');
			}
			$lignes[$id] = array(
				'livrer_le'	=> $this->_date_livraison(),
				'livrepar2'	=> $this->_livreur(),
				'livrer'		=> '1',
				'recupar2'	=> $receveur,
				'nif2'		=> mb_substr(trim((string) $this->input->post('nif'.$id)), 0, 50, 'UTF-8'),
			);
		}
		if ( ! $lignes)
		{
			$this->_refuser_livraison('Veuillez cocher au moins un colis degroupe.');
		}
		$n = $this->Parser->livrer_degroupage($lignes);
		if ($n === 0)
		{
			$this->_refuser_livraison('Aucun colis a livrer : ils sont deja livres ou n\'ont pas d\'autorisation de livraison.');
		}
		$this->session->set_flashdata('sms_ok', $n.' colis degroupe(s) livre(s).');
		redirect('livraison/index/l/liv');
	}
	public function rap_livraison()
		{
			if($_SESSION['account']['code'] == ""){
				redirect('login');
			}
			$data['act']			=	$this->uri->segment(3);
			$data['y']				=	$this->uri->segment(4);
			$data['leslivraisons']	= 	$this->Parser->get_rap_livraison($this->session->ladate);
			$data['degroup']	= 	$this->Parser->get_rap_livraison2($this->session->ladate);

			// 	echo "<pre>";
			// print_r($data['degroup']);
			// 	echo "</pre>";
			$this->load->view('pod_report',$data);
		}
		public function non_livraison()
			{
				if($_SESSION['account']['code'] == ""){
					redirect('login');
				}
				$data['act']			=	$this->uri->segment(3);
				$data['y']				=	$this->uri->segment(4);
				$this->load->view('non_pod_report',$data);
			}
		public function pod_report()
			{
				if($_SESSION['account']['code'] == ""){
					redirect('login');
				}
				$this->load->library('Pdf');

				$no			= $this->uri->segment(3);
				$data['leslivraisons']	= 	$this->Parser->get_rap_livraison($no);
				$data['degroup']	= 	$this->Parser->get_rap_livraison2($no);
				$this->load->view('pdf/pod_report',$data);
			}

			public function pod_report_date()
				{
					if($_SESSION['account']['code'] == ""){
						redirect('login');
					}
					$data['act']			=	'l';
					$data['y']				=	'rap';
					$date1=chaineVersDate($_POST['date1']);
					$date2=chaineVersDate($_POST['date2']);
					if(!empty($_POST['date1']) && !empty($_POST['date2']) ){
						$data['leslivraisons']= 	$this->Parser->recherche_livraison_date(chaineVersDate($_POST['date1']),chaineVersDate($_POST['date2']));
						$data['degroup']= 	$this->Parser->recherche_livraison_date2(chaineVersDate($_POST['date1']),chaineVersDate($_POST['date2']));
						$this->session->no = chaineVersDate($_POST['date1']);
						$this->session->no = chaineVersDate($_POST['date2']);
					}
					// $data['leslivraisons']	= 	$this->Parser->get_rap_livraison($this->session->ladate);
					$this->load->view('pod_report2',$data);
				}

				public function non_livrer_date()
					{
						if($_SESSION['account']['code'] == ""){
							redirect('login');
						}
						$data['act']			=	'l';
						$data['y']				=	'non';
						$date1=chaineVersDate($_POST['date1']);
						$date2=chaineVersDate($_POST['date2']);
						if(!empty($_POST['date1']) && !empty($_POST['date2']) ){
							$data['les_non_livraisons']= 	$this->Parser->recherche_non_livraison_date(chaineVersDate($_POST['date1']),chaineVersDate($_POST['date2']));
							$this->session->no = chaineVersDate($_POST['date1']);
							$this->session->no = chaineVersDate($_POST['date2']);
						}
						// $data['leslivraisons']	= 	$this->Parser->get_rap_livraison($this->session->ladate);
						$this->load->view('non_pod_report2',$data);
					}
				public function pod_report_total()
					{
						if($_SESSION['account']['code'] == ""){
							redirect('login');
						}
						$this->load->library('Pdf');

						$date1			= $this->uri->segment(5).'-'.$this->uri->segment(4).'-'.$this->uri->segment(3);
						$date2		= $this->uri->segment(8).'-'.$this->uri->segment(7).'-'.$this->uri->segment(6);
						$data['leslivraisons']= 	$this->Parser->recherche_livraison_date($date1,$date2);
						$data['degroup']= 	$this->Parser->recherche_livraison_date2($date1,$date2);
						$this->session->no = chaineVersDate($_POST['date1']);
						$this->session->no = chaineVersDate($_POST['date2']);
						$this->load->view('pdf/pod_report2',$data);
					}
					public function non_livrer_pdf()
						{
							if($_SESSION['account']['code'] == ""){
								redirect('login');
							}
							$this->load->library('Pdf');

							$date1			= $this->uri->segment(5).'-'.$this->uri->segment(4).'-'.$this->uri->segment(3);
							$date2		= $this->uri->segment(8).'-'.$this->uri->segment(7).'-'.$this->uri->segment(6);
							$data['les_non_livraisons']= 	$this->Parser->recherche_non_livraison_date($date1,$date2);
							$this->session->no = chaineVersDate($_POST['date1']);
							$this->session->no = chaineVersDate($_POST['date2']);
							$this->load->view('pdf/non_livrer_pdf',$data);
						}

}
?>
