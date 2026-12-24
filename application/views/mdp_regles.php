<?php
/* Regles du mot de passe (librairie Auth), verifiees pendant la saisie des champs #nmp et #cnmp. */
$regles = get_instance()->auth->regles_mot_de_passe();
?>
<ul id="mdp_regles" class="list-unstyled" style="margin:6px 0 0" aria-live="polite">
	<?php foreach($regles as $r){ ?>
	<li data-motif="<?php echo e($r['motif'])?>" class="text-muted"><i class="fa fa-circle-o"></i> <?php echo e($r['texte'])?></li>
	<?php } ?>
	<li data-identique="1" class="text-muted"><i class="fa fa-circle-o"></i> les deux saisies sont identiques</li>
</ul>
<script>
document.addEventListener('DOMContentLoaded', function(){
	var mdp = document.getElementById('nmp'), conf = document.getElementById('cnmp');
	var lignes = document.querySelectorAll('#mdp_regles li');
	function verifier(){
		var manque = [], identique = mdp.value !== '' && mdp.value === conf.value;
		for(var i = 0; i < lignes.length; i++){
			var li = lignes[i], motif = li.getAttribute('data-motif');
			var ok = motif ? new RegExp(motif, 'su').test(mdp.value) : identique;
			var vide = motif ? mdp.value === '' : conf.value === '';
			li.className = vide ? 'text-muted' : (ok ? 'text-success' : 'text-danger');
			li.querySelector('i').className = 'fa ' + (vide ? 'fa-circle-o' : (ok ? 'fa-check' : 'fa-times'));
			if(motif && !ok){ manque.push(li.textContent.trim()); }
		}
		// le navigateur bloque l'envoi et affiche ce message
		mdp.setCustomValidity(mdp.value !== '' && manque.length ? 'Il manque : ' + manque.join(', ') + '.' : '');
		conf.setCustomValidity(conf.value !== '' && !identique ? 'Les mots de passe sont differents.' : '');
	}
	mdp.addEventListener('input', verifier);
	conf.addEventListener('input', verifier);
});
</script>