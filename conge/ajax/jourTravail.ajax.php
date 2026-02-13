<?php
include('../../includes/config.var.php');
include('../../includes/config.inc.php');

header('Content-Type: application/json; charset=UTF-8');

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$travailMatin = isset($_POST['travail_matin']) ? mysql_real_escape_string($_POST['travail_matin']) : 'non';
$travailAprem = isset($_POST['travail_aprem']) ? mysql_real_escape_string($_POST['travail_aprem']) : 'non';

if ($id > 0) {
    $updateQuery = "UPDATE jours_travail
                    SET travail_matin = '$travailMatin',
                        travail_aprem = '$travailAprem'
                    WHERE id = $id";
    $res = mysql_query($updateQuery);

    if (!$res) {
        echo json_encode(['erreur' => 'Erreur MySQL : ' . mysql_error()]);
        exit;
    }

    echo json_encode(['message' => 'Jour mis à jour avec succès']);
} else {
    echo json_encode(['erreur' => 'ID du jour non défini']);
}
