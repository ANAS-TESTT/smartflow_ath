<style type="text/css">
<!--
#donnees th {
	font-family: Arial, serif;
	font-size: 14px;
	font-style: normal;
	font-variant: normal;
	vertical-align:middle;
	text-align: center;
	border: 1px solid #D3D5DB;
	background:#F2F2F2;
	padding-top:5px;
	padding-bottom:5px;
}
#page_garde{
	text-align: center;		
}
.detail td {
	font-size: 10px;
}
tbody.data tr td{
	padding-top:4px;
	padding-bottom:4px;
	padding-left:3px;
	border: 0.5px solid #D3D5DB;
	font-size:12px;
	color:#000000;
}

p{
	line-height: 16px;
	text-align: justify;
	}
h5{
	text-decoration: underline;
	line-height:8px;
}
h6{
	line-height:8px;
	font-size: 12px;
	text-decoration: underline;
	font-weight: normal;
}
h2{
	line-height:50px;
}
.tdSignature{
	vertical-align: top;
	padding-top:3px;
	padding-bottom:80px;
	font-weight: bold;
	font-size:14px;
	text-align: center;
	}
page{	
	font-family: Arial, serif;
	}
.tdSignature{
	vertical-align: top;
	padding-top:3px;
	padding-bottom:80px;
	font-weight: bold;
	font-size:14px;
	text-align: center;
}
	-->
</style>
<?php
$Ulogo='../../images/logof.png';
if(isset($idModif)){
	$sql_ent="SELECT c.*,
	cont.nom contractuel,cont.agence,cont.nCompte,cont.iban,cont.bic,cont.taxePro,cont.representant,cont.domiciliation,
	cont.nSiret,cont.rib,cont.idAuto,conv.date dateConv,conv.pays paysConv,cont.nDocument,
	cont.ifCode,cont.patente,cont.rcCode,cont.iceCode,cont.type typeCont,
    c.mad_nom,c.mad_cin,c.signerDE,e.lieu,e.event1,e.event2,
	GROUP_CONCAT(cp.designation separator '<br>') prestations,
			GROUP_CONCAT(ce.designation separator '<br>') echeanciers,tc.fichier,
			cont.adresse,dev.D_Intitule devise
			FROM contratContractuel c JOIN contractuel cont ON cont.id=c.idContractuel
			LEFT JOIN edition e ON e.id=c.idEdition
			LEFT JOIN type_contrat tc ON tc.id=c.idContrat
			LEFT JOIN contratprestation cp ON c.id=cp.idContrat
			LEFT JOIN contratecheancier ce ON c.id=ce.idContrat
			LEFT JOIN convention conv ON conv.id=c.idConvention
			LEFT JOIN devise dev ON dev.id=c.idDevise
			WHERE c.id= '".$idModif."'
			GROUP BY c.id";
		$res_ent=mysql_query($sql_ent);
    echo mysql_error($con);
		if($ent=mysql_fetch_object($res_ent)){
			$swift=$ent->nSiret;
			$idAuto=$ent->idAuto;
			$devise=$ent->devise;
			$rib=$ent->rib;
			$prestataire=$ent->contractuel;
			$typeCont=$ent->typeCont;
			$duree=$ent->duree;
			$jrs=$ent->jrs;
			$nDocument=$ent->nDocument;
			$typeDocument=$ent->typeDocument;
			$edition=$ent->edition;
			$edition_du=DateFormating($ent->edition_du);
			$edition_au=DateFormating($ent->edition_au);
			$edition_clm=$ent->edition_clm;
			$edition_clm_du=DateFormating($ent->edition_clm_du);
			$edition_clm_au=DateFormating($ent->edition_clm_au);
			$agence=$ent->agence;
			$domiciliation=$ent->domiciliation;
			$nCompte=$ent->nCompte;
			$iban=$ent->iban;
			$bic=$ent->bic;
			$taxePro=$ent->taxePro;
			$ifCode=$ent->ifCode;
			$patente=$ent->patente;
			$rcCode=$ent->rcCode;
			$iceCode=$ent->iceCode;
			$adresse=$ent->adresse;
			$nomContrat=$ent->nomContrat;
			$representant=$ent->representant;
			$mission=$ent->mission;
			$montantBrut=$ent->montantBrut;
			$montantNet=$ent->montantNet;
			$typeHonoraire=$ent->typeHonoraire;
			$sel_fichier=$ent->fichier;
			$debut_contrat=DateFormating($ent->debut_contrat);
			$dateConv=($ent->dateConv);
			$paysConv=$ent->paysConv;
			$fin_contrat=DateFormating($ent->fin_contrat);	
			$fait_le=DateFormating($ent->fait_le);	
			$fait_a=($ent->fait_a);	
			$mad_nom=($ent->mad_nom);	
			$mad_cin=($ent->mad_cin);	
            $indemnite_transport=($ent->indemnite_transport);
            $indemnite_repas=($ent->indemnite_repas);
			$UsignerDE=($ent->signerDE);	
			$UsignerTR=($ent->signerTR);	
			$signataire1=($ent->signataire1);	
			$signFonction1=($ent->signFonction1);	
			$signCivilite1=($ent->signCivilite1);	
			$sign_img1=($ent->sign_img1);	
			$signataire2=($ent->signataire2);	
			$signFonction2=($ent->signFonction2);	
			$signCivilite2=($ent->signCivilite2);
			$sign_img2=($ent->sign_img2);			
			$signataire3=($ent->signataire3);	
			$signFonction3=($ent->signFonction3);	
			$signCivilite3=($ent->signCivilite3);
			$sign_img3=($ent->sign_img3);		
			$lieu=($ent->lieu);		
			$event1=($ent->event1);		
			$event2=($ent->event2);		
			$MiseAdispo=($ent->MiseAdispo);		
		}
}
?>
<page  orientation="portrait" backright="<?=($sel_fichier!='cdd.inc.php')?'':'-5'?>mm" backleft="<?=($sel_fichier!='cdd.inc.php')?'':'-5'?>mm" backbottom="<?=($sel_fichier!='cdd.inc.php')?'15':'0'?>mm" backtop="30mm">
<page_header>
<table style="width: 100%;padding-bottom:2px; padding:0px">
  <tr>
		<td style="text-align: center;width:100%;vertical-align:middle;font-size:12px;">
		<?php if($sel_fichier!='rh.chk.inc.php') {?><img src="<?=$Ulogo;?>" style="height:110px"/> <?php } ?>
		</td>
  </tr>
</table>
</page_header>
<page_footer>
<table style="width: 100%;font-family: Arial, serif; font-size:11px;">
	<tr>
	  <td style="text-align: left;width: 80%;vertical-align: bottom">
			page [[page_cu]]/[[page_nb]]
        </td>
        <td style="text-align: right;width: 20%">
            <?php
    if($Usigner=='Oui'){
        ?>
    <img src="<?=URL_APP?>data/signatures/paraphe.png">
    <?php
    }
    ?>
	  </td>
	</tr>
  </table>
</page_footer>
	
<?php
	if($sel_fichier=='')  echo 'pas de fichier configuré';
	else include($sel_fichier);
	?>
<!--======================Pied du contrat
	<table style="width:100%;margin-top:7px;display: none" id="donnees" cellspacing="0">
		<tr>
		<th <?=($Utotal_ht_mad<=50000)?'':($Utotal_ht_mad<=100000)?'colspan="2"':'colspan="3"'?> style="width: 100%;font-size:15px;">
		Signature des responsables
			</th>
		</tr>
		<tbody class="data detail">
		<tr>
			<?php
				if($Utotal_ht_mad>50000){
			?>
			<td style="width:<?=($Utotal_ht_mad<=100000)?'50':'33'?>%;" class="tdSignature">Le Vice-président Délégué</td>
			<?php
			}
				?>
			<td style="width: <?=($Utotal_ht_mad<=50000)?'100':($Utotal_ht_mad<=100000)?'50':'34'?>%;" class="tdSignature">La secrétaire générale
			<br>
			<br>
			<br>
			<?php
				if($Usigner=='Oui'){
					?>
				<img src="<?=URL_APP?>data/signatures/sg.png" style="height:100px;">
				<?php
				}
				?>
			</td>		
			<?php
			if($Utotal_ht_mad>50000){
			?>
			<td style="width: <?=($Utotal_ht_mad<=100000)?'50':'33'?>%;" class="tdSignature">Le Vice-président Délégué</td>
			
			<?php
				}
				?>
		</tr>
		</tbody>
  </table>-->
</page>
