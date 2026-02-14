<?php
ob_start();
session_start();
unset($_SESSION['util_gda_idUser'],$_SESSION['util_gda_con'],$_SESSION['util_gda_profile'],$_SESSION['util_gda_verif_demande'],$_SESSION['util_gda_supp'],$_SESSION['util_gda_validation']);
session_destroy();
header("location:login.php");
?>