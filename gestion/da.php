<?php
include('../includes/session.inc.php');
include('../includes/config.var.php');
include('../includes/config.inc.php');
//==============Permission sur la page
require_once('../includes/permission.class.inc.php');
require_once('../includes/permission.inc.php');
//echo $_SESSION['util_gda_validation'];
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>:: ::|| SmartFlow : DA || :: :: </title>
	<link rel="shortcut icon" href="<?= URL_APP; ?>images/favicon.png" type="image/ico" />
</head>

<body>
	<div id="conteneur">
		<div id="header">
			<?php
			include('../includes/head.inc.php');
			?>
			<script type="text/javascript" src="js/da.js?<?= date('His') ?>"></script>
			<script type="text/javascript" src="../styles/js/paginnation.js?<?= date('His') ?>"></script>
		</div>
		<?php
		include_once('../includes/entete.php');
		?>
		<div id="corp">
			<div id="letitre">
				<div id="title">
					<?= titrePage($_GET['no']); ?> [ <span id="nbreEnr"> </span> ]
				</div>
				<select id="Revenement" form="search" class="envoi" style="width:120px">
					<option value="">Evènement</option>
					<?php
					$query = mysql_query("SELECT * FROM evenement order by designation");
					while ($rech = mysql_fetch_object($query)) {
						echo "<option value='" . $rech->code . "' > " . $rech->code . " </option>";
					}
					?>
				</select>
				<select name="RchoixDate" id="RchoixDate" class="envoi" style="width: 100px">
					<option value="dateda">Date DA</option>
					<option value="dateSignerDE">Sign. DE</option>
				</select>
				<input type="date" form="search" id="rdated" name="rdated" value="" style="width:120px">
				Date Fin :
				<input type="date" id="rdatef" name="rdatedf" form="search" value="" style="width:120px">
				<input type="image" src="../images/loop.gif" name="env" id="env" form="search" class="btn btn-default" value="Rechercher">
				<div id="ajout" class="button adroite">
					<img src="<?= URL_APP; ?>images/add.png" align="absmiddle" style="margin-right:5px"> Nouveau
				</div>

				<div id="exporter" class="button adroite">
					<img src="<?= URL_APP; ?>images/xls.png" align="absmiddle" style="margin-right:5px"> Exporter
				</div>

			</div>
			<form name="search" id="search" method="post">



				<table width="100%" id="liste" cellspacing="0">
					<tr>
						<th class="trier" id="societe" scope="ASC">SOCIETE</th>
						<th style="width:10%" class="trier" id="refda" scope="ASC">Référence</th>		
						<th style="width:10%" class="trier" id="bl.typeAchat" scope="ASC">Type Achat</th>
						<th style="width:6%" class="trier" id="dateda" scope="ASC">Date</th>
						<th style="width:10%" class="trier" id="user" scope="ASC">Utilisateur</th>
						<th style="width:10%" class="trier" id="objet" scope="ASC">objet</th>
						<th style="width:10%" class="trier" id="frs" scope="ASC">Fournisseur</th>
						<th style="width:10%" class="trier" id="observationDE" scope="ASC">observation DE</th>
						<th style="width:10%" class="trier" id="total" scope="DESC">Total</th>
						<th style="width:6%" class="trier" id="dateSignerRP" scope="ASC">Statut</th>
						<th style="width:8%" class="trier" id="dateSignerDE" scope="ASC">Sign.</th>
						<?php
						if ($_SESSION['util_gda_controleGestion'] == 1) {
						?>
							<th style="width:8%" class="trier" id="termine" scope="ASC">Terminé</th>
						<?php
						}
						?>
						<th colspan="3">&nbsp;</th>
					</tr>
					<tr>
						<td><select name="Rste" id="Rste" style="width:98%" class="envoi">

								<option value="">&nbsp;</option>
								<?php
								$query_dne = mysql_query("SELECT s.*
									FROM societe s JOIN societe_utilisateur su ON s.id=su.idSoc
									WHERE su.idUser='" . $_SESSION['util_gda_idUser'] . "'");
								while ($dne = mysql_fetch_object($query_dne)) {
								?>
									<option value="<?= $dne->id; ?>"><?= $dne->RS; ?></option>
								<?php
								}
								?>
							</select>
						</td>

							

						<td>
							<select id="rTypeAchat" class="envoi" style="width:100%">
								<option value="">&nbsp;</option>
								<option value="Marchandise">Marchandises stockables</option>
								<option value="MarchandiseN">Marchandises non stockables</option>
								<option value="Prestation">Prestations de services</option>
							</select>
						</td>
						<td><input type="date" id="rdate" name="rdate" style="width:100%"></td>
						<td>
							<select id="rutilisateur" name="rutilisateur" style="width:100%">
								<option value="">&nbsp;</option>
								<?php
								$res_soc = mysql_query("SELECT idSoc FROM societe_utilisateur 
		WHERE idUser='" . $_SESSION['util_gda_idUser'] . "'");
								$i = mysql_num_rows($res_soc);
								$lessociete = '';
								$j = 0;
								while ($ret = mysql_fetch_object($res_soc)) {
									$j++;
									$lessociete .= $ret->idSoc;
									if ($j < $i) $lessociete .= ',';
								}
								if ($lessociete != '') {
									if ($Rste != '')
										$filtre_soc = "  bl.idSociete IN(" . $Rste . ")";
									else
										$filtre_soc = "  bl.idSociete IN(" . $lessociete . ")";
								} else {
									$filtre_soc = "  bl.idSociete = '" . $_SESSION['util_gda_idSociete'] . "'";
								}
								$query_remplir = mysql_query("SELECT DISTINCT c.*
						FROM utilisateur c JOIN bl_ent bl ON bl.idCreate=c.id
						WHERE $filtre_soc
						ORDER BY c.nom");
								while ($remplir = mysql_fetch_object($query_remplir)) {
								?>
									<option value="<?= $remplir->id; ?>"><?= $remplir->nom; ?></option>
								<?php
								}
								?>
							</select>
						</td>
						<td>
							<input type="text" id="robjet" name="robjet" style="width:100%">
						</td>
						<td>
							<select id="Rfrs" name="Rfrs" class="envoi" style="width:100%">
								<option value="">&nbsp;</option>
								<?php

								$res_soc = mysql_query("SELECT * FROM fournisseur ORDER BY NomFrs");
								$i = mysql_num_rows($res_soc);
								while ($remplir = mysql_fetch_object($res_soc)) {
								?>
									<option value="<?= ($remplir->codeFrs); ?>">
										<?= ($remplir->NomFrs); ?>
									</option>
								<?php
								} ?>
							</select>
						</td>
						<td></td>
						<td>
						</td>
						<td>
							<select id="rStatut" class="envoi" style="width:100%">
								<option value="">&nbsp;</option>
								<option value="brouillon">Brouillon</option>
								<option value="encours">Attente validation RP</option>
								<option value="validerRP">Attente validation CG</option>
								<option value="validerCG">Attente signature RP</option>
								<option value="signerRP">Attente signature DE</option>
								<option value="signerDE">Terminé</option>
							</select>
						</td>
						<td><select id="rSign" class="envoi" style="width:100%">
								<option value="">&nbsp;</option>
								<option value="Oui">Oui</option>
								<option value="Non">Non</option>
							</select></td>
						<?php
						if ($_SESSION['util_gda_controleGestion'] == 1) {
						?>
							<td><select id="rTermine" class="envoi" style="width:100%">
									<option value="">&nbsp;</option>
									<option value="Oui">Oui</option>
									<option value="Non">Non</option>
								</select></td>
						<?php
						}
						?>
						<td width="40" colspan="3" style="text-align: right">
							<input src="<?= URL_APP; ?>images/loop.gif" type="image" title="Rechercher" class="btn btn-default">
						</td>

					</tr>

					<tbody id="lesdonnees">

						<tr>

							<td colspan="16" style="text-align:center;">

								<img src="<?= URL_APP; ?>images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun compte à afficher

							</td>

						</tr>

					</tbody>

					<tfoot>

						<tr>

							<td colspan="16" style="text-align:center;border-top:1px dotted #000;padding-left:50px;padding-right:50px;">

								<img src="<?= URL_APP; ?>images/buttons/premier.png" id="premier" title="premier" name="pg" align="absmiddle" class="pg" />

								<img src="<?= URL_APP; ?>images/buttons/precedent.png" id="precedent" title="precedent" name="pg" align="absmiddle" class="pg" />

								<select name="pges" id="pages" style="border:1px #09C solid;width:45px">

								</select>

								<img src="<?= URL_APP; ?>images/buttons/suivant.png" id="suivant" title="suivant" name="pg" align="absmiddle" class="pg" />

								<img src="<?= URL_APP; ?>images/buttons/dernier.png" id="dernier" title="dernier" name="pg" align="absmiddle" class="pg" />

							</td>

						</tr>

					</tfoot>

				</table>

			</form>

		</div>





	</div>





	<div id="limage">





	</div>

	<div id="ledetail">

		<img src="<?= URL_APP; ?>images/close.png" title="Fermer" id='fermer' />



		<div id="lefichier" style="width:85%;left:6%;">



		</div>

	</div>



</body>

</html>