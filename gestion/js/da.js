$(function(){	
$('select').select2({scrollAfterSelect:true});
	chercher('1','');
	$("#search").submit(function(){
		chercher('1','');
		return false;
		});
	
	$("#lesdonnees").on('click',"[name=Modifier]",function(){
				cl=this.id;
				modifBL(cl);			
			});
	$("#lesdonnees").on('click',"[name=Supprimer]",function(){
		id=this.id;
		alt=this.alt;				
		$.confirm({
				text:'<strong style="color:red;">Attention</strong><br>Voulez vous vraiment supprimer la DA N° : '+alt+' et toutes ses lignes?',
				title:"Confirmer supression",
				confirm:function(button){
					$.post("ajax/da.ajax.php", 
					{idSupp:id},
					function(data){
						if(data.erreur!=null && data.erreur!="" ){
							messageBox(data.erreur,'../images/err.png','err');
						}	
						else {
							messageBox(data.message,'../images/valide.png','information');
							chercher('1','');
						}
					},"json");
				}
			});
	});
	$("#lesdonnees").on('click',"[name=Dupliquer]",function(){
		id=this.id;
		alt=this.alt;				
		$.confirm({
				text:'<strong style="color:green;">Dupliquer DA</strong><br>Voulez vous vraiment dupliquer la DA N° : '+alt+' et toutes ses lignes?',
				title:"Confirmation",
				confirm:function(button){
					$.post("ajax/da.ajax.php", 
					{idDupp:id},
					function(data){
						if(data.erreur!=null && data.erreur!="" ){
							messageBox(data.erreur,'../images/err.png','err');
						}	
						else {
							messageBox(data.message,'../images/valide.png','information');
							modifBL(data.idDA);
							chercher('1','');
						}
					},"json");
				}
			});
	});
	$("#lesdonnees").on('click',"[name=Terminer]",function(){
		id=this.id;
		alt=this.alt;				
		$.confirm({
				text:'<strong style="color:green;">Marquer document comme terminé</strong><br>Confirmez vous pour la DA N° : '+alt+' ?',
				title:"Confirmation",
				confirm:function(button){
					$.post("ajax/da.ajax.php", 
					{idTerminer:id},
					function(data){
						if(data.erreur!=null && data.erreur!="" ){
							messageBox(data.erreur,'../images/err.png','err');
						}	
						else {
							messageBox(data.message,'../images/valide.png','information');
							page=$("#pages").val();
							chercher(page,'');
						}
					},"json");
				}
			});
	});
$("#exporter").click(function(){
	$.confirm({
		text:'<strong style="color:green;">Exportation</strong><br>Exporter la recherche encours en csv?',
		title:"Confirmation",
		confirm:function(button){
			var Rste=$("#Rste").val();
			var rda=$("#rda").val();
			var rdate=$("#rdate").val();
			var rStatut=$("#rStatut").val();
			var rutilisateur=$("#rutilisateur").val();
			var robjet=$("#robjet").val();
			var Rfrs=$("#Rfrs").val();
			var rdated=$("#rdated").val();
			var rdatef=$("#rdatef").val();
			var rTypeAchat=$("#rTypeAchat").val();
			var rdpValide=$("#dpValide").val();
			var rSign=$("#rSign").val();
			var Revenement=$("#Revenement").val();
			var rTermine=$("#rTermine").val();
			var RchoixDate=$("#RchoixDate").val();
					
			document.location.href="xls/export.xls.php?file=da&rdated="+rdated+"&rdatef="+rdatef+
				"&rda="+rda+"&rdate="+rdate+"&rStatut="+rStatut+"&rTypeAchat="+rTypeAchat+
				"&rutilisateur="+rutilisateur+"&Revenement="+Revenement+"&robjet="+robjet+
				"&Rste="+Rste+"&Rfrs="+Rfrs+"&rdpValide="+rdpValide+"&rSign="+rSign+
				"&rTermine="+rTermine+"&RchoixDate="+RchoixDate;
				}
			});

});
$(".envoi").change(function(){
	chercher('1','');
	});
$("#ajout").click(function(){
	afficher_pop('AJOUT DA',"includes/add_da.inc.php",'page');
	});
	
	$(document).on('keyup',"[name=UcodeSignatures]",function(e){
				if(e.keyCode==13){
					$(".confirm").click();
				}	
			});
$("#liste").on('click','.Signer_DE',function(e){
		ids=this.id;
		nDA=$(this).attr('data-da');
		msg="Confirmer vous la signature des DA N° ["+nDA+"] ?<br>"+
		'<strong style="color:green">Code signature :</strong>  <input type="text" name="UcodeSignatures"/>';
		$.confirm({
		title:'Validation DA',
		text:msg,
		confirm:function(button){
				codeSignature= $("input[name=UcodeSignatures]").val();
				messageBox('Patientez SVP...','../images/ajax.loader.gif','loading');	
				$.post("ajax/validation.da.ajax.php", 
				{idModif : ids,validation:'signerRP',codeSignature:codeSignature} , 
				function(data){
				if((data.erreur!=null && data.erreur!='')){
					messageBox(data.erreur,'../images/err.png','err');
				}	
				else {
					messageBox(data.message,'../images/valide.png','information');	
					$("input[name=ValiderDAV]").css('display','none');
					$('#box-background').stop().fadeOut('medium');
					chercher('1','');
				}	
				},"json");

			}
		});
		setTimeout(function(){
			$("input[name=UcodeSignatures]").focus();
		},500)

		
	});

});

function chercher(page,tri){
		Rste=$("#Rste").val();
		rda=$("#rda").val();
		rdate=$("#rdate").val();
		rStatut=$("#rStatut").val();
		rutilisateur=$("#rutilisateur").val();
		robjet=$("#robjet").val();
		Rfrs=$("#Rfrs").val();
		rdated=$("#rdated").val();
		rdatef=$("#rdatef").val();
		rTypeAchat=$("#rTypeAchat").val();
		rdpValide=$("#dpValide").val();
		rSign=$("#rSign").val();
		Revenement=$("#Revenement").val();
		rTermine=$("#rTermine").val();
		RchoixDate=$("#RchoixDate").val();
		loadingTable(14,'Patientez svp ..','../images/ajax.loader.gif','#lesdonnees');
		$.post("ajax/da_list.ajax.php",
		{page:page,Tri:tri,rdated:rdated,rdatef:rdatef,rda:rda,rdate:rdate,rStatut:rStatut,
		 Revenement:Revenement,rutilisateur:rutilisateur,robjet:robjet,Rste:Rste,rTypeAchat:rTypeAchat,
		 Rfrs:Rfrs,rSign:rSign,rTermine:rTermine,RchoixDate:RchoixDate},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				messageBox(data.erreur,'../images/err.png','err');
			}	
			else {
				if(data.nbrePages!=null && data.nbrePages!='')
					{
						pagination(data.nbrePages,data.pageCourante);
						$("#pages").empty().append(data.lespages).hide().fadeIn('slow');
						}
				$("#nbreEnr").empty().append(data.nbreEnre).hide().fadeIn('slow');
				$("#lesdonnees").empty().append(data.lignes).hide().fadeIn('slow');
				$("#pages").empty().append(data.lespages).hide().fadeIn('slow');
				}
			},"json");
	
	}
function modifBL(id){
	afficher_pop('MODIFICATION DA',"includes/add_da.inc.php?idModif="+id,'page');
	}
