<?php
if(!isset($_GET['no']) || empty($_GET['no']))
header('location:nopermission.php');
$permi=new permission($_GET['no'],$_SESSION['util_gda_profile']);
$pouvoir=$permi->getPermission();
$_SESSION['gbl_pouvoir']=$pouvoir;
//die("pouv= ".$pouvoir);
if($pouvoir=='no')
{
	header('location:nopermission.php?nop');
	}
?>