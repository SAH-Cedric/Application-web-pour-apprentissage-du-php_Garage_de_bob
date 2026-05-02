<?php
	if($_FILES['fichier']['error'] > 0){
		echo 'probleme :';
		switch($_FILES['fichier']['error']){
			case 1: echo 'le fichier dépasse upload_max_filesize'; break;
			case 2: echo 'le fichier dépasse max_file_size'; break;
			case 3: echo 'Dépôt incomplet'; break;
			case 4: echo "le dêpot n'a pas été effectué "; break; 
			case 5: echo " Depôt impossible: vous n'avez pas indiqué de répertoire temporaire"; break;
			case 6: echo "Echec du dépôt : impossible d'écrire sur le disque. "; break ;
		}exit;
	}	
 //le fichier possède t-il le bon type MIME ?
 if($_FILES['fichier']['type'] != 'text/plan'){
	echo "Problème: le fichier n'est pas dun text brut" ;
	exit;
}
//Placement du fichier à l'emplacement désiré
$fichier = '/depot/'.$_FILES['fichier']['name'];
if(is_upload_file($_FILES['fichier']['tmp_name'])) {
	if(!move_upload_file($_FILES['fichier']['tmp_name'],$fichier))
		echo "Probleme : impossible de déplacer le fichier dans son répertoire de destination";
	exit;
}
echo 'le fichier a été déposé correctement.<br /><br />;
//Suppression des éventuelles balises HTML et PHP du contenu du fichier
$contenu = file_get_contents($fichier);
$contenu = strip_tags($contenu);
file_put_contents($contenu);
fclose($fp);
//Affiche ce qui a été transféré
echo 'Previsualisation du contenu du fichier déposé ';
echo $contenu;
echo '<br /><hr />';
?>