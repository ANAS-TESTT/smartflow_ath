<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
include("../../includes/pagination.class.php");
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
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
	$_SESSION['Trier_br']=$Tri;
	}
else if(!isset($_SESSION['Trier_br'])){
	$_SESSION['Trier_br']='date DESC';
	}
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
	$chaine.=" AND da.idSociete IN(".$Rste.")";
	else
	$chaine=" AND da.idSociete IN(".$lessociete.")";	
	}
else
{   
	$chaine=" AND da.idSociete = '".$_SESSION['util_gda_idSociete']."'";
}
//==============================Limite acces pour signataire
//====Cas supp admin OU les signataire
if($_SESSION['util_gda_supp']==1 || $_SESSION['util_gda_signataire']=='de'
   || $_SESSION['util_gda_signataire']=='tg' || $_SESSION['util_gda_controleGestion']=='1'){
	$filtre_add="";

}
//======Cas responsable de pole 
elseif($_SESSION['util_gda_resp']=='1'){
	$filtre_add=" AND da.idDept='".$_SESSION['util_gda_idDept']."'";
}
//============== Cas gestion stock
elseif($_SESSION['util_gda_responsableStock']=='1'){
		$filtre_add="  AND ( 
		da.typeAchat='Marchandise' OR   da.idCreate='".$_SESSION['util_gda_idUser']."')";
}else{
		$filtre_add=" AND da.idCreate='".$_SESSION['util_gda_idUser']."'";
}
//====Affecter le filtre 
$chaine.=$filtre_add;
//==========FIN LIMTATION DES ACCES

$chaine.=$filtre_add;

if($rTermine!='' && $rTermine!='undefined')
	$chaine.=" AND bl.terminer LIKE '$rTermine'";
if($rNotifie!='' && $rNotifie!='undefined')
	$chaine.=" AND bl.notifier LIKE '$rNotifie'";
if($rnBC!='') $chaine.=" AND UPPER(bl.nDocument) LIKE '%". strtoupper($rnBC)."%'";
if($rnDA!='') $chaine.=" AND da.id LIKE '%". strtoupper($rnDA)."%'";
if($rfrs!='') $chaine.=" AND UPPER(bl.idFrs) LIKE '".strtoupper($rfrs)."'";
//if($rdated!='') $chaine.=" AND bl.$RchoixDate BETWEEN '".($rdated)."' AND '".($rdatef)."'";

if($rdated!='')
	$chaine.=" AND bl.$RchoixDate >= '$rdated' ";
if($rdatef!='')
	$chaine.=" AND bl.$RchoixDate <= '$rdatef' ";
if($rdateBC!='') $chaine.=" AND bl.date = '".($rdateBC)."'";
if($robjet!='') $chaine.=" AND bl.Objet_de_la_commande LIKE '%".($robjet)."%'";
if($rutilisateur!='') $chaine.=" AND da.idCreate = '".($rutilisateur)."'";
if($RsignerDE=='Oui') $chaine.=" AND bl.idSignerDE > 0";
elseif($RsignerDE=='Non') $chaine.=" AND bl.idSignerDE =0";
if($RsignerTG=='Oui') $chaine.=" AND bl.idSignerTG > 0";
elseif($RsignerTG=='Non') $chaine.=" AND d.idSignerTG =0";
if($rtotal_ttc!='') $chaine.=" AND  total_ttc = ".($rtotal_ttc)."";
if($rSign=='Oui')
	$chaine.=" AND bl.etat LIKE 'signerDE'";
elseif($rSign=='Non')
	$chaine.=" AND bl.etat != 'signerDE'";

if($rStatut=='attenteDE')
	$chaine.=" AND(( bl.etat LIKE 'signerRP' AND da.typeAchat IN('Prestation','MarchandiseN') ) 
	OR ( bl.etat LIKE 'signerGS' AND da.typeAchat LIKE 'Marchandise'))";
elseif($rStatut=='attenteGS')
	$chaine.=" AND( ( bl.etat LIKE 'signerRP' AND da.typeAchat LIKE 'Marchandise'))";
elseif($rStatut!='') 
	$chaine.=" AND( bl.etat LIKE '$rStatut' )";
	
	$lignes='';
	$sql_nbre = "SELECT da.id da,bl.nDocument nbc, bl.date,bl.devise,bl.total_ttc,f.NomFrs frs,
	bl.Demandeur demandeur,bl.etat statut,
	bl.idSignerTG,bl.dateSignerTG,bl.idSignerDE,bl.dateSignerDE,
	bl.Objet_de_la_commande objet,bl.annuler,da.typeAchat,bl.terminer,bl.notifier,bl.dateNotifier
	FROM  commande bl 
	LEFT JOIN bl_ent da ON da.id=bl.idAncien 
	LEFT JOIN fournisseur f ON f.codeFrs=bl.idFrs
	WHERE bl.typeDoc LIKE 'BR'
		 $chaine
	ORDER BY ".$_SESSION['Trier_br'];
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
		 $status=str_replace(array('signerRP','signerGS','signerDE'),
												 array('Signé par RP',
													   'Signé par GS','Signé par DE'),$table->statut);
		if($_SESSION['util_gda_controleGestion']=='1' && $table->terminer=='Non')
			 $termin='<td><img src="'.URL_APP.'images/valide.png" name="Terminer" alt="'.$table->nbc.'" 
			title="Marquer '.$table->nbc.' comme terminé"  class="permission" id="'.$table->nbc.'"></td>';
		 elseif($_SESSION['util_gda_controleGestion']=='1')
			 $termin='<td>'.$table->terminer.'</td>';
		 else
			 $termin='';
		 
		if($_SESSION['util_gda_controleGestion']=='1' && $table->notifier=='Non')
			 $notifier='<td>Non</td>';
		 elseif($_SESSION['util_gda_controleGestion']=='1')
			 $notifier='<td>'.DateFormatingN($table->dateNotifier).'</td>';
		 else
			 $notifier='';
		 
		 if($_SESSION['util_gda_signataire']=='de'){
			 if(($table->statut=='signerRP' && ($table->typeAchat=='Prestation' || $table->typeAchat=='MarchandiseN')) || 
				($table->statut=='signerGS' && $table->typeAchat=='Marchandise')){
				 $signer='<img class="Signer_DE" style="width:20px" title="Signer BR N° : '.$table->nbc.'" src="'.URL_APP.'images/signature.png" data-statut="'.$table->statut.'" id="'.$table->nbc.'" data-da="'.$table->nbc.'">';
			 }else{
				 $signer=DateFormatingN($table->dateSignerDE);
			 }
		 }else{
			 $signer=DateFormatingN($table->dateSignerDE);
		 }
		 
		  $lignes.='
		  <tr class="'.$cl.'">
			<td>'.$table->nbc.'</td>
			<td>'.$table->da.'</td>
			<td>'.DateFormating($table->date).'</td>
			<td>'.$table->demandeur.'</td>
			<td>'.$table->frs.'</td>
			<td>'.$table->objet.'</td>
			<td>'.$table->devise.'</td>
			<td>'.number_format($table->total_ttc,2,',',' ').'</td>
			<td>'.$status.'</td>
			<td>'.$signer.'</td>
			'.$termin.'
			'.$notifier.'
			<td>
			<img src="'.URL_APP.'images/view.png" name="Show" id="'.$table->nbc.'">
			</td>
		   </tr>';
			}
	}else{
			$lignes.='
			  <tr>
				<td colspan="12" class="liste_info">
						<img src="'.URL_APP.'images/grid.task.gif" align="absmiddle"> Aucune occurence à afficher !!
				</td>
			</tr>';
		}
//======================================================Envoyer les lignes trouvées
	$json['lignes']=$lignes;
	echo(json_encode($json));
?>