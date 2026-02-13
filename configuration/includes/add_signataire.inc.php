<?php
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
extract($_GET);
if(isset($idModif)){
	$query_modif=mysql_query("SELECT u.*
								FROM signataire u
								WHERE u.id=".$idModif);
	if($user=mysql_fetch_object($query_modif)){
		$UnomComplet=($user->nomComplet);
		$Ufonction=($user->fonction);
		$Ucivilite=($user->civilite);
	}
}
?>
<style type="text/css">
#liste_chambre{
	width:20%;
	text-align:left;
	font-size:11px;
}
</style>
<form name="formulaire" id="formulaire" method="post">
      <table width="100%">
          <tr>
            <th width="17%" scope="row"  >Civilité : <input type="hidden" id="idModif" value="<?=$idModif?>"/>
            <td width="40%" >
                <select  id="Ucivilite" name="Ucivilite" required>
                  <option  value=""></option>
                  <option <?=($Ucivilite=='Madame')?'selected':'';?> value="Madame">Madame</option>
                  <option <?=($Ucivilite=='Monsieur')?'selected':'';?> value="Monsieur">Monsieur</option>
                </select>
              </td>
			  <th>Nom Complet :</th>
			  <td width="40%"><input name="UnomComplet" type="text" id="UnomComplet" required value="<?=@$UnomComplet;?>" style="width:98%"></td>
		  </tr>
          <tr>
          	<th width="17%" scope="row">Fonction :</th>
          	<td><input name="Ufonction" type="text" id="Ufonction" required value="<?=@$Ufonction;?>" style="width:98%"></td>
          	<th width="17%" scope="row"  >&nbsp;</th>
            <td width="40%">&nbsp;</td>
          </tr>
          <tr>
            <th scope="row"  >&nbsp;</th>
            <td>&nbsp;</td>
            <td colspan="2">
            <input type="submit" name="enregistrer" id="enregistrer" value="Enregistrer" style="float:right" class="btn btn-default"></td>
          </tr>
          </table>
    </form>
 <div>
 <span></span>
 <span id="totalblttc">
 </span>
 </div>     
<script language="javascript">
$(function(){
	
	$("#formulaire").submit(function(){	
		messageBox('Patientez SVP...','images/ajax.loader.gif','loading');	
		idModif = $("#idModif").val();		
		UnomComplet = $("#UnomComplet").val();
		Ucivilite = $("#Ucivilite").val();
		Ufonction = $("#Ufonction").val();
		$.post("configuration/ajax/signataire.ajax.php", 
		{idModif : idModif,UnomComplet:UnomComplet,Ucivilite:Ucivilite,Ufonction:Ufonction} , 
		function(data){
		if((data.erreur!=null && data.erreur!='')){
			messageBox(data.erreur,'images/err.png','err');
		}	
		else {
			messageBox(data.message,'images/valide.png','information');
			$("#idModif").val('');		
            $("#UnomComplet").val('');
            $("#Ucivilite").val('');
            $("#Ufonction").val('');
			chercher(1,"");
		}
		},"json");
		return false;
	});


});
</script>