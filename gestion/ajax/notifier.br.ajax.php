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
if(isset($br)){
 	$sujet="Notification SMARTFLOW : PVR à signer \n\n";
     $mesg='<html>
	 			<head><title>Notification SMARTFLOW</title>
	 		<body>';
		$sql_ent="SELECT br.* ,f.NomFrs frs,signataire.nom demandeur,da.objetDem,
        signataire.email emailRP, u.email emailDem
	FROM commande br LEFT JOIN fournisseur f ON f.codeFrs=br.idFrs
	LEFT JOIN commande bc ON br.idAncien=bc.nDocument
	LEFT JOIN bl_ent da  ON da.id=bc.idAncien
	LEFT JOIN utilisateur u ON u.id=da.idCreate
    LEFT JOIN utilisateur signataire ON signataire.id=u.responsable
	WHERE br.nDocument LIKE '".$br."'";
	$doc=$br;
}
//die($sql_ent);
	$res_ent=mysql_query($sql_ent);
	if($ent=mysql_fetch_object($res_ent)){
		$Unbc=$ent->nDocument;
		$Udevise=$ent->devise;
		$UdateBC=$ent->date;
		$Ufournisseur=$ent->frs;
		$Udevise=$ent->devise;
		$Utotal_ttc=$ent->total_ttc;
		$Uvalider=$ent->valider;
		$UdateValider=$ent->dateValider;
		$Usigner=$ent->signer;
		$UdateSigner=$ent->dateSigner;
		$demandeur=$ent->demandeur;
		$objet=$ent->objetDem;
		$emailRP=$ent->emailRP;
		$emailDem=$ent->emailDem;
	}
	$adresses=array();

	if($emailRP!='') array_push($adresses,$emailRP);
	if($emailDem!='') array_push($adresses,$emailDem);
	$text='Réception';
	$operation='Notification PVR';

			 $mesg.='
			 <div class="info" style="color:#C90; font-size:13;margin-bottom:15px; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
			 Bon de '.$text.' en attente de signature. </div>
			 <table border="0">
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
			WHERE nDocument LIKE '$doc'";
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
			$mesg.="
			</table>
		 <div>
		 </div>";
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
			
			traceDocument($doc,$operation);
			$sql="UPDATE commande 
				SET notifier='Oui' ,dateNotifier=NOW() ,ipNotifier='".$_SERVER['REMOTE_ADDR']."'
				WHERE nDocument='$doc' ";
			$result =mysql_query($sql);
			echo mysql_error();
			$json['message']='E-mail envoyé au demandeur et son responsable avec succès!';
			die(json_encode($json));
		}
?>