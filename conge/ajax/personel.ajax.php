<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');

// ================= JSON
$json = array();

// ================= Session
if (!isset($_SESSION['util_gda_con'])) {
    $json["erreur"] = "Session terminée, veuillez vous reconnecter SVP!";
    die(json_encode($json));
}

// ================= DB
include('../../includes/config.var.php');
include('../../includes/config.inc.php');



// =====================================================

// =================== GET SOLDE CONGE
if (isset($_POST['action']) && $_POST['action'] == 'get_solde_conge') {
    $id_personel = intval($_POST['id_personel']);
    $annee = intval($_POST['annee']);

    $res = mysql_query("SELECT nbr_jours FROM solde_conge WHERE id_personel=$id_personel AND type='CONGE' AND annee=$annee LIMIT 1");
    if ($row = mysql_fetch_assoc($res)) {
        echo json_encode(['nbr_jours' => $row['nbr_jours']]);
    } else {
        echo json_encode([]);
    }
    exit;
}

// =================== AJOUT OU UPDATE SOLDE
if (isset($_POST['action']) && $_POST['action'] == 'ajout_ou_update_solde') {
    $id_personel = intval($_POST['id_personel']);
    $type = mysql_real_escape_string($_POST['type']);
    $nbr_jours = floatval(str_replace(',', '.', $_POST['nbr_jours']));
    $annee = !empty($_POST['annee']) ? intval($_POST['annee']) : "NULL";
    $date_du = !empty($_POST['date_du']) ? "'" . $_POST['date_du'] . "'" : "NULL";
    $date_au = !empty($_POST['date_au']) ? "'" . $_POST['date_au'] . "'" : "NULL";
    $motif = !empty($_POST['motif']) ? "'" . mysql_real_escape_string($_POST['motif']) . "'" : "NULL";

    // Pour CONGE : check si existe
    if ($type == 'CONGE') {
        $res = mysql_query("SELECT id FROM solde_conge WHERE id_personel=$id_personel AND type='CONGE' AND annee=$annee LIMIT 1");
        if ($row = mysql_fetch_assoc($res)) {
            // update
            $sql = "UPDATE solde_conge SET nbr_jours=$nbr_jours WHERE id=" . $row['id'];
        } else {
            // insert
            $sql = "INSERT INTO solde_conge (id_personel,type,annee,nbr_jours, motif) VALUES ($id_personel,'CONGE',$annee,$nbr_jours,$motif)";
            // die($sql);
        }
    } else {
        // RECUPERATION : insert normal
        $sql = "INSERT INTO solde_conge (id_personel,type,annee,nbr_jours,date_du,date_au,motif)
                VALUES ($id_personel,'RECUPERATION',$annee,$nbr_jours,$date_du,$date_au,motif)";
    }

    if (!mysql_query($sql)) {
        echo json_encode(['erreur' => mysql_error()]);
    } else {
        echo json_encode(['message' => 'Solde enregistré avec succès']);
    }
    exit;
}


// ================= AJOUT SOLDE CONGE
// =====================================================
if (isset($_POST['action']) && $_POST['action'] == 'ajout_solde') {

    $id_personel = intval($_POST['id_personel']);
    $type        = mysql_real_escape_string($_POST['type']);
    $nbr_jours   = floatval(str_replace(',', '.', $_POST['nbr_jours']));

    // Gestion des champs selon le type
    $annee   = !empty($_POST['annee']) ? intval($_POST['annee']) : "NULL";
    $date_du = !empty($_POST['date_du']) ? "'" . $_POST['date_du'] . "'" : "NULL";
    $date_au = !empty($_POST['date_au']) ? "'" . $_POST['date_au'] . "'" : "NULL";
    $motif   = !empty($_POST['motif']) ? "'" . mysql_real_escape_string($_POST['motif']) . "'" : "NULL";

    // Vérifications
    if ($id_personel == 0) {
        $json['erreur'] = "Personnel invalide";
        die(json_encode($json));
    }

    if (!is_numeric($nbr_jours)) {
        $json['erreur'] = "Nombre de jours invalide";
        die(json_encode($json));
    }

    if ($type == 'CONGE' && $annee == "NULL") {
        $json['erreur'] = "L'année est obligatoire pour un congé";
        die(json_encode($json));
    }

    if ($type == 'RECUPERATION' && ($date_du == "NULL" || $date_au == "NULL" || $motif == "NULL")) {
        $json['erreur'] = "Les dates et le motif sont obligatoires pour une récupération";
        die(json_encode($json));
    }

    // Requête d'insertion
    $sql = "
       INSERT INTO solde_conge
        (id_personel, type, annee, date_du, date_au, motif, nbr_jours)
        VALUES
        ($id_personel, '$type', $annee, $date_du, $date_au, $motif, $nbr_jours)
    ";

    if (!mysql_query($sql)) {
        $json['erreur'] = mysql_error();
    } else {
        $json['message'] = "Solde ajouté avec succès";
    }

    echo json_encode($json);
    exit;
}

// Modifier solde
if (isset($_POST['action']) && $_POST['action'] == 'modif_solde') {
    $id = intval($_POST['id']);
    $annee = !empty($_POST['annee']) ? intval($_POST['annee']) : "NULL";
    $nbr_jours = floatval(str_replace(',', '.', $_POST['nbr_jours']));
    $date_du = !empty($_POST['date_du']) ? "'" . $_POST['date_du'] . "'" : "NULL";
    $date_au = !empty($_POST['date_au']) ? "'" . $_POST['date_au'] . "'" : "NULL";

    $sql = "UPDATE solde_conge
            SET annee=$annee, nbr_jours=$nbr_jours, date_du=$date_du, date_au=$date_au
            WHERE id=$id";

    if (!mysql_query($sql)) {
        $json['erreur'] = mysql_error();
    } else {
        $json['message'] = "Solde mis à jour avec succès";
    }
    echo json_encode($json);
    exit;
}

// Supprimer solde
if (isset($_POST['action']) && $_POST['action'] == 'suppr_solde') {
    $id = intval($_POST['id']);

    // Optionnel : soustraire le nbr_jours dans utilisateur si trigger n'est pas utilisé
    $sql = "DELETE FROM solde_conge WHERE id=$id";
    if (!mysql_query($sql)) {
        $json['erreur'] = mysql_error();
    } else {
        $json['message'] = "Solde supprimé avec succès";
    }
    echo json_encode($json);
    exit;
}



// =====================================================
// ================= SUPPRESSION
// =====================================================
if (isset($_POST['idSupp']) && $_POST['idSupp'] != '') {
    $idSupp = intval($_POST['idSupp']);

    $sql = "DELETE FROM utilisateur WHERE id = $idSupp";

    if (!mysql_query($sql)) {
        $json['erreur'] = mysql_error();
    } else {
        $json['message'] = "Personnel supprimé avec succès";
    }

    echo json_encode($json);
    exit;
}



// ================= POST
// extract($_POST);

$resp = (!empty($_POST['resp']) && $_POST['resp'] == '1') ? 1 : 0;



// ================= Sécurité minimale
$rnom           = mysql_real_escape_string($_POST['rnom']);
$remail         = mysql_real_escape_string($_POST['remail']);
$rfonction      = mysql_real_escape_string($_POST['rfonction']);
$rmatricule     = mysql_real_escape_string($_POST['rmatricule']);
$rgsm           = mysql_real_escape_string($_POST['rgsm']);
$rdateNaissance = !empty($_POST['rdateNaissance']) ? "'" . mysql_real_escape_string($_POST['rdateNaissance']) . "'" : "NULL";
$rdateEmbauche  = !empty($_POST['rdateEmbauche']) ? "'" . mysql_real_escape_string($_POST['rdateEmbauche']) . "'" : "NULL";
$rcategorieP    = intval($_POST['rcategorieP']);
$ridProfile     = intval($_POST['ridProfile']);
$ridDepartement = intval($_POST['ridDepartement']);
$ridSociete     = intval($_POST['ridSociete']);
$rRIB           = mysql_real_escape_string($_POST['rRIB']);
$rcnss          = mysql_real_escape_string($_POST['rcnss']);
$radresse       = mysql_real_escape_string($_POST['radresse']);
$rcin           = mysql_real_escape_string($_POST['rcin']);
$idModif        = isset($_POST['idModif']) ? intval($_POST['idModif']) : '';
// ================= Validation minimale
if ($rnom == '') {
    $json['erreur'] = "Le nom est obligatoire";
    die(json_encode($json));
}

if ($ridDepartement == 0) {
    $json['erreur'] = "Veuillez choisir un département";
    die(json_encode($json));
}


// =====================================================
// ================= MODIFICATION
// =====================================================
if (isset($idModif) && $idModif != '') {

    $idModif = intval($idModif);


    $sql = "
    UPDATE utilisateur SET
        matricule = '$rmatricule',
        nom = '$rnom',
        email = '$remail',
        fonction = '$rfonction',
        gsm = '$rgsm',
        dateNaissance = $rdateNaissance,
        dateEmbauche = $rdateEmbauche,
        idDepartement = '$ridDepartement',
        idSociete = '$ridSociete',
        idCategoriePersonnel = '$rcategorieP',
        profile = $ridProfile,
        rib = '$rRIB',
        cnss = '$rcnss',
        adresse = '$radresse',
        cin = '$rcin',
        resp = $resp
    WHERE id = $idModif
    ";

    // echo $sql;
    // die();

    $rs = mysql_query($sql);

    if (!$rs) {
        $json['erreur'] = 'Erreur BD : ' . mysql_error();
    } else {
        $json['message'] = 'Modification effectuée avec succès';
    }
}
// =====================================================
// ================= INSERTION
// =====================================================
else {

    $sql = "
    INSERT INTO utilisateur (
        matricule,
        nom,
        email,
        fonction,
        gsm,
        dateNaissance,
        dateEmbauche,
        idDepartement,
        idSociete,
        idCategoriePersonnel,
        profile,
        rib,
        cnss,
        adresse,
        cin,
        resp
    ) VALUES (
        '$rmatricule',
        '$rnom',
        '$remail',
        '$rfonction',
        '$rgsm',
        $rdateNaissance,
        $rdateEmbauche,
        '$ridDepartement',
        '$ridSociete',
        '$rcategorieP',
        '$ridProfile',
        '$rRIB',
        '$rcnss',
        '$radresse',
        '$rcin',
        '$resp'
    )
    ";

    $rs = mysql_query($sql);

    if (!$rs) {
        $json['erreur'] = 'Erreur BD : ' . mysql_error();
    } else {
        $json['message'] = 'Personnel ajouté avec succès';
    }
}

echo json_encode($json);
