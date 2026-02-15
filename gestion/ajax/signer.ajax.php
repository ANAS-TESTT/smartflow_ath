<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
extract($_POST);

//========SG Adresse email
$sql_sg="SELECT email FROM utilisateur WHERE signataire = 2";
	$res_sg=mysql_query($sql_sg);
	//die( mysql_error());
	$sg_email='';
	if($sg_ret=mysql_fetch_object($res_sg)){
		$sg_email=$sg_ret->email;
	}//========TG Adresse email
$sql_tg="SELECT email FROM utilisateur WHERE signataire = 3";
	$res_tg=mysql_query($sql_tg);
	//die( mysql_error());
	$tg_email='';
	if($tg_ret=mysql_fetch_object($res_tg)){
		$tg_email=$tg_ret->email;
	}
if($demande){
   
	$sql="UPDATE demandevisa 
		SET signer='Oui' ,dateSigner=NOW() 
		WHERE id='$demande' ";
   
	//======Verification code signature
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
		$res=mysql_query($sql);
	   echo mysql_error();
		if(!$res){
			$json["erreur"]='Demande de visa déjà signée! '.mysql_error();
			die(json_encode($json));
		}else{
			traceDocument($demande,'Signature demande visa','tracedemande');
            
			$json['message']='demande de visa Signée avec succès!';
			die(json_encode($json));
			
		}
}
elseif($contrat){
    if($_SESSION['util_gda_signataire']==3){
	$sql="UPDATE contratcontractuel 
		SET signerTR='Oui' ,dateSignerTR=NOW() ,ipSignerTR='".$_SERVER['REMOTE_ADDR']."'
		WHERE id='$contrat' ";
        
    }else{
	$sql="UPDATE contratcontractuel 
		SET signer='Oui' ,dateSigner=NOW() ,ipSigner='".$_SERVER['REMOTE_ADDR']."'
		WHERE id='$contrat' ";}
    //======Montant contrat
    $sql_cont="SELECT * FROM contratcontractuel 
		WHERE id =".$contrat."";
	
		$res_cont=mysql_query($sql_cont);
		$contr=mysql_fetch_object($res_cont);
		$montantNet=$contr->montantNet;
        $Usignataire1=($contr->signataire1);
		$Usignataire2=($contr->signataire2);
		$Usignataire3=($contr->signataire3);
        if($Usignataire1!='0' && $Usignataire2!='0' && $Usignataire3!='0') $signs=3;
            else if($Usignataire1!='0' && $Usignataire2!='0') $signs=2;
            else $signs=1;
	//======Verification code signature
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
		$res=mysql_query($sql);
	echo mysql_error();
		if(!$res){
			$json["erreur"]='Contrat déjà signée! '.mysql_error();
			die(json_encode($json));
		}else{
			if($_SESSION['util_gda_signataire']==3){
			traceDocument($contrat,'Signature contrat (TG)');
            }else{
			traceDocument($contrat,'Signature contrat');
                //========Envoi mail
             if($signs==3  && SIGNATURE_PROVISOIRE=='Oui'){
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

                //array_push($adresses,'capitaleexpertise1@gmail.com');
                
				if($tg_email!='')
				array_push($adresses,$tg_email);
				else{
					$json['erreur']="Notif impossible, email du TG non paramétré!";
					die(json_encode($json));

				}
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
                        //die(json_encode($json));
                    }
                            }
                //========Fin envoi mail
            }
			$json['message']='Contrat Signée avec succès!';
			die(json_encode($json));
			
		}
}
echo(json_encode($json));
?>

