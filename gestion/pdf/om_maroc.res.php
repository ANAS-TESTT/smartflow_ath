<?php
//=========================
extract($_GET);
if (isset($idModif)) {

	$query_modif = mysql_query("SELECT u.*,p.nom nomDemandeur,d.designation nomDepartement,sign.nom signataire,sign.fichier_signature,
								CASE WHEN vd.nom_vehicule IS NULL THEN  u.marqueV ELSE vd.nom_vehicule END v_dem,
								va.nom_vehicule v_accord
								FROM ordre_mission u
								LEFT JOIN utilisateur p ON u.demandeur=p.id
								LEFT JOIN departement d ON u.pole=d.id
								LEFT JOIN utilisateur sign ON sign.id=u.idValidDe
								LEFT JOIN vehicule vd ON vd.immatricule=u.veh_demande
								LEFT JOIN vehicule va ON va.immatricule=u.veh_accorde
								WHERE u.id=" . $idModif);
	echo mysql_error();
	if ($user = mysql_fetch_object($query_modif)) {
		$Urefda = ($user->om);
		$Udemandeur = ($user->demandeur);
		$Usignataire=$user->signataire;
		$fichier_signature=$user->fichier_signature;
		$Ufonction = ($user->fonction);
		$Ucollaborateur = ($user->collaborateur);
		$UfonctionCollaborateur = ($user->fonctionCollaborateur);
		$Upole = ($user->pole);
		$Upays = ($user->pays);
		$Uville = ($user->ville);
		$Uville_depart = ($user->ville_depart);
		$Ulieu = ($user->destination);
		$UdateDu = ($user->date_du);
		$UdateAu = ($user->date_au);
		$Uobjet = ($user->objet);
		$Uduree = ($user->duree);
		$UdotationJ = ($user->dotation_journ);
		$Uhebergement = ($user->hebergement);
		$UdotationT = ($user->dotation_total);
		$Umoyen = ($user->moyen_transport);
		$UdateVehD = ($user->date_veh_du);
		$UdateVehA = ($user->date_veh_au);
		$Upersonnes = ($user->presonnes_transp);
		$UvehDem = ($user->v_dem);
		$UvehAcc = ($user->v_accord);
		$idCreate = ($user->idCreate);
		$statut = ($user->statut);
		$UobservationRa = ($user->observation_ra);
		$UnomDemandeur = ($user->nomDemandeur);
		$UnomDepartement = ($user->nomDepartement);
		$personnes = explode(',', $Upersonnes);
		$Udevise = ($user->devise);
		$Umarque = ($user->marqueV);
		$Upuissance = ($user->puissanceFiscale);
		$UpersonnesAutres = ($user->personnesAutres);
	}
}
?>

<page orientation="portrait" backtop="80mm" backbottom="5mm" backleft="0mm" backright="0mm" style="font-family:Arial, Helvetica, sans-serif">
	<page_header>
		<table style="width: 100%; margin-top:40px;padding:0px 25px;">
			<tr>
				<td style="text-align: left;	width: 67%; vertical-align:bottom;font-size:20px;text-transform:uppercase">
					<img src="../../images/logof.png" style="height:105px;width:auto">
				</td>
				<td style="text-align: right;	width: 33%; vertical-align:bottom;font-weight:bold;"></td>
			</tr>
		</table>
		<table style="width: 100%;margin-top:40px;padding:0px 30px;">
			<td style="width:33%;text-align: left;font-size: 18px"><?= $Urefda ?></td>
			<td style="width:33%"></td>
			<td style="width:33%;text-align: right;font-size: 16px">Rabat, le <?= date('d/m/Y') ?> </td>

		</table>

		<h1 style="margin-top:60px;text-align: center;font-size: 22px;text-decoration: underline">Ordre de mission</h1>


	</page_header>
	<page_footer>
	</page_footer>

	<p style="padding:0px 30px; font-size: 16px;font-weight:bold">Nom et Prénom :
		<span style="margin-left: 5px;font-size: 16px;font-weight:700"><?= $Udemandeur > 0 ? mb_strtoupper($UnomDemandeur,'UTF-8') : mb_strtoupper($Ucollaborateur,'UTF-8') ?></span>
	</p>
	<p style="padding:0px 30px;margin-top: -5px; font-size: 16px;font-weight:bold">Fonction : <span style="margin-left: 5px;font-size: 16px;font-weight:700"><?= $Udemandeur > 0 ? mb_strtoupper($Ufonction,'UTF-8') : mb_strtoupper($UfonctionCollaborateur,'UTF-8') ?></span></p>
	
		<p style="padding:0px 30px;margin-top: -5px; font-size: 16px;font-weight:bold">Pôle : <span style="margin-left: 5px;font-size: 16px;font-weight:700"><?= mb_strtoupper($UnomDepartement,'UTF-8') ?></span></p>
	
	<br>
	<br>
	<p style="padding:0px 30px;margin-top: -5px; font-size: 16px;font-weight:bold">Doit se rendre &agrave; :<span style="margin-left: 5px;font-size: 16px;font-weight:700"><?= mb_strtoupper($Ulieu,'UTF-8') . ' - ' . mb_strtoupper($Uville,'UTF-8') ?></span></p>
	<p style="padding:0px 30px;margin-top: -5px; font-size: 16px;font-weight:bold">Ville départ :
		<span style="margin-left: 5px;font-size: 16px;font-weight:700"><?= mb_strtoupper($Uville_depart,'UTF-8') ?></span></p>
	
	<p style="padding:0px 30px;margin-top: -5px; font-size: 16px;font-weight:bold">Dates de mission :<span style="margin-left: 5px;font-size: 16px;font-weight:700">Du <?= DateFormatingN($UdateDu) ?> Au <?= DateFormatingN($UdateAu) ?></span></p>
	<p style="padding:0px 30px;margin-top: -5px; font-size: 16px;font-weight:bold">Durée de la mission :<span style="margin-left: 5px;font-size: 16px;font-weight:700"><?= $Uduree . ' jour'.(($Uduree>1)?'s':'') ?></span></p>
	<p style="padding:0px 30px;margin-top: -5px; font-size: 16px;font-weight:bold;">Objet de la mission :<span style="margin-left: 5px;font-size: 16px;font-weight:700"><?= mb_strtoupper($Uobjet,'UTF-8') ?></span></p>
	<br>
	<br>
	<p style="padding:0px 30px;margin-top: -5px; font-size: 16px;font-weight:bold;">Moyen de transport utilisé :<span style="margin-left: 5px;font-size: 16px;font-weight:700"><?= mb_strtoupper($Umoyen,'UTF-8') ?></span></p>
	<?php if ($Umoyen == 'vehicule personnel') : ?>
		<p style="padding: 0px 70px;margin-top: -5px; font-size: 16px;font-weight:600;"> • Marque : <span style="margin-left: 5px;font-size: 16px;font-weight:700"><?= mb_strtoupper($Umarque,'UTF-8') ?></span></p>
		<p style="padding: 0px 70px;margin-top: -5px; font-size: 16px;font-weight:600;"> • Puissance fiscale : <span style="margin-left: 5px;font-size: 16px;font-weight:700"><?= mb_strtoupper($Upuissance,'UTF-8') ?></span></p>
	<?php elseif ($Umoyen == 'vehicule de service') : ?>
		<p style="padding: 0px 70px;margin-top: -5px; font-size: 16px;font-weight:600;"> • Durée de la mise à disposition :
			<span style="margin-left: 5px;font-size: 16px;font-weight:700">Du <?= DateFormatingN($UdateVehD) ?> </span><span style="margin-left: 5px;font-size: 16px;font-weight:700">Au <?= DateFormatingN($UdateVehA) ?></span>
		</p>
		<p style="padding: 0px 70px;margin-top: -5px; font-size: 16px;font-weight:600;"> • Véhicule demandé : <span style="margin-left: 5px;font-size: 16px;font-weight:700"><?= mb_strtoupper($UvehDem,'UTF-8') ?></span></p>
		<p style="padding: 0px 70px;margin-top: -5px; font-size: 16px;font-weight:600;"> • Véhicule accordé : <span style="margin-left: 5px;font-size: 16px;font-weight:700"><?= mb_strtoupper($UvehAcc,'UTF-8') ?></span></p>
	<?php endif; ?>
	<br>

	<?php if ($Umoyen == 'vehicule personnel' || $Umoyen == 'vehicule de service') : ?>
		<p style="padding:0px 30px;margin-top: -5px; font-size: 16px;font-weight:bold;">Personnes Transportées :
			<span style="margin-left: 5px;font-size: 16px;font-weight:700">
				<?php
				
				if ($Upersonnes !='') {
					for ($i = 0; $i < count($personnes); $i++) {
						$rs = mysql_query("SELECT nom from utilisateur WHERE id=" . $personnes[$i]);
						$nom = mysql_fetch_object($rs);
						echo "$nom->nom ";
						if ($i != count($personnes) - 1) echo '- ';
					}
				}
				if($UpersonnesAutres !=''){
					echo ' - '.mb_strtoupper($UpersonnesAutres,'UTF-8');
				}
				?>
				
			</span>
		</p>
	<?php endif; ?>

		<p style="text-align: right;font-size: 16px;font-weight: bold;margin-right: 30px;padding-top: 30px;">
			Directeur Exécutif
		<?=($Usignataire!='')?'<br/>'.$Usignataire.'<br/><img src="'.URL_APP.'data/signatures/'.$fichier_signature.'" style="width:160px">':''?>
		</p>
</page>