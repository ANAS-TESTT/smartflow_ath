<?php
header('Content-Type: application/json; charset=UTF-8');
include('../../includes/config.var.php');
include('../../includes/config.inc.php');

$anneeSource = date('Y'); // année source
$annees = $_POST['annees']; // tableau [{annee, type}, ...]

$message = "";
$erreur = "";

foreach ($annees as $item) {
    $anneeCible = intval($item['annee']);
    $type = $item['type'];

    // --- Définir types à traiter
    $typesAInserer = [];
    if ($type === "ALL") {
        $typesAInserer = ['national', 'religieux'];
    } else {
        $typesAInserer[] = $type;
    }

    foreach ($typesAInserer as $t) {
        // INSERT seulement si la date/type n'existe pas encore
        $sql = "
            INSERT INTO jours_ferier (date, motif, type)
            SELECT CONCAT($anneeCible, '-', DATE_FORMAT(date,'%m-%d')), motif, type
            FROM jours_ferier s
            WHERE YEAR(s.date) = $anneeSource
              AND type = '$t'
              AND NOT EXISTS (
                  SELECT 1 FROM jours_ferier c
                  WHERE c.date = CONCAT($anneeCible, '-', DATE_FORMAT(s.date,'%m-%d'))
                    AND c.type = '$t'
              )
        ";
        mysql_query($sql);
        if (mysql_error()) {
            $erreur .= "Erreur pour l'année $anneeCible et type $t : " . mysql_error() . "\n";
        }
    }
}

echo json_encode([
    'message' => "Duplication effectuée",
    'erreur' => $erreur
]);
