<?php

//=========================
include('../../includes/chifrenlettre.inc.php');
extract($_GET);
if(isset($idModif)){
	$sql="SELECT soc.rs as soc,bl.*,d.D_Intitule dev,year(bl.dateda) annee,
				
				sum(pu*qte*(1+(a.taxe)/100)) total_ttc,
				sum(pu*qte) as total_ht,
				sum(pu*qte*(a.taxe)/100) as taxe,
				
				sum(pu2*qte*(1+(a.taxe)/100)) total_ttc2,
				sum(pu2*qte) as total_ht2,
				sum(pu2*qte)*((a.taxe)/100) as taxe2,
				
				sum(pu3*qte*(1+(a.taxe)/100)) total_ttc3,
				sum(pu3*qte) as total_ht3,
				sum(pu3*qte)*((a.taxe)/100) as taxe3,
				
				bl.idDevise,bl.observation,
				
				dem.nom demnom,bl.idCreate user_creat,dem.fonction demfonction,bl.dateCreate date_creat,
				bl.idSignerRP,bl.idSignerRP, 
				bl.idSignerDE,bl.idSignerDE, 
				bl.frs_check, f1.NomFrs AS frs,f1.adresse,
					 sum(pu1*qte) as total1, 
					 sum(pu2*qte) as total2,
					  sum(pu3*qte) as total3,
					  rp.nom rpNom,rp.fonction rpFonction,
					rp.fichier_signature fichier_signature_rp

				FROM bl_ent bl  JOIN societe soc ON bl.idSociete=soc.id
				JOIN bl_detail bld ON bl.id=bld.idDA
				LEFT JOIN article a ON a.codeArticle=bld.article
				LEFT JOIN fournisseur f1 ON f1.codeFrs =bl.frs1
				LEFT JOIN utilisateur dem ON dem.id=bl.idCreate
				LEFT JOIN utilisateur rp ON rp.id=bl.idSignerRP
				LEFT JOIN devise d ON d.id=bl.idDevise
				WHERE bl.id=".$idModif." ";
							//	die($sql);
	$query_modif=mysql_query($sql);
	echo mysql_error();
	if($rech=mysql_fetch_object($query_modif)){
		$Urefda=$rech->id;
		$Urefda_old=$rech->old_id;
		$Uannee=$rech->annee;
		$Udateda=$rech->dateda;
		$Usociete=$rech->soc;
		$Udevise=$rech->dev;
		$idSignerDE=$rech->idSignerDE;
		$dateSignerDE=DateFormating($rech->dateSignerDE);
		$idSignerRP=$rech->idSignerRP;
		$dateSignerRP=DateFormating($rech->dateSignerRP);
		
		$objetDem=htmlentities($rech->objetDem);
		$Umodalite=htmlentities($rech->modalitePaiement);
		$frs_check=$rech->frs_check;
		$Ufrs=$rech->frs;
		$Ufrs2=$rech->frs2;
		$Ufrs3=$rech->frs3;
		$sgID=$rech->idSG;
		$user_creat=$rech->user_creat;
		$Usigner=$rech->signe;
		$Usigner_dp=$rech->signe_dp;
		
			$total_ttc= $rech->total_ttc;
			$total_ht= $rech->total_ht;
			$taxe= $rech->taxe;
		
			$total_ttc2= $rech->total_ttc2;
			$total_ht2= $rech->total_ht2;
			$taxe2= $rech->taxe2;
		
			$total_ttc3= $rech->total_ttc3;
			$total_ht3= $rech->total_ht3;
			$taxe3= $rech->taxe3;
		
			$Uobservation=htmlentities($rech->observation) ;
			$Uadresse= htmlentities($rech->adresse);
			$rpNom=htmlentities($rech->rpNom);
			$rpFonction=htmlentities($rech->rpFonction);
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
	tbody td{
		font-size:10px;
	}
</style>

<page orientation="paysage" backtop="35mm" backbottom="0mm" backleft="0mm" backright="0mm" style="font-family:Arial, Helvetica, sans-serif">
<page_header>
<table style="width: 100%;padding:0px">
<tr>
	<td style="text-align: left;width:15%; vertical-align:bottom;font-size:20px;text-transform:uppercase">
	 <img src="../../images/logof.png" style="height: 100px">
	</td>
	<td style="width: 85%;">
	<table style="width: 100%">
	<tr>
		<td class="gris title"  style="width: 60%" colspan="2">SUPPORT D'ENGAGEMENT N&deg; :<span style="margin-left: 20px;"><?='DA'.$Urefda.'/'.$Uannee;?></span></td>
		<td  rowspan="2" style="text-align:center;
				   width: 40%; 
				   font-size:13px;
				   text-transform:uppercase;
				   border: 1px;border-radius: 10;">
			<b><?=utf8_decode(@$Ufrs);?></b><br><br>
			<?=utf8_decode(@$Uadresse);?>
		</td>
	</tr>
	<tr>
	<td class="firstChildS firstChildE"  style="width:30%;vertical-align: top; padding: 6px;border: 1px; background: #B3B3B3;color: white;" >
	<span>DATE :<br> 
	DEMANDEUR :<br> 
	DATE/DELAI LIVRAISON :
	</span>
	</td>
	<td class="lastChildS lastChildE" style="width:30%;vertical-align: top;padding: 6px;border: 1px;"><?=@DateFormating($Udateda);?><br> 
	<?=utf8_decode($rpNom);?><br>
	</td>	
	</tr>	        
	</table>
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
<div style="width: 100%;border: 1px;border-radius: 10;padding: 8px">
<span style="font-weight: bold">OBJET DE LA DEPENSE :</span><span style="margin-left: 20px;"><?=utf8_decode($objetDem);?></span>
</div>	
<table style="width: 100%;margin-top:5px">
	<tr>
	<td style="width: 60%; font-size: 11px;padding-top: 6px;padding-bottom: 5px">Joindre un &eacute;chantillon : Termes de r&eacute;f&eacute;rence du produit / Service chaque fois que cela est exig&eacute;</td>
	<td   style="width: 30%;font-size: 12px;padding-top: 6px;padding-bottom: 5px;text-align: center;border: 1px;border-radius: 10;background: #B3B3B3;color: white;" ><span style="font-weight: bold">DEVISE :</span> <?=$Udevise;?></td>
	<td style="width: 10%;">&nbsp;</td>
	</tr>
</table>
<!--<table  style="margin-top: 2px;border-collapse: collapse;color: white;font-size: 12px;" width="100%">	
	<tr>
      <th class="ent" style="width:12%; border-top-left-radius: 10px;border-bottom-left-radius: 10px;">Lignes Budgetaire</th>
      <th class="ent" style="width:10%">Ev&egrave;nements</th>
      <th class="ent" style="width:30%">D&eacute;signation</th>
      <th class="ent" style="width:8%">Quanti&eacute;</th>
      <th class="ent" style="width:10%"><?=$Ufrs;?></th>
      <th class="ent" style="width:10%"><?=$Ufrs2;?></th>
      <th class="ent" style="width:10%"><?=$Ufrs3;?></th>
      <th class="ent" style="width:10%;border-top-right-radius: 10px;border-bottom-right-radius: 10px;">Total HT</th>
   </tr>
</table>-->
<table id="detail" style="margin-top: 2px;border-collapse: collapse;font-size: 12px;" width="100%">
	<thead>
	<tr style="color: white;font-size: 12px;">
      <th class="ent" style="width:16%; border-top-left-radius: 10px;">Lignes Budgetaire</th>
      <th class="ent" style="width:10%">Ev&egrave;nements</th>
      <th class="ent" style="width:26%">D&eacute;signation</th>
      <th class="ent" style="width:8%">Quanti&eacute;</th>
      <th class="ent" style="width:10%"><?=$Ufrs;?></th>
      <th class="ent" style="width:10%"><?=$Ufrs2;?></th>
      <th class="ent" style="width:10%"><?=$Ufrs3;?></th>
      <th class="ent" style="width:10%;border-top-right-radius: 10px;">Total HT</th>
   </tr>
	</thead>
	<tbody>
   <?php
   $sql_detail="SELECT  article,unite,bld.pu ,codeBudget,articleSaisi,
					   code2,libelle,e.code evenement,
					   bld.pu1 ,bld.pu2 ,bld.pu3 ,bld.pu4 ,bld.qte,bld.observation,
						pu*qte as totalht,
						pu*qte*(1+(a.taxe)/100) as totalttc
						FROM bl_detail bld  
						LEFT JOIN article a ON a.codeArticle=bld.article
						LEFT JOIN codebudget cb on cb.code2 = bld.codeBudget
						LEFT JOIN evenement e ON e.code=bld.evenement
						WHERE idDA=$idModif
						";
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
				  $totalbl+=$retour->total;
				  $totalblttc+=$retour->totalttc;  
		?>
      <tr >
        <td class=" <?=$firstChildE?> <?=$firstRow?> <?=$lastRow?>" style="width:16%;"><?=utf8_decode(htmlentities($retour->libelle));?></td>
        <td class="<?=$firstRow?> <?=$lastRow?>" style="width:10%;"><?=$retour->evenement;?></td>
        <td class="<?=$firstRow?> <?=$lastRow?>" style="width:26%;"><?=utf8_decode($retour->articleSaisi);?></td>
        <td class="<?=$firstRow?> <?=$lastRow?>" style="width:8%;text-align:center;"><?=number_format($retour->qte,2,',',' ');?></td>
        <td class="<?=$firstRow?> <?=$lastRow?> <?php if($frs_check==1) echo 'class="activ"'?>" style="width:10%;text-align:right;" ><?=number_format($retour->pu1,2,',',' ');?></td>
        <td class="<?=$firstRow?> <?=$lastRow?> <?php if($frs_check==2) echo 'class="activ"'?>" style="width:10%;text-align:right;" ><?=number_format($retour->pu2,2,',',' ');?></td>
        <td class="<?=$firstRow?> <?=$lastRow?> <?php if($frs_check==3) echo 'class="activ"'?>" style="width:10%;text-align:right;" ><?=number_format($retour->pu3,2,',',' ');?></td>
        <td class=" <?=$lastChildE?> <?=$firstRow?> <?=$lastRow?> activ" style="width:10%;text-align:right;" ><?=number_format($retour->totalht,2,',',' ');?></td>
        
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
<table id="bas" style="margin-top: 20px;font-size: 12px;width:100%">
<tr>
	<td colspan="2" style="width: 80%;"><strong>Observation : </strong> <span style="margin-left: 12px;"><?=$Uobservation?></span></td>
	<td rowspan="3"  style="width: 20%;vertical-align: top">
	<table  style="font-size: 12px;width:100%" id="bas">
	<tr>
		<td style="width: 100%;border: 0px;border-radius:  0px;">
			<table  style="border-collapse: collapse;font-size: 12px;width:100%" id="basI">
					<tr>
					<td class="grisI firstChildS" style="width: 50%;"><strong>Total HT :</strong></td>
					<td class="lastChildS" style="width: 50%;text-align: right;"><?=number_format($total_ht,2,',',' ');?></td>
					</tr>
					<tr>
					<td class="grisI" style="width: 50%;"><strong>Total TVA :</strong></td>
					<td  style="width: 50%;text-align: right;"><?=number_format($taxe,2,',',' ');?></td>
					</tr>
					<tr>
					<td class="grisI firstChildE" style="width: 50%;"><strong>Total TTC :</strong></td>
					<td class="lastChildE" style="width: 50%;text-align: right;"><?=number_format($total_ttc,2,',',' ');?></td>
					</tr>
			</table>	
		</td>
	</tr>	
	
	<tr>
	<td  style="text-align: center;width: 100%" class="gris"><strong>Modalit&eacute; de paiment :</strong></td>
	</tr>
	<tr >
	<td style="border: 0px;text-align: center;width: 100%" ><?=utf8_decode($Umodalite)?></td>	
	</tr>		
	</table>
	</td>
</tr>
<tr>
	<td colspan="2" class="gris" style="text-align: center;"><strong>SIGNATURES POUR VALIDATION</strong></td>
</tr>
<tr>
	<td style="width: 40%;">
	Nom &amp; pr&eacute;nom <span> : <?=utf8_decode($rpNom);?></span><br><br>
	Fonction <span> : <?=utf8_decode($rpFonction);?></span><br><br>
	Date <span> : <?=$dateSignerRP?></span><br>
		<?php
			$output_dir = "../../data/signatures/";
			$file_e=($fichier_signer_rp!='' && file_exists($output_dir.$fichier_signer_rp));
			//echo($file_e.$output_dir.$fichier_signer_rp);
			if($file_e==true && $idSignerRP!='0'){
				echo '<img src="'.$output_dir.$fichier_signer_rp.'"  style="height:100px;margin-left:60px"/>';
			}
		?>
		
	</td>
	<td  style="width: 40%;">
	Nom &amp; pr&eacute;nom <span> : <?=utf8_decode($deNom);?></span><br><br>
	Fonction <span> : <?=utf8_decode($deFonction);?></span><br><br>
	Date <span> : <?=$dateSignerDE?></span><br>
        <?php
			$file_e=($fichier_signer_de!='' && file_exists($output_dir.$fichier_signer_de));
			//echo($file_e.$output_dir.$fichier_signer_rp);
			if($file_e==true && $idSignerDE!='0'){
				echo '<img src="'.$output_dir.$fichier_signer_de.'"  style="height:100px;margin-left:60px"/>';
			}
		?>
	</td>
</tr>
</table>
</page>