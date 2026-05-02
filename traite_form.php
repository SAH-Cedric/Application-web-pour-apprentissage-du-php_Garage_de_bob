<?php

	switch ($_POST['sexe']){
		case 'Masculin':
		case 'Feminin':
		case 'Autre' :
			echo <<<EOM
				<p align="center">Félicitations ! vous êtes de sexe {$_POST['sexe']}</p>
			EOM;
				
break;
	default:
		echo <<<EOM
			<p align="center">
		 <font color="red">ATTENTION :</font>Valeur incorrecte pour le sexe.</p>
	EOM;
		break;
	}
?>