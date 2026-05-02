<?php
	//Accès à une variable de session et suppression de cette variable
	session_start();

	echo '$_SESSION[\'var_sess\']contient '.$_SESSION['var_sess'].'<br/>';
	unset($_SESSION['var_sess']);
?>
<a href="page3.php">Page suivante</a>