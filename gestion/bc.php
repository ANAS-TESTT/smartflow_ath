<?php
include('../includes/session.inc.php');
include('../includes/config.var.php');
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
<script type="text/javascript" src="../styles/js/jquery-2.1.3.min.js"></script>
<script type="text/javascript" src="../styles/js/jquery-ui.js"></script>
<link href="../styles/select/css/select2.min.css" rel="stylesheet" />
<script src="../styles/select/js/select2.min.js"></script>
	<link rel="stylesheet" href="../styles/css/bootstrap.min.css" type="text/css"/>
<script type="text/javascript" src="../styles/js/bootstrap.min.js"></script>
<script type="text/javascript" src="../styles/js/jquery.confirm.js"></script>
<script type="text/javascript" src="../styles/js/gererlapage.js"></script>
<script type="text/javascript" src="../styles/js/paginnation.js"></script>
<script type="text/javascript">
$(function(){
	chercher('1','');
	$('select').select2(
	{scrollAfterSelect:true});	
		
	$("#search").submit(function(){
		chercher('1','');
		return false;
		});
	$(document).on('keyup',"[name=UcodeSignatures]",function(e){
				if(e.keyCode==13){
					$(".confirm").click();
				}	
			});
$("#liste").on('click','.Signer_DE',function(e){
		ids=this.id;
		nDA=$(this).attr('data-da');
		statut=$(this).attr('data-statut');
		msg="Confirmer vous la signature des DA N° ["+nDA+"] ?<br>"+
		'<strong style="color:green">Code signature :</strong>  <input type="text" name="UcodeSignatures"/>';
		$.confirm({
		title:'Validation DA',
		text:msg,
		confirm:function(button){
				codeSignature= $("input[name=UcodeSignatures]").val();
				messageBox('Patientez SVP...','../images/ajax.loader.gif','loading');	
				$.post("ajax/validation.bc.ajax.php", 
				{idModif : ids,validation:statut,codeSignature:codeSignature} , 
				function(data){
				if((data.erreur!=null && data.erreur!='')){
					messageBox(data.erreur,'../images/err.png','err');
				}	
				else {
					messageBox(data.message,'../images/valide.png','information');	
					$("input[name=ValiderDAV]").css('display','none');
					$('#box-background').stop().fadeOut('medium');
					chercher('1','');
				}	
				},"json");

			}
		});
		setTimeout(function(){
			$("input[name=UcodeSignatures]").focus();
		},500)

		
	});
$("#exporterAll").click(function(){
    
		$.confirm({
				text:"Exporter la recherche vers XLS?",
				title:"Confirmation",
				confirm:function(button){
                    
                    rnBC=$("#rnBC").val();
                    rdateBC=$("#rdateBC").val();
                    rfrs=$("#rfrs").val();
                    robjet=$("#robjet").val();
                    Rsigner=$("#Rsigner").val();
                    RsignerTG=$("#RsignerTG").val();
                    rtotal_ttc=$("#rtotal_ttc").val();
                    rdated=$("#rdated").val();
                    rdatef=$("#rdatef").val();
                    Rste=$("#Rste").val();
                    attrs="rnBC="+rnBC+"&rdateBC="+rdateBC+"&rfrs="+rfrs+"&robjet="+robjet+"&Rsigner="+Rsigner+
                        "&RsignerTG="+Rste+"&rtotal_ttc="+rtotal_ttc+"&rdated="+rdated+"&rdatef="+rdatef+"&Rste="+Rste;
                    document.location.href="xls/export.xls.php?file=bc.all&"+attrs;
	}
        });
});
$("#exporter").click(function(){
    
		$.confirm({
				text:"Exporter la recherche vers XLS?",
				title:"Confirmer MAJ",
				confirm:function(button){
                    
                    rnBC=$("#rnBC").val();
                    rdateBC=$("#rdateBC").val();
                    rfrs=$("#rfrs").val();
                    robjet=$("#robjet").val();
                    Rsigner=$("#Rsigner").val();
                    RsignerTG=$("#RsignerTG").val();
                    rtotal_ttc=$("#rtotal_ttc").val();
                    rdated=$("#rdated").val();
                    rdatef=$("#rdatef").val();
                    Rste=$("#Rste").val();
                    RchoixDate=$("#RchoixDate").val();
                    attrs="rnBC="+rnBC+"&rdateBC="+rdateBC+"&rfrs="+rfrs+"&robjet="+robjet+"&Rsigner="+Rsigner+
                        "&RsignerTG="+Rste+"&rtotal_ttc="+rtotal_ttc+"&rdated="+rdated+"&rdatef="+rdatef+
						"&Rste="+Rste+"&RchoixDate="+RchoixDate;
                    document.location.href="xls/export.xls.php?file=bc&"+attrs;
	}
        });
});

	$("#lesdonnees").on('click',"[name=Terminer]",function(){
		id=this.id;
		alt=this.alt;				
		$.confirm({
				text:'<strong style="color:green;">Marquer document comme terminé</strong><br>Confirmez vous pour Doc N° : '+alt+' ?',
				title:"Confirmation",
				confirm:function(button){
					$.post("ajax/bc.ajax.php", 
					{idTerminer:id},
					function(data){
						if(data.erreur!=null && data.erreur!="" ){
							messageBox(data.erreur,'../images/err.png','err');
						}	
						else {
							messageBox(data.message,'../images/valide.png','information');
							page=$("#pages").val();
							chercher(page,'');
						}
					},"json");
				}
			});
	});    
$("#ajout").click(function(){
		
		$.confirm({
				text:"Mettre à jour Les commandes?",
				title:"Confirmer MAJ",
				confirm:function(button){
			messageBox('Patientez SVP...','../images/ajax.loader.gif','loading');
		$.post("ajax/maj_bc.ajax.php", 
		{option:'BC'},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				messageBox(data.erreur,'../images/err.png','err');
			}	
			else {
				messageBox(data.message,'../images/valide.png','information');
				chercher('1','');
			}
			setTimeout(function(){$("#message").fadeOut('slow');},7000);
		},"json");
		
}	
	});
	});
$(".envoi").change(function(){
	chercher('1','');
	});
$("#lesdonnees").on('click',"[name=Show]",function(){
	modifBL(this.id);
	});
		
});
function chercher(page,tri){
		var dtRegex = new RegExp(/\b\d{1,2}[\/]\d{1,2}[\/]\d{4}\b/);
		rnBC=$("#rnBC").val();
		rdateBC=$("#rdateBC").val();
		rfrs=$("#rfrs").val();
		robjet=$("#robjet").val();
		RsignerTG=$("#RsignerTG").val();
		RsignerDE=$("#RsignerDE").val();
		rtotal_ttc=$("#rtotal_ttc").val();
		rdated=$("#rdated").val();
		rdatef=$("#rdatef").val();
		rTypeAchat=$("#rTypeAchat").val();
		rutilisateur=$("#rutilisateur").val();
		rTermine=$("#rTermine").val();
		RchoixDate=$("#RchoixDate").val();
		loadingTable(10,'Patientez svp ..','../images/ajax.loader.gif','#lesdonnees');
		$.post("ajax/bc_list.ajax.php",
		{nbreResultats:20,page:page,Tri:tri,rdated:rdated,rdatef:rdatef,rnBC:rnBC,rdateBC:rdateBC,
		 rfrs:rfrs,rtotal_ttc:rtotal_ttc,RsignerDE:RsignerDE,RsignerTG:RsignerTG,robjet:robjet,
		rTypeAchat:rTypeAchat,rutilisateur:rutilisateur,rTermine:rTermine,RchoixDate:RchoixDate},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				$("#message").attr('class','err');
				$("#message").empty().append('<img src="../images/err.png" align="absmiddle" > '+data.erreur).hide().fadeTo(700,1);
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
function modifBL(id){	
	afficher_pop('BON DE COMMANDE',"includes/bc.inc.php?idModif="+id,'page' );
	}
</script>
<link href="../styles/select/css/select2.min.css" rel="stylesheet" />
<script src="../styles/select/js/select2.min.js"></script>
</head>
<body>
<div id="conteneur">
<div id="header">
<?php
include('../includes/head.inc.php');
?>
</div>
<?php
include_once('../includes/entete.php');
?>
	
<!-------------------- POP UP------------------->
<div id='box-background'>
<div id='box-display'>
<div id="box-titre">
<span id="titre-box">
</span>
<div id='box-button-close'>
<img src="<?=URL_APP?>images/fermer.png">
</div></div>
<div id="pop-contenu">
</div>
</div>
</div>
<!---------------------------------------------->
	
<div id="corp">
<div id="letitre">
        <div id="title">
            <?=titrePage($_GET['no']);?> [ <span id="nbreEnr"> </span> ]
        </div>
		
        <div id="exporter" class="button adroite" style="display: none">
            <img src="<?=URL_APP;?>images/xls.png" align="absmiddle" style="margin-right:5px"> Exporter 

        </div>
		<?php
		if($_SESSION['util_gda_idUser']==23 ){
				 ?>
        <div id="exporterAll" class="button adroite">
            <img src="<?=URL_APP;?>images/xls.png" align="absmiddle" style="margin-right:5px"> Exporter tous 
        </div>
        <?php
		}
				 ?>
  <table style="display: inline-block">
   <tr>
   <td>
   <select name="RchoixDate" id="RchoixDate" class="envoi" style="width: 100px">
	<option	value="date">Date BC</option>
	<option	value="dateSignerDE">Sign. DE</option>
	<option	value="dateSignerTG">Sign. TG</option>
	</select> </td><td>: 
   <input type="date" form="search" id="rdated" name="rdated" value="" style="width:120px">
   </td><td> Date Fin </td><td>:
   <input type="date" id="rdatef" name="rdatedf" form="search" value="" style="width:120px"></td><td>
   <input type="image" src="../images/loop.gif" name="env" id="env" form="search"  class="btn btn-default" value="Rechercher">
       
         </td>
         </tr></table>
	</div>
<form name="search" id="search" method="post">
   <table width="100%"  id="liste" cellspacing="0">
      <tr>
		  
          <th style="width:8%" class="trier" id="type_achat" scope="ASC">Type Achat</th>
          <th style="width:10%" class="trier" id="user" scope="ASC">Demandeur</th>
          <th style="width:6%" class="trier" id="nbc" scope="ASC">N° BC</th>
          <th style="width:6%" class="trier" id="date" scope="ASC">Date BC</th>
          <th style="width:10%" class="trier" id="frs" scope="ASC">Fournisseur</th>
          <th style="width:10%" class="trier" id="objet" scope="ASC">Objet</th>
          <th style="width:6%" class="trier" id="devise" scope="ASC">Devise</th>
          <th style="width:10%" class="trier" id="total_ttc" scope="ASC">Total TTC</th>
          <th style="width:8%" class="trier" id="d.observationTG" scope="ASC">Obs. TG</th>
          <th style="width:8%" class="trier" id="d.observationDE" scope="ASC">Obs. DE</th>
          <th style="width:8%" class="trier" id="dateSignerTG" scope="ASC" >Signé TG</th>
          <th style="width:8%" class="trier" id="dateSignerDE" scope="ASC" >Signé DE</th>
		  <?php
		  if($_SESSION['util_gda_controleGestion']==1){
			  ?>
		  <th style="width:8%" class="trier"  id="termine" scope="ASC" >Terminé</th>
		  <?php
		  }
		  ?>
          <th>&nbsp;</th>
      </tr>
      <tr>
		  <td>
		  <select id="rTypeAchat" class="envoi" style="width:100%">
			<option value="">&nbsp;</option>
			<option value="Marchandise" >Marchandises stockables</option>
			<option value="MarchandiseN" >Marchandises non stockables</option>
			<option value="Prestation" >Prestations de services</option>
		 </select>
		  </td><td >
	<select id="rutilisateur" class="envoi" name="rutilisateur" style="width:100%">
	<option value="">&nbsp;</option>
		<?php
		
		$query_remplir=mysql_query("SELECT  c.*
						FROM utilisateur c 
						ORDER BY c.nom");
		while($remplir=mysql_fetch_object($query_remplir)){						
		?>
		<option value="<?=$remplir->id;?>" ><?=$remplir->nom;?></option>
		<?php
		}
		?>
	</select>
</td>
      <td><input type="text" id="rnBC" name="rnBC" style="width:100%"></td>
          <td ><input type="date" id="rdateBC" name="rdateBC" style="width:100%"></td>
          <td ><select id="rfrs" name="rfrs" class="envoi" style="width:100%">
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
          <td ><input type="text" id="robjet" name="robjet" style="width:100%"></td>
          <td >&nbsp;</td>
          <td >
          <input type="number" step="any" id="rtotal_ttc" name="rtotal_ttc" style="width:100%">
          </td>
		  <td></td>
		  <td></td>
		  <td>
		<select id="RsignerTG" class="envoi" style="width:100%">
			<option value="">&nbsp;</option>
			<option value="Oui" >Oui</option>
			<option value="Non" >Non</option>
    	</select>
		  </td>
		  <td>
			  <select id="RsignerDE" class="envoi" style="width:100%">
				<option value="">&nbsp;</option>
				<option value="Oui" >Oui</option>
				<option value="Non" >Non</option>
			</select>
		 </td><?php
		  if($_SESSION['util_gda_controleGestion']==1){
		  ?>
		  <td><select id="rTermine" class="envoi" style="width:100%">
    	<option value="">&nbsp;</option>
        <option value="Oui" >Oui</option>
        <option value="Non" >Non</option>
    </select></td>
		  <?php
		  }
		  ?>
          <td><input src="<?=URL_APP?>images/loop.gif" type="image" title="Rechercher" class="btn btn-default"></td>
      </tr>
      <tbody id="lesdonnees">
     	<tr>
     		<td colspan="14" style="text-align:center;">
            	<img src="<?=URL_APP?>images/grid.task.gif" align="absmiddle"> Liste vide
            </td>
     	</tr>
        </tbody>
        <tfoot>
       <tr>
          <td colspan="14"  style="text-align:center;border-top:1px dotted #000;padding-left:50px;padding-right:50px;">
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