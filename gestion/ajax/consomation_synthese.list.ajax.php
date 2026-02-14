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
	$_SESSION['Trier_cc']=$Tri;
	}
else if(!isset($_SESSION['Trier_cc'])){
	$_SESSION['Trier_cc']='o.id DESC';
	}
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//==============================con tmp
$chaine='';
if($Rvehicule!='')
	$chaine.=" AND o.vehicule LIKE '%".$Rvehicule."%' ";
if($RdateDu!='' && $RdateAu!='')
	$chaine.=" AND o.dateDemande BETWEEN  '".$RdateDu."' and '".$RdateAu."' ";
	$lignes='';
	$sql_nbre="
			SELECT vehicule,MIN(kmDepart) kmDepart,MAX(kmFin) kmFin,SUM(kmParcourus) kmParcourus,SUM(carburant) carburant,(SUM(carburant)/SUM(kmParcourus))*100 consomationMoyen
			FROM consomation_carburant o
			LEFT JOIN utilisateur u ON o.idConducteur=u.id
			WHERE 1 $chaine
			GROUP BY vehicule
			ORDER BY ".$_SESSION['Trier_cc'];
	//die($sql_nbre);
	$ss=mysql_query($sql_nbre);
	echo(mysql_error());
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
		 /*$status=str_replace(array('signerTG','signerVP'), array('Terminé','Signé par VP'),$table->statut);
		  $alt++;*/
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
	  $lignes.='
      <tr class="'.$cl.'">
      	<td>'.($table->vehicule).'</td>
      	<td>'.($table->kmDepart).'</td>
		<td>'.($table->kmFin).'</td>
		<td>'.($table->kmParcourus).'</td>		
		<td>'.$table->carburant.'</td>
		<td>'.($table->consomationMoyen).'</td>				
      	<td>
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