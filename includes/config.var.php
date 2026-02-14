<?php
$srv=$_SERVER['HTTP_HOST'];

define("SIGNATURE_PROVISOIRE",'Oui');//===================signature prov
define("SERVER_MYSQL",'localhost');//===================SERVER
//======Mysql local
define("URL_APP",'http://'.$srv.'/smartflow_ath/');//===================Http local
define("DB_MYSQL",'smartflow');//===================DB MYSQL
define("USER_MYSQL",'root');//===================DB USER
define("PASS_MYSQL",'');//===================DB PASS
/*
//=====Serveur distant
define("URL_APP",'http://'.$srv.'/smartflow/');//===================Http local
define("DB_MYSQL",'sismartc_smartflow');//===================DB MYSQL
define("USER_MYSQL",'sismartc_aziz');//===================DB USER
define("PASS_MYSQL",'Mst1970');//===================DB PASS*/
//=======Local ODBC
/*define("SERVER_ODBC",'127.0.0.1');//===================DB MYSQL
define("DB_ODBC",'BIJOU');//===================DB MYSQL
define("USER_ODBC",'sa');//===================DB USER
define("PASS_ODBC",'123456');//===================DB PASS

//=====Distant ODBC
define("SERVER_ODBC",'127.0.0.1');//===================DB MYSQL
define("DB_ODBC",'FESTIVAL');//===================DB MYSQL
define("USER_ODBC",'sa');//===================DB USER
define("PASS_ODBC",'Mst+1970');//===================DB PASS
*/

define("APP_NAME",'SMARTFLOW');//===================DB PASS
ini_set("memory_limit","500M");
ini_set("max_execution_time","300");
require_once(dirname(__FILE__).'/PHPMailer/PHPMailerAutoload.php') ;
require_once(dirname(__FILE__)."/PHPMailer/class.smtp.php");
function notify_mail($sujet,$msg,$adresses){
	$mail = new PHPMailer;
	$mail->isSMTP();                                      // Set mailer to use SMTP
	//$mail->SMTPDebug = false;
	$mail->SMTPDebug = 2;// 0 = désactivé, 1 = client, 2 = client/serveur
	$mail->do_debug = 0; 
	$mail->Debugoutput = 'html';   
	$mail->SMTPAuth = true;                   // Enable SMTP authentication
	$mail->Host = 'smtp.office365.com';  // Specify main and backup SMTP servers
	$mail->Username = 'smartflow@ath.ma';                 // SMTP username
	$mail->Password = '@ss2023troh@2';                           // SMTP password
	$mail->SMTPSecure = 'ssl';                            // Enable TLS encryption, `ssl` also accepted
	$mail->Port = 587;                                    // TCP port to connect to
	$mail->setFrom('smartflow@ath.ma', 'SMARTFLOW');
	$mail->addReplyTo('noreply@ath.ma', 'Information');
	$mail->isHTML(true);               // Set email format to HTML
	$mail->CharSet = "UTF-8";               // Set email format to HTML
	if(is_array($adresses)){
		$nb=count($adresses);
		for($i=0;$i<$nb;$i++){
			$mail->addAddress($adresses[$i]);
		}
	}else{
		$mail->addAddress($adresses);
	}
	$mail->Subject = $sujet;
	$mail->Body =$msg;

	if(!$mail->send()){
		return ['erreur','Erreur de notification! ' . $mail->ErrorInfo];
	} else {
		return ['message','E-mail envoyé avec succès!'];
	}	
}
?>