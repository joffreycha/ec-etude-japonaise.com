<?php
	switch ($_GET['langue'])
		{
		case 'anglais':
?>
	<div id="pied_de_page">
		<h1>Contact</h1>
			<p>
				Bruno Traversi<br/>
				T&eacute;l&eacute;phone fixe : 09 52 26 87 71<br/>
				Portable : 06 62 34 40 64<br/>
				Webmaster :<br/>
				<a href="" title="Webmaster">webmaster@etude-japonaise.com</a>
			</p>
	</div>
<?php
			break;
		case 'japonais':
?>
	<div id="pied_de_page">
		<h1>Contact</h1>
			<p>
				Bruno Traversi<br/>
				T&eacute;l&eacute;phone fixe : 09 52 26 87 71<br/>
				Portable : 06 62 34 40 64<br/>
				Webmaster :<br/>
				<a href="" title="Webmaster">webmaster@etude-japonaise.com</a>
			</p>
	</div>
<?php
			break;
		default://français
?>
	<div id="pied_de_page">
		<h1>Contact</h1>
			<!--<div id="pied_de_page1"><img src="images/univers.png"></img></div>-->
			<p>
				Bruno Traversi<br/>
				T&eacute;l&eacute;phone fixe : 09 52 26 87 71<br/>
				Portable : 06 62 34 40 64<br/>
				Webmaster :<br/>
				<a href="" title="Webmaster">webmaster@etude-japonaise.com</a>
			</p>
	</div>
<?php }//fin switch ?>

</body>
</html>