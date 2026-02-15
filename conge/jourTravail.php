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

    <style>
        /* Table text size adjustment */
        #liste tr td {
            font-size: 16px !important;
            font-weight: 600 !important; /* Semi-bold text */
            color: #1f2937 !important; /* Darker grey */
            vertical-align: middle !important;
            height: 60px; /* Taller rows for better visibility */
            border-bottom: 1px solid #d1d5db !important; /* More visible border */
            text-align: left !important;
            padding-left: 30px !important;
        }

        /* Row hover effect */
        #liste tbody tr:hover {
            background-color: #f3f4f6;
            transition: background-color 0.2s ease;
        }
        
        /* Table header alignment */
        #liste th {
            text-align: left !important;
            font-weight: 800 !important; /* Extra bold headers */
            font-size: 14px !important;
            text-transform: uppercase;
            color: #374151;
            background-color: #f9fafb;
            vertical-align: middle !important;
            padding-left: 30px !important;
            height: 50px;
            border-bottom: 2px solid #e5e7eb;
        }

        /* First column (Jour) - rules now merged above but keeping for specificity if needed */
        #liste th:first-child {
            /* styles merged into #liste th */
        }
        
        /* Capitalize days */
        .jour {
            text-transform: capitalize;
            font-weight: 700 !important; /* Bold day names */
            color: #111827 !important; /* Nearly black for emphasis */
            font-size: 17px !important; /* Slightly larger */
            /* padding-left handled by generic td rule */
        }

        /* Pagination Controls Modernization */
        tfoot td {
            padding: 1rem !important;
            background-color: #f9fafb !important;
            border-top: 1px solid #cbd5e1 !important;
        }

        .pg {
            cursor: pointer;
            padding: 6px 12px;
            margin: 0 2px;
            background: #ffffff;
            border: 1px solid #d1d5db !important;
            border-radius: 6px !important;
            transition: all 0.2s;
            vertical-align: middle;
            opacity: 0.8;
            width: auto !important; /* Override default image width */
            height: 32px !important; /* Fixed height for consistency */
        }

        .pg:hover {
            background: #f3f4f6 !important;
            border-color: #9ca3af !important;
            opacity: 1;
            transform: translateY(-1px);
        }

        #pages {
            height: 32px !important;
            border: 1px solid #d1d5db !important;
            border-radius: 6px !important;
            padding: 0 8px;
            margin: 0 8px;
            vertical-align: middle;
            font-size: 14px;
            color: #374151;
        }

        /* The switch - the box around the slider */
        .switch {
            position: relative;
            display: inline-block;
            width: 40px;
            height: 22px;
            margin: 0; /* Left aligned */
            vertical-align: middle;
        }

        /* Hide default HTML checkbox */
        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        /* The slider */
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #e5e7eb;
            -webkit-transition: .4s;
            transition: .4s;
            border: 1px solid #9ca3af; /* Darker border */
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 16px; /* Reduced from 18px */
            width: 16px; /* Reduced from 18px */
            left: 2px;
            bottom: 2px;
            background-color: white;
            -webkit-transition: .4s;
            transition: .4s;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        input:checked+.slider {
            background-color: #1A56DB;
            /* Corporate Blue */
            border-color: #1A56DB;
        }

        input:focus+.slider {
            box-shadow: 0 0 1px #1A56DB;
        }

        input:checked+.slider:before {
            -webkit-transform: translateX(18px); /* Adjusted for new width */
            -ms-transform: translateX(18px);
            transform: translateX(18px);
        }

        /* Rounded sliders */
        .slider.round {
            border-radius: 34px;
        }

        .slider.round:before {
            border-radius: 50%;
        }

        /* Hover effect */
        .switch:hover .slider {
            background-color: #d1d5db;
        }
        
        .switch:hover input:checked + .slider {
            background-color: #1E40AF;
        }
    </style>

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
                        messageBox("Erreur : " + data.erreur, "<?= URL_APP ?>images/err.png", "err");
                    } else {
                        messageBox("Mise à jour effectuée avec succès", "<?= URL_APP ?>images/valide.png", "information");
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
                        <th width="40%">Jour</th>
                        <th width="30%">Matin</th>
                        <th width="30%">Après-midi</th>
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