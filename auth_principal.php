<?php
session_start();
if (isset($_POST[’utilisateur’]) && isset($_POST[’mdp’])) {
  // Si l’utilisateur a essayé d’ouvrir une session
  $utilisateur = $_POST[’utilisateur’];
  $mdp = $_POST[’mdp’];

$db_conn = new mysqli(’localhost’, ’authweb’, ’authweb’, ’auth’);
  if (mysqli_connect_errno()) {
echo ’Échec de la connexion à la base : ’ . mysqli_connect_error();
   exit();
  }
  $requete = ’select * from utilisateurs_ok ’
           . "where nom = ’$utilisateur’ "
. " and mdp = sha1(’$mdp’)";
  $resultat = $db_conn->query($requete);
  if ($resultat->num_rows) { 
// s’il est enregistré dans la base de données
    $_SESSION[’utilisateur_ok’] = $utilisateur;
  }
  $db_conn->close();
}
?><html>
<body>
<h1>Accueil</h1>
<? 
  if (isset($_SESSION[’utilisateur_ok’])) {
    echo ’Bienvenue,’ . $_SESSION[’utilisateur_ok’] .’ <br />’;
    echo ’<a href="deconnexion.php">Déconnexion</a><br />’;
  } else {
    if (isset($utilisateur)) {
      // si sa tentative d’ouverture de session a échoué
      echo ’Connexion refusée.<br />’;
    } else {
      // l’utilisateur n’a pas de session ouverte
      echo "Vous n’êtes pas connecté.<br />";
    }
    // affichage du formulaire pour ouvrir la session 
echo ’<form method="post" action="auth_principal.php">’;
    echo ’<table>’;
echo ’<tr><td>Nom d’utilisateur :</td>’;
    echo ’<td><input type="text" name="utilisateur"></td></tr>’;
    echo ’<tr><td>Mot de passe :</td>’;
echo ’<td><input type="password" name="mdp"></td></tr>’;
    echo ’<tr><td colspan="2" align="center">’;
    echo ’<input type="submit" value="Connexion"></td></tr>’;
    echo ’</table></form>’;
  }
?>
<br>
<a href="membres_seuls.php">Section réservée aux membres</a>