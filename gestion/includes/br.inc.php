<?php
ob_start();
session_start();
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//=========================
extract($_GET);
//=================entete doc
$sql_ent="SELECT br.* ,f.NomFrs frs,bc.typeAchat typeDachat,
CASE WHEN u.responsable=0 THEN da.idCreate ELSE u.responsable END idDemandeur,
da.idCreate,u.signerParResp,da.idDept
FROM commande br LEFT JOIN fournisseur f ON f.codeFrs=br.idFrs
LEFT JOIN commande bc ON br.idAncien=bc.nDocument  AND bc.typeDoc LIKE 'BC'
LEFT JOIN bl_ent da  ON da.id=bc.idAncien  AND bc.typeDoc LIKE 'BC'
LEFT JOIN utilisateur u ON u.id=da.idCreate
WHERE br.nDocument LIKE '".$idModif."' AND br.typeDoc LIKE 'BR'";
$res_ent=mysql_query($sql_ent);
echo mysql_error();
if($ent=mysql_fetch_object($res_ent)){
	$idDemandeur=$ent->idDemandeur;
	$signerParResp=$ent->signerParResp;
	$demandeur=$ent->Demandeur;
	$user_creat=$ent->user_creat;
	$Ubr=$ent->nDocument;
	$Ubc=$ent->idAncien;
	$Udevise=$ent->devise;
	$UdateBC=$ent->date;
	$Ufournisseur=$ent->frs;
	$statut=$ent->etat;
	$Utotal_ttc=$ent->total_ttc;
	$Udept=$ent->idDept;
	$UdateValider=$ent->dateValider;
	$typeAchat=$ent->typeDachat;
	$Unotifier=$ent->notifier;
	$UdateSigner=$ent->dateSigner;
	$Usigner_dem=$ent->signer_dem;
	$UdateSigner_dem=$ent->dateSigner_dem;
	$Uobjet=$ent->Objet_de_la_commande;
	$observationDE=$ent->observationDE;
	$Modalits_de_paiement_1=$ent->Modalits_de_paiement_1;
}
else{
	$UsignerDE='Non';
	$UsignerRP='Non';
}

if($statut=='encours' && $_SESSION['util_gda_resp']=='1' && $Udept==$_SESSION['util_gda_idDept']){
	$valider='Signer';
}
elseif($statut=='signerRP' && ($typeAchat=='Prestation' || $typeAchat=='MarchandiseN') && $_SESSION['util_gda_signataire']=='de' ){
	$valider='Signer';
}
elseif($statut=='signerRP' && $typeAchat=='Marchandise' && $_SESSION['util_gda_responsableStock']=='1'){
	$valider='Signer';
}
elseif($statut=='signerGS' && ($typeAchat=='Marchandise') && $_SESSION['util_gda_signataire']=='de'){
	$valider='Signer';
}else{
	$valider='';
}

//=================Types achats
$typeAch=array("Marchandise"=>"Marchandises stockables","MarchandiseN"=>"Marchandises non stockables","Prestation"=>"Prestations de services");
?>
<style type="text/css">
	form#formulaire_v table td{
		font-size: 11px;
	}
	div.info_upload{
		color: #E2AA41;
		font-style: italic;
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
$("#donnees_telechargements").on("click","[name=SupprimerTelech]",function(){
	id=this.id;
			if(confirm("Voulez vous vraiment supprimer le document : "+this.alt)){
				
				$.post("ajax/docs.br.ajax.php", 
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

$("#Imprimer").click(function(e){
		var w = screen.width;
		var h = screen.height;
		var idModif = $("#idModif").val();	
		window.open("pdf/print.pdf.php?fichier=br&idModif="+idModif,"Impression PVR","menubar=no, status=no, scrollbars=yes, menubar=no, width="+w+", height="+h+"");	
	});

$("#email_notify").click(function(){	
	idModif=$("#idModif").val();
	$.confirm({
			title:'Notification Demandeur',
			text:"Envoyer une notification au demandeur, BR n° :"+idModif+"?",
			confirm:function(button){
				messageBox('Patientez SVP...','../images/ajax.loader.gif','loading');
				$.post("ajax/notifier.br.ajax.php", 
					{br:idModif} , 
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
$("#devalider").click(function(){	
	br=$("#idModif").val();
	bc=$(this).attr('data-id');
	$.confirm({
			title:'Dévalidation BC',
			text:"Dévalidez-vous la commande n° :"+br+"?",
			confirm:function(button){
				messageBox('Patientez SVP...','../images/ajax.loader.gif','loading');
				$.post("ajax/devalider.br.ajax.php", 
					{br:br,bc:bc} , 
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
	
	$(document).on('keyup',"[name=UcodeSignature]",function(e){
				if(e.keyCode==13){
					$(".confirm").click();
				}	
			});
$(".validerBC").click(function(){	
	idModif=$("#idModif").val();
	validation=this.id;
	$.confirm({
			title:'Signature BR',
			text:"Voulez vous vraiment Valider la réception n° : "+idModif+"?<br>"+
			'<strong style="color:green">Code signature :</strong>  <input type="text" name="UcodeSignature" autocomplete="off" />',
			confirm:function(button){
				messageBox('Patientez SVP...','../images/ajax.loader.gif','loading');
				codeSignature= $("input[name=UcodeSignature]").val();		
				$.post("ajax/validation.br.ajax.php", 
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
//=========observation SG
$("#formulaire_v").submit(function(e){
	idModif=$("#idModif").val();
	observationDE=$("#observationDE").val();
	$.post("ajax/modifier.obs.ajax.php", 
					{idModif:idModif,observationDE:observationDE} , 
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
});

function chargerLignes(){
	
		id=$("#idModif").val();
		if(id=='') {
			
		$("#donnees_telechargements").empty().append('<tr><td colspan="3" align="center"><img src="../images/grid.task.gif" style="vertical-align:middle" >Aucun fichier</td></tr>').hide().fadeTo(700,1);
			return false;
		}
		$("#donnees_telechargements").empty().append('<tr><td colspan="3" align="center"><img src="../images/ajax.loader.gif" align="absmiddle" > Chargement</td></tr>').hide().fadeTo(700,1);
		$.post("ajax/docs.br_list.ajax.php",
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
			url:"ajax/docs.br.upload.php?idModif="+idModif,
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
          <th style="width:12%" valign="middle" scope="row"  >PVR N° :
            <input type="hidden" name="idModif" id="idModif" value="<?=@$idModif;?>" form="formulaire_v" >
			  </th>
            <td  style="width:22%" id="VUnDoc">
				<?=$Ubr?>
			 </td>
            <th  style="width:12%" valign="middle" scope="row"  >Date  : </th>
            <td style="width:22%">
				<?=DateFormating($UdateBC)?>
            </td>
            <td align="left" style="text-align: right" >
            
         <label for="validerFA" id="valider_cont_en">
    <?php
	//echo $statut.' | '. $_SESSION['util_gda_responsableStock'];
			 if($statut=='encours' && $_SESSION['util_gda_controleGestion']==1){
			 ?>
			<div  class="button adroite" id="email_notify">
				<img src="<?=URL_APP;?>images/email.png" align="absmiddle" style="margin-right:5px"> Notifier Demandeur
			</div>
			  <?php
			 }
				
			 if($valider!=''){
			 ?>
			<div id="<?=$statut?>" class="button adroite validerBC" >
               <img src="<?=URL_APP?>images/valide.png"  tabindex="0"  align="absmiddle" style="margin-right:5px"> Signer
            </div>
			 <?php
			 }
			 if($_SESSION['util_gda_controleGestion']==1){
			 ?>
			<div class="button adroite" data-id="<?=$Ubc?>" id="devalider">
				<img src="<?=URL_APP;?>images/devalider.png" align="absmiddle" style="margin-right:5px"> Supprimer
			</div>
			  <?php
			 }
			 if($idModif!=''){
				 ?>
			 <div class="button adroite"  id="Imprimer">
	        	<img src="<?=URL_APP;?>images/print.png" align="absmiddle" style="margin-right:5px"> Imprimer
	 		</div>
			 <?php
			 }
			 ?>
        </label>
            </td>
          </tr>
          <tr>
            <th  style="width:12%" valign="middle" scope="row"  >Fournisseur :</th>
            <td style="width:22%"><?=utf8_encode($Ufournisseur)?></td>
            <th valign="middle"  style="width:12%" scope="row"  >Total TTC :</th>
            <td style="width:22%"><?= ReformatterNbre($Utotal_ttc,2,'').' '.$Udevise?></td>
            <td align="left" style="width:20%;" >
				<strong>  Type achat :</strong>
			  <?=$typeAch[$typeAchat]?>
			  </td>
          </tr>
          <tr>
            <th  style="width:12%" valign="middle" scope="row"  >Demandeur :</th>
            <td style="width:22%"><?=$demandeur?></td>
            <th valign="middle"  style="width:12%" scope="row"  >Objet :</th>
            <td style="width:22%"><?=$Uobjet?></td>
            <td align="left" style="width:20%;" >
			<strong>  Statut :</strong> <?php
				
		 echo str_replace(array('signerRP','signerGS','signerDE'),
												 array('Signé par RP',
													   'Signé par GS','Signé par DE'),$statut);
				?></td>
          </tr>
		  <tr>
            <th  style="width:12%" valign="middle" scope="row"  >Observation DE :
			  
			  </th>
            <td style="width:22%">
			  <?php
				if($_SESSION['util_gda_signataire']=='de'){
				?>
				<textarea name="observationDE" id="observationDE" required rows="4" style="width: 100%;height: 35px;	" form="frm_obs"><?=$observationDE?></textarea>
			  <?php
				}else echo $observation_SG;
				?>
			  </td>
			  <th>Modalité de paiement : </th>
			  <td><?=$Modalits_de_paiement_1?></td>
            <td align="left" style="width:20%;text-align: right" >
			  
			  <?php
				if($_SESSION['util_gda_signataire']=='de'){
				?>
				<input type="submit" class="btn btn-default" form="formulaire_v" value="Enregistrer">
				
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
			<div id="box-upload">
			</div>
				<?php
			}
			?>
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

<table id="liste" style="width:100%">
    <tr>
        <th style="width:20%">Ligne budgetaire</th>
        <th style="width:30%">Désignation</th>
        <th style="width:20%">Qte cmde</th>
        <th style="width:15%">Prix unitaire (HT)</th>
        <th style="width:15%">Total HT</th>
    </tr>
<tbody>
<?php
	$sql="SELECT AR_Ref,Lignes_budgtaire,DL_Design,DL_Qte,DL_PrixUnitaire,
	DL_PrixUnitaire*DL_Qte AS total_ttc
		FROM commande_detail 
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