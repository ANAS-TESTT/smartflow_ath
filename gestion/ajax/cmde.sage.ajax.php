<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//=============================Tableau json
$json=array();
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//======================Extraire les variables
extract($_POST);
extract($_GET);
$cmde_non_envoyer=array();
$cmde_envoyer=array();
//======================INCLUDE
$data_string="";
$sql_da="SELECT `nDocument`, c.`typeDoc`, c.`idAncien`, c.`typeAchat`, c.`date`, 
c.`idFrs`, c.`frs2`, c.`frs3`, c.`exercice`, d.D_CodeISO devise,`total_ht`,`total_tva`, 
`total_ttc`, `total_ttc_mad`, `total_ht_mad`, `Entite_concerne`, `Demandeur`, 
`Modalits_de_paiement_1`,  `Objet_de_la_commande`, 
col.CO_Nom,col.CO_Prenom
FROM commande c LEFT JOIN devise d ON d.D_Intitule=c.devise
LEFT JOIN bl_ent bl ON bl.id=c.idAncien
LEFT JOIN utilisateur u ON u.id=bl.idSignerRP
LEFT JOIN collaborateur col ON col.CO_No=u.collaborateur 
WHERE c.nDocument IN ($les_id)";
$res_da=mysql_query($sql_da);
while($da=mysql_fetch_object($res_da)){
	$data_string.= '{
	"num": "BC'.$da->nDocument.'",
	"refDA": "DA'.$da->nDocument.'",
	"date_cmde": "'.$da->date.'",
	"frs": "'.$da->idFrs.'",
	"frs2": "'.$da->frs2.'",
	"frs3": "'.$da->frs3.'",
	"exercice": "'.$da->exercice.'",
	"devise": "'.$da->devise.'",
	"modalite": "'.$da->Modalits_de_paiement_1.'",
	"objet": "'.addslashes($da->Objet_de_la_commande).'",
	"colNom": "'.$da->CO_Nom.'",
	"colPrenom": "'.$da->CO_Prenom.'",
	"codeAffaire": "",
	"cmdeLigne": [';    

	$sqlLigne = "SELECT  `AR_Ref`, `idEvenement`, `DL_Design`, 
	`DL_Qte`, `DL_PrixUnitaire`, `DL_Taxe1`, `DL_PrixUnitaire`, pu2,pu3,
	`Lignes_budgtaire` FROM `commande_detail` 
	WHERE nDocument = '".$da->nDocument."'";

	$resLigne = mysql_query($sqlLigne);
	$nbr = mysql_num_rows($resLigne);
	$i=0;
	if($nbr>0){
	while($row = mysql_fetch_object($resLigne)){
			$i++;
			$data_string.= '
			{
			"article": "'.$row->AR_Ref.'",
			"evenement": "'.$row->idEvenement.'",
			"designation": "'.addslashes($row->DL_Design).'",
			"qte": "'.$row->DL_Qte.'",
			"taxe": "'.$row->DL_Taxe1.'",
			"pu": "'.$row->DL_PrixUnitaire.'",
			"pu2": "'.$row->pu2.'",
			"pu3": "'.$row->pu3.'",
			"ligneBudgetaire": "'.addslashes($row->Lignes_budgtaire).'"
			}';

				if($i<>$nbr){$data_string.=',';}

	}//==============WHILE
			$data_string.= "]
			}";
		die($data_string);
	 //===============Envoyer vers sage       
	$ch = curl_init('http://localhost/cmde/api/Commande/devis_med');                                                                      
	curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");                                                                     
	curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);                                                                  
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);                                                                      
	curl_setopt($ch, CURLOPT_HTTPHEADER, array(                                                                          
		'Content-Type: application/json',                                                                                
		'Content-Length: ' . strlen($data_string))                                                                       
	);                             
	$result = curl_exec($ch);
	$manage = json_decode($result, true);

	}else{
		$json['erreur'] = "Aucune lignes à saisir !";
		die(json_encode($json));
	}
	if($manage['code']=='KO'){
		array_push($cmde_non_envoyer,$da->nDocument);
		$manage['erreur']=$manage['message'];
	}else{
		array_push($cmde_envoyer,$da->nDocument);
		//===MAJ REF BC
		$sql_bc="UPDATE commande 
		SET refDocument='".$manage["numero_document"]."' ,
		envoyer='Oui',
		dateEnvoyer=now(),
		idEnvoyer='".$_SESSION['util_gda_idUser']."'
		WHERE nDocument LIKE '".$da->nDocument."'";
		$res_bc=mysql_query($sql_bc);
		if(!$res_bc){
			exit("MAJ Réf. document échouée!");
		}
	}

}
$manage['cmde_non_envoyer']=implode(',',$cmde_non_envoyer);
$manage['cmde_envoyer']=implode(',',$cmde_envoyer);
$manage['message']="Le(s) BC [".$manage['cmde_envoyer']."] envoyé(s) vers sage.";
if($manage['cmde_non_envoyer']!='')$manage['message'].="<br>Le(s) BC [".$manage['cmde_envoyer']."] envoyé(s) vers sage.";
$js=json_encode($manage);
echo $js;



 ?>






