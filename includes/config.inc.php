<?php
// Set session save path to a local directory to avoid "No such file or directory" error on CLI PHP
$sessionDir = dirname(__DIR__) . '/tmp_sessions';
if (!is_dir($sessionDir)) {
    @mkdir($sessionDir, 0777, true);
}
session_save_path($sessionDir);

// Suppress deprecated warnings for legacy mysql_* functions
error_reporting(E_ALL & ~E_DEPRECATED & ~E_WARNING & ~E_NOTICE);

$con=mysql_connect(SERVER_MYSQL,USER_MYSQL,PASS_MYSQL);
mysql_select_db(DB_MYSQL);
mysql_set_charset('utf8');
if(!$con) die('erreur de connexion');
//============ODBC CONNEXION
/*
$con_odbc= odbc_connect('DRIVER={SQL Server};SERVER='.SERVER_ODBC.';Integrated Security=Yes;DATABASE='.DB_ODBC, USER_ODBC, PASS_ODBC);
if(!$con_odbc) die('erreur de connexion');*/
function ReformatterNbre($nombre,$decimal,$opt='-'){
	if($nombre==0)
		$nbr=$opt;
	else
		$nbr=number_format($nombre,$decimal,',',' ');
	return $nbr;
	}
//=================Fonction de redifinition de date
function DateFormating($dt) {
if (trim(strval($dt))==''){return '';}
 $dd=explode("-", substr($dt,0,10));
 		$ff = $dd[2];
	if ($ff==0){return '';}	
 else{$dtTab=explode("-", substr($dt,0,10));
 		$J = $dtTab[2];
		$M = $dtTab[1];
		$AN = $dtTab[0];
		$str=$J.'/'.$M.'/'.$AN;
		return $str;}}

function DateFormatingN($dt) {
if (trim(strval($dt))==''){return '';}

 $dd=explode("-", substr($dt,0,10));
 		$ff = $dd[2];
	if ($ff==0){return '';}	
 else{$dtTab=explode("-", substr($dt,0,10));
 		$J = $dtTab[2];
		$M = $dtTab[1];
		$AN = $dtTab[0];
		$str=$J.'/'.$M.'/'.$AN;
		return $str.' '.substr($dt,11,5);}}

function ReDateFormating($dt){
 if (trim(strval($dt))==''){return '0000-00-00';}
 else{$dtTab=explode("/", $dt);
 		$J = $dtTab[0];
		$M = $dtTab[1];
		$AN = $dtTab[2];
		$str=$AN.'-'.$M.'-'.$J;
		return $str;}
		}

function random($car) {
	$string = "";
	$chaine = "ABCDEFGHIJKLMOPQRSTUVWXYZ0123456789";
	srand((double)microtime()*1000000);
	for($i=0; $i<$car; $i++) {
	$string .= $chaine[rand()%strlen($chaine)];
	}
return $string;
}
function VerifierAdresseMail($adresse) 

{ 

   $Syntaxe='#^[\w.-]+@[\w.-]+\.[a-zA-Z]{2,6}$#'; 
   if(preg_match($Syntaxe,$adresse)) 
      return true; 
   else 
     return false; 
}

function diffDate($d1,$d2){
		$tDeb = explode("-", $d1);
		$tFin = explode("-", $d2);
		$diff = mktime(0, 0, 0, $tFin[1], $tFin[2], $tFin[0]) - mktime(0, 0, 0, $tDeb[1], $tDeb[2], $tDeb[0]);
		$jrs=intval($diff / 86400);
		return $jrs;
	}
function verif($lestables,$id,$valid){
		$message='';
			for($i=0;$i<count($lestables);$i++){
				//die("SELECT * FROM ".$lestables[$i]." WHERE $id=$valid");
				$sql=mysql_query("SELECT * FROM ".$lestables[$i]." WHERE $id=$valid");
				echo mysql_error();
				if($dt=mysql_fetch_object($sql)){
					if($message!=''){
					$message.=', '.$lestables[$i];
						}
					else{
						$message.=$lestables[$i];
						
						}
					}
				}
		if($message!='') $message='Verifier les (la) table(s) : '	.$message;	
	return $message;
	}

function titrePage($id){
	$sql_tt="SELECT titrePage FROM page
			WHERE id=".$id;
	$res = mysql_query($sql_tt);
	if($don=mysql_fetch_object($res)){
		return utf8_encode($don->titrePage);		
		}

	}
function traceDocument($nDocument,$operation,$table='traceDocument'){
	$sql_tt="INSERT INTO $table SET `operation`='$operation',
	`idUser`='".$_SESSION['util_gda_idUser']."',
	`ipOperation`='".$_SERVER['REMOTE_ADDR']."',`idDocument`='$nDocument'";
	$res = mysql_query($sql_tt);
	if(!$res){
		return 'Erreur : '.mysql_error();		
		}else{
		
		return 'Oui';
	}

	}
function journal($file_text,$PageSource,$text){
    if(!file_exists($file_text)) {
        touch($file_text);
        }
    $fichier=$file_text;
    // Open the file to get existing content
    $current = file_get_contents($fichier);
    // Append a new line
    $current .= date('Y-m-d H:i:s')."\t [Source:".$PageSource."]\t Message : ".$text.".\n";
    // Write the contents back to the file
    file_put_contents($fichier, $current);
    
}

?>