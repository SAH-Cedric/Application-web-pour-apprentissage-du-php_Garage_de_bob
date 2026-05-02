<?php
//Demarrage d'une session et enregistrement d'une variable
	session_start();

	$_SESSION['var_sess'] = "Bonjour à tous!";
	echo '$_SESSION[\'var_sess\'] contient '.$_SESSION['var_sess'].'<br/>';
?>
<a href="page2.php">Page suivante</a>