<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');

include("../../includes/pagination.class.php");
//=============================Tableau json
$json=array();
//=============================
if(!isset($page) && $page!='') $page=1;
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="Session terminée, veuillez vous reconnectez SVP!!";
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 
//==============================Config connexion  a la base de données
include('../../includes/config.inc.php');
//==============================con tmp
	
	$lignes='';
	$sql_nbre="
			SELECT r.id, 	r.ir AS irRum,r.montantBrut,r.montantBrut*r.ir/100 AS remMontantIR  ,
	r.montantBrut-(r.montantBrut*r.ir/100) AS remMontantNet,
	idSG,idTR,idVP,idVPRefus,idSGRefus,idTRRefus
			FROM  remunerations r JOIN ordre_paiement op ON op.id=r.idOrdre 
			WHERE idOrdre=$idModif
			ORDER BY r.id DESC
	";
	//die($sql_nbre);
	$result =mysql_query($sql_nbre);
	$nbre=mysql_num_rows($result);

	if($nbre>0){
		$alt=0;
		///=======================Afficher les utilisateurs
	 while($table=mysql_fetch_object($result))
	  {
		  
		  $alt++;
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
		  
		  if($table->idSG>0 || $table->idTR>0 ||  $table->idVP>0 || $table->idVPRefus>0 || $table->idSGRefus>0 || $table->idTRRefus>0)
		  $modif='	<td></td>	<td></td>';
		  else
		  $modif='<td>
		<img src="images/delete.gif" name="SupprimerRem" alt="'.$table->montantBrut.'" 
		title="Supprimer '.$table->montantBrut.'"  class="permission" id="'.$table->id.'">
		</td>
      	<td>
		<img src="images/edit.gif" name="ModifierRem" title="Modifier '.$table->montantBrut.'" 
		 class="permission" id="'.$table->id.'">
		</td>';
	  $lignes.='
      <tr class="'.$cl.'">
      	<td>'.number_format($table->montantBrut,2,',',' ').'</td>
      	<td>'.number_format($table->irRum,2,',',' ').'</td>
		<td>'.number_format($table->remMontantIR,2,',',' ').'</td>
		<td>'.number_format($table->remMontantNet,2,',',' ').'</td>
      	'.$modif.'
       </tr>';
	  	}
	}else{
		$lignes.='
      <tr >
      	<td colspan="6" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucune occurence!
            </td>
		</tr>';
		}
	$lignes.='<script language="javascript">
	$(function(){
		$("[name=ModifierRem]").click(function(){
				cl=this.id;
				modifRemuneration(cl);			
			});
		$("[name=SupprimerRem]").click(function(){
			if(confirm("Voulez vous vraiment supprimer la remuneration : "+this.alt+"!!??"))
				id=this.id;
				idModif=$("#idModif").val();
				$.post("ajax/remuneration.ajax.php", 
				{idSupp:id} , 
				function(data){
				if(data.erreur!=null && data.erreur!="" ){
					$("#message").css("color","red");
					$("#message").empty().append(\'<img src="images/err.png" align="center"/> \'+data.erreur).hide().fadeIn("slow");
				}else{
					chercherRemuneration(idModif);
					$("#message").css("color","gray");
					$("#message").empty().append(\'<img src="images/valide.png" align="center"/> \'+data.message).hide().fadeIn("slow");
					}
				},"json");			
			});
	});
	</script>';
//======================================================Envoyer les lignes trouvées
	$json['lignes']=$lignes;

echo(json_encode($json));
?>