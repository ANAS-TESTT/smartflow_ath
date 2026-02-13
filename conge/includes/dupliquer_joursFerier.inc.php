<?php
include('../../includes/config.var.php');
include('../../includes/config.inc.php');

$anneeSource = date('Y');
$annee1 = $anneeSource + 1;
$annee2 = $anneeSource + 2;
$annee3 = $anneeSource + 3;
?>

<style>
    .dupli-card {
        background: #ffffff;
        border-radius: 8px;
        padding: 12px 15px;
        font-size: 13px;
    }

    .dupli-title {
        font-weight: 600;
        margin-bottom: 10px;
        font-size: 14px;
    }

    .dupli-line {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 8px;
        border-radius: 5px;
        transition: background .2s;
    }

    .dupli-line:hover {
        background: #f5f7fa;
    }

    .dupli-line.disabled {
        opacity: .5;
    }

    .dupli-year {
        font-weight: bold;
        min-width: 48px;
    }

    .dupli-select {
        flex: 1;
    }

    .dupli-select select {
        height: 28px;
        font-size: 12px;
    }

    .dupli-status {
        font-size: 11px;
    }

    .dupli-footer {
        text-align: right;
        margin-top: 10px;
    }
</style>

<form id="form_dupliquer_jourferier">

    <div class="dupli-card">

        <div class="dupli-title">
            Duplication depuis <?= $anneeSource ?>
        </div>

        <!-- Conteneur des lignes dynamiques -->
        <div id="annees_container">

            <!-- Année +1 -->
            <div class="dupli-line" data-annee="<?= $annee1 ?>" id="row<?= $annee1 ?>">
                <input type="checkbox" name="annees[]" value="<?= $annee1 ?>" id="chk<?= $annee1 ?>">
                <span class="dupli-year"><?= $annee1 ?></span>
                <div class="dupli-select">
                    <select id="type<?= $annee1 ?>" class="form-control">
                        <option value="ALL">Tous</option>
                        <option value="national">Nationaux</option>
                        <option value="religieux">Religieux</option>
                    </select>
                </div>
                <span class="dupli-status" id="etat<?= $annee1 ?>"></span>
            </div>

            <!-- Année +2 -->
            <div class="dupli-line" data-annee="<?= $annee2 ?>" id="row<?= $annee2 ?>">
                <input type="checkbox" name="annees[]" value="<?= $annee2 ?>" id="chk<?= $annee2 ?>">
                <span class="dupli-year"><?= $annee2 ?></span>
                <div class="dupli-select">
                    <select id="type<?= $annee2 ?>" class="form-control">
                        <option value="ALL">Tous</option>
                        <option value="national">Nationaux</option>
                        <option value="religieux">Religieux</option>
                    </select>
                </div>
                <span class="dupli-status" id="etat<?= $annee2 ?>"></span>
            </div>

            <!-- Année +3 -->
            <div class="dupli-line" data-annee="<?= $annee3 ?>" id="row<?= $annee3 ?>">
                <input type="checkbox" name="annees[]" value="<?= $annee3 ?>" id="chk<?= $annee3 ?>">
                <span class="dupli-year"><?= $annee3 ?></span>
                <div class="dupli-select">
                    <select id="type<?= $annee3 ?>" class="form-control">
                        <option value="ALL">Tous</option>
                        <option value="national">Nationaux</option>
                        <option value="religieux">Religieux</option>
                    </select>
                </div>
                <span class="dupli-status" id="etat<?= $annee3 ?>"></span>
            </div>

        </div> <!-- /#annees_container -->

        <!-- Bouton Ajouter année suivante -->
        <div class="dupli-footer" style="margin-bottom:8px;">
            <button type="button" id="ajouter_annee" class="btn btn-sm btn-secondary">
                Ajouter année suivante
            </button>
        </div>

        <div class="dupli-footer">
            <button type="submit" class="btn btn-sm btn-primary">
                Dupliquer
            </button>
        </div>

    </div>

</form>

<script>
    $(function() {
        var anneeSource = <?= date('Y') ?>;

        // Vérifie si une ligne peut être dupliquée
        function verifierLigneParType(annee) {
            var type = $("#type" + annee).val();
            var chk = $("#chk" + annee);

            $.post("ajax/jourFerier_checkDuplication.ajax.php", {
                annee_source: anneeSource,
                annee_cible: annee,
                type: type
            }, function(data) {
                var disable = false;
                var message = "";

                if (type === "national" && data.manquants_national === 0) {
                    disable = true;
                    message = "Nationaux déjà copiés";
                } else if (type === "religieux" && data.manquants_religieux === 0) {
                    disable = true;
                    message = "Religieux déjà copiés";
                } else if (type === "ALL" && data.manquants_total === 0) {
                    disable = true;
                    message = "Tous déjà copiés";
                }

                if (disable) {
                    chk.prop("disabled", true)
                        .closest(".dupli-line").addClass("disabled");
                    $("#etat" + annee).text(message).css("color", "green");
                } else {
                    chk.prop("disabled", false)
                        .closest(".dupli-line").removeClass("disabled");
                    $("#etat" + annee).text("");
                }

            }, "json");
        }

        // Vérification initiale pour toutes les lignes
        $("input[name='annees[]']").each(function() {
            var annee = $(this).val();
            verifierLigneParType(annee);
        });

        // Au changement du select type
        $(document).on("change", "select[id^='type']", function() {
            var annee = $(this).attr("id").replace("type", "");
            verifierLigneParType(annee);
        });

        // Calcul de la dernière année existante
        function getDerniereAnnee() {
            var last = 0;
            $("#annees_container .dupli-line").each(function() {
                var a = parseInt($(this).data("annee"));
                if (a > last) last = a;
            });
            return last;
        }

        // Ajouter année suivante
        $("#ajouter_annee").click(function() {
            var derniereAnnee = getDerniereAnnee();
            var nouvelleAnnee = derniereAnnee + 1;

            var nouvelleLigne = `
            <div class="dupli-line" data-annee="${nouvelleAnnee}" id="row${nouvelleAnnee}">
                <input type="checkbox" name="annees[]" value="${nouvelleAnnee}" id="chk${nouvelleAnnee}">
                <span class="dupli-year">${nouvelleAnnee}</span>
                <div class="dupli-select">
                    <select id="type${nouvelleAnnee}" class="form-control">
                        <option value="ALL">Tous</option>
                        <option value="national">Nationaux</option>
                        <option value="religieux">Religieux</option>
                    </select>
                </div>
                <span class="dupli-status" id="etat${nouvelleAnnee}"></span>
            </div>
        `;

            $("#annees_container").append(nouvelleLigne);

            // Vérification immédiate
            verifierLigneParType(nouvelleAnnee);
        });

        // Soumission du formulaire
        $("#form_dupliquer_jourferier").submit(function() {
            var donnees = [];
            $("input[name='annees[]']:checked").each(function() {
                var annee = $(this).val();
                var type = $("#type" + annee).val();
                if (!$(this).prop("disabled")) {
                    donnees.push({
                        annee: annee,
                        type: type
                    });
                }
            });

            if (donnees.length === 0) {
                alert("Veuillez sélectionner au moins une année.");
                return false;
            }

            $.post("ajax/jourFerier_dupliquer.ajax.php", {
                annees: donnees
            }, function(data) {
                if (data.erreur) alert(data.erreur);
                else alert(data.message);
                // Fermer le popup si tu utilises le même système que pour dupliquer
                fermer_pop();
            }, "json");

            return false;
        });

    });
</script>