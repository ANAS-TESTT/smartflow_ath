<?php
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
extract($_GET);
if(isset($idModif)){
	$query_modif=mysql_query("SELECT u.*
								FROM frs_beneficiaire u
								WHERE u.id=".$idModif);
	if($user=mysql_fetch_object($query_modif)){
		$Unom=($user->nom);
		$Uadresse=($user->adresse);
		$Uactivite=($user->activite);
		$Uemail=($user->email);
		$Utel=($user->tel);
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

            <th width="16%" scope="row"  >Nom :

            <input type="hidden" name="idModif" id="idModif" value="<?=@$idModif;?>"></th>

            <td width="27%"><input name="Unom" type="text" required id="Unom" value="<?=@$Unom;?>" style="width:98%"></td>

            <th width="17%" scope="row"  >Email :</th>

            <td width="40%"><input name="Uemail" type="email" id="Uemail" value="<?=@$Uemail;?>" style="width:98%"></td>

            </tr>

          <tr>

            <th width="16%" scope="row"  >Tel :

            <td width="27%"><input name="Utel" type="text" id="Utel" value="<?=@$Utel;?>" style="width:98%"></td>

            <th width="17%" scope="row"  >Adresse :</th>

            <td width="40%" rowspan="2"><textarea name="Uadresse" type="text" id="Uadresse" style="width:98%;height:50px" ><?=@$Uadresse;?></textarea></td>

            </tr>

          <tr>

            <th width="16%" scope="row"  >Activité :

            <td colspan="2"><input name="Uactivite" type="text"  id="Uactivite" value="<?=@$Uactivite;?>" style="width:98%"></td>

            

            </tr>

           

            <td align="left" colspan="4" >

            <span class="anim"></span>

            <input type="submit" name="enregistrer" id="enregistrer" value="Enregistrer" style="float:right">

            </td>

          </tr>

          </table>

    </form>

 <div>

 <span></span>

 <span id="totalblttc">

 </span>

 </div>     

<div class="ajout_inc" style="width:100%">

<table style="width:100%">

<tr>

<th style="width:10%">Réf </th>

<th style="width:10%">Date</th>

<th style="width:17%">Désignation</th>

<th style="width:10%">Mnt total</th>

<th style="width:8%">% IR</th>

<th style="width:12%">Mnt Net</th>

<th style="width:17%">Entité concerné</th>

<th style="width:12%">Type</th>



<th colspan="2" style="width:4%">

<form name="saveDetail" id="saveDetail">

<input type="hidden" name="ligneModif" id="ligneModif" value="">

</form></th>

</tr>

<tr>

<td style="">

<input type="text" name="ref" id="ref" form="saveDetail"  required style="width:100%">

</td>

<td style="">

<input type="date" name="date" id="date"  required form="saveDetail" style="width:100%">

</td>

<td style="">

<input type="text" name="designation" id="designation" form="saveDetail"  required style="width:100%">

</td>



<td style="">

  <input type="number" required name="mnt_total" step="any" id="mnt_total" form="saveDetail"  style="width:100%">



</td>

<td style="">

  <input type="number"  name="ir" id="ir" form="saveDetail"  style="width:100%" >

</td>

<td style="text-align:center;" id="mnt_net">&nbsp;</td>

<td style="text-align:center;">

            

         <input type="text" name="entite_concerne" id="entite_concerne" form="saveDetail"  required style="width:100%">

      </td>

<td style="text-align:center;">

<select type="text" id="type_engagement" name="type_engagement" style="width:100%;" form="saveDetail">

        <option value=""></option>

        <option value="CHARGE" <?php if($designation=="CHARGE") echo 'selected';?>>CHARGE</option>

        <option value="IMMOBILISATION" <?php if($designation=="IMMOBILISATION") echo 'selected';?>>IMMOBILISATION</option>

</select>

</td>

<td style="text-align:center; width:2%">

  <input type="image" src="images/valide.png" title="Valider" form="saveDetail">

</td>

<td style="text-align:center;width:2%;">

  <img src="images/close.png"  id="cancelEdit" title="Annuler (RAZ)" style="display:none;cursor:pointer">

</td>

</tr>

 <tbody id="lignesdetail">

 <tr>

 <td colspan="10" align="center"><img src="images/grid.task.gif" style="vertical-align:middle" > Aucune auccurence</td>

 </tr>

 </tbody>

</table>



</div>



<script language="javascript">

$(function(){

$("#lignesdetail").ready(function(){	
	idModif = $("#idModif").val();	
	if(idModif!='')	{
	chercherdetail(idModif);}
	});
	$("#formulaire").submit(function(){	
		messageBox('Patientez SVP...','images/ajax.loader.gif','loading');	
		idModif = $("#idModif").val();		
		Unom = $("#Unom").val();
		Uadresse = $("#Uadresse").val();
		Uemail = $("#Uemail").val();
		Utel = $("#Utel").val();
		Uactivite = $("#Uactivite").val();
		$.post("configuration/ajax/frs.ajax.php", 
		{idModif : idModif,Unom:Unom,Uadresse:Uadresse,Uemail:Uemail,Utel:Utel,Uactivite:Uactivite} , 
		function(data){
		if((data.erreur!=null && data.erreur!='')){
			messageBox(data.erreur,'images/err.png','err');
		}	
		else {
			messageBox(data.message,'images/valide.png','information');
			$("#idModif").val(data.idModif);
			chercher(1,"");
		}
		},"json");
		return false;
	});

$('#saveDetail').submit(function(){
		messageBox('Patientez SVP...','images/ajax.loader.gif','loading');	
		ligneModif = $("#ligneModif").val();
		idModif = $("#idModif").val();		
		ref = $("#ref").val();			
		date = $("#date").val();			
		designation = $("#designation").val();			
		mnt_total = $("#mnt_total").val();			
		ir = $("#ir").val();			
		entite_concerne = $("#entite_concerne").val();			
		type_engagement = $("#type_engagement").val();			
		if(idModif==''){
			messageBox('Veuillez enregistrer un Frs / BENEFICIAIRE d\'abord!','images/err.png','err');
			return false;
			}

		$.post("configuration/ajax/frs.ajax.php", 
		{ligneModif:ligneModif,detail:1,idModif : idModif,ref:ref ,date:date,
		 designation:designation,mnt_total:mnt_total,ir:ir,
		 entite_concerne:entite_concerne,type_engagement:type_engagement} , 
		function(data){
		if((data.erreur!=null && data.erreur!='')){
			messageBox(data.erreur,'images/err.png','err');
		}	
		else {
			messageBox(data.message,'images/valide.png','information');
			$("#totalblttc").empty().append(data.totalblttc).hide().fadeIn('slow');
			$("#lignesdetail").empty().append(data.lignes).hide().fadeIn('slow');
			$("#ligneModif").val('');
			$("#ref").val('');
			$("#date").val('');
			$("#ir").val('');
			$("#designation").val('');
			$("#mnt_total").val('');
			$("#mnt_net").html('');
			$("#entite_concerne").val('');
			$("#type_engagement").val('');
			$("#ref").focus();
			chercher('1','');
			$("#cancelEdit").css('display','none');
		}	
		},"json");
		return false;
	});

$('.ajout_inc table').on('click', "[name=ModifierD]",function(){
				cl=this.id;
				modifDETAIL(cl);			
			});
$('.ajout_inc table').on('click', "[name=SupprimerD]",function(){
		id=this.id;
		if(confirm("Attention \\nVoulez vous vraiment supprimer cette ligne?"))
			{
			idModif=$("#idModif").val();
			$.post("configuration/ajax/frs.ajax.php", 
			{detail:2,idSupp:id,idModif:idModif} , 
			function(data){
			if(data.erreur!=null && data.erreur!="" ){
				messageBox(data.erreur,'images/err.png','err');
			}	
			else {
				messageBox(data.message,'images/valide.png','information');
				$("#lignesdetail").empty().append(data.lignes).hide().fadeIn("slow");
				$("#totalblttc").empty().append(data.totalblttc).hide().fadeIn("slow");
				}
			},"json");
			}
});
$("#cancelEdit").click(function(){
		$("#ligneModif").val('');
		$("#ref").val('');
		$("#date").val('');
		$("#designation").val('');
		$("#mnt_total").val('');
		$("#ir").val('');
		$("#mnt_net").html('');
		$("#entite_concerne").val('');
		$("#type_engagement").val('');
		$("#ref").focus();
		$("#cancelEdit").css('display','none');
		});	
$("#mnt_total").keyup(function(){
		total=$("#mnt_total").val();
		ir=$("#ir").val();
		tt=calculTotal(total,ir);
		$("#mnt_net").empty().append(fixeTTC(parseFloat(tt)));
		});
$("#ir").keyup(function(){
		total=$("#mnt_total").val();
		ir=$("#ir").val();
		tt=calculTotal(total,ir);
		$("#mnt_net").empty().append(fixeTTC(parseFloat(tt)));
		});
});

function chercherdetail(idbl){
	loadingTable(10,'Patientez svp ..','images/ajax.loader.gif','#lignesdetail');
	$.post("configuration/ajax/frs.ajax.php", 
	{detail:0,idModif : idModif} , 
	function(data){
	if((data.erreur!=null && data.erreur!='')){
		messageBox(data.erreur,'images/err.png','err');
	}	
	else {
		$("#totalblttc").empty().append(data.totalblttc).hide().fadeIn('slow');
		$("#lignesdetail").empty().append(data.lignes).hide().fadeIn('slow');
	}	

	},"json");
	}
function modifDETAIL(idligne){
	$("#ligneModif").val(idligne);
	$.post("configuration/ajax/frs.ajax.php", 
	{detail:0,recuperer : idligne} , 
	function(data){
	if((data.erreur!=null && data.erreur!='')){
		messageBox(data.erreur,'images/err.png','err');
	}	
	else {
		$("#cancelEdit").css('display','block');
		$("#ref").val(data.ref);
		$("#designation").val(data.designation);
		$("#date").val(data.date);
		$("#mnt_total").val(data.mnt_total);
		$("#ir").val(data.ir);
		$("#mnt_net").html(fixeTTC(parseFloat(data.mnt_net)));
		$("#entite_concerne").val(data.entite_concerne);
		$("#type_engagement").val(data.type_engagement);
	}	
	},"json");
	}
	function calculTotal(total,ir){
	if(total!='' && ir!='')
	{
		n=parseFloat(total)-(parseFloat(total)*(parseFloat(ir)/100)).toFixed(2);
		return n;
		}
	else if(total!='')
	{
		n=parseFloat(total).toFixed(2);
		return n;
	}else{
		return '';
		}
}
function fixeTTC(prix){
		n=parseFloat(prix).toFixed(2);
		return n.replace(/(\d)(?=(\d{3})+\b)/g,'$1 ');
}
</script>