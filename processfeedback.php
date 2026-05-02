<?php
	//Creation de nom abrégés pour les variables 
	$nom= $_POST['nom'];
	$email=$_POST['email'];
	$commentaire=$_POST['commentaire'];
	//Initialisation de quelques informations statiques
	$adresse_dest= "cedricsah80@gmail.com";
	$sujet ="MESSAGE PROVENANT DU SITE WEB";
	$contenu_message="Nom client : " .$nom."\n"."Email client : " .$email."\n". "Commentaire client :" .$commentaire. "\n";
	$adresse_exp="From: webserver@.com";
	if(isset($_POST['btn']) && $_POST['btn']=='Envoyez votre commentaire'{
		
		//Appel de la fonction mail() pour envoyer le courriel
		mail($adresse_dest,$sujet,$contenu_message,$adresse_exp);


	}
?>
<title>le garage de bob --Commentaire transmis</title>
<h1>Commentaire transmis</h1>
<p>Votre commentaire a éte envoyé</p>
