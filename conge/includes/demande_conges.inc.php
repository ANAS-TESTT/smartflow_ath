<style>

</style>
<?php
ob_start();
session_start();
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//=========================
extract($_GET);


$isModif = (isset($idModif) && $idModif != '');

if ($isModif) {
	$disabledDemandeur = 'disabled="disabled"';
	$UdroitCongesAvant = $demandes['droitCongesAvant']; // ou récupérer depuis DB
	$UjournRecupAvant = $demandes['journRecupAvant'];
	$UtotalAvant = $demandes['totalAvant'];
} else {
	$disabledDemandeur = '';
}
$UdroitConges = 0;
$UjournRecup = 0;
$Utotal = 0;

if (!empty($Udemandeur)) {

	$UdroitConges = calculSoldeParType($Udemandeur, 'CONGE');
	$UjournRecup = calculSoldeParType($Udemandeur, 'RECUPERATION');

	$Utotal = $UdroitConges + $UjournRecup;
}



$Upole = 0;
if (isset($idModif)) {
	$query_modif = mysql_query("SELECT dc.*,u.nom demandeurNom,i.nom interimNom,d.designation,d.id idPole
								FROM demande_conges dc
								LEFT JOIN utilisateur u ON dc.demandeur=u.id
								LEFT JOIN departement d ON u.idDepartement=d.id
								LEFT JOIN utilisateur i ON dc.interim=i.id
								WHERE dc.id=" . $idModif);
	//die($query_modif);
	if ($user = mysql_fetch_object($query_modif)) {
		$Udemande = ($user->demande);
		$Udemandeur = ($user->demandeur);
		$Ufonction = ($user->fonction);
		$UdateDu = ($user->dateDu);
		$UdateAu = ($user->dateAu);
		$UnbrJ = ($user->nbrJ);
		$UdateReprise = ($user->dateReprise);
		$Uinterim = ($user->interim);
		$UdroitConges = ($user->droitConges);
		$UjournRecup = ($user->journRecup);
		$Utotal = ($user->total);
		$Upole = ($user->idPole);
		$statut = ($user->statut);
		$statut = ($user->statut);
	}
}

$validerDc = 0;
$validerRp = 0;
$validerTg = 0;
$validerDe = 0;
if ($statut == 'Encours' && (($_SESSION['util_gda_idDept'] == 11 && $_SESSION['util_gda_resp'] == 1) || $_SESSION['util_gda_profile'] == 1)) {
	$validerDc = 1;
}
if ($statut == 'Valide DC' && (($_SESSION['util_gda_idDept'] == $Upole && $_SESSION['util_gda_resp'] == 1) || $_SESSION['util_gda_profile'] == 1)) {
	$validerRp = 1;
}

if ($_SESSION['util_gda_idDept'] == 10) {
	if ($statut == 'Valide RP') {
		if ($_SESSION['util_gda_fonction'] == 'Trésorier Général' || $_SESSION['util_gda_profile'] == 1) {
			$validerTg = 1;
		}
	} else if ($statut == 'Valide TG') {
		if ($_SESSION['util_gda_fonction'] == 'Directeur exécutif') {
			$validerDe = 1;
		}
	}
} else if ($_SESSION['util_gda_idDept'] != 10 && $statut == 'Valide RP' && $_SESSION['util_gda_fonction'] == 'Directeur exécutif') {
	$validerDe = 1;
}



$enregistrer = 'oui';

if (isset($idModif)) {
	if ($statut == 'Encours')
		$enregistrer = 'oui';
	else
		$enregistrer = 'non';
} else {
	$enregistrer = 'oui';
}
$readOnly = '';
$disabled = '';

if ($enregistrer == 'non') {
	$readOnly = 'readOnly';
	$disabled = 'disabled';
}
/*if($Udemandeur!=$_SESSION['util_gda_idUser'] && isset($idModif)){
	$readOnly='readOnly';
	$disabled='disabled';
}*/





?>
<form name="formulaire" id="formulaire" method="post">
	<table width="100%">

		<tr>
			<th style="width: 14%;text-decoration: underline;" scope="row">Demande :</th>
			<td colspan="2" style="width: 33%; color: #840A2C;font-weight: bold" id="Ureference">
				<label style="float: left;font-weight: bold;margin-right: 50;margin-left: 50">
					<input <?= $disabled ?> type="radio" value="CONGE" name="Udemande" <?= ($Udemande == 'CONGE') ? 'checked' : '' ?>> CONGE </label>
				<label style="float: left;font-weight: bold">
					<input <?= $disabled ?> type="radio" value="RECUPERATION" name="Udemande"
						<?= ($Udemande == 'RECUPERATION') ? 'checked' : '' ?>> RECUPERATION </label>
			</td>
			<td style="width: 20%"></td>
			<td colspan="2" style="width: 33%">
				<?php if ($validerDc == 1) { ?>
					<div id="validDc" class="button adroite">
						<input type="image" src="<?= URL_APP ?>images/valide.png" tabindex="0" align="absmiddle"
							style="margin-right:5px" form="formulaire_v"> Validation des droits de congés
					</div>
					<div class="button adroite impr" id="Imprimer" data-id="avec" <?php
					if (!isset($idModif))
						echo 'style="display:none"';
					?>>
						<img src="<?= URL_APP; ?>images/print.png" align="absmiddle" style="margin-right:5px"> Imprimer
					</div>
				<?php }
				if ($validerRp == 1) { ?>
					<div id="validRp" class="button adroite">
						<input type="image" src="<?= URL_APP ?>images/valide.png" tabindex="0" align="absmiddle"
							style="margin-right:5px" form="formulaire_v"> Valider RP
					</div>
				<?php }
				if ($validerTg == 1) { ?>
					<div id="validTg" class="button adroite">
						<input type="image" src="<?= URL_APP ?>images/valide.png" tabindex="0" align="absmiddle"
							style="margin-right:5px" form="formulaire_v"> Valider TG
					</div>
				<?php }
				if ($validerDe == 1) { ?>
					<div id="validDe" class="button adroite">
						<input type="image" src="<?= URL_APP ?>images/valide.png" tabindex="0" align="absmiddle"
							style="margin-right:5px" form="formulaire_v"> Valider DE
					</div>
				<?php } ?>

			</td>
		</tr>
		<tr>
			<th style="width: 14%" scope="row">Demandeur :
				<input type="hidden" name="idModif" id="idModif" value="<?= @$idModif; ?>">
			</th>
			<td style="width: 20%">
				<select <?= $disabled ?> <?= $disabledDemandeur ?> id="Udemandeur" name="Udemandeur" required
					style="width:80%">
					<option value=""></option>
					<?php
					$req_devise = 'select id,nom from utilisateur';
					$sql_devise = mysql_query($req_devise);
					while ($rs = mysql_fetch_object($sql_devise)) {
						if ($Udemandeur == $rs->id)
							$sel = 'selected';
						else
							$sel = '';
						echo '<option value= "' . $rs->id . '" ' . $sel . ' > ' . $rs->nom . ' </option>';
					}
					?>
				</select>
				<?php if ($isModif) { ?>
					<input type="hidden" name="Udemandeur" value="<?= $Udemandeur ?>">
				<?php } ?>
			</td>
			<th style="width: 13%" scope="row">Fonction :</th>
			<td style="width: 20%">
				<select readonly disabled id="Ufonction" name="Ufonction" style="width:80%">

					<option value=""></option>
					<?php
					$req_devise = 'select fonction from utilisateur';
					$sql_devise = mysql_query($req_devise);

					while ($rs = mysql_fetch_object($sql_devise)) {
						if ($Ufonction == $rs->fonction)
							$sel = 'selected';
						else
							$sel = '';
						echo '<option value= "' . $rs->fonction . '" ' . $sel . ' > ' . $rs->fonction . ' </option>';
					}
					?>
				</select>
			</td>
			<th scope="row" style="width: 13%">Département :
			<td style="width: 20%">
				<select readonly disabled id="Upole" name="Upole" style="width:80%">

					<option value=""></option>
					<?php
					$req_devise = 'select id,designation from departement';
					$sql_devise = mysql_query($req_devise);
					while ($rs = mysql_fetch_object($sql_devise)) {
						if ($Upole == $rs->id)
							$sel = 'selected';
						else
							$sel = '';
						echo '<option value= "' . $rs->id . '" ' . $sel . '  > ' . $rs->designation . ' </option>';
					}
					?>
				</select>
			</td>
		</tr>
		<tr>
			<th scope="row" style="width: 14%">Droit aux congés au titre de l’année en cours :
			<td style="width: 20%">
				<input disabled name="UdroitConges" type="number" id="UdroitConges" value="<?= $UdroitConges; ?>"
					style="width:80%">
			</td>
			<th scope="row" style="width: 13%">Journées de récupération :
			<td style="width: 20%">
				<input disabled name="UjournRecup" type="number" id="UjournRecup" value="<?= $UjournRecup; ?>"
					style="width:80%">
			</td>
			<th scope="row" style="width: 13%">Total :</th>
			<td style="width: 20%">
				<input disabled name="Utotal" type="number" id="Utotal" value="<?= $Utotal; ?>" style="width:80%">
			</td>
		</tr>
		<?php if ($isModif) { ?>
			<tr>
				<th scope="row" style="width: 14%">Droit aux congés (Avant cette demande) :
				<td style="width: 20%">
					<input disabled name="UdroitCongesAvant" type="number" id="UdroitCongesAvant"
						value="<?= @$UdroitCongesAvant ?>" style="width:80%">
				</td>
				<th scope="row" style="width: 13%">Journées de récupération (Avant cette demande) :
				<td style="width: 20%">
					<input disabled name="UjournRecupAvant" type="number" id="UjournRecupAvant"
						value="<?= @$UjournRecupAvant ?>" style="width:80%">
				</td>
				<th scope="row" style="width: 13%">Solde congés total (Avant cette demande):</th>
				<td style="width: 20%">
					<input disabled name="UtotalaAvant" type="number" id="UtotalaAvant" value="<?= @$UtotalAvant ?>"
						style="width:80%">
				</td>
			</tr>
		<?php } ?>
		<tr>
			<th colspan="2" style="width: 34%;text-decoration: underline;">Durée :</th>
			<td colspan="4" style="width: 66%"></td>
		</tr>
		<tr>
			<th style="width: 14%">Date Du :</th>
			<td style="width: 20%">
				<input <?= $readOnly ?> name="UdateDu" required class="duree" type="date" id="UdateDu"
					value="<?= $UdateDu; ?>" style="width:80%">
			</td>
			<th style="width: 13%">Date Au :</th>
			<td style="width: 20%">
				<input <?= $readOnly ?> name="UdateAu" class="duree" required type="date" id="UdateAu"
					value="<?= $UdateAu; ?>" style="width:80%">
			</td>
			<th style="width: 13%">Nombre de jours:</th>
			<td style="width: 20%">
				<input readonly name="UnbrJ" required type="number" id="UnbrJ" value="<?= $UnbrJ; ?>" style="width:80%">
			</td>
		</tr>
		
		<tr>
			<th scope="row" style="width: 14%">Date de reprise :
			<td style="width: 20%">
				<input readonly <?= $readOnly ?> name="UdateReprise" required type="date" id="UdateReprise"
					value="<?= $UdateReprise; ?>" style="width:80%">
			</td>
			<th scope="row" style="width: 13%">Interim :
			<td style="width: 20%">
				<select <?= $disabled ?> id="Uinterim" name="Uinterim" required style="width:80%">
					<option value=""></option>
					<?php
					$req_devise = 'select id,nom from utilisateur';
					$sql_devise = mysql_query($req_devise);
					while ($rs = mysql_fetch_object($sql_devise)) {
						if ($Uinterim == $rs->id)
							$sel = 'selected';
						else
							$sel = '';
						echo '<option value= "' . $rs->id . '" ' . $sel . ' > ' . $rs->nom . ' </option>';
					}
					?>
				</select>
			</td>
			<th scope="row" style="width: 13%">&nbsp;</th>
			<td style="width: 20%">&nbsp;

			</td>
		</tr>
		<?php if ($_SESSION['util_gda_idDept'] == 11)
			$readOnly = ''; ?>

		<tr>
			<td colspan="6">&nbsp;</td>
		</tr>
		<tr>
			<th scope="row">&nbsp;</th>
			<td>&nbsp;</td>
			<th scope="row">&nbsp;</th>
			<td>&nbsp;</td>
			<th scope="row">
				<?php
				if ($enregistrer == 'oui') {
					?>
					<input type="submit" name="enregistrer" id="enregistrer" value="Enregistrer"
						class="btn btn-default adroite">
					<?php
				}
				?>
			</th>
			<td>&nbsp;</td>
		</tr>


	</table>


</form>


<script language="javascript">
	$(function () {

		$("#Imprimer").click(function (e) {
			var w = screen.width;
			var h = screen.height;
			var idModif = $("#idModif").val();
			window.open("conge/pdf/demande_conge.pdf.php?fichier=op&idModif=" + idModif, "Impression Demande congé", "menubar=no, status=no, scrollbars=yes, menubar=no, width=" + w + ", height=" + h + "");
		});

		$("#formulaire").submit(function () {
			idModif = $("#idModif").val();
			Udemande = $("input[name='Udemande']:checked").val();
			Udemandeur = $("#Udemandeur").val();
			Ufonction = $("#Ufonction").val();
			UdateDu = $("#UdateDu").val();
			UdateAu = $("#UdateAu").val();
			UnbrJ = $("#UnbrJ").val();
			UdateReprise = $("#UdateReprise").val();
			Uinterim = $("#Uinterim").val();
			UdroitConges = $("#UdroitConges").val();
			UjournRecup = $("#UjournRecup").val();
			Utotal = $("#Utotal").val();
			Upole = $("#Upole").val();


			var Udemande = $("input[name='Udemande']:checked").val();
			if (typeof Udemande === "undefined") {
				messageBox("Veuillez choisir le type de demande : CONGÉ ou RÉCUPÉRATION", 'images/err.png', 'err');
				return false;
			}
			var UdateDu = $("#UdateDu").val();
			var UdateAu = $("#UdateAu").val();

			if (UdateDu !== '' && UdateAu !== '') {
				var dateDu = new Date(UdateDu);
				var dateAu = new Date(UdateAu);

				if (dateDu > dateAu) {
					messageBox("La date de début ne peut pas être postérieure à la date de fin", 'images/err.png', 'err');
					return false;
				}
			}
			if (parseFloat($("#UnbrJ").val()) <= 0) {
				messageBox("Le nombre de jours doit être supérieur à zéro", 'images/err.png', 'err');
				return false;
			}


			//Ubc = ($("[name=Ubc]").is(':checked')==true)?1:0;
			//Udevis = ($("[name=Udevis]").is(':checked')==true)?1:0;
			$.post("conge/ajax/demande_conges.ajax.php", {
				idModif: idModif,
				Udemande: Udemande,
				Udemandeur: Udemandeur,
				Ufonction: Ufonction,
				UdateDu: UdateDu,
				UdateAu: UdateAu,
				UnbrJ: UnbrJ,
				UdateReprise: UdateReprise,
				Uinterim: Uinterim,
				UdroitConges: UdroitConges,
				UjournRecup: UjournRecup,
				Utotal: Utotal,
				Upole: Upole
			},
				function (data) {

					if ((data.erreur != null && data.erreur != '')) {
						messageBox(data.erreur, 'images/err.png', 'err');
					} else {
						messageBox(data.message, 'images/valide.png', 'information');
						/*$("#idModif").val(data.idModif);
						$("#Ureference").html(data.idModif);*/
						setTimeout(
							function () {
								chercher('1', '');
								$("#message").fadeOut('slow');
								$("#box-background").fadeOut('slow');
							}, 2000);
					}
				}, "json");
			//$(".anim").fadeOut('slow');
			return false;
		});

		$('.Upersonnes').select2({
			scrollAfterSelect: true
		});


		var UdemandeurInit = $("#Udemandeur").val();
		if (UdemandeurInit !== '') {

			$.post("conge/ajax/demandeur.infos.ajax.php", {
				Udemandeur: UdemandeurInit
			}, function (data) {

				if (data.erreur && data.erreur !== '') {
					messageBox(data.erreur, 'images/err.png', 'err');
					return;
				}

				$("#Ufonction").val(data.fonction);
				$("#Upole").val(data.pole);

				var conge = parseFloat(data.conge) || 0;
				var recup = parseFloat(data.recuperation) || 0;

				$("#UdroitConges").val(conge);
				$("#UjournRecup").val(recup);
				$("#Utotal").val(conge + recup);

				$("#UdroitCongesAvant").val(parseFloat(data.droitCongesAvant) || 0);
				$("#UjournRecupAvant").val(parseFloat(data.journRecupAvant) || 0);
				$("#UtotalaAvant").val(parseFloat(data.totalAvant) || 0);

			}, "json");
		}

		$("#Udemandeur").change(function () {

			var Udemandeur = $(this).val();
			if (Udemandeur === '') return;

			$.post("conge/ajax/demandeur.infos.ajax.php", {
				Udemandeur: Udemandeur
			}, function (data) {

				if (data.erreur && data.erreur !== '') {
					messageBox(data.erreur, 'images/err.png', 'err');
					return;
				}

				// ===== Infos utilisateur
				$("#Ufonction").val(data.fonction);
				$("#Upole").val(data.pole);

				// ===== Soldes
				var conge = parseFloat(data.conge) || 0;
				var recup = parseFloat(data.recuperation) || 0;

				$("#UdroitConges").val(conge);
				$("#UjournRecup").val(recup);
				$("#Utotal").val(conge + recup);

				// Soldes "Avant"
				$("#UdroitCongesAvant").val(parseFloat(data.droitCongesAvant) || 0);
				$("#UjournRecupAvant").val(parseFloat(data.journRecupAvant) || 0);
				$("#UtotalaAvant").val(parseFloat(data.totalAvant) || 0);


			}, "json");
		});

		$("#UdateDu").change(function () {
			var dateDu = $(this).val();

			if (dateDu !== '') {
				// Bloquer les dates avant Date Du
				$("#UdateAu").attr("min", dateDu);

				// Si Date Au est déjà inférieure, on la vide
				if ($("#UdateAu").val() < dateDu) {
					$("#UdateAu").val('');
				}
			}
		});

		$("#UdateAu").change(function () {
			var dateDu = $("#UdateDu").val();
			var dateAu = $(this).val();
			var demandeur = $("#Udemandeur").val();

			if (dateDu === '' || dateAu === '') return;

			// Vérification de cohérence
			if (new Date(dateDu) > new Date(dateAu)) {
				messageBox("La date de début ne peut pas être postérieure à la date de fin", 'images/err.png', 'err');
				$(this).val(''); // on vide Date Au
				return;
			}

			// AJAX pour calcul durée + date reprise
			$.post("conge/ajax/calcul_duree_conge.ajax.php", {
				dateDu: dateDu,
				dateAu: dateAu,
				demandeur: demandeur
			}, function (data) {
				if (data.erreur) {
					messageBox(data.erreur, 'images/err.png', 'err');
					return;
				}

				$("#UnbrJ").val(data.nbrJ);
				$("#UdateReprise").val(data.dateReprise);
			}, "json");
		});

		// $("#validRp").click(function() {
		// 	idModif = $("#idModif").val();
		// 	$.confirm({
		// 		title: 'Validation Demande de congé',
		// 		text: "Voulez vous vraiment Valider la demande de congé ?<br>",
		// 		confirm: function(button) {
		// 			messageBox('Patientez SVP...', 'images/ajax.loader.gif', 'loading');
		// 			$.post("conge/ajax/validation.dc.ajax.php", {
		// 					idValidRp: idModif
		// 				},
		// 				function(data) {
		// 					if ((data.erreur != null && data.erreur != '')) {
		// 						messageBox(data.erreur, 'images/err.png', 'err');
		// 						return false;
		// 					} else {
		// 						messageBox(data.message, 'images/valide.png', 'information');
		// 						setTimeout(
		// 							function() {
		// 								chercher('1', '');

		// 								$("#message").fadeOut('slow');
		// 								$("#box-background").fadeOut('slow');
		// 							}, 2000);
		// 					}
		// 				}, "json");
		// 		} //========end confirm
		// 	});
		// });

		// $("#validTg").click(function() {
		// 	idModif = $("#idModif").val();
		// 	$.confirm({
		// 		title: 'Validation Demande de congé',
		// 		text: "Voulez vous vraiment Valider la demande de congé ?<br>",
		// 		confirm: function(button) {
		// 			messageBox('Patientez SVP...', 'images/ajax.loader.gif', 'loading');
		// 			$.post("conge/ajax/validation.dc.ajax.php", {
		// 					idValidTg: idModif
		// 				},
		// 				function(data) {
		// 					if ((data.erreur != null && data.erreur != '')) {
		// 						messageBox(data.erreur, 'images/err.png', 'err');
		// 						return false;
		// 					} else {
		// 						messageBox(data.message, 'images/valide.png', 'information');
		// 						setTimeout(
		// 							function() {
		// 								chercher('1', '');
		// 								$("#message").fadeOut('slow');
		// 								$("#box-background").fadeOut('slow');
		// 							}, 2000);
		// 					}
		// 				}, "json");
		// 		} //========end confirm
		// 	});
		// });

		// $("#validDe").click(function() {
		// 	idModif = $("#idModif").val();
		// 	$.confirm({
		// 		title: 'Validation Demande de congé',
		// 		text: "Voulez vous vraiment Valider la demande de congé ?<br>",
		// 		confirm: function(button) {
		// 			messageBox('Patientez SVP...', 'images/ajax.loader.gif', 'loading');
		// 			$.post("conge/ajax/validation.dc.ajax.php", {
		// 					idValidDe: idModif
		// 				},
		// 				function(data) {
		// 					if ((data.erreur != null && data.erreur != '')) {
		// 						messageBox(data.erreur, 'images/err.png', 'err');
		// 						return false;
		// 					} else {
		// 						messageBox(data.message, 'images/valide.png', 'information');
		// 						setTimeout(
		// 							function() {
		// 								chercher('1', '');
		// 								$("#message").fadeOut('slow');
		// 								$("#box-background").fadeOut('slow');
		// 							}, 2000);
		// 					}
		// 				}, "json");
		// 		} //========end confirm
		// 	});
		// });

		// $("#validDc").click(function() {
		// 	idModif = $("#idModif").val();
		// 	UdroitConges = $("#UdroitConges").val();
		// 	UjournRecup = $("#UjournRecup").val();
		// 	Utotal = $("#Utotal").val();
		// 	if (UdroitConges >= 0 && UjournRecup > 0) {

		// 		$.confirm({
		// 			title: 'Demande de congé',
		// 			text: "Voulez vous vraiment valider le droit aux congés ?<br>",
		// 			confirm: function(button) {
		// 				messageBox('Patientez SVP...', 'images/ajax.loader.gif', 'loading');
		// 				$.post("conge/ajax/validation.dc.ajax.php", {
		// 						idValidDc: idModif,
		// 						UdroitConges: UdroitConges,
		// 						UjournRecup: UjournRecup,
		// 						Utotal: Utotal
		// 					},
		// 					function(data) {
		// 						if ((data.erreur != null && data.erreur != '')) {
		// 							messageBox(data.erreur, 'images/err.png', 'err');
		// 							return false;
		// 						} else {
		// 							messageBox(data.message, 'images/valide.png', 'information');
		// 							setTimeout(
		// 								function() {
		// 									chercher('1', '');
		// 									$("#message").fadeOut('slow');
		// 									$("#box-background").fadeOut('slow');
		// 								}, 2000);
		// 						}
		// 					}, "json");
		// 			} //========end confirm
		// 		});
		// 	} else {
		// 		messageBox('Veuillez remplir le droit aux congés', 'images/err.png', 'err');
		// 		return false;
		// 	}
		// });

		// $("#email_notify").click(function() {
		// 	idModif = $("#idModif").val();
		// 	qui = $(this).attr('data-id');
		// 	$.confirm({
		// 		title: 'Notification',
		// 		text: "Envoyer une notification, Pour signer l'OP?",
		// 		confirm: function(button) {
		// 			messageBox('Patientez SVP...', 'images/ajax.loader.gif', 'loading');
		// 			$.post("conge/ajax/notifier.op.ajax.php", {
		// 					demande: idModif,
		// 					qui: qui
		// 				},
		// 				function(data) {
		// 					if ((data.erreur != null && data.erreur != '')) {
		// 						messageBox(data.erreur, 'images/err.png', 'err');
		// 					} else {
		// 						messageBox(data.message, 'images/valide.png', 'information');
		// 						setTimeout(
		// 							function() {
		// 								chercher('1', '');
		// 								$("#message").fadeOut('slow');
		// 								$("#box-background").fadeOut('slow');
		// 							}, 5000);
		// 					}
		// 				}, "json");
		// 		} //========end confirm
		// 	});
		// });

	})
</script>