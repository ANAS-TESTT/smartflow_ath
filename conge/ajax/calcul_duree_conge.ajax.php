<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');

include('../../includes/config.var.php');
include('../../includes/config.inc.php');

$dateDu = isset($_POST['dateDu']) ? $_POST['dateDu'] : '';
$dateAu = isset($_POST['dateAu']) ? $_POST['dateAu'] : '';

if ($dateDu == '' || $dateAu == '') {
    echo json_encode(['erreur' => 'Dates invalides']);
    exit;
}

/* ===============================
   MAPPING JOURS
================================ */
$mapJours = array(
    'Monday'    => 'lundi',
    'Tuesday'   => 'mardi',
    'Wednesday' => 'mercredi',
    'Thursday'  => 'jeudi',
    'Friday'    => 'vendredi',
    'Saturday'  => 'samedi',
    'Sunday'    => 'dimanche'
);

/* ===============================
   CALCUL NOMBRE DE JOURS
================================ */
$start = new DateTime($dateDu);
$end   = new DateTime($dateAu);
$end->modify('+1 day');

$periode = new DatePeriod($start, new DateInterval('P1D'), $end);

$totalJours = 0;
$joursNonTravail = 0;

foreach ($periode as $jour) {

    $totalJours++;
    $date = $jour->format('Y-m-d');

    // 1️⃣ Jour férié
    $resFerie = mysql_query("SELECT id FROM jours_ferier WHERE date='$date' LIMIT 1");
    if ($resFerie && mysql_num_rows($resFerie) > 0) {
        $joursNonTravail += 1;
        continue;
    }

    // 2️⃣ Jour de travail
    $jourFr = $mapJours[$jour->format('l')];

    $resTravail = mysql_query("
        SELECT calcul
        FROM jours_travail
        WHERE jour = '$jourFr'
        LIMIT 1
    ");

    if ($resTravail && $row = mysql_fetch_assoc($resTravail)) {
        $joursNonTravail += floatval($row['calcul']);
    }
}

$joursTravail = $totalJours - $joursNonTravail;

/* ===============================
   DATE DE REPRISE
================================ */
$reprise = new DateTime($dateAu);

do {
    $reprise->modify('+1 day');
    $dateTest = $reprise->format('Y-m-d');

    // 1️⃣ Vérifier jour férié
    $resFerie = mysql_query("
        SELECT id FROM jours_ferier
        WHERE date = '$dateTest'
        LIMIT 1
    ");

    if ($resFerie && mysql_num_rows($resFerie) > 0) {
        continue;
    }

    // 2️⃣ Vérifier jours_travail
    $jourFr = $mapJours[$reprise->format('l')];

    $resTravail = mysql_query("
        SELECT calcul
        FROM jours_travail
        WHERE jour = '$jourFr'
        LIMIT 1
    ");

    if ($resTravail && $row = mysql_fetch_assoc($resTravail)) {
        $calcul = floatval($row['calcul']);

        // ✅ Jour travaillé (0 ou 0.5)
        if ($calcul == 0 || $calcul == 0.5) {
            break;
        }
    }
} while (true);

/* ===============================
   RÉPONSE
================================ */
echo json_encode(array(
    'nbrJ' => $joursTravail,
    'dateReprise' => $reprise->format('Y-m-d')
));
