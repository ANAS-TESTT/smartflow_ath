<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');

include("../../includes/pagination.class.php");
//=============================Tableau json
$json=array();
//=============================
if(!isset($page) || $page=='') $page=1;
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="Session terminée, veuillez vous reconnectez SVP!!";
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 
//====================tri
if(isset($Tri) && $Tri!=''){
	$_SESSION['Trier_frs_beneficiaire']=$Tri;
	}
else if(!isset($_SESSION['Trier_frs_beneficiaire'])){
	$_SESSION['Trier_frs_beneficiaire']='id DESC';
	}
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');

//=========== societe filtre
$res_soc=mysql_query("SELECT idSoc FROM societe_utilisateur 
WHERE idUser='".$_SESSION['util_gda_idUser']."'");
$i=mysql_num_rows($res_soc);
$lessociete='';
$j=0;
while($ret=mysql_fetch_object($res_soc)){
	$j++;
	$lessociete.=$ret->idSoc;
	if($j<$i) $lessociete.=',';
	}
if($lessociete!=''){
	if($Rste!='')
	$filtre_soc=" AND frs.idSociete IN(".$Rste.")";
	else
	$filtre_soc=" AND frs.idSociete IN(".$lessociete.")";
	
	}
else
{   
	$filtre_soc=" AND frs.idSociete = '".$_SESSION['util_gda_idSociete']."'";
	}

if($rnom!=''){
		$rnom='%$rnom%';
		}else{
		$rnom='%'	;
			}
if($radresse!=''){
		$radresse='%$radresse%';
		}else{
		$radresse='%'	;
			}
if($ractivite!=''){
		$ractivite='%$ractivite%';
		}else{
		$ractivite='%'	;
			}
	$lignes='';
	$sql_nbre="
			SELECT *
			FROM frs_beneficiaire frs 
			WHERE nom LIKE '$rnom'
				AND activite LIKE '$ractivite'
				AND adresse LIKE '$radresse'
				$filtre_soc
			ORDER BY ".$_SESSION['Trier_frs_beneficiaire']."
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
      	<td>'.$table->adresse.'</td>
		<td>'.$table->tel.'</td>
		<td>'.$table->email.'</td>
		<td>'.$table->activite.'</td>
      	<td style="text-align:right">
		<img src="images/delete.gif" name="Supprimer" title="Supprimer '.$table->nom.'" 
		 class="permission" id="'.$table->id.'" alt="'.$table->nom.'">
		</td>
      	<td style="text-align:right">
		<img src="images/edit.gif" name="Modifier" title="Modifier '.$table->nom.'" 
		 class="permission" id="'.$table->id.'" alt="'.$table->nom.'">
		</td>
       </tr>';
	  	}
	}else{
		$lignes.='
      <tr >
      	<td colspan="7" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun enregistrement !!
            </td>
		</tr>';
		}
//======================================================Envoyer les lignes trouvées
	$json['lignes']=$lignes;

echo(json_encode($json));
?>