<script type="text/javascript" >
$(function(){

$("#liste").on('click',"[name=Modifier]",function(){
		cl=this.id;
		modifUser(cl);			
	});
$("#liste").on('click',"img[name=Supprimer]",function(){
		id=this.id;

		$.confirm({
			text:'<strong style="color:red;">Attention</strong><br>Voulez vous vraiment supprimer : '+this.alt+'?',
			confirm:function(button){
		$.post("configuration/ajax/vehicule.ajax.php", 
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
	afficher_pop('MODIFICATION VEHICULE',"configuration/includes/add_vehicule.inc.php",'page' );
	});


});
function chercher(page,tri){
		Rnom=$("#Rnom").val();
		Rimmatricule=$("#Rimmatricule").val();
		RcartCarburant=$("#RcartCarburant").val();
		Rdate=$("#Rdate").val();
		loadingTable(5,'Patientez svp ..','images/ajax.loader.gif','#lesdonnees');
		$.post("configuration/ajax/vehicule.list.ajax.php",
		{page:page,Tri:tri,Rnom:Rnom,Rimmatricule:Rimmatricule,RcartCarburant:RcartCarburant,Rdate:Rdate},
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
	afficher_pop('MODIFICATION VEHICULE',"configuration/includes/add_vehicule.inc.php?idModif="+id,'page' );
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
          <th width="20%" class="trier" id="nom_vehicule" scope="ASC">Nom vehicule</th>
          <th width="20%" class="trier" id="immatricule" scope="ASC">Immatricule</th>
          <th width="20%" class="trier" id="cartCarburant" scope="ASC">Carte Carburant</th>
          <th width="20%" class="trier" id="date_mise_circulation" scope="ASC">Date mise en circulation</th>
          <th width="10%" colspan="2" ></th>
      </tr>
      <tr>
          <td width="20%"><input type="text" id="Rnom" form="rechercher" name="Rnom" width="98%"></td>
          <td width="20%"><input type="text" id="Rimmatricule" form="rechercher" name="Rimmatricule" width="98%"></td>
          <td width="20%"><input type="text" id="RcartCarburant" form="rechercher" name="RcartCarburant" width="98%"></td>
          <td width="20%"><input type="date" id="Rdate" form="rechercher" name="Rdate" width="98%"></td>
          <td  colspan="2">
          <form name="rechercher" id="rechercher" method="post">
          <input src="images/loop.gif" type="image" title="Rechercher" class="btn btn-default">
          </form>
          </td>
      </tr>
      <tbody id="lesdonnees">
     	<tr>
     		<td colspan="6" style="text-align:center;">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun enregistrement à afficher
            </td>
     	</tr>
        </tbody>
        <tfoot>
       <tr>
          <td colspan="6"  style="text-align:center;border-top:1px dotted #000;padding-left:50px;padding-right:50px;">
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
