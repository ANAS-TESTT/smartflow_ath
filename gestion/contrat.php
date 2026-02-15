<script type="text/javascript" >
$(function(){
$('#ridContractuel').select2({scrollAfterSelect:true});	
$('#rutilisateur').select2({scrollAfterSelect:true});	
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
		$.post("gestion/ajax/contrat.ajax.php", 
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
		
$(".envoi").change(function(){
		chercher('1','');
		});
		
$("#ajout").click(function(){
		afficher_pop('AJOUT CONTRAT',"gestion/includes/add_contrat.inc.php",'page' );
	});
});
function chercher(page,tri){
	rutilisateur = $("#rutilisateur").val();
	ridContractuel = $("#ridContractuel").val();
	ridType = $("#ridType").val();
	rmission = $("#rmission").val();
	rtypeHonoraire = $("#rtypeHonoraire").val();
	rmontantBrut = $("#rmontantBrut").val();
	rmontantNet = $("#rmontantNet").val();
	rdebut = $("#rdebut").val();
	rfin = $("#rfin").val();
	Rsigner = $("#Rsigner").val();
	RsignerTR = $("#RsignerTR").val();
	redition = $("#redition").val();
		
		loadingTable(11,'Patientez svp ..','images/ajax.loader.gif','#lesdonnees');
		$.post("gestion/ajax/contrat_list.ajax.php",
		{page:page,Tri:tri,rutilisateur:rutilisateur,ridContractuel:ridContractuel,rmission:rmission,
		 ridType:ridType,rdebut:rdebut,rfin:rfin,rtypeHonoraire:rtypeHonoraire,rmontantBrut:rmontantBrut,
		 rmontantNet:rmontantNet,Rsigner:Rsigner,redition:redition,
        RsignerTR:RsignerTR},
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
				$("#nbreEnr").empty().append(data.nbreEnre+' enregistrement(s) ').hide().fadeIn('slow');
				$("#lesdonnees").empty().append(data.lignes).hide().fadeIn('slow');
				$("#pages").empty().append(data.lespages).hide().fadeIn('slow');
				}
			
			},"json");
	
	}
function modifUser(id){
	afficher_pop('MODIFICATION CONTRAT',"gestion/includes/add_contrat.inc.php?idModif="+id,'page' );
	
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
  <div id="annulerfloat"></div>
   <table width="100%" id="liste" cellspacing="0">
      <tr>
          <th style="width:8%" class="trier" id="utilisateur" scope="ASC">Utilisateur</th>  
          <th style="width:10%" class="trier" id="idContractuel" scope="ASC">prestataire</th>  
          <th style="width:10%" class="trier" id="typeContrat" scope="ASC">Type</th>  
          <th style="width:12%" class="trier" id="mission" scope="ASC">Mission</th>
          <th style="width:8%" class="trier" id="typeHonoraire" scope="ASC">Honoraire</th>
          <th style="width:8%" class="trier" id="montantBrut" scope="ASC">Montant Brut</th>
          <th style="width:8%" class="trier" id="montantNet" scope="ASC">Montant Net</th>
          <th style="width:7%" class="trier" id="debut_contrat" scope="ASC">Début</th>
          <th style="width:7%" class="trier" id="fin_contrat" scope="ASC">Fin</th>
          <th style="width:4%" class="trier" id="edition" scope="ASC">Edition</th>
          <th style="width:14%" class="trier" id="dateSigner" scope="ASC" >Signée DE</th>
          <!--<th style="width:7%" class="trier" id="dateSignerTR" scope="ASC" >Signée TG</th>-->
          <th colspan="2"></th>
      </tr>
      <tr>
		  <td><select id="rutilisateur" name="rutilisateur" class="envoi" style="width:100%">
                <option value="">&nbsp;</option>
                <?php
				$res_soc=mysql_query("SELECT idSoc FROM societe_utilisateur 
				WHERE idUser='".$_SESSION['util_gda_idUser']."'");
				$i=mysql_num_rows($res_soc);
				$lessociete='';
				$j=0;
				while($ret=mysql_fetch_object($res_soc)){
					$j++;
					$lessociete.=$ret->idSoc;
					if($j<$i) $lessociete.=',';
					}
				if($lessociete!=''){
					if($Rste!='')
					$filtre_soc="  bl.idSociete IN(".$Rste.")";
					else
					$filtre_soc="  bl.idSociete IN(".$lessociete.")";
					}
				else
				{   
					$filtre_soc="  bl.idSociete = '".$_SESSION['util_gda_idSociete']."'";
					}
				$query_remplir=mysql_query("SELECT DISTINCT c.*
									FROM utilisateur c JOIN bl_ent bl ON bl.idCreate=c.id
									WHERE $filtre_soc
									ORDER BY c.nom
									");
					while($remplir=mysql_fetch_object($query_remplir)){
				?>
                	<option value="<?=$remplir->id;?>" ><?=$remplir->nom;?></option>
				<?php
					}
				?>
                </select></td>
          <td>
          	<select id="ridContractuel" class="envoi" name="ridContractuel" style="width: 100%" form="rechercher">
            <option value="">&nbsp;</option>
            <?php

			$res_soc=mysql_query("SELECT * FROM contractuel
			WHERE 1");
			$i=mysql_num_rows($res_soc);
			while($remplir=mysql_fetch_object($res_soc)){
				?>
			<option value="<?=($remplir->id);?>">
			  <?=($remplir->nom);?>
			  </option>
			<?php
					} ?>
          </select>
          </td>
          <td>
          	<select id="ridType" name="ridType" class="envoi" style="width: 100%" form="rechercher">
            <option value="">&nbsp;</option>
            <?php

			$res_soc=mysql_query("SELECT * FROM type_contrat
			WHERE 1 ORDER BY nomContrat");
			$i=mysql_num_rows($res_soc);
			while($remplir=mysql_fetch_object($res_soc)){
				?>
			<option value="<?=($remplir->id);?>">
			  <?=($remplir->nomContrat);?>
			  </option>
			<?php
					} ?>
          </select>
          </td>
          <td>
          <input type="text" id="rmission" form="rechercher" name="rmission"  style="width: 100%">
          </td>
          <td  >
			<select  id="rtypeHonoraire" form="rechercher" class="envoi" name="rtypeHonoraire"  style="width: 100%">
					<option value=""></option>
					<option value="forfaitaire">forfaitaire</option>
					<option value="journalier" >journalier</option>
					<option value="mensuel" >mensuel</option>
				</select>
		  </td>
          <td>
          <input type="text" id="rmontantBrut" form="rechercher" name="rmontantBrut"  style="width: 100%">
          </td>
          <td>
          <input type="text" id="rmontantNet" form="rechercher" name="rmontantNet"  style="width: 100%">
          </td>
          <td  ><input type="date" id="rdebut" form="rechercher" name="rdebut"  style="width: 100%"></td>
          <td  ><input type="date" id="rfin" form="rechercher" name="rfin"  style="width: 100%"></td>
          <td  >
          <input type="number" id="redition" name="redition" style="width: 100%" form="rechercher">
           
          </td>
		  <td>
			<select id="Rsigner" class="envoi" style="width:100%">
				<option value=""></option>
				<option value="Oui" >Oui</option>
				<option value="Non" selected>Non</option>
			</select></td>
		  <!--<td>
			<select id="RsignerTR" class="envoi" style="width:100%">
				<option value=""></option>
				<option value="Oui" >Oui</option>
				<option value="Non" >Non</option>
			</select></td>-->
          <td  colspan="2"  >
          <form name="rechercher" id="rechercher" method="post">
          <input src="images/loop.gif" type="image" title="Rechercher"  class="btn btn-default">
          </form>
          </td>
      </tr>
      
      <tbody id="lesdonnees">
     	<tr>
     		<td colspan="12" style="text-align:center;">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun enregistrement à afficher
            </td>
     	</tr>
        </tbody>
        
        <tfoot>
       <tr>
          <td colspan="12"  style="text-align:center;border-top:1px dotted #000;padding-left:50px;padding-right:50px;">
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
