<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//=============================Tableau json
$json=array();
//===============================Session morte
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');

if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="Session terminée, veuillez vous reconnectez SVP!!";
	die(json_encode($json));
	}   
//==============================Extraire les variables du post
extract($_POST); 
//==============================con tmp
if(isset($liste)){
	$lignes='';
	$sql="select dd.*,c.valid,s.nom designation,s.fonction
	FROM contratinterlocuteur dd JOIN contratContractuel c ON c.id=dd.idContrat
	LEFT JOIN utilisateur s ON s.id=dd.idSignataire
	WHERE dd.idContrat = ".$liste."
	ORDER BY dd.id";
	$result =mysql_query($sql);
	echo mysql_error();
	$nbre=mysql_num_rows($result);
	if($nbre>0){
		$alt=0;
		///=======================Afficher les utilisateurs
	 while($table=mysql_fetch_object($result))
	  {
	  $alt++;
	  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
	
	  $lignes.='
      <tr class="'.$cl.'">
      	<td>'.($table->designation).' ('.$table->fonction.')'.'</td>
		<td style="text-align:center">';
		if($table->valid=='Non')
		$lignes.='<img style="cursor:pointer;" src="'.URL_APP.'images/edit.gif" name="ModifierP" 
					title="Modifier '.$table->designation.'" id="'.$table->id.'">';
		$lignes.='</td>
		<td style="text-align:center">';
		if($table->valid=='Non')
		$lignes.='<img style="cursor:pointer;" src="'.URL_APP.'images/delete.gif" name="SupprimerP" 
		alt="'.$table->designation.'" title="Supprimer '.$table->designation.'" id="'.$table->id.'">';
		$lignes.='</td>
       </tr>';
	  	}	
	}else{
		$lignes.='
      <tr >
      	<td colspan="3" class="liste_info">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:pointer;"> Liste vide!
            </td>
		</tr>';
		}
//======================================================Envoyer les lignes trouvées
$json['lignes']=$lignes;
}
elseif(isset($idInfo)){
	$sql="SELECT id,idSignataire
	FROM contratinterlocuteur fd 
	 where fd.id=".$idInfo;
	//,a.idCategorie,a.idSCategorie
	$res=mysql_query($sql);
	echo mysql_error();
	if($res=mysql_fetch_object($res)){
		$json['id']=$res->id;
		$json['utilisateurP']=$res->idSignataire;
	}
	else 
	{
		$json["erreur"]='erreur db: '.mysql_error();
	}
	die(json_encode($json));
}
elseif(isset($idSupp) && $idSupp!=''){
	//================================================Suppression 
	$rs=mysql_query("DELETE FROM  contratinterlocuteur 
							WHERE id=$idSupp");
	echo mysql_error();
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Suppression effectuée avec succés!';
	}
	}
else if($idLigneP == "" || $idLigneP == NULL){
$sql="INSERT INTO contratinterlocuteur 
	SET 
		idContrat = ".$idModif.",
		idSignataire = '".addslashes($utilisateurP)."',
		idCreate=".$_SESSION['util_gda_idUser']."";
	//die($sql);
	$rs=mysql_query($sql);
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Insertion effectuée avec succès!!';
	}
}
else{
$sql="UPDATE contratinterlocuteur 
	SET 
		idContrat = ".$idModif.",
		idSignataire = '".addslashes($utilisateurP)."',
		idModif=".$_SESSION['util_gda_idUser']."
		WHERE id = ".$idLigneP;
	$rs=mysql_query($sql);
	
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Modification effectuée avec succès!';
	}
}
echo(json_encode($json));
?>
