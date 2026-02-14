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
	$json["erreur"]="Session terminée, veuillez vous reconnectez SVP!!";
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 
//====================tri
if(isset($Tri) && $Tri!=''){
	$_SESSION['Trier_op']=$Tri;
	}
else if(!isset($_SESSION['Trier_op'])){
	$_SESSION['Trier_op']='date ASC';
	}
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//==============================con tmp
$chaine='';
if($rdate!='')
	$chaine.=" AND op.date = '".$rdate."' ";	
if($rnOP!='')
	$chaine.=" AND op.id LIKE '%".addslashes($rnOP)."%' ";	
if($robjet!='')
	$chaine.=" AND objetDepense = '".$robjet."' ";	
if($rfrs!='')
	$chaine.=" AND op.idFrs = '".$rfrs."' ";	
if($rmontant!='')
	$chaine.=" AND op.montant = '".$rmontant."' ";	
if($rdevise!='')
	$chaine.=" AND op.idDevise LIKE '%".$rdevise."%' ";	
if($rsupport!='')
	$chaine.=" AND (op.nSupportEngagement LIKE '%".$rsupport."%' )";	
if($rfactures!=''){
	$chaine.=" AND fa.nFacture LIKE '%".addslashes($rfactures)."%' ";
			}
if($Rstatut!=''){
	$chaine.=" AND op.statut LIKE '%".$Rstatut."%' ";
			}

	$lignes='';
	$sql_nbre="
			SELECT 	op.*,CONCAT(u.nom) demandeur,GROUP_CONCAT(fa.nFacture SEPARATOR ',') factures,f.NomFrs frs
			FROM  ordre_paiement op LEFT JOIN op_factures fa ON op.id=fa.idOP
            LEFT JOIN utilisateur u ON u.id=op.idCreate
			LEFT JOIN fournisseur f ON f.codeFrs=op.idFrs
			WHERE 1 $chaine
			GROUP BY op.id
			ORDER BY ".$_SESSION['Trier_op'];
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
		 $status=str_replace(array('signerTG','signerVP'), array('Terminé','Signé par VP'),$table->statut);
		  $alt++;
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
	  $lignes.='
      <tr class="'.$cl.'">
      	<td>'.($table->id).'</td>
      	<td>'.DateFormating($table->date).'</td>
      	<td>'.($table->objetDepense).'</td>
      	<td>'.($table->frs).'</td>
		<td>'.($table->idDevise).'</td>
		<td>'.($table->montant).'</td>		
		<td>'.strtoupper($table->supportEngagement). ' '.$table->nSupportEngagement.'</td>
		<td>'.($table->factures).'</td>		
		<td>'.($status).'</td>			
      	<td>';
		if($table->statut=='encours')
		$lignes.='<img src="images/delete.gif" name="Supprimer" alt="'.($table->id).'" 
		title="Supprimer '.$table->id.'"  class="permission" id="'.$table->id.'">';
		$lignes.='
		</td>
      	<td>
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