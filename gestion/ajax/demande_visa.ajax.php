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
	//=======================Tracabilite
	//traceUtilisateur($_SESSION['util_gda_idUser'],'suppression','contrat',$idSupp,array('nomContrat'),'id');
	//================================================Suppression 
	$rs=mysql_query("DELETE FROM demandevisa  
					WHERE id=$idSupp
					");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Suppression effectuée avec succés!!';
	}
	}
else if(isset($idModif) && $idModif!=''){
	//=======================Tracabilite
	//traceUtilisateur($_SESSION['util_gda_idUser'],'modification','contrat',$idModif,NULL,'id');
	//================================================Modification perso
	$sql="UPDATE demandevisa 
	SET date='".$Udate."',civilite='".$Ucivilite."',nom='".addslashes($Unom)."', prenom='".addslashes($Uprenom)."', 
	passeport='".addslashes($Upasseport)."',nationalite='".addslashes($Unationalite)."',fonction='".addslashes($Ufonction)."',
	edition='".$Uedition."',type_demande='".addslashes($Utype_demande)."',residence='".addslashes($Uresidence)."',
    a_qui='".addslashes($Ua_qui)."',listing='".addslashes($Ulisting)."',
	 idModif=".$_SESSION['util_gda_idUser']."
	WHERE id=".$idModif." AND signer='Non'";
	//echo $sql;
	$rs=mysql_query($sql);

	$json["idModif"]=$idModif;

	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Modification effectuée avec succès!!';
	}
	}
else{
	
	$rs=mysql_query("INSERT INTO  demandevisa 
	SET date='".$Udate."',civilite='".$Ucivilite."',nom='".addslashes($Unom)."', prenom='".addslashes($Uprenom)."', 
	passeport='".addslashes($Upasseport)."',nationalite='".addslashes($Unationalite)."',fonction='".addslashes($Ufonction)."',
	edition='".$Uedition."',type_demande='".addslashes($Utype_demande)."',residence='".addslashes($Uresidence)."',
    a_qui='".addslashes($Ua_qui)."',listing='".addslashes($Ulisting)."',
	 idCreate=".$_SESSION['util_gda_idUser']."");
	$json["idModif"]=mysql_insert_id();
	//=======================Tracabilite
	
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Insertion effectuée avec succès!!';
	}
	}
echo(json_encode($json));
?>
