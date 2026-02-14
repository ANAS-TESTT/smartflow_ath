<?php
header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin:*');
include("../includes/pagination.class.php");
//=============================Tableau json
//$json=array();
//=============================
if(!isset($page) || $page=='') $page=1;
//===============================Session morte
//==============================Extraire les variables du post
extract($_GET); 

//==============================Config connexion  a la base de données
include('../includes/config.inc.php');

//=========== societe filtre
$res_soc=mysql_query("SELECT idSoc FROM societe_utilisateur 
WHERE idUser='".$gda_idUser."'");
$i=mysql_num_rows($res_soc);
$lessociete='';
$j=0;
while($ret=mysql_fetch_object($res_soc)){
	$j++;
	$lessociete.=$ret->idSoc;
	if($j<$i) $lessociete.=',';
	}
if($lessociete!=''){
	if($Rste!='')
	$filtre_soc="  bl.idSociete IN(".$Rste.")";
	else
	$filtre_soc="  bl.idSociete IN(".$lessociete.")";
	
	}
else
{   
	$filtre_soc="  bl.idSociete = '".$gda_idSociete."'";	}


if($gda_signataire!=0 && $gda_validation==1){
	
	$filtre_add=" AND ((bl.idVP <> 0 AND bl.idSG <> 0 AND bl.idTR <> 0)
				AND dateValid<>'0000-00-00')";
	}
else if($gda_signataire==0 && $gda_validation==1){
	
	$filtre_add=" AND (dateValid<>'0000-00-00' AND idValid = ".$gda_idUser.")";
	}
else if($gda_signataire!=0){
	$filtre_add=" AND ((bl.idVP <> 0 AND bl.idSG <> 0 AND bl.idTR <> 0)
				AND dateValid<>'0000-00-00')";
	
	}
	$lignes='';
	$sql_nbre="
			SELECT DISTINCT s.RS AS societe,bl.dateda,bl.id AS idDA,user.nom AS user,bl.refda,bl.objetDem,bl.dateValid,bl.idValid,bl.idVP,bl.idSG,bl.idTR,
			case when bl.idVPRefus<>0 THEN 'img/notok.png'  
			WHEN bl.idVP=0 THEN 'img/wait.png' ELSE  'img/ok.png' END AS VP,
			case when  bl.idTRRefus<>0 THEN 'img/notok.png'
			WHEN bl.idTR=0 THEN 'img/wait.png' ELSE  'img/ok.png' END AS TR,
			case when  bl.idSGRefus<>0 THEN 'img/notok.png'  
			WHEN bl.idSG=0 THEN 'img/wait.png' ELSE  'img/ok.png' END AS SG,
			idVPRefus,idSGRefus,idTRRefus
			FROM bl_ent bl LEFT 
				JOIN utilisateur user ON user.id=bl.user_creat
				JOIN utilisateur valid  ON valid.id=bl.idValid 
				JOIN societe s ON s.id=bl.idSociete
			WHERE 	
				$filtre_soc
				$filtre_add
							
				
	";
	//die($sql_nbre);
	
	$result=$cnx->query($sql_nbre);
	$json =$result->fetchall();
	

echo(json_encode($json));
?>