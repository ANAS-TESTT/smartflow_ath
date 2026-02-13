<script type="text/javascript" >
$(function(){
$('#ridContractuel').select2(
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
	text:"Voulez vous vraiment supprimer : "+this.alt+"?",
	confirm:function(button){
		$.post("gestion/ajax/demande_visa.ajax.php", 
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
		afficher_pop('AJOUT CONTRAT',"gestion/includes/add_demande.inc.php",'page' );
	});
});
function chercher(page,tri){
	rdemandeur = $("#rdemandeur").val();
	rlisting = $("#rlisting").val();
	rdate = $("#rdate").val();
	rcivilite = $("#rcivilite").val();
	rnom = $("#rnom").val();
	rpasseport = $("#rpasseport").val();
	rnationalite = $("#rnationalite").val();
	rfonction = $("#rfonction").val();
	redition = $("#redition").val();
	rtype = $("#Rtype").val();
	rNotifierASS = $("#rNotifierASS").val();
	rNotifierSG = $("#rNotifierSG").val();
	Rsigner = $("#RsignerSG").val();
		
		loadingTable(11,'Patientez svp ..','images/ajax.loader.gif','#lesdonnees');
		$.post("gestion/ajax/demande_visa_list.ajax.php",
		{page:page,Tri:tri,rdate:rdate,rcivilite:rcivilite,rnom:rnom,rpasseport:rpasseport,rnationalite:rnationalite,
		 rfonction:rfonction,redition:redition,rtype:rtype,rNotifierASS:rNotifierASS,rNotifierSG:rNotifierSG,
        Rsigner:Rsigner,rdemandeur:rdemandeur,rlisting:rlisting},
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
	afficher_pop('MODIFICATION DEMANDE',"gestion/includes/add_demande.inc.php?idModif="+id,'page' );
	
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
          <th style="width:7%" class="trier" id="demandeur" scope="ASC">Demandeur</th> 
          <th style="width:4%" class="trier" id="listing" scope="ASC">Listing</th> 
          <th style="width:8%" class="trier" id="date" scope="ASC">Date</th>  
          <th style="width:8%" class="trier" id="civilite" scope="ASC">Civilité</th>  
          <th style="width:8%" class="trier" id="nom" scope="ASC">Nom</th>
          <th style="width:8%" class="trier" id="passeport" scope="ASC">N° passeport</th>
          <th style="width:8%" class="trier" id="nationalite" scope="ASC">Nationalité</th>
          <th style="width:8%" class="trier" id="fonction" scope="ASC">Fonction</th>
          <th style="width:3%" class="trier" id="edition" scope="ASC">Edition</th>
          <th style="width:8%" class="trier" id="type_demande" scope="ASC">Type</th>
          <th style="width:8%" class="trier" id="dateNotifierAss" scope="ASC" >Notifier Ass</th>
          <th style="width:7%" class="trier" id="dateNotifierSG" scope="ASC" >Notifier DE</th>
          <th style="width:7%" class="trier" id="dateSigner" scope="ASC" >Signer DE</th>
          <th colspan="2"></th>
      </tr>
      <tr>
		  
          <td  >
          <select id="rdemandeur" class="actualiser" name="rdemandeur" style="width: 100%" form="rechercher">
            <option value="">&nbsp;</option>
            <?php

			$res_de=mysql_query("SELECT DISTINCT  CONCAT(u.nom) demandeur,u.id
			FROM utilisateur u JOIN demandevisa v ON u.id=v.idCreate
			ORDER BY demandeur");
			$i=mysql_num_rows($res_de);
			while($remplir=mysql_fetch_object($res_de)){
				?>
			<option value="<?=($remplir->id);?>">
			  <?=($remplir->demandeur);?>
			  </option>
			<?php
					} ?>
          </select>
          </td>
		  <td>
          	<select id="rlisting" class="actualiser" name="rlisting" style="width: 100%" form="rechercher">
				<option value="">&nbsp;</option>
				<option value="Presse">Presse</option>
				<option value="Equipe de films">Equipe de films</option>
				<option value="Ateliers de l'atlas">Ateliers de l'atlas</option>
				<option value="Directeurs de Festivals">Directeurs de Festivals</option>
            
          </select>
          </td>
          <td><input type="date" id="rdate" form="rechercher" name="rdate"  style="width: 100%"></td>
          <td>
          	<select id="rcivilite" class="actualiser" name="rcivilite" style="width: 100%" form="rechercher">
            <option value="">&nbsp;</option>
            <option value="Madame">Madame</option>
            <option value="Monsieur">Monsieur</option>
            
          </select>
          </td>
          <td>
          <input type="text" id="rnom" form="rechercher" name="rnom"  style="width: 100%">
          </td>
          <td  >
			<input type="text" id="rpasseport" form="rechercher" name="rpasseport"  style="width: 100%">
		  </td>
          <td>
          <input type="text" id="rnationalite" form="rechercher" name="rnationalite"  style="width: 100%">
          </td>
          <td>
          <input type="text" id="rfonction" form="rechercher" name="rfonction"  style="width: 100%">
          </td>
          <td  >
          <select id="redition" class="actualiser" name="redition" style="width: 100%" form="rechercher">
            <option value="">&nbsp;</option>
            <?php

			$res_soc=mysql_query("SELECT  edition FROM edition
			WHERE 1 ORDER BY edition");
			$i=mysql_num_rows($res_soc);
			while($remplir=mysql_fetch_object($res_soc)){
				?>
			<option value="<?=($remplir->edition);?>">
			  <?=($remplir->edition);?>
			  </option>
			<?php
					} ?>
          </select>
          </td>
          <td  >
          
          <select id="Rtype" class="actualiser" style="width:100%">
				<option value=""></option>
				<option value="demande de visa" >demande de visa</option>
				<option value="demande de visa à l'arrivée" >demande de visa à l'arrivée</option>
			</select>
          </td>
          <td  >
          <select id="rNotifierASS"  class="actualiser" style="width:100%">
				<option value=""></option>
				<option value="Oui" >Oui</option>
				<option value="Non" >Non</option>
			</select>
          </td>
		  <td>
			<select id="rNotifierSG"  class="actualiser" style="width:100%">
				<option value=""></option>
				<option value="Oui" >Oui</option>
				<option value="Non" >Non</option>
			</select></td>
		  <td>
			<select id="RsignerSG"  class="actualiser" style="width:100%">
				<option value=""></option>
				<option value="Oui" >Oui</option>
				<option value="Non" >Non</option>
			</select></td>
          <td  colspan="2"  >
          <form name="rechercher" id="rechercher" method="post">
          <input src="images/loop.gif" type="image" title="Rechercher" class="btn btn-default">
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
