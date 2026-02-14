<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//die('okkkkk');
include("../../includes/pagination.class.php");
//=============================Tableau json
$json=array();
//=============================
if(!isset($page) && $page=='') $page=1;
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="Session terminée, veuillez vous reconnectez SVP!!";
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 
//====================tri
if(isset($Tri) && $Tri!=''){
	$_SESSION['Trier_dc']=$Tri;
	}
else if(!isset($_SESSION['Trier_dc'])){
	$_SESSION['Trier_dc']='dc.id DESC';
	}
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//==============================con tmp

$chaine=" AND dc.idCreate= ".$_SESSION['util_gda_idUser']." OR (u.idDepartement= ".$_SESSION['util_gda_idDept']." and  ".$_SESSION['util_gda_resp']." =1 ) ";
if(($_SESSION['util_gda_idDept']==11  && $_SESSION['util_gda_resp']==1) || $_SESSION['util_gda_profile']==1 || $_SESSION['util_gda_fonction']=='Trésorier Général' || $_SESSION['util_gda_fonction']== 'Directeur exécutif' )$chaine='';


if($Rdemandeur!='')
	$chaine.=" AND dc.demandeur = '".$Rdemandeur."' ";	
if($Rdemande!='')
	$chaine.=" AND dc.demande = '".($Rdemande)."' ";	
if($Rfonction!='')
	$chaine.=" AND dc.fonction LIKE '%".$Rfonction."%' ";	
if($Rpole!='')	
	$chaine.=" AND d.id LIKE '".($Rpole)."' ";	
if($RdateDu!='')
	$chaine.=" AND dc.dateDu = '".$RdateDu."' ";	
if($RdateAu!='')
	$chaine.=" AND dc.dateAu = '".$RdateAu."' ";	
if($RdateRep!='')
	$chaine.=" AND ( dc.dateReprise = '".$RdateRep."' )";
if($Rinterim!='')
	$chaine.=" AND (dc.interim = '".$Rinterim."' )";
if($Rstatut!=''){
	$chaine.=" AND dc.statut LIKE '%".$Rstatut."%' ";
			}
	$lignes='';
	$sql_nbre="
			SELECT dc.*,u.nom demandeurNom,i.nom interimNom,d.designation,d.designation pole
			FROM demande_conges dc
			LEFT JOIN utilisateur u ON dc.demandeur=u.id
			LEFT JOIN departement d ON u.idDepartement=d.id
			LEFT JOIN utilisateur i ON dc.interim=i.id
			WHERE 1 $chaine
			ORDER BY ".$_SESSION['Trier_dc'];
	//die($sql_nbre);
	$ss=mysql_query($sql_nbre);
	echo(mysql_error($con));
	$nbre=mysql_num_rows( $ss);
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
		 /*$status=str_replace(array('signerTG','signerVP'), array('Terminé','Signé par VP'),$table->statut);
		  $alt++;*/
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
	  $lignes.='
      <tr class="'.$cl.'">
      	<td>'.($table->demandeurNom).'</td>
      	<td>'.($table->demande).'</td>
      	<td>'.($table->fonction).'</td>
		<td>'.($table->pole).'</td>
		<td>'.DateFormating($table->dateDu).'</td>		
		<td>'.DateFormating($table->dateAu).'</td>
		<td>'.($table->nbrJ).'</td>		
		<td>'.($table->dateReprise).'</td>		
		<td>'.($table->interimNom).'</td>				
		<td>'.($table->statut).'</td>				
      	<td>';
		if($table->statut=='Encours')
		$lignes.='<img src="images/delete.gif" name="Supprimer" alt="'.($table->id).'" 
		title="Supprimer '.$table->id.'"  class="permission" id="'.$table->id.'">&nbsp;&nbsp;';
		$lignes.='<img src="images/edit.gif" name="Modifier" title="Modifier '.$table->id.'" 
		 class="permission" id="'.$table->id.'">
		</td>
       </tr>';
	  	}
	}else{
		$lignes.='
      <tr >
      	<td colspan="12" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucune occurence à afficher !!
            </td>
		</tr>';
		}
//======================================================Envoyer les lignes trouvées
	$json['lignes']=$lignes;

echo(json_encode($json));
?>