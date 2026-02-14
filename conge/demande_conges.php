<script type="text/javascript">
	$(function() {

		$('select').select2({
			scrollAfterSelect: true
		});
		$("#liste").ready(function() {
			chercher('1', '');
		});
		$("#liste").on("click", "[name=Modifier]", function() {
			cl = this.id;
			modifUser(cl);
		});
		$("#liste").on("click", "[name=Supprimer]", function() {
			id = this.id;
			$.confirm({
				text: "<strong style=\"color:red;\">Attention</strong><br>Voulez vous vraiment supprimer la ligne ?",
				confirm: function(button) {
					$.post("conge/ajax/demande_conges.ajax.php", {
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
			});
		});
		$("#rechercher").submit(function() {
			chercher('1', '');
			return false;
		});

		$(document).on('change', 'select.filtre', function() {
			chercher(1, '');
		});


		$("#ajout").click(function() {
			afficher_pop('Ajout Congé', "conge/includes/demande_conges.inc.php", 'page');
		});
	});

	function chercher(page, tri) {
		Rdemandeur = $("#Rdemandeur").val();
		Rdemande = $("#Rdemande").val();
		Rfonction = $("#Rfonction").val();
		Rpole = $("#Rpole").val();
		RdateDu = $("#RdateDu").val();
		RdateAu = $("#RdateAu").val();
		RdateRep = $("#RdateRep").val();
		Rinterim = $("#Rinterim").val();
		Rstatut = $("#Rstatut").val();
		loadingTable(11, 'Patientez svp ..', 'images/ajax.loader.gif', '#lesdonnees');
		$.post("conge/ajax/demande_conges.list.ajax.php", {
				page: page,
				Tri: tri,
				Rdemandeur: Rdemandeur,
				Rdemande: Rdemande,
				Rfonction: Rfonction,
				Rpole: Rpole,
				RdateDu: RdateDu,
				RdateAu: RdateAu,
				RdateRep: RdateRep,
				Rinterim: Rinterim,
				Rstatut: Rstatut
			},
			function(data) {
				if (data.erreur != null && data.erreur != '') {
					messageBox(data.erreur, 'images/err.png', 'err');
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

	function modifUser(id) {
		afficher_pop('Modification Congé', "conge/includes/demande_conges.inc.php?idModif=" + id, 'page');
	}
</script>
<div id="corp">
	<div style="width:100%">
		<div id="title">
			<?= titrePage($_GET['nop']); ?> [ <span id="nbreEnr"> </span> ]
		</div>
		<div id="ajout" class="button adroite">
			<img src="images/add.png" align="absmiddle" style="margin-right:5px"> Ajouter
		</div>
	</div>
	<div class="table-scroll-wrapper">
	<table width="100%" id="liste" cellspacing="0" class="big-list">
		<tr>
			<th style="width: 10%" class="trier" id="demandeurNom" scope="ASC">Demandeur</th>
			<th style="width: 10%" class="trier" id="demande" scope="ASC">Demande</th>
			<th style="width: 10%" class="trier" id="fonction" scope="ASC">Fonction</th>
			<th style="width: 10%" class="trier" id="pole" scope="ASC">département</th>
			<th style="width: 8%" class="trier" id="dateDu" scope="ASC">Date du</th>
			<th style="width: 8%" class="trier" id="dateAu" scope="DESC">Date au</th>
			<th style="width: 10%" class="trier" id="nbrJ" scope="ASC">nbr jours</th>
			<th style="width: 10%" class="trier" id="dateReprise" scope="ASC">Date de reprise</th>
			<th style="width: 10%" class="trier" id="interimNom" scope="ASC">intérim</th>
			<th style="width:6%" class="trier" id="statut" scope="ASC">Statut</th>
			<th></th>
		</tr>
		<tr>
			<td>
				<select id="Rdemandeur" name="Rdemandeur" style="width:80%" class="filtre">
					<option value="">&nbsp;</option>
					<?php
					$req_devise = 'select id,nom from utilisateur';
					$sql_devise = mysql_query($req_devise);
					while ($rs = mysql_fetch_object($sql_devise)) {
						echo '<option value= "' . $rs->id . '"  > ' . $rs->nom . ' </option>';
					}
					?>
				</select>
			</td>
			<td>
				<select id="Rdemande" name="Rdemande" style="width:80%" class="filtre">
					<option value="">&nbsp;</option>
					<option value="CONGE">CONGE</option>
					<option value="RECUPERATION">RECUPERATION</option>
				</select>
			</td>
			<td>
				<input type="text" id="Rfonction" form="rechercher" name="Rfonction" style="width: 80%">
			</td>
			<td>
				<select id="Rpole" name="Rpole" style="width:80%" class="filtre">
					<option value="">&nbsp;</option>
					<?php
					$req_devise = 'select id,designation from departement';
					$sql_devise = mysql_query($req_devise);
					while ($rs = mysql_fetch_object($sql_devise)) {
						echo '<option value= "' . $rs->id . '"  > ' . $rs->designation . ' </option>';
					}
					?>
				</select>
			</td>
			<td>
				<input type="date" id="RdateDu" form="rechercher" name="RdateDu" style="width: 80%">
			</td>
			<td>
				<input type="date" id="RdateAu" form="rechercher" name="RdateAu" style="width:80%">
			</td>
			<td>
			</td>
			<td>
				<input type="date" id="RdateRep" form="rechercher" name="RdateRep" style="width:80%">
			</td>
			<td>
				<select id="Rinterim" name="Rinterim" style="width:80%" class="filtre">
					<option value="">&nbsp;</option>
					<?php
					$req_devise = 'select id,nom from utilisateur';
					$sql_devise = mysql_query($req_devise);
					while ($rs = mysql_fetch_object($sql_devise)) {
						echo '<option value= "' . $rs->id . '"  > ' . $rs->nom . ' </option>';
					}
					?>
				</select>
			</td>
			<td>
				<select id="Rstatut" class="actualiser" style="width:100%" class="filtre">
					<option value="">&nbsp;</option>
					<option value="Encours">Encours</option>
					<option value="Valide DC">Validé par DC</option>
					<option value="Valide RP">Validé par RP</option>
					<option value="Valide TG">Validé par TG</option>
					<option value="Valide DE">Validé par DE</option>
				</select>
			</td>
			<td>
				<form name="rechercher" id="rechercher" method="post">
					<input src="images/loop.gif" type="image" title="Rechercher" class="btn btn-default">
				</form>
			</td>
		</tr>

		<tbody id="lesdonnees">
			<tr>
				<td colspan="16" style="text-align:center;">
					<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun enregistrement à afficher
				</td>
			</tr>
		</tbody>

		<tfoot>
			<tr>
				<td colspan="16" style="text-align:center;border-top:1px dotted #000;padding-left:50px;padding-right:50px;">
					<img src="images/buttons/premier.png" id="premier" title="premier" name="pg" align="absmiddle" class="pg" />
					<img src="images/buttons/precedent.png" id="precedent" title="precedent" name="pg" align="absmiddle" class="pg" />
					<select name="pges" id="pages" style="border:1px #09C solid;width:45px">
					</select>
					<img src="images/buttons/suivant.png" id="suivant" title="suivant" name="pg" align="absmiddle" class="pg" />
					<img src="images/buttons/dernier.png" id="dernier" title="dernier" name="pg" align="absmiddle" class="pg" />
				</td>
			</tr>
		</tfoot>
	</table>
	</div>

</div>
