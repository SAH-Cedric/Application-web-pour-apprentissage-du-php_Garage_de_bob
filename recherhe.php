
<?php
// Choix de la cotation 
$symbole = 'AMZN';
echo "<h1>Cotation de $symbole</h1>";
$url = "http://finance.yahoo.com/d/
quotes.csv?s=$symbole&e=.csv&f=sl1d1t1c1ohg";
if (!($contenu = file_get_contents($url))) {
    die("Impossible d’ouvrir $url");
}
// Extraction des données pertinente 
list($symbole, $cote, $date, $heure) = explode(’,’, $contenu);
$date = trim($date, '"');
$heure = trim($heure, '"');
echo "<p>$symbole était vendu à $cote</p>";
echo "<p>Cote actuelle du $date, à $heure</p>";
// Cite la source 
echo "<p>Ces informations ont été obtenues à partir de<br />" .
"<a href=\"$url\">$url</a></p>";
?>