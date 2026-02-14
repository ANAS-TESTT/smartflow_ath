<?php
include('../includes/config.var.php');
include('../includes/session.inc.php');
include('../includes/config.inc.php');
//==============Permission sur la page
require_once('../includes/permission.class.inc.php');
require_once('../includes/permission.inc.php');
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>:: ::|| SmartFlow : DA || :: :: </title>
<link rel="shortcut icon" href="<?=URL_APP;?>images/favicon.png" type="image/ico" />
</head>
<body>
<div id="conteneur">
<div id="header">
<?php
include('../includes/head.inc.php');
?>
<script type="text/javascript" src="js/da_achat.js?<?=date('His')?>"></script>
<script type="text/javascript" src="../styles/js/paginnation.js?<?=date('His')?>"></script>
</div>
<?php
include_once('../includes/entete.php');
?>
<div id="message" style="position:absolute;top:10px;left:42%;">
</div>
<div id="corp">
<div id="annulerfloat"> </div>
<div id="letitre" style="text-align: center">
        <div id="title">
            Liste des DA [ <span id="nbreEnr"> </span> ]
        </div> 
	 
   Date début : 
   <input type="date" form="search" id="rdated" name="rdated" value="<?=date('Y').'-01-01';?>" style="width:120px">
    Date Fin :
   <input type="date" id="rdatef" name="rdatedf" form="search" value="<?=date('Y-m-d');?>" style="width:120px">
   <input type="submit" name="env" id="env" class="btn btn-default" form="search"  value="Rechercher">
     
        <div id="ajout" class="button adroite">
            <img src="../images/maj.gif" align="absmiddle" style="margin-right:5px"> Mise à jour
        </div>
        <div id="exporter" class="button adroite">
            <img src="../images/maj.gif" align="absmiddle" style="margin-right:5px"> Exporter 
        </div>
</div>

<form name="search" id="search" method="post">
   <table width="100%"  id="liste" cellspacing="0">
      <tr>
          <th class="trier" id="societe" scope="ASC">SOCIETE</th>
          <th width="5%" class="trier" id="refda" scope="ASC">Référence</th>
          <th width="5%" class="trier" id="dateda" scope="ASC">Date</th>
          <th width="10%" class="trier" id="user" scope="ASC">Utilisateur</th>
          <th width="10%" class="trier" id="article" scope="ASC">objet</th>
          <th width="20%" class="trier" id="unite" scope="ASC">Fournisseur</th>
          <th width="9%" class="trier" id="qte" scope="ASC" style="text-align:right ">observation sg</th>
          <th width="11%" class="trier" id="total" scope="ASC" style="text-align:right ">Total</th>
          <th width="9%" style="text-align:center">S.G</th>
		  <th width="9%" class="trier" id="dateSG" scope="ASC" style="text-align:center">Validée le </th>
          <th width="40"  colspan="3" style="text-align:center" >
          <input type="checkbox" name="checkall" id="checkall"  style="display:none" >
          <label for="checkall"><img src="../images/accrnv.png" class="checkall"  title="cocher toutes"></label>
          </th>
      </tr>
      <tr>
      <td><select name="Rste" id="Rste" style="width:98%" class="envoi">
                <option value="">  </option>
                <?php
					$query_dne=mysql_query("SELECT s.*
									FROM societe s JOIN societe_utilisateur su ON s.id=su.idSoc
									WHERE su.idUser='".$_SESSION['util_gda_idUser']."'");
					while($dne=mysql_fetch_object($query_dne)){
				?>
                	<option value="<?=$dne->id;?>"><?=$dne->RS;?></option>
				<?php
					}
				?>
                </select></td>
          <td ><input type="text" id="rda" name="rda" style="width:100%"></td>
          <td ><input type="date" id="rdate" name="rdate" style="width:100%"></td>
          <td >
          <select id="rutilisateur" name="rutilisateur" style="width:100%">
                <option value="">   </option>
                <?php
				$res_soc=mysql_query("SELECT idSoc FROM societe_utilisateur 
WHERE idUser='".$_SESSION['util_gda_idUser']."'");
$i=mysql_num_rows($res_soc);
$lessociete='';
$j=0;
while($ret=mysql_fetch_object($res_soc)){
	$j++;
	$lessociete.=$ret->idSoc;
	if($j<$i) $lessociete.=',';
	}
if($lessociete!=''){
	if($Rste!='')
	$filtre_soc="  bl.idSociete IN(".$Rste.")";
	else
	$filtre_soc="  bl.idSociete IN(".$lessociete.")";
	}
else
{   

	$filtre_soc="  bl.idSociete = '".$_SESSION['util_gda_idSociete']."'";

	}

		$query_remplir=mysql_query("SELECT DISTINCT c.*
									FROM utilisateur c JOIN bl_ent bl ON bl.user_creat=c.id
									WHERE $filtre_soc
									ORDER BY c.nom
									");
					while($remplir=mysql_fetch_object($query_remplir)){
				?>
                	<option value="<?=$remplir->id;?>" ><?=$remplir->nom;?></option>
				<?php
					}
				?>
                </select>
          </td>
          <td >
          <input type="text" id="runite" name="runite" style="width:100%">
          </td>
          <td>          
          <input type="text" id="Rfrs" />
          </td>
          <td colspan="4"></td>
          <td width="40" colspan="2"><input src="../images/loop.gif" type="image" title="Rechercher"></td>
      </tr>
      <tbody id="lesdonnees">
     	<tr>
     		<td colspan="12" style="text-align:center;">
            	<img src="../images/grid.task.gif" align="absmiddle" style="cursor:"> Liste vide
            </td>
     	</tr>
        </tbody>
        <tfoot>
       <tr>
          <td colspan="12"  style="text-align:center;border-top:1px dotted #000;padding-left:50px;padding-right:50px;">
                <img src="../images/buttons/premier.png" id="premier" title="premier"  name="pg" align="absmiddle" class="pg"/>
                <img src="../images/buttons/precedent.png" id="precedent" title="precedent"  name="pg" align="absmiddle" class="pg"/>
                <select name="pges" id="pages" style="border:1px #09C solid;width:45px"> 
                 </select>
                <img src="../images/buttons/suivant.png" id="suivant" title="suivant"  name="pg" align="absmiddle" class="pg" />
                <img src="../images/buttons/dernier.png" id="dernier" title="dernier"  name="pg" align="absmiddle" class="pg" />
			</td>
        </tr>
    </tfoot>
      </table>
      </form>
</div>
</div>
</body>
</html>