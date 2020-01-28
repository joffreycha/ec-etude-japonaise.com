<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="description" content="Actualités de l'Ecole d'Aikido traditionnel du Nord, qui propose une approche à la fois physique et spirituelle des cultures du Japon. Enseignement de l'aikidô et du seitai (forme de yoga), étude des textes du fondateur Morihei Ueshiba">
	<meta name="keywords" content="ecole,club,etude,cours,entrainement,ascese,japonaise,japonais,japon,aikido,ki,chi,energie,esprit,spirituel,spirituelle,âme,technique,corporelle,seitai,yoga,katsugen,undo,harmonie,bo,noguchi,haruchika,dojo,nord,lille,debeyre,lens,villeneuve d'ascq,universite,fac,faculte,lille3,recherche,geste,respiration,spontané,corps,structure,insconscient,jung,pauli,psychologie,philosophie,physique,physicien,psychologue,sensei,morihei,ueshiba,goi,masahisa,voie,traversi,bruno,blaize,fondateur,ffab,takemusu,aiki,paix,art,martial,martiaux,traditionnel,kagura,mai,danse,hikitsuchi,michio,bu,budo,edition,cenacle,psychique,psyche,alexandre,mercier,clemence,janvre,stephanie,ribery,joffrey,chassat,marielle,sirgue,seiichi,kurihara,jean,françois,bossaert,robin,delanssays,takahashi,hideo" lang="fr">
	<meta name="author" content="Joffrey CHASSAT">
	<link rel="shortcut icon" href="favicon.ico">
	
	<link href="style.css" rel="stylesheet" type="text/css" title="Style par défaut">
	<script src="script.js"></script> 
	
	<title>Etude japonaise - Actualite</title>
</head>

<body>
	
<?php include('menu.php') ?>

	<div id="corps">
		<h1>Actualité</h1>
			
			<div id="news">
			<?php
					$mois_francais = array ('janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre');

					//connexion à la base de données
					//$base = mysql_connect("localhost", "root", "");
					$base = mysql_connect("mysql51-101.perso", "editionsicaikido", "ikumusubi59");
					mysql_query("SET NAMES UTF8");//encodage utf-8
					//mysql_select_db("AIKIDO");
					mysql_select_db("editionsicaikido") or die (mysql_error()); // Sélection de la base;
					
					//lancement d'une requete qui prend toutes les news ordonnées par date (de la plus récente à la plus ancienne)
					$requete = mysql_query('SELECT * FROM news ORDER BY date_news DESC') or die('Erreur SQL !<br>'.$sql.'<br>'.mysql_error());
					
					// on compte le nombre de news stockées dans la base de données
					$nb_news = mysql_num_rows($requete);  
 
					if ($nb_news == 0) { 
						echo 'Aucune actualité';  
					}else {
						// si on a au moins une news, on l'affiche
						echo '<table>';
						while ($data = mysql_fetch_array($requete)) { 
 
						// on décompose la date
						sscanf($data['date_news'], "%4s-%2s-%2s %2s:%2s:%2s", $an, $mois, $jour, $heure, $min, $sec); 
 
						// on affiche les résultats
							//date
							echo '<tr><td class="bordure" colspan="2"><span class="italique">Le ' , $jour , '/' , $mois , '/' , $an , '</span></td></tr>';
							
							//s'il y a une photo, l'ajouter
							if ($data['photo_news'] != null) {
								echo '<tr><td>' . trim($data['contenu_news']) , '</td>';
								echo '<td class="image_news"><img src="images/' , htmlentities(trim($data['photo_news'])) , '" title="' , htmlentities(trim($data['titre_photo_news'])) , '" alt="' , htmlentities(trim($data['titre_photo_news'])) , '"></td></tr>';
							}else{
								echo '<tr><td colspan="2">' . trim($data['contenu_news']) , '</td></tr>';
							}
						}
						echo '</table>';						
					}  
								
				// on libère l'espace mémoire alloué à cette requête
				mysql_free_result ($requete);
 
				// on ferme la connexion à la base de données
				mysql_close (); 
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

			// On crꥠla miniature
			imagecopyresampled($destination, $source, 0, 0, 0, 0, $largeur_destination, $hauteur_destination, $largeur_source, $hauteur_source);

			// On enregistre la miniature sous le nom "mini_couchersoleil.jpg"
			imagejpeg($destination, 'images/mini_aiki.jpg');
*/
				?>

	<!--		<img src="images/mini_aiki.jpg" alt="Coucher de soleil"> -->

<!-- fin test miniature -->
			</div>
	</div>	
	
	
<?php include('bas.php') ?>