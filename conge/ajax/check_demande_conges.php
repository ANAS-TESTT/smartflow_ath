<?php
chdir(__DIR__);
error_reporting(E_ALL & ~E_DEPRECATED);
include '../../includes/config.var.php';
include '../../includes/config.inc.php';

if (!$con) exit("DB Connection Failed\n");

$res = mysql_query("SHOW COLUMNS FROM demande_conges");
if ($res) {
    echo "Columns in demande_conges:\n";
    while ($row = mysql_fetch_assoc($res)) {
        echo " - " . $row['Field'] . "\n";
    }
}
?>