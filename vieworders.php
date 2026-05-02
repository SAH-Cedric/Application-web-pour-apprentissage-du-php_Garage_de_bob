<?php
	//creation du nom de variable abrégé
	//$DOCUMENT_ROOT =$_SERVER['DOCUMENT_ROOT];
?>
<title>Le garage  de Bob - Commande des clients</title>
<h1>Le garage de Bob</h1>
<h2>Commande des clients</h2>
<?php
	$fp = fopen("orders.txt",'rb');
if(!$fp)
{	echo '<p><strong>Aucune commande en attente. Ressayez plus tard</strong></p>';
	exist;
}
while(!feof($fp))
{
	$commande =fgets($fp,999);
	echo $commande.'<br />';
}
fclose($fp);
?>
