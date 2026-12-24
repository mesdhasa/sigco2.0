<?php
if(isset($_SESSION['droit']['a7']) and $_SESSION['droit']['a7']=="1"  ) {
}if(isset($_SESSION['droit']['a8']) and $_SESSION['droit']['a8']=="1"  ) {

}else{
	redirect('home/pas_access');
}
foreach($lemanifeste as $rs){}
?>




<div class="page-header">
  <h1>

      <small>
        <i class="ace-icon fa fa-angle-double-right"></i>
CARGO MANIFEST
</small>

    </h1>
  </div>

	<div class="page-content">

    <?php if($this->session->flashdata('sms_add_manifeste2')){ ?>
    <div class="alert alert-danger alert-dismissible" role="alert">
      <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <strong><?php echo e($this->session->flashdata('sms_add_manifeste2'));?></strong>
    </div>
    <?php } ?>

	<div class="row">
							<div class="col-lg-7 col-md-6 col-xs-12">

                <form class="form-horizontal" id="fr_manifeste_edit" autocomplete="off" action="<?php echo base_url()?>export/export/edit_manifeste" method="POST">
                  <div class="form-group">
                      <label class="control-label col-sm-3" for="compagnie"><strong>Transporter Name</strong></label>
                      <div class="col-sm-9">
                        <select class="form-control" name="compagnie" required>
                        <option value="">---- Compagnie ----</option>
                        <?php foreach($compagnie as $row){?>
                    		<option value="<?php echo $row->idcompagnie?>" <?php if($rs->idcompagnie==$row->idcompagnie) echo " selected"?>><?php echo strtoupper($row->compagnie);?></option>
                    		<?php }?>
                        </select>
                      </div>
                    </div>

                    <div class="form-group">
                      <label class="control-label col-sm-3" for="air_craft"><strong>Air craft #:</strong></label>
                      <div class="col-sm-9">
                  <input type="text" class="form-control" id="air_craft" placeholder="Air craft #" name="air_craft" value="<?php echo $rs->air_craft?>">
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="control-label col-sm-3" for="flight"><strong>Flight:</strong></label>
                      <div class="col-sm-9">
                        <textarea name="flight" id="flight" placeholder="Flight" class="form-control" required><?php echo $rs->flight?></textarea>
                      </div>
                    </div>
                    <div class="form-group">
                   <label class="control-label col-sm-3" for="dateflt"><strong>Date:</strong></label>
                     <div class="col-sm-9">
                        <input type="text" class="form-control" id="datecustum" placeholder="Date Flight" name="dateflt" value="<?php echo dateVersChaine($rs->date)?>" required />
                     </div>
                   </div>
                <div class="form-group">
                      <label class="control-label col-sm-3" for="point_of_loading"><strong>Point of Loading:</strong></label>
                      <div class="col-sm-9">
                        <?php $pol_actuel = isset($rs->point_of_loading) ? strtoupper((string) $rs->point_of_loading) : ''; ?>
                        <select class="form-control" id="point_of_loading" name="point_of_loading">
                        <?php foreach((isset($points) ? $points : array()) as $pt){
                            $sel = (strtoupper($pt->nom)===$pol_actuel || ($pol_actuel==='' && strtoupper($pt->code)==='PAP')) ? ' selected' : ''; ?>
                        <option value="<?php echo e($pt->code)?>"<?php echo $sel?>><?php echo e($pt->code.' - '.$pt->nom)?></option>
                        <?php } ?>
                        </select>
                        <?php if(isset($_SESSION['droit']['a40']) and $_SESSION['droit']['a40']=="1"){?>
                        <a href="<?php echo base_url()?>points-de-chargement" class="btn btn-xs btn-link"><i class="fa fa-cog"></i> G&eacute;rer les Points of Loading</a>
                        <?php }?>
                      </div>
                    </div>
                <div class="form-group">
                      <label class="control-label col-sm-3" for="country_loading"><strong>Country Loading:</strong></label>
                      <div class="col-sm-9">
                        <?php // Calcule : HT + code du Point of Loading (majuscules, sans espace) ; recalcule cote serveur. ?>
                        <input type="text" class="form-control" id="country_loading" value="<?php echo e($rs->country_loading)?>" readonly>
                      </div>
                    </div>
                	<div class="form-group">
                      <label class="control-label col-sm-3" for="country_unloading"><strong>Country Unloading:</strong></label>
                      <div class="col-sm-9">
                        <?php $cu_actuel = (string) $rs->country_unloading; $cu_trouve = FALSE; ?>
                        <select class="form-control" id="country_unloading" name="country_unloading" required>
                        <option value="">---- Country Unloading ----</option>
                        <?php foreach((isset($pays_dechargement) ? $pays_dechargement : array()) as $pd){
                            $sel = (strtoupper(trim($cu_actuel)) === strtoupper($pd->code)); $cu_trouve = $cu_trouve || $sel; ?>
                        <option value="<?php echo e($pd->code)?>"<?php echo $sel ? ' selected' : ''?>><?php echo e($pd->code.' - '.$pd->nom)?></option>
                        <?php } ?>
                        <?php if( ! $cu_trouve && trim($cu_actuel) !== ''){ // ancienne saisie libre : conservee telle quelle ?>
                        <option value="<?php echo e($cu_actuel)?>" selected><?php echo e($cu_actuel)?> (valeur actuelle, hors liste)</option>
                        <?php } ?>
                        </select>
                        <?php if(isset($_SESSION['droit']['a40']) and $_SESSION['droit']['a40']=="1"){?>
                        <a href="<?php echo base_url()?>country-of-unloading" class="btn btn-xs btn-link"><i class="fa fa-cog"></i> G&eacute;rer les Country of Unloading</a>
                        <?php }?>
                      </div>
                    </div>
                    <div class="form-group">

                        	<input type="hidden" id="id" name="id" value="<?php echo $rs->id_manifeste?>" />
                        	  <button type="submit" id="btn_manifeste_edit" class="btn btn-sm btn-primary">
                        	  <i class="ace-icon fa fa-save"></i>
                        	  Modifier
                        	  </button>
                        	<a class="btn btn-sm btn-primary" href="<?php echo base_url()?>manifeste">
                        	<i class="ace-icon fa fa-close"></i>
                        	Fermer
                        	</a>
                      </div>
                  </form>
              </div>

		</div>

		</div><!-- /.page-content -->
		<script>
		// jQuery est charge en bas de page (pied.php) : demarrage apres chargement du document.
		document.addEventListener('DOMContentLoaded', function()
		{
			// Country of Loading = HT + code du Point of Loading, en majuscules sans espace (ex. PAP -> HTPAP).
			function sigcoCountryLoading() {
				var code = String($('#point_of_loading').val() || '').replace(/\s+/g, '').toUpperCase();
				$('#country_loading').val(code ? 'HT' + code : '');
			}
			$('#point_of_loading').on('change', sigcoCountryLoading);
			sigcoCountryLoading();

			$('#btn_fr_manifeste_edit').on('click',function()
		 {

			 $(this).html('Please wait ...').attr('disabled','disabled');
			 $('#fr_manifeste_edit').submit();

		 });


		});
		</script>
