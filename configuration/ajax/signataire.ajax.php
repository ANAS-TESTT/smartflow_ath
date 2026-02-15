<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//=============================Tableau json
$json=array();
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="Session terminée, veuillez vous reconnectez SVP!!";
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//==============================con tmp

if(isset($idSupp)){
	//======================verification utilisation occurence
	$verif=verif(array('contratContractuel'),'signataire1',$idSupp);
	if($verif!=''){
		$json["erreur"]=$verif;
		die(json_encode($json));
		}
	$verif=verif(array('contratContractuel'),'signataire2',$idSupp);
	if($verif!=''){
		$json["erreur"]=$verif;
		die(json_encode($json));
		}
	//=======================Tracabilite
	//traceUtilisateur($_SESSION['util_smart_fifm_idUser'],'suppression','contrat',$idSupp,array('nomContrat'),'id');
	//================================================Suppression 
	$rs=mysql_query("DELETE FROM signataire  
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
	
	$sql_util="SELECT * FROM signataire 
	WHERE id<>".$idModif." AND (nomComplet LIKE '".addslashes($UnomComplet)."' )";
    $result_util = mysql_query($sql_util);
	if($util=mysql_fetch_object($result_util))
		{
			$json['erreur']='Existe deja,veuillez saisir un autre!!';
			die(json_encode($json));
			
		}
	
	//================================================Modification perso
	$rs=mysql_query("UPDATE signataire 
	SET	
	civilite='".addslashes($Ucivilite)."', nomComplet='".addslashes($UnomComplet)."', 
	fonction='".addslashes($Ufonction)."',
	 idModif=".$_SESSION['util_gda_idUser'].",	
	 dateModif='".date('Y-m-d')."',	heureModif='".date('H:i')."'
	WHERE id=".$idModif."");
	
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Modification effectuée avec succès!!';
	}
	}
else{
	//================================================Verification des doublons

	$sql_util="SELECT * FROM contractuel 
	WHERE nom LIKE '".addslashes($Unom)."' ".$verif;
	//die($sql_util);			   
    $result_util = mysql_query($sql_util);
	if($util=mysql_fetch_object($result_util))
		{
			
			$json['erreur']='Existe déja,veuillez saisir un autre!!';
			die(json_encode($json));
			
		}
	//=================================Insertion user

	$rs=mysql_query("INSERT INTO  signataire 
	SET	
	civilite='".addslashes($Ucivilite)."', nomComplet='".addslashes($UnomComplet)."', 
	fonction='".addslashes($Ufonction)."',
	 idCreate=".$_SESSION['util_gda_idUser'].",
	 dateCreate='".date('Y-m-d')."',	heureCreate='".date('H:i')."'
	");
		
	//=======================Tracabilite
	//traceUtilisateur($_SESSION['util_smart_fifm_idUser'],'ajout','contrat',mysql_insert_id(),NULL,'id');
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Insertion effectuée avec succès!!';
	}
	}
echo(json_encode($json));
?>
