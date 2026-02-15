<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');

include("../../includes/pagination.class.php");
//=============================Tableau json
$json=array();
//=============================
if(!isset($page) && $page!='') $page=1;
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="Session terminée, veuillez vous reconnectez SVP!!";
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
require_once('../../includes/config.inc.php');
//==============================con tmp
	
	$lignes='';
	$sql_nbre="
			SELECT 	f.*,op.statut
			FROM  op_factures f JOIN ordre_paiement op ON f.idOP=op.id
			WHERE idOP=$idModif
			ORDER BY id DESC
	";
	$result =mysql_query($sql_nbre);
	$nbre=mysql_num_rows($result);

	if($nbre>0){
		$alt=0;
		///=======================Afficher les utilisateurs
	 while($table=mysql_fetch_object($result))
	  {
		  
		  $alt++;
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
		  
		  if($table->statut!='encours')
		  $modif='	<td></td>	<td></td>';
		  else
		  $modif='<td>
		<img src="images/delete.gif" name="SupprimerD" alt="'.$table->nFacture.'" 
		title="Supprimer '.$table->nFacture.'"  class="permission" id="'.$table->id.'">
		</td>
      	<td>
		<img src="images/edit.gif" name="ModifierD" title="Modifier '.$table->nFacture.'" 
		 class="permission" id="'.$table->id.'">
		</td>';
	  $lignes.='
      <tr class="'.$cl.'">
      	<td>'.$table->nFacture.'</td>
		<td>'.DateFormating($table->date).'</td>
		<td>'.number_format($table->montant,2,',',' ').'</td>
      	
		'.$modif.'
       </tr>';
	  	}
	}else{
		$lignes.='
      <tr >
      	<td colspan="5" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucune occurence!
            </td>
		</tr>';
		}
//======================================================Envoyer les lignes trouvées
	$json['lignes']=$lignes;

echo(json_encode($json));
?>