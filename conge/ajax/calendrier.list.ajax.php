<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
include("../../includes/pagination.class.php");
//==============================Config connexion à la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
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
//==================== vérifier tri 
if (isset($Tri) && $Tri != '') {
    $_SESSION['Trier_calendrier'] = $Tri;
} else if (!isset($_SESSION['Trier_calendrier'])) {
    $_SESSION['Trier_calendrier'] = 'matricule ASC';
}

$couleurs = array(
    'Ferier' => '#eafa7f',
    'Dimanche' => '#D3D3D3',
    'Valider' => "#008000",
    'Plan' => '#FFA500'
);

$sql_jours_feries = "
    SELECT jour, mois, annee, motif, type 
    FROM jours_ferier
    WHERE (type = 'national' AND annee = 0) OR (type = 'religieux' AND annee = $annee)
";
// mysqli_set_charset($con, 'utf8mb4');
$result_jours_feries = mysql_query( $sql_jours_feries);
$jours_feries = [];
while ($row = mysql_fetch_assoc($result_jours_feries)) {
    $jours_feries[sprintf('%02d-%02d', $row['jour'], $row['mois'])] = $row['designation'];
}
if ($sortie == 'Oui')
    $chaine = " 1";
else
    $chaine = " desactive='0' ";

if ($rmatricule != '')
    $chaine .= " AND( matricule LIKE '%" . $rmatricule . "%')";
if ($rutilisateur != '')
    $chaine .= " AND (CONCAT(prenom,' ',nom) LIKE '%" . ($rutilisateur) . "%')";
if ($rdepartement > 0)
    $chaine .= " AND idDepartement = " . $rdepartement;
if ($rselection == 'responsable')
    $chaine .= " AND responsable = 'Oui'";
if ($rdepartementN != '')
    $chaine .= " AND d.designation LIKE '%" . ($rdepartementN) . "%' ";

if (isset($mois) && isset($annee)) {
    $startDate = $annee . '-' . $mois . '-01';
    $annee = date('Y', strtotime($startDate));
}

$sql_nbre = " SELECT u.id AS utilisateur_id, u.matricule, CONCAT(u.prenom ,' ',u.nom) AS utilisateur, 
	u.idDepartement , d.designation departement , d.couleur,
    COALESCE(p.pris,0) As `pris`
    FROM utilisateur u
    JOIN departement d ON u.idDepartement = d.id
	LEFT JOIN
	(
		SELECT
		idDemandeur,SUM(nbrJrs) AS pris
		FROM
		conges
		WHERE
		etat='Fixe' AND motif = 'Conge Annuel'
		GROUP BY
		idDemandeur
	) p ON p.idDemandeur = u.id
    WHERE  $chaine
    ORDER BY " . $_SESSION['Trier_calendrier'];
//exit($sql_nbre);
// mysqli_set_charset($con, 'utf8mb4');
$ss = mysql_query( $sql_nbre);
$nbre = mysql_num_rows($ss);

$pagina = new pagination($nbreResultats, $nbre, $page);
$sql = $sql_nbre . $pagina->__get('limit');
$json['nbrePages'] = $pagina->__get('nbrPages');
$json['lespages'] = $pagina->__get('lespages');
$json['pageCourante'] = $pagina->__get('pageEncour');
$json['nbreEnre'] = $nbre;

$result = mysql_query($sql);

if ($nbre > 0) {
    $lignes = '';
    while ($table = mysql_fetch_object($result)) {
        $utilisateur_id = $table->utilisateur_id;
        $departement_id = $table->idDepartement;
        //
        $sql = "SELECT SUM(n.nbrJrs) AS nbrJrs, COALESCE(u.dateEmbauche, 0) dateEmbau, 
                cc.type_contrat, cc.dateDebut, cc.dateFin 
			FROM 
                nbrjrsautorise n 
			JOIN 
                utilisateur u ON u.id = n.idPersonnel 
			LEFT JOIN 
			( SELECT * FROM conge_contrat 
				WHERE statut ='Encours' AND idUtilisateur='$utilisateur_id'
				ORDER BY dateCreate DESC LIMIT 1 
			) cc ON cc.idUtilisateur = u.id 
			WHERE idPersonnel = '$utilisateur_id' 
            GROUP BY idPersonnel";
        $res = mysql_query( $sql);
        if ($rech = mysql_fetch_object($res)) {
            $monthCal = 0;
            $dateEmbau = new DateTime($rech->dateEmbau);
            $nbrJrs_autorise = $rech->nbrJrs;
            $typeContrat = $rech->type_contrat;
            $dateDebutc = $rech->dateDebut;
            $dateFinc = $rech->dateFin;
            $currentDate = new DateTime();
            //
            //
            if ($typeContrat == 'cdi' || $typeContrat == '') {
                // Calcul de la différence entre date d'embauche et date actuelle
                $diff = $dateEmbau->diff($currentDate);
                $moisTravailles = ($diff->y * 12) + $diff->m;

                // On arrondit s'il reste assez de jours dans le mois
                if ($diff->d >= 15) {
                    $moisTravailles += 1;
                }

                // Ne jamais dépasser 12 mois
                if ($moisTravailles > 12) {
                    $moisTravailles = 12;
                }

                // Calcul du solde
                $solde_reel = ($nbrJrs_autorise / 12) * $moisTravailles;
            } elseif ($typeContrat == 'cdd') {
                if ($dateDebutc !== '0000-00-00' && $dateFinc !== '0000-00-00') {
                    $dateDebutObj = new DateTime($dateDebutc);
                    $dateFinObj = new DateTime($dateFinc);

                    $diff = $dateDebutObj->diff($dateFinObj);
                    $nombreMois = ($diff->y * 12) + $diff->m;
                    if ($diff->d >= 15) {
                        $nombreMois += 1;
                    }

                    $nbrJrstest = $nbrJrs_autorise / $nombreMois;

                    $diffEmbauche = $dateDebutObj->diff($currentDate);
                    $moisDepuisEmbauche = ($diffEmbauche->y * 12) + $diffEmbauche->m;
                    if ($diffEmbauche->d >= 15) {
                        $moisDepuisEmbauche += 1;
                    }

                    if ($moisDepuisEmbauche > $nombreMois) {
                        $moisDepuisEmbauche = $nombreMois;
                    }

                    $solde_reel = $moisDepuisEmbauche * $nbrJrstest;
                }
            }
            //
            //
            $cons = $table->pris;
        } else {
            $nbrJrs_autorise = "0";
            $nbrJrstest = "0";
            $solde_reel = "0";
            $cons = "0";
        }
        if ($solde_reel != '0' || $solde_reel >= '0') {
            $calcul_solde_reel = (float) $solde_reel - (float) $cons;
            $soldeTher = (float) $nbrJrs_autorise - (float) $cons;
        } else {
            $calcul_solde_reel = $solde_reel;
            $soldeTher = (float) $nbrJrs_autorise;

        }
        //
        $color = $couleurs['Valider'] ? $couleurs['Valider'] : '#FFFFFF';
        $valueC = 'V';
        $sql_conges = "
            SELECT dateDebut, dateFin, motif, autreMotif ,statut
            FROM conges 
            WHERE idDemandeur = $utilisateur_id
        ";
        $result_conges = mysql_query( $sql_conges);
        $conges = [];
        while ($row_conges = mysql_fetch_assoc($result_conges)) {
            $dateDebut = (new DateTime($row_conges['dateDebut']))->format('d-m-Y');
            $dateFin = (new DateTime($row_conges['dateFin']))->format('d-m-Y');
            $motif = htmlspecialchars($row_conges['motif'], ENT_QUOTES, 'UTF-8');
            $autreMotif = htmlspecialchars($row_conges['autreMotif'], ENT_QUOTES, 'UTF-8');
            $affichageMotif = ($motif == 'Autre') ? $autreMotif : $motif;
            $conges[] = ['statut' => $row_conges['statut'], 'dateDebut' => $row_conges['dateDebut'], 'dateFin' => $row_conges['dateFin'], 'motif' => $affichageMotif];
        }

        $lignes .= '<tr>';
        $lignes .= '<td style="width: 15%;" data-title="utilisateur">
						<span class="Modifier link " data-id="' . $table->utilisateur_id . '">
							' . $table->utilisateur . '
						</span>
					</td>';
        $lignes .= '<td style="width: 4%;" data-title="soldeTher">' . $soldeTher . '</td>';
        $lignes .= '<td style="width: 4%;" data-title="soldeReel">' . $calcul_solde_reel . '</td>';
        $lignes .= '<td style="width: 6%;" data-title="departement">' . $table->departement . '</td>';
        $lignes .= '<td style="width: 5%;" data-title="matricule">' . $table->matricule . '</td>';

        for ($i = 1; $i <= date("t", strtotime($startDate)); $i++) {
            $currentDate = $annee . '-' . $mois . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
            $currentDateFormatted = (new DateTime($currentDate))->format('d-m');
            $currentDayOfWeek = date('w', strtotime($currentDate));
            $isDimanche = ($currentDayOfWeek == 0);
            $isConges = false;
            $title = '';

            if (array_key_exists($currentDateFormatted, $jours_feries)) {

                $title = 'Jour férié : ' . $jours_feries[$currentDateFormatted];
                $lignes .= '<td class="text-center" data-title="Jour ' . $i . '" style="background-color:' . $couleurs['Ferier'] . ';" title="' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '">JF</td>';
                continue;
            }

            if ($isDimanche) {
                $title = 'Dimanche';
                $lignes .= '<td class="text-center" data-title="Jour ' . $i . '" style="background-color:' . $couleurs['Dimanche'] . ';" title="' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '">D</td>';
                continue;
            }

            foreach ($conges as $conge) {
                if ($conge['dateDebut'] <= $currentDate && $conge['dateFin'] >= $currentDate) {
                    $title = $conge['motif'] . ' DU ' . (new DateTime($conge['dateDebut']))->format('d-m-Y') . ' AU ' . (new DateTime($conge['dateFin']))->format('d-m-Y');
                    $isConges = true;
                    if ($conge['statut'] == 'Envoyer' || $conge['statut'] == 'Brouillon') {
                        $color = $couleurs['Plan'];
                        $title = 'Conge Planifier DU ' . (new DateTime($conge['dateDebut']))->format('d-m-Y') . ' AU ' . (new DateTime($conge['dateFin']))->format('d-m-Y');
                        $valueC = 'CP';
                    }
                    break;
                }
            }

            if ($isConges) {

                $lignes .= '<td class="text-center" data-title="Jour ' . $i . '" style="background-color:' . $color . ' !important;" title="' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '">' . $valueC . '</td>';
            } else {
                $lignes .= '<td data-title="Jour ' . $i . '"></td>';
            }
        }

        $lignes .= '</tr>';
    }

} else {
    $lignes = '
        <tr>
            <td colspan="4" class="liste_info"><li class="fa fa-file-text mb-xs mt-xs mr-xs"></li> Liste vide</td>
        </tr>';
}

$json['lignes'] = $lignes;
echo (json_encode($json));
