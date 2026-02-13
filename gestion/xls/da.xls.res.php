<?php
$chaine='';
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
	$sql_nbre="
			SELECT  s.RS AS societe,bl.dateda,bl.id AS idbl,b.exercice,dev.D_CodeISO devise,
			user.nom AS user,bl.id AS nDA,
			bl.idValidDem,bl.typeAchat,bl.statut statutDA,
			bld.qte,bld.pu,art.taxe,dateValidRP,bl.dateValidCG,bl.idValidRP,
			bl.idValidCG,bl.dateSignerRP,bl.dateSignerDE signerDA,
			bl.objetDem as objet, bl.observationDE as observationDE, f1.NomFrs  AS frs,bl.termine,
			bc.nDocument nBC,bc.date dateBC,bc.etat statutBC,bc.dateSignerDE signerBC,
			bc.dateSignerTG bcDateTG,
			pv.nDocument nPV,pv.date datePV,pv.etat statutPV,pv.dateSignerDE signerPV,
			pv.dateSignerRP signerPVRP,
			art.nomArticle article,bld.codeBudget,bld.articleSaisi,bld.evenement
			FROM  bl_ent bl LEFT JOIN commande bc ON bc.idAncien=bl.id AND bc.typeDoc='BC'
			LEFT JOIN devise dev ON dev.id=bl.idDevise
			LEFT JOIN commande pv ON pv.idAncien=bc.nDocument AND pv.typeDoc='BR'			
			LEFT JOIN bl_detail bld ON bl.id=bld.idDA
			LEFT JOIN article art ON art.codeArticle=bld.article
			LEFT JOIN fournisseur f1 ON f1.codeFrs =bl.frs1
				LEFT JOIN utilisateur user ON user.id=bl.idCreate
				LEFT JOIN utilisateur valid  ON valid.id=bl.idValidDem 
				LEFT JOIN societe s ON s.id=bl.idSociete
			WHERE 1 $chaine
			ORDER BY ".$_SESSION['Trier_bl']."
	";
//exit('<pre>'.$sql_nbre.'</pre>');
?>
Societe;Type Achat;Reference DA;Exercie,Eevise,Evenement;Date DA;Qte;PU;Taxe;Code budget;Article;Designation;Statut DA;Signature RP;Signature DE;Reference BC;Date BC;Statut BC;Signature BC TG;Signature BC DE;Reference BR;Date BR;Statut BR;Signature BR RP;Signature BR DE;Utilisateur;Objet;Fournisseur;Observation DE<?="\r\n";?>
<?php
//die($sql_nbre);
$res_l=mysql_query($sql_nbre);
while($table=mysql_fetch_object($res_l)){
$statusDA=str_replace(array('encours','validerRP','validerCG','signerRP','signerDE'),
												 array('Attente validation RP','Attente validation CG',
													   'Attente signature RP','Attente signature DE','Terminé'),$table->statutDA);
 $statusBC=str_replace(array('signerTG','signerDE'),
												 array('Signé par TG','Signé par DE'),$table->statutBC);
 $statusPV=str_replace(array('signerRP','signerGS','signerDE'),
												 array('Signé par RP',
													   'Signé par GS','Signé par DE'),$table->statutPV);
    echo($table->societe).";"
        .($table->typeAchat).";"
        .($table->nDA).";"
        .($table->exercice).";"
        .($table->devise).";"
        .($table->evenement).";"
        .DateFormating($table->dateda).";"
        .number_format($table->qte,2,',','').";"
        .number_format($table->pu,2,',','').";"
        .number_format($table->taxe,2,',','').";"
        .utf8_decode($table->codeBudget).";"
        .utf8_decode($table->article).";"
        .utf8_decode($table->articleSaisi).";"
        .utf8_decode($statusDA).";"
        .DateFormatingN($table->dateSignerRP).";"
        .DateFormatingN($table->signerDA).";"
        .($table->nBC).";"
        .DateFormating($table->dateBC).";"
        .utf8_decode($statusBC).";"
        .DateFormatingN($table->bcDateTG).";"
        .DateFormatingN($table->signerBC).";"
        .($table->nPV).";"
        .DateFormating($table->datePV).";"
        .utf8_decode($statusPV).";"
        .DateFormatingN($table->signerPVRP).";"
        .DateFormatingN($table->signerPV).";"
        .utf8_decode($table->user).";"
        .utf8_decode($table->objet).";"
        .utf8_decode($table->frs).";"
        .utf8_decode($table->observationDE)." \r\n";}
?>
