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

$lessoc=explode(",",$lessoc);
$sql_isert="INSERT INTO societe_utilisateur
           (idUser ,idSoc) VALUES ";
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//==============================con tmp

if(isset($idRegenerer)){
	$code=random(5);
	//================================================Suppression casting
	$rs=mysql_query("UPDATE utilisateur  SET code_signature='$code',dateCode=NOW()
					WHERE id='".$_SESSION['util_gda_idUser']."'");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$sql="SELECT email,dateCode FROM utilisateur WHERE id = '".$_SESSION['util_gda_idUser']."'";
		$res=mysql_query($sql);
		echo mysql_error();
		if($user=mysql_fetch_object($res)){
			$mail=$user->email;
			$code_date=$user->dateCode;
		}
		$json['code_date']=DateFormatingN($code_date);
		$json['message']='Merci de vérifier votre boite mail ['.$mail.'] !';
		$sujet="SMARTFLOW : Code signature \n\n";
		$mesg='<html>
			<head><title>Signature SMARTFLOW</title>
		<body>';
		$mesg.='<p>Votre code signature est : <strong style="color:green">'.$code.'</strong>,
		<br> généré le : '.DateFormatingN($code_date).'.
		</p>';
		$mesg.="
		<br>Ceci est un message automatique, veuillez ne pas
		r&eacute;pondre directement &agrave; ce message.";
		$mesg.='</body></html>';
		$adresses=$mail;
		
		$mailing=notify_mail($sujet,$mesg,$adresses);	 
		if($mailing[0]=='erreur') {
			$json['erreur']=$mailing[1];
			die(json_encode($json));
		} else {
			$json['message']='Merci de vérifier votre boite mail ['.$mail.'] !';
			die(json_encode($json));
		}
		
	}
}
elseif(isset($idInfos)){
	//================================================Suppression casting
	$rs=mysql_query("UPDATE utilisateur  SET mot_passe='$Unouveau',dateMotDePasse=NOW()
					WHERE id=$idInfos AND mot_passe='".$Uancien."'");
	$nbre=mysql_affected_rows($con);
	if(!$nbre){
		$json["erreur"]='Ancien mot de passe incorrect!';
	}else{
		$json['message']='Mot de passe modifié!';
	}
}
elseif(isset($idSupp)){
	
	//================================================Suppression casting
	$rs=mysql_query("UPDATE utilisateur  SET desactive=1,date_desactiver=NOW()
					WHERE id=$idSupp
					");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Suppression effectuee avec succe!!';
	}
	}
else if(isset($idModif) && $idModif!=''){
	
//===============================Renvoyer une erreur (creer un element erreur)
	if($Uemail!='' && !VerifierAdresseMail($Uemail)){
	$json['erreur']='Veuillez saisir une adresse mail valide!!!!';
	die(json_encode($json));
	}
	//================================================Verification des doublons
	$sql_util="SELECT * FROM utilisateur 
	WHERE UPPER(login)=UPPER('".$Ulogin."') 
	AND id<>".$idModif."";
    $result_util = mysql_query($sql_util);
	if($util=mysql_fetch_object($result_util))
		{
			$json['erreur']='Ce login existe deja,veuillez saisir un autre!!';
			die(json_encode($json));
			
		}
	//=====================================pass modification
	if($Upass!='')
	$pass="mot_passe='".$Upass."' ,";
	else
	$pass='';
	//======================
	for($i=0;$i<count($lessoc);$i++)
				{			
				$sql_isert.="(".$idModif.",'".$lessoc[$i]."')";
				if($i<count($lessoc)-1){
				$sql_isert.=',';
				}
				}
	//================================================Modification user
	$rs=mysql_query("UPDATE utilisateur 
	SET nom='".$Unom."',login='$Ulogin',fonction='".addslashes($Ufonction)."',email='$Uemail' ,
	".$pass." idSociete='$Uste',profile=$Uprofile,desactive=$Udesactive,supp=$Usupp,histo='$histo',resp='$resp',
	validation=$Uvalidation,signataire='$Usignataire',idDepartement='$Udepartement',fichier_signature='$Usignature',
    signerParResp='$signerParResp',responsable='$Uresponsable',collaborateur='$Ucollaborateur',
	responsableStock='$responsableStock',controleGestion='$controleGestion',respAdministratif='$respAdministratif',
	idCategoriePersonnel ='$UcategorieP',devaliderDocSigne='$devalider'
	WHERE id=".$idModif."");
	
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$rs=mysql_query("DELETE FROM societe_utilisateur 
					WHERE idUser=$idModif
					");
		//die($sql_isert);
		$rsss=mysql_query($sql_isert);
		$json['message']='Modification effectue avec succe!!';
	}
	}
else{
//===============================Verifictaion adresse email
	if($Uemail!='' && !VerifierAdresseMail($Uemail)){
	$json['erreur']='Veuillez saisir une adresse mail valide!!!!';
	die(json_encode($json));
	}
	//=================================Verifictaion des doublons
	$sql_util="select * from utilisateur where UPPER(login)=UPPER('".$Ulogin."')";			   
    $result_util = mysql_query($sql_util);
	if($util=mysql_fetch_object($result_util))
		{
			
			$json['erreur']='Cet utilisateur existe deja,veuillez saisir un autre!!';
			die(json_encode($json));
			
		}
	//=================================Insertion user
	$rs=mysql_query("INSERT INTO utilisateur 
	SET nom='".$Unom."',login='$Ulogin',fonction='".addslashes($Ufonction)."',email='$Uemail' ,
	mot_passe='$Upass' ,idSociete='$Uste',	profile=$Uprofile,desactive=$Udesactive,histo='$histo',resp='$resp',
	validation=$Uvalidation,supp=$Usupp,signataire='$Usignataire',idDepartement='$Udepartement',fichier_signature='$Usignature',
    signerParResp='$signerParResp',responsable='$Uresponsable',collaborateur='$Ucollaborateur',
	responsableStock='$responsableStock',controleGestion='$controleGestion',respAdministratif='$respAdministratif',
	idCategoriePersonnel ='$UcategorieP',devaliderDocSigne='$devalider'
	");
	
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$idModif=mysql_insert_id();
	//======================
	for($i=0;$i<count($lessoc);$i++)
				{			
				$sql_isert.="(".$idModif.",'".$lessoc[$i]."')";
				if($i<count($lessoc)-1){
				$sql_isert.=',';
				}
				}
	
		$rsss=mysql_query($sql_isert);
		$json['message']='Insertion effectue avec succe!!';
	}
	}
echo(json_encode($json));
?>
