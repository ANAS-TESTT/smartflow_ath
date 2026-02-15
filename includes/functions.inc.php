<?php
// functions.inc.php
// Ce fichier contient toutes les fonctions utilitaires du projet

// Connexion à la base MySQL (si tu ne l'as pas déjà incluse ailleurs)
if (!function_exists('db_connect')) {
    function db_connect()
    {
        static $conn;
        if (!isset($conn)) {
            $conn = mysql_connect('localhost', 'root', ''); // change ton user/mot de passe
            mysql_select_db('nom_de_ta_base', $conn);      // change le nom de ta base
        }
        return $conn;
    }
}

// Fonction pour calculer le solde congé d'un utilisateur
function calculSoldeConge($id_personel)
{
    db_connect(); // s'assurer que la connexion est active

    // Total jours acquis depuis solde_conge
    $res1 = mysql_query(
        "
        SELECT SUM(nbr_jours) as total_acquis
        FROM solde_conge
        WHERE id_personel = " . intval($id_personel)
    );
    $row1 = mysql_fetch_assoc($res1);
    $total_acquis = isset($row1['total_acquis']) ? $row1['total_acquis'] : 0;

    // Total jours déjà pris depuis demande_conges
    $res2 = mysql_query("
                            SELECT SUM(nbrJ) as total_pris
                            FROM demande_conges
                            WHERE demandeur = " . intval($id_personel) . " 
                        ");

    if (!$res2) {
        die('Erreur SQL : ' . mysql_error());
    }

    $row2 = mysql_fetch_assoc($res2);
    $total_pris = isset($row2['total_pris']) ? $row2['total_pris'] : 0;


    // Solde = acquis - pris
    $solde = $total_acquis - $total_pris;
    return max($solde, 0); // jamais négatif
}


function calculSoldeParType($id_personel, $type)
{
    db_connect();

    $id = intval($id_personel);
    $type = strtoupper($type);

    // ===== CONGE acquis
    $resConge = mysql_query("
        SELECT SUM(nbr_jours) as total
        FROM solde_conge
        WHERE id_personel = $id
        AND UPPER(type) = 'CONGE'
    ");
    $rowConge = mysql_fetch_assoc($resConge);
    $total_conge = isset($rowConge['total']) ? floatval($rowConge['total']) : 0;

    // ===== RECUP acquis
    $resRecup = mysql_query("
        SELECT SUM(nbr_jours) as total
        FROM solde_conge
        WHERE id_personel = $id
        AND UPPER(type) = 'RECUPERATION'
    ");
    $rowRecup = mysql_fetch_assoc($resRecup);
    $total_recup = isset($rowRecup['total']) ? floatval($rowRecup['total']) : 0;

    // ===== total pris (TOUS TYPES CONFONDUS)
    $resPris = mysql_query("
        SELECT SUM(nbrJ) as total_pris
        FROM demande_conges
        WHERE demandeur = $id
    ");

    $rowPris = mysql_fetch_assoc($resPris);
    $total_pris = isset($rowPris['total_pris']) ? floatval($rowPris['total_pris']) : 0;

    // ===== logique de consommation
    $recup_restant = $total_recup - $total_pris;

    if ($recup_restant >= 0) {

        $recup_final = $recup_restant;
        $conge_final = $total_conge;

    } else {

        $recup_final = 0;
        $reste = abs($recup_restant);
        $conge_final = $total_conge - $reste;

    }

    if ($conge_final < 0)
        $conge_final = 0;

    // ===== retour selon type demandé
    if ($type == 'RECUPERATION') {
        return max($recup_final, 0);
    }

    if ($type == 'CONGE') {
        return max($conge_final, 0);
    }

    return 0;
}


// function calculSoldes($id_personel)
// {
//     db_connect();

//     $id = intval($id_personel);

//     // ===== CONGE acquis
//     $resConge = mysql_query("
//         SELECT SUM(nbr_jours) AS total
//         FROM solde_conge
//         WHERE id_personel = $id
//         AND UPPER(type) = 'CONGE'
//     ");

//     $rowConge = mysql_fetch_assoc($resConge);
//     $conge_acquis = floatval($rowConge['total']);

//     // ===== RECUP acquis
//     $resRecup = mysql_query("
//         SELECT SUM(nbr_jours) AS total
//         FROM solde_conge
//         WHERE id_personel = $id
//         AND UPPER(type) = 'RECUPERATION'
//     ");
//     $rowRecup = mysql_fetch_assoc($resRecup);
//     $recup_acquis = floatval($rowRecup['total']);

//     // ===== total pris
//     $resPris = mysql_query("
//         SELECT SUM(nbrJ) AS total
//         FROM demande_conges
//         WHERE demandeur = $id
//     ");
//     $rowPris = mysql_fetch_assoc($resPris);
//     $total_pris = floatval($rowPris['total']);

//     // ===== consommation virtuelle
//     if ($total_pris <= $recup_acquis) {

//         $recup_restant = $recup_acquis - $total_pris;
//         $conge_restant = $conge_acquis;

//     } else {

//         $recup_restant = 0;
//         $reste = $total_pris - $recup_acquis;
//         $conge_restant = $conge_acquis - $reste;

//     }

//     // sécurité
//     if ($conge_restant < 0)
//         $conge_restant = 0;

//     $total = $recup_restant + $conge_restant;

//     return array(
//         "conge" => $conge_restant,
//         "recuperation" => $recup_restant,
//         "total" => $total
//     );
// }


?>