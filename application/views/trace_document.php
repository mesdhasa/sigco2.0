<?php
/* Createur et dernier modificateur d'un document ($type_doc, $reference) : administrateurs (droit a42). */
if(sigco_voir_tracabilite()){
	$trace = get_instance()->historique->resume($type_doc, $reference);
?>
<div class="alert alert-info" style="padding:6px 10px;margin:6px 0;font-size:12px">
	<i class="fa fa-user"></i> Cr&eacute;&eacute; par <strong><?php echo $trace['creation'] ? e($trace['creation']->nom).'</strong> le '.e($trace['creation']->date_action) : 'non enregistr&eacute;</strong>'?>
	&nbsp;|&nbsp; <i class="fa fa-pencil"></i> Derni&egrave;re modification <strong><?php echo $trace['modification'] ? e($trace['modification']->nom).'</strong> le '.e($trace['modification']->date_action) : 'aucune enregistr&eacute;e</strong>'?>
	&nbsp;|&nbsp; <a href="<?php echo base_url('audit/historique').'?'.e(http_build_query(array('type' => $type_doc, 'reference' => $reference)))?>"><i class="fa fa-history"></i> Historique</a>
</div>
<?php } ?>