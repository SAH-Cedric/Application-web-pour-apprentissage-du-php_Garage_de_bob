<h1>Parcours</h1>
<?php
$rep = '/depots/';
$fichiers1 = scandir($rep);
$fichiers2 = scandir($rep, 1);
echo "<p>Le répertoire des dépots est $rep</p>";
echo '<p>Contenu du répertoire par ordre alphabétique croissant&nbsp;: 
</p><ul>';
foreach($fichiers1 as $fichier) {
  if($fichier != "." && $fichier != "..") {
    echo "<li>$fichier</li>";
  }
}
echo '</ul>';
echo "<p> Le répertoire des dépots est $rep</p>";
echo '<p> Contenu du répertoire par ordre alphabétique décroissant&nbsp;: 
</p><ul>';
foreach($fichiers2 as $fichier) {
  if($fichier != "." && $fichier != "..") {
    echo "<li>$fichier</li>";
  }
}
echo '</ul>';
?>