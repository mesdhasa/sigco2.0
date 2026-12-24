<?php
/* Colis trouves et formulaires de livraison (page livraison, et reponse AJAX de la recherche). */
foreach($livraison['awbs'] as $awb){ ?><input type="hidden" name="deja" value="<?php echo e($awb)?>"><?php }
if($livraison['messages']){ ?>
<div class="alert alert-warning" id="livraison_messages"><?php foreach($livraison['messages'] as $m){ ?><div><?php echo e($m)?></div><?php } ?></div>
<?php }
if($livraison['colis']){ ?>
<div class="row">
<?php echo form_open('livraison/livrer','id="f1" autocomplete="off"');?>
	<div class="col-lg-8 col-md-12 col-xs-12">
		<h4>Colis &agrave; livrer</h4>
		<div class="table-responsive">
		<table class="table table-bordered table-condensed">
			<thead><tr><th></th><th>Autorisation</th><th>Facture</th><th>AWB</th><th>Vol</th><th>Consignee</th><th>Package</th><th>Qty</th><th>Poids (KG)</th></tr></thead>
			<tbody>
			<?php foreach($livraison['colis'] as $i => $c){ ?>
			<tr>
				<td><?php echo $i + 1?><input type="hidden" name="colis[]" value="<?php echo (int) $c->id?>"></td>
				<td><?php echo e($c->nolivraison)?></td>
				<td><?php echo e($c->facture)?></td>
				<td><?php echo e($c->awbl)?></td>
				<td><?php echo e($c->Voyage_number)?> <?php echo $c->Date_of_arrival ? date('d/m/Y', strtotime($c->Date_of_arrival)) : ''?></td>
				<td><?php echo e($c->consignee)?></td>
				<td><?php echo e($c->package)?></td>
				<td><?php echo e($c->qty.' / '.$c->qtytotal)?></td>
				<td><?php echo e($c->weight)?><?php if($c->reste !== NULL){ ?><br><small>reste apr&egrave;s d&eacute;groupage : <?php echo e($c->reste)?></small><?php } ?></td>
			</tr>
			<?php } ?>
			</tbody>
		</table>
		</div>
	</div>
	<div class="col-lg-4 col-md-12 col-xs-12">
		<div class="form-group">
			<label for="receveur">Colis livr&eacute; &agrave; (*):</label>
			<input type="text" class="form-control" id="receveur" name="receveur" minlength="2" maxlength="50" required>
		</div>
		<div class="form-group">
			<label for="nif">NIF:</label>
			<input type="text" class="form-control" id="nif" name="nif" maxlength="50">
		</div>
		<button type="button" class="btn btn-lg btn-success" data-livrer="f1"><i class="ace-icon fa fa-save"></i> Livrer ces colis</button>
	</div>
<?php echo form_close();?>
</div>
<?php }
if($livraison['degroupage']){ ?>
<div class="row">
<?php echo form_open('livraison/livrer2','id="f2" autocomplete="off"');?>
	<div class="col-lg-12">
		<h4>Colis d&eacute;group&eacute;s</h4>
		<div class="table-responsive">
		<table class="table table-bordered table-condensed">
			<thead><tr><th></th><th>Autorisation</th><th>AWB</th><th>AWB d&eacute;group&eacute;</th><th>Description</th><th>Poids (KG)</th><th>Colis livr&eacute; &agrave; (*):</th><th>NIF:</th><th>Livrer</th></tr></thead>
			<tbody>
			<?php foreach($livraison['degroupage'] as $i => $d){ $id = (int) $d->iddeg; ?>
			<tr>
				<td><?php echo $i + 1?></td>
				<td><?php echo e($d->autorisation)?></td>
				<td><?php echo e($d->idbuil)?></td>
				<td><?php echo e($d->nobuil)?></td>
				<td><?php echo e($d->description)?></td>
				<td><?php echo e($d->poids)?></td>
				<td><input type="text" class="form-control receveur-degroupe" name="receveur<?php echo $id?>" minlength="2" maxlength="50"></td>
				<td><input type="text" class="form-control" name="nif<?php echo $id?>" maxlength="50"></td>
				<td class="center"><input type="checkbox" class="choixcb" name="livrer[]" value="<?php echo $id?>"></td>
			</tr>
			<?php } ?>
			</tbody>
		</table>
		</div>
		<button type="button" class="btn btn-lg btn-success" data-livrer="f2"><i class="ace-icon fa fa-save"></i> Livrer les colis coch&eacute;s</button>
	</div>
<?php echo form_close();?>
</div>
<?php }
if($livraison['awbs']){ ?>
<p style="margin-top:12px"><button type="button" class="btn btn-sm btn-primary" id="vider"><i class="ace-icon fa fa-close"></i> Vider le tableau</button></p>
<?php } ?>