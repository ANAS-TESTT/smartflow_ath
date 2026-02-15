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
	$sql_detail="SELECT client,idbl,numbl,SUM(total) as total,SUM(regle) AS regle ,	SUM(total)-SUM(regle) AS rar
		FROM(
		SELECT c.lib AS client,bl.id AS idbl,bl.numbl,
			(qte*pu*1.2) AS total,0 AS regle
			FROM bl_ent bl JOIN bl_detail bld ON bl.id=bld.idBL
			JOIN compte c ON (bl.cpt_cli=c.cod AND bl.code_dne=c.code_dne)
			
			WHERE   bl.code_dne = '".$_SESSION['util_gda_code_dne']."'
				AND  bl.id=".$id."
				
		UNION ALL
			
			SELECT c.lib AS client,bl.id AS idbl,bl.numbl,
			0 AS total,(CASE WHEN r.montant IS NULL THEN 0 ELSE r.montant END) AS regle
			
			FROM bl_ent bl LEFT JOIN reglement r ON r.idBL=bl.id
			JOIN compte c ON (bl.cpt_cli=c.cod AND bl.code_dne=c.code_dne)
			WHERE  bl.code_dne = '".$_SESSION['util_gda_code_dne']."'
				AND  bl.id=".$id."
			) aa
			
			GROUP BY client,idbl ,numbl
						";
						//die($sql_detail);
			//			die($retour->total.'|'.$retour->regle.'|'.$retour->rar);
			$resultat_detail=mysql_query($sql_detail);
			if($retour=mysql_fetch_object($resultat_detail))
			return $retour->total.'|'.$retour->regle.'|'.$retour->rar;
			else
			return '0';
	}
function recupererDetail($id){
			$lignes='';
			$sql_detail="SELECT r.*
											FROM reglement r
											WHERE idBL=$id";
				
						//die($sql_detail);
			$resultat_detail=mysql_query($sql_detail);
			$nbre =mysql_num_rows($resultat_detail);
			if($nbre>0){
				$alt=0;
			while($retour=mysql_fetch_object($resultat_detail)){
				$alt++;
				  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
				  
			  $lignes.='
			  <tr class="'.$cl.'">
				<td>'.DateFormating($retour->date_reglement).'</td>
				<td>'.str_replace(array('ch','esp','eff','vv'),array('Chèque','Espece','Effet','Virement / versement'),$retour->mode_reglement).'</td>
				<td>'.$retour->n_piece.'</td>
				<td align="right">'.number_format($retour->montant,2,',',' ').'</td>
				<td>
				<img src="images/delete.gif" name="SupprimerD" 
				title="Supprimer " calss="present" id="'.$retour->id.'">
				</td>
				<td>
				<img src="images/edit.gif" name="ModifierD" title="Modifier " 
				calss="present" id="'.$retour->id.'">
				</td>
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
	$lignes.='<script language="javascript">
	$(function(){
		$("[name=ModifierD]").click(function(){
				cl=this.id;
				
				modifDETAIL(cl);			
			});
		$("[name=SupprimerD]").click(function(){
			if(confirm("Attention \\nVoulez vous vraiment supprimer cette ligne!!??"))
				id=this.id;
				idModif=$("#idModif").val();
				$.post("ajax/reglement.ajax.php", 
				{detail:2,idSupp:id,idModif:idModif} , 
				function(data){
				if(data.erreur!=null && data.erreur!="" ){
					$(".anim").css("color","red");
					$(".anim").empty().append(\'<img src="images/err.png" align="center"/> \'+data.erreur).hide().fadeIn("slow");
				}else{
					$("#lignesdetail").empty().append(data.lignes).hide().fadeIn("slow");
					$("#ttc").empty().append(data.ttc).hide().fadeIn("slow");
					$("#reglee").empty().append(data.reglee).hide().fadeIn("slow");
					$("#reste").empty().append(data.reste).hide().fadeIn("slow");
					$(".anim").css("color","gray");
					$(".anim").empty().append(\'<img src="images/valide.png" align="center"/> \'+data.message).hide().fadeIn("slow");
					}
				},"json");			
			});
	});
	</script>';
	return $lignes;	
}
//==============================Config connexion  a la base de données
include('../includes/config.inc.php');
//==============================con tmp
if(isset($detail)){
	switch($detail){
		case 0:{
			//========recuperation ligne pour la modification
			if(isset($recuperer)){
				$sql_recuperer=mysql_query("SELECT r.*
											FROM reglement r
											WHERE id=$recuperer");
											
				if($recup=mysql_fetch_object($sql_recuperer))
				{
								
					$json['date']=DateFormating($recup->date_reglement);
					$json['mode']=$recup->mode_reglement;
					$json['npiece']=$recup->n_piece;
					$json['montant']=$recup->montant;
					die(json_encode($json));
					}
				}
			
			$json['lignes']=recupererDetail($idModif);
			$tt=recupererTOTAL($idModif);
			//die($tt);
			$tb=explode('|',$tt);
			//print_r($tb);
			//die('jkhk');
			$json['ttc']=number_format($tb[0],2,',',' ');
			$json['reglee']=number_format($tb[1],2,',',' ');
			$json['reste']=number_format($tb[2],2,',',' ');
			die(json_encode($json));
			
			break;
			}
		case 1:{
			if($ligneModif!=''){
				//======================verif reste a payer
				$sql_verif="SELECT client,idbl,numbl,SUM(total) as total,SUM(regle) AS regle ,	SUM(total)-SUM(regle) AS rar
							FROM(
							SELECT c.lib AS client,bl.id AS idbl,bl.numbl,
								(qte*pu*1.2) AS total,0 AS regle
								FROM bl_ent bl JOIN bl_detail bld ON bl.id=bld.idBL
								JOIN compte c ON (bl.cpt_cli=c.cod AND bl.code_dne=c.code_dne)
								
								WHERE   bl.code_dne = '".$_SESSION['util_gda_code_dne']."'
									AND  bl.id=".$idModif."
									
							UNION ALL
								
								SELECT c.lib AS client,bl.id AS idbl,bl.numbl,
								0 AS total,(CASE WHEN r.montant IS NULL THEN 0 ELSE r.montant END) AS regle
								
								FROM bl_ent bl LEFT JOIN reglement r ON r.idBL=bl.id
								JOIN compte c ON (bl.cpt_cli=c.cod AND bl.code_dne=c.code_dne)
								WHERE  bl.code_dne = '".$_SESSION['util_gda_code_dne']."'
									AND  bl.id=".$idModif."
									AND r.id <> $ligneModif
								) aa
								
								GROUP BY client,idbl ,numbl";
				$res_verif=mysql_query($sql_verif);
				if($data_verif=mysql_fetch_object($res_verif))
					$rar=$data_verif->rar;
				if($rar==0){
					$json["erreur"]='Le BL est déjà réglé!!';
						die(json_encode($json));
					}
				if($rar<$montant)
				{		$json["erreur"]='Le montant saisi excède le reste a payer du BL !!';
						die(json_encode($json));
					}
				//===========Modification de ligne
				$sql_detail_update="UPDATE  reglement 
				SET idBL=$idModif,date_reglement='".ReDateFormating($date)."',mode_reglement='$mode',n_piece='$npiece',
				montant=$montant,h_modif='".date('H:i')."',date_modif='".date('Y-m-d')."',user_modif=".$_SESSION['util_gda_idUser']."
				WHERE id=$ligneModif";
				$rs=mysql_query($sql_detail_update);
				if(!$rs){
					$json["erreur"]='Erreur bd : '.mysql_error();
				}else{
					$json['message']='Ligne Modifiée!!';
				}
				
				}//===========fin modif
			else{
				//======================verif reste a payer
				$sql_verif="SELECT client,idbl,numbl,SUM(total) as total,SUM(regle) AS regle ,	SUM(total)-SUM(regle) AS rar
							FROM(
							SELECT c.lib AS client,bl.id AS idbl,bl.numbl,
								(qte*pu*1.2) AS total,0 AS regle
								FROM bl_ent bl JOIN bl_detail bld ON bl.id=bld.idBL
								JOIN compte c ON (bl.cpt_cli=c.cod AND bl.code_dne=c.code_dne)
								
								WHERE   bl.code_dne = '".$_SESSION['util_gda_code_dne']."'
									AND  bl.id=".$idModif."
									
							UNION ALL
								
								SELECT c.lib AS client,bl.id AS idbl,bl.numbl,
								0 AS total,(CASE WHEN r.montant IS NULL THEN 0 ELSE r.montant END) AS regle
								
								FROM bl_ent bl LEFT JOIN reglement r ON r.idBL=bl.id
								JOIN compte c ON (bl.cpt_cli=c.cod AND bl.code_dne=c.code_dne)
								WHERE  bl.code_dne = '".$_SESSION['util_gda_code_dne']."'
									AND  bl.id=".$idModif."
								) aa
								
								GROUP BY client,idbl ,numbl";
				$res_verif=mysql_query($sql_verif);
				if($data_verif=mysql_fetch_object($res_verif))
					$rar=$data_verif->rar;
				
				if($rar==0){
					$json["erreur"]='Le BL est déjà réglé!!';
						die(json_encode($json));
					}
				if($rar<$montant)
				{		$json["erreur"]='Le montant saisi excède le reste a payer du BL !!';
						die(json_encode($json));
					}
				//===============Insertion de ligne
				$sql_detail_insert="INSERT INTO reglement 
				SET idBL=$idModif,date_reglement='".ReDateFormating($date)."',mode_reglement='$mode',n_piece='$npiece',
				montant=$montant,h_creat='".date('H:i')."',date_creat='".date('Y-m-d')."',user_creat=".$_SESSION['util_gda_idUser']."";
				$rs=mysql_query($sql_detail_insert);
				if(!$rs){
					$json["erreur"]='Erreur bd : '.mysql_error();
				}else{
					$json['message']='Ligne ajoutée!!';
				}
			}///========fin insert
			$json['lignes']=recupererDetail($idModif);
			
			$tt=recupererTOTAL($idModif);
			$tb=explode('|',$tt);
			$json['ttc']=number_format($tb[0],2,',',' ');
			$json['reglee']=number_format($tb[1],2,',',' ');
			$json['reste']=number_format($tb[2],2,',',' ');
			die(json_encode($json));
			break;
			}
		case 2:{
			//================================================Suppression BL
				$rs=mysql_query("DELETE FROM reglement  
								WHERE id=$idSupp
								");
				if(!$rs){
					$json["erreur"]='Erreur bd : '.mysql_error();
				}else{
					
					$json['message']='Suppression ligne effectuée avec succès!!';
					$json['lignes']=recupererDetail($idModif);
					
					$tt=recupererTOTAL($idModif);
					$tb=explode('|',$tt);
					$json['ttc']=number_format($tb[0],2,',',' ');
					$json['reglee']=number_format($tb[1],2,',',' ');
					$json['reste']=number_format($tb[2],2,',',' ');
					die(json_encode($json));
				}
			break;}		
		}
	
	}///===================fin traitement detail


echo(json_encode($json));
?>
