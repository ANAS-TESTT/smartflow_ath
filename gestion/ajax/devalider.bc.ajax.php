<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//=============================Tableau json
$json=array();
//==============================Extraire les variables du post
extract($_POST); 
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//====================tri
if(isset($contratD) && $contratD!=''){
	$sql_ent="UPDATE contratcontractuel
	SET  signer='Non' ,dateSigner=null,signerTR='Non' ,dateSignerTR=null   
    WHERE id = '".$contratD."'";

	$res_ent=mysql_query($sql_ent);
echo mysql_error();
		if(!$res_ent) {
		   $json['erreur']='Erreur : '. mysql_error();
			die(json_encode($json));
		} else {
			traceDocument($contratD,'Dévalidation');
			$json['message']='Dévalidation effectuée avec succès!';
			die(json_encode($json));
		}
    
}else{
	//===devalidation BC
		$sql_ent="UPDATE `bl_ent` SET `idValidDem`=0,`dateValidDem`=null,`ipValidDem`='',`idValidRP`=0,
		`dateValidRP`=null,`ipValidRP`='',`idValidCG`=0,`dateValidCG`=null,`ipValidCG`='',
		`idSignerRP`=0,`dateSignerRP`=null,`ipSignerRP`='',termine='Non',
		`idSignerDE`=0,`dateSignerDE`=null,`ipSignerDE`='',`statut`='brouillon' WHERE id='$da'";
//die($sql_ent);
		$res_ent=mysql_query($sql_ent);
		echo mysql_error();
		if(!$res_ent) {
		   $json['erreur']='Erreur : '. mysql_error();
			die(json_encode($json));
		} else {		
			
$adresses=array();
//==================================================Notification demandeur(rp)
			//========demandeur Adresse email
$sql_dem="SELECT dem.email,dem.idDepartement,nom,da.observationCG,bc.nDocument
FROM commande bc LEFT JOIN bl_ent da ON da.id=bc.idAncien
		LEFT JOIN utilisateur dem ON dem.id=da.idCreate
WHERE bc.nDocument='$bc'";
$res_dem=mysql_query($sql_dem);
echo( mysql_error());
$dem_email='';
if($dem_ret=mysql_fetch_object($res_dem)){
	$bc=$dem_ret->nDocument;
	$dem_email=$dem_ret->email;
	$idDept=$dem_ret->idDepartement;
	$nomDem=$dem_ret->nom;
	$observationCG=$dem_ret->observationCG;
}
//===Responsable Email
$sql_resp="SELECT rp.email ,rp.nom
FROM utilisateur rp 
WHERE idDepartement='".$idDept."' 
AND rp.resp='1'";
$res_resp=mysql_query($sql_resp);
echo mysql_error();
if($resp=mysql_fetch_object($res_resp)){
	$rp_email=$resp->email;
	$nomRP=$resp->nom;
}
//===EMail CG
/*$sql_ConG="SELECT rp.email ,rp.nom
FROM utilisateur rp 
WHERE  rp.controleGestion='1'";
$res_ConG=mysql_query($sql_ConG);
echo mysql_error();
if($ConG=mysql_fetch_object($res_ConG)){
	$cg_email=$ConG->email;
	$nomCG=$ConG->nom;
}*/

     $mesg='<html>
	 			<head><title>Notification SMARTFLOW</title>
	 		<body>';
        $sujet="Notification SMARTFLOW : Dévalidation BC/DA \n\n";
		if($dem_email!='' )
        	array_push($adresses,$dem_email);
		else{
			$json['erreur']="Notif impossible, email de [".$nomDem."] non paramétré!";
			traceDocument($bc,$json['erreur']);
			die(json_encode($json));
			
		}
		/*if($cg_email!='' )
        	array_push($adresses,$cg_email);
		else{
			$json['erreur']="Notif impossible, email de [".$nomCG."] non paramétré!";
			die(json_encode($json));
			
		}*/
		if($rp_email!='' )
        	array_push($adresses,$rp_email);
		else{
			$json['erreur']="Notif impossible, email de [".$nomRP."] non paramétré!";
			traceDocument($bc,$json['erreur']);
			die(json_encode($json));
			
		}
	 $mesg.='
	 <div class="info" style="color:#C90; font-size:13;margin-bottom:15px; font-family:\'Lucida Sans Unicode\', 
	 \'Lucida Grande\', sans-serif">
			 La demande d\'achat n° <span style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\',
			 \'Lucida Grande\', sans-serif">'.$da.'</span> est dévalidée le '.date('Y-m-d H:i').' . </div>
	 <div class="info" style="color:#C90; font-size:13;margin-bottom:15px; font-family:\'Lucida Sans Unicode\', 
	 \'Lucida Grande\', sans-serif">
			 La commande  n° <span style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\',
			 \'Lucida Grande\', sans-serif">'.$bc.'</span> est dévalidée le '.date('Y-m-d H:i').' . </div>
			 
			 <table border="0">
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Observation CG: </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$observationCG.'</td>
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
			
			traceDocument($da,'Dévalidation','traceda');
			$sql_bc="DELETE FROM commande WHERE nDocument='$bc'";
			$res_bc=mysql_query($sql_bc);
			echo mysql_error();
			$sql_bc_det="DELETE FROM commande_detail WHERE nDocument='$bc'";
			$res_bc_detail=mysql_query($sql_bc_det);
			echo mysql_error();
			traceDocument($bc,'Dévalidation');
			$json['message']='Dévalidation effectuée avec succès!';
			die(json_encode($json));
		}
		}
}
?>