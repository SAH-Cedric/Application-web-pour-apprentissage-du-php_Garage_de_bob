<?php
// Définition du canevas
  $hauteur = 200;
  $largeur = 200;
  $im = imagecreatetruecolor($largeur, $hauteur);
  $blanc = imagecolorallocate ($im, 255, 255, 255);
  $bleu = imagecolorallocate ($im, 0, 0, 64);
// Dessin sur l’image 
  imagefill($im, 0, 0, $bleu);
  imageline($im, 0, 0, $largeur, $hauteur, $blanc);
  imagestring($im, 4, 50, 150, 'Ventes', $blanc);
// Production de l’image 
  Header ('Content-type: image/png');
  imagepng($im);
// Nettoyage des ressources 
  imagedestroy($im);
?>