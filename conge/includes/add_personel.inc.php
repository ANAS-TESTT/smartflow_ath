<?php
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//=========================
extract($_GET);
if (isset($idModif)) {
    $query_modif = mysql_query("SELECT u.*
								FROM utilisateur u
								WHERE u.id=" . $idModif);
    if ($user = mysql_fetch_object($query_modif)) {
        $rnom = $user->nom;
        $ridDepartement = $user->idDepartement;
        $rcin = $user->cin;
        $rdateNaissance = $user->dateNaissance;
        $rdateEmbauche = $user->dateEmbauche;
        $rcnss = $user->cnss;
        $remail = $user->email;
        $rfonction = $user->fonction;
        $rville = $user->ville;
        $rRIB = $user->RIB;
        $rmatricule = $user->matricule;
        $rgsm = $user->gsm;
        $ridSociete = $user->idSociete;
        $rcategorieP = $user->idCategoriePersonnel;
        $rresponsable = $user->resp;
        $rdateNaissance = $user->dateNaissance;
        $rdateEmbauche  = $user->dateEmbauche;
        $rgsm           = $user->gsm;
        $rmatricule     = $user->matricule;
        $radresse       = $user->adresse;
        $ridProfile     = $user->profile;
    }
}
?>
<form name="formulaire" id="formulaire" method="post">
    <table width="100%">

        <!-- MATRICULE +NOM   -->
        <tr>
            <th scope="row">Matricule :</th>
            <td>
                <input name="rmatricule" type="text" id="rmatricule" value="<?= @$rmatricule; ?>" style="width:98%" required>
            </td>
            <th scope="row" width="21%">Nom complet :
                <input type="hidden" name="idModif" id="idModif" value="<?= @$idModif; ?>">
            </th>
            <td width="32%"><label for="nomComplet"></label>
                <input name="rnom" type="text" id="rnom" value="<?= @$rnom; ?>" style="width:98%" required>
            </td>
        </tr>

        <!-- DEPARTEMENT + FONCTION -->
        <tr>
            <th scope="row">Département :</th>
            <td scope="row">
                <select name="ridDepartement" required id="ridDepartement" style="width:58%" required>
                    <option value=""> :: Choisir :: </option>
                    <?php
                    $query_dep = mysql_query("SELECT p.*
									FROM departement p
									ORDER BY designation
									");

                    while ($departement = mysql_fetch_object($query_dep)) {
                        if ($departement->id == $ridDepartement) $sel = 'SELECTED';
                        else $sel = '';
                    ?>
                        <option value="<?= $departement->id; ?>" <?= $sel; ?>>
                            <?= $departement->designation; ?>
                        </option>
                    <?php
                    }
                    ?>
                </select>
            </td>
            <th>
                Fonction
            </th>
            <td>
                <input name="rfonction" type="text" id="rfonction" value="<?= @$rfonction; ?>" style="width:98%" required>
            </td>

        </tr>

        <!-- profile  + categorie personel  -->
        <tr>
            <th scope="row">Catégorie personnel :</th>
            <td>
                <select name="rcategorieP" id="rcategorieP" style="width:98%" required>
                    <option value=""> :: Choisir :: </option>
                    <?php
                    $rs_cat_personnel = mysql_query("SELECT * FROM categorie_personnel");
                    while ($cat = mysql_fetch_object($rs_cat_personnel)) {
                        $sel = ($rcategorieP == $cat->id) ? 'selected' : '';
                    ?>
                        <option value="<?= $cat->id ?>" <?= $sel ?>><?= $cat->designation ?></option>

                    <?php } ?>
                </select>
            </td>
            <th scope="row">Profil :</th>
            <td>
                <select name="ridProfile" id="ridProfile" style="width:98%" required>
                    <option value=""> :: Choisir :: </option>
                    <?php
                    $rs_profile = mysql_query("SELECT * FROM profile");
                    while ($p = mysql_fetch_object($rs_profile)) {
                        // Utiliser $ridProfile qui contient l'id actuel de l'utilisateur
                        $sel = ($ridProfile == $p->id) ? 'selected' : '';
                        echo '<option value="' . $p->id . '" ' . $sel . '>' . $p->nomProfile . '</option>';
                    }
                    ?>
                </select>

            </td>

        </tr>

        <!-- CIN + SOCIETE  -->
        <tr>
            <th scope="row">Societé : <span style="display:none"><?= @$Ucode_signature; ?></span></th>
            <td>
                <select name="ridSociete" id="ridSociete" style="width:98%" required>
                    <option value=""> :: Choisir :: </option>
                    <?php
                    $query_dne = mysql_query("SELECT d.*
									FROM societe d
									");
                    while ($dne = mysql_fetch_object($query_dne)) {
                        if ($dne->id == $ridSociete) $sel = 'SELECTED';
                        else $sel = '';
                    ?>
                        <option value="<?= $dne->id; ?>" <?= $sel; ?>><?= $dne->RS; ?></option>
                    <?php
                    }
                    ?>
                </select>
            </td>
            <th scope="row" width="21%">CIN :</th>
            <td width="32%"><label for="commentaire"></label>
                <input name="rcin" type="text" id="rcin" value="<?= @$rcin; ?>" style="width:98%" required>
            </td>
        </tr>

        <!-- date naissance + date embauche -->
        <tr>
            <th scope="row">Date naissance :</th>
            <td>
                <input name="rdateNaissance" type="date" id="rdateNaissance" value="<?= @$rdateNaissance; ?>" style="width:98%" required>
            </td>
            <th scope="row">Date embauche :</th>
            <td>
                <input name="rdateEmbauche" type="date" id="rdateEmbauche" value="<?= @$rdateEmbauche; ?>" style="width:98%" required>
            </td>
        </tr>

        <!-- RIB + cnss -->
        <tr>
            <th scope="row">RIB :</th>
            <td>
                <input name="rRIB" type="text" id="rRIB" value="<?= @$rRIB; ?>" style="width:98%" pattern="[0-9]+">
            </td>
            <th scope="row">CNSS :</th>
            <td>
                <input name="rcnss" type="text" id="rcnss" value="<?= @$rcnss; ?>" style="width:98%">
            </td>
        </tr>

        <!-- TELEPHONE  + EMAIL -->
        <tr>
            <th scope="row">Téléphone :</th>
            <td>
                <input name="rgsm" type="text" id="rgsm" value="<?= @$rgsm; ?>" style="width:98%">
            </td>
            <th width="18%" scope="row">E-mail :</th>
            <td width="29%"><input name="remail" type="text" id="remail" value="<?= @$remail; ?>" style="width:98%"></td>
        </tr>

        <!-- Adresse -->
        <tr>
            <th scope="row" style="vertical-align:top;">Adresse :</th>
            <td colspan="3">
                <textarea name="radresse" id="radresse" style="width:100%; height:80px; resize:vertical;"><?= @$radresse; ?></textarea>
            </td>
        </tr>

        <!-- Checkbox Responsable stylisée -->
        <tr>
            <td colspan="4" style="padding-top:20px;">
                <label class="switch">
                    <input type="checkbox" name="resp" id="resp" <?= (isset($idModif) && !empty($rresponsable) ? 'checked' : '') ?>>
                    <span class="slider round"></span>
                </label>
                <span style="margin-left:10px; font-weight:bold;">Responsable</span>
            </td>
        </tr>

        <!-- Bouton Enregistrer centré -->
        <tr>
            <td colspan="4" style="text-align:center; padding-top:20px;">
                <input type="submit" name="enregistrer" class="btn btn-default" id="enregistrer" value="Enregistrer" style="float:right">
            </td>
        </tr>


    </table>
</form>

<!-- partie lise congé personnel -->
<?php if (isset($idModif) && $idModif != ''): ?>
    <h3 style="text-align:center; font-family:Arial, sans-serif; color:#333; margin-bottom:20px;">
        Congé annuel / récupération pour <span style="color:#007BFF;"><?= htmlspecialchars($rnom, ENT_QUOTES, 'UTF-8') ?></span>
    </h3>

    <table id="solde_conge_list" border="1"
        style="width:100%; border-collapse:collapse; text-align:left; font-family:Arial, sans-serif; margin-bottom:30px;">
        <thead>
            <tr style="background:#f0f0f0; text-align:center; font-weight:bold;">
                <th style="padding:8px;">Année</th>
                <th style="padding:8px;">Type</th>
                <th style="padding:8px;">Nombre de jours</th>
                <th style="padding:8px;">Date du</th>
                <th style="padding:8px;">Date au</th>
                <th style="padding:8px;">Motif</th>
                <th style="border:none; padding:8px;"></th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query_solde = mysql_query("
                SELECT * FROM solde_conge
                WHERE id_personel = " . intval($idModif) . "
                ORDER BY type, annee DESC, date_du DESC
            ");
            while ($solde = mysql_fetch_object($query_solde)):
            ?>
                <tr data-id="<?= $solde->id ?>" style="border-bottom:1px solid #ddd;">
                    <td class="annee" style="padding:6px;"><?= htmlspecialchars($solde->annee, ENT_QUOTES, 'UTF-8') ?></td>
                    <td style="padding:6px;"><?= htmlspecialchars($solde->type, ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="nbr_jours" style="padding:6px;"><?= htmlspecialchars($solde->nbr_jours, ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="date_du" style="padding:6px;"><?= htmlspecialchars($solde->date_du, ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="date_au" style="padding:6px;"><?= htmlspecialchars($solde->date_au, ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="motif" style="padding:6px;"><?= htmlspecialchars($solde->motif, ENT_QUOTES, 'UTF-8') ?></td>
                    <td style="text-align:center; padding:6px;">
                        <img src="<?= URL_APP ?>images/delete.gif"
                            name="Supprimer"
                            alt="<?= htmlspecialchars($rnom, ENT_QUOTES, 'UTF-8') ?>"
                            title="Supprimer <?= htmlspecialchars($rnom, ENT_QUOTES, 'UTF-8') ?>"
                            class="btn_suppr_solde permission"
                            id="<?= $solde->id ?>"
                            style="cursor:pointer; margin-right:5px;">
                        <img src="<?= URL_APP ?>images/edit.gif"
                            name="Modifier"
                            title="Modifier <?= htmlspecialchars($rnom, ENT_QUOTES, 'UTF-8') ?>"
                            class="btn_modif_solde permission"
                            id="<?= $solde->id ?>"
                            style="cursor:pointer;">
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php endif; ?>



<script language="javascript">
    $(function() {

        $("#formulaire").submit(function() {
            idModif = $("#idModif").val();
            rnom = $("#rnom").val();
            ridDepartement = $("#ridDepartement").val();
            rcin = $("#rcin").val();
            rdateNaissance = $("#rdateNaissance").val();
            rdateEmbauche = $("#rdateEmbauche").val();
            rcnss = $("#rcnss").val();
            remail = $("#remail").val();
            rfonction = $("#rfonction").val();
            rville = $("#rville").val();
            rRIB = $("#rRIB").val();
            rmatricule = $("#rmatricule").val();
            rgsm = $("#rgsm").val();
            ridSociete = $("#ridSociete").val();
            rcategorieP = $("#rcategorieP").val();
            ridProfile = $("#ridProfile").val();
            resp = $("#resp").is(":checked") ? 1 : 0;

            $.post("ajax/personel.ajax.php", {
                    idModif: idModif,
                    rnom: rnom,
                    ridDepartement: ridDepartement,
                    rcin: rcin,
                    rdateNaissance: rdateNaissance,
                    rdateEmbauche: rdateEmbauche,
                    rcnss: rcnss,
                    remail: remail,
                    rfonction: rfonction,
                    rville: rville,
                    rRIB: rRIB,
                    rmatricule: rmatricule,
                    rgsm: rgsm,
                    ridSociete: ridSociete,
                    ridProfile: ridProfile,
                    rcategorieP: rcategorieP,
                    resp: resp,

                },
                function(data) {
                    if ((data.erreur != null && data.erreur != '')) {
                        messageBox(data.erreur, 'images/err.png', 'err');
                    } else {
                        messageBox(data.message, 'images/valide.png', 'information');
                        setTimeout(function() {
                            location.href = 'personel.php?no=31';
                        }, 100);
                        $("form#formulaire [type=text]").val('');
                        $("form#formulaire input[type=date]").val('');
                        $("form#formulaire [type=hidden]").val('');
                        $("form#formulaire select").val('');
                        $("form#formulaire input[type=checkbox]").removeAttr('checked');
                        $("form#formulaire textarea").val('');
                        // Fermer la page

                        chercher(1, "");
                    }
                }, "json");
            //$(".anim").fadeOut('slow');
            return false;
        });

        // Activer l'édition d'une ligne au clic sur Modifier
        $("#solde_conge_list").on("click", ".btn_modif_solde", function() {
            var tr = $(this).closest("tr");

            // Si déjà en mode édition, on annule
            if (tr.data("editing")) return;

            tr.data("editing", true);

            // Transforme les cellules en inputs
            var annee = tr.find(".annee").text();
            var nbr_jours = tr.find(".nbr_jours").text();
            var date_du = tr.find(".date_du").text();
            var date_au = tr.find(".date_au").text();
            var motif = tr.find(".motif").text();

            // Selon type, activer seulement les champs nécessaires
            var type = tr.find("td:nth-child(2)").text();

            tr.find(".annee").html(type == 'CONGE' ? '<input type="number" value="' + annee + '" style="width:60px">' : annee);
            tr.find(".nbr_jours").html('<input type="number" value="' + nbr_jours + '" step="0.5" style="width:60px">');
            tr.find(".date_du").html(type == 'RECUPERATION' ? '<input type="date" value="' + date_du + '">' : date_du);
            tr.find(".date_au").html(type == 'RECUPERATION' ? '<input type="date" value="' + date_au + '">' : date_au);
            tr.find(".motif").html( type == 'RECUPERATION' ? '<input type="text" value="' + motif + '" style="width:100%">': motif);

            // Change le bouton Modifier en Sauvegarder
            var btn_modif = tr.find(".btn_modif_solde");
            btn_modif.attr("src", "<?= URL_APP ?>images/accrv.png");
            btn_modif.attr("title", "Enregistrer");
            btn_modif.removeClass("btn_modif_solde").addClass("btn_save_solde");
        });

        // Sauvegarder la ligne modifiée
        $("#solde_conge_list").on("click", ".btn_save_solde", function() {
            var tr = $(this).closest("tr");
            var id = tr.data("id");

            var annee = tr.find("td:nth-child(1) input").val();
            var nbr_jours = tr.find("td:nth-child(3) input").val();
            var date_du = tr.find("td:nth-child(4) input").val();
            var date_au = tr.find("td:nth-child(5) input").val();
            var motif = tr.find("td:nth-child(6) input").val();

            $.post("ajax/personel.ajax.php", {
                action: 'modif_solde',
                id: id,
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

                    // Remet la ligne en mode texte
                    tr.find(".annee").text(annee);
                    tr.find(".nbr_jours").text(nbr_jours);
                    tr.find(".date_du").text(date_du);
                    tr.find(".date_au").text(date_au);
                    tr.find(".motif").text(motif);

                    tr.find(".btn_save_solde")
                        .attr("src", "<?= URL_APP ?>images/edit.gif")
                        .attr("title", "Modifier <?= $rnom ?>")
                        .removeClass("btn_save_solde").addClass("btn_modif_solde");

                    tr.data("editing", false);
                }
            }, "json");
        });

        // Supprimer ligne
        $("#solde_conge_list").on("click", ".btn_suppr_solde", function() {
            if (!confirm("Voulez-vous vraiment supprimer ce solde ?")) return;

            var tr = $(this).closest("tr");
            var id = tr.data("id");

            $.post("ajax/personel.ajax.php", {
                action: 'suppr_solde',
                id: id
            }, function(data) {
                if (data.erreur) {
                    messageBox(data.erreur, 'images/err.png', 'err');
                } else {
                    messageBox(data.message, 'images/valide.png', 'information');
                    tr.remove();
                }
            }, "json");
        });
    });
</script>