<?php
include('includes/config.inc.php');
$req="select * from utilisateur";
$res=mysql_query($req);
while($r=mysql_fetch_object($res)){
	$a=rand(1,3);
	$b=rand(0,1);
	$new =$a.".";
	$new .= substr("$r->login", $b, $a);
	$new .= "+".$b;
	echo '<h2>'.$r->id." ".$r->nom." ".$r->prenom.": ".$new."</h2>"; 
	$rs=mysql_query("update utilisateur set mot_passe = '".$new."' where id= ".$r->id);
	if(!$rs){

					echo 'Erreur bd : '.mysql_error();

				}else{

					echo 'Ligne Modifiée!!';

				}
}
?>