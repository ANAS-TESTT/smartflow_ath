<?php
//=========================
extract($_GET);
if(isset($idModif)){
	
	$query_modif=mysql_query("SELECT u.*,p.nom nomDemandeur,d.designation nomDepartement
								FROM ordre_mission u
								LEFT JOIN utilisateur p ON u.demandeur=p.id
								LEFT JOIN departement d ON p.idDepartement=d.id
								WHERE u.id=".$idModif);
	if($user=mysql_fetch_object($query_modif)){
		$Urefda=($user->om);
		$Udemandeur=($user->demandeur);
		$Ufonction=($user->fonction);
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

<page orientation="portrait" backtop="45mm" backbottom="0mm" backleft="0mm" backright="0mm" style="font-family:Arial, Helvetica, sans-serif">
<page_header>
<table style="width: 100%;padding-bottom:2px; padding:0px">
  <tr>
				<td style="text-align: left;	width: 67%; vertical-align:bottom;font-size:20px;text-transform:uppercase">
              <img src="../../images/logof.png" style="height:105px;width:auto"></td>
				<td style="text-align: right;	width: 33%; vertical-align:bottom;font-weight:bold;"></td>
  </tr>
</table>

<table style="width: 100%">
<tr>
	<th style="width: 20%;font-size: 14px;"></th>
	<th style="width: 60%;" class="titre">Ordre de mission N&deg; : <?=$Urefda;?> </th>
	<th style="width: 20%;"></th>
	</tr>
	</table>
	

</page_header>
<page_footer>
  <table style="width: 100%; border-top: solid 1px #000; font-family:Arial, Helvetica, sans-serif; font-size:11px;">
			<tr>
				<td style="text-align: left;width: 10%">&nbsp;</td>
			  <td style="text-align: center;width: 80%;color:#5A0848">
				  <!--<strong>Association Troph&eacute;e Hassan ii </strong><br>
          T&eacute;l: +212 (0) 537 755 636 - E-mail : contact@ath.ma - La Pin&egrave;de Souissi, Rabat-Maroc  www.hassan2golftrophy.com-->
              </td>
		<td style="text-align: right;width:10%">[[page_cu]]/[[page_nb]]</td>
	</tr>
  </table>
</page_footer>
<table id="info" cellspacing="4" cellpadding="5">
	<tr>
            <th scope="row" style="width: 30%;">Demandeur</th>
            <td style="width: 34%" >:
             <?=$UnomDemandeur;?></td>
            <td rowspan="4" class="objet_op1">
				&nbsp;<br>
			</td>
            </tr>
            <tr>
            <th width="11%" scope="row">Fonction </th>
            <td>: <?=($Ufonction);?></td>
            </tr>
            
            <tr>
            <th width="11%" scope="row">Pole </th>
            <td>: <?=$UnomDepartement?></td>
            </tr>
            <tr>
              <th scope="row">Durée de la mission </th>
              <td>: <?=$Uduree;?> jour(s) Du <?=DateFormating($UdateDu);?> Au <?=DateFormating($UdateAu);?></td>
            </tr>
			<tr>
              <th scope="row">Doit se rendre à  </th>
              <td>: <?=$Uville;?> </td>
			  <td>&nbsp;</td>
            </tr>
			<tr>
              <th scope="row">Moyen de transport  </th>
              <td>: <?=$Umoyen;?> </td>
			  <td>&nbsp;</td>
            </tr>
			<tr>
              <th scope="row">Dotation journalière </th>
              <td>: <?=$UdotationJ;?> DH </td>
			  <td>&nbsp;</td>
            </tr>
			<tr>
              <th scope="row">Hébergement </th>
              <td>: <?=$Uhebergement;?> DH </td>
			  <td>&nbsp;</td>
            </tr>
			<tr>
              <th scope="row">Dotation Totale </th>
              <td>: <?=$UdotationT;?> DH </td>
			  <td>&nbsp;</td>
            </tr>
			<tr>
			<td colspan="3" class="objet_op">
				<strong>Objet de la mission :</strong><br>
				<?=($Uobjet);?>
			</td>
			</tr>
</table>	
</page>