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
<title>:: ::|| SmartFlow : BL || :: :: </title>

<link rel="shortcut icon" href="images/favicon.gif" type="image/ico" />
<script type="text/javascript" src="styles/js/jquery.js"></script>
<script type="text/javascript" src="styles/js/gererlapage.js"></script>
<script type="text/javascript" src="styles/js/etat_reglement_clt.js"></script>
<script type="text/javascript" src="styles/js/paginnation.js"></script>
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
<div id="letitre">
        <div id="title">
            Encours clients[ <span id="nbreEnr"> </span> ]
        </div> 
        
</div>
<form name="search" id="search" method="post">
  <div id="annulerfloat" style="height:40px;padding-top:5px;padding-bottom:15px;font-weight:bold">
    <table style="padding-bottom:12px;">
      <tr>
        <td> Client</td>
        <td> :          </td>
        <td> Date début </td>
        <td>: <span id="sprytextfield1">
          <input type="text" id="rdated" name="rdated" style="width:100px;" value="<?='01/01/'.date('Y');?>">
          <span class="textfieldRequiredMsg" title="Une valeur est requise.">*</span><span class="textfieldInvalidFormatMsg" title="Format non valide.">*</span></span></td>
        <td> Date Fin </td>
        <td>: <span id="sprytextfield2">
          <input type="text" id="rdatef" name="rdatedf" style="width:100px;" value="<?=date('d/m/Y');?>">
          <span class="textfieldRequiredMsg" title="Une valeur est requise.">*</span><span class="textfieldInvalidFormatMsg" title="Format non valide.">*</span></span></td>
        <td><input type="submit" name="env" id="env" value="Rechercher">
        <input type="button" name="xls" id="xls" value="Vers Excel">
        </td>
      </tr>
    </table>
   
   </div>
   <table width="100%"  id="liste" cellspacing="0">
      <tr>
          <th width="15%" class="trier" id="dne" scope="ASC">Domaine</th>
          <th width="23%" class="trier" id="clt" scope="ASC">Client</th>
          <th width="8%" class="trier" id="numbl" scope="ASC">N° BL</th>
          <th width="7%" class="trier" id="datebl" scope="ASC">Date</th>
          <th width="7%"  scope="ASC">Nbre Jrs</th>
          <th width="13%" class="trier" id="ttl" scope="ASC" style="text-align:right">Montant Total T.T.C </th>
          <th width="13%" class="trier" id="regle" scope="ASC" style="text-align:right">Montant r&Eacute;gl&Eacute;</th>
          <th width="13%" class="trier" id="rar" scope="ASC" style="text-align:right">Solde</th>
          <th></th>
      </tr>
      <tr>
          <td ><select name="rdne" id="rdne" style="width:100%">
            <option value="%"> </option>
            <?php
				
				//////////////////////////////////////superAdmin
					if($_SESSION['util_gda_supp']==0 ){
						$str_dne=$_SESSION['util_gda_code_dne'];
						}
						else{
						$str_dne='%';
							}
					$query_dne=mysql_query("SELECT d.*
									FROM dnes d
									WHERE code_dne LIKE '".$str_dne."'
									ORDER BY lib
									");
					
					while($dne=mysql_fetch_object($query_dne)){
						
				?>
            <option value="<? echo $dne->code_dne;?>" >
              <?=$dne->lib;?>
              </option>
            <?php
					}
				?>
          </select></td>
          <td ><select id="rclient" name="rclient" style="width:160px">
            <option value="%"> </option>
            <?php
					$query_remplir=mysql_query("SELECT c.*
									FROM compte c JOIN bl_ent bl ON (bl.cpt_cli=c.cod and bl.code_dne=c.code_dne)
									WHERE
									bl.code_dne LIKE '".$str_dne."'
									AND cod LIKE '342%'
									ORDER BY cod
									");
					
					while($remplir=mysql_fetch_object($query_remplir)){
						
				?>
            <option value="<?=$remplir->cod;?>" >
              <?=$remplir->cod.' '.$remplir->lib;?>
              </option>
            <?php
					}
				?>
          </select></td>
          <td ><input type="text" id="rbl" name="rbl" style="width:100%"></td>
          <td >&nbsp;</td>
          <td >&nbsp;</td>
          <td >&nbsp;</td>
          <td >&nbsp;</td>
          <td >
          
          </td>
          <td width="40"><input src="images/loop.gif" type="image" title="Rechercher"></td>
      </tr>
      <tbody id="lesdonnees">
     	<tr>
     		<td colspan="12" style="text-align:center;">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun enregistrement à afficher
            </td>
     	</tr>
        </tbody>
        <tfoot>
       <tr>
          <td colspan="11"  style="text-align:center;border-top:1px dotted #000;padding-left:50px;padding-right:50px;">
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

<div id="lefichier" style="width:85%;left:6%;">
 	
 </div>
</div>
<script type="text/javascript">
var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1", "date", {format:"dd/mm/yyyy", useCharacterMasking:true});
var sprytextfield2 = new Spry.Widget.ValidationTextField("sprytextfield2", "date", {format:"dd/mm/yyyy", useCharacterMasking:true});
</script>
</body>
</html>