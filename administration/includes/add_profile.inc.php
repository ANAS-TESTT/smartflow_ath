<?php
//include('includes/session.inc.php');
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//=============Permission sur la page
extract($_GET);
if(isset($idModif)){
	$query_modif=mysql_query("SELECT p.*
								FROM profile p
								WHERE p.id=".$idModif);
	if($prof=mysql_fetch_object($query_modif)){
		$Unom=$prof->nomProfile;
		$Uobservation=$prof->observation;
	}
}
?>
<form name="formulaire" id="formulaire" method="post">

      <table width="100%">

      

          <tr>

            <th scope="row" width="21%">Nom profile :

              <input type="hidden" name="idModif" id="idModif" value="<?=@$idModif;?>"></th>

            <td width="32%"><label for="commentaire"></label>

              <input name="Unom" type="text" required id="Unom" value="<?=@$Unom;?>" style="width:98%"></td>

            

            <th width="18%" scope="row">Observation:</th>

            <td width="29%" rowspan="2">

            	<textarea name="Uobservation"  id="Uobservation" style="width:98%;height:40px"><?=@$Uobservation;?></textarea>

            </td>

            

            </tr>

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
	Unom = $("#Unom").val();		
	Uobservation = $("#Uobservation").val();		

	$.post("administration/ajax/profiles.ajax.php", 
	{idModif : idModif,Unom:Unom,Uobservation:Uobservation} , function(data){
	if((data.erreur!=null && data.erreur!='')){

		messageBox(data.erreur,'images/err.png','err');
	}	
	else {
		messageBox(data.message,'images/valide.png','information');
		$("[type=text]").val('');

		$("[type=hidden]").val('');

		$("textarea").val('');

		chercher(1,"");

	}	

	},"json");
	return false;

	});

});

</script>