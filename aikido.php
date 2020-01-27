<?php include('haut.php') ?>

<?php
	switch ($_GET['langue'])
		{
		case 'anglais':
?>
	<div id="corps">
		<h1>Aikid&ocirc;</h1>
			<p>&nbsp;</p>
			<p><strong>L&rsquo;aikido est une discipline japonaise fond&eacute;e par <a href="ueshiba.php" title="Ueshiba Morihei">Ueshiba Morihei</a>.
			Etymologiquement ai-ki-do signifie : &laquo; la voie de l&rsquo;union avec le Ki &raquo;, le Ki &eacute;tant l&rsquo;&eacute;nergie
			spirituelle et vitale.</strong><br>
			L&rsquo;aikido vise donc l&rsquo;accomplissement de l&rsquo;&ecirc;tre humain, le d&eacute;veloppement de ses capacit&eacute;s tant sur
			le plan physique que sur celui de l&rsquo;esprit.<br />
			Son entra&icirc;nement est bas&eacute; sur l&rsquo;apprentissage d&rsquo;une gestuelle fluide, un travail sur la relaxation et la
			concentration.<br />
			L&rsquo;aikido ne demande aucune comp&eacute;tence particuli&egrave;re. Il peut &ecirc;tre abord&eacute; &agrave; tout &acirc;ge.
			</p>
	</div>
<?php
		break;
		case 'japonais':
?>
	<div id="corps">
		<h1>Aikidô</h1>
			<p>&nbsp;</p>
			<p>L&rsquo;aikido est une
					discipline japonaise fond&eacute;e par <a href="ueshiba.php" title="Ueshiba Morihei">Ueshiba Morihei</a>.
					Etymologiquement ai-ki-do signifie&nbsp;: &laquo;&nbsp;la voie de
					l&rsquo;union avec le Ki&nbsp;&raquo;, le Ki &eacute;tant l&rsquo;&eacute;nergie
					spirituelle et vitale.<br />

				L&rsquo;aikido vise donc
					l&rsquo;accomplissement de l&rsquo;&ecirc;tre humain, le d&eacute;veloppement
					de ses capacit&eacute;s tant sur le plan physique que sur celui de
					l&rsquo;esprit.<br />

				Son entra&icirc;nement est bas&eacute;
					sur l&rsquo;apprentissage d&rsquo;une gestuelle fluide, un travail sur la
					relaxation et la concentration.<br />

				L&rsquo;aikido ne
					demande aucune comp&eacute;tence particuli&egrave;re. Il peut &ecirc;tre
					abord&eacute; &agrave; tout &acirc;ge.</p>
	</div>
<?php
		break;
		default://français
?>
    <div id="corps">
		<h1>Aikid&ocirc;</h1>
			<p>&nbsp;</p>
			<p><strong>L&rsquo;aikido est une discipline japonaise fond&eacute;e par Ueshiba Morihei.
			Etymologiquement ai-ki-do signifie&nbsp;:&nbsp;&laquo;&nbsp;la voie de l&rsquo;union avec le Ki&nbsp;&raquo;, le Ki &eacute;tant l&rsquo;&eacute;nergie
			spirituelle et vitale.</strong><br /><br />
			
			L&rsquo;aikido vise donc l&rsquo;accomplissement de l&rsquo;&ecirc;tre humain, le d&eacute;veloppement de ses capacit&eacute;s tant sur
			le plan physique que sur celui de l&rsquo;esprit.<br /><br />
			
			Son entra&icirc;nement est bas&eacute; sur l&rsquo;apprentissage d&rsquo;une gestuelle fluide, un travail sur la relaxation et la
			concentration.<br /><br />
			
			L&rsquo;aikido ne demande aucune comp&eacute;tence particuli&egrave;re. Il peut &ecirc;tre abord&eacute; &agrave; tout &acirc;ge.<br /><br />
			
			<a href="club.php#clubs_horaires" title="horaires">Voir les horaires d&rsquo;aikido</a>
			</p>
			<p>&nbsp;</p>
	</div>
	
<?php }//fin switch langues ?>

<?php include('bas.php') ?>