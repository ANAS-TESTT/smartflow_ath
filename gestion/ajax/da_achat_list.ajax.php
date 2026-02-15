<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
include("../../includes/pagination.class.php");
//=============================Tableau json
$json=array();
//=============================
if(!isset($page) || $page=='') $page=1;
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="Session terminée, veuillez vous reconnectez SVP!";
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 
//====================tri
if(isset($Tri) && $Tri!=''){
	$_SESSION['Trier_bl']=$Tri;
	}
else if(!isset($_SESSION['Trier_bl'])){
	$_SESSION['Trier_bl']='dateda DESC';
	}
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
	$filtre_soc=" AND bl.idSociete IN(".$Rste.")";
	else
	$filtre_soc=" AND bl.idSociete IN(".$lessociete.")";
	}
else
{   
	$filtre_soc=" AND bl.idSociete = '".$_SESSION['util_gda_idSociete']."'";
}
//==============================con tmp
	$filtre_add=" AND dateValid <>'0000-00-00' AND idSG<>0";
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
if($rdate!=''){
		$str_date='%'.($rdate).'%';
		}else{
		$str_date='%'	;
			}
if($rutilisateur!=''){
		$str_rutilisateur=''.$rutilisateur.'';
		}else{
		$str_rutilisateur='%'	;
			}
if($rvalideur!=''){
		$str_rvalideur=''.$rvalideur.'';
		}else{
		$str_rvalideur='%'	;
			}
if($rarticle!=''){
		// article fait référence au fournisseur dans ce context 
		$str_rarticle=" AND article LIKE '%$rarticle%'";
		}else{
		$str_rarticle=''	;
			}
if($runite!=''){
		// unite fait référence à l'objet de la demande dans ce context
		$str_unite=" AND bl.objetDem  LIKE '%".$runite."%'";
		}else{
		$str_unite=''	;
			}
if($rda!=''){
		$str_da='%'.$rda.'%';
		}else{
		$str_da='%'	;
			}

if($Rfrs != ''){
	$str_frs="AND case 
				when frs_check =1 then frs1 like '%".$Rfrs."%'
				when frs_check =2 then frs2 like '%".$Rfrs."%'
				when frs_check =3 then frs3 like '%".$Rfrs."%'
				when frs_check =4 then frs4 like '%".$Rfrs."%' end";
}else{
	$str_frs="";
}
	$lignes='';
	$sql_nbre="
SELECT  dateSG,s.RS AS societe,bl.dateda,bl.id AS idbl,user.nom AS user,bl.id AS refda,
			SUM(qte*pu) AS total,bl.dateValid,bl.idValid,bl.idVP,bl.idSG,bl.idTR,
			idVPRefus,idSGRefus,idTRRefus, bl.objetDem as objet, bl.observationSG as observationSG, 
            CASE bl.frs_check
				WHEN 1 THEN frs1
				WHEN 2 THEN frs2
				WHEN 3 THEN frs3
                WHEN 4 THEN frs4
			END  AS frs
			FROM bl_ent bl LEFT JOIN bl_detail bld ON bl.id=bld.idDA				
				LEFT JOIN utilisateur user ON user.id=bl.user_creat
				LEFT JOIN utilisateur valid  ON valid.id=bl.idValid 
				LEFT JOIN societe s ON s.id=bl.idSociete
			WHERE dateda LIKE '$str_date'
				AND user_creat LIKE '$str_rutilisateur'
				AND bl.id LIKE '$str_da'
				AND dateda BETWEEN '$str_dated' AND '$str_datef'
				$str_rarticle
				$str_unite
				$str_frs
				$filtre_add
				$filtre_soc
				AND bl.dateValid
			GROUP BY societe,dateda,idbl,user,refda,dateValid,idValid,idVP,idSG,idTR,
					idVPRefus,idSGRefus,idTRRefus, objet,  observationSG,frs
			ORDER BY ".$_SESSION['Trier_bl'];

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
		  $total=0;
		  $alt++;
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
		  if(DateFormating($table->dateValid)!='' || $_SESSION['util_gda_signataire']!=0){
		  	$suppr='';
		  }
		  else{
			$suppr='<img src="../images/delete.gif" name="Supprimer" alt="'.$table->refda.'" 
			title="Supprimer '.$table->refda.'"  class="permission" id="'.$table->idbl.'">';
		  }

		$sql_detail="SELECT sum(pu*qte) as total
						FROM bl_detail bld JOIN bl_ent bl ON bl.id=bld.idDA
						WHERE idDA=".$table->idbl;
						//die($sql_detail);
			$resultat_detail=mysql_query($sql_detail);
			if($retour=mysql_fetch_object($resultat_detail))
			$total= $retour->total;

		  if($table->idSG!=0) $sg='<img src="../images/signer.png" title="Signé">';
		  else if ($table->idSGRefus!=0) $sg='<img src="../images/refuser.png" title="Refusé">';
		  else  $sg='<img src="../images/attente.png" title="En attente">';

	  $ch='<input type="checkbox" name="chk" id="chk'.$table->refda.'" value="'.$table->refda.'" style="display:none">
		  <label for="chk'.$table->refda.'"><img src="../images/accrnv.png" class="check_coch" id="'.$table->refda.'"></label>';
	  $lignes.='
      <tr class="'.$cl.'">
	  <td>'.$table->societe.'</td>
      	<td>'.$table->refda.'</td>
		<td>'.DateFormating($table->dateda).'</td>
		<td>'.$table->user.'</td>
		<td>'.$table->objet.'</td>
		<td>'.$table->frs.'</td>
		<td>'.$table->observationSG.'</td>
		<td align="right">'.number_format($table->total,2,',',' ').'</td>
      	<td align="center">
		'.$sg.'
		</td>
		<td>'.DateFormating($table->dateSG).'</td>
      	<td style="text-align:right">
		'.$ch.'
		</td>
      	<td style="text-align:right">
		<img src="../images/edit.gif" name="Modifier" title="Modifier '.$table->refda.'" 
		 class="permission" id="'.$table->idbl.'">
		</td>
       </tr>';
	  	}
	}else{
		$lignes.='
      <tr >
      	<td colspan="11"  class="liste_info">
            	<img src="../images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun enregistrement !!
            </td>
		</tr>';
		}
//======================================================Envoyer les lignes trouvées
	$json['lignes']=$lignes;

echo(json_encode($json));
?>