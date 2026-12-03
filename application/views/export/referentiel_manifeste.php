<?php
/*
 * Bloc 03 - Gestion des referentiels du manifeste Export (droit a40) :
 * Points of Loading (villes de depart) et Country of Unloading (destinations).
 * Variables : $cfg (titre, urls...), $lignes (id, code, nom, statut), $sigco_pag.
 */
if(isset($_SESSION['droit']['a40']) and $_SESSION['droit']['a40']=="1"  ) {
}else{
	redirect('home/pas_access');
}
?>

<div class="page-header">
  <h1>
      <small>
        <i class="ace-icon fa fa-angle-double-right"></i>
        <?php echo e($cfg['titre']); ?>
      </small>
    </h1>
  </div>

	<div class="page-content">

    <?php if($this->session->flashdata('sms_point')){ ?>
    <div class="alert alert-info alert-dismissible" role="alert">
      <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <strong><?php echo e($this->session->flashdata('sms_point'));?></strong>
    </div>
    <?php } ?>

	<div class="row">
		<div class="col-sm-8">
			<form autocomplete="off" class="form-inline" action="<?php echo base_url().$cfg['url_ajouter']?>" method="POST">
				<div class="form-group">
					<input type="text" class="form-control input-sm" name="code" maxlength="10" placeholder="<?php echo e($cfg['ex_code']); ?>" style="width:130px;text-transform:uppercase" required>
				</div>
				<div class="form-group">
					<input type="text" class="form-control input-sm" name="nom" maxlength="100" placeholder="<?php echo e($cfg['ex_nom']); ?>" style="text-transform:uppercase" required>
				</div>
				<button type="submit" class="btn btn-sm btn-primary"><i class="ace-icon fa fa-plus"></i> Ajouter</button>
				<a class="btn btn-sm btn-default" href="<?php echo base_url()?>creer-un-manifeste"><i class="ace-icon fa fa-arrow-left"></i> Cr&eacute;er un manifeste</a>
			</form>
			<p class="text-muted" style="margin-top:6px"><i class="fa fa-info-circle"></i> <?php echo e($cfg['aide']); ?></p>
		</div>
	</div>

	<div class="row">
		<div class="col-sm-8">
			<?php if (isset($sigco_pag) && is_array($sigco_pag)) { ?>
			<div class="sigco-pagination-barre"><?php echo $sigco_pag['selecteur']; ?>
				<span class="text-muted"><?php echo (int) $sigco_pag['total']; ?> ligne(s) &ndash; page <?php echo (int) $sigco_pag['page']; ?> / <?php echo (int) $sigco_pag['pages']; ?></span>
				<?php echo $sigco_pag['liens']; ?></div>
			<?php } ?>
			<table data-sigco-pagination="serveur" class="table table-striped table-condensed table-bordered table-hover">
				<thead>
					<tr><th>#</th><th>Code</th><th><?php echo e($cfg['libelle']); ?></th><?php if ($cfg['type'] === 'loading') { ?><th>Country of Loading</th><?php } ?><th>Statut</th><th></th></tr>
				</thead>
				<tbody>
				<?php $r = (isset($sigco_pag) && is_array($sigco_pag)) ? $sigco_pag['offset'] : 0;
				foreach((isset($lignes) ? $lignes : array()) as $pt){ $r++; $fid = 'ref'.(int) $pt->id; ?>
					<tr class="<?php echo ($pt->statut == 1) ? '' : 'text-muted'; ?>">
						<td><?php echo $r; ?></td>
						<td><strong><?php echo e($pt->code); ?></strong></td>
						<td>
							<form id="<?php echo $fid; ?>" class="form-inline" action="<?php echo base_url().$cfg['url_modifier']?>" method="POST" style="margin:0">
								<input type="hidden" name="id" value="<?php echo (int) $pt->id; ?>">
								<input type="text" class="form-control input-sm" name="nom" maxlength="100" value="<?php echo e($pt->nom); ?>" style="text-transform:uppercase;min-width:200px" required>
							</form>
						</td>
						<?php if ($cfg['type'] === 'loading') { ?><td><?php echo e('HT'.strtoupper(preg_replace('/\s+/', '', $pt->code))); ?></td><?php } ?>
						<td>
							<select class="form-control input-sm" name="statut" form="<?php echo $fid; ?>">
								<option value="1"<?php echo ($pt->statut == 1) ? ' selected' : ''; ?>>Actif</option>
								<option value="0"<?php echo ($pt->statut == 1) ? '' : ' selected'; ?>>Inactif</option>
							</select>
						</td>
						<td><button type="submit" form="<?php echo $fid; ?>" class="btn btn-xs btn-success"><i class="ace-icon fa fa-save"></i> Enregistrer</button></td>
					</tr>
				<?php } ?>
				</tbody>
			</table>
			<?php if (isset($sigco_pag) && is_array($sigco_pag)) { ?>
			<div class="sigco-pagination-barre"><?php echo $sigco_pag['liens']; ?></div>
			<?php } ?>
			<p class="text-muted"><i class="fa fa-info-circle"></i> Une ligne inactive n'est plus propos&eacute;e dans les manifestes ; les manifestes existants la gardent.</p>
		</div>
	</div>

	</div><!-- /.page-content -->
