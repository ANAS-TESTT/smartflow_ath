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
    <script type="text/javascript">
        $(function() {
            chercher('1', '');
            $('select').select2({
                scrollAfterSelect: true
            });
            $("#search").submit(function() {
                chercher('1', '');
                return false;
            });
            $(document).on('keyup', "[name=UcodeSignatures]", function(e) {
                if (e.keyCode == 13) {
                    $(".confirm").click();
                }
            });
            $("#liste").on('click', '.Signer_DE', function(e) {
                ids = this.id;
                nDA = $(this).attr('data-da');
                statut = $(this).attr('data-statut');
                msg = "Confirmer vous la signature des DA N° [" + nDA + "] ?<br>" +
                    '<strong style="color:green">Code signature :</strong>  <input type="text" name="UcodeSignatures"/>';
                $.confirm({
                    title: 'Validation DA',
                    text: msg,
                    confirm: function(button) {
                        codeSignature = $("input[name=UcodeSignatures]").val();
                        messageBox('Patientez SVP...', '../images/ajax.loader.gif', 'loading');
                        $.post("ajax/validation.bc.ajax.php", {
                                idModif: ids,
                                validation: statut,
                                codeSignature: codeSignature
                            },
                            function(data) {
                                if ((data.erreur != null && data.erreur != '')) {
                                    messageBox(data.erreur, '../images/err.png', 'err');
                                } else {
                                    messageBox(data.message, '../images/valide.png', 'information');
                                    $("input[name=ValiderDAV]").css('display', 'none');
                                    $('#box-background').stop().fadeOut('medium');
                                    chercher('1', '');
                                }
                            }, "json");

                    }

                });
                setTimeout(function() {
                    $("input[name=UcodeSignatures]").focus();
                }, 500)


            });
            $("#exporterAll").click(function() {

                $.confirm({
                    text: "Exporter la recherche vers XLS?",
                    title: "Confirmation",
                    confirm: function(button) {

                        rnBC = $("#rnBC").val();
                        rdateBC = $("#rdateBC").val();
                        rfrs = $("#rfrs").val();
                        robjet = $("#robjet").val();
                        Rsigner = $("#Rsigner").val();
                        RsignerTG = $("#RsignerTG").val();
                        rtotal_ttc = $("#rtotal_ttc").val();
                        rdated = $("#rdated").val();
                        rdatef = $("#rdatef").val();
                        Rste = $("#Rste").val();
                        attrs = "rnBC=" + rnBC + "&rdateBC=" + rdateBC + "&rfrs=" + rfrs + "&robjet=" + robjet + "&Rsigner=" + Rsigner +
                            "&RsignerTG=" + Rste + "&rtotal_ttc=" + rtotal_ttc + "&rdated=" + rdated + "&rdatef=" + rdatef + "&Rste=" + Rste;
                        document.location.href = "xls/export.xls.php?file=bc.all&" + attrs;
                    }
                });
            });
            $("#exporter").click(function() {

                $.confirm({
                    text: "Exporter la recherche vers XLS?",
                    title: "Confirmer MAJ",
                    confirm: function(button) {

                        rnBC = $("#rnBC").val();
                        rdateBC = $("#rdateBC").val();
                        rfrs = $("#rfrs").val();
                        robjet = $("#robjet").val();
                        Rsigner = $("#Rsigner").val();
                        RsignerTG = $("#RsignerTG").val();
                        rtotal_ttc = $("#rtotal_ttc").val();
                        rdated = $("#rdated").val();
                        rdatef = $("#rdatef").val();
                        Rste = $("#Rste").val();
                        RchoixDate = $("#RchoixDate").val();
                        attrs = "rnBC=" + rnBC + "&rdateBC=" + rdateBC + "&rfrs=" + rfrs + "&robjet=" + robjet + "&Rsigner=" + Rsigner +
                            "&RsignerTG=" + Rste + "&rtotal_ttc=" + rtotal_ttc + "&rdated=" + rdated + "&rdatef=" + rdatef +
                            "&Rste=" + Rste + "&RchoixDate=" + RchoixDate;
                        document.location.href = "xls/export.xls.php?file=bc&" + attrs;
                    }
                });
            });

            $("#lesdonnees").on('click', "[name=Terminer]", function() {
                id = this.id;
                alt = this.alt;
                $.confirm({
                    text: '<strong style="color:green;">Marquer document comme terminé</strong><br>Confirmez vous pour Doc N° : ' + alt + ' ?',
                    title: "Confirmation",
                    confirm: function(button) {
                        $.post("ajax/bc.ajax.php", {
                                idTerminer: id
                            },
                            function(data) {
                                if (data.erreur != null && data.erreur != "") {
                                    messageBox(data.erreur, '../images/err.png', 'err');
                                } else {
                                    messageBox(data.message, '../images/valide.png', 'information');
                                    page = $("#pages").val();
                                    chercher(page, '');
                                }
                            }, "json");
                    }
                });
            });
            $("#ajout").click(function() {

                afficher_pop('AJOUT PERSONEL', "includes/add_personel.inc.php", 'page');
            });
            // $("#conge").click(function() {

            //     afficher_pop('Demande congé', "includes/demande_conge.inc.php", 'page');
            // });
            $("#lesdonnees").on("click", "[name=Modifier]", function() {
                id = this.id;
                modifPersonel(id);
            });
            $("#lesdonnees").on("click", "[name=Supprimer]", function() {
                id = this.id;
                $.confirm({
                    text: '<strong style="color:red;">Attention</strong><br>Voulez vous vraiment supprimer l\'utilisateur : ' + this.alt + '?',
                    confirm: function(button) {
                        $.post("ajax/personel.ajax.php", {
                                idSupp: id
                            },
                            function(data) {
                                if (data.erreur != null && data.erreur != "") {
                                    messageBox(data.erreur, 'images/err.png', 'err');
                                } else {
                                    messageBox(data.message, 'images/valide.png', 'information');
                                    chercher(1, "");
                                }
                            }, "json");
                    }
                }) //====Confirm

            });
            $("#lesdonnees").on("click", "[name=SoldeConge]", function() {
                var id = this.id;
                afficher_pop(
                    'SOLDE CONGÉ',
                    "includes/solde_conge.inc.php?idUser=" + id,
                    'page'
                );
            });

            $(".envoi").change(function() {
                chercher('1', '');
            });
            $("#lesdonnees").on('click', "[name=Show]", function() {
                modifBL(this.id);
            });
            $("#rResponsable").change(function() {
                chercher('1', '');
            }); //fct chercher lorsque la checkbox est coché
        });

        function chercher(page, tri) {
            var dtRegex = new RegExp(/\b\d{1,2}[\/]\d{1,2}[\/]\d{4}\b/);
            rnom = $("#rnom").val();
            ridDepartement = $("#ridDepartement").val();
            rcin = $("#rcin").val();
            rAnneeNaissance = $("#rAnneeNaissance").val();
            rAnneeEmbauche = $("#rAnneeEmbauche").val();
            rAnciennete = $("#rAnciennete").val();
            rChoixDate = $("#rChoixDate").val();
            rdateDebut = $("#rdateDebut").val();
            rdateFin = $("#rdateFin").val();
            rcnss = $("#rcnss").val();
            remail = $("#remail").val();
            rfonction = $("#rfonction").val();
            rville = $("#rville").val();
            rRIB = $("#rRIB").val();
            rmatricule = $("#rmatricule").val();
            rgsm = $("#rgsm").val();
            rResponsable = $("#rResponsable").is(":checked") ? 1 : 0;
            loadingTable(10, 'Patientez svp ..', '../images/ajax.loader.gif', '#lesdonnees');
            $.post("ajax/personel_list.ajax.php", {
                    nbreResultats: 20,
                    page: page,
                    Tri: tri,
                    rnom: rnom,
                    ridDepartement: ridDepartement,
                    rcin: rcin,
                    rAnneeNaissance: rAnneeNaissance,
                    rAnneeEmbauche: rAnneeEmbauche,
                    rAnciennete: rAnciennete,
                    rChoixDate: rChoixDate,
                    rdateDebut: rdateDebut,
                    rdateFin: rdateFin,
                    rcnss: rcnss,
                    remail: remail,
                    rfonction: rfonction,
                    rville: rville,
                    rRIB: rRIB,
                    rmatricule: rmatricule,
                    rgsm: rgsm,
                    rResponsable: rResponsable,

                },
                function(data) {
                    if (data.erreur != null && data.erreur != '') {
                        $("#message").attr('class', 'err');
                        $("#message").empty().append('<img src="../images/err.png" align="absmiddle" > ' + data.erreur).hide().fadeTo(700, 1);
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

        function modifPersonel(id) {
            afficher_pop('MODIFICATION UTILISATEUR', "includes/add_personel.inc.php?idModif=" + id, 'page');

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

        <!-------------------- POP UP------------------->
        <div id='box-background'>
            <div id='box-display'>
                <div id="box-titre">
                    <span id="titre-box">
                    </span>
                    <div id='box-button-close'>
                        <img src="<?= URL_APP ?>images/fermer.png">
                    </div>
                </div>
                <div id="pop-contenu">
                </div>
            </div>
        </div>
        <!---------------------------------------------->

        <div id="corp">
            <div id="letitre">
                <div id="title">
                    <?= titrePage($_GET['no']); ?> [ <span id="nbreEnr"> </span> ]
                </div>

                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                    <select id="rChoixDate" name="rChoixDate" style="width:160px;">
                        <option value="dateEmbauche">Date embauche</option>
                        <option value="dateNaissance">Date naissance</option>
                    </select>
                    <span>Du</span>
                    <input type="date" id="rdateDebut" name="rdateDebut" style="width:130px;">
                    <span>Au</span>
                    <input type="date" id="rdateFin" name="rdateFin" style="width:130px;">

                    <input type="image" src="../images/loop.gif" name="env" id="env"
                        form="search" class="btn btn-default" value="Rechercher" style="margin: 0;">

                    <label style="margin: 0; font-weight:normal; display: flex; align-items: center; gap: 5px; cursor: pointer;">
                        <input type="checkbox" id="rResponsable" name="rResponsable" style="margin: 0;">
                        Responsable
                    </label>

                    <div id="ajout" class="button" style="margin-left: auto;">
                        <img src="<?= URL_APP; ?>images/add.png" align="absmiddle" style="margin-right:5px"> Nouveau
                    </div>
                </div>
            </div>
            <form name="search" id="search" method="post">
                <div class="table-scroll-wrapper">
                <table width="100%" id="liste" cellspacing="0" class="big-list">

                    <!-- ================= EN-TÊTE ================= -->
                    <tr>
                        <th class="trier" id="matricule" scope="ASC">Matricule</th>
                        <th class="trier" id="nom" scope="ASC">Nom</th>
                        <th class="trier" id="idDepartement" scope="ASC" style="min-width: 250px;">Département</th>
                        <th class="trier" id="fonction" scope="ASC">Fonction</th>
                        <th class="trier" id="gsm" scope="ASC">Téléphone</th>
                        <th class="trier" id="email" scope="ASC">Email</th>
                        <th class="trier" id="dateNaissance" scope="ASC">Date naissance</th>
                        <th class="trier" id="dateEmbauche" scope="ASC">Date embauche</th>
                        <th >Ancienneté</th>
                        <th >Solde total congé</th>
                        <th class="trier" id="cin" scope="ASC">CIN</th>
                        <th>Actions</th>
                    </tr>

                    <!-- ================= FILTRES ================= -->
                    <tr>
                        <td><input type="text" id="rmatricule" style="width:100%"></td>
                        <td><input type="text" id="rnom" style="width:100%"></td>
                        <td>
                            <select id="ridDepartement" style="width:100%" class="envoi">
                                <option value="">&nbsp;</option>
                                <?php
                                $res_dept = mysql_query("SELECT id, designation FROM departement ORDER BY designation");
                                while ($dept = mysql_fetch_object($res_dept)) {
                                    echo '<option value="' . $dept->id . '">' . $dept->designation . '</option>';
                                }
                                ?>
                            </select>
                        </td>
                        <td><input type="text" id="rfonction" style="width:100%"></td>
                        <td><input type="text" id="rgsm" style="width:100%"></td>
                        <td><input type="text" id="remail" style="width:100%"></td>
                        <td>
                            <input type="number" id="rAnneeNaissance"
                                placeholder="YYYY"
                                min="1900" max="<?= date('Y'); ?>"
                                style="width:100%">
                        </td>
                        <td><input type="number" id="rAnneeEmbauche"
                                placeholder="YYYY"
                                min="1900" max="<?= date('Y'); ?>"
                                style="width:100%">
                        </td>
                        <td>
                            <select id="rAnciennete" style="width:100%" class="envoi">
                                <option value="">&nbsp;</option>
                                <option value="lt_1">&lt; 1 an</option>
                                <option value="1_5">De 1 à 5 ans</option>
                                <option value="5_10">De 5 à 10 ans</option>
                                <option value="10_plus">10 ans et plus</option>
                            </select>
                        </td>

                        <td>&nbsp;</td>
                        <td><input type="text" id="rcin" style="width:100%"></td>
                        <td>&nbsp;</td>
                    </tr>

                    <!-- ================= DONNÉES AJAX ================= -->
                    <tbody id="lesdonnees">
                        <tr>
                            <td colspan="12" style="text-align:center;">
                                <img src="<?= URL_APP ?>images/grid.task.gif" align="absmiddle">
                                Liste vide
                            </td>
                        </tr>
                    </tbody>

                    <!-- ================= PAGINATION ================= -->
                    <tfoot>
                        <tr>
                            <td colspan="12" style="text-align:center;border-top:1px dotted #000;padding-left:50px;padding-right:50px;">
                                <img src="../images/buttons/premier.png" id="premier" title="premier" name="pg" align="absmiddle" class="pg" />
                                <img src="../images/buttons/precedent.png" id="precedent" title="precedent" name="pg" align="absmiddle" class="pg" />
                                <select name="pges" id="pages" style="border:1px #09C solid;width:45px"></select>
                                <img src="../images/buttons/suivant.png" id="suivant" title="suivant" name="pg" align="absmiddle" class="pg" />
                                <img src="../images/buttons/dernier.png" id="dernier" title="dernier" name="pg" align="absmiddle" class="pg" />
                            </td>
                        </tr>
                    </tfoot>

                </table>
                </div>

            </form>
        </div>
    </div>
</body>

</html>