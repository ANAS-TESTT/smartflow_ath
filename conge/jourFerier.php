<?php

include('../includes/session.inc.php');
include('../includes/config.var.php');
include('../includes/config.inc.php');
//==============Permission sur la page
require_once('../includes/permission.class.inc.php');
require_once('../includes/permission.inc.php');

$anneeCourante = date('Y');

$annees = [];
for ($i = $anneeCourante - 2; $i <= $anneeCourante + 2; $i++) {
    $annees[] = $i;
}

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>

<head>
    <meta charset="UTF-8">

    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>:: ::|| SmartFlow : Jours Fériés || :: :: </title>
    <link rel="shortcut icon" href="<?= URL_APP; ?>images/favicon.png" type="image/ico" />
    <script src="../styles/js/jquery-2.1.3.min.js"></script>
    <script src="../styles/js/jquery-ui.js"></script>
    <link href="../styles/select/css/select2.min.css" rel="stylesheet" />
    <script src="../styles/select/js/select2.min.js"></script>
    <link rel="stylesheet" href="../styles/css/bootstrap.min.css" />
    <script src="../styles/js/bootstrap.min.js"></script>
    <script src="../styles/js/jquery.confirm.js"></script>
    <script src="../styles/js/gererlapage.js"></script>
    <script src="../styles/js/paginnation.js"></script>

    <script type="text/javascript">
        $(function () {

            // Initial
            chercher(1, '');
            $('select').select2({
                scrollAfterSelect: true
            });

            // Recherche
            // Filtre automatique
            $("#rdate").on("change", function () {
                chercher(1, '');
            });

            $("#rmotif").on("keyup", function () {
                chercher(1, '');
            });

            $("#rtype").on("change", function () {
                chercher(1, '');
            }); 


            // Ajouter
            $("#ajout").click(function () {
                afficher_pop('Ajout jour férié', "includes/add_jourFerier.inc.php", 'page');
            });

            // Dupliquer
            $("#dupliquer").click(function () {
                afficher_pop('Dupliquer les jours fériers', "includes/dupliquer_joursFerier.inc.php", 'page');
            });

            // Modifier
            $("#lesdonnees").on("click", "[name=Modifier]", function () {
                afficher_pop('MODIFICATION JOUR FÉRIÉ', "includes/add_jourFerier.inc.php?idModif=" + this.id, 'page');
            });

            // Supprimer
            $("#lesdonnees").on("click", "[name=Supprimer]", function () {
                var id = this.id;
                $.confirm({
                    text: '<strong style="color:red;">Attention</strong><br>Voulez-vous vraiment supprimer ce jour férié ?',
                    confirm: function () {
                        $.post("ajax/jourFerier.ajax.php", {
                            idSupp: id
                        }, function (data) {
                            if (data.erreur) {
                                messageBox(data.erreur, 'images/err.png', 'err');
                            } else {
                                messageBox(data.message, 'images/valide.png', 'information');
                                chercher(1, '');
                            }
                        }, "json");
                    }
                });
            });

            $('#annee').select2({
                tags: true, // Permet d'écrire une année non listée
                placeholder: "Choisir ou écrire une année",
                allowClear: true
            });

            // Filtre automatique à chaque changement
            $('#annee').on('change', function () {
                chercher(1, ''); // Appel de ta fonction AJAX
            });


        });


        function chercher(page, tri) {
            var rdate = $("#rdate").val();
            var rmotif = $("#rmotif").val();
            var rtype = $("#rtype").val();
            var annee = $("#annee").val();

            loadingTable(10, 'Chargement...', '../images/ajax.loader.gif', '#lesdonnees');

            $.post("ajax/jourFerier_list.ajax.php", {
                page: page,
                Tri: tri,
                rdate: rdate,
                rmotif: rmotif,
                rtype: rtype,
                annee: annee
            }, function (data) {
                if (data.erreur) {
                    $("#lesdonnees").html('<tr><td colspan="3" style="text-align:center;color:red;">' + data.erreur + '</td></tr>');
                } else {
                    $("#lesdonnees").html(data.lignes);
                    $("#pages").html(data.lespages);
                    $("#nbreEnr").html(data.nbreEnre);
                }
            }, "json");
        }
    </script>
</head>

<body>
    <div id="conteneur">
        <div id="header">
            <?php include('../includes/head.inc.php'); ?>
        </div>
        <?php include_once('../includes/entete.php'); ?>

        <!-- POP UP -->
        <div id='box-background'>
            <div id='box-display'>
                <div id="box-titre">
                    <span id="titre-box"></span>
                    <div id='box-button-close'>
                        <img src="<?= URL_APP ?>images/fermer.png">
                    </div>
                </div>
                <div id="pop-contenu"></div>
            </div>
        </div>

        <div id="corp">
            <div id="letitre">
                <div id="title">
                    <?= titrePage($_GET['no']); ?>
                </div>

                <div style="display: flex; align-items: center; gap: 10px; margin-left: auto;">
                    <div style="display: flex; align-items: center; gap: 5px;">
                        <span style="display: inline-flex; align-items: center; height: 100%;">Année :</span>
                        <select id="annee" style="width:120px; height: 32px; vertical-align: middle;">
                            <?php foreach ($annees as $a): ?>
                                <option value="<?= $a ?>" <?= $a == $anneeCourante ? 'selected' : '' ?>>
                                    <?= $a ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div id="ajout" class="button" style="margin: 0; display: inline-flex; align-items: center; height: 32px;">
                        <img src="<?= URL_APP; ?>images/add.png" align="absmiddle" style="margin-right:5px"> Nouveau
                    </div>
                    <div id="dupliquer" class="button" style="margin: 0; display: inline-flex; align-items: center; height: 32px;">
                        <img src="<?= URL_APP; ?>images/dupliqur.png" align="absmiddle" style="margin-right:5px"> Dupliquer
                    </div>
                </div>
            </div>

            <form name="search" id="search" method="post">
                <table width="100%" id="liste" cellspacing="0">

                    <!-- EN-TÊTE -->
                    <tr>
                        <th class="trier" id="date" scope="ASC">Date</th>
                        <th class="trier" id="motif" scope="ASC">Motif</th>
                        <th class="trier" id="type" scope="ASC">Type</th>
                        <th>&nbsp;</th>
                    </tr>

                    <!-- FILTRES -->
                    <tr>
                        <td><input type="date" id="rdate" style="width:100%"></td>
                        <td><input type="text" id="rmotif" style="width:100%"></td>
                        <td>
                            <select id="rtype" style="width:100%">
                                <option value="">-- Tous --</option>
                                <option value="national">National</option>
                                <option value="religieux">Religieux</option>
                            </select>
                        </td>

                        <td>&nbsp;</td>
                    </tr>

                    <!-- DONNÉES AJAX -->
                    <tbody id="lesdonnees">
                        <tr>
                            <td colspan="3" style="text-align:center;">
                                <img src="<?= URL_APP ?>images/grid.task.gif" align="absmiddle"> Liste vide
                            </td>
                        </tr>
                    </tbody>

                    <!-- PAGINATION -->
                    <tfoot>
                        <tr>
                            <td colspan="3" style="text-align:center;border-top:1px dotted #000;">
                                <img src="../images/buttons/premier.png" id="premier" class="pg">
                                <img src="../images/buttons/precedent.png" id="precedent" class="pg">
                                <select id="pages" style="width:45px"></select>
                                <img src="../images/buttons/suivant.png" id="suivant" class="pg">
                                <img src="../images/buttons/dernier.png" id="dernier" class="pg">
                            </td>
                        </tr>
                    </tfoot>

                </table>
            </form>
        </div>
    </div>
</body>

</html>