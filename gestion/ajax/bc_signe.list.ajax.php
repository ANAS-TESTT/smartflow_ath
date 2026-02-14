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
	$_SESSION['Trier_bc_signer']=$Tri;
	}
else if(!isset($_SESSION['Trier_bc_signer'])){
	$_SESSION['Trier_bc_signer']='date DESC';
	}

$chaine.=$filtre_add;
if($rnBC!='') $chaine.=" AND UPPER(d.nDocument) LIKE '%". strtoupper($rnBC)."%'";
if($rfrs!='') $chaine.=" AND UPPER(d.idFrs) LIKE '%".strtoupper($rfrs)."%'";
if($rdated!='') $chaine.=" AND d.date >= '".($rdated)."'";
if($rdatef!='') $chaine.=" AND d.date <='".($rdatef)."'";
if($rdateBC!='') $chaine.=" AND d.date = '".($rdateBC)."'";
if($rutilisateur!='') $chaine.=" AND da.idCreate = '".($rutilisateur)."'";
if($robjet!='') $chaine.=" AND d.Objet_de_la_commande LIKE '%".($robjet)."%'";
if($Renvoyer!='') $chaine.=" AND d.envoyer LIKE '".$Renvoyer."'";

if($RsignerDE=='Oui') $chaine.=" AND d.idSignerDE > 0";
elseif($RsignerDE=='Non') $chaine.=" AND d.idSignerDE =0";
if($RsignerTG=='Oui') $chaine.=" AND d.idSignerTG > 0";
elseif($RsignerTG=='Non') $chaine.=" AND d.idSignerTG =0";
if($rtotal_ttc!='') $chaine.=" AND  total_ttc = ".($rtotal_ttc)."";
	
	$lignes='';
	$sql_nbre = "SELECT d.nDocument nbc,d.envoyer, d.date,d.devise,d.total_ttc totalBC,f.NomFrs frs,d.Demandeur user,d.envoyer,
	d.idSignerTG,d.dateSignerTG,d.idSignerDE,d.dateSignerDE,d.Objet_de_la_commande objet,d.annuler
	FROM `commande` d LEFT JOIN fournisseur f ON f.codeFrs=d.idFrs
	LEFT JOIN bl_ent da ON da.id=d.idAncien
	WHERE d.typeDoc LIKE 'BC' AND etat='signerDE'
		$chaine
	ORDER BY envoyer DESC, ".$_SESSION['Trier_bc_signer'];

	//die($sql_nbre);
	$ss=mysql_query($sql_nbre);
echo mysql_error();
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
		 if($table->envoyer=='Non')
	  		$ch='<input type="checkbox" name="chk" id="chk'.$table->nbc.'" value="'.$table->nbc.'" style="display:none">
		  <label for="chk'.$table->nbc.'"><img src="../images/accrnv.png" class="check_coch" id="'.$table->nbc.'"></label>';
		 else
			 $ch='';
	  $lignes.='
      <tr class="'.$cl.'">
      	<td>'.$table->nbc.'</td>
		<td>'.DateFormating($table->date).'</td>
		<td>'.$table->user.'</td>
		<td>'.$table->frs.'</td>
		<td>'.$table->objet.'</td>
		<td>'.$table->devise.'</td>
		<td >'.number_format($table->totalBC,2,',',' ').'</td>
		<td>'.$table->observationSG.'</td>
		<td>'.$table->envoyer.'</td>
      	<td style="text-align:right">
		'.$ch.'
		</td>
       </tr>';
		 //<img src="../images/edit.gif" name="Modifier" title="Modifier '.$table->refda.'"  class="permission" id="'.$table->idbl.'">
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