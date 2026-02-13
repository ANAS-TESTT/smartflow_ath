<?php
ob_start();
session_start();
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//=========================

extract($_GET);
if(isset($idModif)){
	
	$query_modif=mysql_query("SELECT u.*
								FROM vehicule u
								WHERE u.id=".$idModif);
	if($user=mysql_fetch_object($query_modif)){
		$Unom_vehicule=($user->nom_vehicule);
		$Uimmatricule=($user->immatricule);
		$UcartCarburant=($user->cartCarburant);
		$Udate_mise_circulation=($user->date_mise_circulation);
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
            <th style="width:20%" valign="middle" scope="row"  >Nom vehicule  
              <input type="hidden" name="idModif" id="idModif" value="<?=@$idModif;?>"></th>
            <td style="width:30%">
				<input name="Unom_vehicule"  type="text" required id="Unom_vehicule" value="<?=@$Unom_vehicule;?>" style="width:98%">
			  </td>
            <th style="width:20%" align="left" >Immatricule</th>
            <td width="30%" align="left" >
				<input type="text" required name="Uimmatricule" id="Uimmatricule" value="<?=@$Uimmatricule;?>" style="width: 98%" />
			 </td>
        </tr>
          <tr>
            <th valign="middle" scope="row" style="width:20%" >Date mise en circulation</th>
            <td width="30%"><input required type="date" name="Udate_mise_circulation" value="<?=@$Udate_mise_circulation;?>" id="Udate_mise_circulation" style="width: 98%" /></td>
			  <th style="width:20%" align="left" >Carte Carburant</th>
            <td width="30%" align="left" >
				<input type="text" required name="UcartCarburant" id="UcartCarburant" value="<?=@$UcartCarburant;?>" style="width: 98%" />
			 </td>
          </tr>
		  <tr>
			<td colspan="4" align="left" ><input type="submit" name="enregistrer" id="enregistrer" class="btn btn-default" value="Enregistrer" style="float:right"></td>

		  </tr>
          </table>
    </form>
    
   
<script language="javascript">
$(function(){
$("#formulaire").submit(function(){	
	
	idModif = $("#idModif").val();		
	Unom_vehicule = $("#Unom_vehicule").val();
	Uimmatricule = $("#Uimmatricule").val();
	UcartCarburant = $("#UcartCarburant").val();
	Udate_mise_circulation = $("#Udate_mise_circulation").val();
	
//==================Recuperation badges
	$.post("configuration/ajax/vehicule.ajax.php", 
	{idModif : idModif,Unom_vehicule:Unom_vehicule,Uimmatricule:Uimmatricule,UcartCarburant:UcartCarburant,Udate_mise_circulation:Udate_mise_circulation} , 
	function(data){
	
	if((data.erreur!=null && data.erreur!='')){
		
		messageBox(data.erreur,'images/err.png','err');
	}	
	else {
		messageBox(data.message,'images/valide.png','information');
		setTimeout(
			function() {
				chercher('1','');
				$("#message").fadeOut('slow');
				$("#box-background").fadeOut('slow');
			}, 2000);
	}	
	},"json");
	//$(".anim").fadeOut('slow');
	return false;
	});
});
</script>