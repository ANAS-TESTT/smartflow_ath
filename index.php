<?php
include('includes/session.inc.php');
include('includes/config.var.php');
include('includes/config.inc.php');
/****************************************************/
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>:: ::|| SmartFLOW : Accueil || :: :: </title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<link rel="shortcut icon" href="images/favicon.png" type="image/ico" />
	
</head>
<body>
<div id="msg" <?php if(isset($_GET['id'])){ echo 'style="display:block"';}?>>
<?php
if(isset($_GET['id'])){
	echo 'Session terminée!! Veuillez vous reconnectez S.V.P!!';
	}
?>
</div>
<table width="100%" height="100%" id="content_page">
<tr>
  <td id="header" colspan="2">
<?php
include('includes/head.inc.php');
?>
<script type="text/javascript" src="administration/js/paginnation.js"></script>
<script type="text/javascript" src="styles/js/menu.js"></script>
</td></tr>
<?php	
if(isset($_GET['nop'])){
	?>
	
<tr><td colspan="2">
<?php
	
include_once('includes/entete.php');
	?>	
</td></tr>
	<?php
}
	?>
<tr>

<?php
if(isset($_GET['nop'])){
$sql_tt="SELECT inclue FROM page
			WHERE id=".$_GET['nop'];
			
	$res = mysql_query($sql_tt);
	if($don=mysql_fetch_object($res)){
		$inc= $don->inclue;		
		}
		}
if($inc=='Oui'){
	?>
	
    <td id="menu_lateral">
<?php
include('includes/barre_gauche.php');
?>
</td>

	
	<?php }

?>
	
<td id="menu_centre">
	
<!-------------------- POP UP------------------->
<div id='box-background'>
<div id='box-display'>
<div id="box-titre">
<span id="titre-box">
</span>
<div id='box-button-close'>
<img src="<?=URL_APP?>images/fermer.png">
</div></div>
<div id="pop-contenu">
</div>
</div>
</div>
<!---------------------------------------------->
	
<?php
if(isset($_GET['nop'])){
	if(!isset($_GET['no'])){ include("nopermission.php"); exit();}
	 $sql_p="SELECT p.* FROM page p JOIN profilePage pp ON p.id=pp.pageId
                    WHERE pp.profileId=".$_SESSION['util_gda_profile']." 
                    AND p.id=".$_GET['nop']."
					AND p.idGroupe=".$_GET['no'];
					//echo $sql_p;
                    $res_p=mysql_query($sql_p);
					$nbre=mysql_num_rows($res_p);
                    if($l=mysql_fetch_object($res_p)){
                       	include($l->module."/".$l->nomPage);
						
                        }
					else{
						include("nopermission.php");
						}
	

	}
else{
	include('includes/menu.centre.php');}
?>
	</td>
</tr>
<tr>
<td colspan="2" style="   font-size:11px;
              height:50px;
              color:#333;
              font-family:'Trebuchet MS', Arial, Helvetica, sans-serif;
              letter-spacing:2px;
              padding-top:2px;
              text-align:center;
              border-top:#333 solid 2px;">
          Copyright &copy; <?=date('Y')?> . Tous droits reserve
</td>
</tr>
</table>
	<div id="limage">         
</div>
<div id="ledetail">
<img src="images/close.png" title="Fermer" id='fermer'/>
<div id="lefichier" >
 </div>
</div>
	
</body>
</html>
