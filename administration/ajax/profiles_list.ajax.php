<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');

include("../../includes/pagination.class.php");
//=============================Tableau json
$json=array();
//=============================
if(!isset($page) && $page!='') $page=1;
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="Session terminée, veuillez vous reconnectez SVP!!";
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 
//====================tri
if(isset($Tri) && $Tri!=''){
	$_SESSION['Trier_profile']=$Tri;
	}
else if(!isset($_SESSION['Trier_profile'])){
	$_SESSION['Trier_profile']='nomProfile ASC';
	}
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//==============================con tmp



if($rnom!=''){
		$str_nom='%'.$rnom.'%';
		}else{
		$str_nom='%'	;
			}
	
	$lignes='';
	$sql_nbre="
			SELECT 	p.*
			FROM  profile p 
			WHERE nomProfile LIKE '$str_nom'
			ORDER BY ".$_SESSION['Trier_profile']."
	";
	$ss=mysql_query($sql_nbre);
	$nbre=mysql_num_rows($ss);
	//============================pagination
	$pagina=new pagination(20,$nbre,$page);
	$sql=$sql_nbre.$pagina->__get('limit');
	$json['nbrePages']=$pagina->__get('nbrPages');
	$json['lespages']=$pagina->__get('lespages');
	$json['pageCourante']=$pagina->__get('pageEncour');
	//============================fin pagination
	$json['nbreEnre']=$nbre;

	$result =mysql_query($sql);
	if($nbre>0){
		$alt=0;
		///=======================Afficher les utilisateurs
	 while($table=mysql_fetch_object($result))
	  {
		  
		  $alt++;
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
		  
	  $lignes.='
      <tr class="'.$cl.'">
      	<td>'.$table->nomProfile.'</td>
		<td>'.$table->observation.'</td>
      	<td>
		<img src="images/delete.gif" name="Supprimer" alt="'.$table->nomProfile.'" 
		title="Supprimer '.$table->nomProfile.'"  class="permission" id="'.$table->id.'">
		</td>
      	<td>
		<img src="images/edit.gif" name="Modifier" title="Modifier '.$table->nomProfile.'" 
		 class="permission" id="'.$table->id.'">
		</td>
      	<td>
		<img src="images/permissions.png" name="listeMenus" title="Modifier permissions" class="permission" 
		 id="'.$table->id.'">
		</td>
       </tr>';
	  	}
	}else{
		$lignes.='
      <tr >
      	<td colspan="4" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Pas de profile !!
            </td>
		</tr>';
		}
//======================================================Envoyer les lignes trouvées
	$json['lignes']=$lignes;

echo(json_encode($json));
?>