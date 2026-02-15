<?php
header('Content-Type: application/json; charset=UTF-8');
include('../../includes/config.var.php');
include('../../includes/config.inc.php');

$anneeSource = intval($_POST['annee_source']);
$anneeCible = intval($_POST['annee_cible']);
$type = $_POST['type'];

$result = [
    'manquants_national' => 0,
    'manquants_religieux' => 0,
    'manquants_total' => 0
];

// Vérifier les jours nationaux manquants
$q1 = mysql_query("
    SELECT COUNT(*) AS manquants
    FROM jours_ferier s
    WHERE YEAR(s.date) = $anneeSource
      AND type='National'
      AND NOT EXISTS (
          SELECT 1 FROM jours_ferier c
          WHERE c.date = CONCAT($anneeCible, '-', DATE_FORMAT(s.date,'%m-%d'))
            AND type='National'
      )
");
if ($r1 = mysql_fetch_object($q1)) $result['manquants_national'] = intval($r1->manquants);

// Vérifier les jours religieux manquants
$q2 = mysql_query("
    SELECT COUNT(*) AS manquants
    FROM jours_ferier s
    WHERE YEAR(s.date) = $anneeSource
      AND type='Religieux'
      AND NOT EXISTS (
          SELECT 1 FROM jours_ferier c
          WHERE c.date = CONCAT($anneeCible, '-', DATE_FORMAT(s.date,'%m-%d'))
            AND type='Religieux'
      )
");
if ($r2 = mysql_fetch_object($q2)) $result['manquants_religieux'] = intval($r2->manquants);

// Total
$result['manquants_total'] = $result['manquants_national'] + $result['manquants_religieux'];

// Retour JSON
echo json_encode($result);
