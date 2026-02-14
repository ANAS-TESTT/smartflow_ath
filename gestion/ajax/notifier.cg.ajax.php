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
$adresses=array();
//========demandeur Adresse email
$sql_dem="SELECT dem.email,dem.idDepartement,nom,da.observationDE,da.observationCG,da.id
FROM  bl_ent da 
		LEFT JOIN utilisateur dem ON dem.id=da.idCreate
WHERE da.id='$da'";
$res_dem=mysql_query($sql_dem);
//die( mysql_error());
$dem_email='';
if($dem_ret=mysql_fetch_object($res_dem)){
	$DA=$dem_ret->id;
	$dem_email=$dem_ret->email;
	$idDept=$dem_ret->idDepartement;
	$nomDem=$dem_ret->nom;
	$observationDE=$dem_ret->observationDE;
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
$sql_ent="SELECT  s.RS AS societe,bl.dateda,bl.id AS idbl,user.nom AS demandeur,bl.id AS refda,bl.idValidDem,
					SUM(qte*pu) AS total,dateValidRP,bl.dateValidCG,bl.idValidRP,bl.idValidCG,bl.dateSignerRP,bl.dateSignerDE,
					bl.objetDem as objet, bl.observationDE as observationDE, 
					  f1.NomFrs  AS frs
					FROM bl_ent bl LEFT JOIN bl_detail bld ON bl.id=bld.idDA
					LEFT JOIN fournisseur f1 ON f1.codeFrs =bl.frs1
						LEFT JOIN utilisateur user ON user.id=bl.idCreate
						LEFT JOIN utilisateur valid  ON valid.id=bl.idValidDem 
						LEFT JOIN societe s ON s.id=bl.idSociete
					WHERE bl.id = '".$da."'";
$res_ent=mysql_query($sql_ent);
if($rech=mysql_fetch_object($res_ent)){
	$date=$rech->dateda;
	$demandeur=$rech->demandeur;
	$observation=$rech->observationDE;
	$nDoc= $rech->idbl;
	$frs=$rech->frs;
	$objet=$rech->objet;
	$statut=$rech->statut;
	$typeAchat=$rech->typeAchat;
}
if($_SESSION['util_gda_signataire']=='de'){
        $sujet="Notification SMARTFLOW : Observation DE \n\n";
	$qui='DE';
	$observation=$observationDE;
	//===Responsable Email
	$sql_cg="SELECT rp.email ,rp.nom
	FROM utilisateur rp 
	WHERE controleGestion='1'";
	$res_cg=mysql_query($sql_cg);
	echo mysql_error();
	if($cg=mysql_fetch_object($res_cg)){
		$cg_email=$cg->email;
		$nomCG=$cg->nom;
	}
	if($cg_email!='' )
        	array_push($adresses,$cg_email);
		else{
			$json['erreur']="Notif impossible, email de [".$nomCG."] non paramétré!";
			die(json_encode($json));
			
		}
}else{
		$qui='CG';
		$observation=$observationCG;
        $sujet="Notification SMARTFLOW : Observation CG \n\n";
}


     $mesg='<html>
	 			<head><title>Notification SMARTFLOW</title>
	 		<body>';
        $mesg.='
			 <div class="info" style="color:#C90; font-size:13;margin-bottom:15px; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
			 Vous avez une observation auprès du '.$qui.' &agrave; propos la demande d\'achat N°: '.$DA.' </div>';
		if($dem_email!='' )
        	array_push($adresses,$dem_email);
		else{
			$json['erreur']="Notif impossible, email de [".$nomDem."] non paramétré!";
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
					'.$observation.'
					</td>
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
					'.$nDoc.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Date : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.DateFormating($date).'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Fournisseur : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$frs.'</td>
				</tr>
			 </table>';
		$mesg.='
	<table>
		<tr>
			<th>Référence</th>
			<th>Désignation</th>
			<th>Qte cmde</th>
			<th>Prix unitaire (TTC)</th>
			<th>Total TTC</th>
		</tr>';

		$sql="SELECT  cb.code2,cb.libelle,bl.frs_check,bld.id,bld.unite,bld.pu ,bld.qte,e.designation evenement,
						bld.articleSaisi ,ar.nomArticle article,pu*qte as totalttc,pu1,pu2,pu3,pu4,bl.idCreate,
						bl.dateValidDem,bl.idValidDem,  bld.codeBudget as code, bl.statut,
						bld.familleArticle, cb.libelle AS codeBudget
						FROM bl_ent bl LEFT JOIN bl_detail bld ON bl.id=bld.idDA
						LEFT JOIN evenement e ON e.code=bld.evenement
						LEFT JOIN article ar ON ar.codeArticle=bld.article
						LEFT JOIN codebudget cb on cb.code2 = bld.codeBudget
						WHERE idDA= '$da'";

	$result =mysql_query($sql);
	echo (mysql_error());
	$nbre=mysql_num_rows($result);

		 while($table=mysql_fetch_object($result))
		  {

		  $alt++;
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";

		$mesg.='<tr>
			<td>'.$table->code.'</td>
			<td>'.($table->article).'</td>
			<td>'.ReformatterNbre($table->qte,2,'').'</td>
			<td>'.ReformatterNbre($table->pu,2,'').'</td>
			<td>'.ReformatterNbre($table->totalttc,2,'').'</td>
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
			$operation='Notification '.$qui;
			traceDocument($bc,$operation);
			$json['message']='Notification envoyée avec succès!';
			die(json_encode($json));
		}
		
?>