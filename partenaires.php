<?php include('haut.php') ?>

<?php
	switch ($_GET['langue'])
		{
		case 'anglais':
			echo '<p>site en anglais</p>';
			break;
		case 'japonais':
			echo '<p>site en japonais</p>';
			break;
		default://français
?>   
    <div id="corps">
		<div id="editions">
			<h1>Les &Eacute;ditions du C&eacute;nacle de France</h1>
				<p>&nbsp;</p>
				<p>Les &Eacute;ditions du C&eacute;nacle sont une maison d&rsquo;&eacute;ditions lilloise sp&eacute;cialis&eacute;e sur le Japon. Elles
				sont directement attach&eacute;es au club d&rsquo;aikido. Bruno Traversi, responsable du club est &eacute;galement directeur de la
				maison d&rsquo;&eacute;dition. Les &Eacute;ditions du C&eacute;nacle ont en charge de traduire et de publier
				<a href="bibliographie.php#takemusuI">Takemusu Aiki</a>, unique ouvrage du fondateur de l&rsquo;aikido non encore traduit.
				</p>
				<p>Pour plus d&rsquo;informations consulter le site des <a href="http://www.editionsducenacle.com" target="_blank">&Eacute;ditions du C&eacute;nacle</a>.</p>

			<p>Contact : 
        
			<script language="JavaScript">
			<!--
			var name = "professionnel";
			var domain = "editionsducenacle.com";
			document.write('<a href=\"mailto:' + name + '@' + domain + '\">');
			document.write(name + '@' + domain + '</a>');
			// -->
			</script>
		<p>&nbsp;</p>
		</div>
		
		<hr />
		<div id="japon_culture">
			<h1>Japon & Culture</h1>
				<p>&nbsp;</p>
				<p>Pour tous ceux, enfants ou adultes, qui cherchent &agrave; apprendre le japonais, l&rsquo;Association Japon et Culture propose des
				cours de japonais originaux et sympathiques pour tous niveaux. L&rsquo;association organise aussi le test de kanji <em>kanji kentei</em>
				reconnu par le minist&egrave;re japonais de l&rsquo;&eacute;ducation et de la culture. Des soir&eacute;es franco-japonaises sont
				&eacute;galement organis&eacute;es pour favoriser les rencontres et les &eacute;changes entre Français et Japonais de la r&eacute;gion
				lilloise.
				</p>
				<p><a href="http://www.japon-culture.com" target="_blank">Association Japon & Culture</a></p>

		<p>&nbsp;</p>
		</div>
	</div>
<?php }//fin switch langues ?>

<?php include('bas.php') ?>