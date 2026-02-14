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
	$_SESSION['Trier_cc']='c.id DESC';
	}
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//==============================con tmp
$chaine='';
if($Rom!='')
	$chaine.=" AND o.om = '".$Rom."' ";	
if($Rconducteur!='')
	$chaine.=" AND (u.nom LIKE '%".addslashes($Rconducteur)."%' OR o.collaborateur LIKE '%".addslashes($Rconducteur)."%' ) ";	
if($Rdestination!='')
	$chaine.=" AND c.destination LIKE '%".$Rdestination."%' ";	
if($Rremarque!='')
	$chaine.=" AND c.remarque LIKE '%".addslashes($Rremarque)."%' ";	
if($Rdate!='')
	$chaine.=" AND c.dateDemande = '".$Rdate."' ";	
if($Rvehicule!='')
	$chaine.=" AND c.vehicule LIKE '%".$Rvehicule."%' ";	
if($Rmotif!='')
	$chaine.=" AND (c.motif LIKE '%".$Rmotif."%' )";

	$lignes='';
	$sql_nbre="
		SELECT c.id, c.orderMission, c.kmDepart, c.kmFin, c.kmParcourus,
		c.numCarte, c.remarque, c.carburant,o.om as numOrdreMission, c.dateDemande as date_du,c.dateRetour as date_au, 
		c.motif,c.destination, c.vehicule as vehicule,c.prixPaye,
		u.nom as  conducteur
			FROM consomation_carburant c
			LEFT JOIN ordre_mission o on o.id = c.orderMission
			LEFT JOIN utilisateur u ON c.idConducteur=u.id
			WHERE 1 $chaine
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
      	<td>'.($table->numOrdreMission).'</td>
      	<td>'.DateFormating($table->date_du).'</td>
      	<td>'.($table->conducteur).'</td>
		<td>'.($table->vehicule).'</td>
		<td>'.($table->motif).'</td>		
		<td>'.$table->destination.'</td>
		<td>'.($table->kmDepart).'</td>		
		<td>'.($table->kmFin).'</td>		
		<td>'.($table->kmParcourus).'</td>			
		<td>'.($table->remarque).'</td>			
      	<td>';
		 $lignes.='<img src="images/delete.gif" name="Supprimer" alt="'.($table->id).'" 
		title="Supprimer '.$table->id.'"  class="permission" id="'.$table->id.'">';
		$lignes.='
		<img src="images/edit.gif" name="Modifier" title="Modifier '.$table->id.'" 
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