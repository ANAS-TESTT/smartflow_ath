<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');

include("../../includes/pagination.class.php");
//=============================Tableau json
$json=array();
//=============================
if(!isset($page) && $page=='') $page=1;
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="1";
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 
//====================tri
if(isset($Tri) && $Tri!=''){
	$_SESSION['Trier_cat_personnel']=$Tri;
	}
else if(!isset($_SESSION['Trier_cat_personnel'])){
	$_SESSION['Trier_cat_personnel']='s.designation ASC';
	}
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//==============================con tmp





if($rdesignation!=''){
		$str_design='%'.$rdesignation.'%';
		}else{
		$str_design='%'	;
			}

	$lignes='';
	$sql_nbre="
			SELECT 	s.id,s.designation
			FROM  categorie_personnel s 
			WHERE s.designation LIKE '".addslashes($str_design)."'
			ORDER BY ".$_SESSION['Trier_cat_personnel']."
	";
//	die($sql_nbre);
	$ss=mysql_query($sql_nbre);
	//die(mysql_error());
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
      	<td>'.($table->designation).'</td>
      	<td>
		<img src="images/delete.gif" name="Supprimer" alt="'.($table->designation).'" 
		title="Supprimer '.($table->designation).'"  class="permission" id="'.$table->id.'">
		</td>
      	<td>
		<img src="images/edit.gif" name="Modifier" title="Modifier '.($table->designation).'" 
		 class="permission" id="'.$table->id.'">
		</td><td>
		<img src="images/grille.png" style="width:17px" name="Grille" title="Grille Tarifaire '.($table->designation).'" 
		 class="permission" id="'.$table->id.'">
		</td>
       </tr>';
	  	}
	}else{
		$lignes.='
      <tr >
      	<td colspan="3" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucune occurence à afficher !!
            </td>
		</tr>';
		}
//======================================================Envoyer les lignes trouvées
	$json['lignes']=$lignes;

echo(json_encode($json));
?>