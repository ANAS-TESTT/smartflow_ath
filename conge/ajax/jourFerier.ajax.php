<?php
header('Content-Type: application/json; charset=utf-8'); // UTF-8
ob_start();
session_start();

// ================= JSON
$json = array();

// ================= Session
if (!isset($_SESSION['util_gda_con'])) {
    $json["erreur"] = "Session terminée, veuillez vous reconnecter SVP!";
    die(json_encode($json));
}

// ================= DB
include('../../includes/config.var.php');
include('../../includes/config.inc.php');

// =====================================================
// ================= SUPPRESSION
// =====================================================
if (isset($_POST['idSupp']) && $_POST['idSupp'] != '') {
    $idSupp = intval($_POST['idSupp']);
    $sql = "DELETE FROM jours_ferier WHERE id = $idSupp";

    if (!mysql_query($sql)) {
        $json['erreur'] = mysql_error();
    } else {
        $json['message'] = "Jour férié supprimé avec succès";
    }

    echo json_encode($json);
    exit;
}

// =====================================================
// ================= AJOUT / MODIFICATION
// =====================================================
$idModif = isset($_POST['idModif']) ? intval($_POST['idModif']) : '';

$date = !empty($_POST['date']) ? "'" . mysql_real_escape_string($_POST['date']) . "'" : "NULL";
$motif = !empty($_POST['motif']) ? "'" . mysql_real_escape_string($_POST['motif']) . "'" : "NULL";
$type = !empty($_POST['type']) ? "'" . mysql_real_escape_string(strtolower($_POST['type'])) . "'" : "NULL";

if ($type == "NULL") {
    $json['erreur'] = "Le type est obligatoire";
    die(json_encode($json));
}

// Validation minimale
if ($date == "NULL") {
    $json['erreur'] = "La date est obligatoire";
    die(json_encode($json));
}

if ($motif == "NULL") {
    $json['erreur'] = "Le motif est obligatoire";
    die(json_encode($json));
}

if ($idModif != '') {
    // Modification
    $sql = "
        UPDATE jours_ferier SET
            date = $date,
            motif = $motif,
            type = $type
        WHERE id = $idModif
    ";

    if (!mysql_query($sql)) {
        $json['erreur'] = 'Erreur BD : ' . mysql_error();
    } else {
        $json['message'] = 'Jour férié modifié avec succès';
    }

} else {
    // Insertion
    $sql = "
        INSERT INTO jours_ferier (date, motif, type)
        VALUES ($date, $motif, $type)
    ";

    if (!mysql_query($sql)) {
        $json['erreur'] = 'Erreur BD : ' . mysql_error();
    } else {
        $json['message'] = 'Jour férié ajouté avec succès';
    }
}

echo json_encode($json);
