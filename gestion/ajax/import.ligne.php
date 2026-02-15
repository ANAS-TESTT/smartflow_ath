<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//=============================Tableau json
$json=array();
//==============================Extraire les variables du post
extract($_POST); 
extract($_GET);

//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="Session terminée, veuillez vous reconnectez SVP!!";
	die(json_encode($json));
	} 
if (!isset($frs_chk) && ($frs_chk==0 || $frs_chk=='')){
	$json["erreur"]="Importation impossible, aucun frs choisi!!";
	die(json_encode($json));
	} 
//==============================Extraire les variables du get

$output_dir = "../../data/tmp/";
//============Non importés===================
$name_non_importer=date('YmdHis')."-".$_SESSION['util_gda_idUser']."-".date('Y');
$delimiteur = ';'; 

//=====================FIN NON IMPORTE====================
if(isset($_FILES["myupload"]))
{
	//=======nom du fichier 
	$filename=$_FILES["myupload"]["name"];
	//=============extension
	$extension=strrchr($filename,'.');
	$fichier=$_SESSION['util_smart_fifm_idUser'].date('YmdHis').$extension;
	if(file_exists($output_dir.$fichier)){
			unlink($output_dir.$fichier);
			}
	if(!is_array($filename)) //single file
	{
 		move_uploaded_file($_FILES["myupload"]["tmp_name"],$output_dir.$fichier);
    	$thefile=  $output_dir.$fichier;
	}
	//=================================Traiter le fichier
	$deb_requette=" INSERT INTO bl_detail (idDA,articleSaisi,unite,qte,pu,pu1,pu2,pu3,pu4,codeBudget) VALUES ";
	$requette =$deb_requette;
	$ligne = 0; // compteur de ligne
	$fic = fopen($thefile, "a+");
	$increment=0;
	$non_import=0;
	$importer=0;
	$entete=array();
	while($tab=fgetcsv($fic,1024,';'))
	{
	if($ligne==0) $entete=$tab;
	
	if(($ligne==0) && (trim(strtoupper($tab[0]))!='ARTICLE')){
				$json["erreur"]='Erreur importation : Format de fichier incorrecte!!';
				die(json_encode($json));
				}
	if($ligne>0){
	$champs = count($tab);//nombre de champ dans la ligne en question	
	if(fmod($ligne,200)==0){
		$requette.=";".$deb_requette;
		}
	//Ajout dans la requete
	$ln="('".$idDA."',";
	
		for($i=0; $i<$champs; $i ++)
		{
			
			$increment++;
			if(trim(strtoupper($tab[0]))!='ARTICLE'){
				if($i==3 && $frs_chk!=0){
					$ln.= "'".$tab[3+$frs_chk]."'," ;
					}
				if($i==0)
					$ln.= "'".addslashes($tab[$i])."'" ;
				else if($i>= 2 && $i<= 6 ){//  Les prix
				if(trim($tab[$i])==''){
					$mnt=0;
					}
					else{
						//$mnt=trim(str_replace(',', '.',$tab[$i]));
						$mnt=trim(str_replace(',', '.',$tab[$i]));
						}
				 	$ln.="'".floatval($mnt)."'";
				}
				elseif($i==7) //CodeBudget
				{
					$reqb="SELECT code FROM codebudget WHERE code2 LIKE '".trim($tab[$i])."'";
					$resb=mysql_query($reqb);
					if($retb=mysql_fetch_object($resb)){
						$codeb=$retb->code;
						}
				$ln.= "'".addslashes($tab[$i])."'" ;
					}
				else
				$ln.= "'".addslashes($tab[$i])."'" ;
				//=======fin de ligne
				if(($champs-1)==$i){
					$ln.="),";
					}
				else{
					$ln.=",";
					}
					
			}
		}
	//=============================== Verification des doublons
	$nepasimporter=1;
	if(trim($tab[0])=='') {
		$nepasimporter=0;
	}
	
	$ta.=$sql_verif.'|';
	if($nepasimporter==0){
		$non_import+=1;
		//=======si la premiere ligne a ne pas importer--inserer l'entete
		//===================renvoyer le num de la ligne de l'erreur et fin $ligne
		$json["erreur"]='Aucune ligne importée !! verifier champs obligatoire dans la ligne  '.$ligne; 
		/*echo "-------------------------------------- $ligne ------------------------------------------";
		print_r($tab);
		die(json_encode($json));*/
	}else{
		$importer++;
		$requette.=$ln;	
			}
	
	
	}
	$ligne ++;
	//if($ligne>1)die($requette.$ln);
	}//================fin lecture fichier
$requette=substr($requette, 0, -1);
	$json['nipm']=$non_import;
	$json['imp']=$importer;
   //===============fermer le fichier
   fclose($fic) ;
   
   if(file_exists($thefile))
			unlink($thefile); 
 }
 
 //=================================Importer les lignes 
 //die(json_encode($json));
 if($importer>0)
 {
	// die($requette);
	$rs_up =mysql_query($requette);	
	
	if(!$rs_up){
			$json["erreur"]='Erreur bd : '.mysql_error();
		}else{
			$json['message']=$importer.' Ligne(s) Importée(s) avec succés!!';
		}
 }else
 {
	 $json["erreur"]='Aucune ligne importée !! '.$requette;
	 }
echo(json_encode($json));
?>
