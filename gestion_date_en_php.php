//<?php
	//$maintenant = getdate();
	//print_r($maintenant);
//?>
<?php
 // Définition de la date sur laquelle sera fondé le calcul
 $jour = 18;
 $mois = 9;
 $annee = 1972;
 // La date de naissance doit être exprimée sous la forme MM JJ et AA
 // Obtention de l’étiquette Unix correspondant à la date de naissance
 $naissance_unix = mktime (0, 0, 0, $mois, $jour, $annee); 
 // Obtention de l’étiquette Unix correspondant à la date d’aujourd’hui 
 $maintenant_unix = time(); 
 // Calcul de la différence 
 $age_unix = $maintenant_unix - $naissance_unix; 
 // conversion des secondes en années
 $age = floor($age_unix / (365 * 24 * 60 * 60)); 
 echo "Vous avez $age ans.";
?>