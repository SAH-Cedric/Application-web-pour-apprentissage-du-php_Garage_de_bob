	
<h1> Le garage de Bob</h1>
<h2> Résultat de la commande</h2>

<?php
// Création de variables abrégées
	$qte_pneus= $_POST['qtepneus'];
	$qte_huiles= $_POST['qtehuiles'];
	$qte_bougies= $_POST['qtebougies'];
	$adresse= $_POST['adresse'];

	//$DOCUMENT_ROOT = $_SERVER['DOCUMENT_ROOT'];

// Affichage date
	$date = date('H:i, \l\e j-m-Y');
	echo '<p>Commande traitée à : ' . $date . '</p>';

	echo '<p>Récapitulatif de votre commande</p>';
	echo $qte_pneus . ' pneus<br />';
	echo $qte_huiles . ' bidons d\'huile<br />';
	echo $qte_bougies . ' bougies<br />';

// Total quantité
	$qte_total = $qte_pneus + $qte_huiles + $qte_bougies;
	echo 'Articles commandés : ' . $qte_total . '<br />';

	if ($qte_total == 0) {
  		echo "Vous n'avez inscrit aucun article ! <br />";
	} else {
   	 if ($qte_pneus > 0)
        	echo $qte_pneus . ' pneus<br />';
    	if ($qte_huiles > 0)
      		echo $qte_huiles . " bidons d'huile<br />";
  	if ($qte_bougies > 0)
        	echo $qte_bougies . ' bougies<br />';
}

// Calcul montant
	define('PRIX_PNEUS', 10000);
	define('PRIX_HUILES', 15500); 
	define('PRIX_BOUGIES', 155.25);

	$montant_total = 
     	 $qte_pneus * PRIX_PNEUS 
    	+ $qte_huiles * PRIX_HUILES 
    	+ $qte_bougies * PRIX_BOUGIES;

	echo 'Sous-total : ' . number_format($montant_total , 2) . ' FCFA<br />';

	$taux_taxe = 0.10;
	$montant_total = $montant_total * (1 + $taux_taxe);
	echo 'Total de la commande : ' . number_format($montant_total , 2) . ' FCFA<br />';
	echo 'Adresse de livraison : ' . $adresse . '<br />';

// Chaîne pour sauvegarde
$chaine_sortie = "$date\t$qte_pneus pneus\t$qte_huiles bidons d'huile\t$qte_bougies bougies\t$montant_total FCFA\t$adresse\n";

// Ouverture du fichier
$fp = fopen("orders.txt", 'w');
if (!$fp) {
    echo '<p><strong>Nous ne pouvons pas traiter votre commande pour le moment. Réessayez plus tard.</strong></p>';
    exit;
}

fwrite($fp, $chaine_sortie);
fclose($fp);

echo '<p>Commande sauvegardée.</p>';
?>


