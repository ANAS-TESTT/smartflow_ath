<script type="text/javascript" >
$(function(){
$("#liste").ready(function(){
		chercher('1','');
		});
$("#liste").on("click","[name=Modifier]",function(){
		cl=this.id;
		modifUser(cl);			
	});
$("#liste").on("click","[name=Supprimer]",function(){
	id=this.id;
	
		$.confirm({
			text:'<strong style="color:red;">Attention</strong><br>Voulez vous vraiment supprimer : '+this.alt+'?',
			confirm:function(button){
		$.post("configuration/ajax/edition.ajax.php", 
		{idSupp:id} , 
		function(data){
		if(data.erreur!=null && data.erreur!="" ){
			
			messageBox(data.erreur,'images/err.png','err');
		}	
		else {
			messageBox(data.message,'images/valide.png','information');
			chercher(1,"");
			}
		},"json");	}		
	});
});
$("#rechercher").submit(function(){
		chercher('1','');
		return false;
		});
		
$(".refraichir").change(function(){
		chercher('1','');
		});
		
$("#ajout").click(function(){
		afficher_pop('AJOUT EDITION',"configuration/includes/add_edition.inc.php",'page' );
	});


});
function chercher(page,tri){
		form_data= new FormData;
	form_data.append('Tri',tri);
	form_data.append('page',page);
		$('.sendFrm').each(function(){
				form_data.append(this.id,$(this).val());			 
							 });
	
		$("#lesdonnees").empty().append('<tr><td colspan="8" align="center"><img src="images/ajax.loader.gif" align="absmiddle" > Chargement</td></tr>').hide().fadeTo(700,1);
		$.ajax({
				url: "configuration/ajax/edition.list.ajax.php",
				dataType: 'text',
				cache: false,
				contentType: false,
				processData: false,
				data: form_data,                         
				type: 'post',
				success: function(data){
				data=JSON.parse(data); 
				if((data.erreur!=null && data.erreur!='')){
					$("#message").attr('class','err');
					$("#message").empty().append('<img src="images/err.png" align="absmiddle" > '+data.erreur).hide().fadeTo(700,1);
				
				}else{
					
					if(data.nbrePages!=null && data.nbrePages!='')
						{
							pagination(data.nbrePages,data.pageCourante);
							$("#pages").empty().append(data.lespages).hide().fadeIn('slow');
							}
					$("#nbreEnr").empty().append(data.nbreEnre+' enregistrement(s) ').hide().fadeIn('slow');
					$("#lesdonnees").empty().append(data.lignes).hide().fadeIn('slow');
					$("#pages").empty().append(data.lespages).hide().fadeIn('slow');
					}
					},

					});
	
	}
function modifUser(id){
	afficher_pop('MODIFICATION EDITION',"configuration/includes/add_edition.inc.php?idModif="+id,'page' );
	
	}
</script>
<script type="text/javascript" src="configuration/js/paginnation.js"></script>
<div id="corp">
<div style="width:100%">
        <div id="title">
         <?=titrePage($_GET['nop']);?> [ <span id="nbreEnr"> </span> ]
        </div> 
        <div id="ajout" class="button adroite">
            <img src="images/add.png" align="absmiddle" style="margin-right:5px"> Ajouter
        </div>
	</div>
   <table width="100%"  id="liste" cellspacing="0">
      <tr>
          <th style="width:12%" class="trier" id="designation" scope="ASC">Désignation</th>  
          <th style="width:12%" class="trier" id="annee" scope="ASC">Année</th>
          <th style="width:12%" class="trier" id="date_debut" scope="ASC">Du</th>
          <th style="width:12%" class="trier" id="date_fin" scope="ASC">Au</th>
          <th style="width:12%" class="trier" id="event1" scope="ASC">Coupe 1</th>
          <th style="width:12%" class="trier" id="edition1" scope="ASC">Edition 1</th>
          <th style="width:12%" class="trier" id="event2" scope="ASC">Coupe 2</th>
          <th style="width:12%" class="trier" id="edition2" scope="ASC">Edition 2</th>
          <th colspan="2" ></th>
      </tr>
      <tr>
          <td style="width:12%">
          <input type="text" class="sendFrm" id="rdesignation" form="rechercher" name="rdesignation" style="width:98%">
          </td>
          <td  style="width:12%">
          <input type="number" class="sendFrm" id="rannee" form="rechercher" name="rannee" style="width:98%">
          </td>
          <td  style="width:12%">
          <input type="date" class="sendFrm" id="rdate_debut" form="rechercher" name="rdate_debut" style="width:98%">
          </td>
          <td  style="width:12%">
          <input type="date" class="sendFrm" id="rdate_fin" form="rechercher" name="rdate_fin" style="width:98%">
          </td>
          <td  style="width:12%"><input type="text" class="sendFrm" id="revent1" form="rechercher" name="revent1" style="width:98%"></td>
          <td  style="width:12%"><input type="number" class="sendFrm" id="redition1" form="rechercher" name="redition1" style="width:98%"></td>
          <td  style="width:12%"><input type="text" class="sendFrm" id="revent2" form="rechercher" name="revent2" style="width:98%"></td>
          <td  style="width:12%"><input type="number" class="sendFrm" id="redition2" form="rechercher" name="redition2" style="width:98%"></td>
          <td  colspan="2"  >
          <form name="rechercher" id="rechercher" method="post">
          <input src="images/loop.gif" type="image" title="Rechercher" class="btn btn-default">
          </form>
          </td>
      </tr>
      
      <tbody id="lesdonnees">
     	<tr>
     		<td colspan="10" style="text-align:center;">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun enregistrement à afficher
            </td>
     	</tr>
        </tbody>
        
        <tfoot>
       <tr>
          <td colspan="10"  style="text-align:center;border-top:1px dotted #000;padding-left:50px;padding-right:50px;">
                <img src="images/buttons/premier.png" id="premier" title="premier"  name="pg" align="absmiddle" class="pg"/>
                <img src="images/buttons/precedent.png" id="precedent" title="precedent"  name="pg" align="absmiddle" class="pg"/>
                <select name="pges" id="pages" style="border:1px #09C solid;width:45px"> 
                 </select>
                <img src="images/buttons/suivant.png" id="suivant" title="suivant"  name="pg" align="absmiddle" class="pg" />
                <img src="images/buttons/dernier.png" id="dernier" title="dernier"  name="pg" align="absmiddle" class="pg" />
			</td>
        </tr>
    </tfoot>
      </table>

</div>
