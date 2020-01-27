<?php include('haut.php') ?>
  
<?php
	switch ($_GET['langue'])
		{
		case 'anglais':
?>
	<div id="corps">
		<h1>Yoga</h1>	
			<p>&nbsp;</p>
			<p><strong>La forme de yoga que nous pratiquons, appel&eacute;e Katsugen&rsquo;undo,
				est une discipline japonaise fond&eacute;e
				par Noguchi. Katsugen&rsquo;undo
				signifie&nbsp;: &laquo;&nbsp;mouvement de l&rsquo;&eacute;nergie vitale&nbsp;&raquo;.</strong><br>

				Il vise &agrave; retrouver un corps &eacute;quilibr&eacute; (sei-tai) par le
				recouvrement d&rsquo;un &eacute;tat naturel o&ugrave; l&rsquo;&eacute;nergie
				vitale s&rsquo;&eacute;coule librement dans le corps.<br>

				Pour cela le pratiquant
				doit apprendre progressivement &agrave; &laquo;&nbsp;l&acirc;cher-prise&nbsp;&raquo;,
				pour faire l&rsquo;exp&eacute;rience du mouvement spontan&eacute; par
				laquelle le corps se trouve r&eacute;g&eacute;n&eacute;r&eacute;.<br>

				Les exercices, associant postures simples, respiration et visualisation, respectent
				le corps et ne demandent aucune pr&eacute;disposition particuli&egrave;re.
			</p>
	</div>
<?php
		break;
		case 'japonais':
?>
	<div id="corps">
		<h1>Yoga</h1>	
			<p>&nbsp;</p>
			<p>La forme de yoga que nous pratiquons, appel&eacute;e Katsugen&rsquo;undo,
				est une discipline japonaise fond&eacute;e
				par Noguchi. Katsugen&rsquo;undo
				signifie&nbsp;: &laquo;&nbsp;mouvement de l&rsquo;&eacute;nergie vitale&nbsp;&raquo;.<br>

				Il vise &agrave; retrouver un corps &eacute;quilibr&eacute; (sei-tai) par le
				recouvrement d&rsquo;un &eacute;tat naturel o&ugrave; l&rsquo;&eacute;nergie
				vitale s&rsquo;&eacute;coule librement dans le corps.<br>

				Pour cela le pratiquant
				doit apprendre progressivement &agrave; &laquo;&nbsp;l&acirc;cher-prise&nbsp;&raquo;,
				pour faire l&rsquo;exp&eacute;rience du mouvement spontan&eacute; par
				laquelle le corps se trouve r&eacute;g&eacute;n&eacute;r&eacute;.<br>

				Les exercices, associant postures simples, respiration et visualisation, respectent
				le corps et ne demandent aucune pr&eacute;disposition particuli&egrave;re.
			</p>
	</div>
<?php
		break;
		default://français
?>  
	<div id="corps">
		<h1>Yoga</h1>	
			<p>&nbsp;</p>
			<p><strong>La forme de yoga que nous pratiquons, appel&eacute;e Katsugen&rsquo;undo, est une discipline japonaise fond&eacute;e par Noguchi.
			Katsugen&rsquo;undo signifie&nbsp;:&nbsp;&laquo;&nbsp;mouvement de l&rsquo;&eacute;nergie vitale&nbsp;&raquo;.</strong><br><br>

			Il vise &agrave; retrouver un corps &eacute;quilibr&eacute; (sei-tai) par le recouvrement d&rsquo;un &eacute;tat naturel o&ugrave;
			l&rsquo;&eacute;nergie vitale s&rsquo;&eacute;coule librement dans le corps.<br><br>

			Pour cela le pratiquant doit apprendre progressivement &agrave; &laquo;&nbsp;l&acirc;cher-prise&nbsp;&raquo;, pour faire
			l&rsquo;exp&eacute;rience du mouvement spontan&eacute; par lequel le corps se trouve r&eacute;g&eacute;n&eacute;r&eacute;.<br><br>

			Les exercices, associant postures simples, respiration et visualisation, respectent le corps et ne demandent aucune
			pr&eacute;disposition particuli&egrave;re.<br /><br />
			
			<a href="club.php#clubs_horaires" title="horaires">Voir les horaires de yoga</a>
			</p>
			<p>&nbsp;</p>
	</div>
<?php }//fin switch langues ?>
	
<?php include('bas.php') ?>