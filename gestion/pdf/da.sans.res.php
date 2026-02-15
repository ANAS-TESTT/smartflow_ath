<?php
//=========================
if(isset($idModif)){
	$query_modif=mysql_query("SELECT soc.rs as soc,bl.*,bl.signe,bl.idSG,
								dem.nom demnom,user_creat,dem.fonction demfonction,bl.date_creat,
								vali.id valiId, vali.nom valinom,vali.fonction valifonction,dateValid,
								bl.frs_check,bl.frs1,frs2,frs3,frs4
	
								FROM bl_ent bl  JOIN societe soc ON bl.idSociete=soc.id
								LEFT JOIN utilisateur dem ON dem.id=bl.user_creat
								LEFT JOIN utilisateur vali ON vali.id=bl.idValid
								
								WHERE bl.id=".$idModif."");
	if($rech=mysql_fetch_object($query_modif)){
		$Urefda=$rech->id;
		$Urefda_old=$rech->old_id;
		$Udateda=$rech->dateda;
		$Usociete=$rech->soc;
		
		$demnom=$rech->demnom;
		$demfonction=$rech->demfonction;
		$demdate=DateFormating($rech->date_creat);
		$demfonction=$rech->demfonction;
		$valinom=$rech->valinom;
		$valiId=$rech->valiId;
		$valifonction=$rech->valifonction;
		$objetDem=$rech->objetDem;
		$dateValid=DateFormating($rech->dateValid);
		
		$frs_check=$rech->frs_check;
		$Ufrs1=$rech->frs1;
		$Ufrs2=$rech->frs2;
		$Ufrs3=$rech->frs3;
		$Ufrs4=$rech->frs4;
		$Usigne=$rech->signe;
		$sgID=$rech->idSG;
		$user_creat=$rech->user_creat;
		$Usigner=$rech->signe;
		$Usigner_dp=$rech->signe_dp;
		
		$sql_detail="SELECT sum(pu*qte) as total,
		 sum(pu1*qte) as total1, sum(pu2*qte) as total2,
		  sum(pu3*qte) as total3, sum(pu4*qte) as total4
						FROM bl_detail bld JOIN bl_ent bl ON bl.id=bld.idDA
						WHERE idDA=$idModif
						";
						//die($sql_detail);
			$resultat_detail=mysql_query($sql_detail);
			if($retour=mysql_fetch_object($resultat_detail))
			$total= $retour->total;
			$total1= $retour->total1;
			$total2= $retour->total2;
			$total3= $retour->total3;
			$total4= $retour->total4;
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
.titre{
	font-weight:bold;
	font-size:13px;
	text-align:center;
	}
#info{
	margin-top:10px;
	width:100%}
	
#liste tr.pair{
	background:#E9E9E9;}
.activ{
	background:#E9E9E9;
	font-weight:bold;}
</style>

<page  backtop="76mm" backbottom="0mm" backleft="0mm" backright="0mm" style="font-family:Arial, Helvetica, sans-serif">
<page_header>
<table style="width: 100%;padding-bottom:2px; padding:0px">
			<tr>
				<td style="text-align: left;	width: 67%; vertical-align:bottom;font-size:20px;text-transform:uppercase">
              <img src="../../images/logof.png" style="height:105px;width:auto"></td>
				<td style="text-align: right;	width: 33%; vertical-align:bottom;font-weight:bold;"></td>
			</tr>
</table>
<table id="info">
      
<tr>
            <th scope="row" width="11%">REF DA              </th>
            <td >:
            <?php
            if($Urefda_old!=0) $Ref=$Urefda.' ('.$Urefda_old.')'; else $Ref=$Urefda;
			?>
             <?=@$Ref;?></td>
             <td style="text-align: left;	width: 100%; vertical-align:bottom;font-size:20px;text-transform:uppercase;text-align:center">Demande d'achat</td>
            </tr>
            <tr>
            <th width="11%" scope="row">Date </th>
            <td width="89%" colspan="2">: <?=@DateFormating($Udateda);?></td>
            
            
            </tr>
            <tr>
            <th width="11%" scope="row">Objet </th>
            <td width="89%" colspan="2">: <?=utf8_decode(@$objetDem);?></td>
            
            </tr>
            <tr>
            <th width="11%" scope="row">FRS 1 </th>
            <td width="89%" colspan="2">: <?=utf8_decode(@$Ufrs1);?></td>
            
            </tr>
            <tr>
            <th width="11%" scope="row">FRS 2 </th>
            <td width="89%" colspan="2">: <?=utf8_decode(@$Ufrs2);?></td>
            
            </tr>
            <tr>
            <th width="11%" scope="row">FRS 3 </th>
            <td width="89%" colspan="2">: <?=utf8_decode(@$Ufrs3);?></td>
            
            </tr>
            <tr>
            <th width="11%" scope="row">FRS 4 </th>
            <td width="89%" colspan="2">: <?=utf8_decode(@$Ufrs4);?></td>
            
            </tr>
</table>
<table id="liste" cellspacing="0" cellpadding="0">
    <tr>
    
      <th scope="col" style="width:60%">Article</th>
      <th scope="col" style="width:13%">Code budget</th>
      <th scope="col" style="width:10%">Unit&eacute;</th>
      <th scope="col" style="width:17%">Quanti&eacute;</th>
      
      
      	
    </tr>
</table>
</page_header>
<page_footer>
		<table style="width: 100%; border-top: solid 1px #000; font-family:Arial, Helvetica, sans-serif; font-size:11px;">
			<tr>
				<td style="text-align: left;width: 15%">&nbsp;</td>
			  <td style="text-align: center;width: 70%;color:#5A0848">
				  <strong>Association Troph&eacute;e Hassan ii </strong><br>
          T&eacute;l: +212 (0) 537 755 636 - E-mail : contact@ath.ma - La Pin&egrave;de Souissi, Rabat-Maroc  www.hassan2golftrophy.com</td>
		<td style="text-align: right;width:15%">[[page_cu]]/[[page_nb]]</td>
		</tr>
		</table>
</page_footer>
<table id="liste" cellspacing="0" cellpadding="0">    
   <tbody id="lignesdetail">
   <?php
   $sql_detail="SELECT   article,unite,bld.pu ,articleSaisi,codeBudget,
   bld.pu1 ,bld.pu2 ,bld.pu3 ,bld.pu4 ,bld.qte,bld.observation,
						pu*qte as totalttc
						FROM bl_detail bld  
						WHERE idDA=$idModif
						";
						//die($sql_detail);
			$resultat_detail=mysql_query($sql_detail);
			$nbre =mysql_num_rows($resultat_detail);
			if($nbre>0){
				$alt=0;
				$totalbl=0;$totalblttc=0;
			while($retour=mysql_fetch_object($resultat_detail)){
				
				$alt++;
				  if(fmod($alt,2)==0) $cl="pair"; else $cl="imp";
				  $totalbl+=$retour->total;
				  $totalblttc+=$retour->totalttc;
			
			
			
			
		?>
      <tr >
        <td style="width:60%;"><?=utf8_decode($retour->articleSaisi);?></td>
        <td style="width:13%;"><?=utf8_decode($retour->codeBudget);?></td>
        <td style="width:10%;"><?=$retour->unite;?></td>
        <td style="width:17%;text-align:right;"><?=number_format($retour->qte,2,',',' ');?></td>
        
      	
       </tr>
	<?php
				}
	?>
    			
			   
    <?php
			
	}else{
		?>
      <tr >
      	<td colspan="8" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
            	<img src="../../images/grid.task.gif" align="absmiddle" style="cursor:"> Aucune ligne !!
            </td>
		</tr>
    <?php
		}
   ?>
   </tbody>
   
      <tr >
      	<td colspan="8" style="text-align:center;font-weight:bold;font-size:11px;border-top:#000 solid 1px;">&nbsp;</td>
		</tr>
   <tfoot>
   
   </tfoot>
   
  </table>
  <table id="liste" >
  <tr><td class="titre" style="width:50%;">Demandeur</td>
  <td class="titre" style="width:50%;">Valideur</td></tr>
        <tr>
        <td style="width:50%;height:160px;vertical-align:top;">
        <div class="label">Nom &amp; pr&eacute;nom : </div>
        <div class="data"><?=utf8_decode($demnom);?></div>
        <div class="label">Fonction / Grade : </div>
        <div class="data" style="width:68%"><?=utf8_decode($demfonction);?></div>
        <div class="label">Date : </div><div class="data"><?=$demdate?></div>
        <div class="label">Signature : </div>
        <div class="data"><?php
			$output_dir = "../../data/signatures/";
			$fichier=$user_creat.".png";
			
			if(file_exists($output_dir.$fichier)){
				echo '<img src="'.$output_dir.$fichier.'"  style="height:100px"/>';
			}
		?></div>
        </td>
        <td style="width:50%;height:160px;vertical-align:top;">
        <div class="label">Nom &amp; pr&eacute;nom : </div>
        <div class="data"><?=utf8_decode($valinom);?></div>
        <div class="label">Fonction / Grade : </div>
        <div class="data"><?=utf8_decode($valifonction);?></div>
        <div class="label">Date : </div><div class="data"><?=$dateValid?></div>
        <div class="label">Signature : </div>
        <div class="data"><?php
			$output_dir = "../../data/signatures/";
			$fichier=$valiId.".png";
			if(file_exists($output_dir.$fichier) && $Usigner_dp=='Oui'){
				echo '<img src="'.$output_dir.$fichier.'"  style="height:100px" />';
			}
		?></div>
        </td>
        
        
        </tr>
 </table>
 <table id="liste" >
         <tr>
         
        <td style="width:100%;vertical-align:top;height:160px;" class="titre">
        Le Secr&eacute;taire G&eacute;n&eacute;ral<br>
			<?php
			$signe_sg = "../../data/signatures/sg.png";
			if(file_exists($signe_sg) ){
				echo '<img src="'.$signe_sg.'" style="height:100px"/>';
			}
			
		?>
        </td>
        </tr>
 </table>
</page>