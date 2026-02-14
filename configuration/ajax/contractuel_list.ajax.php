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
	$_SESSION['Trier_contractuel']=$Tri;
	}
else if(!isset($_SESSION['Trier_contractuel'])){
	$_SESSION['Trier_contractuel']='nom ASC';
	}
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//==============================con tmp


if($Rtype!=''){
		$chaine.="AND type LIKE '%$Rtype%'";
		}
if($rnomComplet!=''){
		$chaine.="AND nom LIKE '%$rnomComplet%'";
		}
if($rice!=''){
		$chaine.="AND iceCode LIKE '%$rice%'";
		}
if($rtel!=''){
		$chaine.="AND tel LIKE '%$rtel%'";
		}
if($rpatente!=''){
		$chaine.="AND patente LIKE '%$rpatente%'";
		}
if($rrc!=''){
		$chaine.="AND rcCode LIKE '%$rrc%'";
		}


	$lignes='';
	$sql_nbre="
			SELECT 	*
			FROM  contractuel s 
			WHERE 1 $chaine
			ORDER BY ".$_SESSION['Trier_contractuel']."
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
		<td>'.($table->type).'</td>
      	<td>'.($table->nom).'</td>
		<td>'.($table->tel).'</td>
		<td>'.($table->iceCode).'</td>		
		<td>'.($table->patente).'</td>	
		<td>'.($table->rcCode).'</td>		
      	<td>
		<img src="images/delete.gif" name="Supprimer" alt="'.($table->nom).'" 
		title="Supprimer '.($table->nom).'"  class="permission" id="'.$table->id.'">
		</td>
      	<td>
		<img src="images/edit.gif" name="Modifier" title="Modifier '.($table->nom).'" 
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