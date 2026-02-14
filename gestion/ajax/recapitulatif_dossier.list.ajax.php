<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include("../../includes/pagination.class.php");
include('../../includes/config.inc.php');
//=============================Tableau json
$json=array();
//=============================
if(!isset($page) || $page=='') $page=1;
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="Session terminée, veuillez vous reconnectez SVP!";
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 
//====================tri
if(isset($Tri) && $Tri!=''){
	$_SESSION['Trier_recapitulatif_dossier']=$Tri;
	}
else if(!isset($_SESSION['Trier_recapitulatif_dossier'])){
	$_SESSION['Trier_recapitulatif_dossier']='numDa DESC';
	}

$res_soc=mysql_query("SELECT GROUP_CONCAT(idSoc SEPARATOR ',') idSoc 
FROM societe_utilisateur 
WHERE idUser='".$_SESSION['util_gda_idUser']."'
GROUP BY idUser");
$lessociete='';
if($ret=mysql_fetch_object($res_soc)){
	$lessociete=$ret->idSoc;
	}
if($lessociete!=''){
	if($Rste!='')
	$filtre_add.=" AND bl.idSociete IN(".$Rste.")  AND bl.idSociete IN(".$lessociete.")";
	else
	$filtre_add=" AND bl.idSociete IN(".$lessociete.")";	
	}
else
{   
	$filtre_add=" AND bl.idSociete = '".$_SESSION['util_gda_idSociete']."'";
}
//==============================Limie acces per signer
//====Cas supp admin OU les signataire
if($_SESSION['util_gda_supp']==1 || $_SESSION['util_gda_signataire']=='de'
   || $_SESSION['util_gda_signataire']=='tg' || $_SESSION['util_gda_controleGestion']=='1'){
	$filtre_add="";
}
//======Cas responsable de pole 
elseif($_SESSION['util_gda_resp']=='1'){
	$filtre_add=" AND bl.idDept='".$_SESSION['util_gda_idDept']."'";
}
//============== Cas gestion stock
elseif($_SESSION['util_gda_responsableStock']=='1'){
		$filtre_add=" AND ( 
		bl.typeAchat='Marchandise' OR bl.idCreate='".$_SESSION['util_gda_idUser']."')";
}else{
		$filtre_add=" AND bl.idCreate='".$_SESSION['util_gda_idUser']."'";
}

if($rbr!='') $chaine.=" AND br.nDocument LIKE '%".($rbr)."%'";
if($rbc!='') $chaine.=" AND bc.nDocument LIKE '%".($rbc)."%'";
if($rda!='') $chaine.=" AND idDa LIKE '%".($rda)."%'";
if($Rfrs!='') $chaine.=" AND da.frs1 LIKE '".($Rfrs)."'";

	$lignes='';
	$sql_nbre = "SELECT idDa as numDa,da.frs1,frs as fournisseur,totalHT,totalTTC,
			bc.nDocument numBc,br.nDocument numBr
				FROM 
				(SELECT bl.id AS idDa, bl.frs1, f1.NomFrs  AS frs,SUM(qte*pu) AS totalHT,
				SUM(qte*pu*(1+(ar.taxe/100))) AS totalTTC
				FROM bl_ent bl 
				LEFT JOIN bl_detail bld ON bl.id=bld.idDA
				LEFT JOIN article ar ON ar.codeArticle=bld.article
				LEFT JOIN fournisseur f1 ON f1.codeFrs =bl.frs1
				where 1 $filtre_add
                GROUP BY bl.id) da
				LEFT JOIN commande bc ON bc.idAncien=da.idDa and bc.typeDoc LIKE 'BC'
				LEFT JOIN commande br ON da.idDa=br.idAncien and br.typeDoc LIKE 'BR'
				WHERE (br.etat='encours' or br.etat is null) $chaine
				ORDER BY  ".$_SESSION['Trier_recapitulatif_dossier'];

	//die($sql_nbre);
	$ss=mysql_query($sql_nbre);
	echo mysql_error();
	$nbre=mysql_num_rows($ss);
	//============================pagination
	$pagina=new pagination(40,$nbre,$page);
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
		  $total=0;
		  $alt++;
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
	  $lignes.='
      <tr class="'.$cl.'">
      	<td>'.$table->fournisseur.'</td>
		<td style="text-align:right;padding-right:15px">'.number_format($table->totalHT,2,',',' ').'</td>
		<td style="text-align:right;padding-right:15px" >'.number_format($table->totalTTC,2,',',' ').'</td>
		<td>'.$table->numDa.'</td>
		<td>'.$table->numBc.'</td>
		<td>'.$table->numBr.'</td>
		<td></td>
       </tr>';
		 //<img src="../images/edit.gif" name="Modifier" title="Modifier '.$table->refda.'"  class="permission" id="'.$table->idbl.'">
	  	}
	}else{
		$lignes.='
      <tr >
      	<td colspan="11"  class="liste_info">
            	<img src="../images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun enregistrement !!
            </td>
		</tr>';
		}
//======================================================Envoyer les lignes trouvées
	$json['lignes']=$lignes;

echo(json_encode($json));
?>