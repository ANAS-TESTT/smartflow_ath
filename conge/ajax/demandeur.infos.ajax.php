<?php
header('Content-Type: application/json; charset=UTF-8');
ob_start();
session_start();

include('../../includes/config.var.php');
include('../../includes/config.inc.php');
include('../../includes/functions.inc.php');

$json = array(
	"conge" => 0,
	"recuperation" => 0
);

// ================= Session
if (!isset($_SESSION['util_gda_con'])) {
	$json['erreur'] = "Session expirée";
	echo json_encode($json);
	exit;
}

// ================= Sécurité
if (!isset($_POST['Udemandeur']) || $_POST['Udemandeur'] == '') {
	$json['erreur'] = "Demandeur non défini";
	echo json_encode($json);
	exit;
}

$Udemandeur = intval($_POST['Udemandeur']);


// =====================================================
// 1️⃣ INFOS DEMANDEUR
// =====================================================
$sql_info = "
    SELECT 
        idDepartement,
        fonction,
        idCategoriePersonnel,
		droitConges,
		journRecup,
		total
    FROM utilisateur
    WHERE id = $Udemandeur
    LIMIT 1
";

$res_info = mysql_query($sql_info);

if (!$res_info || mysql_num_rows($res_info) == 0) {
	$json['erreur'] = "Demandeur introuvable";
	echo json_encode($json);
	exit;
}

$u = mysql_fetch_object($res_info);

$json['pole'] = $u->idDepartement;
$json['fonction'] = $u->fonction;
$json['categorieP'] = $u->idCategoriePersonnel;
$json['droitCongesAvant'] = $u->droitConges;
$json['journRecupAvant'] = $u->journRecup;
$json['totalAvant'] = $u->total;


// =====================================================
// 2️⃣ SOLDES CALCULÉS DYNAMIQUEMENT
// =====================================================
$json['conge'] = calculSoldeParType($Udemandeur, 'CONGE');
$json['recuperation'] = calculSoldeParType($Udemandeur, 'RECUPERATION');

echo json_encode($json);
exit;
