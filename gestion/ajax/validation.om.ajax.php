<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
extract($_POST);
//=======Initialisation document à signer

if(isset($envoyerDem)){
	//======================verification utilisation occurence
	//=======================Tracabilite
	//traceUtilisateur($_SESSION['util_gda_idUser'],'suppression','contrat',$idSupp,array('nomContrat'),'id');
	//================================================Suppression 
	$sql="UPDATE ordre_mission  SET statut='Encours'
					WHERE id=$envoyerDem
					";
	//die($sql);
	$rs=mysql_query($sql);
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Suppression effectuée avec succés!!';
	}
	}
elseif(isset($idAnnuler)){
	//======================verification utilisation occurence
	//=======================Tracabilite
	//traceUtilisateur($_SESSION['util_gda_idUser'],'suppression','contrat',$idSupp,array('nomContrat'),'id');
	//================================================Suppression 
	$sql="UPDATE ordre_mission  SET objet=CONCAT(objet,' (ANNULE)')
					WHERE id=$idAnnuler
					";
	//die($sql);
	$rs=mysql_query($sql);
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='OM annulé avec succés!!';
	}
	}
elseif(isset($idValidRp) && $idValidRp!=''){
	    $sql="UPDATE ordre_mission SET dateValidRp=now(),
			idValidRp=".$_SESSION['util_gda_idUser']." ,
			validRp='1',
			statut='Valide RP'
			 WHERE id='$idValidRp' ";
		$res=mysql_query($sql);
		if(!$res)$json["erreur"]='Erreur bd : '.mysql_error();
		else $json['message']="Validation bien effectuée!";
		
}else if(isset($idValidRa) && $idValidRa!=''){
	    $sql="UPDATE ordre_mission SET dateValidRa=now(),
			idValidRa=".$_SESSION['util_gda_idUser']." ,
			validRa='1',
			statut='Valide RA',
			`veh_accorde`='".addslashes($UvehAcc)."'
			 WHERE id='$idValidRa' ";
		$res=mysql_query($sql);
		if(!$res)$json["erreur"]='Erreur bd : '.mysql_error();
		else $json['message']="Validation bien effectuée!";
		
}else if(isset($idDevalider) && $idDevalider!=''){
	    $sql="UPDATE ordre_mission SET dateRetourne=now(),
			idRetourne=".$_SESSION['util_gda_idUser']." ,
			retourne='1',
			statut='Brouillon',
			idValidRp=0,
			validRp='0'
			 WHERE id='$idDevalider' ";
		$res=mysql_query($sql);
		if(!$res)$json["erreur"]='Erreur bd : '.mysql_error();
		else $json['message']="Action effectuée avec succés!";
		$adresses=array();
		$sujet="Notification SMARTFLOW : Nouvelle Vehicule accordée \n\n";
		$mesg='<html>
					<head><title>Notification SMARTFLOW</title>
				<body>';

		 $sql_bl="SELECT om.date_du,om.date_au,om.veh_accorde,u.nom demandeur,r.nom rp,u.email emailD,r.email emailR 
		  FROM ordre_mission om JOIN utilisateur u ON om.demandeur=u.id
		  LEFT JOIN utilisateur r ON r.idDepartement=u.idDepartement and r.resp=1
		  WHERE om.id=$idDevalider ";
		 // die($sql_bl);
		 $res_bl=mysql_query($sql_bl);
		 if($bl=mysql_fetch_object($res_bl)){
			 $om=$bl->om;
			 $veh_demande=$bl->veh_demande;
			 $veh_accorde=$bl->veh_accorde;
			 $demandeur=$bl->demandeur;
			 $rp=$bl->rp;
			 $emailD=$bl->emailD;
			 $emailR=$bl->emailR;
			  array_push($adresses,$emailD);
			  array_push($adresses,$emailR);
			  $mesg.='<div>Bonjour </div><br>';
			  $mesg.='<div>OM N°: '.$om.' est dévalidé</div><br>';
			  $mesg.='<div>Demandeur : '.$demandeur.'</div><br>';
			  $mesg.='<div>Du: '.$bl->date_du.'</div><br>';
			  $mesg.='<div>Au: '.$bl->date_au.'</div><br>';
			  $mesg.="<br>Ceci est un message automatique, veuillez ne pas
			  r&eacute;pondre directement &agrave; ce message.";
			  $mesg.='</body></html>';
			  $mailing=notify_mail($sujet,$mesg,$adresses);	 
			  if($mailing[0]=='erreur') {
			  	$json['erreur']=$mailing[1];
				die(json_encode($json));
			  }
			 
		 }
	
}else if(isset($idRenvoie) && $idRenvoie!=''){
	    $sql="UPDATE ordre_mission SET dateRenvoie=now(),
			idRenvoie=".$_SESSION['util_gda_idUser']." ,
			renvoie='1',
			statut='Renvoyer',veh_demande='$UvehDem'
			 WHERE id='$idRenvoie' ";
		$res=mysql_query($sql);
		if(!$res)$json["erreur"]='Erreur bd : '.mysql_error();
		else $json['message']="Action effectuée avec succés!";
}else if(isset($idValidDe) && $idValidDe!=''){
		$sql_user="SELECT code_signature,dateCode FROM utilisateur 
		WHERE id =".$_SESSION['util_gda_idUser']."";
	
		$res_user=mysql_query($sql_user);
		$user=mysql_fetch_object($res_user);
		$sign_code=$user->code_signature;
		$dateCode=DateFormatingN($user->dateCode);
		//die('nrows:'.$nrows);
		if((trim($codeSignature)=='')){
			$json["erreur"]='Code signature obligatoire!';
			die(json_encode($json));
		}
		if((trim($codeSignature)!=$sign_code)){
			$json["erreur"]='Code signature incorrecte, dernier code généré le :'.$dateCode;
			die(json_encode($json));
		}
	
	    $sql="UPDATE ordre_mission SET dateValidDe=now(),
			idValidDe=".$_SESSION['util_gda_idUser']." ,
			validDe='1',
			statut='Valide DE'
			 WHERE id='$idValidDe' ";
		$res=mysql_query($sql);
		if(!$res)$json["erreur"]='Erreur bd : '.mysql_error();
		else $json['message']="Validation bien effectuée!";
		
}else if(isset($idObservationRa) && $idObservationRa!=''){
	    $sql="UPDATE ordre_mission SET 
			observation_ra='".addslashes($UobservationRa)."' 
			 WHERE id='$idObservationRa' ";
		$res=mysql_query($sql);
		if(!$res)$json["erreur"]='Erreur bd : '.mysql_error();
		else $json['message']="Observation ajoutée avec succés !";
		
}else if(isset($idObservationDe) && $idObservationDe!=''){
	    $sql="UPDATE ordre_mission SET 
			observation_de='".addslashes($UobservationDe)."' 
			 WHERE id='$idObservationDe' ";
		$res=mysql_query($sql);
		if(!$res)$json["erreur"]='Erreur bd : '.mysql_error();
		else $json['message']="Observation ajoutée avec succés !";
		
}



echo(json_encode($json));
?>

