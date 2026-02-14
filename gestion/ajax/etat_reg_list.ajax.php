<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');

include("../includes/pagination.class.php");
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
	$_SESSION['Trier_erc']=$Tri;
	}
else if(!isset($_SESSION['Trier_erc'])){
	$_SESSION['Trier_erc']='numbl DESC';
	}
//==============================Config connexion  a la base de données
include('../includes/config.inc.php');
//==============================con tmp
if($_SESSION['util_gda_supp']==0 ){
						$rdne=$_SESSION['util_gda_code_dne'];
						}
						else{
						$rdne=$rdne;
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

if($rbl!=''){
		$str_bl=$rbl;
		}else{
		$str_bl='%'	;
			}
	
	$lignes='';
	$sql_nbre="
		SELECT dne,clt,datebl,idbl,numbl,SUM(total) as ttl,SUM(regle) AS regle ,	SUM(total)-SUM(regle) AS rar
		FROM(
		SELECT dne.lib AS dne,c.lib AS clt,bl.datebl,bl.id AS idbl,bl.numbl,
			(qte*pu*1.2) AS total,0 AS regle
			FROM bl_ent bl JOIN bl_detail bld ON bl.id=bld.idBL
			JOIN compte c ON (c.cod=bl.cpt_cli AND c.code_dne=bl.code_dne)
			JOIN dnes dne ON (dne.code_dne=bl.code_dne)
			
			WHERE  bl.cpt_cli LIKE '$rclient'
				AND bl.datebl BETWEEN '$str_dated' AND '$str_datef'
				AND bl.numbl LIKE '$str_bl'
				AND bl.code_dne LIKE '".$rdne."'
				
		UNION ALL
			
			SELECT dne.lib AS dne,c.lib AS clt,bl.datebl,bl.id AS idbl,bl.numbl,
			0 AS total,(CASE WHEN r.montant IS NULL THEN 0 ELSE r.montant END) AS regle
			
			FROM bl_ent bl LEFT JOIN reglement r ON r.idBL=bl.id
			JOIN compte c ON (c.cod=bl.cpt_cli AND c.code_dne=bl.code_dne)
			JOIN dnes dne ON (dne.code_dne=bl.code_dne)
			WHERE bl.cpt_cli LIKE '$rclient'
				AND bl.datebl BETWEEN '$str_dated' AND '$str_datef'
				AND bl.numbl LIKE '$str_bl'
				AND bl.code_dne LIKE '".$rdne."'
			) aa
			
			GROUP BY dne,clt,datebl,idbl ,numbl
			
			ORDER BY ".$_SESSION['Trier_erc']."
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
		  
				//=================Date dernier reglement
				$reg_sql=mysql_query("SELECT * FROM reglement WHERE idBL =".$table->idbl." ORDER BY date_reglement DESC");
				$nbr_reg=mysql_num_rows($reg_sql);
				if($nbr_reg>0 && $table->rar==0){
					$res=mysql_fetch_object($reg_sql);
					$dt=$res->date_reglement;
				}else{
					$dt=date('Y-m-d');	
					}
				$nbr_jrs=diffDate($table->datebl,$dt);
				//=================fin date
		  $alt++;
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
		  
	  $lignes.='
      <tr class="'.$cl.'">
      	<td>'.$table->dne.'</td>
      	<td>'.$table->clt.'</td>
      	<td>'.$table->numbl.'</td>
      	<td>'.DateFormating($table->datebl).'</td>
		<td align="right">'.$nbr_jrs.'</td>
		<td align="right">'.number_format($table->ttl,2,',',' ').'</td>
		<td align="right">'.number_format($table->regle,2,',',' ').'</td>
		<td align="right">'.number_format($table->rar,2,',',' ').'</td>
      	
      	<td>
		</td>
       </tr>';
	  	}
	}else{
		$lignes.='
      <tr >
      	<td colspan="8" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun enregistrement !!
            </td>
		</tr>';
		}
	
//======================================================Envoyer les lignes trouvées
	$json['lignes']=$lignes;

echo(json_encode($json));
?>