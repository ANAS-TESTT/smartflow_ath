<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//=============================Tableau json
$json=array();
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="1";
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 

//==============================Config connexion  a la base de données
include('../includes/config.inc.php');
//==============================con tmp

if(isset($idSupp)){

	/////////////////#############   SUPPRESSION    ##################
		$rs=mysql_query("DELETE FROM paiement_effectue  
					WHERE 
					idOrdre=$idSupp ");
		$rs=mysql_query("DELETE FROM remunerations  
					WHERE 
					idOrdre=$idSupp ");
		$rs=mysql_query("DELETE FROM ordre_paiement  
					WHERE 
					id=$idSupp ");
	if(!$rs){
		$json["erreur"]='Erreur bd ou auccurence utilisée '.mysql_error();
	}else{
		$json['message']='Suppression effectuée avec succès!!';
	}
	}
else if(isset($idModif) && $idModif!=''){
	/////////////////#############   MODIFICATION    ##################	
	
	//================================================Verification des doublons
	$sql_util="SELECT * FROM ordre_paiement 
	WHERE UPPER(reference)=UPPER('".addslashes($reference)."') 
	
	AND id<>".$idModif."";
    $result_util = mysql_query($sql_util);
	if($util=mysql_fetch_object($result_util))
		{
			$json['erreur']='Existe deja,veuillez saisir un autre!!';
			die(json_encode($json));
			
		}											
	//================================================Modification 
	$sql="UPDATE  ordre_paiement 
	SET reference='".addslashes($reference)."',	idFrs='".($fournisseur)."',idContrat=$contrat,
	support='".addslashes($support)."',	dateOrdre='".($date)."',entite='".addslashes($entite)."',	
	designation='".addslashes($designation)."',	objetDepense='".addslashes($objet)."',	
	budget='".addslashes($budget)."',ligneBudgetaire='".addslashes($ligneBudgetaire)."',
	modeReglement='".addslashes($modeReglement)."', montantBrut='$montantBrut', 
	ir='$ir',compteBancaire='".addslashes($compteBancaire)."',piece='".addslashes($piece)."',
	idSociete='".$_SESSION['util_gda_idSociete']."',idModif='".$_SESSION['util_gda_idUser']."',
	dateModif='".date('Y-m-d')."',	heureModif='".date('H:i')."'
	WHERE id=".$idModif."";
	$rs=mysql_query($sql);
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Modification effectuée avec succès!!';
	}
	}
else{
	//================================================Verification des doublons
	$sql_util="SELECT * FROM ordre_paiement 
	WHERE UPPER(reference)=UPPER('".addslashes($reference)."') 
	";
    $result_util = mysql_query($sql_util);
	if($util=mysql_fetch_object($result_util))
		{
			$json['erreur']='Existe deja,veuillez saisir un autre!!';
			die(json_encode($json));
			
		}	
	//=================================Insertion 
	$sql="INSERT INTO   ordre_paiement 
	SET reference='".addslashes($reference)."',	idFrs='".($fournisseur)."',idContrat=$contrat,
	support='".addslashes($support)."',	dateOrdre='".($date)."',entite='".addslashes($entite)."',	
	designation='".addslashes($designation)."',	objetDepense='".addslashes($objet)."',	
	budget='".addslashes($budget)."',	ligneBudgetaire='".addslashes($ligneBudgetaire)."',
	modeReglement='".addslashes($modeReglement)."', montantBrut='$montantBrut', 
	ir='$ir',compteBancaire='".addslashes($compteBancaire)."',piece='".addslashes($piece)."',
	idSociete='".$_SESSION['util_gda_idSociete']."',	idCreate='".$_SESSION['util_gda_idUser']."',
	dateCreate='".date('Y-m-d')."',	heureCreate='".date('H:i')."'
	";
	//die($sql);
	$rs=mysql_query($sql);
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['idModif']=mysql_insert_id();
		$json['message']='Insertion effectuée avec succès!!';
	}
	}
echo(json_encode($json));
?>
