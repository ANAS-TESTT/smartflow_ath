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
	$_SESSION['Trier_vehicule']=$Tri;
	}
else if(!isset($_SESSION['Trier_vehicule'])){
	$_SESSION['Trier_vehicule']='id DESC';
	}
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//==============================con tmp



$str_design="";
if($Rnom!='')$str_design=" AND nom_vehicule LIKE '%".$Rnom."%' ";
if($Rimmatricule!='')$str_design=" AND immatricule LIKE '%".$Rimmatricule."%' ";
if($Rdate!='')$str_design=" AND date_mise_circulation = '".$Rdate."' ";
if($RcartCarburant) $str_design = "AND cartCarburant = '".$RcartCarburant. "'";

	$lignes='';
	$sql_nbre="
			SELECT 	id,nom_vehicule,immatricule,date_mise_circulation,cartCarburant
			FROM  vehicule 
			WHERE 1 $str_design
			ORDER BY ".$_SESSION['Trier_vehicule']."
	";
	//die($sql_nbre);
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
      	<td>'.($table->nom_vehicule).'</td>
      	<td>'.($table->immatricule).'</td>
      	<td>'.($table->cartCarburant).'</td>
      	<td>'.DateFormating($table->date_mise_circulation).'</td>
      	<td>
		<img src="images/delete.gif" name="Supprimer" alt="'.($table->immatricule).'" 
		title="Supprimer '.($table->immatricule).'"  class="permission" id="'.$table->id.'">
		</td>
      	<td>
		<img src="images/edit.gif" name="Modifier" title="Modifier '.($table->immatricule).'" 
		 class="permission" id="'.$table->id.'">
		</td>
       </tr>';
	  	}
	}else{
		$lignes.='
      <tr >
      	<td colspan="5" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucune occurence à afficher !!
            </td>
		</tr>';
		}
//======================================================Envoyer les lignes trouvées
	$json['lignes']=$lignes;

echo(json_encode($json));
?>