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
 if(isset($validation)){
	//==========Recuperation type achat
		$sql_ta="SELECT bc.typeAchat FROM commande br 
				LEFT JOIN commande bc ON br.idAncien=bc.nDocument  AND bc.typeDoc LIKE 'BC'
		WHERE br.nDocument LIKE '".$idModif."'";
	//die($sql_ta);
		$res_ta=mysql_query($sql_ta);
		$ta=mysql_fetch_object($res_ta);
		$typeAchat=$ta->typeAchat;
	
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
		$sql="UPDATE commande SET dateSignerRP=now(),
		idSignerRP=".$_SESSION['util_gda_idUser']." ,
		ipSignerRP='".$_SERVER['REMOTE_ADDR']."',
		etat='signerRP'
		 WHERE nDocument='$idModif' ";
		$json['message']="Signature effectuée!";
			//=====Notifier DE pour signature
			$sujet="PVR en attente de signature. \n\n";
		if($typeAchat=='Marchandise'){
			$mail_notif_sql="SELECT email 
			FROM utilisateur 
			WHERE responsableStock='1'";
			$qui='GS';
		}
		else{
			$mail_notif_sql="SELECT email 
			FROM utilisateur 
			WHERE signataire='de'";
			$qui='DE';
			
		}
			$docAnotifier='PVR';
			$enteteMsg="PVR en attente de signature.";
		
	}elseif($validation=='signerRP'){
		if($typeAchat=='Marchandise'){
			$sql="UPDATE commande SET dateSignerGS=now(),
			idSignerGS=".$_SESSION['util_gda_idUser']." ,
			ipSignerGS='".$_SERVER['REMOTE_ADDR']."',
			etat='signerGS'
			 WHERE nDocument='$idModif' ";
			//=====Notifier DE pour signature
			$sujet="PVR en attente de signature.";
			$docAnotifier='PVR';
			$mail_notif_sql="SELECT email 
			FROM utilisateur 
			WHERE signataire='de'";
			$qui='DE';
		}
		else{
			$sql="UPDATE commande SET dateSignerDE=now(),
			idSignerDE=".$_SESSION['util_gda_idUser']." ,
			ipSignerDE='".$_SERVER['REMOTE_ADDR']."',
			etat='signerDE'
			 WHERE nDocument='$idModif' ";
			//=====Pas de notification
			$sujet="";
		}
		$json['message']="Signature effectuée!";
		
	}elseif($validation=='signerGS'){
		
		$sql="UPDATE commande SET dateSignerDE=now(),
		idSignerDE=".$_SESSION['util_gda_idUser']." ,
		ipSignerDE='".$_SERVER['REMOTE_ADDR']."',
		etat='signerDE'
		 WHERE nDocument='$idModif' ";
		$json['message']="Signature effectuée!";
			//=====Notifier DE pour signature
			$sujet="";
	}
}
$res=mysql_query($sql);
echo mysql_error();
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
					$sql_ent="SELECT br.Demandeur demandeur,br.etat statut,
					f.NomFrs frs,br.date dateda,br.nDocument idbl,da.idCreate idDemandeur,
					br.observationDE observation_SG ,br.Objet_de_la_commande objet
					FROM  commande br LEFT JOIN fournisseur f ON f.codeFrs=br.idFrs
						LEFT JOIN commande bc ON br.idAncien=bc.nDocument
						LEFT JOIN bl_ent da  ON da.id=bc.idAncien
						LEFT JOIN utilisateur u ON u.id=da.idCreate
					WHERE br.nDocument LIKE '".$idModif."'
					GROUP BY br.nDocument";

				$res_ent=mysql_query($sql_ent);
				echo mysql_error();
				if($rech=mysql_fetch_object($res_ent)){
					$date=$rech->dateda;
					$demandeur=$rech->demandeur;
					$observation=$rech->observationSG;
					$nDoc= $rech->idbl;
					$frs=$rech->frs;
					$objet=$rech->objet;
					$statut=$rech->statut;
					$typeAchat=$rech->typeAchat;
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
			 </table>
		<table>
		<tr>
			<th>Référence</th>
			<th>Désignation</th>
			<th>Qte cmde</th>
			<th>Prix unitaire (TTC)</th>
			<th>Total TTC</th>
		</tr>';
		$sql="SELECT AR_Ref,Lignes_budgtaire code,DL_Design article,DL_Qte qte,
				DL_PrixUnitaire pu,DL_PrixUnitaire*DL_Qte AS  totalttc
					FROM commande_detail 
					WHERE nDocument LIKE  '$idModif'";
		
	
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
		} 		
				//=========== END send mail
			
		//============Fin notification
			
		}

echo(json_encode($json));
?>

