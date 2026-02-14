<?php
include('../../includes/config.var.php');
include('../../includes/config.inc.php');

$page = isset($_POST['page']) ? intval($_POST['page']) : 1;
$perPage = 10; // Nombre de lignes par page
$offset = ($page - 1) * $perPage;

// ================== Filtrage si nécessaire
$jourFilter = isset($_POST['rjour']) ? mysql_real_escape_string($_POST['rjour']) : '';

// ================== Compter le nombre total
$countQuery = "SELECT COUNT(*) as total FROM jours_travail WHERE 1";
if ($jourFilter != '') {
    $countQuery .= " AND jour LIKE '%$jourFilter%'";
}
$rsCount = mysql_query($countQuery);
$total = 0;
if ($row = mysql_fetch_assoc($rsCount)) {
    $total = $row['total'];
}

// ================== Récupération des données
$query = "SELECT * FROM jours_travail WHERE 1";
if ($jourFilter != '') {
    $query .= " AND jour LIKE '%$jourFilter%'";
}
$query .= " ORDER BY id ASC LIMIT $offset, $perPage";
$rs = mysql_query($query);

$lignes = '';
if ($rs) {
    while ($row = mysql_fetch_assoc($rs)) {
        $id = intval($row['id']);
        $lignes .= '<tr data-id="' . $id . '">';
        $lignes .= '<td class="jour">' . htmlspecialchars($row['jour'], ENT_QUOTES, 'UTF-8') . '</td>';

        $checkedMatin = ($row['travail_matin'] === 'oui') ? 'checked' : '';
        $lignes .= '<td>
                    <label class="switch">
                        <input type="checkbox" class="travail_matin" data-id="' . $id . '" ' . $checkedMatin . '>
                        <span class="slider round"></span>
                    </label>
                 </td>';

        $checkedAprem = ($row['travail_aprem'] === 'oui') ? 'checked' : '';
        $lignes .= '<td>
                    <label class="switch">
                        <input type="checkbox" class="travail_aprem" data-id="' . $id . '" ' . $checkedAprem . '>
                        <span class="slider round"></span>
                    </label>
                 </td>';
        $lignes .= '</tr>';
    }
} else {
    $lignes = '<tr><td colspan="4" style="text-align:center;color:red;">Aucun enregistrement trouvé</td></tr>';
}

// ================== Pagination
$nbPages = ceil($total / $perPage);
$lespages = '';
for ($i = 1; $i <= $nbPages; $i++) {
    $lespages .= '<option value="' . $i . '">' . $i . '</option>';
}

header('Content-Type: application/json; charset=UTF-8');
echo json_encode([
    'lignes' => $lignes,
    'lespages' => $lespages,
    'nbreEnre' => $total
]);
