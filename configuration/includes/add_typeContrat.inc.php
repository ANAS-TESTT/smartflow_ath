<?php
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//=========================

extract($_GET);
if(isset($idModif)){
	
	$query_modif=mysql_query("SELECT u.*
								FROM type_contrat u
								WHERE u.id=".$idModif);
	if($user=mysql_fetch_object($query_modif)){
		$UnomContrat=($user->nomContrat);
		$Usignataire_a=($user->signataire_1);
		$Usignataire_b=($user->signataire_2);
		$Ufonction_a=($user->fonction_1);
		$Ufonction_b=($user->fonction_2);
		$Ufait_a=($user->fichier);
	}
}

?>
<form name="formulaire" id="formulaire" method="post">
      <table width="100%">
            
          <tr>
            <th width="21%" scope="row"  >Nom contrat :
              <input type="hidden" name="idModif" id="idModif" value="<?=@$idModif;?>"></th>
            <td width="21%"><input name="UnomContrat" type="text" required  id="UnomContrat" value="<?=@$UnomContrat;?>" style="width:98%"></td>
            <th width="21%" scope="row"  >Fichier :</th>
            <td width="21%"><input name="Ufait_a" type="text" required id="Ufait_a" value="<?=@$Ufait_a;?>" style="width:98%"></td>
            </tr>
            <tr>
            <th width="21%" scope="row"  >Signataire 1 :
            <td width="21%"><input name="Usignataire_a" type="text" required  id="Usignataire_a" value="<?=@$Usignataire_a;?>" style="width:98%"></td>
            <th width="21%" scope="row"  >Signataire 2 :</th>
            <td width="21%"><input name="Usignataire_b" type="text" id="Usignataire_b" value="<?=@$Usignataire_b;?>" style="width:98%"></td>
            </tr>
          <tr>
            <th width="21%" scope="row"  >Fonction 1 :
            <td width="21%"><input name="Ufonction_a" type="text" required  id="Ufonction_a" value="<?=@$Ufonction_a;?>" style="width:98%"></td>
            <th width="21%" scope="row"  >Fonction 2 :</th>
            <td width="21%"><input name="Ufonction_b" type="text" id="Ufonction_b" value="<?=@$Ufonction_b;?>" style="width:98%"></td>
            </tr>
            <td width="47%" align="left" colspan="4" >
            <span class="anim"></span>
            <input type="submit" name="enregistrer" id="enregistrer" value="Enregistrer" style="float:right" class="btn btn-default">
            </td>
          </tr>
          </table>
    </form>
<script language="javascript">
$(function(){
	$("#formulaire").submit(function(){	
		//======================Test de date
		//var dtRegex = new RegExp(/\b\d{1,2}[\/]\d{1,2}[\/]\d{4}\b/);
		//var nbrRegex = new RegExp(/\b\d{1,4}\b/);
	$(".anim").css('color','gray');
	$(".anim").empty().append('<img src="images/ajax.loader.gif"> Patientez...').fadeIn('slow');
	idModif = $("#idModif").val();		
	UnomContrat = $("#UnomContrat").val();
	Usignataire_a = $("#Usignataire_a").val();
	Usignataire_b = $("#Usignataire_b").val();
	Ufonction_a = $("#Ufonction_a").val();
	Ufonction_b = $("#Ufonction_b").val();
	Ufait_a = $("#Ufait_a").val();
	
	$.post("configuration/ajax/typeContrat.ajax.php", 
	{idModif : idModif,UnomContrat:UnomContrat,Usignataire_a:Usignataire_a,Usignataire_b:Usignataire_b,
	Ufonction_a:Ufonction_a,Ufonction_b:Ufonction_b,Ufait_a:Ufait_a} , 
	function(data){
	
	if((data.erreur!=null && data.erreur!='')){
		
		$(".anim").css('background','#FEC2D2');
		$(".anim").css('color','red');
		$(".anim").empty().append('<img src="images/err.png" align="absmiddle"> '+data.erreur).hide().fadeTo(700,1);
	}	
	else {
		$(".anim").css('color','#0066D5');
		$(".anim").css('background','#B8F5B1');
		$(".anim").empty().append('<img src="images/valide.png" align="absmiddle"> '+data.message).hide().fadeTo(700,1);
		$("[type=text]").val('');
		$("[type=hidden]").val('');
		$("select").val('');
		chercher(1,"");
	}	
	},"json");
	//$(".anim").fadeOut('slow');
	return false;
	});
});
</script>