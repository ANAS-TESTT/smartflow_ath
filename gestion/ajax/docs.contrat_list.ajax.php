<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
extract($_POST); 
extract($_GET); 
include("../../includes/pagination.class.php");
//=============================Tableau json
$json=array();
//=============================
if(!isset($page) && $page=='') $page=1;
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="1";
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 

//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//==============================con tmp



	$lignes='';
	
	$sql_docs="
			 SELECT *
				FROM  documents_contrat
				WHERE  `idBL` = '".$idBL."'
			ORDER BY id DESC";
	
	$result =mysql_query($sql_docs);
	$nbre=mysql_num_rows($result);
	if($nbre>0){
		$alt=0;
		///=======================Afficher les utilisateurs
	 while($table=mysql_fetch_object($result))
	  {
		  
		  $alt++;
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
		  
		  if($table->fichier!='')
		  		$img='<a href="data/documents/contrat/'.$table->fichier.'" target="new">
				<img src="images/preview.png" name="Consulter" alt="Consulter Fichier" 
				title="Consulter Document"  id="data/documents/contrat/'.$table->fichier.'">
				</a>';
		  else
		   		$img="";
	  $lignes.='
      <tr class="'.$cl.'">
      	
      	<td>'.($table->nom).'</td>
		<td style="text-align:center">
		'.$img.'
		</td>
		<td style="text-align:center">';
		if($_SESSION['util_gda_signataire']=='de' || $_SESSION['util_gda_signataire']=='tg' || $_SESSION['util_gda_respAdministratif']=='1' || $table->idCreate==$_SESSION['util_gda_idUser'])
		$lignes.='<img style="cursor:pointer;" src="images/delete.gif" name="SupprimerTelech" alt="'.$table->nom.'" 
        title="Supprimer '.($table->nom).'" class="permission" id="'.$table->id.'">';
		$lignes.='</td>
       </tr>';
	  	}
	}else{
		
		$lignes.='
      <tr >
      	<td colspan="3" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:pointer;"> Aucun fichier
            </td>
		</tr>';
		}
		
//======================================================Envoyer les lignes trouvées
	$json['lignes']=$lignes;

echo(json_encode($json));
?>