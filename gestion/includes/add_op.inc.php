<?php
ob_start();
session_start();
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//=========================
extract($_GET);
if(isset($idModif)){
	$query_modif=mysql_query("SELECT u.*
								FROM ordre_paiement u
								WHERE u.id=".$idModif);
	if($user=mysql_fetch_object($query_modif)){
		$Urefda=($user->id);
		$Udate=($user->date);
		$Usupport=($user->supportEngagement);
		$UnSupportEngagement=($user->nSupportEngagement);
		$UidFrs=($user->idFrs);
		$Umontant=($user->montant);
		$Udevise=($user->idDevise);
		$UobjetDepense=($user->objetDepense);
		$UmodeReglement=($user->modeReglement);
		$UnReglement=($user->nReglement);
		$devis=($user->devis);
		$UnDevis=($user->nDevis);
		$da=($user->da);
		$UnDA=($user->nDA);
		$bc=($user->bc);
		$UnBC=($user->nBC);
		$br=($user->br);
		$UnBR=($user->nBR);
		$UidCreate=($user->idCreate);
		$idSignerVP=($user->idSignerVP);
		$idSignerTG=($user->idSignerTG);
		$statut=($user->statut);
	}
}

if($statut=='encours' && $_SESSION['util_gda_signataire']=='vp'){
	$valider='Valider';
}
elseif($statut=='signerVP' && $_SESSION['util_gda_signataire']=='tg'){
	$valider='Valider';
}else{
	$valider='';
	$signer='';
}

if(isset($idModif)){
	//========Cas de modification de da
	if($statut=='encours')
		$enregistrer='oui';
	else
		$enregistrer='non';
}else{
	$enregistrer='oui';
}
?>
<form name="formulaire" id="formulaire" method="post">
      <table width="100%">
            
          <tr>
            <th style="width: 20%" scope="row"  >Référence :</th>
            <td  style="width: 30%; color: #840A2C;font-weight: bold" id="Ureference">
			  <?=$Urefda;?>
		    </td>
			  <td style="width: 20%"><?=$statut?></td>
            <td style="width: 30%;text-align: right">
				<label for="validerFA" id="valider_cont_en">
			<?php
			 
			 if(($statut=='signerTG') && ($_SESSION['util_gda_signataire']=='tg' )){
			 ?>
			<div  class="button adroite btn btn-warning" id="devalider">
				<img src="<?=URL_APP;?>images/devalider.png" align="absmiddle" style="margin-right:5px"> Dévalider
			</div>
			  <?php
			 }
					
			 if($valider!=''){
			 ?>
			<div id="<?=$statut?>" class="button adroite validerBC">
               <input type="image" src="<?=URL_APP?>images/valide.png"  tabindex="0"  align="absmiddle" style="margin-right:5px" form="formulaire_v"> Signer
            </div>
			 <?php
			 }
                    
			 if($statut=='encours' && $UidCreate==$_SESSION['util_gda_idUser']){
			 ?>
			<div  class="button adroite" id="email_notify" data-id="<?=$_SESSION['util_gda_signataire']?>">
				<img src="<?=URL_APP;?>images/email.png" align="absmiddle" style="margin-right:5px"> Notifier
			</div>
			  <?php
			 }
                    //&& ($_SESSION['util_gda_signataire']==2 || $_SESSION['util_gda_idUser']==$UidDemandeur)
			if($idModif!='')
			{
				 ?>
			 <div class="button adroite"  id="Imprimer">
	        <img src="<?=URL_APP;?>images/print.png" align="absmiddle" style="margin-right:5px"> Imprimer
	 		</div>
			 <?php
			 }
			 ?>
        </label></td>
            </tr><tr>
            <th style="width: 15%" scope="row"  >Date :
              <input type="hidden" name="idModif" id="idModif" value="<?=@$idModif;?>"></th>
            <td width="21%"  style="width: 35%">
			  <input name="Udate" type="date" required  id="Udate" value="<?=$Udate;?>" style="width:98%">
			  </td>
            <th  style="width: 15%" scope="row"  >Montant :</th>
            <td  style="width: 35%">
				<input name="Umontant" placeholder="Montant" required type="text" id="Umontant" value="<?=$Umontant;?>" style="width:50%">
			  <select id="Udevise" name="Udevise" required style="width:48%">
			<option value="">Devise</option>
			  <?php
				$req_devise='select * from devise';
				$sql_devise=mysql_query($req_devise);

				while($rs=mysql_fetch_object($sql_devise)){
					if( $Udevise == $rs->id)
					 $sel='selected';
					else 
					 $sel='';
					echo '<option value= "'.$rs->id.'" '.$sel.' > '.$rs->D_Intitule.' </option>';
				}
			  ?>
			  </select>
			  </td>
            </tr><tr>
            <th scope="row"  >Frs / Bénificiaire :
            <td>
				<select  name="Ufrs"  id="Ufrs" required style="width:98%;">
				<option value="">&nbsp;</option>
				<?php
				$req=mysql_query("select * from fournisseur order by NomFrs ASC; ");
				while($rech=mysql_fetch_object($req)){
				   $sel="";
				   if($UidFrs == $rech->codeFrs) $sel="selected"; else $sel='';
				   echo "<option value='".$rech->codeFrs."' ".$sel."> ".$rech->NomFrs." </option>";
				}
				?>
				</select>
			  </td>
            <th scope="row"  >Objet de la dépense:</th>
            <td rowspan="2" >
		  <textarea name="UobjetDepense" id="UobjetDepense" required class="inputw" style="height: 55px;width:98%;"><?=$UobjetDepense?></textarea>
		  </td>
            </tr>
            <tr>
            <th scope="row"  >Support d'engagement :
            <td>
				<select id="Usupport" name="Usupport" required style="width:48%">
						<option value="">&nbsp;</option>
						<option value="da" <?=($Usupport=='da')?'selected':''?>>Demande d'achat</option>
						<option value="devis" <?=($Usupport=='devis')?'selected':''?>>Devis</option>
						<option value="bc" <?=($Usupport=='bc')?'selected':''?>>Bon de commande</option>
						<option value="fa" <?=($Usupport=='br')?'selected':''?>>Bon de réception</option>

				 </select><input name="UnSupportEngagement" placeholder="N° support" type="text" id="UnSupportEngagement" value="<?=$UnSupportEngagement;?>" style="width:50%">
			</td>
            <th scope="row"  >&nbsp;</th>
            </tr>
		  <tr>
            <th colspan="2" style="width: 15%;text-decoration: underline;font-style: italic;" scope="row"  >Pièces justificatifs :</th>
			  <th>Mode de règlement</th>
			  <td>
				<select id="UmodeReglement" name="UmodeReglement" required style="width:48%">
						<option value="">&nbsp;</option>
						<option value="ov" <?=($UmodeReglement=='ov')?'selected':''?>>Ordre de virement</option>
						<option value="cq" <?=($UmodeReglement=='cq')?'selected':''?>>Chèque</option>
						<option value="ef" <?=($UmodeReglement=='ef')?'selected':''?>>Effet</option>
						<option value="vs" <?=($UmodeReglement=='vs')?'selected':''?>>Versement</option>

				 </select><input name="UnReglement" placeholder="N° règlenemt" type="text" id="UnReglement" value="<?=$UnReglement;?>" style="width:50%">
			</td>
        </tr><tr>
            <th colspan="4" scope="row"  >
			  <table style="width:65%" cellspacing="10">
				<tr>
					<td style="width: 50%">
				<label style="float: left;font-weight: bold">
		  		<input type="checkbox" name="Udevis" <?=($devis=='1')?'checked':''?>> Devis </label>
				<input type="text" name="UnDevis" value="<?=$UnDevis?>" <?=($devis=='1')?'':'readonly'?> placeholder="N° Devis" style="width:100px;float: right"/>
				</td>
					<td style="width: 50%">
				<label style="float: left;font-weight: bold">
		  	<input type="checkbox" name="Uda" <?=($da=='1')?'checked':''?>> Support d'engagement</label>
				<input type="text" name="UnDA" value="<?=$UnDA?>" <?=($da=='1')?'':'readonly'?> placeholder="N° DA" style="width:100px;float: right"/>
				
					</td>
					</tr>
				<tr>
					<td style="width: 50%">
				<label  style="float: left;font-weight: bold">
		  <input type="checkbox" name="Ubc" <?=($bc=='1')?'checked':''?>> Bon de commande</label>
				<input type="text" name="UnBC" value="<?=$UnBC?>" <?=($bc=='1')?'':'readonly'?> placeholder="N° BC" style="width:100px;float: right"/>
				</td>
					<td style="width: 50%">
				<label style="float: left;font-weight: bold">
		  		<input type="checkbox" name="Ubr" <?=($br=='1')?'checked':''?>> Bon de réception</label>
				<input type="text" name="UnBR" value="<?=$UnBR?>" <?=(br=='1')?'':'readonly'?> placeholder="N° BR" style="width:100px;float: right"/>
				
		  		</td>
					</tr>
				</table>
		  </th>
            </tr>
            <tr>
				<th scope="row">&nbsp;</th>            
              <td>&nbsp;</td>
              <th scope="row"  >&nbsp;</th>
              <td >
            		<input type="button" value="Details..." id="press"   class="btn btn-default adroite"/>
				 <?php
					if($enregistrer=='oui')
					{
						 ?>
					<input type="submit" name="enregistrer" id="enregistrer" value="Enregistrer" class="btn btn-default adroite">
			  <?php
					}
				?>
                </td>
            </tr>
            
            
          </table>
	
    <div id="MyDiv">
		<div class="ajout_inc">
		<div class="info_upload">
		Max : 10 fichiers,  taille <= 500KB (pdf et images)
		</div>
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
	<form name="saveDetail" id="saveDetail" method="post" style="padding-left:15px;padding-right:15px">
		<div>Factures:</div>
<table width="100%" border="0" cellspacing="0" id="liste">
   <tr>
		<th scope="col" style="width: 32%">N° Facture</th>
		<th scope="col" style="width: 34%">Date</th>
		<th scope="col" style="width: 30%">Montant</th>
		<th scope="col" style="width: 4%" colspan="2">
			<input type="hidden" name="ligneModif" form="saveDetail" id="ligneModif" value="">
	   </th>
    </tr>
    <tr>
      <td>
        <input type="text" form="saveDetail" required name="UnFA" id="UnFA"  style="width:100%"/></td>
      <td>
        <input type="date" form="saveDetail" required name="UdateFA" id="UdateFA"  style="width:100%"/>
		</td>
      <td>
        <input type="number" form="saveDetail" required step="any" name="UmontantFA" id="UmontantFA"  style="width:100%"/></td>
    
      <td align="right">
       <?php
    if($enregistrer=='oui'){
        
	?>
      <input type="image" src="images/save.png" title="Enregistrer"/>
     <?php
      }
	  ?></td>
      <td align="right"><img src="<?=URL_APP;?>images/cancel.png" style="display:none;cursor:pointer" id="cancelEdit"/></td>
      
    </tr>
   <tbody id="lignesdetail">
   </tbody>
  </table>  
</form>
<?php
   // echo 'mmmm'.$_SESSION['util_gda_histo'];
		$sql_h="SELECT h.operation,h.dateOperation,u.nom par,h.ipOperation ip
		FROM  tracedemande h JOIN utilisateur u ON u.id=h.idUser
		WHERE h.idDocument='$idModif'
		ORDER BY dateOperation DESC";
		$res_h=mysql_query($sql_h);
		echo mysql_error();
		$nbre_h=mysql_num_rows($res_h);
                              //   echo $_SESSION['util_gda_histo'];
    //echo $sql_h;
	if($_SESSION['util_gda_histo']==1 && $nbre_h>0){
	?>
<div style="padding-top:7px;" class="ajout_inc">
<img src="images/preview.png" id="preview" /> Historique document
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
<script language="javascript">
$(function(){
	//======select2
$('select').select2({scrollAfterSelect:true});	
//====Remplir listes
$("#MyDiv").hide();
$("[name=Ubc]").on('change',function() {
		var show=this.checked;
		$('[name=UnBC]').prop('readonly',!show);
		$('[name=UnBC]').focus();

});
$("[name=Ubr]").on('change',function() {
		var show=this.checked;
		$('[name=UnBR]').prop('readonly',!show);
		$('[name=UnBR]').focus();

});
$("[name=Uda]").on('change',function() {
		var show=this.checked;
		$('[name=UnDA]').prop('readonly',!show);
		$('[name=UnDA]').focus();

});
$("[name=Udevis]").on('change',function() {
		var show=this.checked;
		$('[name=UnDevis]').prop('readonly',!show);
		$('[name=UnDevis]').focus();

});
$("#press").on('click',function() {
			var dis=$("#MyDiv").css('display');
			if(dis=="none"){
				$("#MyDiv").show('blind');
				$(this).attr('value','Masquer détails');
				chargerLignes();
			     initializer_upload();
			}
			else{
				$("#MyDiv").hide('blind');
				$(this).attr('value',' Détails... ');
			}

	});
$("#donnees_telechargements").on("click","[name=SupprimerTelech]",function(){
	id=this.id;
			if(confirm("Voulez vous vraiment supprimer le document : "+this.alt)){
				$.post("gestion/ajax/docs.demande.ajax.php", 
				{idSupp:id} , 
				function(data){
				if(data.erreur!=null && data.erreur!="" ){
						messageBox(data.erreur,'images/err.png','err');
					}	
					else {
						messageBox(data.message,'images/valide.png','information');	
						chargerLignes();
					}
				},"json");
				
				}		
});
$("#devalider").click(function(){	
	idModif=$("#idModif").val();
	$.confirm({
			title:'Dévalidation Ordre de paiement',
			text:"Dévalidez-vous l'OP encours?",
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');
				$.post("gestion/ajax/devalider.op.ajax.php", 
					{demandeD:idModif} , 
					function(data){
					if((data.erreur!=null && data.erreur!='')){
						messageBox(data.erreur,'images/err.png','err');
					}	
					else {
						messageBox(data.message,'images/valide.png','information');	
						setTimeout(
						  function() 
						  {
							chercher('1','');
							$("#message").fadeOut('slow');
							$("#box-background").fadeOut('slow');
						  }, 5000);
					}	
	},"json");
}		//========end confirm
			});
});
$(".validerBC").click(function(){	
	idModif=$("#idModif").val();
	validation=this.id;
	$.confirm({
			title:'Signature Ordre de Paiement',
			text:"Voulez vous vraiment Valider l'OP?<br>"+
			'<strong style="color:green">Code signature :</strong>  <input type="text" name="UcodeSignature"/>',
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');
				codeSignature= $("input[name=UcodeSignature]").val();		
				$.post("gestion/ajax/validation.op.ajax.php", 
					{codeSignature:codeSignature,idModif:idModif,validation:validation} , 
					function(data){
				if((data.erreur!=null && data.erreur!='')){
					messageBox(data.erreur,'images/err.png','err');
                    return false;
				}	
				else {
					messageBox(data.message,'images/valide.png','information');	
					setTimeout(
					  function() 
					  {
						chercher('1','');
						$("#message").fadeOut('slow');
						$("#box-background").fadeOut('slow');
					  }, 5000);
				}	
	},"json");
}		//========end confirm
			});
});	
$("#email_notify").click(function(){	
	idModif=$("#idModif").val();
    qui=$(this).attr('data-id');
	$.confirm({
			title:'Notification',
			text:"Envoyer une notification, Pour signer l'OP?",
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');
				$.post("gestion/ajax/notifier.op.ajax.php", 
					{demande:idModif,qui:qui} , 
					function(data){
					if((data.erreur!=null && data.erreur!='')){
						messageBox(data.erreur,'images/err.png','err');
					}	
					else {
						messageBox(data.message,'images/valide.png','information');	
						setTimeout(
						  function() 
						  {
							chercher('1','');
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
		window.open("gestion/pdf/demande.pdf.php?fichier=op&idModif="+idModif,"Impression OP","menubar=no, status=no, scrollbars=yes, menubar=no, width="+w+", height="+h+"");	
	});
$("#formulaire").submit(function(){	
		//======================Test de date
		//var dtRegex = new RegExp(/\b\d{1,2}[\/]\d{1,2}[\/]\d{4}\b/);
		//var nbrRegex = new RegExp(/\b\d{1,4}\b/);
	idModif = $("#idModif").val();		
	Udate = $("#Udate").val();
	Udevise = $("#Udevise").val();
	Umontant = $("#Umontant").val();
	Ufrs = $("#Ufrs").val();
	UobjetDepense = $("#UobjetDepense").val();
	Usupport = $("#Usupport").val();
	UnSupportEngagement = $("#UnSupportEngagement").val();
	UmodeReglement = $("#UmodeReglement").val();
	UnReglement = $("#UnReglement").val();
	UnDevis = $("[name=UnDevis]").val();
	UnDA = $("[name=UnDA]").val();
	UnBC = $("[name=UnBC]").val();
	UnBR = $("[name=UnBR]").val();
	Ubr =( $("[name=Ubr]").is(':checked')==true)?1:0;
	Uda = ($("[name=Uda]").is(':checked')==true)?1:0;
	Ubc = ($("[name=Ubc]").is(':checked')==true)?1:0;
	Udevis = ($("[name=Udevis]").is(':checked')==true)?1:0;
	$.post("gestion/ajax/op.ajax.php", 
	{idModif : idModif,Udate:Udate,Udevise:Udevise,Umontant:Umontant,Ufrs:Ufrs,
	 UobjetDepense:UobjetDepense,Usupport:Usupport,UnSupportEngagement:UnSupportEngagement,
	 UnDevis:UnDevis,UnDA:UnDA,UnBC:UnBC,UnBR:UnBR,UmodeReglement:UmodeReglement,UnReglement:UnReglement
	 ,Udevis:Udevis,Uda:Uda,Ubc:Ubc,Ubr:Ubr} , 
	function(data){
	
	if((data.erreur!=null && data.erreur!='')){
		messageBox(data.erreur,'images/err.png','err');
	}	
	else {
		messageBox(data.message,'images/valide.png','information');
		$("#idModif").val(data.idModif);
		$("#Ureference").html(data.idModif);
		chercher(1,"");
	}	
	},"json");
	//$(".anim").fadeOut('slow');
	return false;
	});
$("[name=ModifierD]").click(function(){
				cl=this.id;
				modifFacture(cl);			
			});
													
$("#lignesdetail").on('click',"[name=ModifierD]",function(){
			cl=this.id;
			modifDETAIL(cl,"");			
		});
	
$("#lignesdetail").on('click',"[name=SupprimerD]",function(){

			id=this.id;
			idModif=$("#idModif").val();
			alt=$(this).attr('alt');
			$.confirm({
			text:'<strong style="color:red;">Attention</strong><br>Voulez vous vraiment supprimer la facture N° ['+alt+']?',
			title:"Confirmer supression",
			confirm:function(button){
			$.post("gestion/ajax/op.facture.ajax.php", 
			{idSupp:id} , 
			function(data){
			if(data.erreur!=null && data.erreur!="" ){
				messageBox(data.erreur,'images/err.png','err');
				}	
			else{
				messageBox(data.message,'images/valide.png','information');
				$("#lignesdetail").empty().append(data.lignes).hide().fadeIn("slow");
				chercherdetail(idModif);
				}
			},"json");	
		  }
		  });
		});
$("#lignesdetail").ready(function(){	
			idModif = $("#idModif").val();	
			if(idModif!='')	{
				chercherdetail(idModif);
				//$(".impr").show('slow');
			}

		});
$('#saveDetail').submit(function(){
		messageBox('Patientez SVP...','images/ajax.loader.gif','loading');		
		ligneModif = $("#ligneModif").val();
		idModif = $("#idModif").val();		
		nFacture = $("#UnFA").val();			
		dateFacture = $("#UdateFA").val();			
		UmontantFA = $("#UmontantFA").val();
		if(idModif==''){
			messageBox('Veuillez enregistrer un OP d\'abord!!','images/err.png','err');
			return false;
			}	
		$.post("gestion/ajax/op.facture.ajax.php", 
		{ligneModif:ligneModif,idModif : idModif,nFacture:nFacture,dateFacture:dateFacture ,UmontantFA:UmontantFA} , 
		function(data){

		if((data.erreur!=null && data.erreur!='')){
				messageBox(data.erreur,'images/err.png','err');
			}	
			else {
				messageBox(data.message,'images/valide.png','information');
				$("#saveDetail").trigger('reset');
				$("#nFacture").focus();
				$("#ligneModif").val('');
				chercherdetail(idModif);
				$("#cancelEdit").css('display','none');
			chercher('1','');
		}	
		},"json");
		return false;
		});
$("#cancelEdit").click(function(){
			$("#saveDetail").trigger('reset');
			$("#ligneModif").val('');
			$("#nFacture").focus();
			$("#cancelEdit").css('display','none');
	});

});
function chercherdetail(idbl){
	$.post("gestion/ajax/op.facture.list.ajax.php", 
	{idModif : idModif} , 
	function(data){
	if((data.erreur!=null && data.erreur!='')){
		messageBox(data.erreur,'images/err.png','err');
		}	
	else {
		$("#lignesdetail").empty().append(data.lignes).hide().fadeIn('slow');
	}	
	},"json");

	}    
function chargerLignes(){
	
		id=$("#idModif").val();
		if(id=='') {
		$("#donnees_telechargements").empty().append('<tr><td colspan="3" align="center"><img src="images/grid.task.gif" style="vertical-align:middle" >Aucun fichier</td></tr>').hide().fadeTo(700,1);
			return false;
		}
		$("#donnees_telechargements").empty().append('<tr><td colspan="3" align="center"><img src="images/ajax.loader.gif" align="absmiddle" > Chargement</td></tr>').hide().fadeTo(700,1);
		$.post("gestion/ajax/op.docs.list.ajax.php",
		{idBL:id
		},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				messageBox(data.erreur,'images/err.png','err');
			}	
			else{
					$("div.ajout_inc #nbreEnr").empty().append(data.nbreEnre+' document(s) ').hide().fadeIn('slow');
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
			url:"gestion/ajax/op.docs.upload.php?idModif="+idModif,
			allowedTypes:"png,gif,jpg,jpeg,pdf,xls,xlsx,doc,docx,ppt,pptx,txt",
			fileName:"myupload",
			maxFileSize: 1024000,
			returnType:"json",
			multiple: false,
			onSuccess:function(files,data,xhr)
			{
			   if(data.erreur!='' && data.erreur!=null){
				messageBox(data.erreur,'images/err.png','err');
			   }
			   else if(data.filename!='' && data.filename!=null){
				   	chargerLignes();			   
				   }
			}
		});
		}
	
	}

function modifDETAIL(idligne){
	$("#ligneModif").val(idligne);
	$.post("gestion/ajax/op.facture.ajax.php", 
	{idInfo : idligne} , 
	function(data){
		if((data.erreur!=null && data.erreur!='')){
			messageBox(data.erreur,'images/err.png','err');
			}	
		else{
			$("#cancelEdit").css('display','block');
			$("#UmontantFA").val(data.montantFacture);
			$("#UdateFA").val(data.dateFacture);
			$("#UnFA").val(data.nFacture);
		}	
	},"json");
	}
</script>