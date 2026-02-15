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
//========SG Adresse email
$sql_sg="SELECT email FROM utilisateur WHERE signataire = 2";
	$res_sg=mysql_query($sql_sg);
	//die( mysql_error());
	$sg_email='';
	if($sg_ret=mysql_fetch_object($res_sg)){
		$sg_email=$sg_ret->email;
	}
//=====Demande de visa notification
if(isset($demande)){
     $mesg='<html>
	 			<head><title>Notification SMARTFLOW</title>
	 		<body>';
    if($qui=='ASS'){
		//========Verification demande Adresse email
		$sql_ass="SELECT email FROM utilisateur WHERE verif_demande = 'Oui'";
			$res_ass=mysql_query($sql_ass);
			//die( mysql_error());
			$ass_email='';
			if($ass_ret=mysql_fetch_object($res_ass)){
				$ass_email=$ass_ret->email;
			}
        $sujet="Notification SMARTFLOW : Une demande de visa à vérifier \n\n";
        $mesg.='
			 <div class="info" style="color:#C90; font-size:13;margin-bottom:15px; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
			 Vous avez une demande de visa en attente de vérification. </div>';
        //array_push($adresses,'sara.mansouri@festivalmarrakech.org');
		if($ass_email!='')
        array_push($adresses,$ass_email);
		else{
			$json['erreur']="Notif impossible, email du vérificateur des demandes de visa non paramétré!";
			die(json_encode($json));
			
		}
        //array_push($adresses,'aziz.elanzi@gmail.com');
        //====Update 
        $update_notif="UPDATE demandevisa SET notifierASS='Oui',dateNotifierASS=now() WHERE id='$demande'";
        
    }else{
        
        $sujet="Notification SMARTFLOW : Une demande de visa à signer \n\n";
        $mesg.='
			 <div class="info" style="color:#C90; font-size:13;margin-bottom:15px; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
			 Vous avez une demande de visa en attente de signature. </div>';
		if($sg_email!='')
        array_push($adresses,$sg_email);
		else{
			$json['erreur']="Notif impossible, email du responsable non paramétré!";
			die(json_encode($json));
			
		}
        //array_push($adresses,'aziz.elanzi@si-smart.ma');
        //====Update 
        $update_notif="UPDATE demandevisa SET notifierSG='Oui',dateNotifierSG=now() WHERE id='$demande'";
    }
    //===MAJ notif
    $res_notif=mysql_query($update_notif);
    if(!$res_notif){
        $json['erreur']="Notif impossible : ".mysql_error();
        die(json_encode($json));
    }
    
    
	$sql_ent="SELECT d.*,u.nom demandeur
            FROM demandevisa d LEFT JOIN utilisateur u ON d.idCreate=u.id
            WHERE d.id= '".$demande."'";
	$res_ent=mysql_query($sql_ent);
	//die( mysql_error());
	if($user=mysql_fetch_object($res_ent)){
		$Udate=($user->date);
		$Ucivilite=($user->civilite);
		$Unom=($user->nom);
		$Uprenom=($user->prenom);
		$Upasseport=($user->passeport);
		$Unationalite=($user->nationalite);
		$Ufonction=($user->fonction);
		$Uedition=($user->edition);
		$Utype_demande=($user->type_demande);
		$demandeur=($user->demandeur);
	}
	
	 $mesg.='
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
					'.$Utype_demande.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Pour : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					'.$Ucivilite.' '.$Unom.' '.$Uprenom.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Passeport n° : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">'.$Upasseport.'</td>
				</tr>
				<tr>
					<td style="color:#F63; font-size:14;font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
					Fonction : </td>
					<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">'.$Ufonction.'</td>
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
			$json['message']='Notification envoyée avec succès!';
			die(json_encode($json));
		}
}
elseif(isset($contrat)){
 	$sujet="Notification SMARTFLOW : Nouveau contrat à signer \n\n";
     $mesg='<html>
	 			<head><title>Notification SMARTFLOW</title>
	 		<body>';
	$sql_ent="SELECT c.*,cont.nom contractuel	,tc.nomContrat,u.nom demandeur	
			FROM  contratContractuel c JOIN contractuel cont ON cont.id=c.idContractuel	
			LEFT JOIN type_contrat tc ON tc.id=c.idContrat
			LEFT JOIN utilisateur u ON u.id=c.idCreate
			WHERE c.id = '".$contrat."'";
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
			$json['erreur']="Notif impossible, email du responsable non paramétré!";
			die(json_encode($json));
			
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
			$json['message']='Notification envoyée avec succès!';
			die(json_encode($json));
		}
}
if(isset($br)){
 	$sujet="Notification SMARTFLOW : PVR à signer \n\n";
     $mesg='<html>
	 			<head><title>Notification SMARTFLOW</title>
	 		<body>';
		$sql_ent="SELECT br.* ,f.NomFrs frs,signataire.nom demandeur,da.objetDem,
        CASE WHEN signataire.email IS NULL THEN u.email ELSE signataire.email END email
	FROM commande br LEFT JOIN fournisseur f ON f.codeFrs=br.idFrs
	LEFT JOIN commande bc ON br.idAncien=bc.nDocument
	LEFT JOIN bl_ent da  ON da.id=bc.idAncien
	LEFT JOIN utilisateur u ON u.id=da.idCreate
    LEFT JOIN utilisateur signataire ON signataire.id=u.responsable
	WHERE br.nDocument LIKE '".$br."'";
	$doc=$br;
}
elseif(isset($bc)){
	
 	$sujet="Notification SMARTFLOW : BC à signer \n\n";
     $mesg='<html>
	 			<head><title>Notification SMARTFLOW</title>
	 		<body>';
		$sql_ent="SELECT c.* ,f.NomFrs frs,u.nom demandeur,da.objetDem
	FROM commande c LEFT JOIN fournisseur f ON f.codeFrs=c.idFrs
	LEFT JOIN bl_ent da  ON da.id=c.idAncien
	LEFT JOIN utilisateur u ON u.id=da.user_creat
	WHERE c.nDocument LIKE '".$bc."'";
	$doc=$bc;
	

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
		$email=$ent->email;
	}
	$adresses=array();

if(isset($br)){
	array_push($adresses,$email);
	$text='Réception';
	$operation='Notification PVR';
}
elseif(isset($bc)){
	if($sg_email!='')
        array_push($adresses,$sg_email);
		else{
			$json['erreur']="Notif impossible, email du responsable non paramétré!";
			die(json_encode($json));
			
		}
	//array_push($adresses,'aziz.elanzi@gmail.com');
	$text='Commande';
	$operation='Notification BC';
}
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
			$json['message']='E-mail envoyé avec succès!';
			die(json_encode($json));
		}
?>