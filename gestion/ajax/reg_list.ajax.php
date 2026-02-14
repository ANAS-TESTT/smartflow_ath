<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');

include("../../includes/pagination.class.php");
//=============================Tableau json
$json=array();
//=============================
if(!isset($page) || $page=='') $page=1;
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="Session terminée, veuillez vous reconnectez SVP!!";
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 
//====================tri
if(isset($Tri) && $Tri!=''){
	$_SESSION['Trier_rc']=$Tri;
	}
else if(!isset($_SESSION['Trier_rc'])){
	$_SESSION['Trier_rc']='numbl DESC';
	}
//==============================Config connexion  a la base de données
include('../../includes/config.inc.php');
//==============================con tmp
switch($bl){
	case 'ts':{
		$hav="";
		break;
		}
	case 'ns':{
		$hav="HAVING SUM(total)>SUM(regle)";
		break;
		}
	case 's':{
		$hav="HAVING SUM(total)<=SUM(regle)";
		
		break;
		}
	}

if($rdated!=''){
		$str_dated=''.ReDateFormating($rdated).'';
		}else{
		$str_dated='%'	;
			}
if($rdatef!=''){
		$str_datef=''.ReDateFormating($rdatef).'';
		}else{
		$str_datef='%'	;
			}

if($rclient!=''){
		$str_client=''.$rclient.'';
		}else{
		$str_client='%'	;
			}

if($rbl!=''){
		$str_bl='%'.$rbl.'%';
		}else{
		$str_bl='%'	;
			}
	
	$lignes='';
	$sql_nbre="
		SELECT datebl,idbl,numbl,SUM(total) as total,SUM(regle) AS regle ,	SUM(total)-SUM(regle) AS rar
		FROM(
		SELECT bl.datebl,bl.id AS idbl,bl.numbl,
			(qte*pu*1.2) AS total,0 AS regle
			FROM bl_ent bl JOIN bl_detail bld ON bl.id=bld.idBL
			
			WHERE  bl.cpt_cli LIKE '$str_client'
				AND bl.datebl BETWEEN '$str_dated' AND '$str_datef'
				AND bl.numbl LIKE '$str_bl'
				AND bl.code_dne = '".$_SESSION['util_gda_code_dne']."'
				
		UNION ALL
			
			SELECT bl.datebl,bl.id AS idbl,bl.numbl,
			0 AS total,(CASE WHEN r.montant IS NULL THEN 0 ELSE r.montant END) AS regle
			
			FROM bl_ent bl 
			
			LEFT JOIN reglement r ON r.idBL=bl.id
			WHERE bl.cpt_cli LIKE '$str_client'
				AND bl.datebl BETWEEN '$str_dated' AND '$str_datef'
				AND bl.numbl LIKE '$str_bl'
				AND bl.code_dne = '".$_SESSION['util_gda_code_dne']."'
			) aa
			
			GROUP BY datebl,idbl ,numbl
			$hav
			ORDER BY ".$_SESSION['Trier_rc']."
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
	if($nbre>0){
		$alt=0;
		///=======================Afficher les utilisateurs
	 while($table=mysql_fetch_object($result))
	  {
		  
		  $alt++;
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
		  
	  $lignes.='
      <tr class="'.$cl.'">
      	<td>'.$table->numbl.'</td>
		<td>'.DateFormating($table->datebl).'</td>
		<td align="right">'.number_format($table->total,2,',',' ').'</td>
		<td align="right">'.number_format($table->regle,2,',',' ').'</td>
		<td align="right">'.number_format($table->rar,2,',',' ').'</td>
      	
      	<td>
		<img src="images/rc.png" name="Modifier" title="Règlements pour '.$table->numbl.'" 
		 class="permission" id="'.$table->idbl.'" style="width:16;height:16">
		</td>
       </tr>';
	  	}
	}else{
		$lignes.='
      <tr >
      	<td colspan="6" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun enregistrement !!
            </td>
		</tr>';
		}
	$lignes.='<script language="javascript">
	$(function(){
		$("[name=Modifier]").click(function(){
				cl=this.id;
				addRelement(cl);			
			});
		
	});
	</script>';
//======================================================Envoyer les lignes trouvées
	$json['lignes']=$lignes;

echo(json_encode($json));
?>