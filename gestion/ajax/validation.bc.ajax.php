<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
extract($_POST);
//===============Validation valideur
/*if(isset($devalidation) && $devalidation!=''){
	$sql="UPDATE bl_ent SET dateSGRefus='0000-00-00',heureSGRefus='00:00:00', idSGRefus=0 
		 WHERE id=$idModif ";
	}
else */
	if(isset($validation)){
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
		$sujet='';
	if($validation=='encours'){
		$sql="UPDATE commande SET dateSignerTG=now(),
		idSignerTG=".$_SESSION['util_gda_idUser']." ,
		ipSignerTG='".$_SERVER['REMOTE_ADDR']."',
		etat='signerTG'
		 WHERE nDocument=$idModif ";
		$json['message']="Signature effectuée!";
			//=====Notifier DE pour signature
			$sujet="Notification SMARTFLOW : BC à signer \n\n";
			$mail_notif_sql="SELECT email emailDE 
			FROM utilisateur 
			WHERE signataire='de'";
			$qui='DE';
			$enteteMsg="BC en attente de signature DE.";
				traceDocument($idModif,'Signature TG');
	}elseif($validation=='signerTG'){
		
		$sql="UPDATE commande SET dateSignerDE=now(),
		idSignerDE=".$_SESSION['util_gda_idUser']." ,
		ipSignerDE='".$_SERVER['REMOTE_ADDR']."',
		etat='signerDE'
		 WHERE nDocument=$idModif ";
		$json['message']="Signature effectuée!";
			$sujet="Notification SMARTFLOW : BC signé par DE \n\n";
			$enteteMsg="BC signé par DE.";
				traceDocument($idModif,'Signature DE');
			
	}
}
$res=mysql_query($sql);
if(!$res){
		$json["erreur"]='Erreur bd : '.mysql_error();
}else{
	//========
				
			//====Recuperation mail à notifier
				$mail_notif='';
				 $mesg='<html>
							<head><title>Notification SMARTFLOW</title>
						<body>';
					$sql_ent="SELECT c.Demandeur demandeur,c.etat statut,da.idDept,user.email emailDem,
					f.NomFrs frs,c.date dateda,c.nDocument idbl,c.nDocument refda,da.idCreate idDemandeur,
					c.observationDE ,c.Objet_de_la_commande objet
					FROM commande c LEFT JOIN fournisseur f ON f.codeFrs=c.idFrs
					LEFT JOIN bl_ent da ON da.id=c.idAncien
					LEFT JOIN utilisateur user ON user.id=da.idCreate
					LEFT JOIN documents_bl docs ON docs.`idBL` = da.id
					WHERE c.nDocument LIKE '".$idModif."'
					GROUP BY c.nDocument";

				$res_ent=mysql_query($sql_ent);
				echo mysql_error();
				if($rech=mysql_fetch_object($res_ent)){
					$date=$rech->dateda;
					$demandeur=$rech->demandeur;
					$observation=$rech->observationDE;
					$nDoc= $rech->idbl;
					$frs=$rech->frs;
					$objet=$rech->objet;
					$statut=$rech->statut;
					$typeAchat=$rech->typeAchat;
					$idDept=$rech->idDept;
					//============Notification
					if($qui=='DE'){
						$res_mail=mysql_query($mail_notif_sql);
						if($recup=mysql_fetch_object($res_mail)){
							$mail_notif=$recup->emailDE;
						}
					}else{
						$mail_notif=$rech->emailDem;
					}
				}
				$adresses=array();
				if($mail_notif!='')
				array_push($adresses,$mail_notif);
				else{
					$json['erreur']="Notif impossible, email du ".$qui." non paramétré, veulliez contacter l'administrateur";
					die(json_encode($json));

				}
	if($validation=='signerTG'){
	//=====si le TG qui signe notification CG et RP en plus du DE
			$sql_rp="SELECT email 
					FROM utilisateur 
					WHERE resp='1' AND idDepartement='".$idDept."'";
	
	//echo $sql_rp.'mm';
			$res_rp=mysql_query($sql_rp);
			echo mysql_error();
				if($recup=mysql_fetch_object($res_rp)){
					array_push($adresses,$recup->email);
				}
	}
		//===Mail CG
			$sql_mail_cg="SELECT email FROM utilisateur 
					WHERE controleGestion='1'";
			$res_mail_cg=mysql_query($sql_mail_cg);
				if($recup=mysql_fetch_object($res_mail_cg)){
					array_push($adresses,$recup->email);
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

