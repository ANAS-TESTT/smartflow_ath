$(function(){	
$(".envoi").change(function(){
	chercher('1','');
	});
$("#ajout").click(function(){
	document.location.href="ordre_paiement_ajout.php?no=5";
	});
});
function chercher(page,tri){
		Rste=$("#Rste").val();
		rbudget=$("#rbudget").val();
		rdated=$("#rdated").val();
		rdatef=$("#rdatef").val();
		rdesignation=$("#rdesignation").val();
		rentite=$("#rentite").val();
		rfournisseur=$("#rfournisseur").val();
		rlignebudgetaire=$("#rlignebudgetaire").val();
		robjet=$("#robjet").val();
		rreference=$("#rreference").val();
		$("#message").attr('class','vide');
		$("#lesdonnees").empty().append('<tr><td colspan="13" align="center"><img src="images/ajax.loader.gif" align="absmiddle" > Chargement</td></tr>').hide().fadeTo(700,1);
		$.post("ajax/ordre_paiement_liste.ajax.php",
		{page:page,Tri:tri,rbudget:rbudget,rdated:rdated,rdatef:rdatef,rdesignation:rdesignation,rentite:rentite,Rste:Rste,
		rfournisseur:rfournisseur,rlignebudgetaire:rlignebudgetaire,robjet:robjet,rreference:rreference},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				$("#message").attr('class','err');
				$("#message").empty().append('<img src="images/err.png" align="absmiddle" > '+data.erreur).hide().fadeTo(700,1);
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
function modifierOP(id){
	document.location.href="ordre_paiement_ajout.php?no=5&idModif="+id;
	}
