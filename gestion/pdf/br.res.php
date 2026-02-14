<?php
//=========================
extract($_GET);
if(isset($idModif)){
	$sql="SELECT br.total_ht,br.total_tva,br.total_ttc,da.id refda,bc.nDocument refbc,br.devise,
	br.Objet_de_la_commande,br.date,br.Demandeur,rp.fichier_signature fichier_signature_rp,
	de.fichier_signature fichier_signature_de,gs.fichier_signature fichier_signature_gs,bc.typeAchat,
		br.idSignerRP,br.idSignerRP, rp.nom rpNom,rp.fonction rpFonction,
		br.idSignerDE,br.idSignerDE, de.nom deNom,de.fonction deFonction ,
		br.idSignerGS,br.idSignerGS, gs.nom deNom,gs.fonction deFonction ,
		f.NomFrs AS frs,f.adresse
		FROM commande br LEFT JOIN fournisseur f ON f.codeFrs=br.idFrs
		LEFT JOIN commande bc ON bc.nDocument=br.idAncien
		LEFT JOIN bl_ent da ON da.id=bc.idAncien
		LEFT JOIN documents_bl docs ON docs.`idBL` = da.id
		LEFT JOIN utilisateur dem ON dem.id=da.idCreate
		LEFT JOIN utilisateur rp ON rp.id=br.idSignerRP
		LEFT JOIN utilisateur de ON de.id=br.idSignerDE
		LEFT JOIN utilisateur gs ON gs.id=br.idSignerGS
		
		WHERE br.nDocument LIKE '".$idModif."'
		GROUP BY br.nDocument";
	//	die($sql);
	$query_modif=mysql_query($sql);
	echo mysql_error();
	if($rech=mysql_fetch_object($query_modif)){
		$typeAchat=$rech->typeAchat;
		$Urefda=$rech->refda;
		$Urefbc=$rech->refbc;
		$Urefda_old=$rech->old_id;
		$Udate=$rech->date;
		$Usociete=$rech->soc;
		$Udevise=$rech->devise;
		$idSignerDE=$rech->idSignerDE;
		$dateSignerDE=DateFormating($rech->dateSignerDE);
		$idSignerRP=$rech->idSignerRP;
		$rpNom=$rech->rpNom;
		$rpFonction=$rech->rpFonction;
		$dateSignerRP=DateFormating($rech->dateSignerRP);
		$idSignerGS=$rech->idSignerGS;
		$dateSignerGS=DateFormating($rech->dateSignerGS);
		$objetDem=$rech->Objet_de_la_commande;
		$Ufrs=$rech->frs;
		$Udemandeur=$rech->Demandeur;
		$user_creat=$rech->user_creat;
		$Usigner=$rech->signe;
		$Usigner_dp=$rech->signe_dp;
		$total_ttc= $rech->total_ttc;
		$total_tva= $rech->total_tva;
		$total_ht= $rech->total_ht;
		$Uadresse= $rech->adresse;
		$Uobservation= $rech->observation;
		$fichier_signer_gs= $rech->fichier_signature_gs;
		$fichier_signer_rp= $rech->fichier_signature_rp;
		
		$sql_resp="SELECT rp.nom deNom,rp.fonction deFonction,
		rp.fichier_signature fichier_signature_de
		FROM utilisateur rp 
		WHERE  rp.signataire='de'";
		$res_resp=mysql_query($sql_resp);
		if($resp=mysql_fetch_object($res_resp)){
			$deNom=$resp->deNom;
			$deFonction=$resp->deFonction;
			$fichier_signer_de= $resp->fichier_signature_de;
		}
		$sql_gs="SELECT rp.nom gsNom,rp.fonction gsFonction,
		rp.fichier_signature fichier_signature_gs
		FROM utilisateur rp 
		WHERE  rp.responsableStock='1'";
		$res_gs=mysql_query($sql_gs);
		if($gs=mysql_fetch_object($res_gs)){
			$gsNom=$gs->gsNom;
			$gsFonction=$gs->gsFonction;
			$fichier_signer_gs= $gs->fichier_signature_gs;
		}
		
	}else{
		die('Erreur id DA inexistant!!');
		}
}

?>
<style type="text/css">
	.gris{
		background: #B3B3B3;
		border: 1px;
		color: white;
		border-radius: 10;
			
	}
	.grisI{
		background: #B3B3B3;
		border: 1px;
		color: white;
			
	}
	.title{
		padding: 8px;
		font-weight: bold;
		font-size: 16px;
	}
	#td{
	border-collapse:collapse;}
	.ent{
		border: 1px;
		padding-top: 6px;padding-bottom: 5px;
		text-align: center;
		background: #B3B3B3;
		
	}
	
#detail {
    border:none;
    border-collapse: collapse;
}

#detail td {
	padding-top: 6px;padding-bottom: 5px;padding-left: 3px;padding-right: 3px;
    border-left: 1px solid #000;
    border-right: 1px solid #000;
}
#bas td {
	padding-top: 6px;padding-bottom: 5px;padding-left: 3px;padding-right: 3px;
    border: 1px solid #000;
	border-radius: 10px;
	
}
	
#basI td {
	padding-top: 6px;padding-bottom: 5px;padding-left: 3px;padding-right: 3px;
    border: 1px solid #000;
	border-radius:  0px;
}

.firstChildS {
		border-top-left-radius: 10px;
	
	}
.lastChildS{
		border-top-right-radius: 10px;
	}	
.firstChildE {
		border-bottom-left-radius: 10px;
	
	}
.lastChildE{
		border-bottom-right-radius: 10px;
	}	
.firstRow {
		border-top: 1px solid #000;
	}	
.lastRow {
		border-bottom: 1px solid #000;
	}	
</style>

<page orientation="portrait" backtop="60mm" backbottom="0mm" backleft="0mm" backright="0mm" style="font-family:Arial, Helvetica, sans-serif">
<page_header>
<table style="width: 100%;padding-bottom:2px; padding:0px">
  <tr>
				<td style="text-align: left;	width: 67%; vertical-align:bottom;font-size:20px;text-transform:uppercase">
              <img src="../../images/logof.png" style="height:105px;width:auto"></td>
				<td style="text-align: right;	width: 33%; vertical-align:bottom;font-weight:bold;"></td>
  </tr>
</table>
<table style="width: 100%;">
  <tr>
	  <td  class="gris title" colspan="2" style="width: 59%;">BON DE RECEPTION N&deg; : <span style="margin-left: 50px;"><?=@$idModif;?></span></td>
	  <td rowspan="2" style="width: 2%"></td>
	  <td rowspan="2" style="text-align:center;
					   width: 39%; 
					   font-size:13px;
					   text-transform:uppercase;
					   border: 1px;border-radius: 10;">
	  	<b><?=utf8_decode(@$Ufrs);?></b><br><br>
		<?=$Uadresse;?>
	  </td>
  </tr>
<tr>
<td class="firstChildS firstChildE gris"   style="border-top-right-radius: 0px;border-bottom-right-radius: 0px;vertical-align: top; padding: 6px;border: 1px;width:29%;"><span style="font-weight: bold;font-size: 11px">Support d'Engagement N&deg; :<br> 
Bon de Commande N&deg; :<br> 
Demandeur :<br>
Date de livraison :<br> 	
Modalité de paiement :<br>
</span>	
</td>
<td class="lastChildS lastChildE" style="vertical-align: top;padding: 6px;border: 1px; width:29%;font-size: 11px">DA<?=@($Urefda);?><br> 
BC<?=@($Urefbc);?><br> 
<?=utf8_decode($Udemandeur);?><br>	
<?=@DateFormating($Udate);?><br> 
<br>
</td>
</tr>	
</table>
	
</page_header>
<page_footer>
  <table style="width: 100%; border-top: solid 1px #000; font-family:Arial, Helvetica, sans-serif; font-size:11px;">
			<tr>
				<td style="text-align: left;width: 10%">&nbsp;</td>
			  <td style="text-align: center;width: 80%;color:#5A0848">
				  <strong>Association Troph&eacute;e Hassan ii </strong><br>
          T&eacute;l: +212 (0) 537 755 636 - E-mail : contact@ath.ma - La Pin&egrave;de Souissi, Rabat-Maroc  www.hassan2golftrophy.com
              </td>
		<td style="text-align: right;width:10%">[[page_cu]]/[[page_nb]]</td>
	</tr>
  </table>
</page_footer>
<div class="gris" style="width: 100%;margin-top:20px;border: 1px;border-radius: 10;padding: 8px">
<span style="font-weight: bold">OBJET DE LA RECEPTION :</span><span style="margin-left: 20px;"><?=utf8_decode($objetDem);?></span>
</div>
<!--<table  style="margin-top: 10px;border-collapse: collapse;color: white;font-size: 12px;" width="100%">
<tr style="border-radius: 10;">
      <td class="ent" style="width:20%; border-top-left-radius: 10px;border-bottom-left-radius: 10px;">Lignes Budgetaire</td>
      <td class="ent" style="width:15%">Ev&egrave;nements</td>
      <td class="ent" style="width:40%">D&eacute;signation</td>
      <td class="ent" style="width:5%">Qt&eacute;</td>
      <td class="ent" style="width:10%">P.U. <?=$Udevise;?></td>
      <td class="ent" style="width:10%;border-top-right-radius: 10px;border-bottom-right-radius: 10px;">Total HT</td>
 </tr>	
</table>-->
<table id="detail" style="margin-top: 10px;border-collapse: collapse;font-size: 12px;" width="100%">
	<thead style="margin-bottom: 5px">
	<tr style="border-radius: 10;color: white;font-size: 12px;">
      <td class="ent" style="width:20%; border-top-left-radius: 10px;">Lignes Budgetaire</td>
      <td class="ent" style="width:15%">Ev&egrave;nements</td>
      <td class="ent" style="width:40%">D&eacute;signation</td>
      <td class="ent" style="width:5%">Qt&eacute;</td>
      <td class="ent" style="width:10%">P.U. <?=$Udevise;?></td>
      <td class="ent" style="width:10%;border-top-right-radius: 10px;">Total HT</td>
 </tr>
	</thead>
	<tbody style="margin-top: 5px;">
   <?php
    $sql_detail="SELECT AR_Ref,Lignes_budgtaire,DL_Design,DL_Qte,e.code event,
	DL_PrixUnitaire,DL_PrixUnitaire*DL_Qte AS total_ht
		FROM commande_detail cd LEFT JOIN evenement e ON e.code=cd.idEvenement
		WHERE nDocument LIKE '$idModif'";
						//die($sql_detail);
			$resultat_detail=mysql_query($sql_detail);
	   echo mysql_error();
			$nbre =mysql_num_rows($resultat_detail);
			if($nbre>0){
				$alt=0;
				$totalbl=0;$totalblttc=0;
				$n=0;
			$firstChildS='firstChildS';
			$lastChildS='lastChildS';
			$firstChildE='firstChildE';
			$lastChildE='lastChildE';
			$firstRow='firstRow';
			$lastRow='lastRow';	
			while($retour=mysql_fetch_object($resultat_detail)){
				if($n==0 && $n==$nbre-1){
					$firstChildS='firstChildS';
					$lastChildS='lastChildS';
					$firstChildE='firstChildE';
					$lastChildE='lastChildE';
					$firstRow='firstRow';
					$lastRow='lastRow';	
				}else if($n==0){
					$firstChildS='firstChildS';
					$lastChildS='lastChildS';
					$firstChildE='';
					$lastChildE='';
					$firstRow='firstRow';
					$lastRow='';
				}else if($n==$nbre-1){
					$firstChildS='';
					$lastChildS='';
					$firstChildE='firstChildE';
					$lastChildE='lastChildE';
					$firstRow='';
					$lastRow='lastRow';
				}else{
					$firstChildS='';
					$lastChildS='';
					$firstChildE='';
					$lastChildE='';
					$firstRow='';
					$lastRow='';
				}
				$n++;
				$alt++;
				if(fmod($alt,2)==0) $cl="pair"; else $cl="imp"; 
		?>
      <tr >
        <td class=" <?=$firstChildE?> <?=$firstRow?> <?=$lastRow?>" style="width:20%;"><?=utf8_decode($retour->Lignes_budgtaire);?></td>
        <td class="<?=$firstRow?> <?=$lastRow?>" style="width:15%;"><?=$retour->event;?></td>
        <td class="<?=$firstRow?> <?=$lastRow?>" style="width:40%;"><?=utf8_decode($retour->DL_Design);?></td>
        <td class="<?=$firstRow?> <?=$lastRow?>" style="width:5%;text-align:center;"><?=number_format($retour->DL_Qte,2,',',' ');?></td>
        <td class="<?=$firstRow?> <?=$lastRow?> <?php if($frs_check==1) echo 'class="activ"'?>" style="width:10%;text-align:right;" ><?=number_format($retour->DL_PrixUnitaire,2,',',' ');?></td>
        <td class=" <?=$lastChildE?> <?=$firstRow?> <?=$lastRow?> activ" style="width:10%;text-align:right;" ><?=number_format($retour->total_ht,2,',',' ');?></td>
        
       </tr>
	<?php
				}
	?>
    			
    <?php
			
	}else{
		?>
      <tr >
      	<td  colspan="8" style="text-align:center;color:#093;font-weight:bold;font-size:12px;border: 1px;border-radius: 10px">
            	<img src="../../images/grid.task.gif" align="absmiddle" style="cursor:"> Aucune ligne !!
            </td>
		</tr>
    <?php
		}
   ?>
	</tbody>	
</table>
<table id="basI" style="margin-top: 100px;font-size: 12px;width:100%;border-collapse:collapse;">
	<tr>
		<td rowspan="3" style="width: 70%;border-radius: 10px;">
			<table id="bas" style="font-size: 12px;width:100%;">
			<tr>
				<td style="width: 30%;border-radius: 10px;text-align: center;"><strong>Observations :</strong></td>
				<td style="width: 70%;border-radius: 10px;"></td>
			</tr>
			<tr>
				<td style="width: 100%;border: 0px;text-align: left;font-style:italic;" colspan="2">
				Arr&ecirc;t&eacute; le pr&eacute;sent bon de Réception &agrave; la somme de : <br>	
				<?=ucfirst(chifre_en_lettre(number_format($total_ttc,2,'.',''),$Udevise));?>	
				</td>
			</tr>	
			</table>
		</td>
		<td rowspan="3" style="width: 4%;border: 0px"></td>
		<td class="grisI firstChildS" style="width: 13%"><strong>Total HT :</strong></td>
		<td class="lastChildS" style="width: 13%;text-align: right;"><?=number_format($total_ht,2,',',' ');?></td>
	</tr>
	<tr>
		<td class="grisI" style="width: 13%"><strong>Total TVA :</strong></td>
		<td style="width: 13%;text-align: right;"><?=number_format($total_tva,2,',',' ');?></td>
	</tr>
	<tr>
		<td class="grisI firstChildE" style="width: 13%"><strong>Total TTC :</strong></td>
		<td class="lastChildE" style="width: 13%;text-align: right;"><?=number_format($total_ttc,2,',',' ');?></td>
	</tr>
	</table>
	
  <table id="liste" style="width: 100%; margin-top:20px;border-radius: 5px;">
  <tr><th class="titre gris"  colspan="<?=($typeAchat=='Prestation')?'2':'3'?>" style="text-align: center;padding: 6px; width:100%;border:1px">
	  VALIDATIONS DE LA RECEPTION</th></tr>
        <tr>
			
        <td style="width:<?=($typeAchat=='Prestation')?'50':'33'?>%;height:160px;vertical-align:top;border:1px;border-radius: 10px;">
        <div class="data" style="width:100%;text-align: center"><?=($rpNom);?></div>
        <div class="data" style="width:100%;text-align: center"><?=($rpFonction);?></div>
        <div class="data" style="width:100%;text-align: center">
        <?php
			$output_dir = "../../data/signatures/";
			$file_e=($fichier_signer_rp!='' && file_exists($output_dir.$fichier_signer_rp));
			//echo($file_e.$output_dir.$fichier_signer_rp);
			if($file_e==true && $idSignerRP!='0'){
				echo '<img src="'.$output_dir.$fichier_signer_rp.'"  style="height:100px"/>';
			}
		?>
        </div>     
          </td>
			<?php
			if($typeAchat=='Marchandise'){
			?>
        <td style="width:34%;height:160px;vertical-align:top;border:1px;border-radius: 10px;">
        <div class="data" style="width:100%;text-align: center"><?=($gsNom);?></div>
        <div class="data" style="width:100%;text-align: center"><?=($gsFonction);?></div>
        <div class="data" style="width:100%;text-align: center">
        <?php
			$output_dir = "../../data/signatures/";
			$file_e=($fichier_signer_gs!='' && file_exists($output_dir.$fichier_signer_gs));
			//echo($file_e.$output_dir.$fichier_signer_rp);
			if($file_e==true && $idSignerGS!='0'){
				echo '<img src="'.$output_dir.$fichier_signer_gs.'"  style="height:100px"/>';
			}
		?>
        </div>     
          </td>
		  <?php	}?>
        <td style="width:<?=($typeAchat=='Prestation')?'50':'33'?>%;height:160px;vertical-align:top;border:1px;border-radius: 10px;">
        <div class="data" style="width:100%;text-align: center"><?=($deNom);?></div>
        <div class="data" style="width:100%;text-align: center"><?=($deFonction);?></div>
		<div class="data" style="width:100%;text-align: center" >
        <?php
		$file_e=($fichier_signer_de!='' && file_exists($output_dir.$fichier_signer_de));
			//echo($file_e.$output_dir.$fichier_signer_de);
			if($file_e==true && $idSignerDE!='0'){
				echo '<img src="'.$output_dir.$fichier_signer_de.'"  style="height:100px"/>';
			}
		?>
        </div>     
        </td>
        
        
        </tr>
</table>
 
</page>