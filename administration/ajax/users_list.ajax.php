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
	$_SESSION['Trier_users']=$Tri;
	}
else if(!isset($_SESSION['Trier_users'])){
	$_SESSION['Trier_users']='nom ASC';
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
if($rlogin!=''){
		$str_login='%'.$rlogin.'%';
		}else{
		$str_login='%'	;
			}
if($remail!=''){
		$str_email='%'.$remail.'%';
		}else{
		$str_email='%'	;
			}
if($rprofile!=''){
		$str_profile='%'.$rprofile.'%';
		}else{
		$str_profile='%'	;
			}
if($rdepartement!=''){
		$str_dept=' AND u.idDepartement='.$rdepartement;
		}else{
		$str_dept=''	;
			}
if($rste!=''){
		$str_dne='%'.$rste.'%';
		}else{
		$str_dne='%'	;
			}
if($rdesactive!=''){
		$str_rdesactive=" AND u.desactive =".$rdesactive;
		}else
		{$str_rdesactive="";}
	
	$lignes='';
	$sql_nbre="
			SELECT 	p.nomProfile,u.* ,s.rs as soc,d.designation AS dept
			FROM  profile p JOIN utilisateur u ON u.profile=p.id
			LEFT JOIN societe s ON s.id=u.idSociete
			LEFT JOIN departement d ON d.id=u.idDepartement
			WHERE nomProfile LIKE '$str_profile'
			AND nom LIKE '$str_nom'
			AND email LIKE '$str_email'
			AND login LIKE '$str_login'
			AND s.rs LIKE '$str_dne'
			$str_rdesactive
			$str_dept
			ORDER BY ".$_SESSION['Trier_users']."
	";
	//die($sql_nbre);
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
      	<td>'.$table->nom.'</td>
		<td>'.$table->login.'</td>
      	<td>'.$table->email.'</td>
      	<td>'.$table->nomProfile.'</td>
      	<td>'.$table->soc.'</td>
      	<td>'.$table->dept.'</td>
      	<td>'.str_replace(array('0','1'),array('Non','Oui'),$table->desactive).'</td>
      	<td>'.str_replace(array('0','1'),array('Non','Oui'),$table->supp).'</td>
      	<td>
		<img src="images/delete.gif" name="Supprimer" alt="'.$table->nom.'" 
		title="Supprimer '.$table->nom.'"  class="permission" id="'.$table->id.'">
		</td>
      	<td>
		<img src="images/edit.gif" name="Modifier" title="Modifier '.$table->nom.'" 
		 class="permission" id="'.$table->id.'">
		</td>
       </tr>';
	  	}
	}else{
		$lignes.='
      <tr >
      	<td colspan="9" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun utilisateur à afficher !!
            </td>
		</tr>';
		}
//======================================================Envoyer les lignes trouvées
	$json['lignes']=$lignes;

echo(json_encode($json));
?>