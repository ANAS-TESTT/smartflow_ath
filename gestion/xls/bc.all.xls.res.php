<?php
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
//==============================Limie acces per signer
//====Cas supp admin OU la SG ou VP OU TR
if($_SESSION['util_gda_supp']==1 || $_SESSION['util_gda_signataire']==1
   || $_SESSION['util_gda_signataire']==2 || $_SESSION['util_gda_signataire']==3){
	$filtre_add="";
}
//======Cas acheteur 
elseif($_SESSION['util_gda_signataire']==4){
	$filtre_add=" AND ( 
	da.user_creat= ".$_SESSION['util_gda_idUser']." 
	OR da.dateValid<>'0000-00-00'
    )";
}
//============== Cas demandeur
elseif($_SESSION['util_gda_signataire']==5){
//============== Cas demandeur & Valideur
	if($_SESSION['util_gda_validation']==1){
	$filtre_add=" AND ( 
	da.idDept='".$_SESSION['util_gda_idDept']."' 
	OR da.idValid = ".$_SESSION['util_gda_idUser'].")";
	}else{
        
		//====Cas simple demandeur
        if($_SESSION['util_gda_resp']==1)
	       $filtre_add=" AND da.idDept='".$_SESSION['util_gda_idDept']."' ";
        else
	       $filtre_add=" AND da.user_creat= '".$_SESSION['util_gda_idUser']."' ";
        
	}
}

//$chaine.=$filtre_add;

if($rnBC!='') $chaine.=" AND UPPER(d.nDocument) LIKE '%". strtoupper($rnBC)."%'";
if($rfrs!='') $chaine.=" AND UPPER(d.idFrs) LIKE '%".strtoupper($rfrs)."%'";
if($rdated!='') $chaine.=" AND d.date BETWEEN '".($rdated)."' AND '".($rdatef)."'";
if($rdateBC!='') $chaine.=" AND d.date = '".($rdateBC)."'";
if($robjet!='') $chaine.=" AND d.Objet_de_la_commande LIKE '%".($robjet)."%'";
if($Rsigner!='') $chaine.=" AND d.signer LIKE '".($Rsigner)."'";
if($RsignerTG!='') $chaine.=" AND d.signerTR LIKE '".($RsignerTG)."'";
if($rtotal_ttc!='') $chaine.=" AND  total_ttc = ".($rtotal_ttc)."";
	
	$lignes='';
	$sql_nbre = "SELECT d.nDocument nbc, d.date,d.devise,d.total_ttc,f.NomFrs frs,d.Entite_concerne,d.Demandeur,
	d.valider,d.dateValider,d.signer,d.dateSigner,d.dateSignerTR,d.Objet_de_la_commande objet,d.annuler,d.adresse,
	d.Modalits_de_paiement_1,d.Modalits_de_paiement_2,d.Modalits_de_paiement_3,d.Modalits_de_paiement_4,d.Modalits_de_paiement_5
	FROM `commande` d LEFT JOIN fournisseur f ON f.codeFrs=d.idFrs
	LEFT JOIN bl_ent da ON da.id=d.idAncien
	WHERE d.typeDoc LIKE 'BC'
		$chaine
	ORDER BY ".$_SESSION['Trier_bc'];

?>
<?=utf8_decode('N° BC');?>;Date BC;Demandeur;Entite concerne;Fournisseur;Objet;Devis;Modal.1;Modal.2;Modal.3;Modal.4;Modal.5;adresse;Total TTC;Signer SG;Signer TG <?="\r\n";?>
<?php

	//die($sql_nbre);
$res_l=mysql_query($sql_nbre);
while($table=mysql_fetch_object($res_l)){
    echo($table->nbc).";"
        .DateFormating($table->date).";"
        .utf8_decode($table->Demandeur).";"
        .utf8_decode($table->Entite_concerne).";"
        .utf8_decode($table->frs).";"
        .utf8_decode($table->objet).";"
        .($table->devise).";"
        .utf8_decode($table->Modalits_de_paiement_1).";"
        .utf8_decode($table->Modalits_de_paiement_2).";"
        .utf8_decode($table->Modalits_de_paiement_3).";"
        .utf8_decode($table->Modalits_de_paiement_4).";"
        .utf8_decode($table->Modalits_de_paiement_5).";"
        .utf8_decode($table->adresse).";"
        .number_format($table->total_ttc,2,',',' ').";"
        .DateFormatingN($table->dateSigner).";"
        .DateFormatingN($table->dateSignerTR)." \r\n";}
?>
