<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//=================Extraire les variables du $_POST[]
extract($_POST);
//=================Declaration Tableau json
$json=array();
//==============================Config connexion  a la base de données
include('../includes/config.var.php');
include('../includes/config.inc.php');
//==============================con tmp

//================================Verification de saisi du login

if(($login=='')){
//===============================Renvoyer une erreur (creer un element erreur)
	$json['erreur']='Veuillez saisir votre Login SVP!!';
	die(json_encode($json));
	}

//================================Verification de mot de passe
if(($pass)==''){
//===============================Renvoyer une erreur (creer un element erreur)
	$json['erreur']='Veuillez saisir votre mot de passe!!';
	die(json_encode($json));
	}
//===============================S'il ya pa d'erreur nous verifions l'existance de l'utilisateur sur la base de données
if(!isset($json['erreur']))
	{
		//===================sql utilisateur
		$sql_util="SELECT utilisateur.*,s.rs AS lib,d.filtreArticle,d.filtreBudget
		 FROM utilisateur LEFT JOIN societe s ON s.id=utilisateur.idSociete
		 LEFT JOIN departement d ON d.id=utilisateur.idDepartement
			   WHERE UPPER(login)=UPPER('".$login."') 
			   "	;
		//die($sql_util);	   
		$result_util = mysql_query($sql_util);
		echo mysql_error();
			//==============================Si l'email exist ds la table fonctionnaire
	if($util=mysql_fetch_object($result_util))
		{
			$mot_de_passe=$util->mot_passe;
			//print_r($util);
			//==========================Verification equivalence de mot de passe saisi et su la base
			if($mot_de_passe==$pass){
				if($util->desactive==1)	{
					$json['erreur']='Compte désactivé!!!!';
					}else{		
						
						$timestamp_expire = time() + 365*24*3600;
				
						setcookie("util_gda_con",$login,$timestamp_expire);
				
						setcookie("util_gda_pass",$pass,$timestamp_expire);
						
						$_SESSION['util_gda_con']=$util->login;
						$_SESSION['util_gda_idUser']=$util->id;
						$_SESSION['util_gda_profile']=$util->profile;
						$_SESSION['util_gda_nom']=$util->nom;
						$_SESSION['util_gda_idSociete']=$util->idSociete;
						$_SESSION['util_gda_idDept']=$util->idDepartement;
						$_SESSION['util_gda_resp']=$util->resp;
						$_SESSION['util_gda_verif_demande']=$util->verif_demande;
						$_SESSION['util_gda_ste']=$util->lib;
						$_SESSION['util_gda_responsableStock']=$util->responsableStock;
						$_SESSION['util_gda_controleGestion']=$util->controleGestion;
						$_SESSION['util_gda_respAdministratif']=$util->respAdministratif;
						$_SESSION['util_gda_supp']=$util->supp;
						$_SESSION['util_gda_histo']=$util->histo;
						$_SESSION['util_gda_signataire']=$util->signataire;
						$_SESSION['util_gda_validation']=$util->validation;
						$_SESSION['util_gda_filtreBudget']=$util->filtreBudget;
						$_SESSION['util_gda_filtreArticle']=$util->filtreArticle;
						$_SESSION['util_gda_droit_devalider']=$util->devaliderDocSigne;
					}
					
				}//=======fin if mot de passe
				else
				{
					$json['erreur']='Mot de passe incorrecte!!';
					}//=======fin else mot de passe
				
				}
	else{
				//=========L'adresse mail n'existe pas sur la base
				$json['erreur']='Login incorrecte!!';
		}//========Fin Else internaute et fontionnaire
		
}//========= fin if not isset(erreur)
	
echo(json_encode($json));

?>