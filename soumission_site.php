<h1>Résultats de la soumission du site</h1>
<?php
	//Extraction des données contenus dans les champs
$url = $_REQUEST['url'];
$email = $_REQUEST['email'];
	//vérification de l'url
$url = parse_url($url);
$hote =$url['host'];
if(!($ip = getaddrinfo($hote))){
	echo "L'IP de l'hote de L'URL n'est pas valide";
	exit;
}
echo "L'hote a l'adresse IP $ip <br />";
//vérification de l'adresse e-mail
$email = explode ('@',$email);
$hote_email = $email[1];
 // Notez que la fonction dns_get_mx() n’est pas "implémentée" dans 
  // les versions Windows de PHP
  if (!dns_get_mx($hote_email, $tab_mx)) {
echo "L’IP de l’hôte de l’adresse email n’est pas valide";
    exit;   
  } 
  echo "Le courrier est délivré via : ";
  foreach ($tab_mx as $mx) {
echo "$mx "; 
  }
  // Si une connexion a pu être établie, tout est correct
  echo "<br />Tous les détails fournis sont corrects.<br />";
  echo "Merci d’avoir proposé votre site.<br />"
       . "Il sera bientôt visité par un membre de notre équipe.";
  // En situation réelle, ajout du site dans la base de données 
  // des sites à visiter... 
?>