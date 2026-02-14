$(function(){
		
	$("#rdne").change(function(){
		chercher('1','');
		return false;
		});
	$("#xls").click(function(){
		var dtRegex = new RegExp(/\b\d{1,2}[\/]\d{1,2}[\/]\d{4}\b/);
		rbl=$("#rbl").val();
		rdated=$("#rdated").val();
		rdatef=$("#rdatef").val();
		rclient=$("#rclient").val();
		rdne=$("#rdne").val();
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
		alia='rbl='+rbl+'&rdated='+rdated+'&rdatef='+rdatef+'&rclient='+rclient+'&rdne='+rdne;
		document.location.href='includes/versExcel.inc.php?filename=encours&file=encours&'+alia;
		});
	
});
function chercher(page,tri){
		var dtRegex = new RegExp(/\b\d{1,2}[\/]\d{1,2}[\/]\d{4}\b/);
		rbl=$("#rbl").val();
		rdated=$("#rdated").val();
		rdatef=$("#rdatef").val();
		rclient=$("#rclient").val();
		rdne=$("#rdne").val();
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
		$.post("ajax/etat_reg_list.ajax.php",
		{page:page,Tri:tri,rbl:rbl,rclient:rclient,rdated:rdated,rdatef:rdatef,rdne:rdne},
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

