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
		<h1>Actualit&eacute;</h1>
			<h2>Les derni&egrave;res nouvelles de votre club d&rsquo;aikido traditionnel.</h2>
				
				<p><strong>Une discipline pour tous, des techniques fluides, relaxation, concentration, recherche de l&rsquo;&eacute;nergie interne, 
				des initiations &agrave; la culture japonaise...</strong></p>
				<p><strong>Une seule inscription vous ouvre un acc&egrave;s &agrave; l&rsquo;ensemble des clubs de notre groupe.</strong></p>
				
				<p>&nbsp;</p><hr />
					
					<dt><i>News du 31 ao&ucirc;t 2010</i></dt><br />
					<dd><strong>Reprise des cours &agrave; Lens et &agrave; Lille le 15 septembre !</strong><br /><br />
					Les nouveaux horaires sont disponibles dans la rubrique <a href="club.php#clubs_horaires">Clubs et horaires</a>
					</dd>
					<p>&nbsp;</p><hr />
					
					<dt><i>News du 26 novembre 2009</i></dt><br />
					<dd><strong>Une conf&eacute;rence sera donn&eacute;e par <a href="club.php#enseignement">Bruno Traversi</a> le vendredi 27
					novembre &agrave; 21h &agrave; la Halle au Sucre, rue de la Halle &agrave; Lille.</strong><br /><br />
					
					<h3>La conception du corps chez Ueshiba Morihei</h3>
					
					Bruno Traversi s&rsquo;attachera &agrave; pr&eacute;senter les textes de Me Ueshiba &agrave; partir du
travail de traduction. La conf&eacute;rence sera suivie d&rsquo;un cours pour explorer par la
pratique les explications de Ueshiba Morihei.<br /><br />
 
Il s&rsquo;agira de pr&eacute;senter la conception du corps chez Ueshiba Morihei &agrave; partir des
explications qu&rsquo;il donne dans Takemusu Aiki. L&rsquo;ensemble des explications que
donne Me Ueshiba sur son art sont d&eacute;riv&eacute;es de sa conception du corps. Or,
celle-ci est tout &agrave; fait diff&eacute;rente de nos repr&eacute;sentations m&eacute;canistes
occidentales et modernes. Selon Ueshiba, le corps, dans sa pr&eacute;sence au monde et
dans sa gestuelle ne s&rsquo;inscrit pas dans une relation de causes &agrave; effets,
autrement dit, il ne s&rsquo;inscrit pas dans une relation temporelle et spatiale avec
les choses : le corps est "surgissant". Cette conception du corps permet de
comprendre pourquoi selon Ueshiba les techniques ne sont pas de l&rsquo;ordre du faire
mais du non-faire, c&rsquo;est-&agrave;-dire du "jaillissement".<br /><br />
 
La conf&eacute;rence s&rsquo;adresse aux pratiquants d&rsquo;aikido, d&eacute;butants ou confirm&eacute;s, mais
aussi &agrave; toute personne interess&eacute;e par la culture japonaise. Entr&eacute;e : 5 € .
Inscrivez vous &agrave; cette conf&eacute;rence en envoyant un e.mail avec vos nom et pr&eacute;nom &agrave;
contact@editionsducenacle.com<br /><br />
 
Bruno Traversi conduit une recherche en doctorat de philosophie &agrave; l&rsquo;Universit&eacute;
de Paris 10, notament sur la pens&eacute;e de Me Ueshiba. Il est &eacute;galement responsable
de la traduction en langue fran&ccedil;aise des &eacute;crits de Ueshiba, Takemusu Aiki, et
enseignant d&rsquo;aikido &agrave; l&rsquo;Universit&eacute; de Lille 3.</dd>
					<p>&nbsp;</p><hr />
					
					<dt><i>News du 6 septembre 2009</i></dt><br />
					<dd><strong>Reprise des cours &agrave; Lens le mercredi 16 septembre.</strong><br /><br />
					S&eacute;ance d&rsquo;essai pour l&rsquo;aikido : mercredi 16 septembre de 16h &agrave; 18h<br />
					Pour le yoga : 2 s&eacute;ances d&rsquo;essai mercredi 16 septembre &agrave; 17h et et samedi 19 &agrave; 12h30</dd>
					<p>&nbsp;</p><hr />
					
					<dt><i>News du 6 septembre 2009</i></dt><br />
					<dd><strong>Reprise des cours &agrave; Lille le lundi 14 septembre.</strong><br /><br />
					2 s&eacute;ances d&rsquo;essai pour l&rsquo;aikido : les lundi 14 et mercredi 16 septembre &agrave; 21h &agrave; la halle<br />
					Pour le yoga : 2 s&eacute;ances d&rsquo;essai lundi 14 &agrave; 18h30 et vendredi 18 &agrave; 21h &agrave; la halle</dd>
					<p>&nbsp;</p><hr />
					
					<dt><i>News du 18 ao&ucirc;t 2008</i></dt><br />
					<dd>Nouveau site en cours de construction</dd>
					<p>&nbsp;</p><hr />
					
					<dt><i>News du 21 juillet 2008</i></dt><br />
					<dd>Exposition sur l&rsquo;aikido de <a href="ueshiba.php" title="Ueshiba Morihei">Ueshiba Morihei</a> de 2008 &agrave; 2009,
					en partenariat avec l&rsquo;ambassade du Japon !</dd><br /><br />
						<a href="http://unevoixpourlapaix.fr/" target="_blank"><img src="images/banniere_expo.jpg" alt="site de l&rsquo;expo"></img></a>
						<p>&nbsp;</p>
			
				<?php
		/*
					mysql_connect("localhost", "root", "");
					mysql_select_db("AIKIDO");
					
					//prend les 5 dernières news
					$requete = mysql_query('SELECT * FROM NEWS ORDER BY num_news DESC LIMIT 0, 5');
				
					mysql_close();
			
					$mois_francais = array ('janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'setpembre', 'octobre', 'novembre', 'décembre');
					
					while ($donnees = mysql_fetch_array($requete))
						{
				?>
							<dl>
								<p>&nbsp;</p>
								<dt><i>Le <?php echo date('d ') . $mois_francais[date('m')-1] . date(' Y', $donnees['timestamp_news']); ?></i></dt><br />
								<dd>
									<?php
										// On enlève les éventuels antislash PUIS on crée les entrées en HTML (<br />)
										$contenu_news = nl2br(stripslashes($donnees['contenu_news']));
										echo $contenu_news;
									?>
								</dd><p>&nbsp;</p><hr />
								</dl>
				<?php
									}
		*/
				?>
			
<!--test miniature -->
				<?php
/*			
					$source = imagecreatefromjpeg("images/aiki.jpg"); // La photo est la source
			$destination = imagecreatetruecolor(200, 150); // On crée la miniature vide

			// Les fonctions imagesx et imagesy renvoient la largeur et la hauteur d'une image
			$largeur_source = imagesx($source);
			$hauteur_source = imagesy($source);
			$largeur_destination = imagesx($destination);
			$hauteur_destination = imagesy($destination);

			// On crée la miniature
			imagecopyresampled($destination, $source, 0, 0, 0, 0, $largeur_destination, $hauteur_destination, $largeur_source, $hauteur_source);

			// On enregistre la miniature sous le nom "mini_couchersoleil.jpg"
			imagejpeg($destination, 'images/mini_aiki.jpg');
*/
				?>

	<!--		<img src="images/mini_aiki.jpg" alt="Coucher de soleil" /> -->

<!-- fin test miniature -->

	</div>	
	
<?php }//fin switch ?>
	
<?php include('bas.php') ?>