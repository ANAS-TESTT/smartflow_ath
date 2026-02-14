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
		$.post("configuration/ajax/contractuel.ajax.php", 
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
		afficher_pop('AJOUT PRESTATAIRE',"configuration/includes/add_contractuel.inc.php",'page' );
	});


});
function chercher(page,tri){
		Rtype=$("#Rtype").val();
		rnomComplet=$("#rnomComplet").val();
		rtel=$("#rtel").val();
		rice=$("#rice").val();
		rpatente=$("#rpatente").val();
		rice=$("#rice").val();
		
		loadingTable(10,'Patientez svp ..','images/ajax.loader.gif','#lesdonnees');
		$.post("configuration/ajax/contractuel_list.ajax.php",
		{page:page,Tri:tri,Rtype:Rtype,rice:rice,rpatente:rpatente,
		 rnomComplet:rnomComplet,rtel:rtel,rice:rice},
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
				$("#nbreEnr").empty().append(data.nbreEnre).hide().fadeIn('slow');
				$("#lesdonnees").empty().append(data.lignes).hide().fadeIn('slow');
				$("#pages").empty().append(data.lespages).hide().fadeIn('slow');
				}
			
			},"json");
	
	}
function modifUser(id){
	afficher_pop('MODIFICATION PRESTATAIRE',"configuration/includes/add_contractuel.inc.php?idModif="+id,'page' );
	
	}
</script>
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
          <th style="width:16%" class="trier" id="type" scope="ASC">Type</th>  
          <th style="width:16%" class="trier" id="s.nom" scope="ASC">Nom / RS</th>
          <th style="width:16%" class="trier" id="s.tel" scope="ASC">Tél.</th>
          <th style="width:16%" class="trier" id="s.iceCode" scope="ASC">ICE</th>
          <th style="width:16%" class="trier" id="s.patente" scope="ASC">Patente</th>
          <th style="width:16%" class="trier" id="s.rcCode" scope="ASC">RC</th>
          <th colspan="2" ></th>
      </tr>
      <tr>
          <td>
			  <select name="Rtype" id="Rtype" style="width: 99%">
				<option value=""></option>
              <option value="Societe">Societe</option>
              <option value="Personne Via Societe">Personne Via Societe</option>
              <option value="Autoentrepreneur">Autoentrepreneur</option>
              <option value="Personne">Personne</option>
              <option value="Artiste lyrique">Artiste lyrique</option>
				</select>
          </td>
          <td>
          <input type="text" id="rnomComplet" form="rechercher" name="rnomComplet"  style="width: 99%">
          </td>
          <td>
          <input type="text" id="rtel" form="rechercher" name="rtel"  style="width: 99%">
          </td>
          <td>
          <input type="text" id="rice" form="rechercher" name="rice"  style="width: 99%">
          </td>
          <td>
          <input type="text" id="rpatente" form="rechercher" name="rpatente"  style="width: 99%">
          </td>
          <td><input type="text" id="rrc" form="rechercher" name="rrc" style="width: 99%"></td>
          <td colspan="2">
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
