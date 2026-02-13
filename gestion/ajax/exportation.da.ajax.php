<?php
ob_start();
session_start();
//=============================Tableau json
$json=array();
//==============================Extraire les variables du post
extract($_GET); 
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
$d=date_create();
$d=date_format($d, "d_m_Y_H_i_s");
//  afin que le fichier soit téléchargé 
$id=12;
// fetch the data
$rows = mysql_query("select 
	c.code codeBudget,ble.id as ref, ble.dateda as date,
	CASE ble.frs_check
				WHEN 1 THEN ble.fourniss1
				WHEN 2 THEN ble.fourniss2
				WHEN 3 THEN ble.fourniss3
                WHEN 4 THEN ble.fourniss4
	END  AS Ref_Frs,
    ble.frs1 as Ref_Frs1,   ble.frs2 as Ref_Frs2,    ble.frs3 as Ref_Frs3,    ble.frs4 as Ref_Frs4,
    bld.article as article,    bld.qte,    bld.unite,    bld.pu,    ble.objetDem,    ble.observation,
    ble.observationSG,	bld.articleSaisi,    bld.pu1,	bld.pu2,	bld.pu3,	bld.pu4,   ble.refBc
    FROM bl_ent ble
	JOIN bl_detail bld on  bld.idDA= ble.id
	LEFT JOIN codebudget c on c.code2 = bld.codeBudget
	WHERE ble.id IN (".$les_id.")");

$ligne='';
$nr=0;
while ($row = mysql_fetch_object($rows)){
	list($ann,$mois,$jr)=explode('-',$row->date);
	$ann=substr($ann,2);
	$ligne.=$row->ref.";"; // type 
	$ligne.="12;"; // type 
	$ligne.=$jr.$mois.$ann.";";
	$ligne.=$row->Ref_Frs.";"; // frs selected
	$ligne.=(substr($row->codeBudget,0,21)).";";
	$ligne.=utf8_decode($row->article).";";
	$ligne.=utf8_decode($row->articleSaisi).";";
	$ligne.=number_format($row->qte,4,',','').";";
	$ligne.=number_format($row->pu,4,',','')."";
	$ligne .= "\r\n";
}
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=export_sage_".date("h")."".date("i")."".date("s").".txt");
print $ligne;
?>