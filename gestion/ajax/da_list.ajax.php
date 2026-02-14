<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
include("../../includes/pagination.class.php");
//=============================Tableau json
$json=array();
//=============================
if(!isset($page) || $page=='') $page=1;
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="Session terminée, veuillez vous reconnectez SVP!!";
	die(json_encode($json));
	}
//==============================Extraire les variables du post
extract($_POST); 
//====================tri
if(isset($Tri) && $Tri!=''){
	$_SESSION['Trier_bl']=$Tri;
	}
else if(!isset($_SESSION['Trier_bl'])){
	$_SESSION['Trier_bl']='dateda DESC';
	}
//=======Filtres
$chaine='';
//=================Types achats
$typeAch=array("Marchandise"=>"Marchandises stockables","MarchandiseN"=>"Marchandises non stockables","Prestation"=>"Prestations de services");
//=========== societe filtre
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
	$chaine.=" AND bl.idSociete IN(".$Rste.")  AND bl.idSociete IN(".$lessociete.")";
	else
	$chaine=" AND bl.idSociete IN(".$lessociete.")";	
	}
else
{   
	$chaine=" AND bl.idSociete = '".$_SESSION['util_gda_idSociete']."'";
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
//====Affecter le filtre 
$chaine.=$filtre_add;
//==========FIN LIMTATION DES ACCES
//====Recherches
	
if($rdated!='')
	$chaine.=" AND $RchoixDate >= '$rdated' ";
if($rdatef!='')
	$chaine.=" AND $RchoixDate <= '$rdatef' ";
if($rdate!='')
	$chaine.=" AND dateda = '$rdate'";
if($rutilisateur!='')
	$chaine.=" AND idCreate LIKE '$rutilisateur' ";
if($robjet!='')
	$chaine.=" AND bl.objetDem  LIKE '%".$robjet."%'";
if($rda!='')
	$chaine.=" AND bl.id LIKE '$rda'";
if($rStatut!='')
	$chaine.=" AND bl.statut LIKE '$rStatut'";
if($rTypeAchat!='')
	$chaine.=" AND bl.typeAchat LIKE '$rTypeAchat'";
if($Revenement!='')
	$chaine.=" AND bld.evenement LIKE '$Revenement'";
if($rTermine!='' && $rTermine!='undefined')
	$chaine.=" AND bl.termine LIKE '$rTermine'";
if($rSign=='Oui')
	$chaine.=" AND bl.statut LIKE 'signerDE'";
elseif($rSign=='Non')
	$chaine.=" AND bl.statut != 'signerDE'";
		
if($Rfrs != '')
	$chaine.="AND frs1 = '".$Rfrs."'";
	$lignes='';
	$sql_nbre="
			SELECT  s.RS AS societe,bl.dateda,bl.id AS idbl,user.nom AS user,bl.id AS refda,bl.idValidDem,bl.typeAchat,bl.statut,
			SUM(qte*pu) AS total,dateValidRP,bl.dateValidCG,bl.idValidRP,bl.idValidCG,bl.dateSignerRP,bl.dateSignerDE,
			bl.objetDem as objet, bl.observationDE as observationDE, f1.NomFrs  AS frs,bl.termine
			FROM bl_ent bl LEFT JOIN bl_detail bld ON bl.id=bld.idDA
			LEFT JOIN fournisseur f1 ON f1.codeFrs =bl.frs1
				LEFT JOIN utilisateur user ON user.id=bl.idCreate
				LEFT JOIN utilisateur valid  ON valid.id=bl.idValidDem 
				LEFT JOIN societe s ON s.id=bl.idSociete
			WHERE 1 $chaine
			GROUP BY bl.id
			ORDER BY ".$_SESSION['Trier_bl']."
	";
	//die($sql_nbre);
	$ss=mysql_query($sql_nbre);
echo mysql_error();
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
		  $total=0;
		  $alt++;
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
		  $duppl='';$suppr='';
		  if($table->statut=='brouillon'){
			$suppr='<img src="'.URL_APP.'images/delete.gif" name="Supprimer" alt="'.$table->refda.'" 
			title="Supprimer '.$table->refda.'"  class="permission" id="'.$table->idbl.'">';
		  }elseif($table->statut=='signerDE'){
			  $duppl='<img src="'.URL_APP.'images/dupliqur.png" name="Dupliquer" alt="'.$table->refda.'" 
			title="Dupliquer '.$table->refda.'"  class="permission" id="'.$table->idbl.'">';
		  }else{
			  $suppr='';
		  }
//			if($_SESSION['util_gda_signataire']=='de')
//				$suppr='<img src="'.URL_APP.'images/delete.gif" name="Supprimer" alt="'.$table->refda.'" 
//				title="Supprimer '.$table->refda.'"  class="permission" id="'.$table->idbl.'">';
		
		 $status=str_replace(array('encours','validerRP','validerCG','signerRP','signerDE'),
												 array('Attente validation RP','Attente validation CG',
													   'Attente signature RP','Attente signature DE','Terminé'),$table->statut);
		 if($_SESSION['util_gda_controleGestion']=='1' && $table->termine=='Non')
			 $termin='<td><img src="'.URL_APP.'images/valide.png" name="Terminer" alt="'.$table->refda.'" 
			title="Marquer '.$table->refda.' comme terminé"  class="permission" id="'.$table->idbl.'"></td>';
		 elseif($_SESSION['util_gda_controleGestion']=='1')
			 $termin='<td>'.$table->termine.'</td>';
		 else
			 $termin='';
		 if($table->statut=='signerRP' && $_SESSION['util_gda_signataire']=='de'){
			 $signerDA='<img class="Signer_DE" style="width:20px" title="Signer DA N° : '.$table->refda.'" src="'.URL_APP.'images/signature.png" id="'.$table->idbl.'" data-da="'.$table->refda.'">';
		 }else{
			 $signerDA=DateFormatingN($table->dateSignerDE);
		 }
	  $lignes.='
      <tr class="'.$cl.'">
	  	<td>'.$table->societe.'</td>
      	<td>'.$table->refda.'</td>
      	<td>'.$typeAch[$table->typeAchat].'</td>
		<td>'.DateFormating($table->dateda).'</td>
		<td>'.$table->user.'</td>
		<td>'.$table->objet.'</td>
		<td>'.$table->frs.'</td>
		<td>'.($table->observationDE).'</td>
		<td align="right">'.number_format($table->total,2,',',' ').'</td>
		
		<td>'.$status.'</td>
		<td>'.$signerDA.'</td>
		'.$termin.'
      	<td style="text-align:right">
		'.$suppr.'
		</td>
      	<td style="text-align:right">
		'.$duppl.'
		</td>
      	<td style="text-align:right">
		<img src="'.URL_APP.'images/edit.gif" name="Modifier" title="Modifier '.$table->refda.'" 
		 class="permission" id="'.$table->idbl.'">
		</td>
       </tr>';
	  	}
	}else{
		$lignes.='
      <tr >
      	<td colspan="14" class="liste_info">
            	<img src="'.URL_APP.'images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun enregistrement !!
            </td>
		</tr>';
		}
//======================================================Envoyer les lignes trouvées
	$json['lignes']=$lignes;
echo(json_encode($json));

?>