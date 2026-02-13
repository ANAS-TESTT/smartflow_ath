<?php
include('../includes/config.var.php');
include('../includes/session.inc.php');
include('../includes/config.inc.php');
//==============Permission sur la page
require_once('../includes/permission.class.inc.php');
require_once('../includes/permission.inc.php');
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>:: ::|| SmartFlow : BC || :: :: </title>
<link rel="shortcut icon" href="<?=URL_APP;?>images/favicon.png" type="image/ico" />
</head>
<body>
<div id="conteneur">
<div id="header">
<?php
include('../includes/head.inc.php');
?>
<script type="text/javascript">
$(function(){
	chercher('1','');
	
	$('select').select2(
	{scrollAfterSelect:true});	
	$("#search").submit(function(){
		chercher('1','');
		return false;
		});
	
$("#exporter").click(function(){
				val=les_id();
				if(val==null) {
					messageBox('Merci de sélectionner les BC à exporter!','../images/err.png','err');
					return false;
				}
		$.confirm({
				text:"Envoyer les BC sélectionnées vers sage?",
				title:"Commettre BC",
				confirm:function(button){
				messageBox('Patientez SVP...','../images/ajax.loader.gif','loading');
				//document.location.href="ajax/cmde.sage.ajax.php?les_id="+val;
				$.post("ajax/cmde.sage.ajax.php", 
				{les_id:val},
				function(data){
					if(data.erreur!=null && data.erreur!='')
					{
						messageBox(data.erreur,'../images/err.png','err');
					}	
					else {
						messageBox(data.message,'../images/valide.png','information');
					}
					setTimeout(function(){
						chercher('1','');
						$("#message").fadeOut('slow');},7000);
				},"json");	
				//messageBox('Envoi terminé!','../images/valide.png','information');
					
			}
		});

	});	
	
//	pour le changement de l input checked 
$("#liste").on('change','input[name=chk]',function(e){
	//alert("check all !");
	chk=this.checked;
	if(chk==true) $(this).parent().find('img.check_coch').attr('src','../images/accrv.png');
	else $(this).parent().find('img.check_coch').attr('src','../images/accrnv.png');
	
		});		

$("#liste").on('change','input[name=checkall]',function(e){
	//alert("check all !");
	chk=this.checked;
	if(chk==true){
		 $(this).parent().find('img.checkall').attr('src','../images/accrv.png');
		 $(this).parent().find('img.checkall').attr('title','Décocher toutes');
		$('input[name=chk]').each(function() { //loop through each checkbox
					this.checked = true;  //select all checkboxes with class "checkbox1"   
					 $(this).parent().find('img.check_coch').attr('src','../images/accrv.png');           
				});
	}
	else {
		$(this).parent().find('img.checkall').attr('src','../images/accrnv.png');
		 $(this).parent().find('img.checkall').attr('title','Cocher toutes');
		 $('input[name=chk]').each(function() { //loop through each checkbox
					this.checked = false;  //select all checkboxes with class "checkbox1" 
					$(this).parent().find('img.check_coch').attr('src','../images/accrnv.png');              
				});

	}
		});	
// les ids
$(".envoi").change(function(){
	chercher('1','');
	});
	
$("#ajout").click(function(){
		$.confirm({
				text:"Mettre à jour Les fichiers de base?",
				title:"Confirmer MAJ",
				confirm:function(button){
			messageBox('Patientez SVP...','../images/ajax.loader.gif','loading');
		$.post("ajax/maj_tiers.ajax.php", 
		{},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				messageBox(data.erreur,'../images/err.png','err');
			}	
			else {
				messageBox(data.message,'../images/valide.png','information');
			}
			setTimeout(function(){$("#message").fadeOut('slow');},7000);
		},"json");
		
}	
	});
	});

});

function chercher(page,tri){
		var dtRegex = new RegExp(/\b\d{1,2}[\/]\d{1,2}[\/]\d{4}\b/);
		rnBC=$("#rnBC").val();
		rdateBC=$("#rdateBC").val();
		rfrs=$("#rfrs").val();
		Renvoyer=$("#Renvoyer").val();
		robjet=$("#Robjet").val();
		rutilisateur=$("#rutilisateur").val();
		rdated=$("#rdated").val();
		rdatef=$("#rdatef").val();
		Rste=$("#Rste").val();
		loadingTable(10,'Patientez svp ..','../images/ajax.loader.gif','#lesdonnees');
		$.post("ajax/bc_signe.list.ajax.php",
		{nbreResultats:20,page:page,Tri:tri,rdated:rdated,rdatef:rdatef,rnBC:rnBC,rdateBC:rdateBC,
		 rfrs:rfrs,rutilisateur:rutilisateur,robjet:robjet,Rste:Rste,Renvoyer:Renvoyer},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				messageBox(data.erreur,'../images/err.png','err');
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
function modifBL(id){
	//afficher_pop('MODIFICATION DA',"includes/add_da_achat.inc.php?idModif="+id,'page');

	}

function les_id(){
	
		len=$('[name=chk]').length;
		//==========Nombre de ligne avec case
		if(len>0){
			//===========Nombre des check coché
			nbr_chk=$('input[name=chk]:checked').length;
			
			if(nbr_chk>0){
				i=0;les='';
				$('input[name=chk]:checked').each(function() {
					i++;
                    les+=$(this).val();
					if(i<nbr_chk){ //==== séparation des valeurs par des virgules
							les+=',';
							}
                });
				return les;
				
			}else return null;
			
			}
			else return null;
		
}

</script>
<script type="text/javascript" src="../styles/js/paginnation.js?<?=date('His')?>"></script>
</div>
<?php
include_once('../includes/entete.php');
?>
<div id="message" style="position:absolute;top:10px;left:42%;">
</div>
<div id="corp">
<div id="annulerfloat"> </div>
<div id="letitre" style="text-align: center">
        <div id="title">
            <?=titrePage($_GET['no']);?> [ <span id="nbreEnr"> </span> ]
        </div> 
	 <select name="Rste" id="Rste" style="width:130px" class="envoi">
                <option value="">Société</option>
                <?php
					$query_dne=mysql_query("SELECT s.*
									FROM societe s JOIN societe_utilisateur su ON s.id=su.idSoc
									WHERE su.idUser='".$_SESSION['util_gda_idUser']."'");
					while($dne=mysql_fetch_object($query_dne)){
				?>
                	<option value="<?=$dne->id;?>"><?=$dne->RS;?></option>
				<?php
					}
				?>
                </select>
   Date début : 
   <input type="date" form="search" id="rdated" name="rdated" value="" style="width:120px">
    Date Fin :
   <input type="date" id="rdatef" name="rdatedf" form="search" value="" style="width:120px">
   <input type="image" name="env" src="../images/loop.gif" id="env" class="btn btn-default" form="search"  value="Rechercher">
     
        <div id="ajout" class="button adroite">
            <img src="../images/maj.gif" align="absmiddle" style="margin-right:5px"> MAJ Fichiers de base
        </div>
        <div id="exporter" class="button adroite">
            <img src="../images/export.png" align="absmiddle" style="margin-right:5px"> Vers sage 
        </div>
</div>

<form name="search" id="search" method="post">
   <table width="100%"  id="liste" cellspacing="0">
      <tr>
          <th style="width:10%" class="trier" id="nbc" scope="ASC">N° BC</th>
          <th style="width:10%" class="trier" id="date" scope="ASC">Date BC</th>
          <th style="width:10%" class="trier" id="user" scope="ASC">Demandeur</th>
          <th style="width:15%" class="trier" id="frs" scope="ASC">Fournisseur</th>
          <th style="width:15%" class="trier" id="objet" scope="ASC">Objet</th>
          <th style="width:10%" class="trier" id="devise" scope="ASC">Devise</th>
          <th style="width:10%" class="trier" id="totalBC" scope="DESC">Total TTC</th>
          <th style="width:20%" class="trier" id="observationSG" scope="ASC">observation DE</th>
          <th style="width:5%" class="trier" id="envoyer" scope="ASC">Envoyé</th>
          <th style="text-align:right" >
          <input type="checkbox" name="checkall" id="checkall"  style="display:none" >
          <label for="checkall"><img src="../images/accrnv.png" class="checkall"  title="cocher toutes"></label>
          </th>
      </tr>
      <tr>
          <td><input type="text" id="rnBC" name="rnBC" style="width:100%"></td>
          <td><input type="date" id="rdateBC" name="rdateBC" style="width:100%"></td>
          <td>
          <select id="rutilisateur" name="rutilisateur" class="envoi" style="width:100%">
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
                </select>
          </td>
          <td >
			  <select id="rfrs" name="rfrs" class="envoi" style="width:100%">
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
          <td>          
          <input type="text" id="Robjet" class="inputw"/>
          </td>
          <td colspan="3"></td>
		  <td>
		  <select id="Renvoyer"  name="Renvoyer" class="envoi" style="width:100%">
			  <option value=""></option>
			  <option value="Oui">Oui</option>
			  <option value="Non">Non</option>
			  </select>
		  </td>
          <td width="40" style="text-align: right"><input src="../images/loop.gif" type="image" title="Rechercher" class="btn btn-default"></td>
      </tr>
      <tbody id="lesdonnees">
     	<tr>
     		<td colspan="12" style="text-align:center;">
            	<img src="../images/grid.task.gif" align="absmiddle" style="cursor:"> Liste vide
            </td>
     	</tr>
        </tbody>
        <tfoot>
       <tr>
          <td colspan="12"  style="text-align:center;border-top:1px dotted #000;padding-left:50px;padding-right:50px;">
                <img src="../images/buttons/premier.png" id="premier" title="premier"  name="pg" align="absmiddle" class="pg"/>
                <img src="../images/buttons/precedent.png" id="precedent" title="precedent"  name="pg" align="absmiddle" class="pg"/>
                <select name="pges" id="pages" style="border:1px #09C solid;width:45px"> 
                 </select>
                <img src="../images/buttons/suivant.png" id="suivant" title="suivant"  name="pg" align="absmiddle" class="pg" />
                <img src="../images/buttons/dernier.png" id="dernier" title="dernier"  name="pg" align="absmiddle" class="pg" />
			</td>
        </tr>
    </tfoot>
      </table>
      </form>
</div>
</div>
</body>
</html>