$(function(){

$("#Activite").change(function(){	
	activite = $("#Activite").val();	
	$("#Section").empty().append('<option value=""></option>');
	if(activite!='')	{
		$("#Famille").load('includes/select_famille.inc.php?activite='+activite);}
	});	
	$("#Famille").change(function(){	
	famille = $("#Famille").val();	
	if(famille!='')	{
		$("#Section").load('includes/select_section.inc.php?famille='+famille);}
	});	
	$("#rdne").change(function(){
		chercher('1','');
		return false;
		});
	$("#xls").click(function(){
		var dtRegex = new RegExp(/\b\d{1,2}[\/]\d{1,2}[\/]\d{4}\b/);
		
		rdated=$("#rdated").val();
		rdatef=$("#rdatef").val();
		rsection=$("#Section").val();
		ractivite=$("#Activite").val();
		rfamille=$("#Famille").val();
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
		alia='rdated='+rdated+'&rdatef='+rdatef+'&ractivite='+ractivite+'&rfamille='+rfamille+'&rsection='+rsection;
		document.location.href='includes/versExcel.inc.php?filename=ep&file=ep&'+alia;
		});
});
function chercher(page,tri){
		var dtRegex = new RegExp(/\b\d{1,2}[\/]\d{1,2}[\/]\d{4}\b/);
		
		rdated=$("#rdated").val();
		rdatef=$("#rdatef").val();
		rsection=$("#Section").val();
		ractivite=$("#Activite").val();
		rfamille=$("#Famille").val();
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
		$.post("ajax/ep.ajax.php",
		{page:page,Tri:tri,rdated:rdated,rdatef:rdatef,rsection:rsection,ractivite:ractivite,rfamille:rfamille},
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
				$("#totalca").empty().append('<b>Total : </b>'+data.totalca+' Dhs').hide().fadeIn('slow');
				$("#pages").empty().append(data.lespages).hide().fadeIn('slow');
				$("#message").empty().fadeOut('slow');
				}
			
			},"json");
	
	}

