// JavaScript Document
var server = window.location.hostname;

var URL_APP='http://'+server+':8075/smartflow_ath/';
$(function(){
	$('#box-button-close').click(function(){
		$('#box-background').stop().fadeOut('medium');
	});	

	$( "#box-display" ).draggable({ handle: "div#box-titre" });
	$( "div#box-titre" ).disableSelection();

	
	$(document).keyup(function(e){
				if(e.which == 27){
					dp=$('#box-background').css('display');
					if(dp=='none') return false;
				$.confirm({	
					text:"Quitter la fenêtre??",
					confirm:function(button){
									$('#box-background').stop().fadeOut('medium');
					}
				});
				}
			});
	

});//=====Jquery
function loadingTable(colspan,message,image,destination){
	$(destination).empty().append('<tr><td colspan="'+colspan+'" align="center"  class="liste_info"><img src="'+image+
								  '" align="absmiddle" > '+message+'</td></tr>');
}
function afficher_pop(titre,page,type){
	$("#pop-contenu").empty().append('<div style="text-align:center"><img src="'+URL_APP+'images/loading-popup.gif"></div>');
	
	$('#box-background').css('display','-ms-flexbox');
	$('#box-background').css('-ms-flex-pack','center');
	$('#box-background').css('-ms-flex-align','center');
	
	$('#box-background').css('display','-moz-box');
	$('#box-background').css('-moz-box-pack','center');
	$('#box-background').css('-moz-box-align','center');
	
	$('#box-background').css('display','-webkit-box');
	$('#box-background').css('-webkit-box-pack','center');
	$('#box-background').css('-webkit-box-align','center');
	
	$('#box-background').css('display','box');
	$('#box-background').css('box-pack','center');
	$('#box-background').css('box-align','center');
	$('#box-background').delay(10).fadeIn('medium');
	
	$("#pop-contenu").css('height','550px');
	$("#pop-contenu").css('width','100%');
	$("#box-display").css('height','600px');
	$("#box-display").css('width','95%');
		$("#titre-box").empty().append(titre);
	if(type=='photo'){
		$("#pop-contenu").empty().append('<div id="imgcontainer"><img src="'+page+'" page="imgshow" style="width:350px;height:auto;"></div>');
	}
	else{
		$("#pop-contenu").load(page);
	
		}
}

function popup_small(titre,page,type){
	$("#pop-contenu").empty().append('<div style="text-align:center"><img src="'+URL_APP+'images/loading-popup.gif"></div>');
	
	$('#box-background').css('display','-ms-flexbox');
	$('#box-background').css('-ms-flex-pack','center');
	$('#box-background').css('-ms-flex-align','center');
	
	$('#box-background').css('display','-moz-box');
	$('#box-background').css('-moz-box-pack','center');
	$('#box-background').css('-moz-box-align','center');
	
	$('#box-background').css('display','-webkit-box');
	$('#box-background').css('-webkit-box-pack','center');
	$('#box-background').css('-webkit-box-align','center');
	
	$('#box-background').css('display','box');
	$('#box-background').css('box-pack','center');
	$('#box-background').css('box-align','center');
	$('#box-background').delay(10).fadeIn('medium');
	//====Resize form
	$("#pop-contenu").css('height','300px');
	$("#pop-contenu").css('width','600px');
	$("#box-display").css('height','auto');
	$("#box-display").css('width','auto');
	
	$("#titre-box").empty().append(titre);
	if(type=='photo'){
		$("#pop-contenu").empty().append('<div id="imgcontainer"><img src="'+page+'" page="imgshow" style="width:350px;height:auto;"></div>');
	}
	else{
		$("#pop-contenu").load(page);
		}
}
function messageBox(message,image,typeMsg){
	$("#message").empty().append('<img src="'+image+'" align="center"/> '+message).hide().fadeIn("slow");
	$("#message").attr('class',typeMsg);
	setTimeout(function(){
		$("#message").fadeOut("slow");
		
	},10000);
	
}