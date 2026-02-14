<?php
header('Content-Type: text/html; charset=UTF-8');
ob_start();
session_start();

include('../../includes/config.var.php');
include('../../includes/config.inc.php');
include('../../includes/functions.inc.php');

extract($_GET);

if (!isset($idModif)) exit('ID non défini');

// ==================== Récupération de la demande
$sql_dc = "
    SELECT dc.*, 
           u.nom AS demandeurNom, 
           u.fonction AS demandeurFonction, 
           u.idDepartement,
           i.nom AS interimNom, 
           d.designation AS poleDesignation
    FROM demande_conges dc
    LEFT JOIN utilisateur u ON dc.demandeur = u.id
    LEFT JOIN departement d ON u.idDepartement = d.id
    LEFT JOIN utilisateur i ON dc.interim = i.id
    WHERE dc.id = " . intval($idModif);

$query_dc = mysql_query($sql_dc);

if (!$query_dc) {
    die("Erreur SQL : " . mysql_error());
}

$dc = mysql_fetch_object($query_dc);

if (!$dc) {
    exit('Demande introuvable');
}

// ==================== Calcul soldes via fonctions
$solde_conge = calculSoldeParType($dc->demandeur, 'CONGE');
$solde_recup = calculSoldeParType($dc->demandeur, 'RECUPERATION');
$total = $solde_conge + $solde_recup;

// ==================== Contenu HTML pour PDF
$content = '
<style>
body { font-family: Arial, sans-serif; font-size: 12px; }
table { width: 100%; border-collapse: collapse; margin-bottom:20px; }
th, td { border: 1px solid #000; padding: 5px; }
th { background-color: #f0f0f0; text-align: left; }
.titre-mini { font-weight: bold; text-decoration: underline; margin-top:10px; }

.demande-container {
    display: flex;
    align-items: center;
    margin-bottom: 30px;
}

.demande-label {
    width: 25%;
    font-weight: bold;
    font-size: 14px;
}

.demande-texte {
    width: 75%;
    text-align: center;
    font-size: 18px;
    font-weight: bold;
    color: #000;
}
</style>

<div class="demande-container">
    <div class="demande-label">DEMANDE DE :</div>
    <div class="demande-texte">'
    . ($dc->demande == 'CONGE' ? 'CONGÉ' : 'RÉCUPÉRATION') .
    '</div>
</div>

<h3 class="titre-mini">Renseignements à fournir par le demandeur :</h3>
<table>
<tr><th>Nom et prénom</th><td>' . $dc->demandeurNom . '</td></tr>
<tr><th>Fonction</th><td>' . $dc->demandeurFonction . '</td></tr>
<tr><th>Pôle</th><td>' . $dc->poleDesignation . '</td></tr>
<tr><th>Durée</th><td>Du ' . $dc->dateDu . ' Au ' . $dc->dateAu . '</td></tr>
<tr><th>Nombre de jours</th><td>' . $dc->nbrJ . '</td></tr>
<tr><th>Nom et prénom de l\'intérim</th><td>' . $dc->interimNom . '</td></tr>
</table>

<p style="text-align:left;">Rabat, le ' . date('d/m/Y') . '</p>

<h3 class="titre-mini">Renseignements à fournir par le Pôle Administratif :</h3>
<table>
<tr><th>Droit aux congés au titre de l\'année en cours</th><td>' . $solde_conge . '</td></tr>
<tr><th>Journées de récupération</th><td>' . $solde_recup . '</td></tr>
<tr><th>Total</th><td>' . $total . '</td></tr>
</table>

<p style="text-align:left;">Rabat, le ' . date('d/m/Y') . '</p>
';

// ==================== Génération PDF
include('../../includes/fpdfhtml/html2pdf.class.php');

try {
    $html2pdf = new HTML2PDF('P', 'A4', 'fr', true, 'UTF-8', array(5, 5, 5, 5));
    $html2pdf->writeHTML($content);
    ob_end_clean();
    $html2pdf->Output('demande_conge_' . date("dmy") . '.pdf');
} catch (HTML2PDF_exception $e) {
    echo $e;
}
