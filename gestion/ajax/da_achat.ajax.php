<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//=============================Tableau json
$json=array();
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="Session terminée, veuillez vous reconnectez SVP!!";
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 
//==============================Fonction pour la recuperation du detail
$json['totalbl']='0,00';
function recupererTOTAL($id){
	$sql_detail="SELECT sum(pu*qte) as total
						FROM bl_detail bld JOIN bl_ent bl ON bl.id=bld.idDA
						WHERE idDA=$id";
						//die($sql_detail);
			$resultat_detail=mysql_query($sql_detail);
			if($retour=mysql_fetch_object($resultat_detail))
			return $retour->total;
			else
			return '0';
	}

function recupererDetail($id){
			$lignes='';
			$sql_detail="SELECT DISTINCT  cb.code2,cb.libelle,bl.frs_check,bld.id,bld.unite,bld.pu ,bld.qte,
						ar.nomArticle AS article,bld.articleSaisi	,pu*qte as totalttc,pu1,pu2,pu3,pu4,
						bl.dateValid,bl.idValid,bl.idVP,bl.idSG,bl.idTR,  bld.codeBudget as code, bld.familleArticle, cb.libelle AS codeBudget
						FROM bl_detail bld JOIN bl_ent bl ON bl.id=bld.idDA
						LEFT JOIN article ar ON ar.codeArticle=bld.article
						LEFT JOIN codebudget cb on cb.code2 = bld.codeBudget
						
						WHERE idDA=$id";
						//die($sql_detail);
			$resultat_detail=mysql_query($sql_detail);
			$nbre =mysql_num_rows($resultat_detail);
			if($nbre>0){
				$alt=0;
			while($retour=mysql_fetch_object($resultat_detail)){
				$alt++;
				$upd='';
				  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
					// si validé ou il s'agit d'un signataire
				$upd='
				<td style="text-align:right">
				<img src="../images/edit.gif" name="ModifierD" title="Modifier " 
				calss="present" id="'.$retour->id.'">
				</td>
				<td></td>';
			  $lignes.='

			  <tr class="'.$cl.'">
				<td>'.$retour->code2.' '.$retour->libelle.'</td>
				<td>'.$retour->familleArticle.'</td>
				<td>'.$retour->article.'</td>
				<td>'.$retour->articleSaisi.'</td>
				<td>'.$retour->unite.'</td>
				<td align="right">'.number_format($retour->qte,2,',',' ').'</td>
				<td align="right">'.number_format($retour->pu1,2,',',' ').'</td>
				<td align="right">'.number_format($retour->pu2,2,',',' ').'</td>
				<td align="right">'.number_format($retour->pu3,2,',',' ').'</td>
				<td align="right">'.number_format($retour->pu4,2,',',' ').'</td>
				<td align="right">'.number_format($retour->totalttc,2,',',' ').'
				<input type="hidden" id="myHidden" value="" />
				</td>
				'.$upd.'
			   </tr>';
				}
	}else{
		$lignes.='
      <tr>
      	<td colspan="10" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucune ligne !!
            </td>
		</tr>';
		}
	return $lignes;	
}
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//==============================con tmp
if(isset($rafraichir)){
	$data=array();
	// articles 
	$req=mysql_query("select * from article WHERE famille = '".$famille."' order by nomArticle");
       while($rech=mysql_fetch_object($req)){
		   $fam.="<option value='".$rech->codeArticle."'> ".$rech->nomArticle." </option>";
		}
	$data['famille']=$fam;
	die(json_encode($data));
	
}

if(isset($detail)){
	switch($detail){
		case 0:{
			//========recuperation ligne pour la modification
			if(isset($recuperer)){
				$sql_recuperer=mysql_query("SELECT bld.*
											FROM bl_detail bld  JOIN bl_ent s ON s.id=bld.idDA
												WHERE bld.id=$recuperer ");
				if($recup=mysql_fetch_object($sql_recuperer))
				{
					//===Liste articles
						$sql_art=mysql_query("SELECT *
											FROM article
											WHERE famille LIKE'".$recup->familleArticle."'");
							$json['article'].='<option value="">&nbsp;</option>';
						while($art=mysql_fetch_object($sql_art))
						{
							if($art->codeArticle==$recup->article) $selected='selected'; else $selected='';
							$json['article'].='<option value="'.$art->codeArticle.'" '.$selected.'>'.$art->nomArticle.'</option>';
						}
					//$json['article']=$recup->article;
					$json['articleSaisi'] = $recup->articleSaisi;
					$json['qte']=$recup->qte;
					$json['unite']=$recup->unite;
					$json['pu']=$recup->pu;
					$json['pu1']=$recup->pu1;
					$json['pu2']=$recup->pu2;
					$json['pu3']=$recup->pu3;
					$json['pu4']=$recup->pu4;
					$json['codeBudget']= $recup->codeBudget;
					$json['famille']=$recup->familleArticle;
					die(json_encode($json));
					}
				}
			$json['lignes']=recupererDetail($idModif);
			$tt=recupererTOTAL($idModif);
			$json['totalblttc']=number_format($tt,2,',',' ');
			die(json_encode($json));
			break;
			}
		case 1:{
			if($ligneModif!=''){

				//===========Modification de ligne
				$sql_detail_update="UPDATE  bl_detail 
				SET idDA=$idModif,article='".addslashes($Uarticle)."', familleArticle='".addslashes($famille)."', codeBudget='".addslashes($codeBudget)."',
				unite='$Uunite',qte='$Uqte',pu='$Upu'
				,pu1='$Upu1',pu2='$Upu2',pu3='$Upu3',pu4='$Upu4'
				WHERE id=$ligneModif";
				$rs=mysql_query($sql_detail_update);
				if(!$rs){
					$json["erreur"]='Erreur bd : '.mysql_error();
				}else{
					$json['message']='Ligne Modifiée!!';
				}
				}//===========fin modif
			else{
					$json["erreur"]="Veuillez sélectionner une ligne d'abord!";
					die(json_encode($json));
			}///========fin insert
			$json['lignes']=recupererDetail($idModif);
			$tt=recupererTOTAL($idModif);
			$json['totalblttc']=number_format($tt,2,',',' ');
			die(json_encode($json));
			break;
			}
		case 2:{
//===============================================Trace Suppresion
				$rs_del=mysql_query("
				INSERT INTO `bl_detail_del`(`idLigne`, `idDelete`, `idDA`, `article`, `qte`, `unite`, `pu`, `observation`, `pu1`, `pu2`, `pu3`, `pu4`, `codeBudget`, `familleArticle`, `articleSaisi`)
				
				SELECT id,".$_SESSION['util_gda_idUser'].",`idDA`, `article`, `qte`, `unite`, `pu`, `observation`, `pu1`, `pu2`, `pu3`, `pu4`, `codeBudget`, `familleArticle`, `articleSaisi`
				FROM bl_detail
				WHERE id=$idSupp");

			//================================================Suppression BL
				$rs=mysql_query("DELETE FROM bl_detail  
								WHERE id=$idSupp");

				if(!$rs){
					$json["erreur"]='Erreur bd : '.mysql_error();
				}else{
					$json['message']='Suppression ligne effectuée avec succès!!';
					$json['lignes']=recupererDetail($idModif);
					$tt=recupererTOTAL($idModif);
					$json['totalblttc']=number_format($tt,2,',',' ');
					die(json_encode($json));
				}
			break;}		
		}

	}///===================fin traitement detail

if(isset($idSupp)){
//===============================================Trace Suppression
				$rs_del=mysql_query("
				INSERT INTO `bl_detail_del`(`idLigne`, `idDelete`, `idDA`, `article`, `qte`, `unite`, `pu`, `observation`, `pu1`, `pu2`, `pu3`, `pu4`, `codeBudget`, `familleArticle`, `articleSaisi`)
				
				SELECT id,".$_SESSION['util_gda_idUser'].",`idDA`, `article`, `qte`, `unite`, `pu`, `observation`, `pu1`, `pu2`, `pu3`, `pu4`, `codeBudget`, `familleArticle`, `articleSaisi`
				FROM bl_detail
								WHERE idDA=$idSupp

								");
	echo mysql_error();
	//================================================Supp detail BL
	$rs=mysql_query("DELETE FROM bl_detail  
					WHERE idDA=$idSupp");

			//===============================================Trace Suppression entete
			$rs_del=mysql_query("
			INSERT INTO `bl_ent_del`(`date_creat`, `date_modif`, `h_creat`, `h_modif`, `user_creat`, `user_modif`, 
			`idDelete`, `idDoc`, `idDept`,  `refda`, `dateda`, `objetDem`, `idValid`, `idSociete`, `observation`, `dateValid`, 
			`heureValid`, `idVP`, `dateVP`, `heureVP`, `idSG`, `dateSG`, `heureSG`, `idTR`, `dateTR`, `heureTR`, `idVRefus`, 
			`dateVRefus`, `heureVRefus`, `idVPRefus`, `dateVPRefus`, `heureVPRefus`, `idSGRefus`, `dateSGRefus`, `heureSGRefus`, 
			`idTRRefus`, `dateTRRefus`, `heureTRRefus`, `frs_check`, `frs1`, `frs2`, `frs3`, `frs4`, `fourniss4`, `observationSG`, 
			`refBc`, `fourniss1`, `fourniss2`, `fourniss3`, `idDevise`, `ipModif`, `ipInsert`) 
			
			
			SELECT `date_creat`, `date_modif`, `h_creat`, `h_modif`, `user_creat`, `user_modif`,
			".$_SESSION['util_gda_idUser'].", `id`, `idDept`,  `refda`, `dateda`, `objetDem`, `idValid`, `idSociete`, `observation`, `dateValid`, 
			`heureValid`, `idVP`, `dateVP`, `heureVP`, `idSG`, `dateSG`, `heureSG`, `idTR`, `dateTR`, `heureTR`, `idVRefus`, 
			`dateVRefus`, `heureVRefus`, `idVPRefus`, `dateVPRefus`, `heureVPRefus`, `idSGRefus`, `dateSGRefus`, `heureSGRefus`, 
			`idTRRefus`, `dateTRRefus`, `heureTRRefus`, `frs_check`, `frs1`, `frs2`, `frs3`, `frs4`, `fourniss4`, `observationSG`,
			 `refBc`, `fourniss1`, `fourniss2`, `fourniss3`, `idDevise`, `ipModif`, `ipInsert` FROM `bl_ent`
			WHERE id=$idSupp	");
	//================================================Suppression BL

	$rs=mysql_query("DELETE FROM bl_ent  
					WHERE id=$idSupp");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Suppression effectuée avec succès!!';
	}
	}
else if(isset($idModif) && $idModif!=''){
	//================================================Modification 
	$rs=mysql_query("UPDATE bl_ent 
	SET  refBc='".$refBc."',
	frs_check='".addslashes($frs_check)."',fourniss1='".addslashes($Ufrs1)."',

	fourniss2='".addslashes($Ufrs2)."',fourniss3='".addslashes($Ufrs3)."',

	fourniss4='".addslashes($Ufrs4)."',idDevise='$Udevise',
	user_modif=".$_SESSION['util_gda_idUser'].",
	h_modif='".date('H:i')."',date_modif='".date('Y-m-d')."'
	WHERE id=".$idModif."");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['idModif']=$idModif;
		//===========Modification de ligne
		$p='pu'.$frs_check;
				$sql_detail_update="UPDATE  bl_detail 
				SET pu=".$p."
				WHERE idDA=$idModif";
				$rs=mysql_query($sql_detail_update);
		$json['message']='Modification effectuée avec succès!!';
	}
	}
else{
	//=================================Insertion user
	$rs=mysql_query("INSERT INTO bl_ent 
	SET observation='".addslashes($Uobservation)."',dateda='".($Udateda)."',user_creat=".$_SESSION['util_gda_idUser'].",objetDem='".addslashes($Uobjet)."',
	idDevise='$Udevise',idSociete='".$_SESSION['util_gda_idSociete']."',idValid='$UidValid',
	h_creat='".date('H:i')."',date_creat='".date('Y-m-d')."'");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['idModif']=mysql_insert_id();
		$json['message']='Insertion effectuée avec succès!!';
	}
	}
echo(json_encode($json));
?>

