<?php
include('../includes/session.inc.php');
include('../includes/config.var.php');
include('../includes/config.inc.php');
//==============Permission sur la page
require_once('../includes/permission.class.inc.php');
require_once('../includes/permission.inc.php');
//echo $_SESSION['util_gda_validation'];
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>:: ::|| SmartFlow : Recapitulatif des dossiers || :: :: </title>
<link rel="shortcut icon" href="<?=URL_APP;?>images/favicon.png" type="image/ico" />
</head>
<body>
<div id="conteneur">
<div id="header">
<?php
include('../includes/head.inc.php');
?>
<script type="text/javascript">
$(function(){
	$('select').select2({scrollAfterSelect:true});
	chercher('1','');
	$("#search").submit(function(){
		chercher('1','');
		return false;
		});
	
$(".envoi").change(function(){
	chercher('1','');
	});
})
function chercher(page,tri){
		Rfrs=$("#Rfrs").val();
		rda=$("#rda").val();
		rbc=$("#rbc").val();
		rbr=$("#rbr").val();
		loadingTable(14,'Patientez svp ..','../images/ajax.loader.gif','#lesdonnees');
		$.post("ajax/recapitulatif_dossier.list.ajax.php",
		{page:page,Tri:tri,Rfrs:Rfrs,rda:rda,rbc:rbc,rbr:rbr},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				messageBox(data.erreur,'../images/err.png','err');
			}	
			else {
				if(data.nbrePages!=null && data.nbrePages!='')
					{
						pagination(data.nbrePages,data.pageCourante);
						$("#pages").empty().append(data.lespages).hide().fadeIn('slow');
						}
				$("#nbreEnr").empty().append(data.nbreEnre).hide().fadeIn('slow');
				$("#lesdonnees").empty().append(data.lignes).hide().fadeIn('slow');
				$("#pages").empty().append(data.lespages).hide().fadeIn('slow');
				}
			},"json");
	
	}	
</script>
<script type="text/javascript" src="../styles/js/paginnation.js?<?=date('His')?>"></script>
</div>
<?php
include_once('../includes/entete.php');
?>
<div id="corp">
<div id="letitre" >
        <div id="title">
           <?=titrePage($_GET['no']);?> [ <span id="nbreEnr"> </span> ]
        </div> 

   
	
</div>
<form name="search" id="search" method="post">



   <table width="100%"  id="liste" cellspacing="0">
      <tr>
          <th style="width:35%" class="trier" id="fournisseur" scope="ASC">Fournisseurs</th>
          <th style="width:12%;text-align: right;padding-right: 15px" class="trier" id="totalHT" scope="ASC">Montant HT</th>
          <th style="width:12%;text-align: right;padding-right: 15px" class="trier" id="totalTTC" scope="ASC">Montant TTC</th>
          <th style="width:12%" class="trier" id="numDa" scope="ASC" >N° DA</th>
          <th style="width:12%" class="trier" id="numBc" scope="ASC">N° BC</th>
          <th style="width:12%" class="trier" id="numBr" scope="ASC">N° BR</th>
          <th style="width:5%" >&nbsp;</th>
      </tr>
      <tr>
      <td>	
		  <select id="Rfrs" name="Rfrs" class="envoi" style="width:100%">
            <option value="">&nbsp;</option>
            <?php
			$res_soc=mysql_query("SELECT * FROM fournisseur ORDER BY NomFrs");
			$i=mysql_num_rows($res_soc);
			while($remplir=mysql_fetch_object($res_soc)){
				?>
			<option value="<?=($remplir->codeFrs);?>" >
			  <?=($remplir->NomFrs);?>
			  </option>
			<?php
					} ?>
          </select> 
		 </td>
         <td></td>
         <td></td>
	<td><input type="text" id="rda" name="rda" style="width:100%"></td>
	<td><input type="text" id="rbc" name="rbc" style="width:100%"></td>
	<td><input type="text" id="rbr" name="rbr" style="width:100%"></td>
	<td width="40" colspan="3" style="text-align: right">
		<input src="<?=URL_APP;?>images/loop.gif" type="image" title="Rechercher" class="btn btn-default">
	</td>
    </tr>
      <tbody id="lesdonnees">
     	<tr>
     		<td colspan="16" style="text-align:center;">
            	<img src="<?=URL_APP;?>images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun compte à afficher
            </td>
     	</tr>
        </tbody>
        <tfoot>
       <tr>
          <td colspan="16"  style="text-align:center;border-top:1px dotted #000;padding-left:50px;padding-right:50px;">
                <img src="<?=URL_APP;?>images/buttons/premier.png" id="premier" title="premier"  name="pg" align="absmiddle" class="pg"/>
                <img src="<?=URL_APP;?>images/buttons/precedent.png" id="precedent" title="precedent"  name="pg" align="absmiddle" class="pg"/>
                <select name="pges" id="pages" style="border:1px #09C solid;width:45px"> 
                 </select>
                <img src="<?=URL_APP;?>images/buttons/suivant.png" id="suivant" title="suivant"  name="pg" align="absmiddle" class="pg" />
                <img src="<?=URL_APP;?>images/buttons/dernier.png" id="dernier" title="dernier"  name="pg" align="absmiddle" class="pg" />
			</td>
        </tr>
    </tfoot>
      </table>
      </form>
</div>
</div>
<div id="limage">
</div>
<div id="ledetail">
<img src="<?=URL_APP;?>images/close.png" title="Fermer" id='fermer'/>
<div id="lefichier" style="width:85%;left:6%;">
 </div>
</div>	
</body>
</html>