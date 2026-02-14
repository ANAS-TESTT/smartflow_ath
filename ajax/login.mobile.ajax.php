<?php
header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin:*');
//=================Extraire les variables du $_POST[]
extract($_GET);
//=================Declaration Tableau json
$json=array();
//==============================Config connexion  a la base de données
include('../includes/config.inc.php');
//==============================con tmp

//================================Verification de saisi du login
$json['rep']='non';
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
		$sql_util="SELECT utilisateur.*,s.rs AS lib
		 FROM utilisateur LEFT JOIN societe s ON s.id=utilisateur.idSociete
			   WHERE UPPER(login)=UPPER('".$login."') 
			   "	;
		//die($sql_util);	   
		$result_util = mysql_query($sql_util);
		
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
						$json['gda_idUser']=$util->id;
						$json['gda_profile']=$util->profile;
						$json['gda_nom']=$util->nom;
						$json['gda_idSociete']=$util->idSociete;
						$json['gda_ste']=$util->lib;
						$json['gda_supp']=$util->supp;
						$json['gda_signataire']=$util->signataire;
						$json['gda_validation']=$util->validation;
						$json['rep']='oui';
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