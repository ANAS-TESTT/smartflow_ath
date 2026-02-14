<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');

//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
extract($_GET);
$output_dir = "../../data/documents/";
if($idModif==''){
		//=========composition nom de fichier
$result = mysql_query("SHOW TABLE STATUS LIKE 'documents_bl'");
	$row = mysql_fetch_object($result);
	$idModif = $row->Auto_increment;
	
	}
if(isset($_FILES["myupload"]))
{
	$json = array();
	//=======nom du fichier 
	$filename=$_FILES["myupload"]["name"];
	//=============extension
	$extension=strrchr($filename,'.');
	
	$fichier=date('YmdHis').$idModif.$extension;
	if(file_exists($output_dir.$fichier)){
			unlink($output_dir.$fichier);
			}
	//=======================supprimer document
	$sql_d="SELECT count(*) AS nbre FROM documents_bl WHERE idBL=$idModif";
	//die($sql_d);
	$res_d=mysql_query($sql_d);
	if($ret=mysql_fetch_object($res_d)){
		
		if($ret->nbre>=10){
			
			$json['erreur']='Limite téléchargements dépassée!!';
			die( json_encode($json));
			}
		}
	//=======================modifier docment
	$res=mysql_query("INSERT INTO documents_bl SET nom='".addslashes($filename)."',fichier='$fichier',idBL=$idModif");
	$error =$_FILES["myupload"]["error"];
	//You need to handle  both cases
	//If Any browser does not support serializing of multiple files using FormData() 
	if(!is_array($filename)) //single file
	{
 		move_uploaded_file($_FILES["myupload"]["tmp_name"],$output_dir.$fichier);
    	$json['filename']=  "../data/documents/".$fichier;
	}
	
    echo json_encode($json);
 }
?>