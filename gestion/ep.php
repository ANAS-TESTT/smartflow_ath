<?php
include('includes/session.inc.php');
include('includes/config.inc.php');
//==============Permission sur la page
require_once('includes/permission.class.inc.php');
require_once('includes/permission.inc.php');
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>:: ::|| SmartFlow : Etats palmares || :: :: </title>

<link rel="shortcut icon" href="images/favicon.gif" type="image/ico" />
<script type="text/javascript" src="styles/js/jquery.js"></script>
<script type="text/javascript" src="styles/js/gererlapage.js"></script>
<script type="text/javascript" src="styles/js/ep.js"></script>
<script type="text/javascript" src="styles/js/paginnation.js"></script>
<script src="SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
<link href="SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" href="styles/css/general.css" type="text/css" />
</head>
<body>
<div id="conteneur">
<div id="header">
<?php
include('includes/head.inc.php');
?>
</div>
<?php
include('includes/entete.php');

?>
<div id="message" style="position:absolute;top:10px;left:42%;">
</div>
<div id="corp">
<div id="annulerfloat"> </div>
<div id="letitre" align="center">
        <div id="title">
            Palmares Domaines [ <span id="nbreEnr"> </span> ]
        </div> 
       
        <div id="totalca">
            
        </div>
</div>

 <form name="search" id="search" method="post">
  <div id="annulerfloat" style="height:40px;padding-top:5px;padding-bottom:15px;font-weight:bold">
  <table style="padding-bottom:12px;">
  <tr>
  <td>
  Activité</td> <td>: 
     <select name="Activite" id="Activite" style="width:160px">
        <option value="">   </option>
                <?php
					$query_remplir=mysql_query("SELECT a.*
									FROM activite a
									
									ORDER BY cod,lib
									");
					
					while($remplir=mysql_fetch_object($query_remplir)){
						
				?>
                	<option value="<?=$remplir->cod;?>" ><?=$remplir->cod.' '.$remplir->lib;?></option>
				<?php
					}
				?>
        </select>
       </td>
       <td>
   Famille </td><td>: <select name="Famille" id="Famille" style="width:160px">
        <option value="">   </option>
        
        </select>
        </td>
        <td>
   Section </td><td>: <select name="Section" id="Section" style="width:160px">
        <option value="">   </option>
        </select>
        </td>
        </tr>
        <tr>
        
   <td>
   Date début </td><td>: <span id="sprytextfield1">
   <input type="text" id="rdated" name="rdated" style="width:100px;" value="<?='01/01/'.date('Y');?>">
   <span class="textfieldRequiredMsg" title="Une valeur est requise.">*</span><span class="textfieldInvalidFormatMsg" title="Format non valide.">*</span></span></td><td> Date Fin </td><td>:
   <span id="sprytextfield2">
   <input type="text" id="rdatef" name="rdatedf" style="width:100px;" value="<?=date('d/m/Y');?>">
   <span class="textfieldRequiredMsg" title="Une valeur est requise.">*</span><span class="textfieldInvalidFormatMsg" title="Format non valide.">*</span></span></td><td colspan="2" align="right">
   <input type="submit" name="env" id="env" value="Rechercher">
   <input type="button" name="xls" id="xls" value="Vers Excel"></td>
         </tr></table>
  </div>
   <table width="100%"  id="liste" cellspacing="0">
      <tr>
          <th width="50%" class="trier" id="dne" scope="ASC">Domaine</th>
          <th width="50%" class="trier" id="ca" scope="ASC">CA</th>
      </tr>
      
      <tbody id="lesdonnees">
     	<tr>
     		<td colspan="2" style="text-align:center;">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun compte à afficher
            </td>
     	</tr>
        </tbody>
        <tfoot>
       <tr>
          <td colspan="2" style="text-align:center;border-top:1px dotted #000;">
                <img src="images/buttons/premier.png" id="premier" title="premier"  name="pg" align="absmiddle" class="pg"/>
                <img src="images/buttons/precedent.png" id="precedent" title="precedent"  name="pg" align="absmiddle" class="pg"/>
                <select name="pges" id="pages" style="border:1px #09C solid;width:45px"> 
                 </select>
                <img src="images/buttons/suivant.png" id="suivant" title="suivant"  name="pg" align="absmiddle" class="pg" />
                <img src="images/buttons/dernier.png" id="dernier" title="dernier"  name="pg" align="absmiddle" class="pg" />
			</td>
        </tr>
    </tfoot>
  </table>
 </form>
</div>

<!--<div id="foot">
hg dfghs khdfgkd fs
</div>-->
</div>


<div id="limage">

            
</div>
<div id="ledetail">
<img src="images/close.png" title="Fermer" id='fermer'/>

<div id="lefichier" >
 	
 </div>
</div>
	
<script type="text/javascript">
var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1", "date", {format:"dd/mm/yyyy", useCharacterMasking:true});
var sprytextfield2 = new Spry.Widget.ValidationTextField("sprytextfield2", "date", {format:"dd/mm/yyyy"});
</script>
</body>
</html>