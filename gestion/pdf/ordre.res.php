<?php

//=========================

include('includes/chifrenlettre.php');
extract($_GET);
if(isset($idModif)){
	$query_modif=mysql_query("SELECT ordre_paiement.*,(montantBrut*ir/100) as irMnt,frs.nom AS fournisseur,
								montantBrut-(montantBrut*ir/100) AS totalNet
								FROM ordre_paiement JOIN frs_beneficiaire frs ON frs.id=ordre_paiement.idFrs
								
								WHERE ordre_paiement.id=".$idModif." 
								AND  ordre_paiement.idSociete = '".$_SESSION['util_gda_idSociete']."'");
	if($rech=mysql_fetch_object($query_modif)){
			$reference=$rech->reference;
			$dateOrdre=$rech->dateOrdre;
			$entite=$rech->entite;	
			$idFrs=$rech->idFrs;	
			$support=$rech->support;
			$fournisseur=$rech->fournisseur;	
			$designation=$rech->designation;	
			$objetDepense=$rech->objetDepense;	
			$budget	=$rech->budget;
			$ligneBudgetaire=$rech->ligneBudgetaire;
			$montantBrut=$rech->montantBrut;
			$ir	=$rech->ir;
			$modeReglement	=$rech->modeReglement;
			$compteBancaire	=$rech->compteBancaire;
			$piece	=$rech->piece;
			$dateOrdre	=$rech->dateOrdre;
			$support	=$rech->support;
			$irMnt	=$rech->irMnt;
			$totalNet	=$rech->totalNet;
			$idVP	=$rech->idVP;
			$idSG	=$rech->idSG;
			$idTR	=$rech->idTR;
			$idVPRefus	=$rech->idVPRefus;
			$idSGRefus	=$rech->idSGRefus;
			$idTRRefus	=$rech->idTRRefus;
			
								
	}else{
		die('Erreur id ordre de paiement inexistant!!');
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
	text-transform:uppercase;
}
#liste tr td{
	padding-left:2px;
	font-family:Helvetica,Arial,  sans-serif;
	font-size: 10px;
	height:15px;
	border:#000 solid 0.5px;}
#liste tr td div.label{
	width:120px;
	display:inline;
	padding-top:5px;
	padding-bottom:5px;
	font-size: 12px;}
#liste tr td div.data{
	padding-top:5px;
	padding-bottom:5px;
	font-size: 12px;
	width:auto;
	}
#liste{
	width:100%;
	margin:0px;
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
.titre{
	font-weight:bold;
	font-size:13px;
	text-align:center;
	}
#info{
	margin-top:20px;
	padding-bottom:8px;
	text-align:center;
	text-transform:uppercase;
	}
	
#liste tr.pair{
	background:#E9E9E9;}
</style>

<page  backtop="35mm" backbottom="10mm" backleft="1mm" backright="1mm" style="font-family:Arial, Helvetica, sans-serif">
<page_header>
<table style="width: 100%;padding-bottom:2px; padding:0px">
			<tr>
				<td style="text-align: left;	width: 67%; vertical-align:bottom;font-size:20px;text-transform:uppercase">
              <img src="images/logo_fifm.png"></td>
				<td style="text-align: right;	width: 33%; vertical-align:bottom">&nbsp;</td>
			</tr>
</table>
</page_header>
<page_footer>
		<table style="width: 100%; border-top: solid 1px #000; font-family:Arial, Helvetica, sans-serif; font-size:11px;">
			<tr>
				<td style="text-align: left;width: 15%">&nbsp;</td>
			  <td style="text-align: center;width: 70%;color:#B4A169">Fondation du festival international du film de marrakech - Angle Bd Med VIet rue Ibn Elkadi - T&eacute;l : 05 24 43 24 93/94 - Fax : 05 24 43 25 11 - Marrakech
              
                </td>
		<td style="text-align: right;width:15%">[[page_cu]]/[[page_nb]]</td>
		</tr>
		</table>
</page_footer>

<div id="info">
      

            Ordre de paiement n&deg; : <?=utf8_decode($reference);?>
</div>

<table id="liste" cellspacing="0" cellpadding="0">
    <tr>
    
      <th style="width:100%;text-align:left;padding-left:4px" colspan="6">Fournisseur : <?=$fournisseur;?></th>
    </tr>
    
      <tr class="<?=$cl;?>">
        <td style="width:17%;">Support d'engagement : </td>
        <td style="width:43%;" colspan="3"><?=utf8_decode($support);?></td>
        <td style="width:20%;text-align:right;">
        <?php
        if($ir>0) echo 'Montant brut en MAD :';
        else echo  'Montant en MAD :';?></td>
        <td style="width:20%;text-align:right;"><?=number_format($montantBrut,2,',',' ');?></td>
        
       </tr>
      <tr class="<?=$cl;?>">
        <td style="width:17%;">&nbsp;</td>
        <td style="width:20%;">&nbsp;</td>
        <td style="width:8%;">&nbsp;</td>
        <td style="width:15%;text-align:right;">&nbsp;</td>
        <td style="width:20%;text-align:right;"><?php if($ir>0) echo 'Montant IR '.$ir.' % :';?></td>
        <td style="width:20%;text-align:right;"><? if($ir>0) echo number_format($irMnt,2,',',' ');?></td>
      </tr>
      <tr class="<?=$cl;?>">
        <td style="width:17%;">&nbsp;</td>
        <td style="width:20%;">&nbsp;</td>
        <td style="width:8%;">&nbsp;</td>
        <td style="width:15%;text-align:right;">&nbsp;</td>
        <td style="width:20%;text-align:right;"> <?php
        if($ir>0) echo 'Montant net en MAD :';?></td>
        <td style="width:20%;text-align:right;">
		<? if($ir>0) echo number_format($totalNet,2,',',' ');?>
        </td>
      </tr>
      <tr class="<?=$cl;?>">
        <td style="width:17%;">Entit&eacute; concern&eacute;e : </td>
        <td colspan="2" style="width:28%;"><?=utf8_decode($entite)?></td>
        <td style="width:15%;text-align:right;">&nbsp;</td>
        <td style="width:20%;text-align:right;">Objet de la d&eacute;pense :</td>
        <td style="width:20%;text-align:right;"><?=utf8_decode($objetDepense);?></td>
      </tr>
      <tr class="<?=$cl;?>">
        <td style="width:17%;">Budget :</td>
        <td colspan="5" style="width:28%;"><?=utf8_decode($budget);?></td>
      </tr>
      <tr class="<?=$cl;?>">
        <td style="width:17%;">Ligne budgetaire :</td>
        <td colspan="5" style="width:28%;"><?=utf8_decode($ligneBudgetaire);?></td>
      </tr>
   <tfoot>
   
   </tfoot>
   
  </table>
  <?php
  
    $sql_indem="SELECT *
	FROM factures  
			WHERE idOrdre=$idModif
			ORDER BY id ";
	$res_indem=mysql_query($sql_indem);
	$nbr=mysql_num_rows($res_indem);
	if($nbr>0){
	?>
  <table id="liste" cellspacing="0" cellpadding="0">
    <tr>
    
      <th style="width:100%;text-align:center;" colspan="6">FACTURES</th>
    </tr>
    
      <tr class="<?=$cl;?>">
        <td style="width:17%;">&nbsp;</td>
        <td style="width:12%;">&nbsp;</td>
        <td style="width:16%;">N&deg; FACTURE</td>
        <td style="width:15%;">DATE</td>
        <td style="width:20%;text-align:right;">MONTANT TTC</td>
        <td style="width:20%;text-align:right;">&nbsp;</td>
        
    </tr>
    <?php
	$totalFacture=0;
	while($retour=mysql_fetch_object($res_indem)){
		
	$totalFacture+=$retour->montantFacture;
	?>
      <tr class="<?=$cl;?>">
        <td style="width:17%;">&nbsp;</td>
        <td style="width:12%;">&nbsp;</td>
        <td style="width:16%;"><?=$retour->nFacture;?></td>
        <td style="width:15%;"><?=DateFormating($retour->dateFacture);?></td>
        <td style="width:20%;text-align:right;"><?=number_format($retour->montantFacture,2,',',' ');?></td>
        <td style="width:20%;text-align:right;">&nbsp;</td>
      </tr>
      <?php
		}
		?>
      
      <tr class="<?=$cl;?>">
        <td style="width:17%;">TOTAL :</td>
        <td style="width:12%;">&nbsp;</td>
        <td style="width:16%;text-align:right;">&nbsp;</td>
        <td style="width:15%;text-align:right;">&nbsp;</td>
        <td style="width:20%;text-align:right;"><?=number_format($totalFacture,2,',',' ');?></td>
        <td style="width:20%;"></td>
      </tr>
   <tfoot>
   
   </tfoot>
   
</table>
<?php
	}

    $sql_indem="SELECT ir AS irRum,montantBrut,montantBrut*ir/100 AS remMontantIR  ,
	(montantBrut*ir/100)+montantBrut AS remMontantNet
	FROM remunerations  
			WHERE idOrdre=$idModif
			ORDER BY id ";
	$res_indem=mysql_query($sql_indem);
	$nbr_rem=mysql_num_rows($res_indem);
	if($nbr_rem>0){
	?>
<table id="liste" cellspacing="0" cellpadding="0">
    <tr>
    
      <th style="width:100%;text-align:center;" colspan="6">REMUNERATION NETTE</th>
    </tr>
    
      <tr class="<?=$cl;?>">
        <td style="width:17%;">&nbsp;</td>
        <td style="width:12%;">&nbsp;</td>
        <td style="width:16%;text-align:right;">Indemnit&eacute; brute</td>
        <td style="width:15%;text-align:right;">Montant IR</td>
        <td style="width:20%;text-align:right;">Indemnit&eacute; nette</td>
        <td style="width:20%;text-align:right;">&nbsp;</td>
        
    </tr>
    <?php
	$totalMontantBrut=0;
	$totalMontantIR=0;
	$totalMontantNet=0;
	while($retour=mysql_fetch_object($res_indem)){
		
	$totalMontantBrut+=$retour->montantBrut;
	$totalMontantIR+=$retour->remMontantIR;
	$totalMontantNet+=$retour->remMontantNet;
	?>
      <tr class="<?=$cl;?>">
        <td style="width:17%;">&nbsp;</td>
        <td style="width:12%;">&nbsp;</td>
        <td style="width:16%;text-align:right;"><?=number_format($retour->montantBrut,2,',',' ');?></td>
        <td style="width:15%;text-align:right;"><?=number_format($retour->remMontantIR,2,',',' ');?></td>
        <td style="width:20%;text-align:right;"><?=number_format($retour->remMontantNet,2,',',' ');?></td>
        <td style="width:20%;text-align:right;">&nbsp;</td>
      </tr>
      <?php
		}
		?>
      <tr class="<?=$cl;?>">
        <td style="width:17%;">&nbsp;</td>
        <td style="width:12%;">&nbsp;</td>
        <td style="width:16%;">&nbsp;</td>
        <td style="width:15%;text-align:right;">&nbsp;</td>
        <td style="width:20%;text-align:right;">&nbsp;</td>
        <td style="width:20%;text-align:right;">&nbsp;</td>
      </tr>
      <tr class="<?=$cl;?>">
        <td style="width:17%;">TOTAL :</td>
        <td style="width:12%;">&nbsp;</td>
        <td style="width:16%;text-align:right;"><?=number_format($totalMontantBrut,2,',',' ');?></td>
        <td style="width:15%;text-align:right;"><?=number_format($totalMontantIR,2,',',' ');?></td>
        <td style="width:20%;text-align:right;"><?=number_format($totalMontantNet,2,',',' ');?></td>
        <td style="width:20%;"></td>
      </tr>
   <tfoot>
   
   </tfoot>
   
</table>
<?php
	}
?>
<table id="liste" cellspacing="0" cellpadding="0">
    <tr>
    
      <th style="width:100%;text-align:center;" colspan="6">DESIGNATION</th>
    </tr>
    <?php
	$totalMontantBrut=0;
	$totalMontantIR=0;
	$totalMontantNet=0;
    $sql_indem="SELECT ir AS irRum,montantBrut,montantBrut*ir/100 AS remMontantIR  ,
	(montantBrut*ir/100)+montantBrut AS remMontantNet
	FROM remunerations  
			WHERE idOrdre=$idModif
			ORDER BY id ";
	$res_indem=mysql_query($sql_indem);
	while($retour=mysql_fetch_object($res_indem)){
		
	$totalMontantBrut+=$retour->montantBrut;
	$totalMontantIR+=$retour->remMontantIR;
	$totalMontantNet+=$retour->remMontantNet;
	?>
      <?php
		}
		?>
      <tr class="<?=$cl;?>">
        <td style="width:50%;">
         <?php
		if($designation=='CHARGE'){
		?>
        <img src="images/checked.png" style="vertical-align:middle">
         <?php
		}else{
		?>
        <img src="images/unchecked.png" style="vertical-align:middle">
        <?php
		}
		?>
        CHARGE</td>
        <td style="width:50%;"><?php
		if($designation=='IMMOBILISATION'){
		?>
        <img src="images/checked.png" style="vertical-align:middle">
         <?php
		}else{
		?>
        <img src="images/unchecked.png" style="vertical-align:middle">
        <?php
		}
		?> IMMOBILISATION</td>
        
      </tr>
      <tr class="<?=$cl;?>">
        <td colspan="2" style="width:100%;">&nbsp;</td>
      </tr>
   <tfoot>
   
   </tfoot>
   
</table>
<table id="liste" cellspacing="0" cellpadding="0">
    <tr>
    
      <th style="width:100%;text-align:center;" colspan="2">PAIEMENTS DEJA EFFECTUES</th>
  </tr>
    
      <tr class="<?=$cl;?>">
        <td style="width:50%;">OPERATION N&deg; :</td>
        <td style="width:50%;text-align:right;">MONTANT</td>
        
        
    </tr>
    <?php
	$totalMontant=0;
    $sql_indem="
	SELECT reference AS nOperation,montantBrut-(montantBrut*ir/100) AS regMontant
			FROM  ordre_paiement op 
			WHERE id<>$idModif
			AND idFrs=$idFrs
			ORDER BY id DESC		
			";
	$res_indem=mysql_query($sql_indem);
	while($retour=mysql_fetch_object($res_indem)){
		
	$totalMontant+=$retour->regMontant;
	?>
      <tr class="<?=$cl;?>">
        <td style="width:50%;"><?=utf8_decode($retour->nOperation);?></td>
        <td style="width:50%;text-align:right;"><?=number_format($retour->regMontant,2,',',' ');?></td>
        
      </tr>
      <?php
		}
		?>
      <tr class="<?=$cl;?>">
        <td style="width:50%;">&nbsp;</td>
        <td style="width:50%;">&nbsp;</td>
        
      </tr>
      <tr class="<?=$cl;?>">
        <td style="width:50%;">TOTAL :</td>
        <td style="width:50%;text-align:right;"><?=number_format($totalMontant,2,',',' ');?></td>
        
      </tr>
   <tfoot>
   
   </tfoot>
   
</table>
<table id="liste" cellspacing="0" cellpadding="0">
    <tr>
    
      <th style="width:100%;text-align:center;" colspan="3">MoNTANT A liquider</th>
  </tr>
    
      <tr class="<?=$cl;?>">
        <td style="width:20%;">Montant en chiffres :</td>
        <td style="width:80%;"><?=number_format($totalMontantNet+$totalFacture,2,',',' ');?></td>
        
        
    </tr>
      <tr class="<?=$cl;?>">
        <td style="width:20%;">Montant en lettres :</td>
        <td style="width:80%;text-transform:uppercase;"><?=chifre_en_lettre(number_format($totalMontantNet+$totalFacture,0,'.',''));?></td>
      </tr>
      <tr class="<?=$cl;?>">
        <td style="width:20%;">Mode de r&eacute;glement :</td>
        <td style="width:80%;"><?=utf8_decode($modeReglement);?></td>
      </tr>
      <tr class="<?=$cl;?>">
        <td style="width:20%;">N&deg; compte bancaire :</td>
        <td style="width:80%;"><?=utf8_decode($compteBancaire);?></td>
      </tr>
   
</table>
 
 <table id="liste" >
         <tr>
         <?php
		 if( $totalNet>=50000 && $totalNet<100000)
		 $var=50;
		 elseif($totalNet>=100000)
		 $var=50;
		 else
		 $var=100;
		 
         if($totalNet>=100000){
		 ?>
        <td style="width:<?=$var?>%;height:160px;vertical-align:top;" class="titre">
        Le vice-Pr&eacute;sident d&eacute;l&eacute;gu&eacute;
        <br>
        <?php
		
        if($idVP!=0 && $idVP!='') echo 'Sign&eacute;';
		else if($idVPRefus!=0 && $idVPRefus!='') echo 'Refus&eacute;';
		
		?>
        </td>
        <?php
        }
		
         if( $totalNet>=50000 && $totalNet<100000){
		 ?>
		
        
        <td style="width:<?=$var?>%;vertical-align:top;height:160px;" class="titre">
        La Secr&eacute;taire G&eacute;n&eacute;rale
        <br>
        <?php
        if($idSG!=0 && $idSG!='') echo 'Sign&eacute;';
		else if($idSGRefus!=0 && $idSGRefus!='') echo 'Refus&eacute;';
		?>
        </td>
        <?php
		 }
		?>
        <td style="width:<?=$var?>%;vertical-align:top;height:160px;" class="titre">
        LeTr&eacute;sorier G&eacute;n&eacute;ral
        <br>
        <?php
        if($idTR!=0 && $idTR!='') echo 'Sign&eacute;';
		else if($idTRRefus!=0 && $idTRRefus!='') echo 'Refus&eacute;';
		?>
        </td>
        
        </tr>
        
 </table>

 <div style="width:100%;font-weight:bold;padding-top:7px;">Date d'&eacute;tablissement de l'OP : <?=DateFormating($dateOrdre);?></div>
   
</page>