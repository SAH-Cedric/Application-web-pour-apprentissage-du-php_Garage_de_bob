<?php
//Clôture de la session
	session_start();
	echo $_SESSION[\'var_sess\'] contient'.$_SESSION['var_sess'].'<br/>';

	session_destroy();
?>