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
	$_SESSION['Trier_demande_visa']=$Tri;
	}
else if(!isset($_SESSION['Trier_demande_visa'])){
	$_SESSION['Trier_demande_visa']='date ASC';
	}
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//==============================con tmp
$chaine='';
            
if($rdemandeur!='')
	$chaine.=" AND d.idCreate = '".$rdemandeur."' ";	
if($rlisting!='')
	$chaine.=" AND listing LIKE '%".addslashes($rlisting)."%' ";	
if($redition!='')
	$chaine.=" AND edition = '".$redition."' ";	
if($rdate!='')
	$chaine.=" AND date = '".$rdate."' ";	
if($rcivilite!='')
	$chaine.=" AND civilite = '".$rcivilite."' ";	
if($rnom!='')
	$chaine.=" AND (d.nom LIKE '%".$rnom."%' OR d.prenom LIKE '%".$rnom."%')";	
if($rpasseport!='')
	$chaine.=" AND passeport LIKE '%".$rpasseport."%' ";	
			
if($rnationalite!=''){
	$chaine.=" AND nationalite LIKE '%".addslashes($rnationalite)."%' ";
			}
if($rfonction!=''){
	$chaine.=" AND d.fonction LIKE '%".$rfonction."%' ";
			}
if($rtype!=''){
	$chaine.=" AND type_demande LIKE '".$rtype."' ";
			}
if($rNotifierSG!=''){
	$chaine.=" AND d.notifierSG = '".$rNotifierSG."' ";
			}
if($rNotifierASS!=''){
	$chaine.=" AND d.notifierASS = '".$rNotifierASS."' ";
			}

if($Rsigner!=''){
	$chaine.=" AND d.signer = '".$Rsigner."' ";
			}

if($_SESSION['util_gda_supp']==1 || $_SESSION['util_gda_signataire']==1
   || $_SESSION['util_gda_signataire']==2 || $_SESSION['util_gda_signataire']==3){
	$filtre_add="";
}
//======Cas acheteur 
elseif($_SESSION['util_gda_signataire']==4){
	$filtre_add=" AND
	d.idCreate= ".$_SESSION['util_gda_idUser']." 
    ";
}
//============== Cas demandeur
elseif($_SESSION['util_gda_signataire']==5 || $_SESSION['util_gda_signataire']==4){
//============== Cas demandeur & Valideur
	if($_SESSION['util_gda_validation']==1 || $_SESSION['util_gda_resp']==1){
	$filtre_add="  AND
	u.idDepartement= ".$_SESSION['util_gda_idDept']." ";
	}else{
		//====Cas simple demandeur
	$filtre_add=" AND d.idCreate= ".$_SESSION['util_gda_idUser']."";
	}
}

$chaine.=$filtre_add;
	$lignes='';
	$sql_nbre="
			SELECT 	d.*,CONCAT(u.nom) demandeur
			FROM  demandevisa d
            LEFT JOIN utilisateur u ON u.id=d.idCreate
			WHERE 1 $chaine
			ORDER BY ".$_SESSION['Trier_demande_visa'];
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
      	<td>'.($table->demandeur).'</td>
      	<td>'.($table->listing).'</td>
      	<td>'.DateFormating($table->date).'</td>
      	<td>'.($table->civilite).'</td>
		<td>'.($table->nom.' '.$table->prenom).'</td>
		<td>'.($table->passeport).'</td>		
		<td>'.($table->nationalite).'</td>		
		<td>'.($table->fonction).'</td>		
		<td>'.($table->edition).'</td>		
		<td>'.($table->type_demande).'</td>		
		<td>'.DateFormatingN($table->dateNotifierASS).'</td>		
		<td>'.DateFormatingN($table->dateNotifierSG).'</td>		
		<td>'.DateFormatingN($table->dateSigner).'</td>		
      	<td>';
		if($table->signer=='Non')
		$lignes.='<img src="images/delete.gif" name="Supprimer" alt="'.($table->nom.' '.$table->prenom).'" 
		title="Supprimer '.($table->nom.' '.$table->prenom).'"  class="permission" id="'.$table->id.'">';
		 else
		$lignes.='<img src="images/valide.png" title="Contrat signé"  id="'.$table->id.'">';
		$lignes.='
		</td>
      	<td>
		<img src="images/edit.gif" name="Modifier" title="Modifier '.($table->nom.' '.$table->prenom).'" 
		 class="permission" id="'.$table->id.'">
		</td>
       </tr>';
	  	}
	}else{
		$lignes.='
      <tr >
      	<td colspan="16" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucune occurence à afficher !!
            </td>
		</tr>';
		}
//======================================================Envoyer les lignes trouvées
	$json['lignes']=$lignes;

echo(json_encode($json));
?>