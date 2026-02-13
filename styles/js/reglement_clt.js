$(function(){
		

});
function chercher(page,tri){
		var dtRegex = new RegExp(/\b\d{1,2}[\/]\d{1,2}[\/]\d{4}\b/);
		rbl=$("#rbl").val();
		rdated=$("#rdated").val();
		rdatef=$("#rdatef").val();
		rclient=$("#rclient").val();
		bl=$('input[type=radio][name=bls]:checked').attr('value');
		if(rdated=='' || !dtRegex.test(rdated)){
			$('#rdated').css('background','red');
			$("#message").attr('class','err');
			$("#message").empty().append('<img src="images/err.png" align="absmiddle" > Date invalide!!').hide().fadeTo(700,1);
			return false;
			}
		else{
			$('#rdated').css('background','white');
			}
		if(rdatef=='' ||  !dtRegex.test(rdatef)){
			$('#rdatef').css('background','red');
			$("#message").attr('class','err');
			$("#message").empty().append('<img src="images/err.png" align="absmiddle" > Date invalide!!').hide().fadeTo(700,1);
			return false;
			}
		else{
			$('#rdatef').css('background','white');
			}
		$("#message").attr('class','vide');
		$("#message").empty().append('<img src="images/ajax.loader.gif" align="absmiddle" > Chargement').hide().fadeTo(700,1);
		$("#lesdonnees").empty().append('<tr><td colspan="10" align="center"><img src="images/ajax.loader.gif" align="absmiddle" > Chargement</td></tr>').hide().fadeTo(700,1);
		$.post("ajax/reg_list.ajax.php",
		{page:page,Tri:tri,rbl:rbl,rclient:rclient,rdated:rdated,rdatef:rdatef,bl:bl},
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
				$("#message").empty().fadeOut('slow');
				}
			
			},"json");
	
	}
function addRelement(id){
		$("#limage").fadeIn("slow");
		$("#ledetail").fadeIn("slow");
		$("#lefichier").load("includes/add_reglement.inc.php?idModif="+id);
	
	}
