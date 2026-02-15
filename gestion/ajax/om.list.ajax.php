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
	$_SESSION['Trier_om']=$Tri;
	}
else if(!isset($_SESSION['Trier_om'])){
	$_SESSION['Trier_om']='o.id DESC';
	}
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//==============================con tmp
if($_SESSION['util_gda_supp']==1){
	
}
elseif($_SESSION['util_gda_supp']==1 || $_SESSION['util_gda_signataire']=='de'
   ||  $_SESSION['util_gda_respAdministratif']=='1'){
	$chaine= " AND( o.statut != 'Brouillon' OR o.idCreate= ".$_SESSION['util_gda_idUser'] . ")";
}elseif($_SESSION['util_gda_resp']==1){
	$chaine= " AND u.idDepartement= ".$_SESSION['util_gda_idDept']." ";
}
else{
	$chaine= " AND (o.idCreate= ".$_SESSION['util_gda_idUser'] . " )";
}


if($rnOM!='')
	$chaine.=" AND o.om like '%".$rnOM."%' ";	
if($robjet!='')
	$chaine.=" AND o.objet LIKE '%".addslashes($robjet)."%' ";	
if($rville!='')
	$chaine.=" AND o.ville like '%".$rville."%' ";	
if($rpays!='')
	$chaine.=" AND ( o.pays like '%".$rpays."%' OR o.destination like '%".$rpays."%' ) ";	
if($rdateDeb!='')
	$chaine.=" AND o.date_du = '".$rdateDeb."' ";	
if($rdateFin!='')
	$chaine.=" AND o.date_au = '".$rdateFin."' ";	
if($rmoyen!='')
	$chaine.=" AND o.moyen_transport like '%".$rmoyen."%' ";
if($rtype!='')
	$chaine.=" AND o.type like '%".$rtype."%' ";
if($Rstatut!=''){
	$chaine.=" AND o.statut LIKE '%".$Rstatut."%' ";
			}
if($rdemandeur !='') $chaine .= "AND ( o.idCreate LIKE '$rdemandeur' )";
if($rproprietaire !='') $chaine .= "AND ( p.nom LIKE '%$rproprietaire%' OR o.collaborateur LIKE '%$rproprietaire%' )";

	$lignes='';
	$sql_nbre="
			SELECT 	o.*,  u.nom   as demandeurs, 
			CASE WHEN p.id IS NULL THEN o.collaborateur ELSE p.nom END AS proprietaire,
			case when o.type='Maroc' then destination else pays end as pdest
			FROM  ordre_mission o LEFT JOIN utilisateur u ON u.id=o.idCreate 
			LEFT JOIN utilisateur p ON p.id=o.demandeur
			WHERE 1 $chaine
			ORDER BY ".$_SESSION['Trier_om'];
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
		 $supp='';
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
		 //===============Signature DE
		 $signDE='';
		 if($table->statut=='Valide RA' && ( $_SESSION['util_gda_signataire']=='de' )){
				$signDE='<img class="Signer_DE" style="width:20px" title="Signer OM N° : '.$table->om.'" src="'.URL_APP.'images/signature.png" data-statut="'.$table->statut.'" id="'.$table->id.'" data-id="'.$table->id.'">';
			}
	  $lignes.='
      <tr class="'.$cl.'">
      	<td>'.($table->om).'</td>
      	<td>'.($table->type).'</td>
      	<td>'.($table->demandeurs).'</td>
      	<td>'.($table->proprietaire).'</td>
      	<td>'.($table->ville).'</td>
      	<td>'.($table->pdest).'</td>
		<td>'.DateFormating($table->date_du).'</td>
		<td>'.DateFormating($table->date_au).'</td>		
		<td>'.$table->objet.'</td>
		<td>'.($table->moyen_transport).'</td>	
		<td style="font-weight:bolder;text-align:right;font-size:11px">'.number_format($table->dotationJ, 0, "," , " ").'</td>	
		
		<td>'.($table->statut).' '.$signDE.'</td>			
      	<td>';
		if($table->statut=='Brouillon')
		$lignes.='<img   src="images/delete.gif" name="Supprimer" alt="'.($table->id).'" 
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