<?php
	$cookie_expire = time() + 365*24*3600;
	if (isset($_GET['langue']))
	{	
		setcookie('choix_langue', $_GET['langue'], $cookie_expire);
	}
	elseif (isset($_COOKIE['choix_langue']))
	{
		$_GET['langue'] = $_COOKIE['choix_langue'];
	}
	else//français par défaut
	{
		setcookie('choix_langue', 'francais', $cookie_expire);
		$_GET['langue'] = 'francais';
	}
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<meta name="Description" content="Aikido Nord propose une approche &agrave; la fois physique et spirituelle des cultures du japon. Enseignement de l'aikido et du seitai (forme de yoga), &eacute;tude des textes du fondateur Morihei Ueshiba" lang="fr">
	<meta name="keywords" content="&eacute;tude,etude,japonaise,japon,aikido,a&iuml;kido,seitai,yoga,nord,lille,arras,lens,touquet,villeneuve d&rsquo;ascq,universit&eacute;,sensei,morihei,ueshiba,goi,masahisa,traversi,blaize,fondateur,takemusu,aiki,paix,voix,etude,etudes,&eacute;tudes,art,martial,martiaux,traditionnel" lang="fr">
	<meta name="dc.keywords" content="&eacute;tude,japonaise,japon,aikido,a&iuml;kido,seitai,yoga,lille,arras,lens,touquet,villeneuve d'ascq,sensei,morihei,ueshiba,traversi,blaize,fondateur,etude,etudes,&eacute;tudes,japon,art,martial,martiaux,traditionnel"> 
	<meta name="abstract" content="Etude japonaise propose une approche &agrave; la fois physique et spirituelle des cultures du japon. Enseignement de l'aikido et du seitai (forme de yoga), &eacute;tude des textes du fondateur Morihei Ueshiba"> 
	<meta name="subject" content="Enseignement de l'aikido et du seitai (yoga), &eacute;tude des textes du fondateur Morihei Ueshiba">
	<meta name="author" content="Joffrey CHASSAT">
	<meta name="revisit-after" content="30 days"> 
	<meta name="identifier-url" content="http://www.etude-japonaise.com">
	<meta name="reply-to" content="info@eetude-japonaise.com">
	<meta name="publisher" content="Editions du C&eacute;nacle de France">
	<meta name="date-creation-ddmmyyyy" content="20062005">
	<meta name="Robots" content="all">
	<meta name="Rating" content="General">
	<meta http-equiv="VW96.OBJECT TYPE" content="Homepage">
	<meta name="Category" content="Homepage">
	<meta name="Page-topic" content="Homepage">
	<meta name="organization" content="Etude Japonaise Aikido">
	<meta name="contact" content="info@etude-japonaise.com">
	<meta name="contactName" content="TRAVERSI Bruno">
	<meta name="contactOrganization" content="TRAVERSI Bruno">
	<meta name="contactStreetAddress1" content="43 avenue du Peuple Belge">
	<meta name="contactZip" content="59000">
	<meta name="contactCity" content="LILLE">
	<meta name="contactState" content="France">
	<meta name="Classification" content="etudes, c&eacute;nacle, aikido, japon">
	<meta http-equiv="Content-Language" content="fr">
	<meta http-equiv="Content-type" content="text/html;charset=iso-8859-1">
	<meta name="location" content="France, FRANCE">
	<meta name="expires" content="never">
	<meta name="date-revision-ddmmyyyy" content="09102006">
	<meta name="Distribution" content="Global">
	<meta name="Audience" content="General">
	<meta http-equiv="Content-Style-Type" content="text/ccs">
	<title>Etude japonaise - Aikido Nord Club</title>
	
	<link href="index.css" rel="stylesheet" type="text/css" title="Style par d&eacute;faut">
	
	<script type="text/javascript">
		// Fonction destinée à remplacer le "LI:hover" pour IE 6
        sfHover = function() {
            var sfEls = document.getElementsByTagName("li");
            for (var i=0; i<sfEls.length; i++) {
				sfEls[i].onmouseover = function() {
                this.className = this.className.replace(new RegExp(" sfhover"), "");
                this.className += " sfhover";
              }
              sfEls[i].onmouseout = function() {
                this.className = this.className.replace(new RegExp(" sfhover"), "");
              }
             }
        }
        if (window.attachEvent) window.attachEvent("onload", sfHover);
        
		
		// Fonction destinée à remplacer le "LI:active" pour IE 6
        sfActive = function() {
            var sfEls = document.getElementsByTagName("ul");
            for (var i=0; i<sfEls.length; i++) {
				sfEls[i].onmousedown = function() {
                this.className = this.className.replace(new RegExp(" sfactive"), "");
	            this.className += " sfactive";
              }
			  sfEls[i].onmouseup = function() {
                this.className = this.className.replace(new RegExp(" sfactive"), "");
              }
             }
        }
        if (window.attachEvent) window.attachEvent("onload", sfActive);
		
		
		// Fonction destinée à remplacer le "LI:focus" pour IE 6
        sfFocus = function() {
            var sfEls = document.getElementsByTagName("ul");
            for (var i=0; i<sfEls.length; i++) {
				sfEls[i].onfocus = function() {
                this.className = this.className.replace(new RegExp(" sffocus"), "");
                this.className += " sffocus";
              }
              sfEls[i].onblur = function() {
                this.className = this.className.replace(new RegExp(" sffocus"), "");
              }
             }
        }
        if (window.attachEvent) window.attachEvent("onload", sfFocus);
    </script>
	
</head>

<body>	
	<div id="langue">
		<!--<p>
			<a href = "http://localhost<?php //echo $_SERVER['PHP_SELF'] ?>?langue=francais" title="Français"><img src="images/drapeau_france.png" title="Français" alt="FR" ></a>
			<a href = "http://localhost<?php //echo $_SERVER['PHP_SELF'] ?>?langue=anglais" title="Anglais"><img src="images/drapeau_ru.png" title="Anglais" alt="ENG" ></a>
			<a href = "http://localhost<?php //echo $_SERVER['PHP_SELF'] ?>?langue=japonais" title="Japonais"><img src="images/drapeau_japon.png" title="Japonais" alt="JP" ></a>
		</p>-->
	</div>
	
	<div id="en_tete"><a href="index.php"><img src="images/banniere_aikido.jpg" title="Accueil" alt="Accueil"></img></a>
		
	</div>

<?php
	switch ($_GET['langue'])
		{
		case 'anglais':
?>
	<div id="menu">
		<ul>
			<h3>MENU</h3>
				<li class="categorie"><a href="index.php" title="Home">Home</a></li>
				<li class="categorie"><a href="aikido.php" title="Aikid&ocirc;">Aikid&ocirc;</a></li>
				<li class="categorie"><a href="yoga.php" title="Yoga">Yoga</a></li>
				<li class="categorie"><a href="club.php" title="Clubs and hours">Club</a></li>
				<li class="categorie"><a href="stages.php" title="Stages">Stages</a></li>
				<li class="categorie"><a href="editions.php" title="Editions du Cénacle">Editions du Cénacle</a></li>
				<li class="categorie"><a href="bibliographie.php" title="Bibliography">Bibliography</a></li>
				<li class="categorie"><a href="liens.php" title="Links">Links</a></li>
		</ul>
	</div>
<?php
			break;
		case 'japonais':
?>
	<div id="menu">
		<ul>
			<h3>MENU</h3>
				<li class="categorie"><a href="index.php" title="Home">Home</a></li>
				<li class="categorie"><a href="aikido.php" title="Aikidô">Aikidô</a></li>
				<li class="categorie"><a href="yoga.php" title="Yoga">Yoga</a></li>
				<li class="categorie"><a href="club.php" title="Club et horaires">Club</a></li>
				<li class="categorie"><a href="stages.php" title="Stages">Stages</a></li>
				<li class="categorie"><a href="editions.php" title="Editions du Cénacle">Editions du Cénacle</a></li>
				<li class="categorie"><a href="bibliographie.php" title="Bibliographie">Bibliography</a></li>
				<li class="categorie"><a href="liens.php" title="Liens utiles">Links</a></li>
		</ul>
	</div>
<?php
		break;
		default://français
?>
	<!--MENU-->
	<div id="menu">
		<ul class="niveau1">
			<li><a href="index.php" title="Accueil">Accueil</a></li>
			
			<li><a href="aikido.php" title="Aikid&ocirc;">Aikid&ocirc;</a></li>
			
			<li><a href="yoga.php" title="Yoga">Yoga</a></li>
			
			<li><a href="ueshiba.php" title="Qui &eacute;tait Ueshiba Morihei">Ueshiba</a></li>
			
			<li><a href="club.php" title="Clubs et horaires">Clubs et horaires</a>
				<!--<ul class="niveau2">
					<li><a href="club.php#presentation">Pr&eacute;sentation</a></li>
					<li><a href="club.php#enseignement">Enseignement</a></li>
					<li><a href="club.php#clubs_horaires">Clubs et horaires</a></li>
					<hr />
					<li><a href="club.php#lille">Lille</a></li>
					<li><a href="club.php#lens">Lens</a></li>
					<li><a href="club.php#le_touquet">Le Touquet</a></li>
					<li><a href="club.php#brest">Brest</a></li>
					<li><a href="club.php#lille3">Universit&eacute; Lille3</a></li>	
				</ul>-->
			</li>
			
			<!--<li><a href="stages.php" title="Stages">Stages</a></li>-->
			
			<li><a href="partenaires.php" title="Les &Eacute;ditions du C&eacute;nacle et l&rsquo;association Japon & Culture">Partenaires</a></li>
			
			<li><a href="bibliographie.php" title="Bibliographie">Bibliographie</a></li>
			
			<li><a href="liens.php" title="Liens utiles">Liens</a>
				<!--<ul class="niveau2">
					<li><a href="telechargements.php">T&eacute;l&eacute;chargements</a></li>
					<li><a href="liens.php">Liens utiles</a></li>
					<li><a href="contact.php">Contact</a></li>
				</ul>-->
			</li>
		</ul>
	</div>
	
	<div id="cadre-annexe">
	<p>
		<a href="bibliographie.php#carnets" title="Les Carnets de Takemusu Aiki"><img src="images/carnet-01-mini.gif"></a>
		<br /><br />
		
		<a href="bibliographie.php#celuiqui" title="Goi Masahisa, Celui qui Unit Ciel et Terre - Les &Eacute;ditions du C&eacute;nacle"><img src="images/celui-qui-mini.gif"></a>
		<br /><br />
		
		<a href="ueshiba.php" title="Qui &eacute;tait Ueshiba Morihei"><img src="images/ueshiba_portrait-mini.gif"></a>
		<br /><br />
		
		<a href="bibliographie.php#takemusuII" title="Ueshiba Morihei, Takemusu Aiki II - Les &Eacute;ditions du C&eacute;nacle"><img src="images/takemusu-II-mini.gif"></a>
		<br /><br />
	</p>
	</div>
	
<?php }//fin switch ?>