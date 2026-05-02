<?php
  $rep_courant = ‘/depots/’;
  $fichier = basename($fichier);  // suppression du chemin pour des 
                                  // raisons de sécurité. 
  echo "<h1>Détails du fichier $fichier</h1>";
  $fichier = $rep_courant . $fichier; 
  echo "<h2>Informations sur le fichier</h2>";
  echo "Dernier accès : ".date("j F Y H:i", fileatime($fichier))
       . "<br />";
  echo "Dernière modification : ".date("j F Y H:i", filemtime($fichier))
       . "<br />";
  $utilisateur = posix_getpwuid(fileowner($fichier));
  echo "Propriétaire : " . $utilisateur[’name’] . "<br />";
  $groupe = posix_getgrgid(filegroup($fichier));
  echo "Groupe : " . $groupe[’name’] ."<br />";
  echo "Permissions : " . decoct(fileperms($fichier)) . "<br />";
  echo "Type : " . filetype($fichier) . "<br />";
  echo "Taille : " . filesize($fichier) . " octets<br />";
  echo ‘<h2>Tests sur le fichier</h2>’;
  echo "is_dir : " . (is_dir($fichier)? ’true’ : ’false’)."<br />";
  echo "is_executable : " . (is_executable($fichier)? ’true’ : ’false’) 
                          . "<br />";
  echo "is_file : " . (is_file($fichier)? ’true’ : ’false’)."<br/>";
  echo "is_link : " . (is_link($fichier)? ’true’ : ’false’)."<br />";
  echo "is_readable : " . (is_readable($fichier)? ’true’ : ’false’)
                        . "<br />";
  echo "is_writable : " . (is_writable($fichier)? ’true’ : ’false’)
                        . "<br />";
?>