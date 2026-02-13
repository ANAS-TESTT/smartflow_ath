<?php
header('Content-Type: application/json; charset=utf-8'); // UTF-8
ob_start();
session_start();
include("../../includes/pagination.class.php");
include('../../includes/config.var.php');
include('../../includes/config.inc.php');

//===============================Session morte
$json = array();
if (!isset($_SESSION['util_gda_con'])) {
    $json["erreur"] = "Session terminée, veuillez vous reconnecter SVP!!";
    die(json_encode($json));
}

//==============================Extraire les variables du post
extract($_POST);

//====================tri
if (isset($Tri) && $Tri != '') {
    $_SESSION['Trier_jourFerier'] = $Tri;
} else if (!isset($_SESSION['Trier_jourFerier'])) {
    $_SESSION['Trier_jourFerier'] = 'date ASC';
}

//====================Filtre
$chaine = "";

// Filtre date
if (isset($rdate) && $rdate != '') {
    $chaine .= " AND date = '" . mysql_real_escape_string($rdate) . "'";
}

// Filtre motif
if (isset($rmotif) && $rmotif != '') {
    $chaine .= " AND motif LIKE '%" . mysql_real_escape_string($rmotif) . "%'";
}

//filtre annee
$anneeCourante = date('Y');

if (!isset($annee) || $annee == '') {
    $annee = $anneeCourante;
}

$chaine .= " AND YEAR(date) = '" . intval($annee) . "'";


//filtre par type 
if (isset($rtype) && $rtype != '') {
    $chaine .= " AND type = '" . mysql_real_escape_string($rtype) . "'";
}



//====================Nombre total de résultats
$sql_nbre = "SELECT id, date, motif, type 
             FROM jours_ferier 
             WHERE 1=1 $chaine 
             ORDER BY " . $_SESSION['Trier_jourFerier'];


$ss = mysql_query($sql_nbre);
echo mysql_error();
$nbre = mysql_num_rows($ss);

//============================pagination
if (!isset($page) || $page == '') $page = 1;
$pagina = new pagination(20, $nbre, $page);
$sql = $sql_nbre . $pagina->__get('limit');

$json['nbrePages'] = $pagina->__get('nbrPages');
$json['lespages'] = $pagina->__get('lespages');
$json['pageCourante'] = $pagina->__get('pageEncour');
$json['nbreEnre'] = $nbre;

//============================Résultats
$result = mysql_query($sql);
$lignes = '';

if ($nbre > 0) {
    $alt = 0;
    while ($u = mysql_fetch_object($result)) {
        $alt++;
        $cl = ($alt % 2 == 0) ? 'pair' : 'impair';

        $lignes .= '
        <tr class="' . $cl . '">
            <td>' . date('d/m/Y', strtotime($u->date)) . '</td>
            <td>' . htmlspecialchars(utf8_encode($u->motif), ENT_QUOTES, 'UTF-8') . '</td>
            <td>' . htmlspecialchars($u->type, ENT_QUOTES, 'UTF-8') . '</td>
            <td style="text-align:right">
                <img src="' . URL_APP . 'images/delete.gif"
                     name="Supprimer"
                     alt="' . htmlspecialchars($u->motif, ENT_QUOTES, 'UTF-8') . '"
                     title="Supprimer ' . htmlspecialchars($u->motif, ENT_QUOTES, 'UTF-8') . '"
                     class="permission"
                     id="' . $u->id . '">

                <img src="' . URL_APP . 'images/edit.gif"
                     name="Modifier"
                     title="Modifier ' . htmlspecialchars($u->motif, ENT_QUOTES, 'UTF-8') . '"
                     class="permission"
                     id="' . $u->id . '">
            </td>
        </tr>';
    }
} else {
    $lignes .= '
        <tr>
            <td colspan="3" style="text-align:center;">
                <img src="' . URL_APP . 'images/grid.task.gif" align="absmiddle"> Aucune occurrence à afficher !!
            </td>
        </tr>';
}

$json['lignes'] = $lignes;
echo json_encode($json);
