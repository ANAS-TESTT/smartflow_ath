<?php
//==============Permission sur la page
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
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>:: ::|| SmartFlow : BC || :: :: </title>
    <link rel="shortcut icon" href="<?= URL_APP; ?>images/favicon.png" type="image/ico" />
    <script type="text/javascript" src="../styles/js/jquery-2.1.3.min.js"></script>
    <script type="text/javascript" src="../styles/js/jquery-ui.js"></script>
    <link href="../styles/select/css/select2.min.css" rel="stylesheet" />
    <script src="../styles/select/js/select2.min.js"></script>
    <link rel="stylesheet" href="../styles/css/bootstrap.min.css" type="text/css" />
    <script type="text/javascript" src="../styles/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="../styles/js/jquery.confirm.js"></script>
    <script type="text/javascript" src="../styles/js/gererlapage.js"></script>
    <script type="text/javascript" src="../styles/js/paginnation.js"></script>


    <style>
        #colorLegend {
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 5px;
            background-color: #f9f9f9;
        }

        .color-box {
            width: 20px;
            height: 20px;
            display: inline-block;
            margin-right: 10px;
            vertical-align: middle;
        }
    </style>

    <script type="text/javascript">
        $(function () {
            $("[name=selection]").change(function () {
                $("[name=selection]").parent('label').removeClass('btn-primary').addClass('btn-default');
                $("[name=selection]:checked").parent('label').removeClass('btn-default').addClass('btn-primary');
                chercher('1', '');
            });
            $("input[name=chkTous]").change(function () {
                chercher('1', '');
                return false;
            });
            $("#search").submit(function () {
                chercher('1', '');
                return false;
            });

            $(document).ready(function () {
                var today = new Date();
                var year = today.getFullYear();
                var month = ('0' + (today.getMonth() + 1)).slice(-2);
                $('#moisAnnee').val(year + '-' + month);
                genererColonnesJours(new Date(year, month, 0).getDate(), year, month);
                chercher('1', '');
            });

            $("#rdepartement").on("change", function () {
                chercher('1', '');
            });
            $("#rdepartementN").on("change", function () {
                chercher('1', '');
            });
            $("#rmatricule").on("change", function () {
                chercher('1', '');
            });

            $("#rutilisateur").on("change", function () {
                chercher('1', '');
            });

            $("#liste").on('click', ".Modifier", function () {
                cl = $(this).attr("data-id");
                //width=($(window).width() < 750)?'100%':'65%'; var $_GET = getQueryParams(document.location.search);
                pageEdit = document.location.origin + document.location.pathname + '?nop=98&no=18&ajout=&id=' + cl + '&modif=oui';
                //pageEdit="gestion/includes/add_commande.inc.php?idModif="+cl;
                document.location.href = pageEdit;
            });


            $("#moisAnnee").on("change", function () {
                var moisAnnee = $(this).val();
                if (moisAnnee) {
                    var parts = moisAnnee.split("-");
                    var year = parseInt(parts[0], 10);
                    var month = parseInt(parts[1], 10);
                    genererColonnesJours(year, month);
                    chercher('1', '');
                    chargerJoursFeries(year);
                }
            });

            function chargerJoursFeries(annee) {
                $.post("includes/popup_calendrier.inc.php", {
                    annee: annee
                }, function (data) {
                    $("#popup .popup-content").html(data);
                });
            }

            $("#popup").click(function () {
                width = ($(window).width() < 750) ? '100%' : '40%';
                afficher_pop('Jours Fériers', "includes/popup_calendrier.inc.php", 'page', width);
            });
        });


        function genererColonnesJours(year, month) {
            var daysInMonth = new Date(year, month, 0).getDate();
            $("#pied_table").attr("colspan", (daysInMonth + 1)).css('width', '96%');
            var tableHeader = '';
            $(".dayTH").remove();
            for (var i = 1; i <= daysInMonth; i++) {
                var day = (i < 10 ? '0' : '') + i;
                tableHeader += '<th style="width: 2px;" class="dayTH">' + day + "</th>";

            }

            $("#liste thead th#matricule").after(tableHeader);
            $("#lesdonnees").empty();
        }


        function chercher(page, tri) {
            nbreResultats = $("#nbreResultats").val();
            rmatricule = $("#rmatricule").val();
            rutilisateur = $("#rutilisateur").val();
            rdepartement = $("#rdepartement").val();
            rdepartementN = $("#rdepartementN").val();
            rselection = $("input[name='selection']:checked").val();
            rdate = $('#moisAnnee').val();
            date = rdate.split('-');
            sortie = ($("input[name=chkTous]").is(':checked') == true) ? 'Oui' : '';
            console.log(sortie);
            annee = date[0];
            mois = date[1];
            genererColonnesJours(annee, mois);
            nbreCols = $(".dayTH").length;
            loadingTable((nbreCols + 3), 'Patientez svp...', 'images/ajax.loader.gif', "#lesdonnees");
            //return false;
            $.post("ajax/calendrier.list.ajax.php", {
                page: page,
                Tri: tri,
                sortie: sortie,
                nbreResultats: nbreResultats,
                rmatricule: rmatricule,
                rdepartement: rdepartement,
                rdepartementN: rdepartementN,
                rselection: rselection,
                annee: annee,
                mois: mois,
                rutilisateur: rutilisateur
            },
                function (data) {
                    if (data.erreur != null && data.erreur != '') {
                        msgbox('danger', 'Erreur!', data.erreur);
                    } else {
                        if (data.nbrePages != null && data.nbrePages != '') {
                            pagination(data.nbrePages, data.pageCourante);
                            $("#pages").empty().append(data.lespages).hide().fadeIn('slow');
                        }
                        $("#nbreEnr").empty().append(data.nbreEnre).hide().fadeIn('slow');
                        $("#lesdonnees").empty().append(data.lignes).hide().fadeIn('slow');
                        $("#pages").empty().append(data.lespages).hide().fadeIn('slow');
                    }

                }, "json");

        }

        function modifProfile(id) {
            width = ($(window).width() < 750) ? '100%' : '40%';
            afficher_pop('Modifier Projet', "test/includes/add_projet.inc.php?idModif=" + id, 'page', width,
                '<button type="submit" class="btn btn-primary Valider" form="formulaire">Enregistrer</button>&nbsp;');
        }
    </script>

    <link href="../styles/select/css/select2.min.css" rel="stylesheet" />
    <script src="../styles/select/js/select2.min.js"></script>
</head>

<body>
    <div id="conteneur">
        <div id="header">
            <?php
            include('../includes/head.inc.php');
            ?>
        </div>
        <?php
        include_once('../includes/entete.php');
        ?>

        <div class="row">
            <div class="col-xs-12">
                <section class="panel">
                    <div class="panel-body">
                        <div class="row pb-md">
                            <div class="col-sm-3">
                                <input type="month" id="moisAnnee" class="form-control"
                                    style="width: 50%;display: inline">
                                <label style="width: 48%;display: inline;user-select: none"
                                    class="ml-md control-label"><input type="checkbox" name="chkTous"> Afficher le
                                    personnel sorti</label>
                            </div>
                            <div class="col-sm-2">
                                <select id="rdepartement" class="form-control envoyer" form="search">
                                    <option value=""> Tous les départements</option>
                                    <?php

                                    $query_profile = mysql_query("SELECT d.*
                                FROM departement d
                                ORDER BY designation");

                                    while ($profile = mysql_fetch_object($query_profile)) {
                                        ?>
                                        <option value="<?= $profile->id; ?>"
                                            style="color:#000000 ;background-color:<?= $profile->couleur; ?>">
                                            <?= $profile->designation ?>
                                        </option>
                                        <?php
                                    }
                                    ?>
                                </select>

                            </div>
                            <div class="col-sm-2 text-center">
                                <div class="btn-group">
                                    <label type="button" class="btn btn-default">
                                        <input type="radio" name="selection" value="tous" style="display: none">
                                        Tous
                                    </label>
                                    <label type="button" class="btn btn-primary">Responsable
                                        <input type="radio" name="selection" value="responsable" style="display: none"
                                            checked>
                                    </label>
                                </div>
                            </div>
                            <div class="col-sm-5">
                                <div class="row">
                                    <div class="col-sm-3">
                                        <div class="color-box text-center" style="background-color: #eafa7f;"
                                            data-info="holiday">JF</div> <a id="popup">Jours fériés</a>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="color-box text-center" style="background-color: #D3D3D3;">D</div>
                                        Dimanche
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="color-box text-center" style="background-color: #FFA500;">CP</div>
                                        Conge
                                        Planifier
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="color-box text-center" style="background-color: #008000;">V</div>
                                        Valider
                                    </div>

                                    <span class="col-sm-1 text-right">
                                        [<span class="mb-md" id="nbreEnr"></span>]
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div id="corp">
                            <div class="table-responsive">
                                <table class="table table-no-more table-bordered table-striped mb-none" id="liste">
                                    <thead>
                                        <th class="trier" id="utilisateur" scope="asc" style="width:12%">Personnel</th>
                                        <th style="width:3%">S-Theorique</th>
                                        <th style="width:3%">S-Réel</th>
                                        <th class="trier" id="departement" scope="asc" style="width:10%">Département
                                        </th>
                                        <th class="trier" id="matricule" scope="asc" style="width:5%">Matricule</th>
                                    </thead>

                                    <tr>
                                        <td data-title="utilisateur">
                                            <input type="text" id="rutilisateur" class="form-control" form="search"
                                                style="width: 100%">
                                        </td>
                                        <td data-title="soldeTher">
                                        </td>
                                        <td data-title="soldeReel">
                                        </td>
                                        <td data-title="departement">
                                            <input type="text" id="rdepartementN" class="form-control" form="search"
                                                style="width: 100%">
                                        </td>
                                        <td data-title="matricule">
                                            <input type="text" id="rmatricule" class="form-control" form="search"
                                                style="width: 100%">
                                        </td>
                                    </tr>
                                    <thead>

                                    </thead>
                                    <tbody id="lesdonnees">
                                        <tr>
                                            <td colspan="5" style="text-align:center;">
                                                <img src="images/grid.task.gif" align="absmiddle"> Aucun profil à
                                                afficher
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="table table-no-more table-bordered table-striped mb-none" id="liste">
                                    <tfoot>
                                        <tr>
                                            <td colspan="12"
                                                style="text-align:center;border-top:1px dotted #000;padding-left:50px;padding-right:50px;">
                                                <img src="../images/buttons/premier.png" id="premier" title="premier"
                                                    name="pg" align="absmiddle" class="pg" />
                                                <img src="../images/buttons/precedent.png" id="precedent"
                                                    title="precedent" name="pg" align="absmiddle" class="pg" />
                                                <select name="pges" id="pages"
                                                    style="border:1px #09C solid;width:45px"></select>
                                                <img src="../images/buttons/suivant.png" id="suivant" title="suivant"
                                                    name="pg" align="absmiddle" class="pg" />
                                                <img src="../images/buttons/dernier.png" id="dernier" title="dernier"
                                                    name="pg" align="absmiddle" class="pg" />
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</body>

</html>