<?php
ob_start();
session_start();
include('includes/config.inc.php');
//=========================
extract($_GET);

if(isset($idModif)){

	$total=0;

	$query_modif=mysql_query("SELECT da.*

								FROM bl_ent da

								WHERE da.id=".$idModif);

	if($rech=mysql_fetch_object($query_modif)){

		$Urefda=$rech->id;

		$Udateda=$rech->dateda;

		$UidValid=$rech->idValid;

		$Uobservation=$rech->observation;
		$UobservationSG=$rech->observationSG;

		$UrefBc= $rech->refBc;

		$Ufrs_check=$rech->frs_check;

		$Ufrs1=$rech->frs1;

		$Ufrs2=$rech->frs2;

		$Ufrs3=$rech->frs3;

		$Ufrs4=$rech->frs4;

		$Udevise=$rech->idDevise;
		

		$Uobjet=$rech->objetDem;

		$UidVP=$rech->idVP;

		$UidSG=$rech->idSG;

		$UidTR=$rech->idTR;

		$UidVPRefus=$rech->idVPRefus;

		$UidSGRefus=$rech->idSGRefus;

		$UidTRRefus=$rech->idTRRefus;

		$UidVRefus=$rech->idVRefus;

		$UdateValid=DateFormating($rech->dateValid);

		$sql_detail="SELECT sum(pu*qte) as total

						FROM bl_detail bld JOIN bl_ent bl ON bl.id=bld.idDA

						WHERE idDA=$idModif


						";

						//die($sql_detail);

			$resultat_detail=mysql_query($sql_detail);

			if($retour=mysql_fetch_object($resultat_detail))

			$total= $retour->total;

	}else{

		die('Erreur id DA inexistant!!');

		}

}else{
	$UidSG=0;
	$Udateda=date('Y-m-d');
	}
?>

<title >SMARTFLOW :: Signature</title>
<link rel="shortcut icon" href="images/favicon.gif" type="image/ico" />

<script type="text/javascript" src="styles/js/jquery.js"></script>

<style type="text/css">
#totalblttc_fr1,#totalblttc_fr2,#totalblttc_fr3,#totalblttc_fr4{

	font-family:Ubuntu,Helvetica,sans-serif;

	font-size:12px;

	text-align:right;

	color:#03C;

	}
</style>

<form name="formulaire" id="formulaire" method="post" >
	<div style="color: #B7A907;font-size: 22px;font-weight: bold;text-shadow: 3px #B7A907">Signature Bon de commande:</div>
	<div style="padding: 5px">
	Veuillez recopier le code cinq lettres reçu par mail dans le champ code de vérification
	</div>
<table style="width: 70%;border-radius:5px;
	border:#063 solid 1px;
    padding:0px 5px 5px 5px;
	-webkit-box-shadow:2px 1px 3px rgba(93, 158, 206, 0.66);
	-moz-box-shadow: 2px 1px 3px rgba(93, 158, 206, 0.66);
	 box-shadow:     2px 1px 3px rgba(93, 158, 206, 0.66);
     margin-bottom:20px;">
<tr>
    <th scope="row" style="width:20%">Code de vérification :
      <input type="hidden" name="idModif" id="idModif" value="<?=@$bc;?>"></th>
     <td width="12%">
      <input name="Uvalidation" type="text" id="Uvalidation" style="width:97%" required/></td>
    </tr>
<tr>
  <th scope="row" class="anim">&nbsp;</th>
  <td style="text-align: right">
	<input type="submit" value="Signer">
	</td>
</tr>
  </table>
</form>

<script language="javascript">
$(function(){
	
	
$('#formulaire').submit(function(){

	$(".anim").css('color','gray');
	$(".anim").empty().append('<img src="images/ajax.loader.gif" /> Patientez...').fadeIn('slow');
	idModif = $("#idModif").val();		
	Uvalidation = $("#Uvalidation").val();			

	if(idModif==''){
		$(".anim").css('background','#FEC2D2');
		$(".anim").css('color','red');
		$(".anim").empty().append('<img src="images/err.png" align="absmiddle" /> Session terminée!').hide().fadeTo(700,1);
		return false;
		}

	$.post("ajax/signer.da.ajax.php", 
	{bc : idModif,Uvalidation:Uvalidation} , 
	function(data){
	if((data.erreur!=null && data.erreur!='')){

		$(".anim").css('background','#FEC2D2');
		$(".anim").css('color','red');
		$(".anim").empty().append('<img src="images/err.png" align="absmiddle" /> '+data.erreur).hide().fadeTo(700,1);
	}	
	else {
		$(".anim").css('color','#0066D5');
		$(".anim").css('background','#B8F5B1');
		$(".anim").empty().append('<img src="images/valide.png" align="absmiddle" /> '+data.message).hide().fadeTo(700,1);
		
		setTimeout(function(){
			document.location.href='index.php';
		
		},7000);
		
	}	
	},"json");

	return false;
	});

	

});

</script>
<!----------------------------------------------------------------------------------------------------------- -->

