<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
include("../../includes/pagination.class.php");
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
include('../../includes/functions.inc.php');

function calculAnciennete($dateEmbauche)
{
	if (empty($dateEmbauche) || $dateEmbauche == '0000-00-00') {
		return '<span style="color:#999;font-style:italic">date embauche manquante</span>';
	}

	$debut = new DateTime($dateEmbauche);
	$fin = new DateTime();

	if ($debut > $fin) {
		return '<span style="color:#999;font-style:italic">date invalide</span>';
	}

	$diff = $debut->diff($fin);

	$annees = $diff->y;
	$mois = $diff->m;
	$jours = $diff->d;

	/* ===== Moins d'1 mois → jours */
	if ($annees == 0 && $mois == 0) {
		return $jours . ' jour' . ($jours > 1 ? 's' : '');
	}

	/* ===== Moins d'1 an → mois + jours */
	if ($annees == 0) {
		return $mois . ' mois' . ($jours > 0 ? ' et ' . $jours . ' jour' . ($jours > 1 ? 's' : '') : '');
	}

	/* ===== 1 an et plus → années + mois (jours arrondis) */
	if ($jours >= 15) { // approximation vers le mois supérieur
		$mois++;
		if ($mois == 12) {
			$annees++;
			$mois = 0;
		}
	}

	if ($mois == 0) {
		return $annees . ' an' . ($annees > 1 ? 's' : '');
	}

	return $annees . ' an' . ($annees > 1 ? 's' : '') . ' et ' . $mois . ' mois';
}



//=============================Tableau json
$json = array();
//=============================
if (!isset($page) && $page == '')
	$page = 1;
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])) {
	$json["erreur"] = "Session terminée, veuillez vous reconnectez SVP!!";
	die(json_encode($json));
}
//==============================Extraire les variables du post
extract($_POST);

$rResponsable = isset($_POST['rResponsable']) ? $_POST['rResponsable'] : 0;

//====================tri
if (isset($Tri) && $Tri != '') {
	$_SESSION['Trier_utilisateur'] = $Tri;
} else if (!isset($_SESSION['Trier_utilisateur'])) {
	$_SESSION['Trier_utilisateur'] = 'u.nom ASC';
}

//====Affecter le filtre 

$chaine = "";


// Filtre Nom
if (isset($rnom) && $rnom != '') {
	$chaine .= " AND u.nom LIKE '%" . strtoupper($rnom) . "%'";
}

// Filtre CIN
if (isset($rcin) && $rcin != '') {
	$chaine .= " AND u.cin LIKE '%" . mysql_real_escape_string($rcin) . "%'";
}

// ===== Filtre Année Naissance
if (isset($rAnneeNaissance) && $rAnneeNaissance != '') {
	$chaine .= " AND YEAR(u.dateNaissance) = '" .
		intval($rAnneeNaissance) . "'";
}

// ===== Filtre Année Embauche
if (isset($rAnneeEmbauche) && $rAnneeEmbauche != '') {
	$chaine .= " AND YEAR(u.dateEmbauche) = '" .
		intval($rAnneeEmbauche) . "'";
}

// ===== Filtre Ancienneté
if (isset($rAnciennete) && $rAnciennete != '') {

	// exclure les dates manquantes
	$chaine .= " AND u.dateEmbauche IS NOT NULL 
                 AND u.dateEmbauche <> '0000-00-00' ";

	// < 1 an
	if ($rAnciennete == 'lt_1') {
		$chaine .= " AND TIMESTAMPDIFF(YEAR, u.dateEmbauche, CURDATE()) < 1 ";
	}

	// 1 à 5 ans
	if ($rAnciennete == '1_5') {
		$chaine .= " AND TIMESTAMPDIFF(YEAR, u.dateEmbauche, CURDATE()) >= 1
                     AND TIMESTAMPDIFF(YEAR, u.dateEmbauche, CURDATE()) < 5 ";
	}

	// 5 à 10 ans
	if ($rAnciennete == '5_10') {
		$chaine .= " AND TIMESTAMPDIFF(YEAR, u.dateEmbauche, CURDATE()) >= 5
                     AND TIMESTAMPDIFF(YEAR, u.dateEmbauche, CURDATE()) < 10 ";
	}

	// ≥ 10 ans
	if ($rAnciennete == '10_plus') {
		$chaine .= " AND TIMESTAMPDIFF(YEAR, u.dateEmbauche, CURDATE()) >= 10 ";
	}
}



// ===== Filtre Responsable
if ($rResponsable == 1) {
	$chaine .= " AND u.resp = 1 ";
}


// ===== Filtre Date (Embauche / Naissance)
if (!empty($rChoixDate) && ($rChoixDate == 'dateEmbauche' || $rChoixDate == 'dateNaissance')) {

	if (!empty($rdateDebut) && !empty($rdateFin)) {
		$chaine .= " AND u." . $rChoixDate . " BETWEEN '" .
			mysql_real_escape_string($rdateDebut) .
			"' AND '" .
			mysql_real_escape_string($rdateFin) . "'";
	} elseif (!empty($rdateDebut)) {
		$chaine .= " AND u." . $rChoixDate . " >= '" .
			mysql_real_escape_string($rdateDebut) . "'";
	} elseif (!empty($rdateFin)) {
		$chaine .= " AND u." . $rChoixDate . " <= '" .
			mysql_real_escape_string($rdateFin) . "'";
	}
}


// Filtre CNSS
if (isset($rcnss) && $rcnss != '') {
	$chaine .= " AND u.cnss LIKE '%" . mysql_real_escape_string($rcnss) . "%'";
}

// Filtre Email
if (isset($remail) && $remail != '') {
	$chaine .= " AND u.email LIKE '%" . mysql_real_escape_string($remail) . "%'";
}

// Filtre Fonction
if (isset($rfonction) && $rfonction != '') {
	$chaine .= " AND u.fonction LIKE '%" . mysql_real_escape_string($rfonction) . "%'";
}

// Filtre Ville
if (isset($rville) && $rville != '') {
	$chaine .= " AND u.ville LIKE '%" . mysql_real_escape_string($rville) . "%'";
}

// Filtre RIB
if (isset($rRIB) && $rRIB != '') {
	$chaine .= " AND u.RIB LIKE '%" . mysql_real_escape_string($rRIB) . "%'";
}

// Filtre Matricule
if (isset($rmatricule) && $rmatricule != '') {
	$chaine .= " AND u.matricule LIKE '%" . mysql_real_escape_string($rmatricule) . "%'";
}

// Filtre GSM
if (isset($rgsm) && $rgsm != '') {
	$chaine .= " AND u.gsm LIKE '%" . mysql_real_escape_string($rgsm) . "%'";
}

// Filtre Département
if (isset($ridDepartement) && $ridDepartement != '') {
	$chaine .= " AND u.idDepartement = '" . mysql_real_escape_string($ridDepartement) . "'";
}


$sql_nbre = "
SELECT 
	u.id,
    u.nom,
    u.cin,
    u.dateNaissance,
    u.dateEmbauche,
    u.cnss,
    u.email,
    u.fonction,
    u.ville,
    u.RIB,
    u.matricule,
    u.gsm,
    d.designation AS departement
FROM utilisateur u
LEFT JOIN departement d ON d.id = u.idDepartement
WHERE 1=1
$chaine
ORDER BY " . $_SESSION['Trier_utilisateur'];


//exit($sql_nbre);
$json['sql'] = $sql_nbre;
$ss = mysql_query($sql_nbre);
echo mysql_error();
$nbre = mysql_num_rows($ss);
//============================pagination
$pagina = new pagination(20, $nbre, $page);
$sql = $sql_nbre . $pagina->__get('limit');
$json['nbrePages'] = $pagina->__get('nbrPages');
$json['lespages'] = $pagina->__get('lespages');
$json['pageCourante'] = $pagina->__get('pageEncour');
//============================fin pagination
$json['nbreEnre'] = $nbre;
$result = mysql_query($sql);
if ($nbre > 0) {
	$alt = 0;
	///=======================Afficher les utilisateurs

	while ($u = mysql_fetch_object($result)) {

		$alt++;

		$lignes .= '
    <tr class="' . $cl . '">

		<!-- Matricule -->
		<td style="font-weight:700;font-size:14px;">
			' . $u->matricule . '
		</td>

		<!-- Nom -->
		<td style="font-weight:700;font-size:14px;">
			' . $u->nom . '
		</td>

		<td>' . $u->departement . '</td>
		<td>' . $u->fonction . '</td>
		<td>' . $u->gsm . '</td>
		<td>' . $u->email . '</td>
		<td>' . DateFormating($u->dateNaissance) . '</td>
		<td>' . DateFormating($u->dateEmbauche) . '</td>

		<!-- Ancienneté -->
		<td style="font-weight:700;font-size:14px;">
			' . calculAnciennete($u->dateEmbauche) . '
		</td>

		<!-- Solde total congé -->
		<td style="font-weight:700;font-size:14px;">
			' . (int) calculSoldeConge($u->id) . ' j
		</td>


		<td>' . $u->cin . '</td>

		<!-- Actions -->
		<td style="text-align:center; white-space:nowrap;">
			<img src="' . URL_APP . 'images/delete.gif"
				name="Supprimer"
				alt="' . $u->nom . '"
				title="Supprimer ' . $u->nom . '"
				class="permission"
				id="' . $u->id . '"
                style="margin-right: 5px; cursor: pointer;">
		
			<img src="' . URL_APP . 'images/edit.gif"
				name="Modifier"
				title="Modifier ' . $u->nom . '"
				class="permission"
				id="' . $u->id . '"
                style="margin-right: 5px; cursor: pointer;">
		
			<img src="' . URL_APP . 'images/add.png"
				name="SoldeConge"
				title="Solde congé - ' . $u->nom . '"
				class="permission"
				id="' . $u->id . '"
                style="cursor: pointer;">
		</td>

	</tr>';
	}
} else {
	$lignes .= '
			  <tr >
				<td colspan="10" class="liste_info">
						<img src="' . URL_APP . 'images/grid.task.gif" align="absmiddle"> Aucune occurence à afficher !!
				</td>
				</tr>';
}
//======================================================Envoyer les lignes trouvées
$json['lignes'] = $lignes;
echo (json_encode($json));
