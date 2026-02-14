<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//=============================Tableau json
$json=array();
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//===============================Session morte

if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]=("Session terminée, veuillez vous reconnectez SVP!!");
	die(json_encode($json));
	}
//==============================Extraire les variables du post
extract($_POST); 
//==============================Fonction pour la recuperation du detail
$json['totalbl']='0,00';
function recupererTOTAL($id,$ty){
switch($ty){
					case 't':{
						
				$sql_detail="SELECT sum(pu*qte) as total

						FROM bl_detail bld JOIN bl_ent bl ON bl.id=bld.idDA

						WHERE idDA=$id


						";
						break;
						}
					case '1':{
						
				$sql_detail="SELECT sum(pu1*qte) as total

						FROM bl_detail bld JOIN bl_ent bl ON bl.id=bld.idDA

						WHERE idDA=$id


						";
						break;
						}
					case '2':{
						$sql_detail="SELECT sum(pu2*qte) as total

						FROM bl_detail bld JOIN bl_ent bl ON bl.id=bld.idDA

						WHERE idDA=$id


						";
						break;
						}
					case '3':{
						
				$sql_detail="SELECT sum(pu3*qte) as total

						FROM bl_detail bld JOIN bl_ent bl ON bl.id=bld.idDA

						WHERE idDA=$id


						";
						break;
						}
					case '4':{
				$sql_detail="SELECT sum(pu4*qte) as total

						FROM bl_detail bld JOIN bl_ent bl ON bl.id=bld.idDA

						WHERE idDA=$id


						";
						}
				
				
				
				
				
				}
	
			$resultat_detail=mysql_query($sql_detail);
			if($retour=mysql_fetch_object($resultat_detail))
			return $retour->total;
			else
			return '0';
	}
function recupererDetail($id){
			$lignes='';
			$sql_detail="SELECT  cb.code2,cb.libelle,bl.frs_check,bld.id,bld.unite,bld.pu ,bld.qte,e.code evenement,
						bld.articleSaisi ,ar.nomArticle article,pu*qte as totalttc,pu1,pu2,pu3,pu4,bl.idCreate,
						bl.dateValidDem,bl.idValidDem,  bld.codeBudget as code, bl.statut,
						bld.familleArticle, cb.libelle AS codeBudget
						FROM bl_ent bl LEFT JOIN bl_detail bld ON bl.id=bld.idDA
						LEFT JOIN evenement e ON e.code=bld.evenement
						LEFT JOIN article ar ON ar.codeArticle=bld.article
						LEFT JOIN codebudget cb on cb.code2 = bld.codeBudget
						WHERE idDA=$id
						ORDER BY id";
			$resultat_detail=mysql_query($sql_detail);
	if(!$resultat_detail){
		die (mysql_error());
	}
			$nbre =mysql_num_rows($resultat_detail);
			if($nbre>0){
				$alt=0;
			while($retour=mysql_fetch_object($resultat_detail)){
				$alt++;
				$upd='';
				  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
					// si validé ou il s'agit d'un signataire
				  if( $retour->statut!='brouillon' ){
					  $upd='<td style="text-align:right"></td>
						<td style="text-align:right"></td>
						<td style="text-align:right"></td>';
				  }
				  elseif($retour->idDept!=$_SESSION['util_gda_idDept']){
					  
					  $upd='<td style="text-align:right">
							<img src="../images/delete.gif" name="SupprimerD" 
							title="Supprimer " calss="present" id="'.$retour->id.'">
							</td>
							<td style="text-align:right">
							<img src="../images/edit.gif" name="ModifierD" title="Modifier " 
							calss="present" id="'.$retour->id.'">
							</td>
							<td style="text-align:right">
							<img src="../images/dupliqur.png" name="DupliquerD" title="Dupliquer" 
							calss="present" id="'.$retour->id.'">
							</td>';
					  
					  }
			  $lignes.='
			  <tr class="'.$cl.'">
				<td>'.$retour->libelle.'</td>
				<td>'.$retour->article.'</td>
				<td>'.$retour->articleSaisi.'</td>
				<td>'.$retour->evenement.'</td>
				<td align="right">'.number_format($retour->qte,2,',',' ').'</td>
				<td align="right">'.number_format($retour->pu1,2,',',' ').'</td>
				<td align="right">'.number_format($retour->pu2,2,',',' ').'</td>
				<td align="right">'.number_format($retour->pu3,2,',',' ').'</td>
				<td align="right">'.number_format($retour->totalttc,2,',',' ').'
				</td>
				'.$upd.'
			   </tr>';
				}
	}else{
		$lignes.='
      <tr >
      	<td colspan="13" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
            	<img src="../images/grid.task.gif" align="absmiddle" style="cursor:"> Aucune ligne !!
            </td>
		</tr>';
		}
	return $lignes;	
}

if(isset($rafraichir)){
	// articles 
	$req=mysql_query("select * from article WHERE famille = '".$famille."' order by codeArticle");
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
					$json['codeBudget']=$recup->codeBudget;
					$json['article']=$recup->article;
					$json['articleSaisi']=$recup->articleSaisi;
					$json['evenement']=$recup->evenement;
					$json['unite']=$recup->unite;
					$json['qte']=$recup->qte;
					$json['pu']=$recup->pu;
					$json['pu1']=$recup->pu1;
					$json['pu2']=$recup->pu2;
					$json['pu3']=$recup->pu3;
					$json['pu4']=$recup->pu4;
					die(json_encode($json));
					}
				}

			$json['lignes']=recupererDetail($idModif);

			$tt=recupererTOTAL($idModif,'t');
			$tt1=recupererTOTAL($idModif,'1');
			$tt2=recupererTOTAL($idModif,'2');
			$tt3=recupererTOTAL($idModif,'3');
			$tt4=recupererTOTAL($idModif,'4');

			$json['totalblttc']=number_format($tt,2,',',' ');
			$json['totalblttc_fr1']=number_format($tt1,2,',',' ');
			$json['totalblttc_fr2']=number_format($tt2,2,',',' ');
			$json['totalblttc_fr3']=number_format($tt3,2,',',' ');
			$json['totalblttc_fr4']=number_format($tt4,2,',',' ');

			die(json_encode($json));
			break;

			}

		case 1:{

			if($ligneModif!=''){

				//===========Modification de ligne
				$sql_detail_update="UPDATE  bl_detail 
				SET idDA=$idModif,articleSaisi='".addslashes($Udesignation)."', 
				article='".addslashes($Uarticle)."', evenement='".addslashes($Uevenement)."', 
				unite='$Uunite',qte='$Uqte',pu='$Upu',codeBudget='".addslashes($UcodeBudget)."'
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
				if($idModif==0 || $idModif==''){
					$json["erreur"]="Veuillez enregistrer la demande d'abord!";
					die(json_encode($json));
					}
				//===============Insertion de ligne
				$sql_detail_insert="INSERT INTO bl_detail 
				SET idDA=$idModif,articleSaisi='".addslashes($Udesignation)."', 
				article='".addslashes($Uarticle)."', evenement='".addslashes($Uevenement)."', 
				unite='$Uunite',qte='$Uqte',pu='$Upu',codeBudget='".addslashes($UcodeBudget)."'
				,pu1='$Upu1',pu2='$Upu2',pu3='$Upu3',pu4='$Upu4'";
				$rs=mysql_query($sql_detail_insert);
				if(!$rs){
					$json["erreur"]='Erreur bd : '.mysql_error();
				}else{
					$json['message']='Ligne ajoutée!!';
				}
			}///========fin insert

			$json['lignes']=recupererDetail($idModif);

			

			$tt=recupererTOTAL($idModif,'t');
			$tt1=recupererTOTAL($idModif,'1');
			$tt2=recupererTOTAL($idModif,'2');
			$tt3=recupererTOTAL($idModif,'3');
			$tt4=recupererTOTAL($idModif,'4');

			$json['totalblttc']=number_format($tt,2,',',' ');
			$json['totalblttc_fr1']=number_format($tt1,2,',',' ');
			$json['totalblttc_fr2']=number_format($tt2,2,',',' ');
			$json['totalblttc_fr3']=number_format($tt3,2,',',' ');
			$json['totalblttc_fr4']=number_format($tt4,2,',',' ');

			die(json_encode($json));

			break;

			}

		case 2:{
//===============================================Trace Suppresion
				$rs_del=mysql_query("
				INSERT INTO `bl_detail_del`(`idLigne`, `idDelete`, `idDA`, `article`, `qte`, `unite`, `pu`, `observation`, 
				`pu1`, `pu2`, `pu3`, `pu4`, `codeBudget`, `familleArticle`, `articleSaisi`)
				
				SELECT id,".$_SESSION['util_gda_idUser'].",`idDA`, `article`, `qte`, `unite`, `pu`, `observation`, 
				`pu1`, `pu2`, `pu3`, `pu4`, `codeBudget`, `familleArticle`, `articleSaisi`
				FROM bl_detail
								WHERE id=$idSupp

								");
			//================================================Suppression BL

				$rs=mysql_query("DELETE FROM bl_detail  

								WHERE id=$idSupp

								");

				if(!$rs){

					$json["erreur"]='Erreur bd : '.mysql_error();

				}else{

					

					$json['message']='Suppression ligne effectuée avec succès!!';

					$json['lignes']=recupererDetail($idModif);

					

			$tt=recupererTOTAL($idModif,'t');
			$tt1=recupererTOTAL($idModif,'1');
			$tt2=recupererTOTAL($idModif,'2');
			$tt3=recupererTOTAL($idModif,'3');
			$tt4=recupererTOTAL($idModif,'4');

			$json['totalblttc']=number_format($tt,2,',',' ');
			$json['totalblttc_fr1']=number_format($tt1,2,',',' ');
			$json['totalblttc_fr2']=number_format($tt2,2,',',' ');
			$json['totalblttc_fr3']=number_format($tt3,2,',',' ');
			$json['totalblttc_fr4']=number_format($tt4,2,',',' ');

					die(json_encode($json));

				}

			break;}		

		}
	}///===================fin traitement detail

if(isset($idSupp)){
	//===============================================Trace Suppression
				$rs_del=mysql_query("
				INSERT INTO `bl_detail_del`(`idLigne`, `idDelete`, `idDA`, `article`, `qte`, `unite`, `pu`, `observation`,
				`pu1`, `pu2`, `pu3`, `pu4`, `codeBudget`, `familleArticle`, `articleSaisi`)
				SELECT id,".$_SESSION['util_gda_idUser'].",`idDA`, `article`, `qte`, `unite`, `pu`, `observation`,
				`pu1`, `pu2`, `pu3`, `pu4`, `codeBudget`, `familleArticle`, `articleSaisi`
				FROM bl_detail
				WHERE idDA=$idSupp");
	echo mysql_error();
	//================================================Supp detail BL
	$rs=mysql_query("DELETE FROM bl_detail  
					WHERE idDA=$idSupp
					");
			//===============================================Trace Suppression entete
			$rs_del=mysql_query("
			INSERT INTO `bl_ent_del`(`date_creat`, `date_modif`, `h_creat`, `h_modif`, `user_creat`, `user_modif`, 
			`idDelete`, `idDoc`, `idDept`, `refda`, `dateda`, `objetDem`, `idValid`, `idSociete`, `observation`, `dateValid`, 
			`heureValid`, `idVP`, `dateVP`, `heureVP`, `idSG`, `dateSG`, `heureSG`, `idTR`, `dateTR`, `heureTR`, `idVRefus`, 
			`dateVRefus`, `heureVRefus`, `idVPRefus`, `dateVPRefus`, `heureVPRefus`, `idSGRefus`, `dateSGRefus`, `heureSGRefus`, 
			`idTRRefus`, `dateTRRefus`, `heureTRRefus`, `frs_check`, `frs1`, `frs2`, `frs3`,  `observationSG`, 
			`refBc`,  `idDevise`, `ipModif`, `ipInsert`) 
			
			
			SELECT `date_creat`, `date_modif`, `h_creat`, `h_modif`, `user_creat`, `user_modif`,
			".$_SESSION['util_gda_idUser'].", `id`,`idDept`, `refda`, `dateda`, `objetDem`, `idValid`, `idSociete`, 
			`observation`, `dateValid`, 
			`heureValid`, `idVP`, `dateVP`, `heureVP`, `idSG`, `dateSG`, `heureSG`, `idTR`, `dateTR`, `heureTR`, `idVRefus`, 
			`dateVRefus`, `heureVRefus`, `idVPRefus`, `dateVPRefus`, `heureVPRefus`, `idSGRefus`, `dateSGRefus`, `heureSGRefus`, 
			`idTRRefus`, `dateTRRefus`, `heureTRRefus`, `frs_check`, `frs1`, `frs2`, `frs3`,   `observationSG`,
			 `refBc`,  `idDevise`, `ipModif`, `ipInsert` FROM `bl_ent`
			WHERE id=$idSupp	");
	//================================================Suppression BL

	$rs=mysql_query("DELETE FROM bl_ent  

					WHERE id=$idSupp

					");

	if(!$rs){

		$json["erreur"]='Erreur bd : '.mysql_error();

	}else{

		$json['message']='Suppression effectuée avec succès!!';

	}

	}

else if(isset($idTerminer)){
	
	//================================================
	$rs=mysql_query("
					UPDATE bl_ent
					SET termine='Oui'  
					WHERE id=$idTerminer
					");
	if(!$rs){

		$json["erreur"]='Erreur bd : '.mysql_error();

	}else{
		$json['message']='DA N° :['.$inserted.'] Marqué comme terminé!!';

	}
die(json_encode($json));
	}
else if(isset($idDupp)){
	//===============================================Trace Suppression
				$rs_del=mysql_query("
				INSERT INTO `bl_ent`( `idDept`, `refda`, `dateda`, `objetDem`, `idSociete`, 
				`observation`, `frs_check`, `frs1`, `frs2`, `frs3`, `refBc`, `idDevise`, 
				`typeAchat`, `exercice`, `modalitePaiement`, `idCreate`) 
				
				SELECT `idDept`, `refda`, date(now()), '', `idSociete`, 
				'', `frs_check`, `frs1`, `frs2`, `frs3`, `refBc`, `idDevise`, 
				`typeAchat`, '0', `modalitePaiement`, '".$_SESSION['util_gda_idUser']."'
				FROM bl_ent
				WHERE id=$idDupp");
	echo mysql_error();
	$inserted=mysql_insert_id();
	//================================================Supp detail BL
	$rs=mysql_query("
					INSERT INTO `bl_detail`( `idDA`, `article`, `evenement`, `qte`, `unite`, `pu`, 
					`observation`, `pu1`, `pu2`, `pu3`, `pu4`, `codeBudget`, `familleArticle`, `articleSaisi`) 
					SELECT  '$inserted', `article`, `evenement`, `qte`, `unite`, `pu`,
					`observation`, `pu1`, `pu2`, `pu3`, `pu4`, `codeBudget`, `familleArticle`,`articleSaisi` 
					FROM `bl_detail`  
					WHERE idDA=$idDupp
					");
			

	if(!$rs){

		$json["erreur"]='Erreur bd : '.mysql_error();

	}else{
		$json["idDA"]=$inserted;
		$json['message']='DA N° :['.$inserted.'] dupliqué avec succès!!';

	}
die(json_encode($json));
	}

else if(isset($idModif) && $idModif!=''){
	if($_SESSION['util_gda_signataire']=='de'){
		$obsDE="observationDE='".addslashes($UobservationDE)."',";
	}else if($_SESSION['util_gda_controleGestion']=='1'){
		$obsCG="observationCG='".addslashes($UobservationCG)."',";
	}
	//================================================Modification 
	$rs=mysql_query("UPDATE bl_ent 
	SET observation='".addslashes($Uobservation)."',
	$obsDE $obsCG
	typeAchat='".addslashes($Utype)."',
	dateda='".($Udateda)."',objetDem='".addslashes($Uobjet)."',
	frs_check='".$frs_check."',idDevise='$Udevise',
	frs1='".addslashes($Ufrs1)."',	frs2='".addslashes($Ufrs2)."',
	frs3='".addslashes($Ufrs3)."',	
	exercice='".addslashes($Uexercice)."',	
	modalitePaiement='".addslashes($UmodalitePaiement)."',	
	idModif=".$_SESSION['util_gda_idUser']."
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
	SET idDept='".$_SESSION['util_gda_idDept']."',
	dateda='".($Udateda)."',
	objetDem='".addslashes($Uobjet)."',frs_check='".$frs_check."',idDevise='$Udevise',
	frs1='".addslashes($Ufrs1)."',	frs2='".addslashes($Ufrs2)."',
	frs3='".addslashes($Ufrs3)."',	
	idSociete='".$_SESSION['util_gda_idSociete']."',
	observation='".addslashes($Uobservation)."',
	typeAchat='".addslashes($Utype)."',
	exercice='".addslashes($Uexercice)."',	
	modalitePaiement='".addslashes($UmodalitePaiement)."',
	idCreate=".$_SESSION['util_gda_idUser']);
	

	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['idModif']=mysql_insert_id();
		$json['buttonValid']='<div  class="button adroite valider" id="brouillon">
        <img src="'.URL_APP.'images/valide.png" align="absmiddle" style="margin-right:5px"> Valider
 		</div>';
		$json['message']='Insertion effectuée avec succès!!';
	}
	}

echo(json_encode($json));

?>

