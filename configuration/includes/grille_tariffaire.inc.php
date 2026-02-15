<?php 
//include('includes/session.inc.php');
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//=============Permission sur la page
extract($_GET);
	
if(isset($idModif) && $idModif != ''){
	$rs_cat = mysql_query("SELECT designation FROM categorie_personnel WHERE id=$idModif");
	if($cat = mysql_fetch_object($rs_cat)){
		$Udesignation = $cat->designation;
	}

}
?>

<style>
	
</style>

<form name="formulaire" id="formulaire" method="post">
    <table width="100%">
		<tr>
			<th width="15%" height="37" scope="row">Categorie Personnel</th>
			<td width="70%">: <?=$Udesignation?></td>
		  <th width="5%" scope="row">	
			  <input type="hidden" id="idModif" value="<?=$idModif?>">
</th>
		  <td width="5%">&nbsp;</td>
		</tr>
		<tr>
			<td colspan="4">
			  <table id="liste" style="width:100%">
				<tr>
				  <th width="20%">Zone Geographique</th>
				  <th width="15%">PETIT DEJEUNER</th>
				  <th width="15%">DEJEUNER</th>
						<th width="15%">DINER</th>
				  <th width="15%">INDEM. DEPL avec Prise en charge</th>
				  <th width="15%">INDEM. DEPL sans Prise en charge</th>
						<th width="5%"></th>
				</tr>
					<?php 
						$rs = mysql_query("SELECT id,designation FROM zone_geographique");
						while($zone = mysql_fetch_object($rs)){
							$Upet_dej = 0;
								$Udej =  0;
								$Udiner = 0;
								$Uindem_dep = 0;
								$Uindem_sans = 0;
							$rs_grille = mysql_query("SELECT * FROM grille_tarifaire WHERE idCategorie = $idModif AND idZone = $zone->id");
							if($grille = mysql_fetch_object($rs_grille)){
								$Upet_dej = $grille->petit_dej;
								$Udej = $grille->dej;
								$Udiner = $grille->diner;
								$Uindem_dep = $grille->indem_avec_pec;
								$Uindem_sans = $grille->indem_depl_sans_pec;
							}
						
					?>
				<tr class="impair" >
						
				  <td style="padding: 10px 5px;"><?=$zone->designation?></td>
				  <td style="padding: 10px 5px;">
					<input type="number" style="width: 90%" value="<?=$Upet_dej?>" id="pet_dej_<?=$zone->id?>">
				  </td>
						<td style="padding: 10px 5px;">
						  <input type="number" style="width: 90%" value="<?=$Udej?>" id="dej_<?=$zone->id?>">
						</td><td style="padding: 10px 5px;">
						  <input type="number" style="width: 90%" value="<?=$Udiner?>" id="dinner_<?=$zone->id?>">
						</td>
						<td style="padding: 10px 5px;">
						  <input type="number" style="width: 90%" value="<?=$Uindem_dep?>" id="indem_avec_pec_<?=$zone->id?>">
						</td>
						<td style="padding: 10px 5px;">
						  <input type="number" style="width: 90%" value="<?=$Uindem_sans?>" id="indem_depl_sans_pec_<?=$zone->id?>">
						</td>
				  <td style="padding: 10px 5px;">
					<img src="images/valide.png" name="Enregistrer" title="Enregistrer Zone :  <?=$zone->designation?>" id="<?=$zone->id?>" />
				  </td>
					</tr>
					
					<?php }?>
			  </table>
			</td>
		</tr>
	</table>
</form>

<script>

	$(function(){
		$("#liste").on('click',"img[name=Enregistrer]",function(){
			idZone=this.id;
			idModif = $("#idModif").val();
			pet_dej = $(`#pet_dej_${idZone}`).val();
			dej = $(`#dej_${idZone}`).val();
			dinner = $(`#dinner_${idZone}`).val();
			indem_avec_pec =$(`#indem_avec_pec_${idZone}`).val();
			indem_depl_sans_pec = $(`#indem_depl_sans_pec_${idZone}`).val();
			$.confirm({
			text:'Voulez vous vraiment enregistrer ?',
			confirm:function(button){
				$.post(
					"configuration/ajax/grille_taraifaire.ajax.php",
					{idZone:idZone,idModif:idModif,pet_dej:pet_dej,
					 dej:dej,dinner:dinner,indem_avec_pec:indem_avec_pec,
					 indem_depl_sans_pec:indem_depl_sans_pec
					},
					function(data){
						if((data.erreur!=null && data.erreur!='')){
							messageBox(data.erreur,'images/err.png','err');
						}else{
							messageBox(data.message,'images/valide.png','information');
							  

						}
					},"json"
					  
				)
			}});
			
		})
	})
</script>