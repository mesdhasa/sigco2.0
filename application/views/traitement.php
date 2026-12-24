<?php require_once('tete.php');
if(isset($_SESSION['droit']['a2']) and $_SESSION['droit']['a2']=="1"){

}else{
	redirect('home');
}
$message = $this->session->flashdata('sms2');
?>
<div class="page-header">
	<h1>
		<a href="<?php echo base_url('import/creer/i/ajouter')?>"><i class="fa fa-arrow-circle-left" aria-hidden="true">Back</i></a>
		<small><i class="ace-icon fa fa-angle-double-right"></i>Traitement manifest : vol <strong><?php echo e($vol->custum)?></strong></small>
	</h1>
</div>
<div class="page-content">
	<div class="row">
		<div class="col-lg-12 col-md-12 col-xs-12">
			<?php if($message){ ?><div class="alert alert-danger"><strong><?php echo $message?></strong></div><?php } ?>
			<?php if( ! empty($erreurs)){ ?>
			<div class="alert alert-danger"><strong>Le manifeste ne peut pas &ecirc;tre import&eacute; :</strong>
				<ul><?php foreach($erreurs as $m){ ?><li><?php echo e($m)?></li><?php } ?></ul>
			</div>
			<?php } ?>
			<form enctype="multipart/form-data" action="<?php echo base_url('import/manifest/i/ajouter/'.(int) $id)?>" method="post" data-sigco-recharge="vierge">
				<div class="input-group">
					<input autocomplete="off" type="file" name="doc" accept=".xml,text/xml,application/xml" class="form-control" required />
					<span class="input-group-btn">
						<button class="btn btn-sm btn-primary" type="submit"><i class="ace-icon fa fa-search"></i> Uploader et contr&ocirc;ler</button>
						<a class="btn btn-sm btn-primary" style="margin-left:10px" href="<?php echo base_url()?>import/creer/i/ajouter"><i class="ace-icon fa fa-close"></i> Fermer</a>
					</span>
				</div>
			</form>
			<?php if($str !== ''){ ?>
			<hr />
			<form action="<?php echo base_url('import/manifest/i/ajouter/'.(int) $id)?>" method="post">
				<textarea name="ficxml" class="form-control" id="ficxml" cols="155" rows="30" autocomplete="off" spellcheck="false"><?php echo e($str)?></textarea>
				<button class="btn btn-sm btn-primary" type="submit"><i class="ace-icon fa fa-search"></i> Contr&ocirc;ler ce XML</button>
			</form>
			<?php } ?>
		</div>
	</div>
</div>
<?php require_once('pied.php');?>