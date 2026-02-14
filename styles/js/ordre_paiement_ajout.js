$(function(){
$(document).ready(function(){
		id=$("#idModif").val();
		idFrs=$("#fournisseur").val();
		//alert(id);
		chercherPaiementEfectue(id,idFrs);
		chercherRemuneration(id);
		chercherFacture(id);
	});

$("div.ValiderDA").click(function(){
		id=this.id;
		idModif= $("#idModif").val();
		if(confirm("Voulez vous vraiment valider ce document")){
					
	$.post("ajax/validation.ordre.ajax.php", 
	{idModif : idModif,signataire:id} , 
	function(data){
	if((data.erreur!=null && data.erreur!='')){
		$("#message").css('background','#FEC2D2');
		$("#message").css('color','red');
		$("#message").empty().append('<img src="images/err.png" align="absmiddle" /> '+data.erreur).hide().fadeTo(700,1);
	}	
	else {
		$("#message").css('color','#0066D5');
		$("#message").css('background','#B8F5B1');
		$("#message").empty().append('<img src="images/valide.png" align="absmiddle" /> '+data.message).hide().fadeTo(700,1);
		$(".ValiderDA").css('display','none');
		$(".refuserDA").css('display','none');
		
		$("#enregistrer_cont").html('');
		if(id==1)
		$("#contVP img").attr('src','images/signer.png');
		if(id==2)
		$("#contSG img").attr('src','images/signer.png');
		if(id==3)
		$("#contTR img").attr('src','images/signer.png');
		
	}	
	},"json");
			
			}
	});	
$("div.refuserDA").click(function(){
		id=this.id;
		idModif= $("#idModif").val();
		if(confirm("Voulez vous vraiment refuser ce document")){
					
	$.post("ajax/validation.ordre.ajax.php", 
	{idModif : idModif,signataire:id,refus:'oui'} , 
	function(data){
	if((data.erreur!=null && data.erreur!='')){
		$("#message").css('background','#FEC2D2');
		$("#message").css('color','red');
		$("#message").empty().append('<img src="images/err.png" align="absmiddle" /> '+data.erreur).hide().fadeTo(700,1);
	}	
	else {
		$("#message").css('color','#0066D5');
		$("#message").css('background','#B8F5B1');
		$("#message").empty().append('<img src="images/valide.png" align="absmiddle" /> '+data.message).hide().fadeTo(700,1);
		$(".ValiderDA").css('display','none');
		$(".refuserDA").css('display','none');
		$("#enregistrer_cont").html('');
		if(id==1)
		$("#contVP img").attr('src','images/refuser.png');
		if(id==2)
		$("#contSG img").attr('src','images/refuser.png');
		if(id==3)
		$("#contTR img").attr('src','images/refuser.png');
		
	}	
	},"json");
			
			}
	});	

$("#imprimer").click(function(){
		var w = screen.width;
		var h = screen.height;
		idModif = $("#idModif").val();	
		window.open("ordre.pdf.php?idModif="+idModif,"Impression Ordre","menubar=no, status=no, scrollbars=yes, menubar=no, width="+w+", height="+h+"");
		});
$("#annulerPaie").click(function(){
	viderPaiement();
	});
$("#cancelFacture").click(function(){
	viderFacture();
	});
$("#ajout").click(function(){
	newOrdre();
	});
$("#annulerRem").click(function(){
	viderRemuneration();
	});

$("#ent_ordre").submit(function(){
	idModif=$("#idModif").val();
	reference=$("#reference").val();
	fournisseur=$("#fournisseur").val();
	contrat=$("#contrat").val();
	support=$("#support").val();
	date=$("#date").val();
	montantBrut=$("#montantBrut").val();
	ir=$("#ir").val();
	entite=$("#entite").val();
	objet=$("#objet").val();
	designation=$("#designation").val();
	budget=$("#budget").val();
	lignebudgetaire=$("#lignebudgetaire").val();
	modeReglement=$("#modeReglement").val();
	compteBancaire=$("#compteBancaire").val();
	piece=$("#piece").val();
	$.post("ajax/ordre_paiement.ajax.php",
		{idModif:idModif,reference:reference,fournisseur:fournisseur,support:support,date:date,contrat:contrat,
		montantBrut:montantBrut,ir:ir,entite:entite,objet:objet,designation:designation,budget:budget,
		lignebudgetaire:lignebudgetaire,modeReglement:modeReglement,compteBancaire:compteBancaire,piece:piece},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				$("#message").attr('class','err');
				$("#message").empty().append('<img src="images/err.png" align="absmiddle" > '+data.erreur).hide().fadeTo(700,1);
				}
			else{
				$("#message").empty().append('<img src="images/signer.png" align="absmiddle" > '+data.message).hide().fadeTo(700,1);			
				if(data.idModif!='' && data.idModif!=null){
					$("#idModif").val(data.idModif);
					history.pushState({ path: this.path }, '', 'ordre_paiement_ajout.php?no=5&idModif='+data.idModif);
				}
				}
			
			},"json");
	return false;
	});
$("#remunerations").submit(function(){
	idModif=$("#idModif").val();
	idLigneModif=$("#idLigneModifRem").val();
	montantBrutRem=$("#montantBrutRem").val();
	irRum=$("#irRum").val();
	$.post("ajax/remuneration.ajax.php",
		{idModif:idModif,idLigneModif:idLigneModif,irRum:irRum,montantBrutRem:montantBrutRem},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				$("#message").attr('class','err');
				$("#message").empty().append('<img src="images/err.png" align="absmiddle" > '+data.erreur).hide().fadeTo(700,1);
				}
			else{
				$("#message").empty().append('<img src="images/signer.png" align="absmiddle" > '+data.message).hide().fadeTo(700,1);			
				viderRemuneration();		
				chercherRemuneration(idModif);	
				}
			
			},"json");
	return false;
	});
$("#factures").submit(function(){
	idModif=$("#idModif").val();
	idLigneModif=$("#idLigneModifFacture").val();
	nFacture=$("#nFacture").val();
	dateFacture=$("#dateFacture").val();
	montantFacture=$("#montantFacture").val();
	$.post("ajax/facture.ajax.php",
		{idModif:idModif,idLigneModif:idLigneModif,nFacture:nFacture,dateFacture:dateFacture,montantFacture:montantFacture},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				$("#message").attr('class','err');
				$("#message").empty().append('<img src="images/err.png" align="absmiddle" > '+data.erreur).hide().fadeTo(700,1);
				}
			else{
				$("#message").empty().append('<img src="images/signer.png" align="absmiddle" > '+data.message).hide().fadeTo(700,1);			
				viderFacture();		
				chercherFacture(idModif);	
				}
			
			},"json");
	return false;
	});
$("#paiement_effectues").submit(function(){
	idModif=$("#idModif").val();
	idLigneModif=$("#idLigneModifPaie").val();
	nOperation=$("#nOperation").val();
	refReglement=$("#refReglement").val();
	regMontant=$("#regMontant").val();
	$.post("ajax/paiement.ajax.php",
		{idModif:idModif,idLigneModif:idLigneModif,nOperation:nOperation,refReglement:refReglement,regMontant:regMontant},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				$("#message").attr('class','err');
				$("#message").empty().append('<img src="images/err.png" align="absmiddle" > '+data.erreur).hide().fadeTo(700,1);
				}
			else{
				$("#message").empty().append('<img src="images/signer.png" align="absmiddle" > '+data.message).hide().fadeTo(700,1);			
				viderPaiement();		
				chercherPaiementEfectue(idModif);	
				}
			
			},"json");
	return false;
	});
$("#fournisseur").change(function(){
id=$(this).val();
idModif=$("#idModif").val();
$.post("ajax/contrat_search.ajax.php",
		{frs:id},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				$("#message").attr('class','err');
				$("#message").empty().append('<img src="images/err.png" align="absmiddle" > '+data.erreur).hide().fadeTo(700,1);
				}
			else{						
				$("#contrat").empty().append(data.liste).hide().fadeIn('slow');
				chercherPaiementEfectue(idModif,id);
				}
			
			},"json");
});
$("#contrat").change(function(){
id=$(this).val();
if(id!=''){
$.post("ajax/contrat_detail_ordre.ajax.php",
		{contrat:id},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				$("#message").attr('class','err');
				$("#message").empty().append('<img src="images/err.png" align="absmiddle" > '+data.erreur).hide().fadeTo(700,1);
				}
			else{						
				$("#support").val(data.support);	
				$("#date").val(data.date_contrat);	
				$("#montantBrut").val(data.montantBrut);	
				$("#ir").val(data.ir);	
				$("#montantIR").html(data.montantIR);
				$("#montantNet").html(data.montantNet);
				$("#entite").val(data.entite);
				$("#designation").val(data.type_engagement);
				$("#objet").val(data.designation);
				
				}
			
			},"json");
}else
{
	
				$("#support").val('');	
				$("#date").val('');	
				$("#montantBrut").val('');	
				$("#ir").val('');	
				$("#montantIR").html('');
				$("#montantNet").html('');
				$("#entite").val('');
				$("#designation").val('');
				$("#objet").val('');
	}
});
});
function chercherPaiementEfectue(idModif,idFrs){
if(idModif=='') return false;
$("#donnees_paie").empty().append('<tr><td colspan="5"><img src="images/load.gif" align="absmiddle" ></td></tr>').hide().fadeTo(700,1);
		$.post("ajax/paiment_list.ajax.php",
		{idModif:idModif,idFrs:idFrs},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				$("#message").attr('class','err');
				$("#message").empty().append('<img src="images/err.png" align="absmiddle" > '+data.erreur).hide().fadeTo(700,1);
				}
			else{						
				$("#donnees_paie").empty().append(data.lignes).hide().fadeIn('slow');
				}
			
			},"json");
	
	}
function chercherRemuneration(idModif){
if(idModif=='') return false;
$("#donnees").empty().append('<tr><td colspan="6"><img src="images/load.gif" align="absmiddle" ></td></tr>').hide().fadeTo(700,1);
		$.post("ajax/remuneration_list.ajax.php",
		{idModif:idModif},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				$("#message").attr('class','err');
				$("#message").empty().append('<img src="images/err.png" align="absmiddle" > '+data.erreur).hide().fadeTo(700,1);
				}
			else{						
				$("#donnees").empty().append(data.lignes).hide().fadeIn('slow');
				}
			
			},"json");
	
	}
function chercherFacture(idModif){
if(idModif=='') return false;
$("#donnees_facture").empty().append('<tr><td colspan="3"><img src="images/load.gif" align="absmiddle" ></td></tr>').hide().fadeTo(700,1);
		$.post("ajax/facture_list.ajax.php",
		{idModif:idModif},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				$("#message").attr('class','err');
				$("#message").empty().append('<img src="images/err.png" align="absmiddle" > '+data.erreur).hide().fadeTo(700,1);
				}
			else{						
				$("#donnees_facture").empty().append(data.lignes).hide().fadeIn('slow');
				}
			
			},"json");
	
	}
	
function modifPaiement(id){
	$.post("ajax/paiement.ajax.php",
		{idLigne:id,info:'oui'},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				$("#message").attr('class','err');
				$("#message").empty().append('<img src="images/err.png" align="absmiddle" > '+data.erreur).hide().fadeTo(700,1);
				}
			else{						
				$("#idLigneModifPaie").val(id);
				$("#nOperation").val(data.nOperation );
				$("#refReglement").val(data.refReglement );
				$("#regMontant").val(data.regMontant );
				$("#annulerPaie").css('display','block');
				}
			
			},"json");
	}
function modifRemuneration(id){
	$.post("ajax/remuneration.ajax.php",
		{idLigne:id,info:'oui'},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				$("#message").attr('class','err');
				$("#message").empty().append('<img src="images/err.png" align="absmiddle" > '+data.erreur).hide().fadeTo(700,1);
				}
			else{
				$("#idLigneModifRem").val(id);						
				$("#montantBrutRem").val(data.montantBrutRem );
				$("#irRum").val(data.irRum );
				$("#remMontantIR").html(data.remMontantIR );
				$("#remMontantNet").html(data.remMontantNet );
				$("#annulerRem").css('display','block');
				}
			
			},"json");
	}
function modifFacture(id){
	$.post("ajax/facture.ajax.php",
		{idLigne:id,info:'oui'},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				$("#message").attr('class','err');
				$("#message").empty().append('<img src="images/err.png" align="absmiddle" > '+data.erreur).hide().fadeTo(700,1);
				}
			else{
				$("#idLigneModifFacture").val(id);						
				$("#nFacture").val(data.nFacture );
				$("#dateFacture").val(data.dateFacture );
				$("#montantFacture").val(data.montantFacture );
				$("#cancelFacture").css('display','block');
				}
			
			},"json");
	}
function viderPaiement(){
				$("#idLigneModifPaie").val('');
				$("#nOperation").val('');
				$("#refReglement").val('');
				$("#regMontant").val('');
				
				$("#annulerPaie").css('display','none');
	}
function viderRemuneration(){
	
				$("#montantBrutRem").val('');
				$("#irRum").val('' );
				$("#remMontantIR").html('' );
				$("#remMontantNet").html('' );
				
				$("#annulerRem").css('display','none');
	}
function viderFacture(){
	
				$("#nFacture").val('');
				$("#dateFacture").val('' );
				$("#montantFacture").val('' );
				$("#cancelFacture").css('display','none');
	}
function newOrdre(){
	$("input[type=text]").val('');
	$("input[type=hidden]").val('');
	$("input[type=number]").val('');
	$("input[type=date]").val('');
	$("#annulerfloat").html('');
	$("#enregistrer_cont").html('<div id="enregistrer" class="permission"><input type="image" src="images/save.png" align="absmiddle" style="margin-right:5px;vertical-align:middle" form="ent_ordre" > Enregistrer</div>');
	  
	$("#imprimer").css('display','none');
	$("#montantNet").html('');
	$("#montantIR").html('');
	$("select").val('');
	$("#reference").focus();
	$("#donnees").html('<tr><td colspan="6">Aucune occurence!!</td></tr>');
	$("#donnees_paie").html('<tr><td colspan="5">Aucune occurence!!</td></tr>');
	viderPaiement();
	viderRemuneration();
	history.pushState({ path: this.path }, '', 'ordre_paiement_ajout.php?no=5');
	
	}