// JavaScript Document
$(function(){
	$("#monForm").submit(function(){		
	$(".anim").empty().append('<img src="images/ajax.loader.gif"> Chargement...').fadeIn('slow');
	login = $(this).find("input[name=login]").val();
	password = $(this).find("input[name=pass]").val();		
	$.post("ajax/login.ajax.php", { login:login ,pass : password } , function(data){
	
	if((data.erreur!=null && data.erreur!='')){
		$("#msg").empty().append('<img src="images/err.png" align="absmiddle"> '+data.erreur).hide().fadeIn('slow');
	}	
	else {
		document.location.href="index.php";
	}	
	},"json");
	//$(".anim").empty();
	$(".anim").fadeOut('slow');
	return false;
	});
	
	$("#login").focus(function(){
		$("#msg").fadeOut('slow');		
	});
	$("#pass").focus(function(){
		$("#msg").fadeOut('slow');		
	});
	});