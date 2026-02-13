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
$("#liste").on("click",".Signer_DE",function(){	
		idModif=$(this).attr('data-id');
		$.confirm({
				title:'Validation Ordre de mission',
				text:"Voulez vous vraiment Valider l'OM?<br>"+
				'<strong style="color:green">Code signature :</strong>  <input type="text" name="UcodeSignatures"/>',
				confirm:function(button){
					messageBox('Patientez SVP...','images/ajax.loader.gif','loading');	
					codeSignature= $("input[name=UcodeSignatures]").val();	
					$.post("gestion/ajax/validation.om.ajax.php", 
						{idValidDe:idModif,codeSignature:codeSignature} , 
						function(data){
					if((data.erreur!=null && data.erreur!='')){
						messageBox(data.erreur,'images/err.png','err');
						return false;
					}	
					else {
						messageBox(data.message,'images/valide.png','information');	
						chercher('1','');
						setTimeout(
						  function() 
						  {
							$("#message").fadeOut('slow');
						  }, 2000);
					}	
		},"json");

		}		//========end confirm

				});

		setTimeout(function(){
			$("input[name=UcodeSignatures]").focus();
		},500)
});	
	
$(document).on('keyup',"[name=UcodeSignatures]",function(e){
				if(e.keyCode==13){
					$(".confirm").click();
				}	
			});
$("#liste").on("click","[name=Supprimer]",function(){
	id=this.id;
	$.confirm({	
	text:"<strong style=\"color:red;\">Attention</strong><br>Voulez vous vraiment supprimer l'OM N° : ["+this.alt+"]?",
	confirm:function(button){
		$.post("gestion/ajax/om.ajax.php", 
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
		afficher_pop('AJOUT OM',"gestion/includes/add_om.inc.php",'page' );
	});
});
function chercher(page,tri){
	rnOM = $("#rnOM").val();
	rdemandeur = $("#rdemandeur").val();
	rproprietaire = $("#rproprietaire").val();
	robjet = $("#robjet").val();
	rville = $("#rville").val();
	rpays = $("#rpays").val();
	rdateDeb = $("#rdateDeb").val();
	rdateFin = $("#rdateFin").val();
	rmoyen = $("#rmoyen").val();
	rtype = $("#rtype").val();
	Rstatut = $("#Rstatut").val();
		loadingTable(11,'Patientez svp ..','images/ajax.loader.gif','#lesdonnees');
		$.post("gestion/ajax/om.list.ajax.php",
		{page:page,Tri:tri,rnOM:rnOM,robjet:robjet,rdemandeur:rdemandeur,rproprietaire:rproprietaire,rville:rville,
		 rpays:rpays,rdateDeb:rdateDeb,rdateFin:rdateFin,rmoyen:rmoyen,Rstatut:Rstatut,rtype:rtype},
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
	afficher_pop('MODIFICATION OM',"gestion/includes/add_om.inc.php?idModif="+id,'page' );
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
          <th style="width:8%" class="trier" id="om" scope="ASC">N&deg; OM</th> 
		  <th style="width:8%" class="trier" id="type" scope="ASC">Type</th>
          <th style="width:10%" class="trier" id="demandeurs" scope="ASC">Demandeur</th>  
          <th style="width:8%" class="trier" id="proprietaire" scope="ASC">Proprietaire</th>  
          <th style="width:8%" class="trier" id="ville" scope="ASC">Ville</th>  
          <th style="width:8%" class="trier" id="pdest" scope="ASC">Dest. / Pays</th>
          <th style="width:6%" class="trier" id="date_du" scope="ASC">Date Deb</th>
          <th style="width:6%" class="trier" id="date_au" scope="DESC">Date Fin</th>
          <th style="width:15%" class="trier" id="objet" scope="ASC">Objet</th>
          <th style="width:10%" class="trier" id="moyen_transport" scope="ASC">Moyen transport</th>
          <th style="width:6%" class="trier" id="dotationT" scope="ASC">Total</th>
          <th style="width:6%" class="trier" id="statut" scope="ASC" >Statut</th>
          <th></th>
      </tr>
      <tr>
          <td>
          	<input type="text" id="rnOM" form="rechercher" name="rnOM"  style="width: 100%">
          </td>
		  <td>
          	<select id="rtype" form="rechercher" name="rtype" class="actualiser" style="width: 100%">
				<option value="">&nbsp;</option>
				<option value="Maroc">Maroc</option>
				<option value="Etranger">Etranger</option>
			</select>	
          </td>
		  <td>
			  <select id="rdemandeur" name="rdemandeur" class="actualiser"  style="width:100%">
				<option value="">&nbsp;</option>
				
			 <?php
				$req_devise='select id,nom from utilisateur ORDER BY nom';
				$sql_devise=mysql_query($req_devise);
				while($rs=mysql_fetch_object($sql_devise)){
					echo '<option value= "'.$rs->id.'"> '.$rs->nom.' </option>';
				}
			  ?>
				</select>
          </td>
		  <td>
          	<input type="text" id="rproprietaire" form="rechercher" name="rproprietaire"  style="width: 100%">
          </td>
		  <td>
          	<input type="text" id="rville" form="rechercher" name="rville"  style="width: 100%">
          </td>
		  <td>
          	<input type="text" id="rpays" form="rechercher" name="rpays"  style="width: 100%">
          </td>
          <td>
			  <input type="date" id="rdateDeb" form="rechercher" name="rdateDeb"  style="width:100%">
		  </td>
		  <td>
			  <input type="date" id="rdateFin" form="rechercher" name="rdateFin"  style="width:100%">
		  </td>
          <td>	  
          	<input type="text" id="robjet" form="rechercher" name="robjet"  style="width:100%">
          </td>
		  <td>	  
			  <select   id="rmoyen" name="rmoyen" class="actualiser" required style="width:100%">
						<option value=""></option>
						 
						<option value="avion">Avion</option>
						<option value="bateau">Bateau</option>
						<option value="train">Train</option>
						<option value="autocar">Autocar</option>
						<option value="TGV">TGV</option>
						<option value="vehicule personnel">Véhicule personnel</option>
						<option value="Covoiturage avec voiture de service ">Covoiturage avec voiture de service </option>
						<option value="Covoiturage voiture personnel">Covoiturage voiture personnel</option>
						<option value="vehicule de service">Véhicule de service</option>
					</select>
          </td>
		  <td></td>
          <td>
          	<select id="Rstatut" class="actualiser" style="width:100%">
				<option value="">&nbsp;</option>
				<option value="Encours" >Encours</option>
				<option value="Valide RP" >Validé par RP</option>
				<option value="Valide RA" >Validé par RA</option>
				<option value="Valide DE" >Validé par DE</option>
				<option value="Retourne" >Retourné</option>
				<option value="Renvoyer" >Renvoyé</option>
			</select>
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
