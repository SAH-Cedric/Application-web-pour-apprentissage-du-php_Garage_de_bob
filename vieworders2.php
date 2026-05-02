<?php
//Création d'un nom abrégé de variable
//$DOCUMENT_ROOT= $_SERVER['DOCUMENT_ROOT'];
?>
	<h1>Le garage de bob</h1>
	<h2>Commande clients</h2>
<?php
//Lecture du fichier complet

//chaque commande devient un élement du tableau

	$commandes= file("orders.txt");
//Compte le nombre de commande dans le tableau.
	$nbre_de_cdes = count($commandes);
	if ($nbre_de_cdes ==0){
	echo"<p><strong>Aucune commande en attente.Ressayez plus tard.</strong></p>";
	}
	echo "<table border=\"1\">\n";
	echo"<tr><th bgcolor=\"#CCCCFF\">Date commande</th>
	<th bgcolor=\"#CCCCFF\">Pneus</th>
	<th bgcolor=\"#CCCCFF\">Huiles</th>
	<th bgcolor=\"#CCCCFF\">Bouigies</th>
	<th bgcolor=\"#CCCCFF\">Total</th>
	<th bgcolor=\"#CCCCFF\">Adresse</th>
   </tr> ";
	for ($i = 0;$i< $nbre_de_cdes;$i++){
	//Découpage de chaque ligne
		$ligne= explode("\t", $commandes[$i]);
//on ne conserve que le nombre d'articles commandés
	$ligne[1]= intval($ligne[1]);
	$ligne[2]= intval($ligne[2]);
	$ligne[3]= intval($ligne[3]);
//Affiche chaque commande
	echo "<tr>
		<td>".$ligne[0]."</td>
		<td align=\"rigth\">".$ligne[1]."</td>
		<td align=\"rigth\">".$ligne[2]."</td>
		<td align=\"rigth\">".$ligne[3]."</td>
		<td align=\"rigth\">".$ligne[4]."</td>
		<td>".$ligne[5]."</td>
	<tr>";
}
echo "</table>";
?>











	