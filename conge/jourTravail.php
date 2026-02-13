<?php

include('../includes/session.inc.php');
include('../includes/config.var.php');
include('../includes/config.inc.php');
//==============Permission sur la page
require_once('../includes/permission.class.inc.php');
require_once('../includes/permission.inc.php');
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>:: ::|| SmartFlow : Jours de Travail || :: :: </title>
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
        $(function() {

            // Initial
            chercher(1, '');
            $('select').select2({
                scrollAfterSelect: true
            });

            $("#lesdonnees").on("change", ".travail_matin, .travail_aprem", function() {
                var id = $(this).data("id");
                var tr = $(this).closest("tr");

                var matin = tr.find(".travail_matin").is(":checked") ? 'oui' : 'non';
                var aprem = tr.find(".travail_aprem").is(":checked") ? 'oui' : 'non';

                console.log("ID=" + id + " matin=" + matin + " aprem=" + aprem); // debug

                $.post("ajax/jourTravail.ajax.php", {
                    id: id,
                    travail_matin: matin,
                    travail_aprem: aprem
                }, function(data) {
                    if (data.erreur) {
                        alert("Erreur : " + data.erreur);
                    } else {
                        console.log("Jour ID=" + id + " mis à jour avec succès");
                    }
                }, "json");
            });

        });

        function chercher(page, tri) {
            loadingTable(10, 'Chargement...', '../images/ajax.loader.gif', '#lesdonnees');

            $.post("ajax/jourTravail_list.ajax.php", {
                page: page,
                Tri: tri
            }, function(data) {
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

        <div id="corp">
            <div id="letitre">
                <div id="title">
                    <?= titrePage($_GET['no']); ?> [ <span id="nbreEnr"></span> ]
                </div>
            </div>

            <form name="search" id="search" method="post">
                <table width="100%" id="liste" cellspacing="0">

                    <!-- EN-TÊTE -->
                    <tr>
                        <th>Jour</th>
                        <th>Matin</th>
                        <th>Après-midi</th>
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