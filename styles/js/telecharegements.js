// JavaScript Document
$(function(){
	

	

$("#donnees_telechargements").on("click","[name=SupprimerTelech]",function(){
	id=this.id;
			if(confirm("Voulez vous vraiment supprimer le document : "+this.alt)){
				
				$.post("ajax/telechargements.ajax.php", 
				{idSupp:id} , 
				function(data){
				if(data.erreur!=null && data.erreur!="" ){
					$(".anim").css("color","red");
					$(".anim").empty().append('<img src="images/err.png" align="center"/> '+data.erreur).hide().fadeIn("slow");
				}else{
					$(".anim").css("color","gray");
					$(".anim").empty().append("<img src='images/valide.png' align='absmiddle'>"+data.message).hide().fadeIn("slow");
					chargerLignes();
					}
				},"json");
				
				}		
				});
});
function chargerLignes(){
	
		id=$("#idModif").val();
		if(id=='') {
		$("#donnees_telechargements").empty().append('<tr><td colspan="3" align="center"><img src="../images/grid.task.gif" style="vertical-align:middle" >Aucun fichier</td></tr>').hide().fadeTo(700,1);
			return false;
		}
		$("#donnees_telechargements").empty().append('<tr><td colspan="3" align="center"><img src="../images/ajax.loader.gif" align="absmiddle" > Chargement</td></tr>').hide().fadeTo(700,1);
		$.post("ajax/telechargements_list.ajax.php",
		{idBL:id
		},
		function(data){

			if(data.erreur!=null && data.erreur!='')
			{
				$(".anim").attr('class','err');
				$(".anim").empty().append('<img src="images/err.png" align="absmiddle" > '+data.erreur).hide().fadeTo(700,1);
				}
			else{
				$("#nbreEnr").empty().append(data.nbreEnre+' document(s) ').hide().fadeIn('slow');
				$("#donnees_telechargements").empty().append(data.lignes).hide().fadeIn('slow');
				}
			
			},"json");
	
	
	
	}
function initializer_upload(){
	//alert();
		idModif=$("#idModif").val();	
		if(idModif!=''){
		//alert(idModif);
		$("#box-upload").empty().append('<div id="docuploader">Télécharger<br></div>');
		$("#docuploader").uploadFile({
			url:"ajax/telechargements.upload.php?idModif="+idModif,
			allowedTypes:"png,gif,jpg,jpeg,pdf,xls,xlsx,doc,docx,ppt,pptx,txt",
			fileName:"myupload",
			maxFileSize: 1024000,
			returnType:"json",
			multiple: false,
			onSuccess:function(files,data,xhr)
			{
			   if(data.erreur!='' && data.erreur!=null){
				   
				$(".anim").css("background","red");
				$(".anim").css("color","#FFF");
				$(".anim").empty().append('<img src="../images/err.png" align="center"/>'+data.erreur).hide().fadeIn("slow");
			   }
			   else if(data.filename!='' && data.filename!=null){
				   	chargerLignes();			   
				   }
			}
		});
		}
	
	}