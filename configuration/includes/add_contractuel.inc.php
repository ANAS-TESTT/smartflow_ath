<?php
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
extract($_GET);
if(isset($idModif)){
	$query_modif=mysql_query("SELECT u.*
								FROM contractuel u
								WHERE u.id=".$idModif);
	if($user=mysql_fetch_object($query_modif)){
		$Unom=($user->nom);
		$Uadresse=($user->adresse);
		$Uemail=($user->email);
		$Utel=($user->tel);
		$Utype=($user->type);
		$Urepresentant=($user->representant);
		$UtypeDocument=($user->typeDocument);
		$UnDocument=($user->nDocument);
		$Uagence=($user->agence);
		$UnCompte=($user->nCompte);
		$Uiban=($user->iban);
		$Ubic=($user->bic);
		$UtaxePro=($user->taxePro);
		$UifCode=($user->ifCode);
		$Upatente=($user->patente);
		$UrcCode=($user->rcCode);
		$UiceCode=($user->iceCode);
		$UnSiret=($user->nSiret);
		$Urib=($user->rib);
		$UidAuto=($user->idAuto);
		$Udomiciliation=($user->domiciliation);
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
            <th width="17%" scope="row"  >Nom :
            <input type="hidden" name="idModif" id="idModif" value="<?=$idModif;?>"></th>
            <td width="27%"><input name="Unom" type="text" required id="Unom" value="<?=@$Unom;?>" style="width:98%"></td>
            <th width="17%" scope="row"  >Email :</th>
            <td width="40%"><input name="Uemail" type="email" id="Uemail" value="<?=@$Uemail;?>" style="width:98%"></td>
            </tr>
          <tr>
            <th width="17%" scope="row"  >Tel :
            <td width="27%"><input name="Utel" type="text" id="Utel" value="<?=@$Utel;?>" style="width:98%"></td>
            <th width="17%" scope="row"  >Adresse :</th>
            <td width="40%" rowspan="2">
				<textarea name="Uadresse" required id="Uadresse" style="height:60px;width:98%"><?=@$Uadresse;?></textarea>
			  </td>
            </tr>
          <tr>
            <th width="17%" scope="row"  >Type :
            <td ><select  id="Utype" name="Utype" required>
              <option  value=""></option>
              <option <?=($Utype=='Societe')?'selected':'';?> value="Societe">Societe</option>
              <option <?=($Utype=='Personne')?'selected':'';?> value="Personne">Personne</option>
              <option <?=($Utype=='Autoentrepreneur')?'selected':'';?> value="Autoentrepreneur">Autoentrepreneur</option>
              
            </select></td>
			  <th></th>
		  </tr>
		  <tr>
          	<th width="16%" scope="row">Type document :</th>
          	<td><select id="UtypeDocument" name="UtypeDocument">
          	  <option value=""></option>
          	  <option <?=($UtypeDocument=='cin')?'selected':'';?> value="cin">Cin</option>
          	  <option <?=($UtypeDocument=='passeport')?'selected':'';?> value="passeport">Passeport</option>
       	    </select></td>
		  <th width="17%" scope="row"  >Numéro document :</th>
            <td width="40%"><input name="UnDocument" type="text" id="UnDocument" value="<?=@$UnDocument;?>" style="width:98%"></td>
         
		  </tr>
          <tr>
          	<th width="17%" scope="row">RIB :</th>
          	<td><input name="Urib" type="text" id="Urib" value="<?=@$Urib;?>" style="width:98%"></td>
          	<th width="17%" scope="row"  >Representant de la societé:</th>
          	<td width="40%"><input name="Urepresentant" type="text" id="Urepresentant" value="<?=@$Urepresentant;?>" style="width:98%"></td>
          </tr>
          <tr>
          	<th width="17%" scope="row">Agence :</th>
          	<td><input name="Udomiciliation" type="text" id="Udomiciliation" value="<?=@$Udomiciliation;?>" style="width:98%"></td>
          	<th width="17%" scope="row"  >ID auto entrepreneur :</th>
            <td width="40%"><input name="UidAuto" type="text" id="UidAuto" value="<?=@$UidAuto;?>" style="width:98%"></td>
          </tr><tr>
          	<th width="17%" scope="row">Banque :</th>
          	<td>
          		<input name="Uagence" type="text" id="Uagence" value="<?=@$Uagence;?>" style="width:98%">
          	</td>
          	<th width="17%" scope="row"  >Numéro compte :</th>
            <td width="40%"><input name="UnCompte" type="text" id="UnCompte" value="<?=@$UnCompte;?>" style="width:98%"></td>
          </tr>
          <tr>
          	<th width="17%" scope="row">IBAN :</th>
          	<td>
          		<input name="Uiban" type="text" id="Uiban" value="<?=@$Uiban;?>" style="width:98%">
          	</td>
          	<th width="17%" scope="row"  >BIC :</th>
            <td width="40%"><input name="Ubic" type="text" id="Ubic" value="<?=@$Ubic;?>" style="width:98%"></td>
          </tr>
          <tr>
          	<th width="17%" scope="row">Taxe professionnelle :</th>
          	<td>
          		<input name="UtaxePro" type="text" id="UtaxePro" value="<?=@$UtaxePro;?>" style="width:98%">
          	</td>
          	<th width="17%" scope="row"  >Identifiant fiscal :</th>
            <td width="40%"><input name="UifCode" type="text" id="UifCode" value="<?=@$UifCode;?>" style="width:98%"></td>
          </tr>
          <tr><th width="17%" scope="row">RC :</th>
          	<td>
          		<input name="UrcCode" type="text" id="UrcCode" value="<?=@$UrcCode;?>" style="width:98%">
          	</td>
          	<th width="17%" scope="row"  >ICE :</th>
            <td width="40%"><input name="Upatente" type="text" id="Upatente" value="<?=@$Upatente;?>" style="width:98%;display: none">
            <input name="UiceCode" type="text" id="UiceCode" value="<?=@$UiceCode;?>" style="width:98%"></td>
            
          </tr>
          <tr>
          	<th width="17%" scope="row"  >N° Swift : </th>
            <td  width="27%"><input name="UnSiret" type="text" id="UnSiret" value="<?=@$UnSiret;?>" style="width:98%"></td>
            <th>&nbsp;</th>
            <td><input type="submit" name="enregistrer" id="enregistrer" value="Enregistrer" style="float:right" class="btn btn-default"></td>
          </tr>
          <tr>
            <th scope="row"  >&nbsp;</th>
            <td>&nbsp;</td>
            <td colspan="2">&nbsp;</td>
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
		Unom = $("#Unom").val();
		UnSiret = $("#UnSiret").val();
		Urib = $("#Urib").val();
		UidAuto = $("#UidAuto").val();
		Uadresse = $("#Uadresse").val();
		Uemail = $("#Uemail").val();
		Utel = $("#Utel").val();
		Utype = $("#Utype").val();
		Urepresentant = $("#Urepresentant").val();
		Uagence = $("#Uagence").val();
		Udomiciliation = $("#Udomiciliation").val();
		UnCompte = $("#UnCompte").val();
		Uiban = $("#Uiban").val();
		Ubic = $("#Ubic").val();
		UtaxePro = $("#UtaxePro").val();
		UifCode = $("#UifCode").val();
		Upatente = $("#Upatente").val();
		UrcCode = $("#UrcCode").val();
		UiceCode = $("#UiceCode").val();
		UnDocument = $("#UnDocument").val();
		UtypeDocument = $("#UtypeDocument").val();
		$.post("configuration/ajax/contractuel.ajax.php", 
		{idModif : idModif,Unom:Unom,Uadresse:Uadresse,Uemail:Uemail,Utel:Utel,Utype:Utype,Urepresentant:Urepresentant,
		 Uagence:Uagence,UnCompte:UnCompte,Uiban:Uiban,Ubic:Ubic,UtaxePro:UtaxePro,UifCode:UifCode,Upatente:Upatente,
		 UrcCode:UrcCode,UiceCode:UiceCode,UnSiret:UnSiret,Urib:Urib,UidAuto:UidAuto,Udomiciliation:Udomiciliation,
		UtypeDocument:UtypeDocument,UnDocument:UnDocument} , 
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


});



</script>