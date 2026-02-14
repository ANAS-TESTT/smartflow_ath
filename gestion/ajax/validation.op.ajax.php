<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
extract($_POST);
//=======Initialisation document à signer
$docAnotifier='DA';
//===============Validation valideur
if(isset($devalidation) && $devalidation!=''){
	$sql="UPDATE bl_ent SET dateSGRefus='0000-00-00',heureSGRefus='00:00:00', idSGRefus=0 
		 WHERE id=$idModif ";
	}
else if(isset($validation)){
	
		//======Verification code signature
		$sql_user="SELECT code_signature,dateCode FROM utilisateur 
		WHERE id =".$_SESSION['util_gda_idUser']."";
		$res_user=mysql_query($sql_user);
		$user=mysql_fetch_object($res_user);
		$sign_code=$user->code_signature;
		$dateCode=DateFormatingN($user->dateCode);
		//die('nrows:'.$nrows);
		if(trim($codeSignature)!=$sign_code){
			$json["erreur"]='Code signature incorrecte, dernier code généré le :'.$dateCode;
			die(json_encode($json));
		}
	if($validation=='encours'){
		$sql="UPDATE ordre_paiement SET dateSignerVP=now(),
		idSignerVP=".$_SESSION['util_gda_idUser']." ,
		ipSignerVP='".$_SERVER['REMOTE_ADDR']."',
		statut='signerVP'
		 WHERE id='$idModif' ";
		$json['message']="Signature effectuée!";
			//=====Notifier DE pour signature
			$sujet="Ordre de paiement en attente de signature. \n\n";
			$mail_notif_sql="SELECT email 
			FROM utilisateur 
			WHERE signataire='tg'";
			$qui='TG';
			$docAnotifier='OP';
			$enteteMsg="OP en attente de signature.";
		
	}elseif($validation=='signerVP'){
			$sql="UPDATE ordre_paiement SET dateSignerTG=now(),
			idSignerTG=".$_SESSION['util_gda_idUser']." ,
			ipSignerTG='".$_SERVER['REMOTE_ADDR']."',
			statut='signerTG'
			 WHERE id='$idModif' ";
			//=====Pas de notification
			$sujet="";
		
		$json['message']="Signature effectuée!";
		
	}
}
$res=mysql_query($sql);
if(!$res){
		$json["erreur"]='Erreur bd : '.mysql_error();
}else{
				//============Notification
				if($sujet==''){
					die(json_encode($json));
				}
			//====Recuperation mail à notifier
				$mail_notif='';
				$res_mail=mysql_query($mail_notif_sql);
				if($recup=mysql_fetch_object($res_mail)){
					$mail_notif=$recup->email;
				}
				 $mesg='<html>
							<head><title>Notification SMARTFLOW</title>
						<body>';
					$sql_ent="SELECT op.*,CONCAT(u.nom) demandeur,GROUP_CONCAT(fa.nFacture SEPARATOR ',') factures,f.NomFrs frs
					FROM  ordre_paiement op LEFT JOIN op_factures fa ON op.id=fa.idOP
					LEFT JOIN utilisateur u ON u.id=op.idCreate
					LEFT JOIN fournisseur f ON f.codeFrs=op.idFrs
					WHERE op.id LIKE '".$idModif."'
					GROUP BY op.id";

				$res_ent=mysql_query($sql_ent);
				echo mysql_error();
				if($rech=mysql_fetch_object($res_ent)){
					$date=$rech->date;
					$demandeur=$rech->demandeur;
					$nDoc= $rech->id;
					$frs=$rech->frs;
					$objet=$rech->objetDepense;
					$statut=$rech->statut;
				}
				$adresses=array();
				if($mail_notif!='')
				array_push($adresses,$mail_notif);
				else{
					$json['erreur']="Notif impossible, email du ".$qui." non paramétré, veulliez contacter l'administrateur";
					die(json_encode($json));

				}
				//array_push($adresses,'aziz.elanzi@gmail.com');
				 $mesg.='
			 <div class="info" style="color:#C90; font-size:13;margin-bottom:15px; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
			 '.$enteteMsg.' </div>
			 <table border="0">
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Demandeur : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$demandeur.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Objet d&eacute;pense : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">'.$objet.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					N&deg; OP : </td>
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
					Fournisseur / Bénificiaire : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$frs.'</td>
				</tr>
			 </table>
		';
	
		$sql="SELECT f.*
			FROM  op_factures f 
			WHERE idOP=$idModif";
	$result =mysql_query($sql);
	echo (mysql_error());
	$nbre=mysql_num_rows($result);
	if($nbre>0){
		$mesg.="
		<table>
		<tr>
			<th>N° Facture</th>
			<th>Date</th>
			<th>Montant</th>
		</tr>";
		 while($table=mysql_fetch_object($result))
		  {

		  $alt++;
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";

		$mesg.='<tr>
			<td>'.$table->nFacture.'</td>
			<td>'.DateFormating($table->date).'</td>
			<td>'.ReformatterNbre($table->montant,2,'').'</td>
		</tr>';

		  }
	
			$mesg.="
			</table>";
	}
			$mesg.="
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
		} 		
				//=========== END send mail
			
		//============Fin notification
			
		}

echo(json_encode($json));
?>

