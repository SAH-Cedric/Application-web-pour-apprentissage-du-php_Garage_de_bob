<html>
<head>
  <title>Parcours de répertoires</title>
</head>
<body>
<h1>Parcours</h1>
<?php
  $rep_courant = '/depots/';
  $rep = opendir($rep_courant);
  echo "<p>Le répertoire des dépôts est $rep_courant</p>";
  echo '<p>Contenu du répertoire :</p><ul>';
  while (false !== ($fichier = readdir($rep))) {
// Supprime les deux entrées . et ..
      if ($fichier != "." && $fichier != "..") {
        echo "<li>$fichier</li>";
}
  }
  echo '</ul>';
  closedir($rep);
?>
</body>
</html