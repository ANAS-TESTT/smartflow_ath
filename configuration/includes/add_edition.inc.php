<?php
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//=========================

extract($_GET);
if(isset($idModif)){
	
	$query_modif=mysql_query("SELECT u.*
								FROM edition u
								WHERE u.id=".$idModif);
	if($user=mysql_fetch_object($query_modif)){
		$Udesignation=($user->designation);
		$Uannee=($user->annee);
		$Udate_debut=($user->date_debut);
		$Udate_fin=($user->date_fin);
		$Uedition1=($user->edition1);
		$Uedition2=($user->edition2);
		$Ucoupe1=($user->event1);
		$Ucoupe2=($user->event2);
		$Ulieu=($user->lieu);
	}
}

?>
<form name="formulaire" id="formulaire" method="post">
      <table width="100%">
            
          <tr>
            <th width="21%" scope="row"  >Désignation :
              <input type="hidden" class="sendFrm" name="idModif" id="idModif" value="<?=@$idModif;?>"></th>
            <td width="21%"><input class="sendFrm" name="Udesignation" type="text" required  id="Udesignation" value="<?=@$Udesignation;?>" style="width:98%"></td>
            <th width="21%" scope="row"  >Année :</th>
            <td width="21%"><input class="sendFrm" name="Uannee" type="number" required id="Uannee" value="<?=@$Uannee;?>" style="width:98%"></td>
            </tr>
            <tr>
            <th width="21%" scope="row"  >Date début :
            <td width="21%"><input class="sendFrm" name="Udate_debut" type="date" required  id="Udate_debut" value="<?=@$Udate_debut;?>" style="width:98%"></td>
            <th width="21%" scope="row"  >Date fin :</th>
            <td width="21%"><input class="sendFrm" name="Udate_fin" type="date" id="Udate_fin" value="<?=@$Udate_fin;?>" style="width:98%"></td>
            </tr>
          <tr>
            <th width="21%" scope="row"  >Coupe 1 :
            <td width="21%"><input class="sendFrm" name="Ucoupe1" type="text" required  id="Ucoupe1" value="<?=@$Ucoupe1;?>" style="width:98%"></td>
            <th width="21%" scope="row"  >Edition 1 :</th>
            <td width="21%"><input class="sendFrm" name="Uedition1" type="number" id="Uedition1" value="<?=@$Uedition1;?>" style="width:98%"></td>
            </tr>
          <tr>
            <th width="21%" scope="row"  >Coupe 2 :
            <td width="21%"><input class="sendFrm" name="Ucoupe2" type="text"  id="Ucoupe2" value="<?=@$Ucoupe2;?>" style="width:98%"></td>
            <th width="21%" scope="row"  >Edition 2 :</th>
            <td width="21%"><input class="sendFrm" name="Uedition2" type="number" id="Uedition2" value="<?=@$Uedition2;?>" style="width:98%"></td>
            </tr>
            <tr>
              <th width="21%"  scope="row" >
            Lieu :
            </th>
              <td width="21%" align="left" >
				  <input class="sendFrm" name="Ulieu" type="text"  id="Ulieu" value="<?=@$Ulieu;?>" style="width:98%"></td>
              <td colspan="2" align="left" ><span class="anim"></span>
            <input type="submit" name="enregistrer" id="enregistrer" value="Enregistrer" style="float:right" class="btn btn-default"></td>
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
	form_data= new FormData;
	$('.sendFrm').each(function(){
			form_data.append(this.id,$(this).val());			 
						 });
	$.ajax({
				url: "configuration/ajax/edition.ajax.php",
				dataType: 'text',
				cache: false,
				contentType: false,
				processData: false,
				data: form_data,                         
				type: 'post',
				success: function(data){
				data=JSON.parse(data); 
				if((data.erreur!=null && data.erreur!='')){
						messageBox(data.erreur,'images/err.png','err');
				
				}else{
					
					messageBox(data.message,'images/valide.png','information');
					$("[type=text]").val('');
					$("[type=number]").val('');
					$("[type=date]").val('');
					$("[type=hidden]").val('');
					chercher(1,"");
					$(".anim").empty();
					}
					},

					});
		
	return false;
	});
});
</script>