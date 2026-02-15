<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
extract($_POST);
//exit();
$adresses=array();
//=======Initialisation document à signer
$docAnotifier='DA';
	//====Info DA ENCOURS
	$idDept=0;
	$sql_da="SELECT idDept FROM bl_ent WHERE id ='$idModif'";
	$res_da=mysql_query($sql_da);
	if($da=mysql_fetch_object($res_da)) $idDept=$da->idDept;
//====Initialisation notification à oui
$notifierRP='Oui';
//===============Validation valideur
 if(isset($validation) && ($validation=='signerRP' || $validation=='validerCG')){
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
	if($validation=='signerRP')
		{
		//======signature DE
		$sujet='';
		$sql="UPDATE bl_ent SET dateSignerDE=now(),
		idSignerDE=".$_SESSION['util_gda_idUser']." ,
		ipSignerDE='".$_SERVER['REMOTE_ADDR']."',
		statut='signerDE'
		 WHERE id =$idModif ";
		$json['message']="Signature effectuée!";
			//=====Notifier DE pour signature
			$sujet="Notification SMARTFLOW : BC à signer \n\n";
			$mail_notif_sql="SELECT email FROM utilisateur 
			WHERE signataire='tg'";
			$qui='TG';
			$docAnotifier='BC';
			$enteteMsg="BC en attente de signature.";
			traceDocument($idModif,'Signature DE','traceda');
		
		}
	else{
		$sql="UPDATE bl_ent SET dateSignerRP=now(),
		idSignerRP=".$_SESSION['util_gda_idUser']." ,
		ipSignerRP='".$_SERVER['REMOTE_ADDR']."',
		statut='signerRP'
		WHERE id=$idModif ";
			$json['message']="Signature effectuée!";
			//=====Notifier DE pour signature
			$sujet="Notification SMARTFLOW : DA à signer \n\n";
			$mail_notif_sql="SELECT email FROM utilisateur 
			WHERE signataire='de'";
			$qui='DE';
			$enteteMsg="DA en attente de signature.";
		traceDocument($idModif,'Signature RP','traceda');
			}
	}
elseif(isset($validation) && ($validation!='signerRP' || $validation!='validerCG')){
	
		//==============Validation Demandeur,Controleur de gestion,Responsable de pole
		if($validation=='brouillon')
				{
			if($_SESSION['util_gda_resp']==1) {
				//====si un responsable demandeur valide la DA
				$notifierRP='Non';
				$valid_ajout=",idValidRP=".$_SESSION['util_gda_idUser']." ,
				ipValidRP='".$_SERVER['REMOTE_ADDR']."',
				statut='validerRP'";
				
			}
			else 
				$valid_ajout=",statut='encours'";
				
				$sql="UPDATE bl_ent SET dateValidDem=now(),
				idValidDem=".$_SESSION['util_gda_idUser']." ,
				ipValidDem='".$_SERVER['REMOTE_ADDR']."'
				$valid_ajout
				 WHERE id=$idModif ";
				$json['message']="Validation effectuée!";
				//=====Notifier RP pour validation
				$sujet="Notification SMARTFLOW : DA à valider \n\n";
			//====Si un responsable demandeur valide la DA
				if($_SESSION['util_gda_resp']==1){
					$sujet="Notification SMARTFLOW : DA à valider \n\n";
					$mail_notif_sql="SELECT email FROM utilisateur 
					WHERE controleGestion='1'";
					$qui='CG';
					$enteteMsg="DA en attente de validation.";
				traceDocument($idModif,'Validation RP','traceda');

				}else{
				//====Si un simple user valide la DA	
					$mail_notif_sql="SELECT email 
					FROM utilisateur 
					WHERE resp='1' AND idDepartement='".$_SESSION['util_gda_idDept']."'";
					$qui='RP';
					$enteteMsg="DA en attente de validation.";
				traceDocument($idModif,'Validation Demandeur','traceda');

				}
			}
			elseif($validation=='encours'){
				$sql="UPDATE bl_ent SET dateValidRP=now(),
				idValidRP=".$_SESSION['util_gda_idUser']." ,
				ipValidRP='".$_SERVER['REMOTE_ADDR']."',
				statut='validerRP'
				WHERE id=$idModif ";
				$json['message']="Validation effectuée!";
				//=====Notifier CG pour validation
				$sujet="Notification SMARTFLOW : DA à valider \n\n";
				$mail_notif_sql="SELECT email FROM utilisateur 
				WHERE controleGestion='1'";
				$qui='CG';
				$enteteMsg="DA en attente de validation.";
				traceDocument($idModif,'Validation RP','traceda');
			}
			elseif($validation=='validerRP'){
				$sql="UPDATE bl_ent SET dateValidCG=now(),
				idValidCG=".$_SESSION['util_gda_idUser']." ,
				ipValidCG='".$_SERVER['REMOTE_ADDR']."',
				statut='validerCG'
				WHERE id=$idModif ";
				$json['message']="Validation effectuée!";
				//=====Notifier RP pour signature
				$sujet="Notification SMARTFLOW : DA à signer \n\n";
				$mail_notif_sql="SELECT email FROM utilisateur 
				WHERE resp='1' AND idDepartement='".$idDept."'";
				$qui='RP';
				$enteteMsg="DA en attente de signature.";
				traceDocument($idModif,'Validation CG','traceda');
			}
}
//die($sql);
$res=mysql_query($sql);
if(!$res){
		$json["erreur"]='Erreur bd : '.mysql_error();
		journal('../../journal.txt','SIGNATURE_DA,statut encours : '.$validation,mysql_error());
		die(json_encode($json));
}else{
		//=======================Conversion da en bc
			if($_SESSION['util_gda_signataire']=='de')
			{
				$sql_cmde="INSERT INTO `commande`(`nDocument`, `typeDoc`, `idAncien`,typeAchat, 
                       `date`, `idFrs`,frs2,frs3,exercice, `devise`, `total_ht`,
                       `total_tva`, `total_ttc`, `total_ttc_mad`, 
                       `total_ht_mad`, `Entite_concerne`, `Demandeur`,
                       `Objet_de_la_commande`,Modalits_de_paiement_1, `observationDE`,
                       `valideur`, `adresse`) 

						SELECT  bl.id,'BC',bl.id,bl.typeAchat,
						bl.dateda,   bl.frs1  AS idFrs ,bl.frs2,bl.frs3,exercice,dev.D_Intitule,
						SUM(qte*pu) ht,
						CASE WHEN dev.D_CodeISO = 'MAD' THEN SUM(qte*pu*((a.taxe)/100)) ELSE 0 END tva,
						CASE WHEN dev.D_CodeISO ='MAD' THEN SUM(qte*pu*(1+(a.taxe)/100)) ELSE SUM(qte*pu) END ttc,
						CASE WHEN dev.D_CodeISO ='MAD' THEN SUM(qte*pu*(1+(a.taxe)/100) )ELSE SUM(qte*pu) END ttc_mad,
						 SUM(qte*pu)  ht_mad,
						d.designation entite_con,user.nom demandeur,bl.objetDem as objet,bl.modalitePaiement,
						bl.observationDE,CASE dev.D_CodeISO WHEN 'MAD' THEN '' ELSE 'Oui' END valideur,
						f1.adresse AS adresse
						FROM bl_ent bl LEFT JOIN bl_detail bld ON bl.id=bld.idDA
						LEFT JOIN article a ON a.codeArticle=bld.article
						LEFT JOIN fournisseur f1 ON f1.codeFrs =bl.frs1
						LEFT JOIN utilisateur user ON user.id=bl.idSignerRP
						LEFT JOIN departement d ON d.id=user.idDepartement
						LEFT JOIN devise dev ON dev.id=bl.idDevise
						WHERE bl.id='$idModif'
						GROUP BY bl.id";
				$res_cmde=mysql_query($sql_cmde);
				if(!$res_cmde) {
					$json["erreur"]='Erreur insert entete cmde, Merci de contacter l\'administrateur!';
					journal('../../journal.txt','SIGNATURE_DA_PAR_DE',mysql_error());
					die(json_encode($json));
				}
				//=====Insertion details BC
				$sql_cmde_detail="
							INSERT INTO `commande_detail`(`nDocument`, `AR_Ref`, idEvenement,
							`DL_Design`, `DL_Qte`, `DL_PrixUnitaire`, `DL_Taxe1`, 
							`DL_PUTTC`, `Lignes_budgtaire`,pu2,pu3) 
							SELECT d.id,dd.article,dd.evenement,dd.articleSaisi,dd.qte,dd.pu,
							CASE dev.D_CodeISO WHEN 'MAD' THEN (a.taxe) ELSE 0 END taxe,
							CASE dev.D_CodeISO WHEN 'MAD' THEN dd.pu*(1+(a.taxe)/100) ELSE dd.pu END pu_ttc,
							dd.codeBudget,pu2,pu3
							FROM bl_detail dd JOIN bl_ent d ON d.id=dd.idDA
							LEFT JOIN article a ON a.codeArticle=dd.article
							LEFT JOIN devise dev ON dev.id=d.idDevise
							WHERE d.id=$idModif";
				$res_cmde=mysql_query($sql_cmde_detail);
				if(!$res_cmde){
					//echo 'Erreur insert détails cmde :'.mysql_error();
					$json["erreur"]='Erreur insert détails cmde, Merci de contacter l\'administrateur!';
					journal('../../journal.txt','CONVERSION_CMDE','Erreur insert détails cmde :'.mysql_error());
					die(json_encode($json));
				
				}
				//=========RP
				$rp_notif_sql="SELECT email FROM utilisateur 
				WHERE resp='1' AND idDepartement='".$idDept."'";
				$res_rp=mysql_query($rp_notif_sql);
				if($resp=mysql_fetch_object($res_rp)){
					if($resp->email!='') array_push($adresses,$resp->email);
				}
				//=========CG
				$cg_notif_sql="SELECT email FROM utilisateur 
				WHERE controleGestion='1'";
				$res_cg=mysql_query($cg_notif_sql);
				if($resp=mysql_fetch_object($res_cg)){
					if($resp->email!='') array_push($adresses,$resp->email);
				}
				//=========Createur
				$rp_notif_sql="SELECT dem.email
				FROM  bl_ent da LEFT JOIN utilisateur dem ON dem.id=da.idCreate
				WHERE da.id='$idModif'";
				$res_rp=mysql_query($rp_notif_sql);
				if($resp=mysql_fetch_object($res_rp)){
					if($resp->email!='') array_push($adresses,$resp->email);
				}
				
			}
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
	if($docAnotifier=='DA'){
					$sql_ent="SELECT  s.RS AS societe,bl.dateda,bl.id AS idbl,user.nom AS demandeur,bl.id AS refda,bl.idValidDem,
					SUM(qte*pu) AS total,dateValidRP,bl.dateValidCG,bl.idValidRP,bl.idValidCG,bl.dateSignerRP,bl.dateSignerDE,
					bl.objetDem as objet, bl.observationDE as observationDE, 
					  f1.NomFrs  AS frs
					FROM bl_ent bl LEFT JOIN bl_detail bld ON bl.id=bld.idDA
					LEFT JOIN fournisseur f1 ON f1.codeFrs =bl.frs1
						LEFT JOIN utilisateur user ON user.id=bl.idCreate
						LEFT JOIN utilisateur valid  ON valid.id=bl.idValidDem 
						LEFT JOIN societe s ON s.id=bl.idSociete
					WHERE bl.id = '".$idModif."'";
	}else{
					$sql_ent="SELECT c.*,
					f.NomFrs frs,c.date dateda,c.nDocument idbl,c.nDocument refda,da.idCreate idDemandeur,
					c.observationDE ,c.Objet_de_la_commande objet,c.Demandeur demandeur
					FROM commande c LEFT JOIN fournisseur f ON f.codeFrs=c.idFrs
					LEFT JOIN bl_ent da ON da.id=c.idAncien
					LEFT JOIN documents_bl docs ON docs.`idBL` = da.id
					WHERE c.nDocument LIKE '".$idModif."'
					GROUP BY c.nDocument";

	}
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
	
				if($mail_notif!='')
				array_push($adresses,$mail_notif);
				else{
					$json['erreur']="Signature terminée, notification n'a pas aboutie, email du ".$qui." non paramétré, veulliez contacter l'administrateur";
					journal('../../journal.txt','NOTIFICATION_DA',$json['erreur']);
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
	if($docAnotifier=='DA'){
		$sql="SELECT  cb.code2,cb.libelle,bl.frs_check,bld.id,bld.unite,bld.pu ,bld.qte,e.designation evenement,
						bld.articleSaisi ,ar.nomArticle article,pu*qte as totalttc,pu1,pu2,pu3,pu4,bl.idCreate,
						bl.dateValidDem,bl.idValidDem,  bld.codeBudget as code, bl.statut,
						bld.familleArticle, cb.libelle AS codeBudget
						FROM bl_ent bl LEFT JOIN bl_detail bld ON bl.id=bld.idDA
						LEFT JOIN evenement e ON e.code=bld.evenement
						LEFT JOIN article ar ON ar.codeArticle=bld.article
						LEFT JOIN codebudget cb on cb.code2 = bld.codeBudget
						WHERE idDA= '$idModif'";
	}else{
		$sql="SELECT AR_Ref,Lignes_budgtaire code,DL_Design article,DL_Qte qte,
				DL_PrixUnitaire pu,DL_PrixUnitaire*DL_Qte AS  totalttc
					FROM commande_detail 
					WHERE nDocument LIKE  '$idModif'";
		
	}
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
	if($notifierRP=='Oui')
		{
		$mailing=notify_mail($sujet,$mesg,$adresses);	 

			if($mailing[0]=='erreur') {
				$json['erreur']=$mailing[1];
				journal('../../journal.txt','ENVOI_MAIL',$json['erreur']);
				die(json_encode($json));
			} 
		}		
				//=========== END send mail
			
		//============Fin notification
			
		}

echo(json_encode($json));
?>

