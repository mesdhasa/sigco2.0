<?php
if(isset($_SESSION['droit']['a12']) and $_SESSION['droit']['a12']=="1"  ) {
}else{
	redirect('home');
}
require_once('tete.php');
?>
<div class="page-header">
	<h1>
		<small>
			<i class="ace-icon fa fa-angle-double-right"></i>
			Livraison : rechercher un colis
		</small>
	</h1>
</div>

<div class="page-content">
	<div class="row">
		<div class="col-lg-6 col-lg-push-3">
		<?php echo form_open('livraison/recherche/l/liv','class="form-inline" id="f_recherche" autocomplete="off" data-sigco-recharge="vierge"');?>
			<div class="input-group">
				<input type="text" name="noawbl" id="noawbl" size="40" maxlength="50" class="form-control" placeholder="No facture, AWB ou autorisation (OK...)" value="" required autofocus />
				<span class="input-group-btn">
					<button class="btn btn-sm btn-primary" type="submit">
						<i class="ace-icon fa fa-search"></i>
						Recherche
					</button>
				</span>
			</div>
			<p class="help-block">Les informations s'affichent d&egrave;s que le code est complet. &laquo; Recherche &raquo; garde le colis dans le tableau pour en ajouter un autre.</p>
		<?php echo form_close();?>
		</div>
	</div>

	<?php foreach(array('sms' => 'danger', 'sms_ok' => 'success') as $cle => $type){ if($this->session->flashdata($cle)){ ?>
	<div class="alert alert-<?php echo $type?> alert-dismissible" role="alert">
		<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
		<strong><?php echo e($this->session->flashdata($cle));?></strong>
	</div>
	<?php }} ?>

	<div id="resultat"><?php if($livraison){ $this->load->view('livraison_colis', array('livraison' => $livraison)); } ?></div>
</div><!-- /.page-content -->
<?php require_once('pied.php');?>
<script>
jQuery(function($){
	var champ = $('#noawbl'), resultat = $('#resultat'), minuterie, enCours, garde = colisAffiches();

	function colisAffiches(){
		return resultat.find('input[name="deja"]').map(function(){ return this.value; }).get();
	}
	function chercher(code, confirmer){
		clearTimeout(minuterie);
		if(enCours){ enCours.abort(); }
		var donnees = {noawbl: code, deja: garde};
		enCours = $.ajax({url: $('#f_recherche').attr('action'), type: 'POST', data: donnees})
			.done(function(html){
				resultat.html(html);
				if(confirmer){
					garde = colisAffiches();
					if(!resultat.find('#livraison_messages').length){ champ.val(''); }
				}
			})
			.fail(function(x){
				if(x.statusText !== 'abort'){ resultat.html($('<div class="alert alert-danger"></div>').text('Recherche impossible (' + x.status + '). Actualisez la page.')); }
			});
	}
	champ.on('input', function(){
		clearTimeout(minuterie);
		var code = $.trim(this.value);
		if(/^\d{11}$/.test(code)){ this.value = code = code.substr(0, 3) + '-' + code.substr(3); }
		// 8 caracteres : le plus court numero de facture (26-11039)
		if(code.length >= 8){ minuterie = setTimeout(function(){ chercher(code, false); }, 400); }
	});
	$('#f_recherche').on('submit', function(e){
		e.preventDefault();
		var code = $.trim(champ.val());
		if(code !== ''){ chercher(code, true); }
	});
	resultat.on('click', '#vider', function(){ garde = []; resultat.empty(); champ.val('').focus(); });
	// Degroupage : saisir un receveur coche la ligne ; le receveur est obligatoire sur une ligne cochee
	resultat.on('input', '.receveur-degroupe', function(){ $(this).closest('tr').find('.choixcb').prop('checked', this.value !== '').trigger('change'); });
	resultat.on('change', '.choixcb', function(){ $(this).closest('tr').find('.receveur-degroupe').prop('required', this.checked); });
	resultat.on('click', '[data-livrer]', function(){
		var f = document.getElementById($(this).data('livrer'));
		if(f.id === 'f2' && !$(f).find('.choixcb:checked').length){ $(f).find('.receveur-degroupe').first().focus(); return; }
		if(f.checkValidity()){ confirmation_action('Voulez-vous livrer ces colis?', '#' + f.id); }else{ f.reportValidity(); }
	});
	resultat.on('submit', '#f1, #f2', function(){ garde = []; });
});
</script>