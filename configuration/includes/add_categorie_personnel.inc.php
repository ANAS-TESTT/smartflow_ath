<?php
//include('includes/session.inc.php');
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//=============Permission sur la page
extract($_GET);
if(isset($idModif)){
	$query_modif=mysql_query("SELECT c.*
								FROM categorie_personnel c
								WHERE c.id=".$idModif);
	if($cat=mysql_fetch_object($query_modif)){
		$Udesignation=$cat->designation;
	}
}
?>
<form name="formulaire" id="formulaire" method="post">

      <table width="100%">

      

          <tr>

            <th scope="row" width="21%">Designation:</th>

              <input type="hidden" name="idModif" id="idModif" value="<?=@$idModif;?>">
			  
			  <td width="50%">
				  <input style="width: 100%" type="text" id="Udesignation" value="<?=$Udesignation?>" />
			  </td>  
		
           

          <tr>

            <th scope="row" >&nbsp;</th>

            <td>&nbsp;</td>

            <th scope="row">&nbsp;</th>

        </tr>

            

          <tr>

            <th scope="row" valign="middle" colspan="2" id="msg"><span class="anim"></span></th>

            <td colspan="2" align="right" >

            

            <input type="submit" class="btn btn-default" name="enregistrer" id="enregistrer" value="Enregistrer">

              </td>

          </tr>

          </table>

    </form>

<script language="javascript">

$(function(){

	$("#enregistrer").click(function(){	
	idModif = $("#idModif").val();		
	Udesignation = $("#Udesignation").val();
	$.post("configuration/ajax/categorie_personnel.ajax.php", 
	{idModif : idModif,Udesignation:Udesignation} , function(data){
	if((data.erreur!=null && data.erreur!='')){

		messageBox(data.erreur,'images/err.png','err');
	}	
	else {
		messageBox(data.message,'images/valide.png','information');
		$("[type=text]").val('');

		$("[type=hidden]").val('');

		

		chercher(1,"");

	}	

	},"json");
	return false;

	});

});

</script>