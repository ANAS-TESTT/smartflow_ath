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
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//==============================con tmp
function newDoc($type){
    $con=mysql_connect(SERVER_MYSQL,USER_MYSQL,PASS_MYSQL);
	mysql_select_db(DB_MYSQL);

    $sql_ndoc="SELECT nextNum,preAnnee,annee,prefixe FROM docs_numerotation WHERE type='$type' and annee=year(now())  ";
    $res_ndoc=mysql_query($sql_ndoc);
    if($doc=mysql_fetch_object($res_ndoc)){
		
        $nDoc=$doc->nextNum;
        $annee=$doc->annee;
        $nbreCar=strlen($nDoc);
            if($nbreCar<6){
                $f=(6-$nbreCar);
                for($j=$f;$j>0;$j-=1){
                    $nDoc='0'.$nDoc;
                    }
                }
        
        //======================verification utilisation occurence
        $sql_util="SELECT * FROM ordre_mission 
        WHERE om LIKE 'ATH/N°$nDoc/$annee' ";
        $result_util = mysql_query($sql_util);
        if($util=mysql_fetch_object($result_util))
            {
                return 'erreur';
            } 
        //================MAJ SUIVANT
        $suivant+=$nDoc+1;
        $update_sql="UPDATE docs_numerotation SET nextNum=$suivant WHERE type='$type' and annee=year(now()) ";
        $res_update=mysql_query($update_sql);
        return "ATH/N°$nDoc/$annee";
    }else{
        return 'erreur';
    }   
}

function genererOmNumero(){
	$con=mysql_connect(SERVER_MYSQL,USER_MYSQL,PASS_MYSQL);
	mysql_select_db(DB_MYSQL);	
	
	
	$rs_count = mysql_query("SELECT COUNT(*) AS row_count FROM ordre_mission where YEAR(dateCreate) = YEAR(NOW())");
 	$count = mysql_fetch_object($rs_count)->row_count;
	
	$number = str_pad($count + 1, 3, '0', STR_PAD_LEFT);
	
	return "ATH/N°$number/".date('Y');
}
if(isset($idSupp)){
	//======================verification utilisation occurence
	//=======================Tracabilite
	//traceUtilisateur($_SESSION['util_gda_idUser'],'suppression','contrat',$idSupp,array('nomContrat'),'id');
	//================================================Suppression 
	$rs=mysql_query("DELETE FROM ordre_mission  
					WHERE id=$idSupp
					");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Suppression effectuée avec succés!!';
	}
	}
elseif(isset($idInfo)){
	//======================verification utilisation occurence
	//=======================Tracabilite
	//traceUtilisateur($_SESSION['util_gda_idUser'],'suppression','contrat',$idSupp,array('nomContrat'),'id');
	//================================================Suppression 
	
	$rs=mysql_query("SELECT o.*, u.id as idDemandeur,v.cartCarburant,  
	CASE WHEN o.demandeur = 0 then concat(o.collaborateur, ' (Autre)') ElSE u.nom end AS conducteur
	FROM ordre_mission o 
	LEFT JOIN utilisateur u on o.demandeur = u.id
	LEFT JOIN vehicule v on v.immatricule = o.veh_accorde 
	WHERE o.id = '$idInfo'");
	echo mysql_error($con);
	$data = mysql_fetch_object($rs);
	exit(json_encode($data));
	}
else if(isset($idModif) && $idModif!=''){
	//=======================Tracabilite
	//traceUtilisateur($_SESSION['util_gda_idUser'],'modification','contrat',$idModif,NULL,'id');
	//================================================Modification perso
	if($Upersonnes!='')$personnes=implode(',',$Upersonnes);
	else $personnes='';
	$sql="UPDATE ordre_mission 
	SET `demandeur`='$Udemandeur',`fonction`='".addslashes($Ufonction)."',
	`pole`='".addslashes($Upole)."',`pays`='".addslashes($Upays)."',
	`ville`='".addslashes($Uville)."',`ville_depart`='".addslashes($Uville_depart)."',`date_du`='".($UdateDu)."',`date_au`='$UdateAu',
	`objet`='".addslashes($Uobjet)."',`duree`='".($Uduree)."',
	`dotation_journ`='$UdotationJ',`hebergement`='".($Uhebergement)."',`dotation_total`='$UdotationT',`moyen_transport`='".($Umoyen)."',
	`date_veh_du`='$UdateVehD',`marqueV` = '".addslashes($UmarqueV)."',`puissanceFiscale` = '".addslashes($UpuissanceFiscale)."',
	`personnesAutres` = '".addslashes($UpersonnesAutres)."',
	
	`date_veh_au`='".($UdateVehA)."',`presonnes_transp`='$personnes',`veh_demande`='".addslashes($UvehDem)."',
	type='$UtypeOrdre',destination='".addslashes($Udestination)."',devise='$Udevise',
	`montantHotel` ='$Uhotel', `dotationJ` ='$UdotationJ', `dotationT` = '$UdotationT' , `pec` ='$Upec', `petit_dej` ='$Upetit_dej', `idCategorieP` ='$UcategorieP', `idZone` ='$Uzone',`nbrDej` ='$UnbrDej', `nbrPdej` ='$UnbrPdej', `nbrDinner` ='$UnbrDinner',
	 idModif=".$_SESSION['util_gda_idUser']."
	WHERE id=".$idModif." ";
	//echo $sql;
	$rs=mysql_query($sql);

	$json["idModif"]=$idModif;

	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Modification effectuée avec succès!!';
	}
	}
elseif(isset($infosTarif)){
//	die(json_encode($_POST));
	$rs_grille = mysql_query("SELECT * FROM grille_tarifaire WHERE idCategorie = $categorieP AND idZone = $idZone");
	if($grille = mysql_fetch_object($rs_grille)){
		$dotation_journalier = 0;
		$dotation_total = 0;
		if($pec == 'Non') {
			$dotation_journalier = $grille->indem_depl_sans_pec + $hotel;
			$dotation_total = $dotation_journalier * ($duree + 0.5);
		}
		else{
			/*if($pet_dej == 'Oui') 
				$dotation_journalier =  $grille->dej + $grille->diner + $grille->indem_avec_pec + $hotel;
			else 
				$dotation_journalier = $grille->petit_dej + $grille->dej + $grille->diner + $grille->indem_avec_pec + $hotel;*/
			$dotation_total = ($grille->petit_dej)*$UnbrPdej + ($grille->dej)*$UnbrDej + ($grille->diner)*$UnbrDinner+($hotel+$grille->indem_avec_pec)*($duree + 0.5);
			$dotation_journalier = $dotation_total/($duree + 0.5);

		}
		$json['dotatioJ'] = $dotation_journalier;
		$json['dotationT'] = $dotation_total;
			
	}else{
				$json['erreur'] = "grille tarifaire n'existe pas";

	}
}

else{
	if($Upersonnes!='')$personnes=implode(',',$Upersonnes);
	else $personnes='';
	/*die("INSERT INTO  ordre_mission 
	SET `demandeur`='$Udemandeur',`fonction`='".addslashes($Ufonction)."',
	`pole`='".addslashes($Upole)."',`pays`='".addslashes($Upays)."',
	`ville`='".addslashes($Uville)."',`date_du`='".($UdateDu)."',`date_au`='$UdateAu',
	`objet`='".addslashes($Uobjet)."',`duree`='".($Uduree)."',
	`dotation_journ`='$UdotationJ',`hebergement`='".($Uhebergement)."',`dotation_total`='$UdotationT',`moyen_transport`='".($Umoyen)."',
	`date_veh_du`='$UdateVehD',`date_veh_au`='".($UdateVehA)."',`presonnes_transp`='$personnes',`veh_demande`='".addslashes($UdateVehD)."',`veh_accorde`='".addslashes($UdateVehA)."',
	 idCreate=".$_SESSION['util_gda_idUser']."");*/
	//,`veh_accorde`='".addslashes($UdateVehA)."'
	
	$om = newDoc('OM');

	$rs=mysql_query("INSERT INTO  ordre_mission 
	SET om='$om',`demandeur`='$Udemandeur',`fonction`='".addslashes($Ufonction)."',
	`collaborateur` = '$Ucollaborateur', `fonctionCollaborateur`='$UfonctionCollaborateur',
	`pole`='".addslashes($Upole)."',`pays`='".addslashes($Upays)."',
	`ville`='".addslashes($Uville)."',`ville_depart`='".addslashes($Uville_depart)."',`date_du`='".($UdateDu)."',`date_au`='$UdateAu',
	`objet`='".addslashes($Uobjet)."',`duree`='".($Uduree)."',
	`dotation_journ`='$UdotationJ',`hebergement`='".($Uhebergement)."',`dotation_total`='$UdotationT',`moyen_transport`='".($Umoyen)."',
	`date_veh_du`='$UdateVehD',`date_veh_au`='".($UdateVehA)."',`presonnes_transp`='$personnes',`veh_demande`='".addslashes($UvehDem)."',
    type='$UtypeOrdre',`marqueV` = '".addslashes($UmarqueV)."',`puissanceFiscale` = '".addslashes($UpuissanceFiscale)."',
	`personnesAutres` = '".addslashes($UpersonnesAutres)."',destination='".addslashes($Udestination)."',devise='$Udevise',
	`montantHotel` ='$Uhotel', `dotationJ` ='$UdotationJ', `dotationT` = '$UdotationT' , `pec` ='$Upec', `petit_dej` ='$Upetit_dej', `idCategorieP` ='$UcategorieP', `idZone` ='$Uzone', `nbrDej` ='$UnbrDej', `nbrPdej` ='$UnbrPdej', `nbrDinner` ='$UnbrDinner',idCreate=".$_SESSION['util_gda_idUser']."");
	$lastId=mysql_insert_id();
	$json['idModif'] = $lastId;
	//=======================Tracabilite
	
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Insertion effectuée avec succès!!';
		if($_SESSION['util_gda_resp'] == 1 || $_SESSION['util_gda_profile']==1 ){
			
			$json['isResp'] = 1;
			$json['btn'] = '
				<div id="validRp" class="button adroite" onclick="validerRp('.$lastId.')">
						<input type="image" src="'.URL_APP.'images/valide.png"  tabindex="0"  align="absmiddle" style="margin-right:5px" form="formulaire_v"> Valider RP
				</div> 
			';
		}else{
			
			$json['isResp'] = 0;
		}
	}
	}
echo(json_encode($json));
?>
