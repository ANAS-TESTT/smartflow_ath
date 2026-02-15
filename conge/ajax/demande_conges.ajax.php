<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
include('../../includes/functions.inc.php');
//=============================Tableau json
$json = array();
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])) {
	$json["erreur"] = "Session terminée, veuillez vous reconnectez SVP!!";
	die(json_encode($json));
}
//==============================Extraire les variables du post
extract($_POST);
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//==============================con tmp

if (isset($idSupp)) {
	//======================verification utilisation occurence
	//=======================Tracabilite
	//traceUtilisateur($_SESSION['util_gda_idUser'],'suppression','contrat',$idSupp,array('nomContrat'),'id');
	//================================================Suppression 
	$rs = mysql_query("DELETE FROM demande_conges  
						WHERE id=$idSupp
						");
	if (!$rs) {
		$json["erreur"] = 'Erreur bd : ' . mysql_error();
	} else {
		$json['message'] = 'Suppression effectuée avec succés!!';
	}
} else if (isset($idModif) && $idModif != '') {

	$sql = "UPDATE demande_conges 
		SET `demandeur`='$Udemandeur',`demande`='" . ($Udemande) . "',
		`fonction`='" . addslashes($Ufonction) . "',`dateDu`='" . ($UdateDu) . "',
		`dateAu`='" . ($UdateAu) . "',`nbrJ`='" . ($UnbrJ) . "',`dateReprise`='$UdateReprise',
		`interim`='" . ($Uinterim) . "'
		WHERE id=" . $idModif . " ";
	//echo $sql;
	$rs = mysql_query($sql);

	$json["idModif"] = $idModif;

	if (!$rs) {
		$json["erreur"] = 'Erreur bd : ' . mysql_error();
	} else {
		$json['message'] = 'Modification effectuée avec succès!!';
	}
} else {


	$soldeRecup = floatval(calculSoldeParType($Udemandeur, 'RECUPERATION'));
	if (strtoupper($Udemande) == 'RECUPERATION') {
		if ($UnbrJ > $soldeRecup) {
			$json["erreur"] = "Solde journée de récupération insuffisant (Solde actuel : $soldeRecup jour(s))";
			echo json_encode($json);
			exit;
		}
	} else {

		$soldeActuel = floatval(calculSoldeConge($Udemandeur));
		$joursDemandes = floatval($UnbrJ);
		$UdroitCongesAvant = floatval(calculSoldeParType($Udemandeur, 'CONGE'));
		$UjournRecupAvant = floatval(calculSoldeParType($Udemandeur, 'RECUPERATION'));
		$UtotalAvant = $UdroitCongesAvant + $UjournRecupAvant;

		if ($joursDemandes > $soldeActuel) {
			$json["erreur"] = "Solde insuffisant (Solde actuel : $soldeActuel jour(s))";
			echo json_encode($json);
			exit;
		}

		$rs = mysql_query("INSERT INTO  demande_conges 
		SET `demandeur`='$Udemandeur',`demande`='" . ($Udemande) . "',
		`fonction`='" . addslashes($Ufonction) . "',`dateDu`='" . ($UdateDu) . "',
		`dateAu`='" . ($UdateAu) . "',`nbrJ`='" . ($UnbrJ) . "',`dateReprise`='$UdateReprise',
		`interim`='" . ($Uinterim) . "',
		`droitConges` = $UdroitCongesAvant,
		`journRecup` = $UjournRecupAvant,
		`total` = $UtotalAvant,
		idCreate=" . $_SESSION['util_gda_idUser'] . "");

		if (!$rs) {
			$json["erreur"] = 'Erreur insertion : ' . mysql_error();
			echo json_encode($json);
			exit;
		}

		$json["idModif"] = mysql_insert_id();


		$json['message'] = "Demande de congé enregistrée avec succès";

	}
}
echo (json_encode($json));
