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
	$_SESSION['Trier_contrat_contractuel']=$Tri;
	}
else if(!isset($_SESSION['Trier_contrat_contractuel'])){
	$_SESSION['Trier_contrat_contractuel']='contractuel ASC';
	}
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//==============================con tmp
$chaine='';
if($redition!='')
	$chaine.=" AND edition = '".$redition."' ";	
if($rutilisateur!='')
	$chaine.=" AND c.idCreate = '".$rutilisateur."' ";	
if($ridContractuel!='')
	$chaine.=" AND idContractuel = '".$ridContractuel."' ";	
if($ridType!='')
	$chaine.=" AND idContrat = '".$ridType."' ";	
if($rdebut!='')
	$chaine.=" AND debut_contrat = '".$rdebut."' ";	
if($rfin!='')
	$chaine.=" AND fin_contrat = '".$rfin."' ";	
			
if($rmission!=''){
	$chaine.=" AND mission LIKE '%".$rmission."%' ";
			}
if($rtypeHonoraire!=''){
	$chaine.=" AND typeHonoraire = '".$rtypeHonoraire."' ";
			}
if($rmontantBrut!=''){
	$chaine.=" AND montantBrut = '".$rmontantBrut."' ";
			}
if($rmontantBrut!=''){
	$chaine.=" AND montantNet = '".$rmontantNet."' ";
			}
if($Rsigner!=''){
	$chaine.=" AND c.signerDE = '".$Rsigner."' ";
			}
/*if($RsignerTR!=''){
	$chaine.=" AND c.signerTR = '".$RsignerTR."' ";
			}*/

if($_SESSION['util_gda_supp']==1 || $_SESSION['util_gda_signataire']=='de'
   || $_SESSION['util_gda_signataire']=='tg' || $_SESSION['util_gda_respAdministratif']=='1'){
	$filtre_add="";
}else{
		//====Cas simple demandeur
	$filtre_add=" AND c.idCreate= ".$_SESSION['util_gda_idUser']."";
	}

$chaine.=$filtre_add;
	$lignes='';
	$sql_nbre="
			SELECT 	c.*,cont.nom contractuel,tc.nomContrat typeContrat,u.nom utilisateur
			FROM  contratContractuel c JOIN contractuel cont ON cont.id=c.idContractuel
			LEFT JOIN type_contrat tc ON tc.id=c.idContrat
            LEFT JOIN utilisateur u ON u.id=c.idCreate
			WHERE 1 $chaine
			ORDER BY ".$_SESSION['Trier_contrat_contractuel'];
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
		  
		  $alt++;
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
		  
	  $lignes.='
      <tr class="'.$cl.'">
      	<td>'.($table->utilisateur).'</td>
      	<td>'.($table->contractuel).'</td>
      	<td>'.($table->typeContrat).'</td>
		<td>'.($table->mission).'</td>
		<td>'.($table->typeHonoraire).'</td>		
		<td class="nbr">'. number_format($table->montantBrut,2,',',' ').'</td>	
		<td class="nbr">'. number_format($table->montantNet,2,',',' ').'</td>	
		<td>'.DateFormating($table->debut_contrat).'</td>
		<td>'.DateFormating($table->fin_contrat).'</td>		
		<td>'.($table->edition).'</td>		
		<td>'.DateFormatingN($table->dateSignerDE).'</td>		
		<!--<td>'.DateFormatingN($table->dateSignerTR).'</td>-->		
      	<td>';
		if($table->valid=='Non')
		$lignes.='<img src="images/delete.gif" name="Supprimer" alt="'.($table->contractuel).'" 
		title="Supprimer '.($table->contractuel).'"  class="permission" id="'.$table->id.'">';
		 else
		$lignes.='<img src="images/valide.png" title="Contrat signé"  id="'.$table->id.'">';
		$lignes.='
		</td>
      	<td>
		<img src="images/edit.gif" name="Modifier" title="Modifier '.($table->contractuel).'" 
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