<?php
ob_start();
session_start();
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//=========================

extract($_GET);
if(isset($idModif)){
	
	$query_modif=mysql_query("SELECT u.*
								FROM departement u
								WHERE u.id=".$idModif);
	if($user=mysql_fetch_object($query_modif)){
		$Udesignation=($user->designation);
		$filtreArticle=($user->filtreArticle);
		$filtreBudget=($user->filtreBudget);
	}
}

?>

<link rel="stylesheet" href="styles/css/ajout.css" type="text/css" />
<style type="">
.conten{
	font-size:12px;
	}
#liste_badge{
	width:20%;
	text-align:left;
	font-size:11px;
}
</style>
<form name="formulaire" id="formulaire" method="post">
      <table width="100%">
            
          <tr>
            <th style="width:20%" valign="middle" scope="row"  >D&eacute;signation  
              <input type="hidden" name="idModif" id="idModif" value="<?=@$idModif;?>"></th>
            <td style="width:30%">
				<input name="Udesignation" type="text" required id="Udesignation" value="<?=@$Udesignation;?>" style="width:98%">
			  </td>
            <th style="width:20%" align="left" >Filtre articles</th>
            <td width="30%" align="left" >
				<input type="text" name="filtreArticle" id="filtreArticle" value="<?=@$filtreArticle;?>" style="width: 98%" title="Mettez les termes séparés par point virgule(;)" placeholder="Filtre des articles"/>
			  </td>
        </tr>
          <tr>
            <th valign="middle" scope="row" style="width:20%" >Filtre code budgetaire</th>
            <td width="30%"><input type="text" name="filtreBudget" value="<?=@$filtreBudget;?>" id="filtreBudget" style="width: 98%" title="Mettez les termes séparés par point virgule(;)" placeholder="Filtre code budgetaire"/></td>
            <td colspan="2" align="left" ><input type="submit" name="enregistrer" id="enregistrer" class="btn btn-default" value="Enregistrer" style="float:right"></td>
          </tr>
          </table>
    </form>
    
   
<script language="javascript">
$(function(){
$("#formulaire").submit(function(){	
	
	idModif = $("#idModif").val();		
	Udesignation = $("#Udesignation").val();
	filtreArticle = $("#filtreArticle").val();
	filtreBudget = $("#filtreBudget").val();
	
//==================Recuperation badges
	$.post("configuration/ajax/departement.ajax.php", 
	{idModif : idModif,Udesignation:Udesignation,filtreArticle:filtreArticle,filtreBudget:filtreBudget} , 
	function(data){
	
	if((data.erreur!=null && data.erreur!='')){
		
		messageBox(data.erreur,'images/err.png','err');
	}	
	else {
		messageBox(data.message,'images/valide.png','information');
		$("#idModif").val('');
		$("#Udesignation").val('');
		chercher(1,"");
	}	
	},"json");
	//$(".anim").fadeOut('slow');
	return false;
	});
});
</script>