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
	OR da.dateValid<>'0000-00-00')";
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

$chaine.=$filtre_add;

if($rnBC!='') $chaine.=" AND UPPER(d.nDocument) LIKE '%". strtoupper($rnBC)."%'";
if($rfrs!='') $chaine.=" AND UPPER(d.idFrs) LIKE '".strtoupper($rfrs)."'";
if($robjet!='') $chaine.=" AND d.Objet_de_la_commande LIKE '%".($robjet)."%'";
if($rdated!='') $chaine.=" AND d.date BETWEEN '".($rdated)."' AND '".($rdatef)."'";
if($rdateBC!='') $chaine.=" AND d.date = '".($rdateBC)."'";
if($Rsigner_dem!='') $chaine.=" AND d.signer_dem LIKE '".($Rsigner_dem)."'";
if($Rsigner!='') $chaine.=" AND d.signer LIKE '".($Rsigner)."'";
if($rtotal_ttc!='') $chaine.=" AND  total_ttc = ".($rtotal_ttc)."";
	
	$lignes='';
	$sql_nbre = "SELECT d.nDocument nbc,d.Objet_de_la_commande objet, d.date,d.devise,d.total_ttc,f.NomFrs frs,
	d.valider,d.dateValider,d.signer,d.dateSigner,d.signer_dem,d.dateSigner_dem
	FROM `commande` d LEFT JOIN fournisseur f ON f.codeFrs=d.idFrs
	LEFT JOIN commande bc ON d.idAncien=bc.nDocument
	LEFT JOIN bl_ent da  ON da.id=bc.idAncien
	WHERE d.typeDoc LIKE 'BR'
		$chaine
	ORDER BY ".$_SESSION['Trier_br'];
?>
<?=utf8_decode('N° BR');?>;Date BR;Fournisseur;Objet;Devis;Total TTC;Demandeur;Signer SG <?="\r\n";?>
<?php

	//die($sql_nbre);
$res_l=mysql_query($sql_nbre);
while($table=mysql_fetch_object($res_l)){
    echo($table->nbc).";"
        .DateFormating($table->date).";"
        .($table->frs).";"
        .($table->objet).";"
        .($table->devise).";"
        .number_format($table->total_ttc,2,',',' ').";"
        .DateFormatingN($table->dateSigner_dem).";"
        .DateFormatingN($table->dateSigner)." \r\n";}
?>
