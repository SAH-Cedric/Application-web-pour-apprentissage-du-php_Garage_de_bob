<?php
	$images= array('roue1.jpeg', 'bougie.jpeg', 'siege.jpeg','moteur.jpeg','phares.jpeg','levier.jpeg');
	shuffle($images);
?>
<h1>Le garage de Bob</h1>
	<div align="center">
	<table width='100%'>
		<tr>
<?php
for($i= 0;$i <3;$i++){
	echo'<td align="center"><img src=" ';
	echo $images[$i];
	echo ' " width="100" height="100"></td>';
	}
?>
		</tr>
		</table>
		</div>