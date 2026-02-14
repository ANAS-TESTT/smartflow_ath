// JavaScript Document
$(function(){

	$(".element").click(function(){
		page=this.id;
		//$(this).fadeOut('slow');	
		document.location.href=page;	
	});
	$("#home").click(function(){
	
		document.location.href="index.php";	
	});
	});