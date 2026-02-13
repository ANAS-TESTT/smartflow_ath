<script type="text/javascript" src="<?=URL_APP?>styles/js/jquery-2.1.3.min.js"></script>
<script type="text/javascript" src="<?=URL_APP?>styles/js/jquery-ui.js"></script>
<script type="text/javascript" src="<?=URL_APP?>styles/js/gererlapage.js?<?=date('His')?>"></script>

<link href="<?=URL_APP?>styles/select/css/select2.min.css" rel="stylesheet" />
<script src="<?=URL_APP?>styles/select/js/select2.min.js"></script>
<script type="text/javascript" src="<?=URL_APP?>styles/js/upload/jquery.uploadfile.min.js"></script>
<link href="<?=URL_APP?>styles/js/upload/uploadfile.min.css" rel="stylesheet">
<script type="text/javascript" src="<?=URL_APP?>styles/js/jquery.confirm.js"></script>
<script type="text/javascript" src="<?=URL_APP?>styles/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="<?=URL_APP?>styles/css/bootstrap.min.css" type="text/css"/>
<link rel="stylesheet" href="<?=URL_APP?>styles/css/mbcsmbmcp.css" type="text/css" />
<link rel="stylesheet" href="<?=URL_APP?>styles/css/general.css?<?=date('Ymdhis')?>" type="text/css" />

<span id="logo">
<img src="<?=URL_APP?>images/logo_app.png" style="height:60px "/>
</span>
<span id="bienvenu"> 
<?php
if(isset($_SESSION['util_gda_nom'])){
?>
<span id="home">
<img src="<?=URL_APP?>images/home.png" align="absmiddle"  title="Menu principal">
</span>
<span id="nomuser"  title="Mes informations"><?=$_SESSION['util_gda_nom'].' - '.$_SESSION['util_gda_ste']?>
<img src="<?=URL_APP?>images/parametrage.png" align="absmiddle"  title="Mes informations">
</span>

<span id="dec" title="Fermer la session">
<img src="<?=URL_APP?>images/dec.png" style="width: 24px" align="absmiddle" />
Déconnexion
</span>
<?php
}
?>
<div id="message">
</div>
<script language="javascript">
$(function(){
	$("#home").click(function(){
		document.location.href="<?=URL_APP;?>index.php";	
	});
	$("#nomuser").click(function(){
		popup_small('MOT DE PASSE ET CODE SIGNATURE',"<?=(isset($_GET['nop']))?'administration/':((isset($_GET['no']))?'../administration/':'administration/');?>includes/add_info.inc.php?idModif",'page');
	});
	$("#dec").click(function(){
		
	$.confirm({
			title:'Confirmation',
			text:"Êtes-vous sûr de vouloir vous déconnecter ?<br/>[Oui] pour quitter, [Non] pour rester connecté.",
			confirm:function(button){
		document.location.href="<?=URL_APP;?>deconnexion.php";	
				
}		//========end confirm
			});
		
	});
	});
</script>
