<?php
ob_start();
session_start();
//=============================Tableau json
$json=array();
//==============================Extraire les variables du post
extract($_POST); 
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//=========Cmdes encours
//==str_replace('DA','',trim($cmd->nbc))
	$sql_cmd="SELECT nbr 
	FROM vue_receptions WHERE typeDoc LIKE '$option'";
	$res_cmd=odbc_exec($con_odbc,$sql_cmd);
	$nbre_cmd=odbc_num_rows($res_cmd);
	$k=0;$docs='';
	while($cmd=odbc_fetch_object($res_cmd)){
		$k++;
			$docs.="'".$cmd->nbr."'";
			if($k<$nbre_cmd) $docs.=',';
	}
if($k>0) $addList=' AND nDocument IN('.$docs.')'; else $addList='';
//==============================Liste commandes validées
		$res_cmde=mysql_query("SELECT nDocument FROM commande 
		WHERE etat='signerDE' $addList
		AND typeDoc='$option'");
		$nbre_cmde=mysql_num_rows($res_cmde);
		$liste_bc='';
		$j=0;
		while($comandes=mysql_fetch_object($res_cmde)){
			$j++;
			$liste_bc.="'".$comandes->nDocument."'";
			if($j<$nbre_cmde) $liste_bc.=',';
		}
		
if($j>0) $addFiltre=' AND nbr NOT IN('.$liste_bc.')'; else $addFiltre='';
//==============================Récupérer la liste des bc sur sage
	$sql_liste="SELECT nbr,dateBR,idFrs,frs,devise,total_ttc,total_tva,total_ht,Demandeur,
	typeDoc,idAncien,Modalits_de_paiement_1,objetDepense,adresse,total_ttc_mad,total_ht_mad
	FROM vue_receptions WHERE typeDoc='$option' $addFiltre";
//die($sql_liste);
	$res_liste=odbc_exec($con_odbc,$sql_liste);
	//echo odbc_error($con_odbc);
	$i=0;
	while($table=odbc_fetch_object($res_liste)){	
		$sql_r="SELECT typeAchat FROM bl_ent WHERE id='".str_replace('DA','',trim($table->idAncien))."'";
		$res_r=mysql_query($sql_r);
		if($r=mysql_fetch_object($res_r));
		//$typeAchat=($r->typeAchat=='')?'Prestation':$r->typeAchat;
		if($r->typeAchat=='') continue;
		//=====Nom demandeur
		$req_gen="INSERT INTO commande 
		(`nDocument`, `typeDoc`, typeAchat,`idAncien`, `date`, `idFrs`, `devise`, total_ht ,
		total_tva ,`total_ttc`,total_ttc_mad,total_ht_mad,
		Demandeur,Modalits_de_paiement_1,
	  Objet_de_la_commande,adresse
		) 
		VALUES('".($table->nbr)."','$option','$typeAchat' , '".str_replace('DA','',trim($table->idAncien))."' ,
		'".$table->dateBR."' ,'".$table->idFrs."' ,	'".$table->devise."' , ".$table->total_ht.", 
		".$table->total_tva.", ".$table->total_ttc.", ".$table->total_ttc_mad.", ".$table->total_ht_mad.",
		'".addslashes(utf8_encode($table->Demandeur))."','".addslashes(utf8_encode($table->Modalits_de_paiement_1))."',
		'".addslashes(utf8_encode($table->objetDepense))."',
		adresse='".addslashes(utf8_encode($table->adresse))."') 
		ON DUPLICATE KEY UPDATE `idAncien`='".str_replace('DA','',trim($table->idAncien))."', `date`='".$table->dateBR."', 
		`idFrs`='".$table->idFrs."', `devise`='".$table->devise."', 
		typeAchat='$typeAchat',
		`total_ht`=".$table->total_ht.",
		`total_tva`=".$table->total_tva.",
		`total_ttc`=".$table->total_ttc.",
		`total_ttc_mad`=".$table->total_ttc_mad.",
		`total_ht_mad`=".$table->total_ht_mad.",
		Demandeur='".addslashes(utf8_encode($table->Demandeur))."',
		Modalits_de_paiement_1='".addslashes(utf8_encode($table->Modalits_de_paiement_1))."',
		Objet_de_la_commande='".addslashes(utf8_encode($table->objetDepense))."',
		adresse='".addslashes(utf8_encode($table->adresse))."'";
		//die($req_gen);
		$rs=mysql_query($req_gen);
		echo mysql_error();
		if($rs){
			$i++;
			$res_del=mysql_query("DELETE FROM commande_detail WHERE nDocument LIKE '".$table->nbr."'");
			echo mysql_error();
			//=Recuperer ligne document
			$sql_lignes="SELECT dl.AR_Ref,dl.DL_Design,dl.DL_Qte,
			CASE WHEN de.DO_Devise=1 THEN DL_PrixUnitaire ELSE DL_PUDevise END DL_PrixUnitaire 
			,dl.DL_Taxe1,dl.DL_PUTTC,dl.[Ligne Budgetaire]Lignes_budgtaire,dl.CA_Num
				FROM F_DOCLIGNE dl JOIN F_DOCENTETE de ON dl.DO_Piece=de.DO_Piece AND de.DO_Type=dl.DO_Type
				WHERE dl.DO_Piece LIKE '".$table->nbr."'";
				$res_lignes=odbc_exec($con_odbc,$sql_lignes);
				while($ligne=odbc_fetch_object($res_lignes)){	
					$req_insl="INSERT INTO commande_detail 
					(`nDocument`, `AR_Ref`, 
					`DL_Design`, `DL_Qte`, 
					`DL_PrixUnitaire`,DL_Taxe1, 
					`DL_PUTTC`,Lignes_budgtaire,idEvenement) 
					VALUES('".($table->nbr)."','".$ligne->AR_Ref."' ,
					'".addslashes(utf8_encode($ligne->DL_Design))."' ,".$ligne->DL_Qte.",
					".$ligne->DL_PrixUnitaire." ,".$ligne->DL_Taxe1." , 
					".$ligne->DL_PUTTC.",'".addslashes(utf8_encode($ligne->Lignes_budgtaire))."',
					'".addslashes(utf8_encode($ligne->CA_Num))."')";
					$rsl=mysql_query($req_insl);
					echo mysql_error();
				}
			
		}
	}
	$json['message']= $i." ".str_replace(array('BC','BR'),array('Commandes','Réceptions'),$option)." mises à jours!";
	echo(json_encode($json));

?>