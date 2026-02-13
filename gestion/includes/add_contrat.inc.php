<?php
ob_start();
session_start();
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//=========================
extract($_GET);
if(isset($idModif)){
	$query_modif=mysql_query("SELECT u.*,e.event2
								FROM contratContractuel u JOIN edition e ON e.id=u.idEdition
								WHERE u.id=".$idModif);
	if($user=mysql_fetch_object($query_modif)){
		$UidContractuel=($user->idContractuel);
		$UidContrat=($user->idContrat);
		$Umission=($user->mission);
		$UtypeHonoraire=($user->typeHonoraire);
		$Udebut_contrat=($user->debut_contrat);
		$Ufin_contrat=($user->fin_contrat);
		$Uduree=($user->duree);
		$Ujrs=($user->jrs);
		$UmontantBrut=($user->montantBrut);
		$UmontantNet=($user->montantNet);
		$Uedition=($user->edition);
		$Uedition_du=($user->edition_du);
		$Uedition_au=($user->edition_au);
		$Uedition_clm=($user->edition_clm);
		$Uedition_clm_du=($user->edition_clm_du);
		$Uedition_clm_au=($user->edition_clm_au);
		$Ufait_le=($user->fait_le);
		$Ufait_a=($user->fait_a);
		$UsignerDE=($user->signerDE);
		$UsignerTR=($user->signerTR);
		$UidDemandeur=($user->idCreate);
		$UidCreate=($user->idCreate);
		$Umad_nom=($user->mad_nom);
		$Umad_cin=($user->mad_cin);
		$UobservationDE=($user->observationDE);
		$UobservationTG=($user->observationTG);
		$Uindemnite_transport=($user->indemnite_transport);
		$Uindemnite_repas=($user->indemnite_repas);
		$idConvention=($user->idConvention);
		$UidDevise=($user->idDevise);
		$Uvalid=($user->valid);
		$MiseAdispo=($user->MiseAdispo);
		$UidEdition=($user->idEdition);
		$event2=($user->event2);
		/*$Usignataire1=($user->signataire1);
		$Usignataire2=($user->signataire2);
		$Usignataire3=($user->signataire3);*/
        
	}
}else{
	$Ufait_a='Rabat';
	$Usigner='Non';
}

if($_SESSION['util_gda_droit_devalider']==1 && $UsignerDE=='Oui'){
	$devalider_de=1;
}else $devalider_de=0;
?>
<style type="text/css">
	.coupe2{
		display: none;
	}
</style>
<form name="formulaire" id="formulaire" method="post">
      <table width="100%">
            
          <tr>
            <th style="width: 15%" scope="row"  >
				<select id="UeditionName" name="UeditionName" required style="width:100%;clear:right">
				<option value="">Edition</option>
				<?php
				$res_soc=mysql_query("SELECT id, concat(designation,' - ',annee) libelle
				FROM edition
				WHERE 1 ORDER BY libelle");
				$i=mysql_num_rows($res_soc);
				while($remplir=mysql_fetch_object($res_soc)){
					if($UidEdition==$remplir->id) $sel='selected'; else $sel='';
					?>
				<option value="<?=($remplir->id);?>" <?=($sel);?>>
				  <?=utf8_encode($remplir->libelle);?>
				  </option>
				<?php
						} ?>
          </select></th>
            <td  style="width: 35%">
          <input type="number" id="Uedition" name="Uedition" style="width: 10%" value="<?=$Uedition?>" />
            
			  Du 
			  <input name="Uedition_du" type="date" id="Uedition_du" value="<?=$Uedition_du;?>" style="width:36%">
				au
			  <input name="Uedition_au" type="date" id="Uedition_au" value="<?=$Uedition_au;?>" style="width:36%">
			  </td>
            <th  style="width: 15%"><span class="coupe2" id="LabCoupe2"><?=$event2?></span></th>
            <td  style="width: 35%;">
				
          <input type="number" id="UeditionCLM" name="UeditionCLM"  class="coupe2" style="width: 35%" value="<?=$Uedition_clm?>" />
			   <select id="UidDevise" name="UidDevise" required style="width:60%;clear:right">
				<option value="">Devise</option>
				<?php
				$res_soc=mysql_query("SELECT id, D_Intitule libelle
				FROM devise
				WHERE 1 ORDER BY libelle");
				$i=mysql_num_rows($res_soc);
				while($remplir=mysql_fetch_object($res_soc)){
					if($UidDevise==$remplir->id) $sel='selected'; else $sel='';
					?>
				<option value="<?=($remplir->id);?>" <?=($sel);?>>
				  <?=utf8_encode($remplir->libelle);?>
				  </option>
				<?php
						} ?>
          </select>
			  </td>
            </tr><tr>
            <th style="width: 15%" scope="row"  >Prestataire :
              <input type="hidden" name="idModif" id="idModif" value="<?=@$idModif;?>"></th>
            <td  style="width: 35%">
			  <select id="UidContractuel" name="UidContractuel" style="width:98%" required>
				<option value="">&nbsp;</option>
				<?php
				$res_soc=mysql_query("SELECT * FROM contractuel
				WHERE 1");
				$i=mysql_num_rows($res_soc);
				while($remplir=mysql_fetch_object($res_soc)){
					if($UidContractuel==$remplir->id) $sel='selected'; else $sel='';
					?>
				<option value="<?=($remplir->id);?>" <?=($sel);?>>
				  <?=($remplir->nom);?>
				  </option>
				<?php
						} ?>
          </select>
			  </td>
            <th  style="width: 15%" scope="row"  >Type contrat :</th>
            <td  style="width: 35%">
			  <select id="UidContrat" name="UidContrat" style="width:100%"  required>
            <option value="">&nbsp;</option>
            <?php

			$res_soc=mysql_query("SELECT * FROM type_contrat
			ORDER By nomContrat");
			$i=mysql_num_rows($res_soc);
			while($remplir=mysql_fetch_object($res_soc)){
				if($UidContrat==$remplir->id) $sel='selected'; else $sel='';
				?>
			<option value="<?=($remplir->id);?>" <?=$sel?>>
			  <?=($remplir->nomContrat);?>
			  </option>
			<?php
					} ?>
          </select>
			  </td>
            </tr>
            <tr>
            <th scope="row"  >Mission :
            <td><input name="Umission" type="text" required  id="Umission" value="<?=$Umission;?>" style="width:98%"></td>
            <th scope="row"  >Type honoraire :</th>
            <td >
				<select required id="UtypeHonoraire" style="width:100%">
					<option value=""></option>
					<option value="forfaitaire" <?=($UtypeHonoraire=='forfaitaire')?'selected':''?>>forfaitaire</option>
					<option value="journalier" <?=($UtypeHonoraire=='journalier')?'selected':''?>>journalier</option>
					<option value="mensuel" <?=($UtypeHonoraire=='mensuel')?'selected':''?>>mensuel</option>
				</select>
				</td>
            </tr>
          <tr>
            <th scope="row"  >Date début :
            <td>
				<input name="Udebut_contrat" type="date" required  id="Udebut_contrat" value="<?=$Udebut_contrat;?>" style="width:98%">
			  </td>
            <th scope="row"  >Fin contrat:</th>
            <td ><input name="Ufin_contrat" type="date" required id="Ufin_contrat" value="<?=$Ufin_contrat;?>" style="width:100%"></td>
            </tr>
		  <tr>
            <th scope="row"  >Durée (Mois/Jrs) :
            <td >
			  <input name="Uduree" type="number"   id="Uduree" value="<?=$Uduree;?>" style="width:50%">
			  <input name="Ujrs" type="number"   id="Ujrs" value="<?=$Ujrs;?>" style="width:48%">
		    </td>
            <th scope="row" ><input type="checkbox" name="MiseAdispo" id="MiseAdispo" <?=($MiseAdispo=='Oui')?'checked':'';?>>
				<label for="MiseAdispo">Personne mise à dispo :</label> </th>
            <td >
				<input name="Umad_nom" type="text" id="Umad_nom" value="<?=$Umad_nom;?>" style="width:98%">
			  </td>
        </tr>
		  <tr>
			  <th scope="row"  >Montant brut / HT :</th>
            <td >
				<input name="UmontantBrut" type="number" step="any" id="UmontantBrut" required value="<?=$UmontantBrut;?>" style="width:98%"></td>
            <!--<th scope="row">indemnités de repas :
            <td width="21%">
				<input name="Uindemnite_repas" type="number" step="any" required  id="Uindemnite_repas" value="<?=$Uindemnite_repas;?>" style="width:98%">
		    </td>-->
            <th scope="row">Montant net / TTC :</th>
            <td ><input name="UmontantNet" type="number" step="any" id="UmontantNet" required value="<?=$UmontantNet;?>" style="width:100%"></td>
        </tr><tr>
            <th scope="row"  >Fait le :
            <td width="21%">
				<input name="Ufait_le" type="date" required  id="Ufait_le" value="<?=$Ufait_le;?>" style="width:98%">
		    </td>
		  <th scope="row" >Fait à :</th>
              <td width="21%" align="left" ><input name="Ufait_a" type="text" id="Ufait_a" required value="<?=$Ufait_a;?>" style="width:100%"></td>
            <!--<th scope="row">indemnités de transport :</th>
            <td ><input name="Uindemnite_transport" type="number" step="any" id="Uindemnite_transport" required value="<?=$Uindemnite_transport;?>" style="width:100%"></td>-->
        </tr>
		  <tr>
			<th scope="row">Observation T.G :</th>
			<td ><textarea name="UobservationTG" <?=($_SESSION['util_gda_signataire']!='tg')?'disabled="disabled"':'';?> id="UobservationTG" placeholder="Observation du T.G" style="width:98%;height:35px"><?=$UobservationTG;?></textarea></td>
			<th>Observation D.E</th>
			<td>
			<textarea id="UobservationDE" <?=($_SESSION['util_gda_signataire']!='de')?'disabled="disabled"':'';?> placeholder="Observation du D.E" style="width:98%;height:35px"><?=$UobservationDE;?></textarea>
			</td>
		  </tr>
            <!--<tr>
              <th scope="row" >Fait à :</th>
              <td width="21%" align="left" ><input name="Ufait_a" type="text" id="Ufait_a" required value="<?=$Ufait_a;?>" style="width:98%"></td>
              <th scope="row">Origine / Convention :</th>
              <td width="23%"  >
				  <select id="UidConvention" name="UidConvention" style="width:60%;clear:right">
				<option value="">&nbsp;</option>
				<?php
				$res_soc=mysql_query("SELECT id, CONCAT(pays,' ',type) pays 
				FROM convention
				WHERE 1 ORDER BY pays");
				$i=mysql_num_rows($res_soc);
				while($remplir=mysql_fetch_object($res_soc)){
					if($idConvention==$remplir->id) $sel='selected'; else $sel='';
					?>
				<option value="<?=($remplir->id);?>" <?=($sel);?>>
				  <?=utf8_encode($remplir->pays);?>
				  </option>
				<?php
						} ?>
          </select>
				 </td>
          </tr>--><!--<tr>
              <th scope="row" ><em>Mise à disposition</em> - Nom :</th>
              <td width="21%" align="left" >
<input name="Umad_nom" type="text" id="Umad_nom" value="<?=$Umad_nom;?>" style="width:98%">
</td>
              <th scope="row">C.I.N :</th>
              <td width="23%"  ><input name="Umad_cin" type="text" id="Umad_cin" value="<?=$Umad_cin;?>" style="width:98%"></td>
          </tr>-->
            <tr>
              <td colspan="3" scope="row" style="text-align: right" >
                <label for="validerFA" id="valider_cont_en">
			<?php
			 if($_SESSION['util_gda_respAdministratif']=='1'  && $Uvalid=='Non' && $idModif!=''){
			 ?>
			<div id="valider" class="button adroite">
               <input type="image" src="<?=URL_APP?>images/valide.png"  tabindex="0"  align="absmiddle" style="margin-right:5px" form="formulaire_v"> Valider
            </div>
			  <?php
			 }	
			/* elseif($_SESSION['util_gda_signataire']=='tg' && $UsignerTR=='Non' && $Uvalid=='Oui' && $idModif!=''){
			 ?>
			<div id="validerBC" class="button adroite">
               <input type="image" src="<?=URL_APP?>images/valide.png"  tabindex="0"  align="absmiddle" style="margin-right:5px" form="formulaire_v"> Signer
            </div>
			 <?php
			 }*/
					elseif($_SESSION['util_gda_signataire']=='de' && $Uvalid=='Oui' && $UsignerDE=='Non'  && $idModif!='' ){
                 
			 ?>
			<div id="validerBC" class="button adroite">
               <input type="image" src="<?=URL_APP?>images/valide.png"  tabindex="0"  align="absmiddle" style="margin-right:5px" form="formulaire_v"> Signer
            </div>
			 <?php
                 
             }elseif($_SESSION['util_gda_respAdministratif']=='1' && $UsignerDE=='Non' &&  $Uvalid=='Oui'  && $idModif!='' ){
                 
			 ?>
			<div id="deValider" class="button adroite">
               <input type="image" src="<?=URL_APP?>images/valide.png"  tabindex="0"  align="absmiddle" style="margin-right:5px" form="formulaire_v"> Dévalider
            </div>
			 <?php
                 
             }
			 if( $Uvalid=='Non' && $idModif!='' && $UidCreate==$_SESSION['util_gda_idUser']){
			 ?>
			<div  class="button adroite" id="email_notify">
				<img src="<?=URL_APP;?>images/email.png" align="absmiddle" style="margin-right:5px"> Notifier
			</div>
			  <?php
			 }
                    //&& ($_SESSION['util_gda_signataire']==2 || $_SESSION['util_gda_idUser']==$UidDemandeur)
			if($idModif!='')
			{
				 ?>
			 <div class="button adroite"  id="Imprimer">
	        <img src="<?=URL_APP;?>images/print.png" align="absmiddle" style="margin-right:5px"> Imprimer
	 		</div>
			 <?php
			 }
					// || $_SESSION['util_gda_signataire']=='tg'  Test si le tresorier pour donner la main de notifier
				if($idModif!='' && ($_SESSION['util_gda_signataire']=='de')){
			 ?>
			<div  class="button adroite" id="Notifier">
				<img src="<?=URL_APP;?>images/email.png" align="absmiddle" style="margin-right:5px"> Notifier
			</div>
			  <?php
			 }
			 ?>
			<?php
			if($devalider_de==1){
			?>
				<div  class="button adroite devalider_de">
				<img src="<?=URL_APP;?>images/devalider.png" align="absmiddle" style="margin-right:5px"> Dévalider DA
				</div>
			<?php
			}
	?>	
        </label>
                </td>
              <td  >
                  
                  <?php
				if($idModif!=''){
				?>
            		<input type="button" value="Details..." id="press"   class="btn btn-default adroite"/>
				<?php
				}
				?> <?php
					if(($Uvalid=='Non' && $UidCreate==$_SESSION['util_gda_idUser'] && $idModif!='' ) || $idModif=='')
					{
						 ?>
					<input type="submit" name="enregistrer" id="enregistrer" value="Enregistrer" class="btn btn-default adroite">
			  <?php
					}
				?> </td>
            </tr>
            
          </table>
    <div id="MyDiv">
		<div class="ajout_inc">
		<div class="info_upload">
		Max : 10 fichiers,  taille <= 500KB (pdf et images)
		</div>
			<?php
			
		//if($_SESSION['util_gda_signataire']==2 || $UidCreate==$_SESSION['util_gda_idUser']){
			?>
		<div id="box-upload">
		</div>
			<?php
		//}
			?>
		<table>
		<tr>
		<th style="text-align:left;width:90%">
		Nom
		</th>
		<th colspan="2" style="text-align:left;width:10%"></th>
		</tr>
		<tbody id="donnees_telechargements">
		</tbody>
		</table>
		</div>	
	</div>
    </form>
    <table id="tableD" style="margin-left:auto;margin-right:auto;padding: 5px;width:100%">
    	<tr >
    		<td style="width:50%;vertical-align: top">
    			<table width="100%" id="liste">
    				<tr>
    					<th style="width: 85%">Interlocuteurs / Résponsable</th>
    					<th colspan="2">
							<form id="frm_lignesP">
								<input type="hidden" id="idLigneP">
							</form>
						</th>
    				</tr>
					<?php
					if($Uvalid=='Non' || $idModif=='')
					{
					?>
    				<tr>
    					<td>
							<select style="width:100%" id="utilisateurP" name="utilisateurP" form="frm_lignesP" required>
								<option value=""></option>
								<?php
								$res_soc=mysql_query("SELECT * FROM utilisateur
								WHERE signataire IN ('de','tg') OR resp=1");
								$i=mysql_num_rows($res_soc);
								while($remplir=mysql_fetch_object($res_soc)){
									?>
								<option value="<?=($remplir->id);?>" <?=($sel);?>>
								  <?=($remplir->nom);?>
								  </option>
								<?php
									}
								?>
							</select>
						</td>
    					<td>
							<input type="image" src="images/save.png" title="Valider" form="frm_lignesP" >
						</td>
    					<td>
						<img src="images/cancel.png"  id="annulerModifP" title="Annuler (RAZ)" style="display:none;cursor:pointer">
						</td>
    				</tr>
					<?php
					}
					?>
					<tbody id="lstPrestations">
					<tr>
						<td colspan="3" class="liste_info">
            				<img src="<?=URL_APP?>images/grid.task.gif" align="absmiddle"> Liste vide
						</td>
					</tr>
					</tbody>
    			</table>
    		</td>
    		<td style="width:50%;vertical-align: top">
    			<table width="100%" id="liste">
    				<tr>
    					<th style="width: 85%">Echeanciers</th>
    					<th colspan="2">
							<form id="frm_lignesE">
								<input type="hidden" id="idLigneE">
							</form>
						</th>
    				</tr>
					<?php
					if($Uvalid=='Non' || $idModif=='')
					{
					?>
    				<tr>
    					<td><input style="width:100%" type="text" id="designationE" name="designationE" form="frm_lignesE" required></td>
    					<td>
							<input type="image" src="images/save.png" title="Valider" form="frm_lignesE" ></td>
    					<td>
						<img src="images/cancel.png"  id="annulerModifE" title="Annuler (RAZ)" style="display:none;cursor:pointer">
						</td>
    				</tr>
					<?php
					}
					?>
				  <tbody id="lstEcheanciers">
					<tr>
						<td colspan="3" class="liste_info">
            				<img src="<?=URL_APP?>images/grid.task.gif" align="absmiddle"> Liste vide
						</td>
					</tr>
					</tbody>
					
    			</table>
    		</td>
    	</tr>
    </table>
    
<?php
   // echo 'mmmm'.$_SESSION['util_gda_histo'];
		$sql_h="SELECT h.operation,h.dateOperation,u.nom par,h.ipOperation ip
		FROM  tracedocument h JOIN utilisateur u ON u.id=h.idUser
		WHERE h.idDocument='$idModif'
		ORDER BY dateOperation DESC";
		$res_h=mysql_query($sql_h);
		echo mysql_error();
		$nbre_h=mysql_num_rows($res_h);
                              //   echo $_SESSION['util_gda_histo'];
	if($_SESSION['util_gda_histo']==1 && $nbre_h>0){
	?>
<div style="padding-top:7px;" class="ajout_inc">
<img src="images/preview.png" id="preview" /> Historique document
<table id="historique" style="width:45%">
	<tr><th>Date</th><th>Opération</th><th>Par</th><th>IP</th></tr>
	<tbody>
	<?php
		while($histo=mysql_fetch_object($res_h)){
			?>
		<tr>
		<td><?=DateFormatingN($histo->dateOperation)?></td>
		<td><?=($histo->operation)?></td>
		<td><?=($histo->par)?></td>
		<td><?=($histo->ip)?></td>
		</tr>
			<?php
		}
		?>
	</tbody>
</table>
</div>
	<?php
	}
	
	?>
<script language="javascript">
$(function(){
	//======select2
$('#UidContractuel').select2(
	{scrollAfterSelect:true});	
$('#UidConvention').select2(
	{scrollAfterSelect:true});	
	$("#UeditionName").select2(
	{scrollAfterSelect:true});	
//====Remplir listes
	chercherPrestations();
	chercherEcheanciers();
	UeditionCLM=$("#UeditionCLM").val();
	if(UeditionCLM!='0' && UeditionCLM!='') {
		$('.coupe2').show();
	}
$("#MyDiv").hide();
	$("#press").on('click',function() {
			var dis=$("#MyDiv").css('display');
			if(dis=="none"){
				$("#MyDiv").show('blind');
				$(this).attr('value','Masquer détails');
				chargerLignes();
			     initializer_upload();
			}
			else{
				$("#MyDiv").hide('blind');
				$(this).attr('value',' Détails... ');
			}

	});
	
$("#UeditionName").change(function(){
	idInfo=$(this).val();
	if(idInfo=='') return false;
	$.post("configuration/ajax/edition.ajax.php", 
	{idInfo:idInfo} , 
	function(data){
	if(data.erreur!=null && data.erreur!="" ){
			messageBox(data.erreur,'images/err.png','err');
		}	
		else {
				$('#Uedition').val(data.edition1);
				$('#Uedition_du').val(data.date_debut);
				$('#Uedition_au').val(data.date_fin);
			if(data.event2!='' && data.edition2!=0){
				$('.coupe2').show();
				$('#UeditionCLM').val(data.edition2);
				$('#LabCoupe2').html(data.event2);
				
			}else{
				$('.coupe2').hide();
				$('#UeditionCLM').val('');
				$('#LabCoupe2').html('');
			}
		}
	},"json");
				
});
$("#donnees_telechargements").on("click","[name=SupprimerTelech]",function(){
	id=this.id;
			if(confirm("Voulez vous vraiment supprimer le document : "+this.alt)){
				$.post("gestion/ajax/docs.contrat.ajax.php", 
				{idSupp:id} , 
				function(data){
				if(data.erreur!=null && data.erreur!="" ){
						messageBox(data.erreur,'images/err.png','err');
					}	
					else {
						messageBox(data.message,'images/valide.png','information');	
						chargerLignes();
					}
				},"json");
				
				}		
});

$("#deValider").click(function(){	
	idModif=$("#idModif").val();
	$.confirm({
			title:'Dé-Validation Contrat',
			text:"Dévalider le contrat encours?",
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');
				$.post("gestion/ajax/contrat.ajax.php", 
					{devalider:idModif} , 
					function(data){
					if((data.erreur!=null && data.erreur!='')){
						messageBox(data.erreur,'images/err.png','err');
					}	
					else {
						messageBox(data.message,'images/valide.png','information');	
						setTimeout(
						  function() 
						  {
							chercher('1','');
							$("#message").fadeOut('slow');
							$("#box-background").fadeOut('slow');
						  }, 5000);
					}	
	},"json");
}		//========end confirm
			});
});
$(".devalider_de").click(function(){
	idModif= $("#idModif").val();
	$.confirm({
		text:"Voulez vous vraiment dévalider cette contrat ?",
		confirm:function(button){

		messageBox('Patientez SVP...','../images/ajax.loader.gif','loading');
		$.post("gestion/ajax/devalidation.de.ajax.php", 
		{idModif:idModif,doc:'contrat'} ,
		function(data){
		if((data.erreur!=null && data.erreur!='')){
			messageBox(data.erreur,'../images/err.png','err');
		}	
		else {
			messageBox(data.message,'../images/valide.png','information');	
			setTimeout(
				  function() 
				  {
					chercher(1,'');
					$("#message").fadeOut('slow');
					$("#box-background").fadeOut('slow');
				  }, 2000);
		}	
		},"json");
		}
	});
});	
$("#valider").click(function(){	
	idModif=$("#idModif").val();
	$.confirm({
			title:'Validation Contrat',
			text:"Valider le contrat encours?",
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');
				$.post("gestion/ajax/contrat.ajax.php", 
					{valider:idModif} , 
					function(data){
					if((data.erreur!=null && data.erreur!='')){
						messageBox(data.erreur,'images/err.png','err');
					}	
					else {
						messageBox(data.message,'images/valide.png','information');	
						setTimeout(
						  function() 
						  {
							chercher('1','');
							$("#message").fadeOut('slow');
							$("#box-background").fadeOut('slow');
						  }, 5000);
					}	
	},"json");
}		//========end confirm
			});
});
	
	$(document).on('keyup',"[name=UcodeSignature]",function(e){
				if(e.keyCode==13){
					$(".confirm").click();
				}	
			});
$("#validerBC").click(function(){	
	idModif=$("#idModif").val();
	$.confirm({
			title:'Signature Contrat',
			text:"Voulez vous vraiment signer le contrat actuel?<br>"+
			'<strong style="color:green">Code signature :</strong>  <input type="text" name="UcodeSignature"/>',
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');
				codeSignature= $("input[name=UcodeSignature]").val();		
				$.post("gestion/ajax/contrat.ajax.php", 
					{codeSignature:codeSignature,signer:idModif} , 
					function(data){
				if((data.erreur!=null && data.erreur!='')){
					messageBox(data.erreur,'images/err.png','err');
                    return false;
				}	
				else {
					messageBox(data.message,'images/valide.png','information');	
					setTimeout(
					  function() 
					  {
						chercher('1','');
						$("#message").fadeOut('slow');
						$("#box-background").fadeOut('slow');
					  }, 5000);
				}	
	},"json");
}		//========end confirm
		
			});
		setTimeout(function(){
			$("input[name=UcodeSignature]").focus();
		},500)
});	
$("#Notifier").click(function(){	
	idModif=$("#idModif").val();
	observationDE=$("#UobservationDE").val();
	observationTG=$("#UobservationTG").val();
	$.confirm({
			title:'Notification',
			text:"Envoyer votre observation aux RA & RP?",
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');
				$.post("gestion/ajax/contrat.ajax.php", 
					{idNotifierAdmins:idModif,observationTG:observationTG,observationDE:observationDE} , 
					function(data){
					if((data.erreur!=null && data.erreur!='')){
						messageBox(data.erreur,'images/err.png','err');
					}	
					else {
						messageBox(data.message,'images/valide.png','information');	
						setTimeout(
						  function() 
						  {
							chercher('1','');
							$("#message").fadeOut('slow');
							$("#box-background").fadeOut('slow');
						  }, 5000);
					}	
	},"json");
}		//========end confirm
			});
});	
$("#email_notify").click(function(){	
	idModif=$("#idModif").val();
	$.confirm({
			title:'Notification',
			text:"Notifier le Responsable Administratif pour valider le contrat?",
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');
				$.post("gestion/ajax/contrat.ajax.php", 
					{idNotifier:idModif} , 
					function(data){
					if((data.erreur!=null && data.erreur!='')){
						messageBox(data.erreur,'images/err.png','err');
					}	
					else {
						messageBox(data.message,'images/valide.png','information');	
						setTimeout(
						  function() 
						  {
							chercher('1','');
							$("#message").fadeOut('slow');
							$("#box-background").fadeOut('slow');
						  }, 5000);
					}	
	},"json");
}		//========end confirm
			});
});	
$("#Imprimer").click(function(e){
		var w = screen.width;
		var h = screen.height;
		var idModif = $("#idModif").val();	
		window.open("gestion/pdf/contrat.pdf.php?fichier=contrat&idModif="+idModif,"Impression Contrat","menubar=no, status=no, scrollbars=yes, menubar=no, width="+w+", height="+h+"");	
	});
$("#formulaire").submit(function(){	
		//======================Test de date
		//var dtRegex = new RegExp(/\b\d{1,2}[\/]\d{1,2}[\/]\d{4}\b/);
		//var nbrRegex = new RegExp(/\b\d{1,4}\b/);
	idModif = $("#idModif").val();		
	UidContractuel = $("#UidContractuel").val();
	Uedition = $("#Uedition").val();
	UeditionCLM = $("#UeditionCLM").val();
	UidDevise = $("#UidDevise").val();
	UidContrat = $("#UidContrat").val();
	Umission = $("#Umission").val();
	UtypeHonoraire = $("#UtypeHonoraire").val();
	Udebut_contrat = $("#Udebut_contrat").val();
	Ufin_contrat = $("#Ufin_contrat").val();
	Uduree = $("#Uduree").val();
	Ujrs = $("#Ujrs").val();
	UmontantBrut = $("#UmontantBrut").val();
	Uedition_du = $("#Uedition_du").val();
	Uedition_au = $("#Uedition_au").val();
	UmontantNet = $("#UmontantNet").val();
	Ufait_le = $("#Ufait_le").val();
	Ufait_a = $("#Ufait_a").val();
	Umad_nom = $("#Umad_nom").val();
	Umad_cin = $("#Umad_cin").val();
	UidConvention = $("#UidConvention").val();
	Usignataire1 = $("#Usignataire1").val();
	Usignataire2 = $("#Usignataire2").val();
	Usignataire3 = $("#Usignataire3").val();
	Uindemnite_transport = $("#Uindemnite_transport").val();
	Uindemnite_repas = $("#Uindemnite_repas").val();
	UeditionName = $("#UeditionName").val();
	MiseAdispo=	$('input[type=checkbox][name=MiseAdispo]').is(':checked');
	MiseAdispo=(MiseAdispo==true)?'Oui':'Non';
	$.post("gestion/ajax/contrat.ajax.php", 
	{idModif : idModif,UidContractuel:UidContractuel,UidContrat:UidContrat,Umission:Umission,
	 UtypeHonoraire:UtypeHonoraire,Udebut_contrat:Udebut_contrat,Ufin_contrat:Ufin_contrat,UeditionCLM:UeditionCLM,
	 Uedition_du:Uedition_du,Uedition_au:Uedition_au,UidDevise:UidDevise,MiseAdispo:MiseAdispo,
	 Uedition:Uedition,UidConvention:UidConvention,Ujrs:Ujrs,
	 Uduree:Uduree,UmontantBrut:UmontantBrut,UmontantNet:UmontantNet,Ufait_le:Ufait_le,Ufait_a:Ufait_a,
    Usignataire1:Usignataire1,Usignataire2:Usignataire2,Usignataire3:Usignataire3,Umad_nom:Umad_nom,Umad_cin:Umad_cin,
    Uindemnite_repas:Uindemnite_repas,Uindemnite_transport:Uindemnite_transport,UeditionName:UeditionName} , 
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
	//$(".anim").fadeOut('slow');
	return false;
	});
//=====Details
$('#lstPrestations').on('click',"[name=ModifierP]",function(){
		idL=this.id;
		$("#idLigneP").val(idL);
		$("#annulerModifP").css("display","inline-block");	
		modifierPrestations(idL);
});	
$('#lstEcheanciers').on('click',"[name=ModifierE]",function(){
		idL=this.id;
		$("#idLigneE").val(idL);
		$("#annulerModifE").css("display","inline-block");	
		modifierEcheanciers(idL);
});
							
$('#lstPrestations').on('click',"[name=SupprimerP]",function(){
	id=this.id;
			$.confirm({
			text:"Voulez vous vraiment supprimer la ligne : "+this.alt+"?",
			confirm:function(button){
				$.post("gestion/ajax/prestations.ajax.php", 
				{idSupp:id}, 
				function(data){
				if(data.erreur!=null && data.erreur!="" ){
					messageBox(data.erreur,'images/err.png','err');
				}	
				else {
					messageBox(data.message,'images/valide.png','information');
					$("[name=utilisateurP]").val('');
					chercherPrestations();
					}
				},"json");	}		
			});
});								
$('#lstEcheanciers').on('click',"[name=SupprimerE]",function(){
	id=this.id;
			$.confirm({
			text:"Voulez vous vraiment supprimer la ligne : "+this.alt+"?",
			confirm:function(button){
				$.post("gestion/ajax/echeanciers.ajax.php", 
				{idSupp:id}, 
				function(data){
				if(data.erreur!=null && data.erreur!="" ){
					
					messageBox(data.erreur,'images/err.png','err');
				}	
				else {
					messageBox(data.message,'images/valide.png','information');
					chercherEcheanciers();
					$("[name=designationE]").val('');
					}
				},"json");	}		
			});
});	
	
$("#annulerModifP").click(function(){
	$("[name=utilisateurP]").val('');
	$("#idLigneP").val('');
	$(this).css('display','none');
	
});
$("#annulerModifE").click(function(){
	$("[name=designationE]").val('');
	$("#idLigneE").val();
	$(this).css('display','none');
});
$("#frm_lignesE").submit(function(){	
	idModif=$("#idModif").val();
	if(idModif==''){
		messageBox("Enregistrer le contrat d'abord!",'images/err.png','err');
		return false;
		}
	idLigneE=$("#idLigneE").val();
	designationE=$("#designationE").val();
	$.post("gestion/ajax/echeanciers.ajax.php", 
		{idModif:idModif,idLigneE:idLigneE,designationE:designationE} , 
		function(data){
			if((data.erreur!=null && data.erreur!='')){
				messageBox(data.erreur,'images/err.png','err');
			}	
			else {
				messageBox(data.message,'images/valide.png','information');
				chercherEcheanciers();
				$("[name=designationE]").val('');$("#idLigneE").val('');
				}	
	},"json");
return false;
});
$("#frm_lignesP").submit(function(){	
	idModif=$("#idModif").val();
	if(idModif==''){
		messageBox("Enregistrer le contrat d'abord!",'images/err.png','err');
		return false;
		}
	idLigneP=$("#idLigneP").val();
	utilisateurP=$("#utilisateurP").val();
	$.post("gestion/ajax/prestations.ajax.php", 
		{idModif:idModif,idLigneP:idLigneP,utilisateurP:utilisateurP} , 
		function(data){
			if((data.erreur!=null && data.erreur!='')){
				messageBox(data.erreur,'images/err.png','err');
			}	
			else {
				messageBox(data.message,'images/valide.png','information');
				chercherPrestations();
				$("[name=utilisateurP]").val('');
                $("#idLigneP").val('');
				}	
	},"json");
return false;
});
	
});
function chercherPrestations(){
	id=$("#idModif").val();
	if(id==''){
		loadingTable(3,'Liste vide!','images/grid.task.gif','#lstPrestations');
		return false;
		}
		loadingTable(3,'Patientez svp ..','images/ajax.loader.gif','#lstPrestations');
		$.post("gestion/ajax/prestations.ajax.php",
		{liste:id},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				messageBox(data.erreur,'images/err.png','err');
				}
			else{
				$("#lstPrestations").empty().append(data.lignes).hide().fadeIn('slow');
				}
			},"json");
	}
function chercherEcheanciers(){
	id=$("#idModif").val();
	if(id==''){
		loadingTable(3,'Liste vide!','images/grid.task.gif','#lstEcheanciers');
		return false;
		}
		loadingTable(3,'Patientez svp ..','images/ajax.loader.gif','#lstEcheanciers');
		$.post("gestion/ajax/echeanciers.ajax.php",
		{liste:id},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				messageBox(data.erreur,'images/err.png','err');
				}
			else{
				$("#lstEcheanciers").empty().append(data.lignes).hide().fadeIn('slow');
				}
			},"json");
	}
function modifierPrestations(idL){
	$.post("gestion/ajax/prestations.ajax.php",
		{idInfo:idL},
		function(data){	
			$("#idLigneP").val(data.id);
			$("[name=utilisateurP]").val(data.utilisateurP);
		},"json");
}
function modifierEcheanciers(idL){
	$.post("gestion/ajax/echeanciers.ajax.php",
		{idInfo:idL},
		function(data){	
			$("#idLigneE").val(data.id);
			$("[name=designationE]").val(data.designationE);
		},"json");
}

function chargerLignes(){
	
		id=$("#idModif").val();
		if(id=='') {
			
		$("#donnees_telechargements").empty().append('<tr><td colspan="3" align="center"><img src="images/grid.task.gif" style="vertical-align:middle" >Aucun fichier</td></tr>').hide().fadeTo(700,1);
			return false;
		}
		$("#donnees_telechargements").empty().append('<tr><td colspan="3" align="center"><img src="images/ajax.loader.gif" align="absmiddle" > Chargement</td></tr>').hide().fadeTo(700,1);
		$.post("gestion/ajax/docs.contrat_list.ajax.php",
		{idBL:id
		},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				messageBox(data.erreur,'images/err.png','err');
			}	
			else{
					$("div.ajout_inc #nbreEnr").empty().append(data.nbreEnre+' document(s) ').hide().fadeIn('slow');
					$("#donnees_telechargements").empty().append(data.lignes).hide().fadeIn('slow');
				}
			
			},"json");
	
	
	
	}
function initializer_upload(){
	//alert();
		idModif=$("#idModif").val();	
		if(idModif!=''){
		//alert(idModif);
		$("#box-upload").empty().append('<div id="docuploader">Télécharger<br></div>');
		$("#docuploader").uploadFile({
			url:"gestion/ajax/docs.contrat.upload.php?idModif="+idModif,
			allowedTypes:"png,gif,jpg,jpeg,pdf,xls,xlsx,doc,docx,ppt,pptx,txt",
			fileName:"myupload",
			maxFileSize: 1024000,
			returnType:"json",
			multiple: false,
			onSuccess:function(files,data,xhr)
			{
			   if(data.erreur!='' && data.erreur!=null){
				messageBox(data.erreur,'images/err.png','err');
			   }
			   else if(data.filename!='' && data.filename!=null){
				   	chargerLignes();			   
				   }
			}
		});
		}
	
	}
</script>