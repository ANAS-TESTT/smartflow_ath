<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');

include("../includes/pagination.class.php");
//=============================Tableau json
$json=array();
//=============================
if(!isset($page) or $page=='' or empty($page) or trim(strtoupper($page))=='NULL') $page=1;
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="Session terminée, veuillez vous reconnectez SVP!!";
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 
//====================tri
if(isset($Tri) && $Tri!=''){
	$_SESSION['Trier_ep']=$Tri;
	}
else if(!isset($_SESSION['Trier_ep'])){
	$_SESSION['Trier_ep']='ca DESC';
	}
//==============================Config connexion  a la base de données
include('../includes/config.inc.php');
//==============================con tmp

if($rdated!=''){
		$str_dated=''.ReDateFormating($rdated).'';
		}else{
		$str_dated='%'	;
			}
if($rdatef!=''){
		$str_datef=''.ReDateFormating($rdatef).'';
		}else{
		$str_datef='%'	;
			}

if($rsection!=''){
		$str_section=''.$rsection.'';
		}else{
		$str_section='%'	;
			}
if($ractivite!=''){
		$str_activite=''.$ractivite.'';
		}else{
		$str_activite='%'	;
			}
if($rfamille!=''){
		$str_famille=''.$rfamille.'';
		}else{
		$str_famille='%'	;
			}
//////////////////////////////////////superAdmin
if($_SESSION['util_gda_supp']==0){
	$str_dne=" AND bl.code_dne like '".$_SESSION['util_gda_code_dne']."'";
	}
else{
	$str_dne='';
	}
	//==============================Total CA
	$sql_ca="
			SELECT sum(qte*pu) AS total
			FROM bl_ent bl LEFT JOIN bl_detail bld ON bl.id=bld.idBL
				 JOIN section s ON s.cod=bld.section
				 JOIN famille f ON f.cod=s.famille
			WHERE  (bld.section LIKE '$str_section' OR bld.section IS NULL)
				AND (s.famille LIKE '$str_famille' OR s.famille IS NULL)
				AND (f.activite LIKE '$str_activite' OR f.activite IS NULL)
				AND bl.datebl BETWEEN '$str_dated' AND '$str_datef'
				$str_dne
	";
	$res_ca=mysql_query($sql_ca);
	if($ret_ca=mysql_fetch_object($res_ca))
		$json['totalca']=number_format($ret_ca->total,2,',',' ');
	else
		$json['totalca']='0,00';
		
	$lignes='';
	$sql_nbre="
			SELECT dnes.lib as dne,sum(qte*pu) AS ca
			FROM bl_ent bl LEFT JOIN bl_detail bld ON bl.id=bld.idBL
				 JOIN section s ON s.cod=bld.section
				 JOIN famille f ON f.cod=s.famille
			JOIN dnes ON dnes.code_dne=bl.code_dne
			WHERE (bld.section LIKE '$str_section' OR bld.section IS NULL)
				AND (s.famille LIKE '$str_famille' OR s.famille IS NULL)
				AND (f.activite LIKE '$str_activite' OR f.activite IS NULL)
			AND bl.datebl BETWEEN '$str_dated' AND '$str_datef'
			$str_dne
			GROUP BY dne
			ORDER BY ".$_SESSION['Trier_ep']."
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
	echo mysql_error();
	if($nbre>0){
		$alt=0;
		///=======================Afficher les utilisateurs
	 while($table=mysql_fetch_object($result))
	  {
		  
		  $alt++;
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
		  
	  $lignes.='
      <tr class="'.$cl.'">
      	<td style="height:20px">'.$table->dne.'</td>
		<td align="right">'.number_format($table->ca,2,',',' ').'</td>
		
      	
       </tr>';
	  	}
	}else{
		$lignes.='
      <tr >
      	<td colspan="2" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun enregistrement !!
            </td>
		</tr>';
		}
	
//======================================================Envoyer les lignes trouvées
	$json['lignes']=$lignes;

echo(json_encode($json));
?>