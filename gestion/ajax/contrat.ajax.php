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
	$rs=mysql_query("DELETE FROM contratContractuel  
					WHERE id=$idSupp
					");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Suppression effectuée avec succés!!';
	}
	}
elseif($signer!=''){
	//======Verification code signature
		$sql_user="SELECT code_signature,dateCode FROM utilisateur 
		WHERE id =".$_SESSION['util_gda_idUser']."";
	
		$res_user=mysql_query($sql_user);
		$user=mysql_fetch_object($res_user);
		$sign_code=$user->code_signature;
		$dateCode=DateFormatingN($user->dateCode);
		//die('nrows:'.$nrows);
		if((trim($codeSignature)=='')){
			$json["erreur"]='Code signature obligatoire!';
			die(json_encode($json));
		}
		if((trim($codeSignature)!=$sign_code)){
			$json["erreur"]='Code signature incorrecte, dernier code généré le :'.$dateCode;
			die(json_encode($json));
		}
	
	/*if($_SESSION['util_gda_signataire']=='tg'){
		$sql="UPDATE contratcontractuel 
		SET signerTR='Oui' ,dateSignerTR=NOW() ,ipSignerTR='".$_SERVER['REMOTE_ADDR']."'
		WHERE id='$signer' ";
	}else*/
		if($_SESSION['util_gda_signataire']=='de'){
		$sql="UPDATE contratcontractuel 
		SET signerDE='Oui' ,dateSignerDE=NOW() ,ipSignerDE='".$_SERVER['REMOTE_ADDR']."'
		WHERE id='$signer' ";
	}
	$res=mysql_query($sql);
	traceDocument($signer,'Signature contrat');
	echo mysql_error();
	$json['message']='Validation effectuée avec succès!';
	die(json_encode($json));
}
//====Devalidation contrat
elseif($devalider!=''){
	$add='';
	if($dataSign=='Oui'){
		$add=" , dateSignerDE=null,signerDE='Non',ipSignerDE=''";
	}
	$sql="UPDATE contratcontractuel 
		SET valid='Non' ,dateValid=null ,signerDE='Non',
		dateSignerDE=null,signerTR='Non',dateSignerTR=null
		$add
		WHERE id='$devalider' ";
	$res=mysql_query($sql);
	if(!$res){
		$json['erreur']="Erreur dévalidation, Merci de contacter l'administrateur!";
	}else{
		
			traceDocument($devalider,'Dévalidation contrat');
		$json['message']="Dévalidation effectuée avec succès!";		
	}
	die(json_encode($json));

}
//============Validation responsable
elseif($valider!=''){
	$sql="UPDATE contratcontractuel 
		SET valid='Oui' ,dateValid=NOW() 
		WHERE id='$valider' ";
	$res=mysql_query($sql);
	//========SG Adresse email
$sql_sg="SELECT email FROM utilisateur WHERE signataire = 'de'";
	$res_sg=mysql_query($sql_sg);
	//die( mysql_error());
	$sg_email='';
	if($sg_ret=mysql_fetch_object($res_sg)){
		$sg_email=$sg_ret->email;
	}
/*$sql_sg="SELECT email FROM utilisateur WHERE signataire = 'tg'";
	$res_sg=mysql_query($sql_sg);
	//die( mysql_error());
	$tg_email='';
	if($sg_ret=mysql_fetch_object($res_sg)){
		$tg_email=$sg_ret->email;
	}*/
	
	$adresses=array();
	
	if($sg_email!='')
        array_push($adresses,$sg_email);
		else{
			$json['erreur']="Notif impossible, email du DE non paramétré!";
			die(json_encode($json));
			
		}
	/*if($tg_email!='')
        array_push($adresses,$tg_email);
		else{
			$json['erreur']="Notif impossible, email du TG non paramétré!";
			die(json_encode($json));
			
		}*/
 	$sujet="Notification SMARTFLOW : Nouveau contrat à signer \n\n";
     $mesg='<html>
	 			<head><title>Notification SMARTFLOW</title>
	 		<body>';
	$sql_ent="SELECT c.*,cont.nom contractuel	,tc.nomContrat,u.nom demandeur	
			FROM  contratContractuel c JOIN contractuel cont ON cont.id=c.idContractuel	
			LEFT JOIN type_contrat tc ON tc.id=c.idContrat
			LEFT JOIN utilisateur u ON u.id=c.idCreate
			WHERE c.id = '".$valider."'";
	$res_ent=mysql_query($sql_ent);
	//die( mysql_error());
	if($ent=mysql_fetch_object($res_ent)){
		$prestataire=$ent->contractuel;
		$demandeur=$ent->demandeur;
		$nomContrat=$ent->nomContrat;
		$mission=$ent->mission;
		$typeHonoraire=$ent->typeHonoraire;
		$debut_contrat=DateFormating($ent->debut_contrat);
		$fin_contrat=DateFormating($ent->fin_contrat);
	}
	//array_push($adresses,'aziz.elanzi@gmail.com');
	 $mesg.='
			 <div class="info" style="color:#C90; font-size:13;margin-bottom:15px; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
			 Vous avez un contrat en attente de signature. </div>
			 <table border="0">
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Demandeur : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$demandeur.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Type : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$nomContrat.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Prestataire : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$prestataire.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Mission : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">'.$mission.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Date début : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$debut_contrat.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Date fin : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$fin_contrat.'</td>
				</tr>
			 </table>
		 <div>
		 </div>
			 ';
		 $mesg.="
		<br>Ceci est un message automatique, veuillez ne pas
		 r&eacute;pondre directement &agrave; ce message.";
		$mesg.='</body></html>';
	//die($mesg);
		$mailing=notify_mail($sujet,$mesg,$adresses);	 
		if($mailing[0]=='erreur') {
		   $json['erreur']=$mailing[1];
			die(json_encode($json));
		} else {
			traceDocument($valider,'Validation RA');
			$json['message']='Validation effectuée avec succès!';
			die(json_encode($json));
		}


}
//========Notification du responsable au resp administratif
else if(isset($idNotifierAdmins) && $idNotifierAdmins!=''){
	//===Maj observation
	
	/*if($_SESSION['util_gda_signataire']=='tg'){
		$sql="UPDATE contratcontractuel 
		SET observationTG='".addslashes($observationTG)."',
		valid='Non',dateValid=null,
		signerTR='Non',dateSignerTR=null
		WHERE id='$idNotifierAdmins' ";
		$observation=$observationTG;
		$qui='TG';
	}else*/
		if($_SESSION['util_gda_signataire']=='de'){
		$sql="UPDATE contratcontractuel 
		SET observationDE='".addslashes($observationDE)."',
		valid='Non',dateValid=null,
		signerDE='Non',dateSignerDE=null
		WHERE id='$idNotifierAdmins' ";
		$qui='DE';
		$observation=$observationDE;
	}
	$res=mysql_query($sql);
	echo mysql_error();
	//========SG Adresse email
$sql_sg="SELECT email FROM utilisateur WHERE respAdministratif = 1";
	$res_sg=mysql_query($sql_sg);
	//die( mysql_error());
	$sg_email='';
	if($sg_ret=mysql_fetch_object($res_sg)){
		$sg_email=$sg_ret->email;
	}
 	$sujet="Notification SMARTFLOW : Observation du ".$qui." \n\n";
     $mesg='<html>
	 			<head><title>Notification SMARTFLOW</title>
	 		<body>';
	$sql_ent="SELECT c.*,cont.nom contractuel	,tc.nomContrat,u.nom demandeur,u.email	
			FROM  contratContractuel c JOIN contractuel cont ON cont.id=c.idContractuel	
			LEFT JOIN type_contrat tc ON tc.id=c.idContrat
			LEFT JOIN utilisateur u ON u.id=c.idCreate
			WHERE c.id = '".$idNotifierAdmins."'";
	$res_ent=mysql_query($sql_ent);
	//die( mysql_error());
	if($ent=mysql_fetch_object($res_ent)){
		$prestataire=$ent->contractuel;
		$demandeur=$ent->demandeur;
		$nomContrat=$ent->nomContrat;
		$mission=$ent->mission;
		$typeHonoraire=$ent->typeHonoraire;
		$email=$ent->email;
		$debut_contrat=DateFormating($ent->debut_contrat);
		$fin_contrat=DateFormating($ent->fin_contrat);
	}
	$adresses=array();
	if($sg_email!=''){
        array_push($adresses,$sg_email);
        array_push($adresses,$email);
		}else{
			$json['erreur']="Notif impossible, email du responsable administratif non paramétré!";
			die(json_encode($json));
			
		}
	//array_push($adresses,'aziz.elanzi@gmail.com');
	 $mesg.='
			 <div class="info" style="color:#C90; font-size:13;margin-bottom:15px; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
			 Vous avez une observation auprès du '.$qui.'. </div>
			 <table border="0">
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Demandeur : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$demandeur.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Type : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$nomContrat.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Prestataire : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$prestataire.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Mission : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">'.$mission.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Date début : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$debut_contrat.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Date fin : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$fin_contrat.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Observation '.$qui.' : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$observation.'</td>
				</tr>
			 </table>
		 <div>
		 </div>
			 ';
		 $mesg.="
		<br>Ceci est un message automatique, veuillez ne pas
		 r&eacute;pondre directement &agrave; ce message.";
		$mesg.='</body></html>';
	//die($mesg);
		$mailing=notify_mail($sujet,$mesg,$adresses);	 
		if($mailing[0]=='erreur') {
		   $json['erreur']=$mailing[1];
			die(json_encode($json));
		} else {
			traceDocument($idNotifierAdmins,'Observation '.$qui);
			$json['message']='Notification envoyée avec succès!';
			die(json_encode($json));
		}


}
else if(isset($idNotifier) && $idNotifier!=''){
	//========SG Adresse email
$sql_sg="SELECT email FROM utilisateur WHERE respAdministratif = 1";
	$res_sg=mysql_query($sql_sg);
	//die( mysql_error());
	$sg_email='';
	if($sg_ret=mysql_fetch_object($res_sg)){
		$sg_email=$sg_ret->email;
	}
 	$sujet="Notification SMARTFLOW : Nouveau contrat à valider \n\n";
     $mesg='<html>
	 			<head><title>Notification SMARTFLOW</title>
	 		<body>';
	$sql_ent="SELECT c.*,cont.nom contractuel	,tc.nomContrat,u.nom demandeur	
			FROM  contratContractuel c JOIN contractuel cont ON cont.id=c.idContractuel	
			LEFT JOIN type_contrat tc ON tc.id=c.idContrat
			LEFT JOIN utilisateur u ON u.id=c.idCreate
			WHERE c.id = '".$idNotifier."'";
	$res_ent=mysql_query($sql_ent);
	//die( mysql_error());
	if($ent=mysql_fetch_object($res_ent)){
		$prestataire=$ent->contractuel;
		$demandeur=$ent->demandeur;
		$nomContrat=$ent->nomContrat;
		$mission=$ent->mission;
		$typeHonoraire=$ent->typeHonoraire;
		$debut_contrat=DateFormating($ent->debut_contrat);
		$fin_contrat=DateFormating($ent->fin_contrat);
	}
	$adresses=array();
	if($sg_email!='')
        array_push($adresses,$sg_email);
		else{
			$json['erreur']="Notif impossible, email du responsable administratif non paramétré!";
			die(json_encode($json));
			
		}
	//array_push($adresses,'aziz.elanzi@gmail.com');
	 $mesg.='
			 <div class="info" style="color:#C90; font-size:13;margin-bottom:15px; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
			 Vous avez un contrat en attente de validation. </div>
			 <table border="0">
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Demandeur : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$demandeur.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Type : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$nomContrat.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Prestataire : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$prestataire.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Mission : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">'.$mission.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Date début : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$debut_contrat.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Date fin : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$fin_contrat.'</td>
				</tr>
			 </table>
		 <div>
		 </div>
			 ';
		 $mesg.="
		<br>Ceci est un message automatique, veuillez ne pas
		 r&eacute;pondre directement &agrave; ce message.";
		$mesg.='</body></html>';
	//die($mesg);
		$mailing=notify_mail($sujet,$mesg,$adresses);	 
		if($mailing[0]=='erreur') {
		   $json['erreur']=$mailing[1];
			die(json_encode($json));
		} else {
			traceDocument($idNotifier,'Notification RA');
			$json['message']='Notification envoyée avec succès!';
			die(json_encode($json));
		}

}
else if(isset($idModif) && $idModif!=''){
	//=======================Tracabilite
	//traceUtilisateur($_SESSION['util_gda_idUser'],'modification','contrat',$idModif,NULL,'id');	
	
	//================================================Modification perso
	$sql="UPDATE contratContractuel 
	SET idContractuel='".addslashes($UidContractuel)."', idContrat='".addslashes($UidContrat)."', 
	mission='".addslashes($Umission)."',typeHonoraire='".addslashes($UtypeHonoraire)."',
	edition='".$Uedition."',edition_du='".$Uedition_du."',edition_au='".$Uedition_au."',
	edition_clm='".$UeditionCLM."',jrs='".$Ujrs."',idEdition='".$UeditionName."',
	idDevise='".$UidDevise."',	MiseAdispo='$MiseAdispo',
	debut_contrat='".addslashes($Udebut_contrat)."',fin_contrat='".addslashes($Ufin_contrat)."',
	duree='".addslashes($Uduree)."',montantBrut='".addslashes($UmontantBrut)."',montantNet='".addslashes($UmontantNet)."',
	fait_le='".addslashes($Ufait_le)."',fait_a='".addslashes($Ufait_a)."',
     mad_nom='".addslashes($Umad_nom)."',
	 -- mad_cin='".addslashes($Umad_cin)."',
    -- indemnite_transport='".$Uindemnite_transport."',indemnite_repas='".$Uindemnite_repas."',
    signataire1='".addslashes($Usignataire1)."',signataire2='".addslashes($Usignataire2)."',signataire3='".addslashes($Usignataire3)."',
	 idModif=".$_SESSION['util_gda_idUser'].",	
	 dateModif='".date('Y-m-d')."',	heureModif='".date('H:i')."'
	WHERE id=".$idModif." ";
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
	
	$rs=mysql_query("INSERT INTO  contratContractuel 
	SET idContractuel='".addslashes($UidContractuel)."', idContrat='".addslashes($UidContrat)."', 
	mission='".addslashes($Umission)."',typeHonoraire='".addslashes($UtypeHonoraire)."',
	edition='".$Uedition."',edition_du='".$Uedition_du."',edition_au='".$Uedition_au."', 
	edition_clm='".$UeditionCLM."',jrs='".$Ujrs."',idEdition='".$UeditionName."',
	idDevise='".$UidDevise."',MiseAdispo='$MiseAdispo',
	debut_contrat='".addslashes($Udebut_contrat)."',fin_contrat='".addslashes($Ufin_contrat)."',
	duree='".addslashes($Uduree)."',montantBrut='".addslashes($UmontantBrut)."',montantNet='".addslashes($UmontantNet)."',
	fait_le='".addslashes($Ufait_le)."',fait_a='".addslashes($Ufait_a)."',
	mad_nom='".addslashes($Umad_nom)."',
    -- mad_cin='".addslashes($Umad_cin)."',
    -- indemnite_transport='".$Uindemnite_transport."',indemnite_repas='".$Uindemnite_repas."',
    signataire1='".addslashes($Usignataire1)."',signataire2='".addslashes($Usignataire2)."',signataire3='".addslashes($Usignataire3)."',
	 idCreate=".$_SESSION['util_gda_idUser'].",
	 dateCreate='".date('Y-m-d')."',heureCreate='".date('H:i')."'");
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
