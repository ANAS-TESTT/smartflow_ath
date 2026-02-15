<?php
chdir(__DIR__);
error_reporting(E_ALL & ~E_DEPRECATED);
include '../../includes/config.var.php';
include '../../includes/config.inc.php';

if (!$con) exit("DB Connection Failed\n");

$res = mysql_query("SELECT * FROM demande_conges WHERE demandeur = 1");
if ($res) {
    while ($row = mysql_fetch_assoc($res)) {
        echo "ID: " . $row['id'] . ", Du: " . $row['dateDu'] . ", Au: " . $row['dateAu'] . ", Statut: " . $row['statut'] . "\n";
    }
}
?>