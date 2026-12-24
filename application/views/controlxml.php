<?php require_once('tete.php');
if(isset($_SESSION['droit']['a2']) and $_SESSION['droit']['a2']=="1"){

}else{
	redirect('home/pas_access');
}
$seg = $manifeste['segment'];
$message = $this->session->flashdata('sms2');
?>
<div class="page-header">
	<h1>
		<a href="<?php echo base_url('import/manifest/i/ajouter/'.(int) $idxml)?>"><i class="fa fa-arrow-circle-left" aria-hidden="true">Back</i></a>
		<small><i class="ace-icon fa fa-angle-double-right"></i>Control XML : vol <strong><?php echo e($vol->custum)?></strong></small>
	</h1>
</div>
<div class="page-content">
	<?php if($message){ ?><div class="alert alert-danger"><strong><?php echo $message?></strong></div><?php } ?>
	<?php if($manifeste['erreurs']){ ?>
	<div class="alert alert-danger"><strong>Le manifeste ne peut pas &ecirc;tre enregistr&eacute; :</strong>
		<ul><?php foreach($manifeste['erreurs'] as $m){ ?><li><?php echo e($m)?></li><?php } ?></ul>
	</div>
	<?php } ?>

	<p>Totals XML</p>
	<table class="table table-bordered table-hover">
		<thead><tr><th class="center"></th><th class="center">Total AWB.</th><th class="center">Total PCS.</th><th class="center">Total Weight (KGS).</th></tr></thead>
		<tbody>
		<?php foreach(array('Calcul&eacute; dans les AWB' => $manifeste['calcule'], 'D&eacute;clar&eacute; (Segment)' => $manifeste['declare']) as $nom => $t){ if($t){ ?>
			<tr><td class="center"><?php echo $nom?></td><td class="center"><?php echo $t['awb']?></td><td class="center"><?php echo $t['colis']?></td><td class="center"><?php echo $t['poids']?></td></tr>
		<?php }} ?>
		</tbody>
	</table>
	<form method="post" action="<?php echo base_url('import/save')?>">
		<input type="hidden" name="id" value="<?php echo (int) $idxml?>">
		<?php if( ! $manifeste['erreurs']){ ?>
		<button class="btn btn-sm btn-primary" type="submit"><i class="ace-icon fa fa-save"></i> Sauvegarder</button>
		<?php } ?>
		<a class="btn btn-sm btn-default" href="<?php echo base_url('import/manifest/i/ajouter/'.(int) $idxml.'/corriger')?>"><i class="ace-icon fa fa-edit"></i> Modifier le XML</a>
		<a class="btn btn-sm btn-primary" href="<?php echo base_url()?>import/creer/i/ajouter"><i class="ace-icon fa fa-close"></i> Fermer</a>
	</form>
	<hr />

	<p>General segment</p>
	<div class="table-responsive">
	<table class="table table-bordered table-hover">
		<thead><tr>
			<th class="center">Date Reg.</th><th class="center">Arrival</th><th class="center">COC</th><th class="center">Flight No.</th><th class="center">Carrier No.</th>
			<th class="center">Carrier</th><th class="center">Departure No.</th><th class="center">Destination No.</th><th class="center">Transport code</th>
		</tr></thead>
		<tbody><tr>
			<?php foreach(array('Date_of_registration', 'Date_of_arrival', 'Customs_office_code', 'Voyage_number', 'Carrier_code', 'Carrier_name', 'Place_of_departure_code', 'Place_of_destination_code', 'Registration_number_of_transport_code') as $c){ ?>
			<td class="center"><?php echo e($seg[$c])?></td>
			<?php } ?>
		</tr></tbody>
	</table>
	</div>

	<p>AWB</p>
	<div class="table-responsive">
	<table class="table table-bordered table-hover">
		<thead><tr>
			<th class="center">Line number</th><th class="center">AWB No.</th><th class="center">Qty</th><th class="center">Nature of goods</th>
			<th class="center">Weight (KGS)</th><th class="center">Consignee</th><th class="center">Freight</th><th class="center">Currency</th>
		</tr></thead>
		<tbody>
		<?php foreach($manifeste['awbl'] as $l){ ?>
			<tr>
				<?php foreach(array('ligne', 'awbl', 'qty', 'package', 'weight', 'consignee', 'freight', 'currency') as $c){ ?>
				<td class="center"><?php echo e($l[$c])?></td>
				<?php } ?>
			</tr>
		<?php } ?>
		</tbody>
	</table>
	</div>
</div><!-- /.page-content -->
<?php require_once('pied.php');?>