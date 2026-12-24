<div class="page-header">
	<h1><small><i class="ace-icon fa fa-angle-double-right"></i> Historique des modifications</small></h1>
</div>
<div class="page-content">
	<ul class="nav nav-tabs" style="margin-bottom:12px">
		<li><a href="<?php echo base_url('audit')?>">Documents</a></li>
		<li class="active"><a href="<?php echo base_url('audit/historique')?>">Historique des modifications</a></li>
	</ul>
	<?php if( ! $disponible){ ?>
	<div class="alert alert-danger">L'historique n'est pas enregistr&eacute; : la migration application/sql/2026-12-23_corrections_tests.sql n'est pas appliqu&eacute;e sur cette base.</div>
	<?php } ?>
	<form autocomplete="off" class="form-inline" action="<?php echo base_url('audit/historique')?>" method="GET">
		<select class="form-control input-sm" name="type">
			<option value="">Tous les documents</option>
			<?php foreach($types as $k => $lib){ ?><option value="<?php echo $k?>"<?php echo $filtre['type'] === $k ? ' selected' : ''?>><?php echo e($lib)?></option><?php } ?>
		</select>
		<input type="text" class="form-control input-sm" name="reference" value="<?php echo e($filtre['reference'])?>" placeholder="AWB, vol, W/R, username">
		<input type="text" class="form-control input-sm" name="nom" value="<?php echo e($filtre['nom'])?>" placeholder="Modifi&eacute; par">
		<label>Du :</label> <input type="text" class="form-control input-sm" name="date1" value="<?php echo $filtre['date1'] ? date('d/m/Y', strtotime($filtre['date1'])) : ''?>" placeholder="jj/mm/aaaa" style="width:110px">
		<label>au :</label> <input type="text" class="form-control input-sm" name="date2" value="<?php echo $filtre['date2'] ? date('d/m/Y', strtotime($filtre['date2'])) : ''?>" placeholder="jj/mm/aaaa" style="width:110px">
		<button type="submit" class="btn btn-sm btn-primary"><i class="ace-icon fa fa-search"></i> Filtrer</button>
	</form>
	<br>
	<?php if(isset($sigco_pag)){ ?>
	<div class="sigco-pagination-barre"><?php echo $sigco_pag['selecteur']; ?>
		<span class="text-muted"><?php echo (int) $sigco_pag['total']; ?> ligne(s) &ndash; page <?php echo (int) $sigco_pag['page']; ?> / <?php echo (int) $sigco_pag['pages']; ?></span>
		<?php echo $sigco_pag['liens']; ?></div>
	<?php } ?>
	<div class="table-responsive">
	<table data-sigco-pagination="serveur" class="table table-striped table-condensed table-bordered table-hover">
		<thead><tr><th>Date</th><th>Utilisateur</th><th>Document</th><th>R&eacute;f&eacute;rence</th><th>Action</th><th>Champ</th><th>Avant</th><th>Apr&egrave;s</th></tr></thead>
		<tbody>
		<?php foreach($lignes as $l){ ?>
		<tr>
			<td style="white-space:nowrap"><?php echo e($l->date_action)?></td>
			<td><?php echo e($l->nom)?></td>
			<td><?php echo e(isset($types[$l->type_doc]) ? $types[$l->type_doc] : $l->type_doc)?></td>
			<td><strong><?php echo e($l->reference)?></strong></td>
			<td><?php echo e($l->action)?></td>
			<td><?php echo e($l->champ)?></td>
			<td style="word-break:break-word"><?php echo e($l->avant)?></td>
			<td style="word-break:break-word"><?php echo e($l->apres)?></td>
		</tr>
		<?php } if( ! $lignes){ ?>
		<tr><td colspan="8" class="text-center text-muted">Aucune modification enregistr&eacute;e pour ce filtre.</td></tr>
		<?php } ?>
		</tbody>
	</table>
	</div>
</div>