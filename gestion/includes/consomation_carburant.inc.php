<style>
	
</style>
<?php
ob_start();
session_start();
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//=========================
extract($_GET);
//$Umoyen='vehicule de service';
if(isset($idModif)){
	
	$query_modif=mysql_query("SELECT u.orderMission, u.kmDepart, u.kmFin, u.kmParcourus,
								v.cartCarburant as numCarte, u.remarque, u.carburant, dateDemande as date_du, dateRetour as date_au, 
								u.motif,u.destination, u.vehicule as vehic,u.prixPaye,
								u.idConducteur as conduct
								FROM consomation_carburant u
								LEFT JOIN ordre_mission o on o.id = u.orderMission
								LEFT JOIN utilisateur p ON o.demandeur=p.id
								LEFT JOIN vehicule v ON u.vehicule = v.immatricule
								WHERE u.id=".$idModif);
	if($user=mysql_fetch_object($query_modif)){
		$Uom=($user->orderMission);
		$Uconducteur=($user->conduct);
		$Uvehicule=($user->vehic);
		$Umotif=($user->motif);
		$Udestination=($user->destination);
		$UnumCarte=($user->numCarte);
		$Ucarburant=($user->carburant);
		$UdateDemande=($user->date_du);
		$Uremarque=($user->remarque);
		$UkmDepart=($user->kmDepart);
		$UkmFin=($user->kmFin);
		$UkmParcourus=($user->kmParcourus);
		$UdateDemandeR=($user->date_au);
		$UautreMotif=($user->autre_motif);
		$Uprix = ($user->prixPaye);
	}
}

$enregistrer='oui';
/*
if(isset($idModif)){
	if($statut=='Encours')$enregistrer='oui';
	else $enregistrer='non';
}else{
	$enregistrer='oui';
}*/
?>
<form name="formulaire" id="formulaire" method="post">
      <table width="100%">
            
          <tr>
            <th style="width: 14%;text-decoration: underline;" scope="row"  >Num ordre de mission :</th>
            <td  style="width: 20%; color: #840A2C;font-weight: bold" id="Ureference">
			  <select id="Uom" name="Uom"  style="width:80%">
				<option value=""></option>	
			 <?php
				$req_devise="select id,om from ordre_mission WHERE moyen_transport = 'vehicule de service'";
				$sql_devise=mysql_query($req_devise);
				while($rs=mysql_fetch_object($sql_devise)){
					if( $Uom == $rs->id)$sel='selected';
					else $sel='';
					echo '<option value= "'.$rs->id.'" '.$sel.' > '.$rs->om.' </option>';
				}
			  ?>
				</select>
		    </td>
			<td colspan="2" style="width: 33%"></td>  
			<td colspan="2" style="width: 33%">
				
				
			</td>  
            </tr><tr>
            <th style="width: 14%" scope="row"  >Conducteur :
              <input type="hidden" name="idModif" id="idModif" value="<?=@$idModif;?>"></th>
            <td  style="width: 20%">
<!--			<input type="text" value="<?=$Uconducteur?>" id="Uconducteur" style="width:80%" />-->
				
				<select id="Uconducteur" style="width:80%">
					<option value="0">(Autre)</option>
					<?php 
						$rs = mysql_query("SELECT id, nom FROM utilisateur");
						while($user = mysql_fetch_object($rs)){
							$sel = $Uconducteur == $user->id ? 'selected' : '';
					?>
					
					<option value="<?=$user->id?>" <?=$sel?>><?=$user->nom?></option>
					
					<?php }?>
				</select>
		    </td>
            <th  style="width: 13%" scope="row"  >Date aller :</th>
            <td  style="width: 20%">	
			  <input name="UdateDemande" type="date" id="UdateDemande" value="<?=$UdateDemande?>" style="width:80%">
			 </td>
            <th scope="row" style="width: 13%"  >Date retour :
          <td  style="width: 20%">	
			  <input name="UdateDemandeR"   type="date" id="UdateDemandeR" value="<?=$UdateDemandeR?>" style="width:80%">
			 </td>
		    </tr>
			<tr>
		  <th  colspan="2" style="width: 34%;text-decoration: underline;">Kilometarge :</th>
		   <td colspan="4" style="width: 66%"></td>	  
		  </tr>	
		  <tr>
		  <th scope="row" style="width: 13%"  >Vehicule :
            <td style="width: 20%">
<!--				<input type="text" value="<?=$Uvehicule?>"  id="Uvehicule" name="Uvehicule" readonly  style="width:80%">	-->
				<select id="Uvehicule" name="Uvehicule" style="width:80%">
					<option value=""></option>
					<?php 
						$rs = mysql_query("select immatricule, nom_vehicule FROM vehicule");
					 	while($veh = mysql_fetch_object($rs)){
							$sel = $Uvehicule == $veh->immatricule ? 'selected' : '';
							
					?>
					<option value="<?=$veh->immatricule?>" <?=$sel?>><?=$veh->nom_vehicule?></?></option>
					<?php }?>
				</select>
			</td>
		   <td colspan="4" style="width: 66%"></td>	  
		  </tr>
		  <tr>
		  <th style="width: 14%">Km Depart :</th>
		  <td style="width: 20%">
		    <input name="UkmDepart" required class="km" type="number" id="UkmDepart" value="<?=$UkmDepart;?>" style="width:80%">
		  </td>	 
		  <th style="width: 13%">Km Fin :</th>
		  <td style="width: 20%">
		    <input name="UkmFin" class="km" required type="number" id="UkmFin" value="<?=$UkmFin;?>" style="width:80%">
		  </td>
		  <th style="width: 13%">Km parcourus :</th>
		  <td   style="width: 20%">
			<input readonly name="UkmParcourus" required type="number" id="UkmParcourus" value="<?=$UkmParcourus;?>" style="width:80%"> 
		  </td>  
		  </tr>		  
		    <tr>
				<th scope="row" style="width: 14%"  >Destination :
				<td style="width: 20%">
					<input name="Udestination" type="text" id="Udestination" value="<?=$Udestination;?>" style="width:80%">
				</td>
				<th scope="row" style="width: 13%"  >Motif :
				<td style="width: 20%">
					<input type="text"  id="Umotif" name="Umotif"   style="width:80%" value="<?=$Umotif?>">
				</td>
				
				<th style="width: 13%">Prix payé :</th>
				<td style="width: 20%">
					<input name="Uprix" required type="number" id="Uprix" value="<?=$Uprix;?>" style="width:80%">
				</td>
            </tr>
            <tr>
				<th scope="row" style="width: 13%"   >Carte carburant :</th>
          <td  style="width: 20%"  >
			  <input name="UnumCarte" type="text" readonly   id="UnumCarte" value="<?=$UnumCarte;?>" style="width:80%">
		  </td>
				<th scope="row" style="width: 14%"  >Litres de carburant :
				<td style="width: 20%">
					<input name="Ucarburant" required type="number" id="Ucarburant" value="<?=$Ucarburant;?>" style="width:80%">
				</td>
				<th scope="row" style="width: 13%"  >Remarques :
				<td style="width: 20%">
					<textarea name="Uremarque" id="Uremarque"  class="inputw" style="height: 55px;width:98%;"><?=$Uremarque;?></textarea>
				</td>
            
            </tr>
		  
		  <tr><td colspan="6">&nbsp;</td></tr>
            <tr>
				<th scope="row">&nbsp;</th>            
              <td>&nbsp;</td>
			  <th scope="row">&nbsp;</th>            
              <td>&nbsp;</td>	
              <th scope="row"  > 
			  <?php
					if($enregistrer=='oui')
					{
						 ?>
					<input type="submit" name="enregistrer" id="enregistrer" value="Enregistrer" class="btn btn-default adroite">
			  <?php
					}
				?></th>
              <td>&nbsp;</td>
            </tr>
            
            
          </table>
	
 
    </form>


<script language="javascript">
$(function(){
	//======select2
Umoyen=$("#Umoyen").val();	
$('.Upersonnes').select2({scrollAfterSelect:true});		
if(Umoyen!='vehicule de service'){	
	$(".vehic").css('display','none');	
	$('#Upersonnes').next(".select2-container").hide();	
}
champs();	
$("[name=Umoyen]").change(function(){
	console.log('ok');
	Umoyen=$("#Umoyen").val();
	if(Umoyen=='vehicule de service'){
		
		$(".vehic").css('display','block');
		 $('#states').next(".select2-container").show();
		$('.Upersonnes').select2({scrollAfterSelect:true});	
	}else{
		//$('.Upersonnes').select2({scrollAfterSelect:true});	
		$(".vehic").css('display','none');	
		$('#Upersonnes').next(".select2-container").hide();
	}
})
	
$("#Uvehicule").change(function(){
	idInfo = $(this).val();
	if(idInfo == ''){
		return false
	}
	$.post("configuration/ajax/vehicule.ajax.php", 
					{idInfo:idInfo} , 
					function(data){
				if((data.erreur!=null && data.erreur!='')){
					messageBox(data.erreur,'images/err.png','err');
                    return false;
				}	

				else {
					$("#UnumCarte").val(data.cartCarburant);
					
				}	
	},"json");
})
$("#Uom").change(function(){
	idInfo = $(this).val();
	if(idInfo == ''){
		return false
	}
	$.post("gestion/ajax/om.ajax.php", 
					{idInfo:idInfo} , 
					function(data){
				if((data.erreur!=null && data.erreur!='')){
					messageBox(data.erreur,'images/err.png','err');
                    return false;
				}	

				else {
					console.log(data);
					$("#Uconducteur").val(data.idDemandeur);
					$("#UdateDemande").val(data.date_du);
					$("#UdateDemandeR").val(data.date_au);
					$("#Uvehicule").val(data.veh_accorde);
					$("#Udestination").val(data.destination);
					$("#Umotif").val(data.objet);
					$("#UnumCarte").val(data.cartCarburant)
					
					
					
					
					
					
				}	
	},"json");
	
})

$("#Umotif").change(function(){
	champs();
})	
	
$(".km").change(function(){
	var kmParcourus = 0;
	UkmDepart = $("#UkmDepart").val();
	UkmFin = $("#UkmFin").val();
	if(UkmDepart<=UkmFin){
		kmParcourus=UkmFin-UkmDepart;
		$("#UkmParcourus").val(kmParcourus);
	}
	else $("#UkmParcourus").val('0');
})




$("#validRp").click(function(){	
	idModif=$("#idModif").val();
	$.confirm({
			title:'Validation Ordre de mission',
			text:"Voulez vous vraiment Valider l'OM?<br>",
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');	
				$.post("gestion/ajax/validation.om.ajax.php", 
					{idValidRp:idModif} , 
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
					  }, 2000);
				}	
	},"json");
}		//========end confirm
			});
});

$("#validRa").click(function(){	
	idModif=$("#idModif").val();
	$.confirm({
			title:'Validation Ordre de mission',
			text:"Voulez vous vraiment Valider l'OM?<br>",
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');	
				$.post("gestion/ajax/validation.om.ajax.php", 
					{idValidRa:idModif} , 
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
					  }, 2000);
				}	
	},"json");
}		//========end confirm
			});
});

$("#retourne").click(function(){	
	idModif=$("#idModif").val();
	UvehAcc=$("#UvehAcc").val();
	if(UvehAcc==''){
		messageBox('Veuillez accorder une vehicule','images/err.png','err');
        return false;
	}
	$.confirm({
			title:'Ordre de mission',
			text:"Voulez vous vraiment Retourner l'OM?<br>",
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');	
				$.post("gestion/ajax/validation.om.ajax.php", 
					{idRetourne:idModif,UvehAcc:UvehAcc} , 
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
					  }, 2000);
				}	
	},"json");
}		//========end confirm
			});
});	
	
$("#renvoye").click(function(){	
	idModif=$("#idModif").val();
	UvehDem=$("#UvehDem").val();
	if(UvehDem==''){
		messageBox('Veuillez choisir une vehicule','images/err.png','err');
        return false;
	}
	$.confirm({
			title:'Ordre de mission',
			text:"Voulez vous vraiment Renvoyer l'OM?<br>",
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');	
				$.post("gestion/ajax/validation.om.ajax.php", 
					{idRenvoie:idModif,UvehDem:UvehDem} , 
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
					  }, 2000);
				}	
	},"json");
}		//========end confirm
			});
});		
	
$("#email_notify").click(function(){	
	idModif=$("#idModif").val();
    qui=$(this).attr('data-id');
	$.confirm({
			title:'Notification',
			text:"Envoyer une notification, Pour signer l'OP?",
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');
				$.post("gestion/ajax/notifier.op.ajax.php", 
					{demande:idModif,qui:qui} , 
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
		window.open("gestion/pdf/demande.pdf.php?fichier=op&idModif="+idModif,"Impression OP","menubar=no, status=no, scrollbars=yes, menubar=no, width="+w+", height="+h+"");	
	});
$("#formulaire").submit(function(){	
	idModif = $("#idModif").val();		
	Uom = $("#Uom").val();
	Uconducteur = $("#Uconducteur").val();
	UdateDemande = $("#UdateDemande").val();
	Uvehicule = $("#Uvehicule").val();
	UkmDepart = $("#UkmDepart").val();
	UkmFin = $("#UkmFin").val();
	UkmParcourus = $("#UkmParcourus").val();
	Udestination = $("#Udestination").val();
	Umotif = $("#Umotif").val();
	UnumCarte = $("#UnumCarte").val();
	Ucarburant = $("#Ucarburant").val();
	Uremarque = $("#Uremarque").val();
	UdateDemandeR = $("#UdateDemandeR").val();
	UautreMotif = $("#UautreMotif").val();
	Uprix = $("#Uprix").val();
	
	
	//Ubc = ($("[name=Ubc]").is(':checked')==true)?1:0;
	//Udevis = ($("[name=Udevis]").is(':checked')==true)?1:0;
	$.post("gestion/ajax/consomation_carburant.ajax.php", 
	{idModif : idModif,Uom:Uom,Uconducteur:Uconducteur,UdateDemande:UdateDemande,Uvehicule:Uvehicule,UkmDepart:UkmDepart,
	 UkmFin:UkmFin,UkmParcourus:UkmParcourus,Udestination:Udestination,
	 Umotif:Umotif,UnumCarte:UnumCarte,Uprix:Uprix,Ucarburant:Ucarburant,Uremarque:Uremarque,UautreMotif:UautreMotif,UdateDemandeR:UdateDemandeR} , 
	function(data){
	
	if((data.erreur!=null && data.erreur!='')){
		messageBox(data.erreur,'images/err.png','err');
	}	
	else {
		messageBox(data.message,'images/valide.png','information');
		/*$("#idModif").val(data.idModif);
		$("#Ureference").html(data.idModif);*/
		setTimeout(
			function() {
				chercher('1','');
				$("#message").fadeOut('slow');
				$("#box-background").fadeOut('slow');
			}, 2000);
	}	
	},"json");
	//$(".anim").fadeOut('slow');
	return false;
	});

									
})
function champs(){
	motif = $("#Umotif").val();
	if(motif=='Autre'){
		$(".autre").css('display','block');
	}else {
		$(".autre").css('display','none');
	}
}	


</script>