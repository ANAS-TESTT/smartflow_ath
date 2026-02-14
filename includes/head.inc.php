<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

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
<link rel="stylesheet" href="<?=URL_APP?>styles/css/general.css?v=<?=date('YmdHis')?>.1" type="text/css" />
<link rel="stylesheet" href="<?=URL_APP?>styles/css/soft-elegance.css?v=<?=date('YmdHis')?>" type="text/css" />

<span id="logo">
<img src="<?=URL_APP?>images/logo_app.png" style="height:72px "/>
</span>
<span id="bienvenu"> 
<?php
if(isset($_SESSION['util_gda_nom'])){
?>
<span id="home" title="Menu principal" style="display: flex; align-items: center; justify-content: center; width: 36px; height: 36px; background-color: var(--sf-primary-light); border-radius: 50%;">
<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px; color: var(--sf-primary);">
  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
</svg>
</span>
<span id="nomuser" title="Mes informations" style="display: flex; align-items: center; gap: 8px; padding: 6px 12px; background-color: var(--sf-gray-100); border-radius: 9999px; cursor: pointer; color: var(--sf-gray-700); font-weight: 500;">
<?=$_SESSION['util_gda_nom'].' - '.$_SESSION['util_gda_ste']?>
<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 18px; height: 18px; color: var(--sf-gray-500);">
  <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
</svg>
</span>

<span id="dec" title="Fermer la session">
<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
  <path stroke-linecap="round" stroke-linejoin="round" d="M5.636 5.636a9 9 0 1 0 12.728 0M12 3v9" />
</svg>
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
