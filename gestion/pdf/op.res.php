<?php
//=========================
extract($_GET);
if(isset($idModif)){
	$sql="SELECT op.*,GROUP_CONCAT(fa.nFacture SEPARATOR ',') factures,f.NomFrs frs,
	tg.fichier_signature fichier_signer_tg,vp.fichier_signature fichier_signer_vp
					FROM  ordre_paiement op LEFT JOIN op_factures fa ON op.id=fa.idOP
					LEFT JOIN utilisateur tg ON tg.id=op.idSignerTG
					LEFT JOIN utilisateur vp ON vp.id=op.idSignerVP
					LEFT JOIN fournisseur f ON f.codeFrs=op.idFrs
					WHERE op.id LIKE '".$idModif."'
		GROUP BY op.id";
	//	die($sql);
	$query_modif=mysql_query($sql);
	echo mysql_error();
	if($rech=mysql_fetch_object($query_modif)){
		$Udate=$rech->date;
		$Udevise=$rech->idDevise;
		$idSignerVP=$rech->idSignerVP;
		$idSignerTG=$rech->idSignerTG;
		$objetDem=$rech->objetDepense;
		$Ufrs=$rech->frs;
		$devis=($rech->devis);
		$UnDevis=($rech->nDevis);
		$da=($rech->da);
		$UnDA=($rech->nDA);
		$bc=($rech->bc);
		$UnBC=($rech->nBC);
		$br=($rech->br);
		$UnBR=($rech->nBR);
		$Usupport=str_replace(array('da','devis','bc','br'),array("Support d'Engagement",'Devis','Bon de Commande','Bon de réception'),$rech->supportEngagement);
		$UnSupportEngagement=($rech->nSupportEngagement);
		$montant= ($rech->montant);
		$fichier_signer_vp= ($rech->fichier_signer_vp);
		$fichier_signer_tg= ($rech->fichier_signer_tg);
		$UmodeReglement=($rech->modeReglement);
		$UnReglement=($rech->nReglement);
		
	}else{
		die('Erreur id DA inexistant!!');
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
	<th style="width: 60%;" class="titre">Ordre de paiement N&deg; : <?=@$idModif;?> </th>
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
	<tr><td scope="row" colspan="4" class="titles">
				&nbsp;&nbsp;&nbsp;<strong>Fournisseur / Bénificiaire :</strong> <?=$Ufrs;?>
		</td>
	</tr>
	<tr>
            <th scope="row" style="width: 30%;"><?=$Usupport?></th>
            <td style="width: 34%" >:
             <?=$UnSupportEngagement;?></td>
            <td rowspan="4" class="objet_op">
				<strong>Objet de la dépense :</strong><br>
				<?=utf8_decode($objetDem);?>
	</td>
            </tr>
            <tr>
            <th width="11%" scope="row">Date </th>
            <td>: <?=@DateFormating($Udate);?></td>
            </tr>
            
            <tr>
            <th width="11%" scope="row">Montant </th>
            <td>: <?=number_format($montant,2,',',' ');?></td>
            </tr>
            <tr>
              <th scope="row">Devise </th>
              <td>: <?=utf8_decode($Udevise);?></td>
            </tr>
</table>
	<?php
	
   $sql_detail="SELECT 	f.*,op.statut
			FROM  op_factures f JOIN ordre_paiement op ON f.idOP=op.id
			WHERE idOP=$idModif
			ORDER BY id DESC";
						//die($sql_detail);
			$resultat_detail=mysql_query($sql_detail);
	   echo mysql_error();
			$nbre =mysql_num_rows($resultat_detail);
			if($nbre>0){
	?>
<table id="info" style="border-collapse: collapse" cellpadding="5">
	<tr><td scope="row" colspan="4" class="titles" style="text-align: center">
				<strong>Référence de la Facture</strong>
		</td>
	</tr>
	<tr>
      <th scope="col" class="factures" style="width:33%">Facture</th>
      <th scope="col" class="factures" style="width:33%">Date</th>
      <th scope="col" class="factures" style="width:34%">Montant</th>
    </tr>
   <tbody id="lignesdetail">
   <?php
				$alt=0;
			while($retour=mysql_fetch_object($resultat_detail)){
				
				$alt++;
				  if(fmod($alt,2)==0) $cl="pair"; else $cl="imp";
				  
		?>
      <tr class="<?=$cl;?>">
        <td style="width:33%;" class="factures"><?=($retour->nFacture);?></td>
        <td style="width:33%;" class="factures"><?=DateFormating($retour->date);?></td>
        <td style="width:34%;" class="factures"><?=number_format($retour->montant,2,',',' ');?></td>
        
     </tr>
	<?php
				}
	?>
	</tbody>
</table>
	<?php
	
			}
	?>
	<br>
	<div scope="row" colspan="4" class="titles" style="text-align: center">
				<strong>Montant &agrave; liquider</strong>
		</div>
	<table id="info" cellspacing="4" cellpadding="5">
	<tr>
            <th scope="row" style="width: 30%;">Montant en chiffre  </th>
            <td style="width: 70%" >:
             <?=number_format($montant,2,',',' ');?></td>
            </tr>
            <tr>
            <th scope="row">Montant en lettre </th>
            <td>: <?=ucfirst(chifre_en_lettre(number_format($montant,2,'.',''),$Udevise));?></td>
            </tr>
            
            <tr>
            <th  scope="row">Mode de Règlement </th>
            <td>: <?=($UmodeReglement).' '.$UnReglement;?></td>
            </tr>
            <tr>
              <th scope="row">N° compte bancaire </th>
              <td> : <strong>011 810 00 00 02 200 00 21115 15_Agence Rabat Alexanderie BMCE Bank</strong></td>
            </tr>
</table>
	<br>
	<div scope="row" colspan="4" class="titles" style="text-align: center">
				<strong>Pièces Justificatives Jointes</strong>
		</div>
	<table id="info" cellspacing="4" cellpadding="5">
	<tr>
            <th scope="row" style="width: 25%;">Support d'engagement N°  </th>
            <td style="width: 25%" >:
             <?=$UnDA;?></td>
            <th scope="row" style="width: 25%">Devis N° : </th>
            <td style="width: 25%">: <?=$UnDevis;?></td>
            </tr>
            <tr>
            <th scope="row" style="width: 25%;">Bon de Commande N°  </th>
            <td style="width: 25%" >:
             <?=$UnBC;?></td>
            <th scope="row">Bon de réception N° </th>
            <td>: <?=$UnBR;?></td>
            </tr>
            
</table>
  <table id="info" cellspacing="5" style="border-collapse: collapse">
  <tr><th colspan="2" style="width:100%;text-align: center" class="titles"><strong>Signatures des Responsables</strong></th></tr>
        <tr>
        <td class="signatures">
        <div class="data" style="width:100%;text-align: center">Vice-Prisident Délégué</div>
        <div class="data" style="text-align: center" >
        <?php
			$output_dir = "../../data/signatures/";
			$file_e=($fichier_signer_vp!='' && file_exists($output_dir.$fichier_signer_vp));
			//echo($output_dir.$fichier_signer_vp);
			if($file_e==true && $idSignerVP!='0'){
				echo '<img src="'.$output_dir.$fichier_signer_vp.'"  style="height:100px"/>';
			}
		?>
        </div>     
          </td>
        <td class="signatures">
        <div class="data" style="width:100%;text-align: center">Le Trésorier Général</div>
		<div class="data" style="text-align: center">
        <?php
	$file_e=($fichier_signer_tg && file_exists($output_dir.$fichier_signer_tg));
			
			$file_e=($fichier_signer_tg!='' && file_exists($output_dir.$fichier_signer_tg));
			//exit('eee'.$file_e);
			if($file_e==true && $idSignerTG!='0'){
				echo '<img src="'.$output_dir.$fichier_signer_tg.'"  style="height:100px"/>';
			}
		?>
        </div>     
        </td>
        
        
        </tr>
</table>
 
</page>