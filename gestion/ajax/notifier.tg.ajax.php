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
//====================Tableau des adresses à notifier
$adresses=array();
if($_SESSION['util_gda_signataire']=='de'){
	//===Si DE qui notifie
	$sql_ent="UPDATE commande
	SET observationDE='".addslashes($observationDE)."'
			WHERE nDocument = '".$bc."'";
	$operation='Notification DE';
	$mail_notif_sql="SELECT email FROM utilisateur 
			WHERE signataire='tg'";
	$qui='DE';
	$observation=$observationDE;
}
else if($_SESSION['util_gda_signataire']=='tg'){
	//====Si TG qui notifie
	$sql_ent="UPDATE commande
	SET observationTG='".addslashes($observationTG)."'
			WHERE nDocument = '".$bc."'";
	$operation='Notification TG';
	$mail_notif_sql="SELECT email FROM utilisateur 
			WHERE signataire='de'";
	$qui='TG';
	$observation=$observationTG;


	$res_ent=mysql_query($sql_ent);

		if(!$res_ent) {
		   $json['erreur']='Erreur : '. mysql_error();
			die(json_encode($json));
		} else {
			traceDocument($bc,$operation);
		}
}
//========demandeur Adresse email
$sql_dem="SELECT dem.email,dem.idDepartement,nom,bc.observationTG,bc.observationDE,bc.nDocument
FROM commande bc LEFT JOIN bl_ent da ON da.id=bc.idAncien
		LEFT JOIN utilisateur dem ON dem.id=da.idCreate
WHERE bc.nDocument=$bc";
$res_dem=mysql_query($sql_dem);
//die( mysql_error());
$dem_email='';
if($dem_ret=mysql_fetch_object($res_dem)){
	$BC=$dem_ret->nDocument;
	$dem_email=$dem_ret->email;
	$idDept=$dem_ret->idDepartement;
	$nomDem=$dem_ret->nom;
	$observationTG=$dem_ret->observationTG;
	$observationDE=$dem_ret->observationDE;
}
$sql_ent="SELECT c.* ,f.NomFrs frs,u.nom demandeur,da.objetDem
	FROM commande c LEFT JOIN fournisseur f ON f.codeFrs=c.idFrs
	LEFT JOIN bl_ent da  ON da.id=c.idAncien
	LEFT JOIN utilisateur u ON u.id=da.idCreate
	WHERE c.nDocument LIKE '".$bc."'";
$res_ent=mysql_query($sql_ent);
if($ent=mysql_fetch_object($res_ent)){
	$Unbc=$ent->nDocument;
	$Udevise=$ent->devise;
	$UdateBC=$ent->date;
	$Ufournisseur=$ent->frs;
	$Utotal_ttc=$ent->total_ttc;
	$Uvalider=$ent->valider;
	$UdateValider=$ent->dateValider;
	$Usigner=$ent->signer;
	$UdateSigner=$ent->dateSigner;
	$demandeur=$ent->demandeur;
	$objet=$ent->objetDem;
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
//===Email CG
$sql_ConG="SELECT rp.email ,rp.nom
FROM utilisateur rp 
WHERE  rp.controleGestion='1'";
$res_ConG=mysql_query($sql_ConG);
echo mysql_error();
if($ConG=mysql_fetch_object($res_ConG)){
	$cg_email=$ConG->email;
	$nomCG=$ConG->nom;
}
//======Mail pour notifier DE si TG qui a initié la notification et vis versa

	$res_mail=mysql_query($mail_notif_sql);
	if($recup=mysql_fetch_object($res_mail)){
		if($recup->email!='') array_push($adresses,$recup->email);
	}
     $mesg='<html>
	 			<head><title>Notification SMARTFLOW</title>
	 		<body>';
        $sujet="Notification SMARTFLOW : Observation ".$qui." \n\n";
        $mesg.='
			 <div class="info" style="color:#C90; font-size:13;margin-bottom:15px; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
			 Vous avez une observation auprès du '.$qui.' &agrave; propos la commande N°: '.$BC.' </div>';
		if($dem_email!='' )
        	array_push($adresses,$dem_email);
		else{
			$json['erreur']="Notif impossible, email de [".$nomDem."] non paramétré!";
			die(json_encode($json));
			
		}
		if($cg_email!='' )
        	array_push($adresses,$cg_email);
		else{
			$json['erreur']="Notif impossible, email de [".$nomCG."] non paramétré!";
			die(json_encode($json));
			
		}
		if($rp_email!='' )
        	array_push($adresses,$rp_email);
		else{
			$json['erreur']="Notif impossible, email de [".$nomRP."] non paramétré!";
			die(json_encode($json));
			
		}
	 $mesg.='
			 <table border="0">
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Observation : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$observation.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Demandeur : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$demandeur.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Objet : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">'.$objet.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					N&deg; Document : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$Unbc.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Date : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.DateFormating($UdateBC).'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Fournisseur : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$Ufournisseur.'</td>
				</tr>
			 </table>
			<table>
			<tr>
				<th>Référence</th>
				<th>Désignation</th>
				<th>Qte cmde</th>
				<th>Prix unitaire (T	TC)</th>
				<th>Total TTC</th>
			</tr> 
			 ';
		 
		$sql="SELECT AR_Ref,DL_Design,DL_Qte,DL_PrixUnitaire,DL_PrixUnitaire*DL_Qte AS total_ttc
			FROM commande_detail 
			WHERE nDocument LIKE '$bc'";
		$result =mysql_query($sql);
		$nbre=mysql_num_rows($result);

		 while($table=mysql_fetch_object($result))
		  {

		  $alt++;
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";

		$mesg.='<tr>
			<td>'.$table->AR_Ref.'</td>
			<td>'.($table->DL_Design).'</td>
			<td>'.ReformatterNbre($table->DL_Qte,2,'').'</td>
			<td>'.ReformatterNbre($table->DL_PrixUnitaire,2,'').'</td>
			<td>'.ReformatterNbre($table->total_ttc,2,'').'</td>
		</tr>';

		  }
		$mesg.='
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
			$operation='Notification TG';
			traceDocument($bc,$operation);
			$json['message']='Notification envoyée avec succès!';
			die(json_encode($json));
		}
		
?>