<script type="text/javascript" >
$(function(){

$("#liste").on('click',"[name=Modifier]",function(){
		cl=this.id;
		modifUser(cl);			
	});
$("#liste").on('click',"[name=Grille]",function(){
		cl=this.id;
		grilleTarifaire(cl);			
	});
$("#liste").on('click',"img[name=Supprimer]",function(){
		id=this.id;

		$.confirm({
			text:'<strong style="color:red;">Attention</strong><br>Voulez vous vraiment supprimer : '+this.alt+'?',
			confirm:function(button){
		$.post("configuration/ajax/categorie_personnel.ajax.php", 
		{idSupp:id} , 
		function(data){
		if(data.erreur!=null && data.erreur!="" ){
			messageBox(data.erreur,'images/err.png','err');
		}	
		else {
			messageBox(data.message,'images/valide.png','information');
			chercher(1,"");
			}
		},"json");	}})
	
});
$("#liste").ready(function(){
		chercher('1','');
		});	

$("#rechercher").submit(function(){
		chercher('1','');
		return false;
		});
		
$("#ajout").click(function(){
	popup_small('AJOUT CATEGORIE',"configuration/includes/add_categorie_personnel.inc.php",'page');
	});


});
function chercher(page,tri){
		rdesignation=$("#rdesignation").val();
		loadingTable(5,'Patientez svp ..','images/ajax.loader.gif','#lesdonnees');
		$.post("configuration/ajax/categorie_personnel_list.ajax.php",
		{page:page,Tri:tri,rdesignation:rdesignation},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				
			messageBox(data.erreur,'images/err.png','err');
		}	
		else {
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
function modifUser(id){
	popup_small('AJOUT CATEGORIE',"configuration/includes/add_categorie_personnel.inc.php?idModif="+id,'page');
	}
function grilleTarifaire(id){
	afficher_pop('GRILLE TARIFAIRE',"configuration/includes/grille_tariffaire.inc.php?idModif="+id,'page');
	}
</script>
<div id="corp">
<div style="width:100%" id="letitre">
        <div id="title">
           <?=titrePage($_GET['nop']);?> [ <span id="nbreEnr"> </span> ]
        </div> 
        
        <div id="ajout" class="button adroite">

            <img src="images/add.png" align="absmiddle" style="margin-right:5px"> Nouveau

        </div>
</div>
   <table width="100%"  id="liste" cellspacing="0">
      <tr>
          <th width="95%" class="trier" id="s.designation" scope="ASC">designation</th>
          <th width="40" colspan="3" ></th>
      </tr>
      
      <tr>
          <td width="95%"><input type="text" id="rdesignation" form="rechercher" name="rdesignation" width="98%"></td>
          
          <td  colspan="3">
          <form name="rechercher" id="rechercher" method="post">
          <input src="images/loop.gif" type="image" title="Rechercher" class="btn btn-default">
          </form>
          </td>
      </tr>
      
      <tbody id="lesdonnees">
     	<tr>
     		<td colspan="3" style="text-align:center;">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun enregistrement à afficher
            </td>
     	</tr>
        </tbody>
        
        <tfoot>
       <tr>
          <td colspan="3"  style="text-align:center;border-top:1px dotted #000;padding-left:50px;padding-right:50px;">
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
