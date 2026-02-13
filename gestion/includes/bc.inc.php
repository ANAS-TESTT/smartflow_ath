<?php
ob_start();
session_start();
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//=========================
extract($_GET);
//=================entete doc
$sql_ent="SELECT c.* ,f.NomFrs frs,da.idCreate idDemandeur,
GROUP_CONCAT(CONCAT('<a href=\"../data/documents/',docs.fichier,'\" target=\"_blank\">',docs.nom,'</a>') SEPARATOR ' | ') documents,
bl.nDocument numBL
FROM commande c LEFT JOIN fournisseur f ON f.codeFrs=c.idFrs
LEFT JOIN commande bl ON bl.idAncien=c.nDocument AND bl.typeDoc='BR'
LEFT JOIN bl_ent da ON da.id=c.idAncien
LEFT JOIN documents_bl docs ON docs.`idBL` = da.id
WHERE c.nDocument LIKE '".$idModif."'
GROUP BY c.nDocument";
$res_ent=mysql_query($sql_ent);
echo mysql_error();
if($ent=mysql_fetch_object($res_ent)){
	$Unbc=$ent->nDocument;
	$Uda=$ent->idAncien;
	$Utotal_ttc=$ent->total_ttc;
	$Udevise=$ent->devise;
	$statut=$ent->etat;
	$UdateBC=$ent->date;
	$Ufournisseur=$ent->frs;
	$Udevise=$ent->devise;
	$Utotal_ttc_mad=$ent->total_ttc_mad;
	$UsignerTG=$ent->signerTG;
	$UsignerDE=$ent->signerDE;
	$UdateSignerTG=$ent->dateSignerTG;
	$UdateSignerDE=$ent->dateSignerDE;
	$Unotifier=$ent->notifier;
	$UidDemandeur=$ent->idDemandeur;
	$demandeur=$ent->Demandeur;
	$Uobjet=$ent->Objet_de_la_commande;
	$observationDE=$ent->observationDE;
	$observationTG=$ent->observationTG;
	$documents=$ent->documents;
	$envoyer=$ent->envoyer;
	$Modalits_de_paiement_1=$ent->Modalits_de_paiement_1;
	$Modalits_de_paiement_2=$ent->Modalits_de_paiement_2;
	$Modalits_de_paiement_3=$ent->Modalits_de_paiement_3;
	$Modalits_de_paiement_4=$ent->Modalits_de_paiement_4;
	$Modalits_de_paiement_5=$ent->Modalits_de_paiement_5;
	if($ent->numBL!='') $brExist='Oui'; else $brExist='Non';
}
else{
	$UsignerDE='Non';
	$UsignerTG='Non';
}
if($statut=='encours' && $_SESSION['util_gda_signataire']=='tg'){
	$valider='Signer';
}
elseif($statut=='signerTG' && $_SESSION['util_gda_signataire']=='de'){
	$valider='Signer';
}else{
	$valider='';
}
if($_SESSION['util_gda_droit_devalider']==1 && $statut=='signerDE'){
	$devalider_de=1;
}else $devalider_de=0;
?>
<style type="text/css">
	form#formulaire_v table td{
		font-size: 11px;
	}
	div.info_upload{
		color: #E2AA41;
		font-style:italic;
		font-size:11px;
	}
</style>
<script type="text/javascript">
// JavaScript Document
$(function(){
	
	$("#MyDiv").hide();
	let numero_page=$("#pages").val();
	$("#press").on('click',function() {
			initializer_upload();
			var dis=$("#MyDiv").css('display');
			if(dis=="none"){
				$("#MyDiv").show('blind');
				$(this).attr('value','Masquer détails');
				chargerLignes();
			}
			else{
				$("#MyDiv").hide('blind');
				$(this).attr('value',' Détails... ');
			}

	});
	
	$("[name=showDA]").click(function(e){
				id=$("#idModif").val();	
				var w = screen.width;
				var h = screen.height;
				idModif = $("#idModif").val();	
				window.open("pdf/da.pdf.php?idModif="+idModif,"Impression DA","menubar=no, status=no, scrollbars=yes, menubar=no, width="+w+", height="+h+"");	
			});
	$(document).on('keyup',"[name=UcodeSignature]",function(e){
				if(e.keyCode==13){
					$(".confirm").click();
				}	
			});
$(".validerBC").click(function(){	
	idModif=$("#idModif").val();
	validation=this.id;
	$.confirm({
			title:'Signature BC',
			text:"Voulez vous vraiment signer la commande n° : "+idModif+"?<br>"+
			'<strong style="color:green">Code signature :</strong>  <input type="text" name="UcodeSignature"  autocomplete="off"/>',
			confirm:function(button){
				messageBox('Patientez SVP...','../images/ajax.loader.gif','loading');
				codeSignature= $("input[name=UcodeSignature]").val();		
				$.post("ajax/validation.bc.ajax.php", 
					{idModif:idModif,codeSignature:codeSignature,validation:validation} , 
					function(data){
				if((data.erreur!=null && data.erreur!='')){
					messageBox(data.erreur,'../images/err.png','err');
				}	
				else {
					messageBox(data.message,'../images/valide.png','information');	
					setTimeout(
					  function() 
					  {
						chercher(numero_page,'');
						$("#message").fadeOut('slow');
						$("#box-background").fadeOut('slow');
					  }, 5000);
				}	
	},"json");
}		//========end confirm
			});
	setTimeout(function(){
			$("input[name=UcodeSignature]").focus();
		},500)
});
$(".devalider_de").click(function(){
	idModif= $("#idModif").val();
	$.confirm({
		text:"Voulez vous vraiment dévalider cette commande ?",
		confirm:function(button){

		messageBox('Patientez SVP...','../images/ajax.loader.gif','loading');
		$.post("ajax/devalidation.de.ajax.php", 
		{idModif:idModif,doc:'bc'} ,
		function(data){
		if((data.erreur!=null && data.erreur!='')){
			messageBox(data.erreur,'../images/err.png','err');
		}	
		else {
			messageBox(data.message,'../images/valide.png','information');	
			setTimeout(
				  function() 
				  {
					chercher(1,'');
					$("#message").fadeOut('slow');
					$("#box-background").fadeOut('slow');
				  }, 2000);
		}	
		},"json");
		}
	});
});	
$("#devalider").click(function(){	
	idModif=$("#idModif").val();
	da=$(this).attr('data-id');
	$.confirm({
			title:'Dévalidation BC',
			text:"Dévalidez-vous la commande n° :"+idModif+"?",
			confirm:function(button){
				messageBox('Patientez SVP...','../images/ajax.loader.gif','loading');
				$.post("ajax/devalider.bc.ajax.php", 
					{da:da,bc:idModif} , 
					function(data){
					if((data.erreur!=null && data.erreur!='')){
						messageBox(data.erreur,'../images/err.png','err');
					}	
					else {
						messageBox(data.message,'../images/valide.png','information');	
						setTimeout(
						  function() 
						  {
							chercher(numero_page,'');
							$("#message").fadeOut('slow');
							$("#box-background").fadeOut('slow');
						  }, 5000);
					}	
	},"json");
}		//========end confirm
			});
	return false;
});
$(".notification").click(function(){	
	idModif=$("#idModif").val();
	observationDE=$("#observationDE").val();
	observationTG=$("#observationTG").val();
	$.confirm({
			title:'Notification TG',
			text:"Envoyer une notification au demandeur, son responsable et le CG, Cmde n° :"+idModif+"?",
			confirm:function(button){
				messageBox('Patientez SVP...','../images/ajax.loader.gif','loading');
				$.post("ajax/notifier.tg.ajax.php", 
					{bc:idModif,observationDE:observationDE,observationTG:observationTG} , 
					function(data){
					if((data.erreur!=null && data.erreur!='')){
						messageBox(data.erreur,'../images/err.png','err');
					}	
					else {
						messageBox(data.message,'../images/valide.png','information');	
						setTimeout(
						  function() 
						  {
							chercher(numero_page,'');
							$("#message").fadeOut('slow');
							$("#box-background").fadeOut('slow');
						  }, 5000);
					}	
	},"json");
}		//========end confirm
			});
});	
$("#Imprimer").click(function(e){
		var w = screen.width;
		var h = screen.height;
		var idModif = $("#idModif").val();	
		window.open("pdf/print.pdf.php?fichier=bc&idModif="+idModif,"Impression BC","menubar=no, status=no, scrollbars=yes, menubar=no, width="+w+", height="+h+"");	
	});
$("#formulaire_v").submit(function(e){
	idModif=$("#idModif").val();
	observationDE=$("#observationDE").val();
	observationTG=$("#observationTG").val();
	$.post("ajax/modifier.obs.ajax.php", 
					{idModif:idModif,observationDE:observationDE,observationTG:observationTG} , 
					function(data){
					if((data.erreur!=null && data.erreur!='')){
						messageBox(data.erreur,'../images/err.png','err');
					}	
					else {
						messageBox(data.message,'../images/valide.png','information');	
						setTimeout(
						  function() 
						  {
							chercher(numero_page,'');
							$("#message").fadeOut('slow');
							$("#box-background").fadeOut('slow');
						  }, 5000);
					}	
	},"json");
	return false;
	});
	
$("#donnees_telechargements").on("click","[name=SupprimerTelech]",function(){
	id=this.id;
			if(confirm("Voulez vous vraiment supprimer le document : "+this.alt)){
				
				$.post("ajax/docs.bc.ajax.php", 
				{idSupp:id} , 
				function(data){
				if(data.erreur!=null && data.erreur!="" ){
						messageBox(data.erreur,'../images/err.png','err');
					}	
					else {
						messageBox(data.message,'../images/valide.png','information');	
						chargerLignes();
					}
				},"json");
				
				}		
});
});

function chargerLignes(){
		id=$("#idModif").val();
		if(id=='') {	
		$("#donnees_telechargements").empty().append('<tr><td colspan="3" align="center"><img src="../images/grid.task.gif" style="vertical-align:middle" >Aucun fichier</td></tr>').hide().fadeTo(700,1);
			return false;
		}
		$("#donnees_telechargements").empty().append('<tr><td colspan="3" align="center"><img src="../images/ajax.loader.gif" align="absmiddle" > Chargement</td></tr>').hide().fadeTo(700,1);
		$.post("ajax/docs.bc_list.ajax.php",
		{idBL:id
		},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				messageBox(data.erreur,'../images/err.png','err');
			}	
			else{
					$("#nbreEnr").empty().append(data.nbreEnre+' document(s) ').hide().fadeIn('slow');
					$("#donnees_telechargements").empty().append(data.lignes).hide().fadeIn('slow');
				}
			},"json");
	}
function initializer_upload(){
	//alert();
		idModif=$("#idModif").val();	
		if(idModif!=''){
		//alert(idModif);
		$("#box-upload").empty().append('<div id="docuploader">Télécharger<br></div>');
		$("#docuploader").uploadFile({
			url:"ajax/docs.bc.upload.php?idModif="+idModif,
			allowedTypes:"png,gif,jpg,jpeg,pdf,xls,xlsx,doc,docx,ppt,pptx,txt",
			fileName:"myupload",
			maxFileSize: 1024000,
			returnType:"json",
			multiple: false,
			onSuccess:function(files,data,xhr)
			{
			   if(data.erreur!='' && data.erreur!=null){
				   
				$(".anim").css("background","red");
				$(".anim").css("color","#FFF");
				$(".anim").empty().append('<img src="../images/err.png" align="center"/>'+data.erreur).hide().fadeIn("slow");
			   }
			   else if(data.filename!='' && data.filename!=null){
				   	chargerLignes();			   
				   }
			}
		});
		}
	
	}
</script>
<form name="formulaire_v" id="formulaire_v" method="post" class="formulaire" >
      <table width="100%"  tabindex="0">
          <tr>
          <th style="width:15%" valign="middle" scope="row"  >BC N° :
            <input type="hidden" name="idModif" id="idModif" value="<?=@$idModif;?>" form="formulaire_v" >
			  </th>
            <td  style="width:20%" id="VUnDoc">
				<span name="showDA" title="Visualiser DA" style="color: #149EEA;font-weight: bold;cursor: pointer"><?=$Unbc?></span>
			 </td>
            <th  style="width:15%" valign="middle" scope="row"  >Date  : </th>
            <td style="width:20%">
				<?=DateFormating($UdateBC)?>
            </td>
            <td align="left" style="width:20%;text-align: right" >
         <label for="validerFA" id="valider_cont_en">
			
			 <?php
			 if($valider!=''){
			 ?>
			<div id="<?=$statut?>" class="button adroite validerBC" >
               <img src="<?=URL_APP?>images/valide.png"  tabindex="0"  align="absmiddle" style="margin-right:5px"> Signer
            </div>
			 <?php
			 }
			 if($_SESSION['util_gda_controleGestion']==1 && $brExist=='Non'){
			 ?>
			<div class="button adroite" data-id="<?=$Uda;?>" id="devalider">
				<img src="<?=URL_APP;?>images/devalider.png" align="absmiddle" style="margin-right:5px"> Dévalider
			</div>
			  <?php
			 }
			if($statut=='signerDE')
			{
			 ?>
			 <div class="button adroite"  id="Imprimer">
	        <img src="<?=URL_APP;?>images/print.png" align="absmiddle" style="margin-right:5px"> Imprimer
	 		</div>
			 <?php
			 }
			 ?>
			 <?php
			if($devalider_de==1){
			?>
				<div  class="button adroite devalider_de">
				<img src="<?=URL_APP;?>images/devalider.png" align="absmiddle" style="margin-right:5px"> Dévalider DA
				</div>
			<?php
			}
			?>
        </label>
            </td>
          </tr>
          <tr>
            <th  style="width:15%" valign="middle" scope="row"  >Fournisseur :</th>
            <td style="width:25%"><?=($Ufournisseur)?></td>
            <th valign="middle"  style="width:15%" scope="row"  >Total TTC :</th>
            <td style="width:25%"><?= ReformatterNbre($Utotal_ttc,2,'').' '.$Udevise?></td>
            <td align="left" style="width:20%;text-align: right" >
			  <?php
				if($UsignerTG=='Oui') echo 'Signée TG le : '.$UdateSignerTG;
				?>
			  </td>
          </tr>
          <tr>
            <th  style="width:15%" valign="middle" scope="row"  >Demandeur :</th>
            <td style="width:25%"><?=$demandeur?></td>
            <th valign="middle"  style="width:15%" scope="row"  >Objet : </th>
            <td style="width:25%"><?=($Uobjet)?>&nbsp;</td>
            <td align="left" style="width:20%;text-align: right" >
			  <?php
				if($UsignerDE=='Oui') echo 'Signée DE le : '.$UdateSignerDE;
				?>
			  </td>
          </tr>
          <tr>
            <th  style="width:15%" valign="middle" scope="row"  >
				Observation DE :
			  </th>
            <td  style="width:25%">
			  <?php
				if($_SESSION['util_gda_signataire']=='de'){
				?>
				<textarea name="observationDE" id="observationDE" required rows="3" style="width: 100%;height:55px" form="frm_obs"><?=$observationDE?></textarea>
			  <?php
				}else echo $observationDE;
				?>
			  </td>
			  <th>Modalité de paiement : </th>
			  <td><?=$Modalits_de_paiement_1?></td>
            <td align="left" style="width:20%;text-align: right" >
			  
			  <?php
				if($_SESSION['util_gda_signataire']=='de' || $_SESSION['util_gda_signataire']=='tg'){
				?> 
				<input type="submit" class="btn btn-default" form="formulaire_v" value="Enregistrer">
				<?php
				}
				?>
			 
			  </td>
          </tr>
          <tr>
            <th  style="width:15%" valign="middle" scope="row"  >Observation TG</th>
            <td  style="width:25%">
			  <?php
				if($_SESSION['util_gda_signataire']=='tg'){
				?>
				<textarea name="observationTG" id="observationTG" required rows="3" style="width: 100%" form="frm_obs"><?=$observationTG?></textarea>
			  <?php
				}else echo $observationTG;
				?>
			  </td>
            <th>&nbsp;</th>
            <td>&nbsp;</td>
            <td align="left" style="width:20%;text-align: right" >
			  
			 <?php
			 if($_SESSION['util_gda_signataire']=='de' || $_SESSION['util_gda_signataire']=='tg'){
			 ?>
			<div id="<?=$statut?>" class="button adroite notification" >
               <img src="<?=URL_APP?>images/cloche.png"  tabindex="0"  align="absmiddle" style="margin-right:5px"> Notification 
            </div>
			 <?php
			 }
				?>
				
	  <div class="button adroite "  id="press">
	        <img src="../images/upload.png" align="absmiddle" style="margin-right:5px"> Attacher ...
	 	</div>
			  </td>
          </tr>
          </table>

		<div id="MyDiv">
		<div class="ajout_inc">
		<div class="info_upload">
		Max : 10 fichiers,  taille <= 500KB (pdf et images)
		</div>
			<?php
			if($_SESSION['util_gda_controleGestion']==1 || $idDemandeur==$_SESSION['util_gda_idUser']){
				?>
				<?php
			}
			?>
			<div id="box-upload">
			</div>
		<table>
		<tr>
		<th style="text-align:left;width:90%">
		Nom
		</th>
		<th colspan="2" style="text-align:left;width:10%"></th>
		</tr>
		<tbody id="donnees_telechargements">
		</tbody>
		</table>
		</div>	
	</div>
</form>

<div class="ajout_inc">
<!--<div style="font-size:10px;padding-top:15px;color:#E18807">
				<?=($documents!='')?'Documents : '.$documents:'';?>
				</div>-->
<table id="liste" style="width:100%">
    <tr>
        <th style="width:15%">Ligne budgetaire</th>
        <th style="width:25%">Désignation</th>
        <th style="width:15%">Evènement</th>
      <th style="width:15%">Qte cmde</th>
        <th style="width:15%">Prix unitaire (HT)</th>
        <th style="width:15%">Total HT</th>
    </tr>
<tbody>
<?php
	$sql="SELECT AR_Ref,Lignes_budgtaire,DL_Design,DL_Qte,e.designation evenement,
	DL_PrixUnitaire,DL_PrixUnitaire*DL_Qte AS total_ttc
		FROM commande_detail cd JOIN evenement e ON e.code=cd.idEvenement
		WHERE nDocument LIKE '$idModif'";
$result =mysql_query($sql);
$nbre=mysql_num_rows($result);
if($nbre>0){
	 while($table=mysql_fetch_object($result))
	  {	  
	  $alt++;
	  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
		
		 
?>
	<tr>
		<td><?=($table->Lignes_budgtaire)?></td>
		<td><?=($table->DL_Design)?></td>
		<td><?=($table->evenement)?></td>
		<td><?=ReformatterNbre($table->DL_Qte,2,'')?></td>
		<td><?=ReformatterNbre($table->DL_PrixUnitaire,2,'')?></td>
		<td><?=ReformatterNbre($table->total_ttc,2,'')?></td>
	
	</tr>
<?php
	  }
}else
{
?>
 <tr>
 <td colspan="9" class="liste_info"><img src="../images/grid.task.gif" style="vertical-align:middle" > Aucune occurence!</td>
 </tr>
<?php
}
?>
</tbody>
</table>
<?php
		$sql_h="SELECT h.operation,h.dateOperation,u.nom par,h.ipOperation ip
		FROM  tracedocument h JOIN utilisateur u ON u.id=h.idUser
		WHERE h.idDocument='$idModif'
		ORDER BY dateOperation DESC";
		$res_h=mysql_query($sql_h);
		echo mysql_error();
		$nbre_h=mysql_num_rows($res_h);
	if($_SESSION['util_gda_histo']==1 && $nbre_h>0){
	?>
<div style="padding-top:7px;">
<img src="../images/preview.png" id="preview" /> Historique document
<table id="historique" style="width:45%">
	<tr><th>Date</th><th>Opération</th><th>Par</th><th>IP</th></tr>
	<tbody>
	<?php
		while($histo=mysql_fetch_object($res_h)){
			?>
		<tr>
		<td><?=DateFormatingN($histo->dateOperation)?></td>
		<td><?=($histo->operation)?></td>
		<td><?=($histo->par)?></td>
		<td><?=($histo->ip)?></td>
		</tr>
			<?php
		}
		?>
	</tbody>
</table>
</div>
	<?php
	}
	
	?>
</div>