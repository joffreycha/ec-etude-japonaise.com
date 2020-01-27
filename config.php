<?php
try{
	//$BD = new PDO('mysql:host=localhost;dbname=sim','root','',array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES UTF8'));
	$BD = new PDO('mysql:host=mysql51-101.perso;dbname=editionsaikido','editionsic','ikumusubi59',array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES UTF8'));
}

catch(PDOException $e){
	echo "Erreur d'accès à la base de données";
	exit();
}

?>