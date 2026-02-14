<?php
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
include('../../includes/functions.inc.php');

extract($_GET);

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
    $mois   = $diff->m;
    $jours  = $diff->d;

    if ($annees == 0 && $mois == 0) {
        return $jours . ' jour' . ($jours > 1 ? 's' : '');
    }

    if ($annees == 0) {
        return $mois . ' mois' . ($jours > 0 ? ' et ' . $jours . ' jour' . ($jours > 1 ? 's' : '') : '');
    }

    if ($jours >= 15) {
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

if (isset($idUser) && $idUser != '') {
    $query_user = mysql_query(
        "SELECT u.id, u.nom, u.fonction, u.dateEmbauche, d.designation AS departement
         FROM utilisateur u
         LEFT JOIN departement d ON d.id = u.idDepartement
         WHERE u.id = " . intval($idUser)
    );

    if ($user = mysql_fetch_object($query_user)) {
        $rnom = $user->nom;
        $rsolde = calculSoldeConge($idUser);
        $rfonction = $user->fonction;
        $rdateEmbauche = $user->dateEmbauche;
        $rdepartement = $user->departement;
        $ranciennete = calculAnciennete($rdateEmbauche);
    }
}
?>

<!-- Encadré infos utilisateur -->
<div style="border:1px solid #ccc; margin:0 15px 15px 15px; background:#f9f9f9; border-radius:8px; font-family:Arial, sans-serif; width: calc(100% - 30px); box-sizing: border-box; padding:15px;">

    <!-- Ligne 1 -->
    <div style="display:flex; gap:15px; margin-bottom:12px;">
        <div style="flex:1; background:#fff; padding:8px 12px; border-radius:5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <strong>Nom personnel :</strong> <?= @$rnom ?>
        </div>
        <div style="flex:1; background:#fff; padding:8px 12px; border-radius:5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <strong>Département :</strong> <?= @$rdepartement ?>
        </div>
        <div style="flex:1; background:#fff; padding:8px 12px; border-radius:5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <strong>Fonction :</strong> <?= @$rfonction ?>
        </div>
    </div>

    <!-- Ligne 2 -->
    <div style="display:flex; gap:15px;">
        <div style="flex:1; background:#fff; padding:8px 12px; border-radius:5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <strong>Date embauche :</strong> <?= @$rdateEmbauche ?>
        </div>
        <div style="flex:1; background:#fff; padding:8px 12px; border-radius:5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <strong>Ancienneté :</strong> <?= @$ranciennete ?>
        </div>
        <div style="flex:1; background:#fff; padding:8px 12px; border-radius:5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <strong>Solde total congé :</strong> <?= @$rsolde ?>
        </div>
    </div>

</div>

<form name="formulaireSolde" id="formulaireSolde" method="post">
    <input type="hidden" name="id_personel" id="id_personel" value="<?= @$idUser ?>">

    <table width="100%">

        <!-- TYPE -->
        <tr>
            <th style="width:14%;text-decoration:underline;">Type :</th>
            <td style="color:#840A2C;font-weight:bold">
                <label style="margin-right:50px;margin-left:50px">
                    <input type="radio" value="CONGE" name="Udemande" checked> CONGE
                </label>
                <label>
                    <input type="radio" value="RECUPERATION" name="Udemande"> RECUPERATION
                </label>
            </td>
        </tr>

        <!-- ANNEE -->
        <tr class="bloc-conge">
            <th>Année :</th>
            <td>
                <select name="annee" id="annee" style="width:98%">
                    <option value=""> :: Choisir :: </option>
                    <?php
                    $currentYear = date('Y');

                    // Année d'embauche (sécurité si vide)
                    $anneeEmbauche = (!empty($rdateEmbauche) && $rdateEmbauche != '0000-00-00')
                        ? date('Y', strtotime($rdateEmbauche))
                        : $currentYear;

                    // Boucle de l'année courante jusqu'à l'année d'embauche
                    for ($y = $currentYear; $y >= $anneeEmbauche; $y--) {
                        echo "<option value='$y'>$y</option>";
                    }
                    ?>

                </select>
            </td>
        </tr>


        <!-- DATE DU -->
        <tr class="bloc-recuperation" style="display:none">
            <th>Date du :</th>
            <td>
                <input type="date" name="date_du" id="date_du" style="width:98%">
            </td>
        </tr>

        <!-- DATE AU -->
        <tr class="bloc-recuperation" style="display:none">
            <th>Date au :</th>
            <td>
                <input type="date" name="date_au" id="date_au" style="width:98%">
            </td>
        </tr>

        <!-- MOTIF -->
        <tr>
            <th>Motif :</th>
            <td>
                <input type="text" name="motif" id="motif" style="width:98%" value="Congé annuel" readonly>
            </td>
        </tr>

        <!-- NOMBRE DE JOURS -->
        <tr>
            <th>Nombre de jours :</th>
            <td>
                <input type="number" name="nbr_jours" id="nbr_jours"
                    style="width:98%" step="0.5" min="0.5" required>
                <small style="color:#555;">Vous pouvez saisir des demi-journées (ex : 1,5)</small>
            </td>
        </tr>

        <!-- boutton confirmer -->
        <tr>
            <td colspan="2" align="right">
                <input type="submit" class="btn btn-default" value="Confirmer">
            </td>
        </tr>
    </table>
</form>

<script language="javascript">
    $(function() {

        // Réaction au changement de type
        $("input[name='Udemande']").change(function() {
            var type = $(this).val();

            if (type === 'CONGE') {
                $(".bloc-conge").show();
                $(".bloc-recuperation").hide();

                $("#annee").prop("required", true);
                $("#date_du, #date_au").prop("required", false).val('');

                // Motif par défaut
                $("#motif").val("Congé annuel").prop("readonly", true);
            }

            if (type === 'RECUPERATION') {
                $(".bloc-conge").hide();
                $(".bloc-recuperation").show();

                $("#annee").prop("required", false).val('');
                $("#date_du, #date_au").prop("required", true);

                // Motif editable
                $("#motif").val('').prop("readonly", false);
                $("#nbr_jours").val('');
            }
        });

        // Quand on change l'année, vérification dans la table solde_conge
        $("#annee").change(function() {
            var annee = $(this).val();
            var id_personel = $("#id_personel").val();

            if (annee !== '') {
                $.post("ajax/personel.ajax.php", {
                    action: 'get_solde_conge',
                    id_personel: id_personel,
                    annee: annee
                }, function(data) {
                    if (data.nbr_jours !== undefined) {
                        $("#nbr_jours").val(data.nbr_jours); // remplir si existe
                    } else {
                        $("#nbr_jours").val(''); // sinon vide
                    }
                }, "json");
            } else {
                $("#nbr_jours").val('');
            }
        });

        // SUBMIT 
        $("#formulaireSolde").submit(function() {
            var nbr_jours = parseFloat($("#nbr_jours").val());
            var type = $("input[name='Udemande']:checked").val();
            var motif = $("#motif").val();
            var annee = $("#annee").val();
            var date_du = $("#date_du").val();
            var date_au = $("#date_au").val();
            var id_personel = $("#id_personel").val();

            if (!type) {
                messageBox("Veuillez choisir le type", 'images/err.png', 'err');
                return false;
            }
            if (isNaN(nbr_jours) || nbr_jours <= 0) {
                messageBox("Nombre de jours invalide", 'images/err.png', 'err');
                return false;
            }

            if (type === 'RECUPERATION') {
                if (!date_du || !date_au || !motif) {
                    messageBox("Veuillez remplir toutes les informations pour la récupération", 'images/err.png', 'err');
                    return false;
                }
            }

            // AJAX pour ajout ou mise à jour
            $.post("ajax/personel.ajax.php", {
                action: 'ajout_ou_update_solde',
                id_personel: id_personel,
                type: type,
                annee: annee,
                nbr_jours: nbr_jours,
                date_du: date_du,
                date_au: date_au,
                motif: motif
            }, function(data) {
                if (data.erreur) {
                    messageBox(data.erreur, 'images/err.png', 'err');
                } else {
                    messageBox(data.message, 'images/valide.png', 'information');
                    $("#nbr_jours, #date_du, #date_au").val('');
                    $("#annee").val('');
                    $(".ui-dialog-content").dialog("close");
                    chercher(1, "");
                }
            }, "json");

            return false;
        });


    });
</script>