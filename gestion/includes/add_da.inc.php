<?php
ob_start();
session_start();
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//=========================
extract($_GET);
$Ufrs_check = 1;
if (isset($idModif)) {
	$total = 0;
	$query_modif = mysql_query("SELECT da.*
								FROM bl_ent da
								WHERE da.id=" . $idModif);
	if ($rech = mysql_fetch_object($query_modif)) {
		$Urefda = $rech->id;
		$Udateda = $rech->dateda;
		$idCreate = $rech->idCreate;
		$idValidDem = $rech->idValidDem;
		$Uobservation = $rech->observation;
		$UobservationDE = $rech->observationDE;
		$UobservationCG = $rech->observationCG;
		$UrefBc = $rech->refBc;
		$Ufrs_check = $rech->frs_check;
		$Ufrs1 = $rech->frs1;
		$Ufrs2 = $rech->frs2;
		$Ufrs3 = $rech->frs3;
		$Uexercice = $rech->exercice;
		$UmodalitePaiement = $rech->modalitePaiement;
		$UnArticle = $rech->nArticle;
		$Udevise = $rech->idDevise;
		$Uobjet = $rech->objetDem;
		$statut = $rech->statut;
		$typeAchat = $rech->typeAchat;
		$Udept = $rech->idDept;
		$sql_detail = "SELECT sum(pu*qte) as total
						FROM bl_detail bld JOIN bl_ent bl ON bl.id=bld.idDA
						WHERE idDA=$idModif
						";
		//die($sql_detail);
		$resultat_detail = mysql_query($sql_detail);
		if ($retour = mysql_fetch_object($resultat_detail))
			$total = $retour->total;
	} else {
		die('Erreur id DA inexistant!!');
	}
} else {
	$Udevise = 'MAD';
	$Udateda = date('Y-m-d');
}
if (isset($idModif)) {
	//========Cas de modification de da
	if ($statut == 'brouillon')
		$enregistrer = 'oui';
	else
		$enregistrer = 'non';
	if (($_SESSION['util_gda_controleGestion'] == '1' || $_SESSION['util_gda_signataire'] == 'de') && $statut != 'signerDE') {
		$enregistrer = 'oui';
	}
	//===Responsable Email
	/*$sql_resp="SELECT rp.email ,rp.nom
	FROM utilisateur rp 
	WHERE idDepartement='".$Udept."' 
	AND id='".$_SESSION['util_gda_idUser']."'
	AND rp.resp='1'";
	$res_resp=mysql_query($sql_resp);
	echo mysql_error();
	if($resp=mysql_fetch_object($res_resp) && $statut!='signerDE'){
		$enregistrer='oui';
	}*/
} else {
	$enregistrer = 'oui';
}
//die('mmm'.$iUdept);
if ($statut == 'brouillon' && $idCreate == $_SESSION['util_gda_idUser']) {
	$valider = 'Valider';
} elseif ($statut == 'encours' && $_SESSION['util_gda_resp'] == '1' && $Udept == $_SESSION['util_gda_idDept']) {
	$valider = 'Valider';
} elseif ($statut == 'validerRP' && $_SESSION['util_gda_controleGestion'] == 1) {
	$valider = 'Valider';
} elseif ($statut == 'validerCG' && $_SESSION['util_gda_resp'] == '1' && $Udept == $_SESSION['util_gda_idDept']) {
	$valider = 'Signer DA';
} elseif ($statut == 'signerRP' && $_SESSION['util_gda_signataire'] == 'de') {
	$valider = 'Signer DA';
} else {
	$valider = '';
	$signer = '';
}
if ($_SESSION['util_gda_droit_devalider'] == 1 && $statut == 'signerDE') {
	$devalider_de = 1;
} else $devalider_de = 0;
?>
<style type="text/css">
	#totalblttc_fr1,
	#totalblttc_fr2,
	#totalblttc_fr3,
	#totalblttc_fr4 {
		font-family: Ubuntu, Helvetica, sans-serif;
		font-size: 12px;
		text-align: right;
		color: #03C;
	}
</style>
<form name="formulaire" id="formulaire" method="post" style="
	border-radius:5px;
	border:#063 solid 1px;
    padding:0px 5px 5px 5px;
	-webkit-box-shadow:2px 1px 3px rgba(93, 158, 206, 0.66);
	-moz-box-shadow: 2px 1px 3px rgba(93, 158, 206, 0.66);
	 box-shadow:     2px 1px 3px rgba(93, 158, 206, 0.66);
     margin-bottom:20px;
    ">
	<table width="100%">
		<tr>

			<th scope="row" width="10%">Référence :
				<input type="hidden" name="idModif" id="idModif" value="<?= @$idModif; ?>">
			</th>
			<td width="20%" id="Urefda"><?= @$Urefda; ?>
			</td>
			<td height="28" colspan="7" id="buttonsCont" align="center">
				<span style="float: left">
					<?php
					if (isset($statut) && $statut != '') {
						echo 'Statut : ' . str_replace(
							array('encours', 'validerRP', 'validerCG', 'signerRP', 'signerDE'),
							array(
								'Attente validation RP',
								'Attente validation CG',
								'Attente signature RP',
								'Attente signature DE',
								'Terminé'
							),
							$statut
						);
					}

					?>
				</span>

				<?php
				if (isset($idModif)) {
					$disable = "";
					if ($_SESSION['util_gda_signataire'] != 'de')
						$disable = 'disabled="disabled"';
				}
				?>
				</span>
				<div class="button adroite impr" id="print" data-id="avec"
					<?php
					if (!isset($idModif)) echo 'style="display:none"';
					?>>
					<img src="<?= URL_APP; ?>images/print.png" align="absmiddle" style="margin-right:5px"> Imprimer
				</div>
				<?php
				if ($valider != '') {
				?>
					<div class="button adroite valider" id="<?= $statut ?>">
						<img src="<?= URL_APP; ?>images/valide.png" align="absmiddle" style="margin-right:5px"> <?= $valider ?>
					</div>
					<?php
				}
					?><?php
		if (($statut != 'brouillon' && $statut != '')  && $_SESSION['util_gda_controleGestion'] == 1) {
		?>
					<div class="button adroite devalider">
						<img src="<?= URL_APP; ?>images/valide.png" align="absmiddle" style="margin-right:5px"> Dévalider DA
					</div>
				<?php
			}
				?>
				<?php
				if ($devalider_de == 1) {
				?>
					<div class="button adroite devalider_de">
						<img src="<?= URL_APP; ?>images/devalider.png" align="absmiddle" style="margin-right:5px"> Dévalider DA
					</div>
				<?php
				}
				?>
			</td>
		</tr>
		<tr>
			<th width="10%" scope="row">Date :</th>
			<td width="20%">
				<input name="Udateda" type="date" id="Udateda" value="<?= @($Udateda); ?>" style="width:97%" required readonly />
			</td>
			<th width="10%" scope="row">Objet :</th>
			<td width="20%">
				<input name="Uobjet" type="text" id="Uobjet" value="<?= @($Uobjet); ?>" style="width:97%" required />
			</td>
			<th width="10%">Type : </th>
			<td style="width:20%">
				<select name="Utype" id="Utype" style="width:98%" required>
					<option value="">&nbsp;</option>
					<option value="Marchandise" <?= ($typeAchat == 'Marchandise') ? 'selected' : ''; ?>>Marchandise stockable</option>
					<option value="MarchandiseN" <?= ($typeAchat == 'MarchandiseN') ? 'selected' : ''; ?>>Marchandise non stockables </option>
					<option value="Prestation" <?= ($typeAchat == 'Prestation') ? 'selected' : ''; ?>>Prestation de service</option>
				</select>
			</td>
			<td width="10%" align="left">
				<?php
				if ($enregistrer == 'oui') {
				?>
					<button type="submit" name="enregistrer" id="enregistrer" class="btn btn-default adroite">
						Enregistrer
					</button>
				<?php
				}
				?>
			</td>
		</tr>

		<tr>
			<th scope="row" style="text-align:left;">
				<input type="radio" name="frs" id="1" <?php if ($Ufrs_check == 1) echo 'checked' ?> value="1" style="display: none">

				FRS 1 :
			</th>
			<td>
				<select name="Ufrs1" id="Ufrs1" style="width:98%;">
					<option value="">&nbsp;</option>
					<?php
					$req = mysql_query("select * from fournisseur order by NomFrs ASC; ");
					while ($rech = mysql_fetch_object($req)) {
						$sel = "";
						if ($Ufrs1 == $rech->codeFrs) $sel = "selected";
						else $sel = '';
						echo "<option value='" . $rech->codeFrs . "' " . $sel . "> " . $rech->NomFrs . " </option>";
					}
					?>
				</select>
			</td>
			<th>
				<input type="radio" name="frs" id="2" value="2" <?php if ($Ufrs_check == 2) echo 'checked' ?> style="display: none">
				<label>
					FRS 2 :
				</label>
			</th>
			<td>
				<input type="text" name="Ufrs2" id="Ufrs2" value="<?= $Ufrs2 ?>" style="width:98%;" />

			</td>
			<th scope="row" style="text-align:left;">
				<input type="radio" name="frs" id="3" value="3" <?php if ($Ufrs_check == 3) echo 'checked' ?> style="display: none">
				<label>
					FRS 3 :
				</label>
			</th>
			<td>
				<input type="text" name="Ufrs3" id="Ufrs3" value="<?= $Ufrs3; ?>" style="width:98%;" />

			</td>

			<td>

				<?php
				if ($_SESSION['util_gda_controleGestion'] == '1' || $_SESSION['util_gda_signataire'] == 'de') {
				?>
					<div id="<?= $statut ?>" class="button adroite notification">
						<img src="<?= URL_APP ?>images/cloche.png" tabindex="0" align="absmiddle" style="margin-right:5px"> Notification
					</div>
				<?php
				}
				?>
			</td>
		</tr>
		<tr>
			<th>Devise : </th>
			<td>
				<select id="Udevise" name="Udevise" required style="width:98%;">
					<option value="">&nbsp;</option>
					<?php
					$req_devise = 'select * from devise';
					$sql_devise = mysql_query($req_devise);

					while ($rs = mysql_fetch_object($sql_devise)) {
						if ($Udevise == $rs->id)
							$sel = 'selected';
						else
							$sel = '';
						echo '<option value= "' . $rs->id . '" ' . $sel . ' > ' . $rs->D_CodeISO . ' </option>';
					}
					?>
				</select>
			</td>

			<th>
				<label>Exercice :</label>
			</th>
			<td><select name="Uexercice" required id="Uexercice" style="width:98%;">
					<option value="">&nbsp;</option>
					<?php
					$req = mysql_query("select * from exercice order by exercice ASC; ");
					while ($rech = mysql_fetch_object($req)) {
						$sel = "";
						if ($Uexercice == $rech->exercice) $sel = "selected";
						else $sel = '';
						echo "<option value='" . $rech->exercice . "' " . $sel . "> " . $rech->exercice . " </option>";
					}
					?>
				</select></td>
			<th>Modalité de paiement :
			</th>
			<td colspan="2"><input type="text" name="UmodalitePaiement" required id="UmodalitePaiement" value="<?= $UmodalitePaiement; ?>" style="width:98%;" />
			</td>
		</tr>
		<tr>
			<th scope="row">Observation :</th>
			<td><textarea name="Uobservation" id="Uobservation" style="width:98%;height:35px"><?= $Uobservation; ?></textarea></td>
			<th>Observation D.E</th>
			<td>
				<textarea id="UobservationDE" placeholder="Observation du D.E" class="inputw" <?= $disable ?> style="width:98%;height:35px"><?= $UobservationDE; ?></textarea>
			</td>
			<th>Observation C.G</th>
			<td>
				<textarea id="UobservationCG" placeholder="Observation du CG" class="inputw" <?= $disable_cg ?> style="width:98%;height:35px"><?= $UobservationCG; ?></textarea>
			</td>
			<td align="left">
				<div class="button adroite " id="press">
					<img src="../images/upload.png" align="absmiddle" style="margin-right:5px"> Attacher ...
				</div>

			</td>
		</tr>
		<!--<tr class="SG" style="display:none">
    	<td colspan="2">
        <a href="../data/Format_import_da.csv" download="modele importation.csv">Modèles CSV</a>
        <br>
            
         </td>
    	<td colspan="7">
        	<div id="box-upload-ligne">
			</div>
         </td>
    </tr>-->
	</table>
	<div id="MyDiv" style="border-top:2px solid #FFFFFF;margin-top: 15px;">
		<?php
		include('telechargements.inc.php');
		?>
	</div>
</form>
<form name="saveDetail" id="saveDetail" method="post" style="padding-left:15px;padding-right:15px">
	<table width="100%" border="0" cellspacing="0" id="liste">
		<tr>
			<th scope="col" style="width: 15%">Ligne Budgétaire</th>
			<th scope="col" style="width: 19%">Article</th>
			<th scope="col" style="width: 12%">Désignation</th>
			<th scope="col" style="width: 6%">Evènement</th>
			<th scope="col" style="width: 5%">Qte</th>
			<th scope="col" style="width: 7%">P.U.FRS1 <br>
				<span id="totalblttc_fr1"> </span>
			</th>
			<th scope="col" style="width: 7%">P.U.FRS2 <br>
				<span id="totalblttc_fr2"> </span>
			</th>
			<th scope="col" style="width: 7%">P.U.FRS3 <br>
				<span id="totalblttc_fr3"> </span>
			</th>
			<th scope="col" style="width: 12%" colspan="4">
				<input type="hidden" id="ligneModif" form="saveDetail" />
				Total H.T.<span id="totalblttc"> </span>
			</th>
		</tr>
		<tr>
			<td>
				<select name="UcodeBudget" id="UcodeBudget" form="saveDetail" style="width:100%" required>
					<option value="">&nbsp;</option>
					<?php
					if ($_SESSION['util_gda_filtreBudget'] != '') {
						$RfltrB = explode(';', $_SESSION['util_gda_filtreBudget']);
						$nreB = count($RfltrB);
						for ($i = 0; $i < $nreB; $i++) {
							$LfltrB .= "(code LIKE '" . utf8_decode($RfltrB[$i]) . "%')";
							if ($i < ($nreB - 1)) $LfltrB .= " OR ";
						}
					}
					if ($LfltrB != '') {
						$fltrB = "WHERE $LfltrB";
					} else {
						$fltrB = "";
					}
					$sql = "SELECT * FROM codeBudget $fltrB ORDER BY code ";
					$res = mysql_query($sql);
					while ($data = mysql_fetch_object($res)) {
					?>
						<option value="<?= $data->code ?>"><?= utf8_encode($data->libelle) ?></option>
					<?php
					}
					?>
				</select>
			</td>
			<td>

				<select id="Uarticle" form="saveDetail" style="width:100%">
					<option value="">&nbsp;</option>
					<?php
					if ($_SESSION['util_gda_filtreArticle'] != '') {
						$RfltrA = explode(';', $_SESSION['util_gda_filtreArticle']);
						$nreA = count($RfltrA);
						for ($i = 0; $i < $nreA; $i++) {
							$LfltrA .= "(codeArticle LIKE '%" . utf8_decode($RfltrA[$i]) . "')";
							if ($i < ($nreA - 1)) $LfltrA .= " OR ";
						}
					}
					if ($LfltrA != '') {
						$fltrA = "WHERE $LfltrA";
					} else {
						$fltrA = "";
					}
					$sql = "SELECT * FROM article $fltrA order by nomArticle";
					$query = mysql_query($sql);
					while ($rech = mysql_fetch_object($query)) {
						echo "<option value='" . $rech->codeArticle . "' > " . $rech->codeArticle . ' - ' . $rech->nomArticle . " </option>";
					}
					?>
				</select>


			</td>
			<td><label for="section">
					<input type="text" form="saveDetail" name="Udesignation" id="Udesignation" style="width:100%" required />
				</label></td>

			<td>
				<select id="Uevenement" required form="saveDetail" style="width:100%">
					<option value="">&nbsp;</option>
					<?php
					$query = mysql_query("SELECT * FROM evenement order by designation");
					while ($rech = mysql_fetch_object($query)) {
						echo "<option value='" . $rech->code . "' > " . $rech->code . " </option>";
					}
					?>
				</select>
			</td>
			<td>
				<input type="number" form="saveDetail" step="any" name="Uqte" id="Uqte" style="width:100%" required />
			</td>
			<td>
				<input type="number" form="saveDetail" step="any" name="Upu1" id="Upu1" style="width:100%" required />
			</td>
			<td>
				<input type="number" form="saveDetail" step="any" name="Upu2" id="Upu2" style="width:100%" />
			</td>
			<td>
				<input type="number" form="saveDetail" step="any" name="Upu3" id="Upu3" style="width:100%" />
			</td>
			<td id="totallnttc" align="right"></td>
			<td align="right">
				<?php
				if ($enregistrer == 'oui') {

				?>
					<input type="image" src="../images/valide.png" />
				<?php
				}
				?>
			</td>
			<td align="right"><img src="<?= URL_APP; ?>images/cancel.png" style="display:none;cursor:pointer" id="cancelEdit" /></td>
		</tr>
		<tbody id="lignesdetail">
		</tbody>
	</table>
</form>
<script language="javascript">
	$('select').select2({
		scrollAfterSelect: true
	});

	let numero_page = $("#pages").val();

	function calculTotal(prix, qte) {
		if (prix != '' && qte != '') {
			n = parseFloat(prix * qte).toFixed(2);
			return n.replace(/(\d)(?=(\d{3})+\b)/g, '$1 ');
		} else {
			return '';
		}
	}

	function fixeTTC(prix) {
		n = parseFloat(prix).toFixed(2);
		return n.replace(/(\d)(?=(\d{3})+\b)/g, '$1 ');
	}
	$(function() {
		$("#MyDiv").hide();
		$("#press").on('click', function() {
			initializer_upload();
			var dis = $("#MyDiv").css('display');
			if (dis == "none") {
				$("#MyDiv").show('blind');
				$(this).attr('value', 'Masquer détails');
				chargerLignes();
			} else {
				$("#MyDiv").hide('blind');
				$(this).attr('value', ' Détails... ');
			}
		});
		$(".notification").click(function() {
			idModif = $("#idModif").val();
			$.confirm({
				title: 'Notification CG',
				text: "Envoyer une notification au demandeur et son responsable, DA n° :" + idModif + "?",
				confirm: function(button) {
					messageBox('Patientez SVP...', '../images/ajax.loader.gif', 'loading');
					$.post("ajax/notifier.cg.ajax.php", {
							da: idModif
						},
						function(data) {
							if ((data.erreur != null && data.erreur != '')) {
								messageBox(data.erreur, '../images/err.png', 'err');
							} else {
								messageBox(data.message, '../images/valide.png', 'information');
								setTimeout(
									function() {
										chercher(numero_page, '');
										$("#message").fadeOut('slow');
										$("#box-background").fadeOut('slow');
									}, 5000);
							}
						}, "json");
				} //========end confirm
			});
		});
		$("#lignesdetail").on('click', "[name=ModifierD]", function() {
			cl = this.id;
			modifDETAIL(cl, "");
		});
		$(document).on('keyup', "[name=UcodeSignature]", function(e) {
			if (e.keyCode == 13) {
				$(".confirm").click();
			}
		});
		$("#lignesdetail").on('click', "[name=DupliquerD]", function() {
			cl = this.id;
			modifDETAIL(cl, "d");
		});
		$("#lignesdetail").on('click', "[name=SupprimerD]", function() {

			id = this.id;
			idModif = $("#idModif").val();
			$.confirm({
				text: '<strong style="color:red;">Attention</strong><br>Voulez vous vraiment supprimer cette ligne?',
				title: "Confirmer supression",
				confirm: function(button) {
					$.post("ajax/da.ajax.php", {
							detail: 2,
							idSupp: id,
							idModif: idModif
						},
						function(data) {
							if (data.erreur != null && data.erreur != "") {
								messageBox(data.erreur, '../images/err.png', 'err');
							} else {
								messageBox(data.message, '../images/valide.png', 'information');
								$("#lignesdetail").empty().append(data.lignes).hide().fadeIn("slow");
								$("#totalblttc").empty().append(data.totalblttc).hide().fadeIn("slow");
							}
						}, "json");
				}
			});
		});
		$(document).on("click", ".valider", function() {
			id = this.id;
			idModif = $("#idModif").val();
			if (id == 'brouillon' || id == 'encours' || id == 'validerRP')
				msg = "Voulez vous vraiment valider cette demande d'achat?";
			else {
				msg = "Confirmer vous la signature de cette demande d'achat?<br>" +
					'<strong style="color:green">Code signature :</strong>  <input type="text" name="UcodeSignature"/>';

			}
			$.confirm({
				title: 'Validation DA',
				text: msg,
				confirm: function(button) {

					codeSignature = $("input[name=UcodeSignature]").val();
					messageBox('Patientez SVP...', '../images/ajax.loader.gif', 'loading');
					$.post("ajax/validation.da.ajax.php", {
							idModif: idModif,
							validation: id,
							codeSignature: codeSignature
						},
						function(data) {
							if ((data.erreur != null && data.erreur != '')) {
								messageBox(data.erreur, '../images/err.png', 'err');
							} else {
								messageBox(data.message, '../images/valide.png', 'information');
								$("input[name=ValiderDAV]").css('display', 'none');
								$('#box-background').stop().fadeOut('medium');
								chercher(numero_page, '');
							}
						}, "json");

				}
			});
			setTimeout(function() {
				$("input[name=UcodeSignature]").focus();
			}, 500)

		});

		$(".devalider").click(function() {
			//id=this.id;
			idModif = $("#idModif").val();
			observationCG = $("#observationCG").val();
			$.confirm({
				text: "Voulez vous vraiment déverrouiller cette demande d'achat?",
				confirm: function(button) {

					messageBox('Patientez SVP...', '../images/ajax.loader.gif', 'loading');
					$.post("ajax/devalidation.da.ajax.php", {
							da: idModif,
							observationCG: observationCG
						},
						function(data) {
							if ((data.erreur != null && data.erreur != '')) {
								messageBox(data.erreur, '../images/err.png', 'err');
							} else {
								messageBox(data.message, '../images/valide.png', 'information');
								setTimeout(
									function() {
										chercher(numero_page, '');
										$("#message").fadeOut('slow');
										$("#box-background").fadeOut('slow');
									}, 5000);
							}
						}, "json");
				}
			});
		});
		$(".devalider_de").click(function() {
			idModif = $("#idModif").val();
			$.confirm({
				text: "Voulez vous vraiment dévalider cette demande d'achat?",
				confirm: function(button) {

					messageBox('Patientez SVP...', '../images/ajax.loader.gif', 'loading');
					$.post("ajax/devalidation.de.ajax.php", {
							idModif: idModif,
							doc: 'da'
						},
						function(data) {
							if ((data.erreur != null && data.erreur != '')) {
								messageBox(data.erreur, '../images/err.png', 'err');
							} else {
								messageBox(data.message, '../images/valide.png', 'information');
								setTimeout(
									function() {
										chercher(numero_page, '');
										$("#message").fadeOut('slow');
										$("#box-background").fadeOut('slow');
									}, 2000);
							}
						}, "json");
				}
			});
		});
		$(".impr").click(function(e) {
			id = $("#idModif").val();
			type = $(this).attr("data-id");
			var w = screen.width;
			var h = screen.height;
			idModif = $("#idModif").val();
			window.open("pdf/da.pdf.php?idModif=" + idModif + '&type=' + type, "Impression DA", "menubar=no, status=no, scrollbars=yes, menubar=no, width=" + w + ", height=" + h + "");
		});
		$("#lignesdetail").ready(function() {
			idModif = $("#idModif").val();
			if (idModif != '') {
				lignes_upload();
				chercherdetail(idModif);
				$(".impr").show('slow');
			}

		});
		$("#formulaire").submit(function() {
			//======================Test de date
			var dtRegex = new RegExp(/\b\d{1,2}[\/]\d{1,2}[\/]\d{4}\b/);
			messageBox('Patientez SVP...', '../images/ajax.loader.gif', 'loading');
			Udateda = $("#Udateda").val();
			Uobjet = $("#Uobjet").val();
			Uobservation = $("#Uobservation").val();
			UobservationDE = $("#UobservationDE").val();
			UobservationCG = $("#UobservationCG").val();
			idModif = $("#idModif").val();
			frs_check = $('input[type=radio][name=frs]:checked').val();
			Ufrs1 = $("#Ufrs1").val();
			Ufrs2 = $("#Ufrs2").val();
			Ufrs3 = $("#Ufrs3").val();
			Uexercice = $("#Uexercice").val();
			UmodalitePaiement = $("#UmodalitePaiement").val();
			Udevise = $("#Udevise").val();
			Utype = $("#Utype").val();
			if ((Ufrs1 == '' && Ufrs2 == '' && Ufrs3 == '' && Ufrs4 == '') || frs_check == '') {
				messageBox('Veuillez saisir au moin un fournisseur!', '../images/err.png', 'err');
				return false;
			}
			if (Udateda == '') {
				messageBox('Veuillez saisir une date DA SVP!', '../images/err.png', 'err');
				return false;
			}
			$.post("ajax/da.ajax.php", {
					idModif: idModif,
					Udateda: Udateda,
					Uobjet: Uobjet,
					Uobservation: Uobservation,
					Utype: Utype,
					UobservationDE: UobservationDE,
					UobservationCG: UobservationCG,
					frs_check: frs_check,
					Ufrs1: Ufrs1,
					Ufrs2: Ufrs2,
					Ufrs3: Ufrs3,
					Uexercice: Uexercice,
					UmodalitePaiement: UmodalitePaiement,
					Udevise: Udevise
				},
				function(data) {
					if ((data.erreur != null && data.erreur != '')) {
						messageBox(data.erreur, '../images/err.png', 'err');
					} else {
						if ((data.buttonValid != null && data.buttonValid != '')) {
							$("#buttonsCont").append(data.buttonValid);
						}
						messageBox(data.message, '../images/valide.png', 'information');
						$(".impr").show('slow');
						$(".SG").show('slow');
						chercherdetail(data.idModif);
						chercher(numero_page, '');
						$("#idModif").val(data.idModif);
						$("#Urefda").html(data.idModif);
						lignes_upload();
					}
				}, "json");
			return false;
		});
		$('#saveDetail').submit(function() {
			var floatRegex = /^[0-9]{1,7}$|^[0-9]{1,7}[\.][0-9]{0,3}?$/;
			messageBox('Patientez SVP...', '../images/ajax.loader.gif', 'loading');
			ligneModif = $("#ligneModif").val();
			idModif = $("#idModif").val();
			Uarticle = $("#Uarticle").val();
			Udesignation = $("#Udesignation").val();
			Uevenement = $("#Uevenement").val();
			Uunite = $("#Uunite").val();
			Uqte = $("#Uqte").val();
			frs_check = $('input[type=radio][name=frs]:checked').val();
			Upu1 = $("#Upu1").val();
			Upu2 = $("#Upu2").val();
			Upu3 = $("#Upu3").val();
			Upu4 = $("#Upu4").val();
			Upu = Upu1;
			if (frs_check == 1)
				Upu = Upu1;
			else if (frs_check == 2)
				Upu = Upu2;
			else if (frs_check == 3)
				Upu = Upu3;
			else if (frs_check == 4)
				Upu = Upu4;
			UcodeBudget = $("#UcodeBudget").val();
			if (idModif == '') {
				messageBox('Veuillez enregistrer une DA d\'abord!!', '../images/err.png', 'err');
				return false;
			}
			if (Uarticle == '') {
				messageBox('Veuillez saisir un article SVP!', '../images/err.png', 'err');
				return false;
			}
			$.post("ajax/da.ajax.php", {
					ligneModif: ligneModif,
					detail: 1,
					idModif: idModif,
					Uarticle: Uarticle,
					Uunite: Uunite,
					Uqte: Uqte,
					Upu: Upu,
					Upu1: Upu1,
					Upu2: Upu2,
					Upu3: Upu3,
					Upu4: Upu4,
					UcodeBudget: UcodeBudget,
					Udesignation: Udesignation,
					Uevenement: Uevenement
				},
				function(data) {

					if ((data.erreur != null && data.erreur != '')) {
						messageBox(data.erreur, '../images/err.png', 'err');
					} else {
						messageBox(data.message, '../images/valide.png', 'information');
						$("#totalblttc").empty().append(data.totalblttc).hide().fadeIn('slow');
						$("#totalblttc_fr1").empty().append(data.totalblttc_fr1).hide().fadeIn('slow');
						$("#totalblttc_fr2").empty().append(data.totalblttc_fr2).hide().fadeIn('slow');
						$("#totalblttc_fr3").empty().append(data.totalblttc_fr3).hide().fadeIn('slow');
						$("#totalblttc_fr4").empty().append(data.totalblttc_fr4).hide().fadeIn('slow');
						$("#lignesdetail").empty().append(data.lignes).hide().fadeIn('slow');
						$("#ligneModif").val('');
						$("#Uarticle").val('');
						$("#UcodeBudget").val('');
						$("#Uunite").val('');
						$("#Uqte").val('');
						$("#Upu1").val('');
						$("#Upu2").val('');
						$("#Upu3").val('');
						$("#Upu4").val('');
						$("#totallnttc").html('');
						$('select').select2({
							scrollAfterSelect: true
						});
						$("#Uarticle").focus();
						chercher(numero_page, '');
						$("#imprimer").css('display', 'block');
						$("#cancelEdit").css('display', 'none');
					}
				}, "json");
			return false;
		});
		$("#cancelEdit").click(function() {
			$("#saveDetail").trigger('reset');
			$("#ligneModif").val('');
			$('#saveDetail select').select2({
				scrollAfterSelect: true
			});
			$("#totallnttc").html('');
			$("#Uarticle").focus();
			$("#cancelEdit").css('display', 'none');
		});
	});

	function chercherdetail(idbl) {
		$.post("ajax/da.ajax.php", {
				detail: 0,
				idModif: idModif
			},
			function(data) {
				if ((data.erreur != null && data.erreur != '')) {
					messageBox(data.erreur, '../images/err.png', 'err');
				} else {
					$("#totalblttc").empty().append(data.totalblttc).hide().fadeIn('slow');
					$("#totalblttc_fr1").empty().append(data.totalblttc_fr1).hide().fadeIn('slow');
					$("#totalblttc_fr2").empty().append(data.totalblttc_fr2).hide().fadeIn('slow');
					$("#totalblttc_fr3").empty().append(data.totalblttc_fr3).hide().fadeIn('slow');
					$("#totalblttc_fr4").empty().append(data.totalblttc_fr4).hide().fadeIn('slow');
					$("#lignesdetail").empty().append(data.lignes).hide().fadeIn('slow');
				}
			}, "json");

	}

	function modifDETAIL(idligne, opt) {
		if (opt == '') $("#ligneModif").val(idligne);
		$.post("ajax/da.ajax.php", {
				detail: 0,
				recuperer: idligne
			},
			function(data) {
				if ((data.erreur != null && data.erreur != '')) {
					messageBox(data.erreur, '../images/err.png', 'err');
				} else {

					$("#cancelEdit").css('display', 'block');
					$("#Uarticle").val(data.article);
					$("#Uevenement").val(data.evenement);
					$("#Udesignation").val(data.articleSaisi);
					$("#Uunite").val(data.unite);
					$("#Uqte").val(data.qte);
					$("#Upu1").val(data.pu1);
					$("#Upu2").val(data.pu2);
					$("#Upu3").val(data.pu3);
					$("#Upu4").val(data.pu4);
					$("#UcodeBudget").val(data.codeBudget);
					tt = calculTotal(data.pu, data.qte);
					$("#totallnttc").empty().append(fixeTTC(parseFloat(data.pu * data.qte)));
					$('select').select2({
						scrollAfterSelect: true
					});
				}
			}, "json");
	}

	function lignes_upload() {

		idModif = $("#idModif").val();
		frs_check = $('input[type=radio][name=frs]:checked').val();
		if (idModif != '') {
			//alert(idModif);
			$("#box-upload-ligne").empty().append('<div id="ligne-uploader">Importer<br></div>');
			$("#ligne-uploader").uploadFile({
				url: "ajax/import.ligne.php?idDA=" + idModif + "&frs_chk=" + frs_check,
				allowedTypes: "csv",
				fileName: "myupload",
				maxFileSize: 100024000,
				returnType: "json",
				multiple: false,
				onSuccess: function(files, data, xhr) {
					if (data.erreur != '' && data.erreur != null) {
						messageBox(data.erreur, '../images/err.png', 'err');
					} else {
						messageBox(data.message, '../images/valide.png', 'information');
						chercherdetail(idModif);
					}
				}
			});
		}

	}
</script>
<!----------------------------------------------------------------------------------------------------------- -->