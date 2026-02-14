<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');

include("../includes/pagination.class.php");
//=============================Tableau json
$json=array();
//=============================
if(!isset($page) or $page=='' or empty($page) or trim(strtoupper($page))=='NULL') $page=1;
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="Session terminée, veuillez vous reconnectez SVP!!";
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 
//====================tri
if(isset($Tri) && $Tri!=''){
	$_SESSION['Trier_order']=$Tri;
	}
else if(!isset($_SESSION['Trier_order'])){
	$_SESSION['Trier_order']='dateOrdre DESC';
	}
//==============================Config connexion  a la base de données
include('../includes/config.inc.php');
//=========== societe filtre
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
	$filtre_soc=" AND ordre_paiement.idSociete IN(".$Rste.")";
	else
	$filtre_soc=" AND ordre_paiement.idSociete IN(".$lessociete.")";
	
	}
else
{   
	$filtre_soc=" AND ordre_paiement.idSociete = '".$_SESSION['util_gda_idSociete']."'";	}
	
	
if($_SESSION['util_gda_supp']==1){
	$foltre_user="";
}
elseif($_SESSION['util_gda_signataire']==0){
	$foltre_user=" AND ordre_paiement.idCreate=".$_SESSION['util_gda_idUser']."";
	}else{
	$foltre_user=" ";
		}
if($rdated!=''){
		$str_dated=''.($rdated).'';
		}else{
		$str_dated='%'	;
			}
if($rdatef!=''){
		$str_datef=''.($rdatef).'';
		}else{
		$str_datef='%'	;
			}
			
if($rbudget!=''){
		$str_rbudget='%'.$rbudget.'%';
		}else{
		$str_rbudget='%';
			}
//////////////////////////////////////superAdmin
if($_SESSION['util_gda_supp']==0){
	$str_dne=$_SESSION['util_gda_code_dne'];
	}

if($rdesignation!=''){
		$str_rdesignation='%'.$rdesignation.'%';
		}else{
		$str_rdesignation='%'	;
			}
if($rentite!=''){
		$str_rentite='%'.$rentite.'%';
		}else{
		$str_rentite='%'	;
			}
if($rfournisseur!=''){
		$str_rfournisseur='%'.$rfournisseur.'%';
		}else{
		$str_rfournisseur='%'	;
			}
if($rlignebudgetaire!=''){
		$str_rlignebudgetaire='%'.$rlignebudgetaire.'%';
		}else{
		$str_rlignebudgetaire='%'	;
			}
if($robjet!=''){
		$str_robjet='%'.$robjet.'%';
		}else{
		$str_robjet='%'	;
			}

if($rreference!=''){
		$str_rreference='%'.$rreference.'%';
		}else{
		$str_rreference='%'	;
			}
		
	$lignes='';
	$sql_nbre="
			SELECT s.RS AS societe,ordre_paiement.id,reference,dateOrdre,frs.nom fournisseur,
			entite,designation,
			objetDepense,budget,ligneBudgetaire,montantBrut,(montantBrut*ir/100) as ir,(montantBrut*ir/100)+montantBrut AS totalNet,
			idVP,idSG,idTR,idVPRefus,idSGRefus,idTRRefus
		FROM `ordre_paiement` JOIN societe s ON s.id=ordre_paiement.idSociete
		JOIN frs_beneficiaire frs ON frs.id=ordre_paiement.idFrs
		WHERE  reference LIKE '$str_rreference'
				AND frs.nom LIKE '$str_rfournisseur' 
				AND entite LIKE '$str_rentite' 
				AND designation LIKE '$str_rdesignation' 
				AND objetDepense LIKE '$str_robjet' 
				AND budget LIKE '$str_rbudget'
				AND ligneBudgetaire LIKE '$str_rlignebudgetaire'
				AND dateOrdre BETWEEN '$str_dated' AND '$str_datef'
				$foltre_user
				$filtre_soc
	";
	//die($sql_nbre);
	$ss=mysql_query($sql_nbre);
	$nbre=mysql_num_rows($ss);
	//============================pagination
	
	$pagina=new pagination(20,$nbre,$page);
	$sql=$sql_nbre.$pagina->__get('limit');
	$json['nbrePages']=$pagina->__get('nbrPages');
	$json['lespages']=$pagina->__get('lespages');
	$json['pageCourante']=$pagina->__get('pageEncour');
	//============================fin pagination
	$json['nbreEnre']=$nbre;
	
	$result =mysql_query($sql);
	//echo mysql_error();
	if($nbre>0){
		$alt=0;
		///=======================Afficher les utilisateurs
	 while($table=mysql_fetch_object($result))
	  {
		  
		  $alt++;
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
		  if($table->idVP!=0 || $table->idSG!=0 || $table->idTR!=0 || $table->idVPRefus!=0 || $table->idSGRefus!=0 || $table->idTRRefus!=0 || $_SESSION['util_gda_signataire']!=0) {
		  	$suppr='';
			if($table->totalNet>=100000){
			  if($table->idVP!=0) $vp='<img src="images/signer.png" title="Signé">';
			  else if ($table->idVPRefus!=0) $vp='<img src="images/refuser.png" title="Refusé">';
			  else  $vp='<img src="images/attente.png" title="En attente">';
			}else $vp='--';
			
			if($table->totalNet>=50000 && $table->totalNet<=100000){
			  if($table->idSG!=0) $sg='<img src="images/signer.png" title="Signé">';
			  else if ($table->idSGRefus!=0) $vp='<img src="images/refuser.png" title="Refusé">';
			  else  $sg='<img src="images/attente.png" title="En attente">';
			}else $sg='--';
		  if($table->idTR!=0) $tr='<img src="images/signer.png" title="Signé">';
		  else if ($table->idTRRefus!=0) $vp='<img src="images/refuser.png" title="Refusé">';
		  else  $tr='<img src="images/attente.png" title="En attente">'; 
		  
			
			
		  }
		  else{
			$suppr='<img src="images/delete.gif" name="Supprimer" alt="'.$table->reference.'" 
			title="Supprimer '.$table->reference.'"  class="permission" id="'.$table->idbl.'">';
		  }
		  
	  $lignes.='
      <tr class="'.$cl.'">
	  <td>'.$table->societe.'</td>
      	<td>'.$table->reference.'</td>
		<td>'.DateFormating($table->dateOrdre).'</td>
		<td>'.$table->fournisseur.'</td>
		<td>'.$table->entite.'</td>
		<td>'.$table->designation.'</td>
		<td>'.$table->objetDepense.'</td>
		<td>'.$table->budget.'</td>
		<td>'.$table->ligneBudgetaire.'</td>
		<td align="right">'.number_format($table->montantBrut,2,',',' ').'</td>
		<td align="right">'.number_format($table->ir,2,',',' ').'</td>
		<td align="right">'.number_format($table->totalNet,2,',',' ').'</td>
		<td>
		'.$vp.'
		</td>
      	<td>
		'.$sg.'
		</td>
      	<td>
		'.$tr.'
		</td>
		<td>
		'.$suppr.'
		<td>
		<img src="images/edit.gif" name="Modifier" title="Modifier '.$table->reference.'" 
		 class="permission" id="'.$table->id.'"></td>
      	
       </tr>';
	  	}
	}else{
		$lignes.='
      <tr >
      	<td colspan="13" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun enregistrement !!
            </td>
		</tr>';
		}
	$lignes.='<script language="javascript">
	$(function(){
		$("[name=Modifier]").click(function(){
				cl=this.id;
				modifierOP(cl);			
			});
		$("[name=Supprimer]").click(function(){
			if(confirm("Attention \\nVoulez vous vraiment supprimer l\'ordre de aiement N° : "+this.alt+" et toutes ses lignes!!??"))
				id=this.id;
				$.post("ajax/ordre_paiement.ajax.php", 
				{idSupp:id} , 
				function(data){
				if(data.erreur!=null && data.erreur!="" ){
					$("#message").css("color","red");
					$("#message").empty().append(\'<img src="images/err.png" align="center"/> \'+data.erreur).hide().fadeIn("slow");
				}else{
					chercher(1,"");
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