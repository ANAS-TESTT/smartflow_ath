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
	$_SESSION['Trier_bc']=$Tri;
	}
else if(!isset($_SESSION['Trier_bc'])){
	$_SESSION['Trier_bc']='date DESC';
	}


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
	/*if($_SESSION['util_gda_controleGestion']==1){
		$filtre_add=" AND( (d.etat LIKE 'signerDE') OR da.idCreate='".$_SESSION['util_gda_idUser']."')";
	
	}*/
}
//======Cas responsable de pole 
elseif($_SESSION['util_gda_resp']=='1'){
	$filtre_add=" AND da.idDept='".$_SESSION['util_gda_idDept']."'";
}
//============== Cas gestion stock
elseif($_SESSION['util_gda_responsableStock']=='1'){
		$filtre_add=" AND ( 
		da.typeAchat='Marchandise' OR   da.idCreate='".$_SESSION['util_gda_idUser']."') ";
}else{
		$filtre_add=" AND da.idCreate='".$_SESSION['util_gda_idUser']."'";
}
//====Affecter le filtre 
$chaine.=$filtre_add;
//==========FIN LIMTATION DES ACCES


if($rTermine!='' && $rTermine!='undefined')
	$chaine.=" AND d.terminer LIKE '$rTermine'";

if($rnBC!='') $chaine.=" AND UPPER(d.nDocument) LIKE '%". strtoupper($rnBC)."%'";
if($rfrs!='') $chaine.=" AND UPPER(d.idFrs) LIKE '%".strtoupper($rfrs)."%'";
/*if($rdated!='') $chaine.=" AND d.$RchoixDate BETWEEN '".($rdated)."' AND '".($rdatef)."'";*/
if($rdated!='')
	$chaine.=" AND d.$RchoixDate >= '$rdated' ";
if($rdatef!='')
	$chaine.=" AND d.$RchoixDate <= '$rdatef' ";
if($rdateBC!='') $chaine.=" AND d.date = '".($rdateBC)."'";
if($robjet!='') $chaine.=" AND d.Objet_de_la_commande LIKE '%".($robjet)."%'";
if($rutilisateur!='') $chaine.=" AND da.idCreate = '".($rutilisateur)."'";
if($rTypeAchat!='')
	$chaine.=" AND da.typeAchat LIKE '$rTypeAchat'";
if($RsignerDE=='Oui') $chaine.=" AND d.idSignerDE > 0";
elseif($RsignerDE=='Non') $chaine.=" AND d.idSignerDE =0";
if($RsignerTG=='Oui') $chaine.=" AND d.idSignerTG > 0";
elseif($RsignerTG=='Non') $chaine.=" AND d.idSignerTG =0";
if($rtotal_ttc!='') $chaine.=" AND  total_ttc = ".($rtotal_ttc)."";
	
	$lignes='';
	$sql_nbre = "SELECT d.nDocument nbc, d.date,d.devise,d.total_ttc,f.NomFrs frs,d.typeAchat type_achat,d.terminer,d.etat,
	d.idSignerTG,d.dateSignerTG,d.idSignerDE,d.dateSignerDE,d.Objet_de_la_commande objet,d.annuler,u.nom AS user,
	d.observationTG,d.observationDE
	FROM `commande` d LEFT JOIN fournisseur f ON f.codeFrs=d.idFrs
	LEFT JOIN bl_ent da ON da.id=d.idAncien
	LEFT JOIN utilisateur u ON u.id=da.idCreate
	WHERE d.typeDoc LIKE 'BC'
		$chaine
	ORDER BY ".$_SESSION['Trier_bc'];
//exit($sql_nbre);
$json['sql']=$sql_nbre;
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
		 if($_SESSION['util_gda_controleGestion']=='1' && $table->terminer=='Non')
			 $termin='<td><img src="'.URL_APP.'images/valide.png" name="Terminer" alt="'.$table->nbc.'" 
			title="Marquer '.$table->nbc.' comme terminé"  class="permission" id="'.$table->nbc.'"></td>';
		 elseif($_SESSION['util_gda_controleGestion']=='1')
			 $termin='<td>'.$table->terminer.'</td>';
		 else
			 $termin='';
		 
		 if($table->annuler!='Oui')
			$show='<img src="'.URL_APP.'images/view.png" name="Show" id="'.$table->nbc.'">';
		 else
			 $show='';
		 
		  if($_SESSION['util_gda_signataire']=='de'){
			 if(($table->etat=='signerTG' )){
				 $signer='<img class="Signer_DE" style="width:20px" title="Signer BC N° : '.$table->nbc.'" src="'.URL_APP.'images/signature.png" data-statut="'.$table->etat.'" id="'.$table->nbc.'" data-da="'.$table->nbc.'">';
			 }else{
				 $signer=DateFormatingN($table->dateSignerDE);
			 }
		 }else{
			 $signer=DateFormatingN($table->dateSignerDE);
		 }
		 
		  $alt++;
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
		  $lignes.='
		  <tr class="'.$cl.'">
			<td>'.$typeAch[$table->type_achat].'</td>
			<td>'.$table->user.'</td>
			<td>'.$table->nbc.'</td>
			<td>'.DateFormating($table->date).'</td>
			<td>'.$table->frs.'</td>
			<td>'.$table->objet.'</td>
			<td>'.$table->devise.'</td>
			<td>'.number_format($table->total_ttc,2,',',' ').'</td>
			<td>'.$table->observationTG.'</td>
			<td>'.$table->observationDE.'</td>
			<td>'.DateFormatingN($table->dateSignerTG).'</td>
			<td>'.$signer.'</td>
			'.$termin.'
			<td>
			'.$show.'
			</td>
		   </tr>';
			}
	}else{
			$lignes.='
			  <tr >
				<td colspan="10" class="liste_info">
						<img src="'.URL_APP.'images/grid.task.gif" align="absmiddle"> Aucune occurence à afficher !!
				</td>
				</tr>';
		}
//======================================================Envoyer les lignes trouvées
	$json['lignes']=$lignes;
echo(json_encode($json));
?>