<?php
include('../../includes/config.var.php');
include('../../includes/config.inc.php');


session_start();
$annee = isset($_POST['annee']) ? intval($_POST['annee']) : date('Y');
mysql_set_charset( 'utf8mb4');

$mois = [
    '1' => 'Janvier',
    '2' => 'Février',
    '3' => 'Mars',
    '4' => 'Avril',
    '5' => 'Mai',
    '6' => 'Juin',
    '7' => 'Juillet',
    '8' => 'Août',
    '9' => 'Septembre',
    '10' => 'Octobre',
    '11' => 'Novembre',
    '12' => 'Décembre'
];

$sql_jours_feries_fix = "SELECT jour, mois, motif FROM jours_ferier 
WHERE type = 'national'
ORDER BY jour, mois
";
$result_jours_feries_fix = mysql_query( $sql_jours_feries_fix);

if (isset($annee)) {
    $sql_jours_feries_national = "SELECT jour, mois, annee, motif FROM jours_ferier 
	WHERE type = 'religieux' AND annee = '$annee'
	ORDER BY jour,mois,annee
	";
    $result_jours_feries_national = mysql_query( $sql_jours_feries_national);
}
?>

<div id="popup" class="popup">
    <div class="popup-content">
        <h4>Jours fériés Nationnal</h4>
        <ul>
            <?php
            while ($row = mysql_fetch_assoc($result_jours_feries_fix)) {
                echo "<li>{$row['jour']} {$mois[$row['mois']]} : {$row['designation']}</li>";
            }
            ?>
        </ul>

        <h4>Jours fériés religieux </h4>
        <ul>
            <?php
            if (isset($result_jours_feries_national)) {
                while ($row = mysql_fetch_assoc($result_jours_feries_national)) {
                    echo "<li>{$row['jour']} {$mois[$row['mois']]} {$row['annee']} : {$row['designation']}</li>";
                }
            } else {
                echo "<li>Aucun jour férié national pour cette année.</li>";
            }
            ?>
        </ul>
    </div>
</div>
