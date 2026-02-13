<?php
ob_start();
session_start();
//=============================Tableau json
$json=array();
//==============================Extraire les variables du post
extract($_POST); 
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//================================================ les fournisseurs ==========================================
//=======================Vider table article
$sql_tr="TRUNCATE TABLE fournisseur";
	$res_tr=mysql_query($sql_tr);
//==============================Récupérer la liste des articles sur sage 
	$sql_liste="select distinct CT_Num, CT_Intitule,CONCAT(CT_Adresse,' ',CT_Complement) adresseFRS ,CT_Ville,CT_Pays
	from 
	F_COMPTET where ct_type = 1";
	$res_liste=odbc_exec($con_odbc,$sql_liste);
	$i=0;
    $req_gen="INSERT INTO `fournisseur`(`codeFrs`,`NomFrs`,`adresse`,ville,pays) VALUES ";
	$nbr_gen=odbc_num_rows($res_liste);
	while($table=odbc_fetch_object($res_liste)){
		$i++;
		$reste=fmod($i,30);
		$req_gen.="( '".addslashes(utf8_encode($table->CT_Num))."', 
		'".addslashes(utf8_encode($table->CT_Intitule))."', 
		'".addslashes(utf8_encode($table->adresseFRS))."', 
		'".addslashes(utf8_encode($table->CT_Ville))."', 
		'".addslashes(utf8_encode($table->CT_Pays))."' )";
		// si nous avons parcourru tous les enregistrements 
		// on cloture la requete, puis on l'exec et finalement on quitte 
		if( $i== $nbr_gen){
			$req_gen.=";";
			$res=mysql_query($req_gen);
			if(! $res) $json['erreur']="Erreur : ".mysql_error();
			break;
		}
		// si nous avons complété les 30 enreg 
		// on cloture la requete, puis on l'exec
		if($reste==0){
			$req_gen.=";";
			$res=mysql_query($req_gen);
			if(! $res) $json['erreur']="Erreur : ".mysql_error();
			$req_gen="INSERT INTO `fournisseur`(`codeFrs`,`NomFrs`,`adresse`,ville,pays) VALUES ";
			}
		else 
		$req_gen.=",";
		
	}
//=======================Vider table collaborateur
	$sql_tr="TRUNCATE TABLE collaborateur";
	$res_tr=mysql_query($sql_tr);
//==============================Récupérer la liste des Devises sur sage 
	$sql_liste="SELECT CO_No,CO_Nom,CO_Prenom
	FROM F_COLLABORATEUR";
	$res_liste=odbc_exec($con_odbc,$sql_liste);
	$i=0;
    $req_gen="INSERT INTO `collaborateur`(`CO_No`, `CO_Nom`, `CO_Prenom`) VALUES ";
	$nbr_gen=odbc_num_rows($res_liste);
	while($table=odbc_fetch_object($res_liste)){
		$i++;
		$reste=fmod($i,30);
		$req_gen.="( '".($table->CO_No)."', '".addslashes(utf8_encode($table->CO_Nom))."', 
		'".addslashes(utf8_encode($table->CO_Prenom))."' )";
		// si nous avons parcourru tous les enregistrements 
		// on cloture la requete, puis on l'exec et finalement on quitte 
		if( $i== $nbr_gen){
			$req_gen.=";";
			$res=mysql_query($req_gen);
			if(! $res) $json['erreur']="Erreur : ".mysql_error();
			break;
		}
		// si nous avons complété les 30 enreg 
		// on cloture la requete, puis on l'exec
		if($reste==0){
			$req_gen.=";";
			$res=mysql_query($req_gen);
			if(! $res) $json['erreur']="Erreur INSERTION EVENEMENT: ".mysql_error();
			$req_gen="INSERT INTO `collaborateur`(`CO_No`, `CO_Nom`, `CO_Prenom`)
			VALUES ";
			}
		else 
		$req_gen.=",";
		
	}
	//================================================ les collaborateur ==========================================

//=======================Vider table Devise
	$sql_tr="TRUNCATE TABLE devise";
	$res_tr=mysql_query($sql_tr);
//==============================Récupérer la liste des Devises sur sage 
	$sql_liste="SELECT cbMarq,D_Intitule,D_CodeISO,D_Sigle
	FROM P_DEVISE
	WHERE D_CodeISONum<>''";
	$res_liste=odbc_exec($con_odbc,$sql_liste);
	$i=0;
    $req_gen="INSERT INTO `devise`(`id`, `D_Intitule`, `D_CodeISO`, `D_Sigle`) VALUES ";
	$nbr_gen=odbc_num_rows($res_liste);
	while($table=odbc_fetch_object($res_liste)){
		$i++;
		$reste=fmod($i,30);
		$req_gen.="( '".($table->cbMarq)."', '".addslashes(utf8_encode($table->D_Intitule))."', 
		'".addslashes(utf8_encode($table->D_CodeISO))."', 
		'".addslashes(utf8_encode($table->D_Sigle))."' )";
		// si nous avons parcourru tous les enregistrements 
		// on cloture la requete, puis on l'exec et finalement on quitte 
		if( $i== $nbr_gen){
			$req_gen.=";";
			$res=mysql_query($req_gen);
			if(! $res) $json['erreur']="Erreur : ".mysql_error();
			break;
		}
		// si nous avons complété les 30 enreg 
		// on cloture la requete, puis on l'exec
		if($reste==0){
			$req_gen.=";";
			$res=mysql_query($req_gen);
			if(! $res) $json['erreur']="Erreur INSERTION EVENEMENT: ".mysql_error();
			$req_gen="INSERT INTO `devise`(`id`, `D_Intitule`, `D_CodeISO`, `D_Sigle`) 
			VALUES ";
			}
		else 
		$req_gen.=",";
		
	}
	//================================================ les evenements ==========================================
//======================================================= les articles ============================================
//=======================Vider table article
$sql_tr="TRUNCATE TABLE article";
	$res_tr=mysql_query($sql_tr);
//==============================Récupérer la liste des articles sur sage 
	$sql_liste="SELECT art.AR_Ref AS codeArticle,ART.AR_Design AS nomArticle,
	f.FA_Intitule AS famille,CASE WHEN t.TA_Taux IS NULL THEN 0 ELSE t.TA_Taux END AS taxe
	FROM F_FAMILLE f INNER  JOIN F_ARTICLE art ON f.FA_CodeFamille=art.FA_CodeFamille
	INNER JOIN F_ARTCOMPTA ac ON ac.AR_Ref=art.AR_Ref
	LEFT JOIN F_TAXE t ON t.TA_Code=ac.ACP_ComptaCPT_Taxe1
	ORDER BY nomArticle";
	$res_liste=odbc_exec($con_odbc,$sql_liste);
	$i=0;
    $req_gen="INSERT IGNORE `article`(`codeArticle`,`famille`,`nomArticle`,taxe) VALUES ";
	$nbr_gen=odbc_num_rows($res_liste);
	while($table=odbc_fetch_object($res_liste)){
		$i++;
		$reste=fmod($i,30);
		$req_gen.="( '".addslashes(utf8_encode($table->codeArticle))."', 
		'".addslashes(utf8_encode($table->famille))."' , 
		'".addslashes(utf8_encode($table->nomArticle))."', 
		'".addslashes(utf8_encode($table->taxe))."' )";
		// si nous avons parcourru tous les enregistrements 
		// on cloture la requete, puis on l'exec et finalement on quitte 
		if( $i== $nbr_gen){
			$req_gen.=";";
			mysql_query($req_gen);
			$json['msg'].="\n".mysql_error();
			break;
		}
		// si nous avons complété les 30 enreg 
		// on cloture la requete, puis on l'exec
		if($reste==0){
			$req_gen.=";";
			mysql_query($req_gen);
			$json['msg'].="\n".mysql_error();
			$req_gen="INSERT IGNORE `article`(`codeArticle`,`famille`,`nomArticle`,taxe) VALUES";
			}
		else 
		$req_gen.=",";
		
	}
	//================================================ les evenement ==========================================
//=======================Vider table evenement
	$sql_tr="TRUNCATE TABLE evenement";
	$res_tr=mysql_query($sql_tr);
//==============================Récupérer la liste des fournisseur sur sage 
	$sql_liste="select distinct CA_Num,CA_Intitule 
	FROM F_COMPTEA 
	where N_Analytique = 11 
	ORDER BY CA_Num";
	$res_liste=odbc_exec($con_odbc,$sql_liste);
	$i=0;
    $req_gen="INSERT INTO `evenement`(`code`,`designation`) VALUES ";
	$nbr_gen=odbc_num_rows($res_liste);
	while($table=odbc_fetch_object($res_liste)){
		$i++;
		$reste=fmod($i,30);
		$req_gen.="( '".addslashes(utf8_encode($table->CA_Num))."', 
		'".addslashes(utf8_encode($table->CA_Intitule))."' )";
		// si nous avons parcourru tous les enregistrements 
		// on cloture la requete, puis on l'exec et finalement on quitte 
		if( $i== $nbr_gen){
			$req_gen.=";";
			$res=mysql_query($req_gen);
			if(! $res) $json['erreur']="Erreur : ".mysql_error();
			break;
		}
		// si nous avons complété les 30 enreg 
		// on cloture la requete, puis on l'exec
		if($reste==0){
			$req_gen.=";";
			$res=mysql_query($req_gen);
			if(! $res) $json['erreur']="Erreur INSERTION EVENEMENT: ".mysql_error();
			$req_gen="INSERT INTO `evenement`(`code`,`designation`) VALUES ";
			}
		else 
		$req_gen.=",";
		
	}
	//================================================ les budget ==========================================
//=======================Vider table budget
$sql_tr="TRUNCATE TABLE codebudget";

	$res_tr=mysql_query($sql_tr);
	

//==============================Récupérer la liste des budget sur sage 

	$sql_liste="select distinct EL_Intitule 
	FROM F_ENUMLIBRECIAL where N_File = 36 ORDER BY EL_Intitule";
	$res_liste=odbc_exec($con_odbc,$sql_liste);
	$i=0;
    $req_gen="INSERT INTO `codebudget`(`code`,`libelle`,code2) VALUES ";
	$nbr_gen=odbc_num_rows($res_liste);
	while($table=odbc_fetch_object($res_liste)){
		$i++;
		$reste=fmod($i,30);
		$req_gen.="( '".addslashes(utf8_encode($table->EL_Intitule))."', 
		'".addslashes(utf8_encode($table->EL_Intitule))."' , 
		'".addslashes(utf8_encode($table->EL_Intitule))."' )";
		// si nous avons parcourru tous les enregistrements 
		// on cloture la requete, puis on l'exec et finalement on quitte 
		if( $i== $nbr_gen){
			$req_gen.=";";
			$res=mysql_query($req_gen);
			if(! $res) $json['erreur']="Erreur : ".mysql_error();
			break;
		}
		// si nous avons complété les 30 enreg 
		// on cloture la requete, puis on l'exec
		if($reste==0){
			$req_gen.=";";
			$res=mysql_query($req_gen);
			if(! $res) $json['erreur']="Erreur INSERTION CODEBUDGET: ".mysql_error();
			$req_gen="INSERT INTO `codebudget`(`code`,`libelle`,code2) VALUES ";
			}
		else 
		$req_gen.=",";
		
	}
	
	$json['message']= "Mise à jours terminée!";
echo(json_encode($json));

?>