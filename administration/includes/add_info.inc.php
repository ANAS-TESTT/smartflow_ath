<?php
include('../../includes/session.inc.php');
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//=============Permission sur la page
extract($_GET);
if(isset($idModif)){
	$query_modif=mysql_query("SELECT p.*
								FROM utilisateur p
								WHERE p.id=".$_SESSION['util_gda_idUser']);
	if($prof=mysql_fetch_object($query_modif)){
		$mot_passe=$prof->mot_passe;
		$dateCode=$prof->dateCode;
	}
}
?>
<form name="formulaire" id="formulaire" method="post">
      <table width="100%">
        <tr>
          <th colspan="2" style="width:20%;text-decoration: underline;color: #C7005A" scope="row">
			Modification mot de passe :
			</th>
          
            <th scope="row" valign="middle" colspan="2" id="msg"><span class="anim"></span></th>
        </tr>
        <tr>
          <th scope="row" style="width:20%">Ancien
              <input name="mdp" type="hidden" value="<?=$mot_passe?>" required id="mdp">
              <input name="idModif" type="hidden" value="<?=$_SESSION['util_gda_idUser']?>" required id="idModif">
			</th>
          <td  style="width:30%">
              <input name="Uancien" type="password" form="formulaire" required id="Uancien" style="width:98%">
		  </td>
          <th  style="width:20%" scope="row"></th>
            <td>
			</td>
        </tr>
          <tr>
            <th scope="row" >Nouveau</th>
            <td>
              <input name="Unouveau" type="password" form="formulaire" required id="Unouveau" style="width:98%">
		    </td>
            <th scope="row">Confirmation</th>
            <td >
              <input name="Uconfirmer" type="password" form="formulaire" required id="Uconfirmer" style="width:98%">
		    </td>
        </tr>
          <tr>
          <th colspan="2" style="width:20%;text-decoration: underline;color: #C7005A" scope="row">
			Modification code signature :
			</th>
            <td colspan="2" align="right" >&nbsp;</td>
          </tr>
          <tr> 
			  <td colspan="2"><span id="code_date" style="float: left;font-size:12px;">
			  Dernier code reçu par mail le : <?= DateFormatingN($dateCode) ?>
				</span></td>
            <td>
			<div  class="button adroite" id="regenererCode">
			<img src="<?=URL_APP;?>images/email.png" align="absmiddle" style="margin-right:5px"> Envoyer
			</div>
			</td>
            <td  align="right" >
            <input type="submit" class="btn btn-default" name="enregistrer" id="enregistrer" value="Enregistrer">
              </td>
          </tr>
          </table>
    </form>
<script language="javascript">
$(function(){
	
	$("#regenererCode").click(function(){	
		idModif= $("#idModif").val();
		$.confirm({
		text:'<strong style="color:red;">Attention</strong><br>Regénérer code signature?',
		title:"Regénération code",
		confirm:function(button){
				messageBox('Patientez SVP...','<?=URL_APP?>images/ajax.loader.gif','loading');	
				$.post("<?=URL_APP?>administration/ajax/users.ajax.php", 
				{idRegenerer : idModif} , 
				function(data){
				if((data.erreur!=null && data.erreur!='')){
					messageBox(data.erreur,'<?=URL_APP?>images/err.png','err');
				}	
				else {
					messageBox(data.message,'<?=URL_APP?>images/valide.png','information');	
					$("#code_date").html(data.code_date);
				}	
				},"json");

			}
		});
	});
	
	$("#formulaire").submit(function(){	
		idModif = $("#idModif").val();		
		Uancien = $("#Uancien").val();		
		Unouveau = $("#Unouveau").val();		
		Uconfirmer = $("#Uconfirmer").val();		
		if(Unouveau!=Uconfirmer){
			$("#Unouveau").css("background","#fc9c95");
			$("#Uconfirmer").css("background","#fc9c95");
			messageBox("les mots de passe ne correspondent pas!",'<?=URL_APP?>images/err.png','err');
			return false;
		}else{
			$("#Unouveau").css("background","#ffffff");
			$("#Uconfirmer").css("background","#ffffff");
			
		}
		$.post("<?=URL_APP?>administration/ajax/users.ajax.php", 
		{idInfos : idModif,Uancien:Uancien,Unouveau:Unouveau,Uconfirmer:Uconfirmer} ,
			   function(data){
		if((data.erreur!=null && data.erreur!='')){

			messageBox(data.erreur,'<?=URL_APP?>images/err.png','err');
		}	
		else {
			messageBox(data.message,'<?=URL_APP?>images/valide.png','information');
			$("#formulaire").trigger('reset');
					$('#box-background').stop().fadeOut('blind');
			chercher(1,"");
		}	
		},"json");
		return false;

	});

});

</script>