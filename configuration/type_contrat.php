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
		$.post("configuration/ajax/typeContrat.ajax.php", 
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
		afficher_pop('AJOUT TYPE CONTRAT',"configuration/includes/add_typeContrat.inc.php",'page' );
	});


});
function chercher(page,tri){
		rnomcontrat=$("#rnomcontrat").val();
		rsignataire_a=$("#rsignataire_a").val();
		rsignataire_b=$("#rsignataire_b").val();
		rfonction_a=$("#rfonction_a").val();
		rfonction_b=$("#rfonction_b").val();
		rfait_a=$("#rfait_a").val();
		
		$("#lesdonnees").empty().append('<tr><td colspan="8" align="center"><img src="images/ajax.loader.gif" align="absmiddle" > Chargement</td></tr>').hide().fadeTo(700,1);
		$.post("configuration/ajax/typeContrat_list.ajax.php",
		{page:page,Tri:tri,rnomcontrat:rnomcontrat,rfonction_a:rfonction_a,rfonction_b:rfonction_b,rsignataire_a:rsignataire_a,rsignataire_b:rsignataire_b,rfait_a:rfait_a},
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
				}
			
			},"json");
	
	}
function modifUser(id){
	afficher_pop('MODIFICATION TYPE CONTRAT',"configuration/includes/add_typeContrat.inc.php?idModif="+id,'page' );
	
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
          <th style="width:16%" class="trier" id="s.nomContrat" scope="ASC">Nom contrat</th>  
          <th style="width:16%" class="trier" id="s.signataire_1" scope="ASC">signataire 1</th>
          <th style="width:16%" class="trier" id="s.fonction_1" scope="ASC">Fonction</th>
          <th style="width:16%" class="trier" id="s.signataire_2" scope="ASC">signataire 2</th>
          <th style="width:16%" class="trier" id="s.fonction_2" scope="ASC">Fonction</th>
          <th style="width:16%" class="trier" id="s.fichier" scope="ASC">Fichier</th>
          <th colspan="2" ></th>
      </tr>
      <tr>
          <td style="width:16%">
          <input type="text" id="rnomcontrat" form="rechercher" name="rnom2" style="width:98%">
          </td>
          <td  style="width:16%">
          <input type="text" id="rsignataire_a" form="rechercher" name="rsignataire_a" style="width:98%">
          </td>
          <td  style="width:16%">
          <input type="text" id="rfonction_a" form="rechercher" name="rfonction_a" style="width:98%">
          </td>
          <td  style="width:16%">
          <input type="text" id="rsignataire_b" form="rechercher" name="rsignataire_b" style="width:98%">
          </td>
          <td  style="width:16%">
          <input type="text" id="rfonction_b" form="rechercher" name="rfonction_b" style="width:98%">
          </td>
          <td  style="width:16%"><input type="text" id="rfait_a" form="rechercher" name="rfait_a" style="width:98%"></td>
          <td  colspan="2"  >
          <form name="rechercher" id="rechercher" method="post">
          <input src="images/loop.gif" type="image" title="Rechercher" class="btn btn-default">
          </form>
          </td>
      </tr>
      
      <tbody id="lesdonnees">
     	<tr>
     		<td colspan="8" style="text-align:center;">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun enregistrement à afficher
            </td>
     	</tr>
        </tbody>
        
        <tfoot>
       <tr>
          <td colspan="8"  style="text-align:center;border-top:1px dotted #000;padding-left:50px;padding-right:50px;">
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
