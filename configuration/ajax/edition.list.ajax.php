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
	$json["erreur"]="Session terminée, veuillez vous reconnecter!";
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 
//====================tri
if(isset($Tri) && $Tri!=''){
	$_SESSION['Trier_edition']=$Tri;
	}
else if(!isset($_SESSION['Trier_edition'])){
	$_SESSION['Trier_edition']='designation ASC,annee DESC';
	}
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');	
include('../../includes/config.inc.php');
//==============================con tmp
$chaine='';

if($rdesignation!=''){
	$chaine.=" AND designation LIKE '%".$rdesignation."%' ";	
			}
if($redition1!=''){
	$chaine.=" AND edition1 LIKE '%".$edition1."%' ";
			}
if($revent1!=''){
	$chaine.=" AND event1 = '".$revent1."' ";
			}
if($redition2!=''){
	$chaine.=" AND edition2 LIKE '%".$redition2."%' ";
			}
if($revent2!=''){
	$chaine.=" AND event2 = '".$revent2."' ";
			}
if($rdate_debut!=''){
	$chaine.=" AND date_debut = '".$rdate_debut."' ";
			}
if($rdate_fin!=''){
	$chaine.=" AND date_fin = '".$rdate_fin."' ";
			}
if($rannee!=''){
	$chaine.=" AND annee LIKE '%".$rannee."%' ";
			}						
	$lignes='';
	$sql_nbre="
			SELECT 	s.*
			FROM  edition s WHERE 1 ".$chaine." 
			ORDER BY ".$_SESSION['Trier_edition']."";
	//die($sql_nbre);
	$ss=mysql_query($sql_nbre);
echo mysql_error();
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
		<td>'.($table->annee).'</td>
		<td>'.DateFormating($table->date_debut).'</td>
		<td>'.DateFormating($table->date_fin).'</td>
		<td>'.($table->event1).'</td>		
		<td>'.($table->edition1).'</td>	
		<td>'.($table->event2).'</td>		
		<td>'.($table->edition2).'</td>	
      	<td>
		<img src="images/delete.gif" name="Supprimer" alt="'.($table->designation).'" 
		title="Supprimer '.($table->designation).'"  class="permission" id="'.$table->id.'">
		</td>
      	<td>
		<img src="images/edit.gif" name="Modifier" title="Modifier '.($table->designation).'" 
		 class="permission" id="'.$table->id.'">
		</td>
       </tr>';
	  	}
	}else{
		$lignes.='
      <tr >
      	<td colspan="10" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucune occurence à afficher !!
            </td>
		</tr>';
		}
//======================================================Envoyer les lignes trouvées
	$json['lignes']=$lignes;

echo(json_encode($json));
?>