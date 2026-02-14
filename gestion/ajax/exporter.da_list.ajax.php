<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
include("../../includes/pagination.class.php");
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
extract($_GET); 
//====================tri
if(isset($Tri) && $Tri!=''){
	$_SESSION['Trier_bl']=$Tri;
	}
else if(!isset($_SESSION['Trier_bl'])){
	$_SESSION['Trier_bl']='dateda DESC';
	}
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//=======Filtres
$chaine='';
//=========== societe filtre
$res_soc=mysql_query("SELECT GROUP_CONCAT(idSoc SEPARATOR ',') idSoc 
FROM societe_utilisateur 
WHERE idUser='".$_SESSION['util_gda_idUser']."'
GROUP BY idUser");
$lessociete='';
if($ret=mysql_fetch_object($res_soc)){
	$lessociete=$ret->idSoc;
	}
if($lessociete!=''){
	if($Rste!='')
	$chaine.=" AND bl.idSociete IN(".$Rste.")  AND bl.idSociete IN(".$lessociete.")";
	else
	$chaine=" AND bl.idSociete IN(".$lessociete.")";	
	}
else
{   
	$chaine=" AND bl.idSociete = '".$_SESSION['util_gda_idSociete']."'";
}
//==============================Limie acces per signer
//====Cas supp admin OU la SG ou VP OU TR
if($_SESSION['util_gda_supp']==1 || $_SESSION['util_gda_signataire']==1
   || $_SESSION['util_gda_signataire']==2 || $_SESSION['util_gda_signataire']==3){
	$filtre_add="";
}
//======Cas acheteur 
elseif($_SESSION['util_gda_signataire']==4){
	$filtre_add=" AND ( 
	bl.user_creat= ".$_SESSION['util_gda_idUser']." 
	OR bl.dateValid<>'0000-00-00')";
}
//============== Cas demandeur
elseif($_SESSION['util_gda_signataire']==5){
//============== Cas demandeur & Valideur
	if($_SESSION['util_gda_validation']==1){
	$filtre_add=" AND ( 
	bl.idDept='".$_SESSION['util_gda_idDept']."' 
	OR bl.idValid = ".$_SESSION['util_gda_idUser'].")";
	}else{
		//====Cas simple demandeur
        if($_SESSION['util_gda_resp']==1)
	       $filtre_add=" AND bl.idDept='".$_SESSION['util_gda_idDept']."' ";
        else
	       $filtre_add=" AND bl.user_creat= '".$_SESSION['util_gda_idUser']."' ";
            
	}
}
//====Affecter le filtre 
$chaine.=$filtre_add;
//==========FIN LIMTATION DES ACCES
//====Recherches
if($rdaValide == "1")
	$chaine.=" AND dateValid<>'0000-00-00' AND idSG<>0 ";
if($rdaValide == "2")
	$chaine.=" AND idSG=0 ";
if($rdpValide == "1")
	$chaine.="AND dateValid<>'0000-00-00' ";
if($rdpValide == "2")
	$chaine.=" AND dateValid='0000-00-00'  ";		
if($rdated!='')
	$chaine.=" AND dateda BETWEEN '$rdated' AND '$rdatef'";
if($rdate!='')
	$chaine.=" AND dateda = '$rdate'";
if($rutilisateur!='')
	$chaine.=" AND user_creat LIKE '$rutilisateur' ";
if($robjet!='')
	$chaine.=" AND bl.objetDem  LIKE '%".$robjet."%'";
if($rda!='')
	$chaine.=" AND bl.id LIKE '$rda'";
		
if($Rfrs != '')
	$chaine.="AND case 
				when frs_check =1 then frs1 like '%".$Rfrs."%'
				when frs_check =2 then frs2 like '%".$Rfrs."%'
				when frs_check =3 then frs3 like '%".$Rfrs."%'
				when frs_check =4 then frs4 like '%".$Rfrs."%' end";

	$lignes='';
	$sql_nbre="
			SELECT  s.RS AS societe,bl.dateda,bl.id AS idbl,user.nom AS user,bl.id AS refda,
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
			WHERE 1 $chaine
GROUP BY societe,dateda,idbl,user,refda,dateValid,idValid,idVP,idSG,idTR,
			idVPRefus,idSGRefus,idTRRefus, objet,  observationSG, 
             frs
ORDER BY ".$_SESSION['Trier_bl']."";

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
	$result =mysql_query($sql_nbre);
	if($nbre>0){
		$alt=0;
		///=======================Afficher les utilisateurs
	 while($table=mysql_fetch_object($result))
	  {
		  $total=0;
		  $alt++;
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
		  
		  if($table->idSG!=0) $sg='Valid&eacute;';
		  else if ($table->idSGRefus!=0) $sg='Refus&eacute;';
		  else  $sg='En attente';
	  $lignes.='
      <tr class="'.$cl.'">
	  <td>'.utf8_decode($table->societe).'</td>
      	<td>'.$table->refda.'</td>
		<td>'.DateFormating($table->dateda).'</td>
		<td>'.utf8_decode($table->user).'</td>	
		<td>'.utf8_decode($table->objet).'</td>
		<td>'.utf8_decode($table->frs).'</td>
		<td>'.utf8_decode($table->observationSG).'</td>
		<td align="right">'.number_format($table->total,2,',',' ').'</td>
      	<td align="center">
		'.$sg.'
		</td>
       </tr>';
	  	}
	}else{
		$lignes.='
      <tr >
      	<td colspan="9" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
            	Aucun enregistrement !!
            </td>
		</tr>';
		}
/*	EXPORTER */	
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=exporter_da_smartflow_".date("h")."".date("i")."".date("s").".xls");
?>
<table>
<tr>
          <th class="trier" id="societe" scope="ASC">SOCIETE</th>
          <th width="5%" class="trier" id="refda" scope="ASC">R&eacute;f&eacute;rence</th>
          <th width="5%" class="trier" id="dateda" scope="ASC">Date</th>
          <th width="10%" class="trier" id="user" scope="ASC">Utilisateur</th>
          <th width="10%" class="trier" id="article" scope="ASC">objet</th>
          <th width="20%" class="trier" id="unite" scope="ASC">Fournisseur</th>
          <th width="9%" class="trier" id="qte" scope="ASC" style="text-align:right ">observation sg</th>
          <th width="11%" class="trier" id="total" scope="ASC" style="text-align:right ">Total</th>
          <th width="9%" style="text-align:center">S.G</th>
      </tr>
<?php
//======================================================Envoyer les lignes trouvées
	echo $lignes;
?>
</table>