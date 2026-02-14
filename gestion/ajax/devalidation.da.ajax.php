<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
extract($_POST);		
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
		$sql_dem="SELECT dem.email,dem.idDepartement,nom,da.observationCG
		FROM  bl_ent da LEFT JOIN utilisateur dem ON dem.id=da.idCreate
		WHERE da.id='$da'";
		$res_dem=mysql_query($sql_dem);
		echo( mysql_error());
		$dem_email='';
		if($dem_ret=mysql_fetch_object($res_dem)){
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
			 $mesg='<html>
						<head><title>Notification SMARTFLOW</title>
					<body>';
				$sujet="Notification SMARTFLOW : Dévalidation DA \n\n";
				if($dem_email!='' )
					array_push($adresses,$dem_email);
				else{
					$json['erreur']="Notif impossible, email de [".$nomDem."] non paramétré!";
					traceDocument($da,$json['erreur'],'traceda');
					die(json_encode($json));

				}
				if($rp_email!='' )
					array_push($adresses,$rp_email);
				else{
					$json['erreur']="Notif impossible, email de [".$nomRP."] non paramétré!";
					traceDocument($da,$json['erreur'],'traceda');
					die(json_encode($json));

				}
			/*if(trim($observationCG)==''){
					$json['erreur']="Observation CG est vide, veuillez saisir une observation!";
					traceDocument($da,$json['erreur'],'traceda');
					die(json_encode($json));
				
			}*/
			 $mesg.='
			 <div class="info" style="color:#C90; font-size:13;margin-bottom:15px; font-family:\'Lucida Sans Unicode\', 
			 \'Lucida Grande\', sans-serif">
					 La demande d\'achat n° <span style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\',
					 \'Lucida Grande\', sans-serif">'.$da.'</span> est dévalidée le '.date('Y-m-d H:i').' . </div>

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
					$json['message']='Dévalidation effectuée avec succès!';
					die(json_encode($json));
				}
		}
?>

