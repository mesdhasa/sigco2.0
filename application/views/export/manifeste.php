<?php
if(isset($_SESSION['droit']['a7']) and $_SESSION['droit']['a7']=="1"  ) {
}else{
	redirect('home/pas_access');
}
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


    <?php
    if($this->session->flashdata('sms_add_manifeste2')){
    ?>
    <div class="alert alert-danger alert-dismissible" role="alert">
      <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <strong><?php echo $this->session->flashdata('sms_add_manifeste2');?></strong>
    </div>
    <?php } ?>

	<div class="row">
							<div class="col-lg-7 col-md-6 col-xs-12">

                <form autocomplete="off" id="fr_manifeste"class="form-horizontal" action="<?php echo base_url()?>export/export/add_manifeste" method="POST">
                	<div class="form-group">
                      <label class="control-label col-sm-3" for="compagnie"><strong>Carrier</strong></label>
                      <div class="col-sm-9">
                        <select  required class="form-control" name="compagnie" id="compagnie" onchange="return showcompagnie();">
                        <option value="">---- Carrier ----</option>
                        <?php foreach($compagnie as $row){?>
                        <option value="<?php echo $row->idcompagnie?>"><?php echo strtoupper($row->compagnie)?></option>

                        <?php }?>
                        </select>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="control-label col-sm-3" for="air_craft"><strong>Air craft #:</strong></label>
                      <div class="col-sm-9">
                  <input type="text" class="form-control" id="air_craft" placeholder="Air craft #" name="air_craft" value="">
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="control-label col-sm-3" for="flight"><strong>Flight:</strong></label>
                      <div class="col-sm-9">
                        <textarea name="flight" id="flight" placeholder="Flight" class="form-control"></textarea>
                      </div>
                    </div>
                    <div class="form-group">
                   <label class="control-label col-sm-3" for="dateflt"><strong>Date:</strong></label>
                     <div class="col-sm-9">
                        <input type="text" class="form-control" id="datecustum" placeholder="Date Flight" name="dateflt" value=""  />
                     </div>
                   </div>
                <div class="form-group">
                      <label class="control-label col-sm-3" for="point_of_loading"><strong>Point of Loading:</strong></label>
                      <div class="col-sm-9">
                        <select class="form-control" id="point_of_loading" name="point_of_loading">
                        <?php foreach((isset($points) ? $points : array()) as $pt){ ?>
                        <option value="<?php echo e($pt->code)?>"<?php echo (strtoupper($pt->code)==='PAP'?' selected':'')?>><?php echo e($pt->code.' - '.$pt->nom)?></option>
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
                        <input type="text" class="form-control" id="country_loading" placeholder="HTPAP" value="HTPAP" readonly>
                      </div>
                    </div>
                	<div class="form-group">
                      <label class="control-label col-sm-3" for="country_unloading"><strong>Country Unloading:</strong></label>
                      <div class="col-sm-9">
                        <select class="form-control" id="country_unloading" name="country_unloading" required>
                        <option value="">---- Country Unloading ----</option>
                        <?php foreach((isset($pays_dechargement) ? $pays_dechargement : array()) as $pd){ ?>
                        <option value="<?php echo e($pd->code)?>"><?php echo e($pd->code.' - '.$pd->nom)?></option>
                        <?php } ?>
                        </select>
                        <?php if(isset($_SESSION['droit']['a40']) and $_SESSION['droit']['a40']=="1"){?>
                        <a href="<?php echo base_url()?>country-of-unloading" class="btn btn-xs btn-link"><i class="fa fa-cog"></i> G&eacute;rer les Country of Unloading</a>
                        <?php }?>
                      </div>
                    </div>
                    <div class="form-group">
                        	<input type="hidden" />
                        	  <button type="submit" id="btn_manifeste" class="btn btn-sm btn-primary">
                        	  <i class="ace-icon fa fa-save"></i>
                        	  Sauvegarder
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
			$('#btn_manifeste').on('click',function(e)
		 {
			 var f = document.getElementById('fr_manifeste');
			 if (f && f.checkValidity && !f.checkValidity()) { e.preventDefault(); f.reportValidity(); return false; }
			 $(this).html('Please wait ...').attr('disabled','disabled');
			 $('#fr_manifeste').submit();

		 });

			// Country of Loading = HT + code du Point of Loading, en majuscules sans espace (ex. PAP -> HTPAP).
			function sigcoCountryLoading() {
				var code = String($('#point_of_loading').val() || '').replace(/\s+/g, '').toUpperCase();
				$('#country_loading').val(code ? 'HT' + code : '');
			}
			$('#point_of_loading').on('change', sigcoCountryLoading);
			sigcoCountryLoading();


		});
		</script>
