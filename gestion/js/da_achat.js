$(function(){
	chercher('1','');
	
	$("#search").submit(function(){
		chercher('1','');
		return false;
		});
	
$("#exporter").click(function(){
				val=les_id();
				if(val==null) {
					messageBox('Merci de sélectionner les DA à exporter!','../images/err.png','err');
					return false;
				}
		$.confirm({
				text:"Exporter les DA sélectionnées?",
				title:"Exportation DA",
				confirm:function(button){
				messageBox('Patientez SVP...','../images/ajax.loader.gif','loading');
				document.location.href="ajax/exportation.da.ajax.php?les_id="+val;
				messageBox('Exportation terminée!','../images/valide.png','information');
					
			}
		});

	});	
	
//	pour le changement de l input checked 
$("#liste").on('change','input[name=chk]',function(e){
	//alert("check all !");
	chk=this.checked;
	if(chk==true) $(this).parent().find('img.check_coch').attr('src','../images/accrv.png');
	else $(this).parent().find('img.check_coch').attr('src','../images/accrnv.png');
	
		});		

$("#liste").on('change','input[name=checkall]',function(e){
	//alert("check all !");
	chk=this.checked;
	if(chk==true){
		 $(this).parent().find('img.checkall').attr('src','../images/accrv.png');
		 $(this).parent().find('img.checkall').attr('title','Décocher toutes');
		$('input[name=chk]').each(function() { //loop through each checkbox
					this.checked = true;  //select all checkboxes with class "checkbox1"   
					 $(this).parent().find('img.check_coch').attr('src','../images/accrv.png');           
				});
	}
	else {
		$(this).parent().find('img.checkall').attr('src','../images/accrnv.png');
		 $(this).parent().find('img.checkall').attr('title','Cocher toutes');
		 $('input[name=chk]').each(function() { //loop through each checkbox
					this.checked = false;  //select all checkboxes with class "checkbox1" 
					$(this).parent().find('img.check_coch').attr('src','../images/accrnv.png');              
				});

	}
		});	
// les ids
$(".envoi").change(function(){
	chercher('1','');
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
					$.post("ajax/da_achat.ajax.php", 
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
$("#ajout").click(function(){
		
		$.confirm({
				text:"Mettre à jour Les fournisseurs et les articles?",
				title:"Confirmer MAJ",
				confirm:function(button){
			messageBox('Patientez SVP...','../images/ajax.loader.gif','loading');
		$.post("ajax/maj_tiers.ajax.php", 
		{},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				messageBox(data.erreur,'../images/err.png','err');
			}	
			else {
				messageBox(data.message,'../images/valide.png','information');
			}
			setTimeout(function(){$("#message").fadeOut('slow');},7000);
		},"json");
		
}	
	});
	});

});

function chercher(page,tri){
		var dtRegex = new RegExp(/\b\d{1,2}[\/]\d{1,2}[\/]\d{4}\b/);
		Rste=$("#Rste").val();
		rda=$("#rda").val();
		rdate=$("#rdate").val();
		rarticle=$("#rarticle").val();
		rutilisateur=$("#rutilisateur").val();
		runite=$("#runite").val();
		Rfrs=$("#Rfrs").val();
		rdated=$("#rdated").val();
		rdatef=$("#rdatef").val();
		loadingTable(14,'Patientez svp ..','../images/ajax.loader.gif','#lesdonnees');
		$.post("ajax/da_achat_list.ajax.php",
		{page:page,Tri:tri,rdated:rdated,rdatef:rdatef,rda:rda,rdate:rdate,rarticle:rarticle,
		 rutilisateur:rutilisateur,runite:runite,Rste:Rste,Rfrs:Rfrs},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				messageBox(data.erreur,'../images/err.png','err');
			}	
			else{
				if(data.nbrePages!=null && data.nbrePages!='')
					{
						pagination(data.nbrePages,data.pageCourante);
						$("#pages").empty().append(data.lespages).hide().fadeIn('slow');
						}
				$("#nbreEnr").empty().append(data.nbreEnre+' enregistrement(s) ').hide().fadeIn('slow');
				$("#lesdonnees").empty().append(data.lignes).hide().fadeIn('slow');
				$("#pages").empty().append(data.lespages).hide().fadeIn('slow');
				}
			},"json");

	}
function modifBL(id){
	afficher_pop('MODIFICATION DA',"includes/add_da_achat.inc.php?idModif="+id,'page');

	}

function les_id(){
	
		len=$('[name=chk]').length;
		//==========Nombre de ligne avec case
		if(len>0){
			//===========Nombre des check coché
			nbr_chk=$('input[name=chk]:checked').length;
			
			if(nbr_chk>0){
				i=0;les='';
				$('input[name=chk]:checked').each(function() {
					i++;
                    les+=$(this).val();
					if(i<nbr_chk){ //==== séparation des valeurs par des virgules
							les+=',';
							}
                });
				return les;
				
			}else return null;
			
			}
			else return null;
		
}
