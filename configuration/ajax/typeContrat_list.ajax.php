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
	$_SESSION['Trier_contrat']=$Tri;
	}
else if(!isset($_SESSION['Trier_contrat'])){
	$_SESSION['Trier_contrat']='s.nomContrat ASC';
	}
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');	
include('../../includes/config.inc.php');
//==============================con tmp
$chaine='';
if($rnomcontrat!=''){
	$chaine.=" AND nomcontrat LIKE '%".$rnomcontrat."%' ";	
			}
if($rsignataire_a!=''){
	$chaine.=" AND signataire_1 LIKE '%".$rsignataire_a."%' ";
			}
if($rsignataire_b!=''){
	$chaine.=" AND signataire_2 LIKE '%".$rsignataire_b."%' ";
			}
if($rfonction_a!=''){
	$chaine.=" AND fonction_1 LIKE '%".$rfonction_a."%' ";
			}
if($rfonction_b!=''){
	$chaine.=" AND fonction_2 LIKE '%".$rfonction_b."%' ";
			}
if($rfait_a!=''){
	$chaine.=" AND fichier LIKE '%".$rfait_a."%' ";
			}						
	$lignes='';
	$sql_nbre="
			SELECT 	*
			FROM  type_contrat s WHERE 1 ".$chaine." 
			ORDER BY ".$_SESSION['Trier_contrat']."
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
      	<td>'.($table->nomContrat).'</td>
		<td>'.($table->signataire_1).'</td>
		<td>'.($table->fonction_1).'</td>
		<td>'.($table->signataire_2).'</td>		
		<td>'.($table->fonction_2).'</td>	
		<td>'.($table->fichier).'</td>		
      	<td>
		<img src="images/delete.gif" name="Supprimer" alt="'.($table->nomContrat).'" 
		title="Supprimer '.($table->nomContrat).'"  class="permission" id="'.$table->id.'">
		</td>
      	<td>
		<img src="images/edit.gif" name="Modifier" title="Modifier '.($table->nomContrat).'" 
		 class="permission" id="'.$table->id.'">
		</td>
       </tr>';
	  	}
	}else{
		$lignes.='
      <tr >
      	<td colspan="7" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucune occurence à afficher !!
            </td>
		</tr>';
		}
//======================================================Envoyer les lignes trouvées
	$json['lignes']=$lignes;

echo(json_encode($json));
?>