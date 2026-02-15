<?php
//=========================
extract($_GET);
if(isset($idModif)){
	
	$query_modif=mysql_query("SELECT u.*,p.nom nomDemandeur,d.designation nomDepartement,sign.nom signataire,sign.fichier_signature
								FROM ordre_mission u
								LEFT JOIN utilisateur p ON u.demandeur=p.id
								LEFT JOIN departement d ON p.idDepartement=d.id
								LEFT JOIN utilisateur sign ON sign.id=u.idValidDe
								WHERE u.id=".$idModif);
	if($user=mysql_fetch_object($query_modif)){
		$Urefda=($user->om);
		$Udemandeur=($user->demandeur);
		$Usignataire=$user->signataire;
		$fichier_signature=$user->fichier_signature;
		$Ufonction=($user->fonction);
		$Ucollaborateur = ($user->collaborateur);
		$UfonctionCollaborateur = ($user->fonctionCollaborateur);
		$Upole=($user->pole);
		$Upays=($user->pays);
		$Uville=($user->ville);
		$Ulieu=($user->lieu);
		$UdateDu=($user->date_du);
		$UdateAu=($user->date_au);
		$Uobjet=($user->objet);
		$Uduree=($user->duree);
		$UdotationJ=($user->dotation_journ);
		$Uhebergement=($user->hebergement);
		$UdotationT=($user->dotation_total);
		$Umoyen=($user->moyen_transport);
		$UdateVehD=($user->date_veh_du);
		$UdateVehA=($user->date_veh_au);
		$Upersonnes=($user->presonnes_transp);
		$UvehDem=($user->veh_demande);
		$UvehAcc=($user->veh_accorde);
		$idCreate=($user->idCreate);
		$statut=($user->statut);
		$UobservationRa=($user->observation_ra);
		$UnomDemandeur=($user->nomDemandeur);
		$UnomDepartement=($user->nomDepartement);
		$personnes=explode(',',$Upersonnes);
		$Udevise = ($user->devise);
	}
}
?>
<style type="text/css">
table#liste tr th {
	font-family: Arial, serif;
	font-size: 12px;
	font-style: normal;
	font-variant: normal;
	text-align: center;
	border: solid #000 0.5px;
	background:#E9E9E9;
	padding-top:8px;
	padding-bottom:8px;
	vertical-align:middle;
}
#liste tr td{
	padding:2px;
	font-family:Helvetica,Arial,  sans-serif;
	font-size: 10px;
	height:15px;
	border:#000 solid 0.5px;}
#liste tr td div.label{
	width:30%;
	display:inline;
	padding-top:5px;
	padding-bottom:5px;
	font-size: 12px;}
#liste tr td div.data{
	padding-top:5px;
	padding-bottom:10px;
	font-size: 12px;
	width:auto;
	}
#liste{
	width:100%;
	margin-top:0px;
	border-spacing:0px;
	border-top-width: 1px;
	border-right-width: 1px;
	border-bottom-width: 1px;
	border-left-width:1px;
	border-top-style: solid;
	border-right-style: solid;
	border-bottom-style: solid;
	border-left-style: solid;
	border-top-color: #000;
	border-right-color: #000;
	border-bottom-color: #000;
	border-left-color: #000;
	border-collapse:collapse;}
#info tr th{
	font-size:12px;
	}
#info{
	margin-top:10px;
	width:100%;
	border:solid #434242 1px;
	border-radius: 5px;
	}
	
#liste tr.pair{
	background:#E9E9E9;}
.activ{
	background:#E9E9E9;
	font-weight:bold;
	}
.titre{
	font-weight:bold;
	text-align:center;
	border:solid #434242 1px;
	border-radius: 5px;
	padding: 12px auto;
	font-size:18px;
	}
	.titles{
		font-size: 18px;
		background: #E9E9E9;
		padding: 10px auto;
		border:solid #434242 1px;
		border-radius: 5px;
		padding: 5px auto;
		font-size:18px;
		
	}
	.objet_op{
		text-align:center;
	   width: 36%; 
	   vertical-align:top;
	   font-size:12px;
		border:solid #434242 1px;
		border-radius: 5px;
		padding-top: 10px;
		
	}
	.objet_op1{
		text-align:center;
	   width: 36%; 
	   vertical-align:top;
	   font-size:12px;
		border-radius: 5px;
		padding-top: 10px;
		
	}
	
	table#info tr th{
		padding:3px;
		
	}
	table#info tr td{
		padding:3px;
		
	}
	table#info tr td.factures{
		padding:3px;
		border:solid #434242 1px;
		text-align: center;
		
	}
	table#info tr th.factures{
		padding:3px;
		background: #E9E9E9;
		border:solid #434242 1px;
		text-align: center;
		border-radius: 3px;
		
	}
	td.signatures{
		width:50%;
		height:160px;
		vertical-align:top;
		border-radius: 5px;
		border:solid #434242 1px;
	}
</style>

<page orientation="portrait" backtop="100mm" backbottom="5mm" backleft="0mm" backright="0mm" style="font-family:Arial, Helvetica, sans-serif">
<page_header>
<table style="width: 100%; margin-top:40px;padding:0px 25px;">
  <tr>
				<td style="text-align: left;	width: 67%; vertical-align:bottom;font-size:20px;text-transform:uppercase">
              <img src="../../images/logof.png" style="height:105px;width:auto"></td>
				<td style="text-align: right;	width: 33%; vertical-align:bottom;font-weight:bold;"></td>
  </tr>
</table>
<table style="width: 100%;margin-top:40px;padding:0px 30px;">
	<td style="width:33%;text-align: left;font-size: 20px"><?=$Urefda?></td>
	<td style="width:33%"></td>	
	<td style="width:33%;text-align: right">Rabat, le <?=date('d/m/Y')?> </td>

</table>
	
<h1 style="margin-top:80px;text-align: center;font-size: 24px">ORDRE DE MISSION</h1>


</page_header>
<page_footer>
	
	
  <p style="text-align: center;font-size: 14px">(*) Voiture - Transports publics (conserver le ticket de voyage) : Train - Avion – Autocar</p>
</page_footer>
<p style="padding:0px 30px; font-size: 18px;">Nom et Prénom : <span style="margin-left: 5px;font-size: 16px;font-weight: bold;">
	<?=$Udemandeur > 0 ? mb_strtoupper($UnomDemandeur,'UTF-8')  : mb_strtoupper($Ucollaborateur,'UTF-8')?></span></p>
<p style="padding:0px 30px;margin-top: -5px; font-size: 18px;">Fonction : <span style="margin-left: 5px;font-size: 16px;font-weight: bold;">
	<?=$Udemandeur > 0 ? mb_strtoupper($Ufonction,'UTF-8') : mb_strtoupper($UfonctionCollaborateur,'UTF-8')?></span></p>
<br>
<br>
<p style="padding:0px 30px;margin-top: -5px; font-size: 18px;">Doit se rendre à :
	<span style="margin-left: 5px;font-size: 16px;font-weight: bold;"><?=mb_strtoupper($Uville,'UTF-8'). ' - '. mb_strtoupper($Upays,'UTF-8')?></span></p>
<p style="padding:0px 30px;margin-top: -5px; font-size: 18px;">Dates de mission :<span style="margin-left: 5px;font-size: 16px;font-weight: bold;">Du <?=DateFormatingN($UdateDu)?>    Au <?=DateFormatingN($UdateAu)?></span></p>
<p style="padding:0px 30px;margin-top: -5px; font-size: 18px;text-indent: -30px;">Objet de la mission :<span style="margin-left: 5px;font-size: 16px;font-weight: bold;"><?=mb_strtoupper($Uobjet,'UTF-8')?></span></p>
<br>
<br>
<p style="padding:0px 30px;margin-top: -5px; font-size: 18px;">Moyen de transport (*) :<span style="margin-left: 5px;font-size: 16px;font-weight: bold;"><?=mb_strtoupper($Umoyen,'UTF-8')?></span></p>
<br>
<br>
<p style="padding:0px 30px;margin-top: -5px; font-size: 18px;">Durée de la mission :<span style="margin-left: 5px;font-size: 16px;font-weight: bold;"><?=$Uduree .' jour'.(($Uduree>1)?'s':'')?></span></p>
<p style="padding:0px 30px;margin-top: -5px; font-size: 18px;">Dotation journalière :<span style="margin-left: 5px;font-size: 16px;font-weight: bold;"><?=$UdotationJ.' EUR'?></span></p>
<p style="padding:0px 30px;margin-top: -5px; font-size: 18px;">Dotation totale :<span style="margin-left: 5px;font-size: 16px;font-weight: bold;"><?=$UdotationT.' EUR'?></span></p>

		<p style="text-align: right;font-size: 16px;font-weight: bold;margin-right: 30px;padding-top: 30px;">
			Directeur Exécutif
		<?=($Usignataire!='')?'<br/>'.$Usignataire.'<br/><img src="'.URL_APP.'data/signatures/'.$fichier_signature.'" style="width:160px">':''?>
		</p>
</page>