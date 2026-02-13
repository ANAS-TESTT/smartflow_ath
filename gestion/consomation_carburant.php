<script type="text/javascript" >
$(function(){

	$('select').select2(
	{scrollAfterSelect:true});		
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
	text:"<strong style=\"color:red;\">Attention</strong><br>Voulez vous vraiment supprimer la ligne ?",
	confirm:function(button){
		$.post("gestion/ajax/consomation_carburant.ajax.php", 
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
		
$('select.actualiser').change(function(){
		chercher('1','');
		});
		
$("#ajout").click(function(){
		afficher_pop('AJOUT OM',"gestion/includes/consomation_carburant.inc.php",'page' );
	});
});
function chercher(page,tri){
	Rom = $("#Rom").val();
	Rdate = $("#Rdate").val();
	Rconducteur = $("#Rconducteur").val();
	Rvehicule = $("#Rvehicule").val();
	Rmotif = $("#Rmotif").val();
	Rdestination = $("#Rdestination").val();
	Rremarque = $("#Rremarque").val();
		loadingTable(11,'Patientez svp ..','images/ajax.loader.gif','#lesdonnees');
		$.post("gestion/ajax/consomation_carburant.list.ajax.php",
		{page:page,Tri:tri,Rom:Rom,Rdate:Rdate,Rconducteur:Rconducteur,Rvehicule:Rvehicule,
		 Rmotif:Rmotif,Rdestination:Rdestination,Rremarque:Rremarque},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				messageBox(data.erreur,'images/err.png','err');
				}
			else{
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
	afficher_pop('MODIFICATION OM',"gestion/includes/consomation_carburant.inc.php?idModif="+id,'page' );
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
          <th style="width:10%" class="trier" id="numOrdreMission" scope="ASC">N&deg; OM</th> 
          <th style="width:10%" class="trier" id="dateDemande" scope="ASC">Date</th>  
          <th style="width:10%" class="trier" id="idConducteur" scope="ASC">Conducteur</th>  
          <th style="width:10%" class="trier" id="vehicule" scope="ASC">Vehicule</th>
          <th style="width:10%" class="trier" id="motif" scope="ASC">Motif</th>
          <th style="width:10%" class="trier" id="destination" scope="DESC">Destination</th>
          <th style="width:10%" class="trier" id="kmDepart" scope="ASC">Km Dep</th>
          <th style="width:10%" class="trier" id="kmFin" scope="ASC">Km Fin</th>
          <th style="width:10%" class="trier" id="kmParcourus" scope="ASC">Km parcourus</th>
          <th style="width:10%" class="trier" id="remarque" scope="ASC" >Remarque</th>
          <th></th>
      </tr>
      <tr>
          <td>
          	<input type="text" id="Rom" form="rechercher" name="RnOM"  style="width: 100%">
          </td>
		  <td>
          	<input type="date" id="Rdate" form="rechercher" name="Rdate"  style="width: 100%">
          </td>
		  <td>
          	<input type="text" id="Rconducteur" form="rechercher" name="Rconducteur"  style="width: 100%">
          </td>
		  <td>
          	<input type="text" id="Rvehicule" form="rechercher" name="Rvehicule"  style="width: 100%">
          </td>
          <td>
			  <input type="text" id="Rmotif" form="rechercher" name="Rmotif"  style="width:100%">
		  </td>
		  <td>
			  <input type="text" id="Rdestination" form="rechercher" name="Rdestination"  style="width:100%">
		  </td>
          <td>	  
          </td>
		  <td>	  
          </td>
          <td>
          </td>
          <td>
          	<input type="text" id="Rremarque" form="rechercher" name="Rremarque"  style="width:100%">
          </td>
          <td>
          <form name="rechercher" id="rechercher" method="post">
          	<input src="images/loop.gif" type="image" title="Rechercher"  class="btn btn-default">
          </form>
          </td>
      </tr>
      
      <tbody id="lesdonnees">
     	<tr>
     		<td colspan="16" style="text-align:center;">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun enregistrement à afficher
            </td>
     	</tr>
        </tbody>
        
        <tfoot>
       <tr>
          <td colspan="16"  style="text-align:center;border-top:1px dotted #000;padding-left:50px;padding-right:50px;">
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
