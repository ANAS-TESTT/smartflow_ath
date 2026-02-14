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
	text:"<strong style=\"color:red;\">Attention</strong><br>Voulez vous vraiment supprimer l'OP N° : ["+this.alt+"]?",
	confirm:function(button){
		$.post("gestion/ajax/op.ajax.php", 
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
		afficher_pop('AJOUT OP',"gestion/includes/add_op.inc.php",'page' );
	});
});
function chercher(page,tri){
	rnOP = $("#rnOP").val();
	rdate = $("#rdate").val();
	robjet = $("#robjet").val();
	rfrs = $("#rfrs").val();
	rdevise = $("#rdevise").val();
	rmontant = $("#rmontant").val();
	rsupport = $("#rsupport").val();
	rfactures = $("#rfactures").val();
	Rstatut = $("#Rstatut").val();
		
		loadingTable(11,'Patientez svp ..','images/ajax.loader.gif','#lesdonnees');
		$.post("gestion/ajax/op.list.ajax.php",
		{page:page,Tri:tri,rdate:rdate,rnOP:rnOP,robjet:robjet,rfrs:rfrs,rmontant:rmontant,
		 rdevise:rdevise,rsupport:rsupport,rfactures:rfactures,Rstatut:Rstatut},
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
	afficher_pop('MODIFICATION OP',"gestion/includes/add_op.inc.php?idModif="+id,'page' );
	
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
          <th style="width:8%" class="trier" id="id" scope="ASC">N&deg; OP</th> 
          <th style="width:8%" class="trier" id="date" scope="ASC">Date</th>  
          <th style="width:12%" class="trier" id="objet" scope="ASC">Objet</th>  
          <th style="width:14%" class="trier" id="frs" scope="ASC">Fournisseur</th>
          <th style="width:8%" class="trier" id="idDevise" scope="ASC">Devise</th>
          <th style="width:12%" class="trier" id="montant" scope="DESC">Montant</th>
          <th style="width:8%" class="trier" id="supportEngagement" scope="ASC">Support</th>
          <th style="width:20%" class="trier" id="factures" scope="ASC">Factures</th>
          <th style="width:6%" class="trier" id="statut" scope="ASC" >Statut</th>
          <th colspan="2"></th>
      </tr>
      <tr>
		  
          <td  >
          <input type="text" id="rnOP" form="rechercher" name="rnOP"  style="width: 100%">
          </td>
          <td><input type="date" id="rdate" form="rechercher" name="rdate"  style="width:100%"></td>
          <td>
          	<input type="text" id="robjet" form="rechercher" name="robjet"  style="width:100%">
          </td>
          <td>
          <select id="rfrs" name="rfrs" form="rechercher"  class="inputw actualiser">
            <option value="">&nbsp;</option>
            <?php

			$res_soc=mysql_query("SELECT * FROM fournisseur ORDER BY NomFrs");
			$i=mysql_num_rows($res_soc);
			while($remplir=mysql_fetch_object($res_soc)){
				?>
			<option value="<?=($remplir->codeFrs);?>" >
			  <?=($remplir->NomFrs);?>
			  </option>
			<?php
					} ?>
          </select>
          </td>
          <td  >
			<select id="rdevise" name="rdevise" form="rechercher" class="inputw actualiser">
				<option value="">&nbsp;</option>
				  <?php
					$req_devise='select * from devise';
					$sql_devise=mysql_query($req_devise);
					while($rs=mysql_fetch_object($sql_devise)){
						echo '<option value= "'.$rs->sigle.'" '.$sel.' > '.$rs->sigle.' </option>';
					}
				  ?>
			  </select>
		  </td>
          <td>
          <input type="number" step="any" id="rmontant" form="rechercher" name="rmontant"  style="width: 100%">
          </td>
          <td>
          <input type="text" id="rsupport" form="rechercher" name="rsupport"  style="width: 100%">
          </td>
          <td  >
          <input type="text" id="rfactures" form="rechercher" name="rfactures"  style="width: 100%">
          </td>
          <td  >
          
          <select id="Rstatut" class="actualiser" style="width:100%">
				<option value="">&nbsp;</option>
				<option value="encours" >Encours</option>
				<option value="signerVP" >Signé par VP</option>
				<option value="signerTG" >Signé par TG</option>
			</select>
          </td>
          <td  colspan="2"  >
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
