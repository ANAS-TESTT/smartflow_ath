<?php
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//=========================
extract($_GET);
if(isset($idModif)){
	$query_modif=mysql_query("SELECT u.*
								FROM utilisateur u
								WHERE u.id=".$idModif);
	if($user=mysql_fetch_object($query_modif)){
		$Unom=$user->nom;
		$Uemail=$user->email;
		$Ulogin=$user->login;
		$Upasse=$user->pass;
		$Uprofile=$user->profile;
		$Uste=$user->idSociete;
		$Udepartement=$user->idDepartement;
		$Usupp=$user->supp;
		$Udesactive=$user->desactive;
		$Usignataire=$user->signataire;
		$Ufonction=$user->fonction;
		$Uvalidation=$user->validation;
		$histo=$user->histo;
		$Uresp=$user->resp;
		$Ucode_signature=$user->code_signature;
		$signerParResp=$user->signerParResp;
		$Uresponsable=$user->responsable;
		$UcontroleGestion=$user->controleGestion;
		$UresponsableStock=$user->responsableStock;
		$UrespAdministratif=$user->respAdministratif;
		$Ucollaborateur=$user->collaborateur;
		$Usignature=$user->fichier_signature;
		$UcategorieP=$user->idCategoriePersonnel;
		$Udevalider=$user->devaliderDocSigne;
	}
}
?>
<form name="formulaire" id="formulaire" method="post">
      <table width="100%">
          <tr>
            <th scope="row" width="21%">Nom complet :
              <input type="hidden" name="idModif" id="idModif" value="<?=@$idModif;?>"></th>
            <td width="32%"><label for="commentaire"></label>
              <input name="Unom" type="text" id="Unom" value="<?=@$Unom;?>" style="width:98%" required></td>
            <th width="18%" scope="row">E-mail :</th>
            <td width="29%"><input name="Uemail" type="text" id="Uemail" value="<?=@$Uemail;?>" style="width:98%"></td>
            </tr>
          <tr>
            <th scope="row" >Login :</th>
            <td>
              <input name="Ulogin" type="text" id="Ulogin" value="<?=@$Ulogin;?>" style="width:98%" required>
            </td>
              <th scope="row">Mot de passe : <span style="display:none"><?=@$Ucode_signature;?></span></th>
            <td><input name="Upass" type="text" id="Upass" value="<?=@$Upass;?>" style="width:98%"></td>
        </tr>
          <tr>
            <th scope="row" >Profile :</th>
            <td>
            	<select name="Uprofile" id="Uprofile" style="width:44%" required>
                <option value=""> :: Choisir :: </option>
                <?php
					$query_profile=mysql_query("SELECT p.*
									FROM profile p
									");
					while($profile=mysql_fetch_object($query_profile)){
						if($profile->id==$Uprofile) $sel='SELECTED'; else $sel='';
				?>
                	<option value="<?=$profile->id;?>" <?=$sel;?>><?=$profile->nomProfile;?></option>
				<?php
					}
				?>
                </select>
            	<select name="Ucollaborateur" id="Ucollaborateur" style="width:53%">
                <option value=""> :: Collaborateur :: </option>
                <?php
					$query_profile=mysql_query("SELECT p.CO_No,CONCAT(p.CO_Nom,' ',CO_Prenom)  nom
									FROM collaborateur p
									ORDER BY nom
									");
					while($profile=mysql_fetch_object($query_profile)){
						if($profile->CO_No==$Ucollaborateur) $sel='SELECTED'; else $sel='';
				?>
                	<option value="<?=$profile->CO_No;?>" <?=$sel;?>><?=$profile->nom;?></option>
				<?php
					}
				?>
                </select>
            </td>
            <th >Societe : </th>
            <td >
            <select name="Uste" id="Uste" style="width:98%" required>
                <option value=""> :: Choisir :: </option>
                <?php
					$query_dne=mysql_query("SELECT d.*
									FROM societe d
									");
					while($dne=mysql_fetch_object($query_dne)){
						if($dne->id==$Uste) $sel='SELECTED'; else $sel='';
				?>
                	<option value="<?=$dne->id;?>" <?=$sel;?>><?=$dne->RS;?></option>
				<?php
					}
				?>
                </select>
            </td>
        </tr>
        <tr>
            <th scope="row" >Rôle :</th>
            <td>
            	<select name="Usignataire" id="Usignataire" style="width:98%" >
					<option value=""> :: Choisir :: </option>
					<option value="de" <?php if($Usignataire=='de') echo 'selected';?>>Directeur Exécutif</option>
					<option value="tg" <?php if($Usignataire=='tg') echo 'selected';?>>Trésorier Général</option>
                </select>
            </td>
            <th>
            Fonction
           </th>
            <td>
            <input name="Ufonction" type="text" id="Ufonction" value="<?=@$Ufonction;?>" style="width:98%" required></td>
        </tr>
		<tr>
			<th scope="row" >Categorie Personnel :</th>
            <td>
            	<select name="UcategorieP" id="UcategorieP" style="width:98%" >
						<option value=""> :: Choisir :: </option>					
					<?php
						$rs_cat_personnel = mysql_query("SELECT * FROM categorie_personnel");
						while($cat = mysql_fetch_object($rs_cat_personnel)){
							$sel = ($UcategorieP == $cat->id) ? 'selected' : '';
					?>
						<option value="<?=$cat->id?>" <?=$sel?>><?=$cat->designation?></option>
						
					<?php }?>
                </select>
            </td>
		 </tr>
        <tr>
            <th scope="row" >Pôle :</th>
            <td scope="row" >
            <select name="Udepartement" required id="Udepartement" style="width:58%">
              <option value=""> :: Choisir :: </option>
              <?php
					$query_dep=mysql_query("SELECT p.*
									FROM departement p
									ORDER BY designation
									");
					
					while($departement=mysql_fetch_object($query_dep)){
						if($departement->id==$Udepartement) $sel='SELECTED'; else $sel='';
				?>
              <option value="<?=$departement->id;?>" <?=$sel;?>>
                <?=$departement->designation;?>
              </option>
              <?php
					}
				?>
            </select>
				<input type="text" name="Usignature" id="Usignature" value="<?=$Usignature?>" style="width: 39%" placeholder="Signature">
            </td>
            <td colspan="2" scope="row" >
            <?php

            $sql="SELECT s.* ,su.idSoc,su.idUser

			FROM societe s LEFT JOIN societe_utilisateur su ON (s.id=su.idSoc

			AND ( su.idUser='$idModif' OR su.idUser IS null ))

			";

			$res=mysql_query($sql);

			while($ret=mysql_fetch_object($res)){

				if($idModif==$ret->idUser) $ch='checked'; else $ch='';

				?>

              <label  style="font-weight:bold;">
              <input type="checkbox" value="<?=$ret->id;?>" name="lessoc" <?=$ch;?>> <?=$ret->RS;?>
              </label>
              &nbsp;&nbsp;
                <?php
				}
			?></td>
        </tr>
          <tr>
            <th scope="row" valign="middle" colspan="2">
                
			  <input type="checkbox" name="signerParResp" id="signerParResp" <?=($signerParResp=='Oui')?'checked':''?>> <label for="signerParResp">Signer par responsable
                <select name="Uresponsable" id="Uresponsable" style="width:200px">
                <option value=""> :: Choisir :: </option>
                <?php
					$query_users=mysql_query("SELECT d.*
									FROM utilisateur d WHERE resp=1
									");
					while($users=mysql_fetch_object($query_users)){
						if($users->id==$Uresponsable) $sel='SELECTED'; else $sel='';
				?>
                	<option value="<?=$users->id;?>" <?=$sel;?>><?=$users->nom;?></option>
				<?php
					}
				?>
                </select>
                
                </label> 
			  <input type="checkbox" name="histo" id="histo" <?=($histo==1)?'checked':''?>> <label for="histo">Voir historique des documents</label> 
			  </th>

            <td colspan="2" align="left" >

            <span style="float:left">

             <label style="font-weight:bold;"><input type="checkbox" name="supp" id="supp"  <?php if($Usupp==1) echo 'checked="checked"' ?> /> Super Admin </label>

            <label style="font-weight:bold;"><input type="checkbox" name="desactive" id="desactive"  <?php if($Udesactive==1) echo 'checked="checked"' ?>   /> Désactivé </label>

            <label style="font-weight:bold;"><input type="checkbox" name="validation" id="validation"  <?php if($Uvalidation==1) echo 'checked="checked"' ?>   /> Validation DA</label>
            <label style="font-weight:bold;">
                <input type="checkbox" name="resp" id="resp"  <?php if($Uresp==1) echo 'checked="checked"' ?>/> 
                Résponsable </label>

            <br>
				<label style="font-weight:bold;">
                <input type="checkbox" name="controleGestion" id="controleGestion"  <?php if($UcontroleGestion==1) echo 'checked="checked"' ?>/> 
                Contrôle de gestion
				</label>
				<label style="font-weight:bold;">
                <input type="checkbox" name="responsableStock" id="responsableStock"  <?php if($UresponsableStock==1) echo 'checked="checked"' ?>/> 
                Responsable de stock
				</label>
				<label style="font-weight:bold;">
                <input type="checkbox" name="respAdministratif" id="respAdministratif"  <?php if($UrespAdministratif==1) echo 'checked="checked"' ?>/> 
                Responsable Administratif
				</label>
				<label style="font-weight:bold;">
                <input type="checkbox" name="devalider" id="devalider"  <?php if($Udevalider==1) echo 'checked="checked"' ?>/> 
                Dévalider Doc
				</label>
            </span>

            <input type="submit" name="enregistrer" class="btn btn-default" id="enregistrer" value="Enregistrer" style="float:right">

              </td>

          </tr>

          </table>

    </form>

<script language="javascript">

$(function(){

	$("#formulaire").submit(function(){	
	idModif = $("#idModif").val();		
	Unom = $("#Unom").val();		
	Uemail = $("#Uemail").val();		
	Ulogin = $("#Ulogin").val();		
	Upass = $("#Upass").val();		
	Uprofile = $("#Uprofile").val();
	Udepartement = $("#Udepartement").val();
	Usignature = $("#Usignature").val();
	Uresponsable = $("#Uresponsable").val();
	Uste = $("#Uste").val();
	UcategorieP = $("#UcategorieP").val();
	Ufonction = $("#Ufonction").val();
	Usignataire = $("#Usignataire").val();
	Ucollaborateur = $("#Ucollaborateur").val();
	sp=	$('input[type=checkbox][name=supp]').is(':checked');
	histo=	$('input[type=checkbox][name=histo]').is(':checked');
	histo=(histo==true)?'1':'0';
	signerParResp=	$('input[type=checkbox][name=signerParResp]').is(':checked');
	signerParResp=(signerParResp==true)?'1':'0';
	resp=	$('input[type=checkbox][name=resp]').is(':checked');
	resp=(resp==true)?'1':'0';
	responsableStock=	$('input[type=checkbox][name=responsableStock]').is(':checked');
	responsableStock=(responsableStock==true)?'1':'0';
	respAdministratif=	$('input[type=checkbox][name=respAdministratif]').is(':checked');
	respAdministratif=(respAdministratif==true)?'1':'0';
	controleGestion=	$('input[type=checkbox][name=controleGestion]').is(':checked');
	controleGestion=(controleGestion==true)?'1':'0';
	devalider=	$('input[type=checkbox][name=devalider]').is(':checked');
	devalider=(devalider==true)?'1':'0';
		
	
	if(sp==true)
	{
		Usupp='1';}
	else{
		Usupp='0';
		}
	de=	$('input[type=checkbox][name=desactive]').is(':checked');
	if(de==true)
	{
		Udesactive='1';}
	else{
		Udesactive='0';
		}
	valid=	$('input[type=checkbox][name=validation]').is(':checked');
	if(valid==true)
	{
		Uvalidation='1';}
	else{
		Uvalidation='0';
		}
	if(Upass=='' && idModif==''){
		messageBox("Veuillez saisir un mot de passe pour l'utilisateur SVP!!",'images/err.png','err');
		return false;
		}

nbr_chk=$("input[name=lessoc]:checked").length;
			if(nbr_chk>0){
				//=================== Confirmation de la suppression
				var i=0;
				var lessoc='';
				//=================== boucle sur les checkbox coché et récuperation des valeurs (identifiants ernregistrements)
				$("input[name=lessoc]:checked").each( 
					function() { 
						i++;
						//=========== Affichage id
						lessoc+=$(this).attr('value');
						if(i<nbr_chk){ //==== séparation des valeurs par des virgules 
							lessoc+=',';
							}
					} 
				);// fin each checkbox
				}
				else{
				lessoc='';
				messageBox('Veuillez choisir les sociétés à gérer SVP!','images/err.png','err');
				return false;
				}
$.post("administration/ajax/users.ajax.php", 
	{idModif : idModif,Unom:Unom,Uemail:Uemail ,Ulogin:Ulogin,Upass:Upass,Uprofile:Uprofile,Usignature:Usignature,
	Udesactive:Udesactive,Usupp:Usupp,Uste:Uste,Usignataire:Usignataire,Ufonction:Ufonction,
	Udepartement:Udepartement,Uvalidation:Uvalidation,UcategorieP:UcategorieP,lessoc:lessoc,histo:histo,resp:resp,Ucollaborateur:Ucollaborateur,
     signerParResp:signerParResp,Uresponsable:Uresponsable,controleGestion:controleGestion,
	 responsableStock:responsableStock,respAdministratif:respAdministratif,devalider:devalider} , 
	function(data){
	if((data.erreur!=null && data.erreur!='')){
		messageBox(data.erreur,'images/err.png','err');
	}	
	else {
		messageBox(data.message,'images/valide.png','information');
		$("form#formulaire [type=text]").val('');
		$("form#formulaire [type=hidden]").val('');
		$("form#formulaire select").val('');
		$("form#formulaire input[type=checkbox]").removeAttr('checked');
		$("form#formulaire textarea").val('');
		chercher(1,"");
	}	
	},"json");
	//$(".anim").fadeOut('slow');
	return false;
	});
});
</script>