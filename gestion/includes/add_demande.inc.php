<?php
ob_start();
session_start();
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//=========================
extract($_GET);
if(isset($idModif)){
	$query_modif=mysql_query("SELECT u.*
								FROM demandevisa u
								WHERE u.id=".$idModif);
	if($user=mysql_fetch_object($query_modif)){
		$Udate=($user->date);
		$Ucivilite=($user->civilite);
		$Unom=($user->nom);
		$Uprenom=($user->prenom);
		$Upasseport=($user->passeport);
		$Unationalite=($user->nationalite);
		$Ufonction=($user->fonction);
		$Uresidence=($user->residence);
		$Uedition=($user->edition);
		$Utype_demande=($user->type_demande);
		$Usigner=($user->signer);
		$dateSigner=DateFormatingN($user->dateSigner);
		$UnotifierASS=($user->notifierASS);
		$UdateNotifierASS=DateFormatingN($user->dateNotifierASS);
		$UnotifierSG=($user->notifierSG);
		$UdateNotifierSG=DateFormatingN($user->dateNotifierSG); 
		$UidCreate=($user->idCreate);
		$Ua_qui=($user->a_qui);
		$Ulisting=($user->listing);
	}
}

?>
<form name="formulaire" id="formulaire" method="post">
      <table width="100%">
            
          <tr>
            <th style="width: 15%" scope="row"  >Edition :</th>
            <td colspan="2"  style="width: 35%">
			  <select id="Uedition" name="Uedition" required style="width: 100px">
            <option value="">&nbsp;</option>
            <?php

			$res_soc=mysql_query("SELECT  edition FROM edition
			WHERE 1 ORDER BY edition");
			$i=mysql_num_rows($res_soc);
			while($remplir=mysql_fetch_object($res_soc)){ 
				?>
			<option value="<?=($remplir->edition);?>" <?=($Uedition==$remplir->edition)?'selected':'';?>>
			  <?=($remplir->edition);?>
			  </option>
			<?php
					} ?>
          </select>
			 
                Civilité : 
                <select id="Ucivilite" name="Ucivilite" required style="width: 100px" >
            <option value="">&nbsp;</option>
            <option value="Madame" <?=($Ucivilite=='Madame')?'selected':''?>>Madame</option>
            <option value="Monsieur" <?=($Ucivilite=='Monsieur')?'selected':''?>>Monsieur</option>
            
          </select>
                
                Type : 
                <select id="Utype_demande" name="Utype_demande" required style="width: 150px" >
            <option value="">&nbsp;</option>
            <option value="demande de visa" <?=($Utype_demande=='demande de visa')?'selected':''?>>Demande de visa</option>
            <option value="demande de visa a l'arrivee" <?=($Utype_demande=="demande de visa a l'arrivee")?'selected':''?>>Demande de visa à l'arrivée</option>
            
          </select>
                
		    </td>
            <td width="23%"  style="width: 35%;text-align: right">
				<label for="validerFA" id="valider_cont_en">
			<?php
			 
			 if(($Usigner=='Oui' ) && ($_SESSION['util_gda_signataire']==2 )){
			 ?>
			<div  class="button adroite btn btn-warning" id="devalider">
				<img src="<?=URL_APP;?>images/devalider.png" align="absmiddle" style="margin-right:5px"> Dévalider
			</div>
			  <?php
			 }
					
			 if($_SESSION['util_gda_signataire']==2 && $UnotifierSG=='Oui' && $Usigner=='Non' && $idModif!=''){
			 ?>
			<div id="validerBC" class="button adroite">
               <input type="image" src="<?=URL_APP?>images/valide.png"  tabindex="0"  align="absmiddle" style="margin-right:5px" form="formulaire_v"> Signer
            </div>
			 <?php
			 }
                    
			 if( (($UnotifierASS=='Non' && $UidCreate==$_SESSION['util_gda_idUser']) || 
                  ($UnotifierASS=='Oui' && $UnotifierSG=='Non' && $_SESSION['util_gda_verif_demande']=='Oui')) && $idModif!=''){
			 ?>
			<div  class="button adroite" id="email_notify" data-id="<?=($_SESSION['util_gda_verif_demande']=='Oui')?'SG':'ASS'?>">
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
            <th style="width: 15%" scope="row"  >Nom :
              <input type="hidden" name="idModif" id="idModif" value="<?=@$idModif;?>"></th>
            <td width="21%"  style="width: 35%">
			  <input name="Unom" type="text" required  id="Unom" value="<?=$Unom;?>" style="width:98%">
			  </td>
            <th  style="width: 15%" scope="row"  >Prénom :</th>
            <td  style="width: 35%">
			  
			  <input name="Uprenom" type="text" required  id="Uprenom" value="<?=$Uprenom;?>" style="width:98%">
			  </td>
            </tr><tr>
            <th scope="row"  >N° passeport :
            <td>
				<input name="Upasseport" type="text" required  id="Upasseport" value="<?=$Upasseport;?>" style="width:98%">
			  </td>
            <th scope="row"  >Nationalité:</th>
            <td ><input name="Unationalite" type="text" required id="Unationalite" value="<?=$Unationalite;?>" style="width:100%"></td>
            </tr>
            <tr>
            <th scope="row"  >Fonction :
            <td><input name="Ufonction" type="text" required  id="Ufonction" value="<?=$Ufonction;?>" style="width:98%"></td>
            <th scope="row"  >Date :</th>
            <td ><input name="Udate" type="date" required id="Udate" value="<?=$Udate;?>" style="width:100%">
                  </td>
            </tr>
            <tr>
              <th scope="row"  >Résidence :            
              <td><input name="Uresidence" type="text" required  id="Uresidence" value="<?=$Uresidence;?>" style="width:98%"></td>
              <th scope="row"  >Destiné à :</th>
              <td >
                <select id="Ua_qui" name="Ua_qui" required style="width:100%">
                    <option value="">&nbsp;</option>
                    <option value="Monsieur l'Ambassadeur" <?=($Ua_qui=="Monsieur l'Ambassadeur")?'selected':''?>>
                        Monsieur l'Ambassadeur
                    </option>
                    <option value="Madame l'Ambassadrice" <?=($Ua_qui=="Madame l'Ambassadrice")?'selected':''?>>
                        Madame l'Ambassadrice
                    </option>

                  </select>
                </td>
            </tr>
            <tr>
				<th scope="row">Listing : </th>            
              <td>
          	<select id="Ulisting" name="Ulisting" style="width:100%" >
				<option value="">&nbsp;</option>
				<option value="Presse" <?=($Ulisting=='Presse')?'selected':''?>>Presse</option>
				<option value="Directeurs evenement" <?=($Ulisting=='Directeurs evenement')?'selected':''?>>Directeurs evenement</option>
            
          </select></td>
              <th scope="row"  >&nbsp;</th>
              <td >
            		<input type="button" value="Details..." id="press"   class="btn btn-default adroite"/>
				 <?php
					if(($Usigner=='Non' && $idModif!='') || $idModif=='')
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
			<?php
			
		if($_SESSION['util_gda_signataire']==2 || $UidCreate==$_SESSION['util_gda_idUser']){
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
$('#UidContractuel').select2(
	{scrollAfterSelect:true});	
$('#UidConvention').select2(
	{scrollAfterSelect:true});	
//====Remplir listes
$("#MyDiv").hide();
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
			title:'Dévalidation Demande',
			text:"Dévalidez-vous la demande encours?",
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');
				$.post("gestion/ajax/devalider.demande.ajax.php", 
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
$("#validerBC").click(function(){	
	idModif=$("#idModif").val();
	$.confirm({
			title:'Signature Demande',
			text:"Voulez vous vraiment Valider cette demande?<br>"+
			'<strong style="color:green">Code signature :</strong>  <input type="text" name="UcodeSignature"/>',
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');
				codeSignature= $("input[name=UcodeSignature]").val();		
				$.post("gestion/ajax/signer.ajax.php", 
					{codeSignature:codeSignature,demande:idModif} , 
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
			text:"Envoyer une notification, Pour signer la demande?",
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');
				$.post("gestion/ajax/notifier.bc.ajax.php", 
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
		window.open("gestion/pdf/demande.pdf.php?fichier=demande&idModif="+idModif,"Impression Demande","menubar=no, status=no, scrollbars=yes, menubar=no, width="+w+", height="+h+"");	
	});
$("#formulaire").submit(function(){	
		//======================Test de date
		//var dtRegex = new RegExp(/\b\d{1,2}[\/]\d{1,2}[\/]\d{4}\b/);
		//var nbrRegex = new RegExp(/\b\d{1,4}\b/);
	idModif = $("#idModif").val();		
	Uedition = $("#Uedition").val();
	Ucivilite = $("#Ucivilite").val();
	Utype_demande = $("#Utype_demande").val();
	Unom = $("#Unom").val();
	Uprenom = $("#Uprenom").val();
	Upasseport = $("#Upasseport").val();
	Unationalite = $("#Unationalite").val();
	Ufonction = $("#Ufonction").val();
	Uresidence = $("#Uresidence").val();
	Udate = $("#Udate").val();
	Ua_qui = $("#Ua_qui").val();
	Ulisting = $("#Ulisting").val();
	$.post("gestion/ajax/demande_visa.ajax.php", 
	{idModif : idModif,Uedition:Uedition,Ucivilite:Ucivilite,Utype_demande:Utype_demande,
	 Unom:Unom,Uprenom:Uprenom,Upasseport:Upasseport,Ua_qui:Ua_qui,Ulisting:Ulisting,
	 Unationalite:Unationalite,Ufonction:Ufonction,Udate:Udate,Uresidence:Uresidence} , 
	function(data){
	
	if((data.erreur!=null && data.erreur!='')){
		messageBox(data.erreur,'images/err.png','err');
	}	
	else {
		messageBox(data.message,'images/valide.png','information');
		$("#idModif").val(data.idModif);
		chercher(1,"");
	}	
	},"json");
	//$(".anim").fadeOut('slow');
	return false;
	});
														
	
    
	
});
    
function chargerLignes(){
	
		id=$("#idModif").val();
		if(id=='') {
			
		$("#donnees_telechargements").empty().append('<tr><td colspan="3" align="center"><img src="images/grid.task.gif" style="vertical-align:middle" >Aucun fichier</td></tr>').hide().fadeTo(700,1);
			return false;
		}
		$("#donnees_telechargements").empty().append('<tr><td colspan="3" align="center"><img src="images/ajax.loader.gif" align="absmiddle" > Chargement</td></tr>').hide().fadeTo(700,1);
		$.post("gestion/ajax/docs.demande_list.ajax.php",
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
			url:"gestion/ajax/docs.demande.upload.php?idModif="+idModif,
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

</script>