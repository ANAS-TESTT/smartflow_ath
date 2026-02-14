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
	$sql_detail="SELECT sum(mnt_total) as total
						FROM contrat c 
						WHERE idFrs=$id
						";
			$resultat_detail=mysql_query($sql_detail);
			if($retour=mysql_fetch_object($resultat_detail))
			return $retour->total;
			else
			return '0';
	}
function recupererDetail($id){
			$lignes='';
			$sql_detail="SELECT  c.*
						FROM contrat c 
						
						WHERE idFrs=$id";
						//die($sql_detail);
			$resultat_detail=mysql_query($sql_detail);
			$nbre =mysql_num_rows($resultat_detail);
			if($nbre>0){
				$alt=0;
			while($retour=mysql_fetch_object($resultat_detail)){
				
				$alt++;
				  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
				  
			$upd='<td style="text-align:right">
				<img src="images/delete.gif" name="SupprimerD" 
				title="Supprimer " calss="present" id="'.$retour->id.'">
				</td>
				<td style="text-align:right">
				<img src="images/edit.gif" name="ModifierD" title="Modifier " 
				calss="present" id="'.$retour->id.'">
				</td>';
									
			  $lignes.='
			  <tr class="'.$cl.'">
				<td>'.$retour->ref.'</td>
				<td>'.DateFormating($retour->date).'</td>
				<td>'.$retour->designation.'</td>
				<td align="right">'.number_format($retour->mnt_total,2,',',' ').'</td>
				<td align="right">'.number_format($retour->ir,2,',',' ').'</td>
				<td align="right">'.number_format($retour->mnt_total-($retour->mnt_total*($retour->ir/100)),2,',',' ').'</td>
				<td>'.$retour->entite_concerne.'</td>
				<td>'.$retour->type_engagement.'</td>
				'.$upd.'
			   </tr>';
				}
	
			
	}else{
		$lignes.='
      <tr >
      	<td colspan="9" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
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
if(isset($detail)){
	switch($detail){
		case 0:{
			//========recuperation ligne pour la modification
			if(isset($recuperer)){
				$sql_recuperer=mysql_query("SELECT c.*
											FROM contrat c  
												WHERE c.id=$recuperer ");
											
				if($recup=mysql_fetch_object($sql_recuperer))
				{
					$json['ref']=$recup->ref;
					$json['date']=$recup->date;
					$json['designation']=$recup->designation;
					$json['mnt_total']=$recup->mnt_total;
					$json['ir']=$recup->ir;
					$json['mnt_net']=$recup->mnt_total-($recup->mnt_total*($recup->ir/100));
					$json['entite_concerne']=$recup->entite_concerne;
					$json['type_engagement']=$recup->type_engagement;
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
				$sql_detail_update="UPDATE contrat 
				SET idFrs=$idModif,ref='".addslashes($ref)."',
				date='$date',designation='".addslashes($designation)."',mnt_total='$mnt_total'
				,ir='$ir',entite_concerne='".addslashes($entite_concerne)."',
				type_engagement='".addslashes($type_engagement)."',
				idModif='".$_SESSION['util_gda_idUser']."'	,dateModif='".date('Y-m-d')."'	,	
				heureModif ='".date('H:i')."'	
				WHERE id=$ligneModif";
				$rs=mysql_query($sql_detail_update);
				if(!$rs){
					$json["erreur"]='Erreur bd : '.mysql_error();
				}else{
					$json['message']='Ligne Modifiée!!';
				}
				
				}//===========fin modif
			else{
				//===============Insertion de ligne
				$sql_detail_insert="INSERT INTO contrat 
				SET idFrs=$idModif,ref='".addslashes($ref)."',
				date='$date',designation='".addslashes($designation)."',mnt_total='$mnt_total'
				,ir='$ir',entite_concerne='".addslashes($entite_concerne)."',
				type_engagement='".addslashes($type_engagement)."',
				idCreate='".$_SESSION['util_gda_idUser']."'	,dateCreate='".date('Y-m-d')."'	,	
				heureCreate ='".date('H:i')."'";
				$rs=mysql_query($sql_detail_insert);
				if(!$rs){
					$json["erreur"]='Erreur bd : '.mysql_error();
				}else{
					$json['message']='Ligne ajoutée!!';
				}
			}///========fin insert
			$json['lignes']=recupererDetail($idModif);
			
			$tt=recupererTOTAL($idModif);
			$json['totalblttc']=number_format($tt,2,',',' ');
			die(json_encode($json));
			break;
			}
		case 2:{
			//================================================Suppression BL
				$rs=mysql_query("DELETE FROM contrat  
								WHERE id=$idSupp
								");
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
	//================================================Supp detail BL
	
	$rs=mysql_query("DELETE FROM contrat  
					WHERE idFrs=$idSupp
					");
	//================================================Suppression BL
	$rs=mysql_query("DELETE FROM frs_beneficiaire  
					WHERE id=$idSupp
					");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Suppression effectuée avec succès!!';
	}
	}
else if(isset($idModif) && $idModif!=''){					
	
	//================================================Verification des doublons
	$sql_verif="SELECT * FROM frs_beneficiaire 
	WHERE UPPER(nom)=UPPER('".$Unom."') AND idSociete='".$_SESSION['util_gda_idSociete']."'
	AND id<>".$idModif."";
    $result_verif = mysql_query($sql_verif);
	if($retourVerif=mysql_fetch_object($result_verif))
		{
			$json['erreur']='Ce FRS : '.$retourVerif->nom.' existe déjà,veuillez saisir un autre!!';
			die(json_encode($json));
			
		}
	
	
	//================================================Modification 
	$rs=mysql_query("UPDATE frs_beneficiaire 
	SET nom='".addslashes($Unom)."',adresse='".addslashes($Uadresse)."',tel='".addslashes($Utel)."',
	activite='".addslashes($Uactivite)."',email='".addslashes($Uemail)."',
	 idSociete='".$_SESSION['util_gda_idSociete']."',
	 idModif='".$_SESSION['util_gda_idUser']."'	,dateModif='".date('Y-m-d')."'	,heureModif ='".date('H:i')."'
	WHERE id=".$idModif."");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['idModif']=$idModif;
		$json['message']='Modification effectuée avec succès!!';
	}
	}
else{

	//=================================Verifictaion des doublons
	$sql_verif="SELECT * FROM frs_beneficiaire 
				WHERE UPPER(nom)=UPPER('".$Unom."')  
				AND idSociete='".$_SESSION['util_gda_idSociete']."'";			   
	 $result_verif = mysql_query($sql_verif);
	if($retourVerif=mysql_fetch_object($result_verif))
		{
			
			$json['erreur']='Ce référence: '.$retourVerif->refda.' existe déjà,veuillez saisir un autre!!!!';
			die(json_encode($json));
			
		}
		
	//=================================Insertion user
	$rs=mysql_query("INSERT INTO frs_beneficiaire 
	SET nom='".addslashes($Unom)."',adresse='".addslashes($Uadresse)."',tel='".addslashes($Utel)."',
	activite='".addslashes($Uactivite)."',email='".addslashes($Uemail)."',
	 idSociete='".$_SESSION['util_gda_idSociete']."',
	 idModif='".$_SESSION['util_gda_idUser']."'	,dateModif='".date('Y-m-d')."'	,heureModif ='".date('H:i')."'");
	
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['idModif']=mysql_insert_id();
		$json['message']='Insertion effectuée avec succès!!';
	}
	}
echo(json_encode($json));
?>
