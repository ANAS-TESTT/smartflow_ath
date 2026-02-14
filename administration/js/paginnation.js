// JavaScript Document
$(function(){


$(".pg").click(function(){
		page=$(this).attr("alt");
		if(page>0){
			chercher(page,'');}
		});
	$(".none").click(function(){
		return false;
		});
	$("#pages").change(function(){
		page=$(this).val();
		chercher(page,'');
		});
	//=============================Trier
	$(".trier").click(function(){
		tri=this.id;
		pgg=$("#pages").val();
		if(pgg==null) pgg=1;
		option=$(this).attr("scope");
		if(option=='ASC')
		$(this).attr("scope","DESC");
		else
		$(this).attr("scope","ASC");
		chercher(pgg,tri+' '+option);
		
		
		});
});
function ouvre_popup(page,titre){
		 w=screen.width;
		 h=screen.height
		 
		window.open(page,titre,"toolbar=no,status=no,scrollbars=yes,menubar=no,directories=no,location=no,width="+w+",height="+h+"");
   }
function pagination(nbrePage,pageCourante){
	pageCourante=parseInt(pageCourante);
	nbrePage=parseInt(nbrePage);
					if(nbrePage==1){
							$("[name=pg]").attr("class","none");
							$("#precedent").attr("src","images/buttons/precedentinactive.png");
							$("#premier").attr("src","images/buttons/premierinactive.png");
							$("#suivant").attr("src","images/buttons/suivantinactive.png");
							$("#dernier").attr("src","images/buttons/dernierinactive.png");
							$("#precedent").attr("alt",0);
							$("#premier").attr("alt",0);
							$("#suivant").attr("alt",0);
							$("#dernier").attr("alt",0);
						}else{
							if(pageCourante>1 && nbrePage>pageCourante){
								$("[name=pg]").attr("class","pg");
								$("#precedent").attr("src","images/buttons/precedent.png");
								$("#premier").attr("src","images/buttons/premier.png");
								$("#suivant").attr("src","images/buttons/suivant.png");
								$("#dernier").attr("src","images/buttons/dernier.png");
								$("#precedent").attr("alt",pageCourante-1);
								$("#premier").attr("alt",1);
								$("#suivant").attr("alt",pageCourante+1);
								$("#dernier").attr("alt",nbrePage);
												
								}
							else if(pageCourante>1 && nbrePage==pageCourante){
								$("[name=pg]").attr("class","pg");
								$("#precedent").attr("src","images/buttons/precedent.png");
								$("#premier").attr("src","images/buttons/premier.png");
								$("#suivant").attr("src","images/buttons/suivantinactive.png");
								$("#dernier").attr("src","images/buttons/dernierinactive.png");
								$("#suivant").attr("class","none");
								$("#dernier").attr("class","none");
								$("#precedent").attr("alt",pageCourante-1);
								$("#premier").attr("alt",1);
								$("#suivant").attr("alt",0);
								$("#dernier").attr("alt",0);
								
								}
							else if(pageCourante==1){
								$("[name=pg]").attr("class","pg");
								$("#precedent").attr("src","images/buttons/precedentinactive.png");
								$("#premier").attr("src","images/buttons/premierinactive.png");
								$("#suivant").attr("src","images/buttons/suivant.png");
								$("#dernier").attr("src","images/buttons/dernier.png");								
								$("#premier").attr("class","none");
								$("#precedent").attr("class","none");
								$("#suivant").attr("alt",pageCourante+1);
								$("#dernier").attr("alt",nbrePage);
								$("#premier").attr("alt",0);
								$("#precedent").attr("alt",0);
								}
							
							}
					
					
	}