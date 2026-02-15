<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//=============================Tableau json

$json=array();

//==============================Config connexion  a la base de données

include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//===============================Session morte

if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="Session terminée, veuillez vous reconnectez SVP!!";
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 
if(isset($idSupp)){
	//======================verification utilisation occurence
	
	//=======================Tracabilite
//	traceUtilisateur($_SESSION['util_smart_fifm_idUser'],'suppression','departement',$idSupp,array('designation'),'id');
	//================================================Suppression 
	$rs=mysql_query("DELETE FROM categorie_personnel  
					WHERE id=$idSupp
					");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		
		$json['message']='Suppression effectuée avec succés!!';
	}
	}
else if(isset($idModif) && $idModif!=''){
	
	//================================================Verification des doublons
	$sql_util="SELECT * FROM categorie_personnel 
	WHERE UPPER(designation)=UPPER('".addslashes($Udesignation)."') 
	AND id<>".$idModif."";
    $result_util = mysql_query($sql_util);
	if($util=mysql_fetch_object($result_util))
		{
			$json['erreur']='Existe deja,veuillez saisir un autre!!';
			die(json_encode($json));
			
		}
	
	//=======================Tracabilite
	//traceUtilisateur($_SESSION['util_smart_fifm_idUser'],'modification','departement',$idModif,NULL,'id');
	//================================================Modification perso
	$rs=mysql_query("UPDATE categorie_personnel 
	SET designation='".addslashes($Udesignation)."',
	idModif=".$_SESSION['util_gda_idUser'].",	
	dateModif= NOW()
	WHERE id=".$idModif."");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Modification effectuée avec succès!!';
	}
	}
else{

	//=================================Verifictaion des doublons
	$sql_util="select * from categorie_personnel where UPPER(designation)=UPPER('".addslashes($Udesignation)."')";			   
    $result_util = mysql_query($sql_util);
	if($util=mysql_fetch_object($result_util))
		{
			
			$json['erreur']='Existe déja,veuillez saisir un autre!!';
			die(json_encode($json));
			
		}
	//=================================Insertion user
	
	$rs=mysql_query("INSERT INTO categorie_personnel 
	SET designation='".addslashes($Udesignation)."',
	 idCreate=".$_SESSION['util_gda_idUser']."
	");
	$last_inserted=mysql_insert_id();
	//=======================Tracabilite
	//traceUtilisateur($_SESSION['util_smart_fifm_idUser'],'ajout','departement',mysql_insert_id(),NULL,'id');
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Insertion effectuée avec succès!!';
		$json['last_inserted']=$last_inserted;
	}
	}
echo(json_encode($json));
?>
