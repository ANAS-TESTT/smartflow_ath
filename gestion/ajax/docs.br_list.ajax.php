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
		SELECT * FROM (
			SELECT doc.*,da.idCreate,'br' doc
				FROM  documents_br doc JOIN commande br ON br.nDocument=doc.idBL
                LEFT JOIN commande bc ON br.idAncien=bc.nDocument
                LEFT JOIN bl_ent da  ON da.id=bc.idAncien
				WHERE doc.`idBL` = '".$idBL."'
			
			UNION ALL
			SELECT doc.*,da.idCreate,'bc' doc
				FROM  documents_bc doc 
				
				JOIN commande bc ON bc.nDocument=doc.idBL
				JOIN bl_ent da ON da.id=bc.idAncien
                LEFT JOIN commande br  ON bc.nDocument=br.idAncien
				WHERE br.`nDocument` = '".$idBL."'
				
			UNION ALL 
			SELECT doc.*,da.idCreate,'da' doc
				FROM  documents_bl doc  JOIN bl_ent da  ON da.id=doc.idBL
				JOIN commande bc ON bc.idAncien=da.id
                LEFT JOIN commande br  ON bc.nDocument=br.idAncien
				WHERE br.`nDocument` = '".$idBL."'
				
				
				) az
				
			ORDER BY doc,id DESC
			
			";
	//echo $sql_docs;
	$result =mysql_query($sql_docs);
echo mysql_error();
	$nbre=mysql_num_rows($result);
	if($nbre>0){
		$alt=0;
		///=======================Afficher les utilisateurs
	 while($table=mysql_fetch_object($result))
	  {
		  
		  $alt++;
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
		 
		  if($table->fichier!='')
		  		$img='<a href="../data/documents/'.(($table->doc=='bc')?'bc/':(($table->doc=='br')?'br/':'')).$table->fichier.'" target="new">
				<img src="../images/preview.png" name="Consulter" alt="Consulter Fichier" 
				title="Consulter Document"  id="data/documents/'.(($table->doc=='bc')?'bc/':(($table->doc=='br')?'br/':'')).$table->fichier.'">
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
		if(($_SESSION['util_gda_controleGestion']==1 || $table->idCreate==$_SESSION['util_gda_idUser'])  && $table->doc=='br')
		$lignes.='<img style="cursor:pointer;" src="../images/delete.gif" name="SupprimerTelech" 
        alt="'.$table->nom.'" title="Supprimer '.($table->nom).'" 
		 class="permission" id="'.$table->id.'">';
		  else $lignes.=$table->doc;
		
		$lignes.='</td>
       </tr>';
	  	}
	}else{
		
		$lignes.='
      <tr >
      	<td colspan="3" style="text-align:center;color:#093;font-weight:bold;font-size:12px">
            	<img src="../images/grid.task.gif" align="absmiddle" style="cursor:pointer;"> Aucun fichier
            </td>
		</tr>';
		}
		
//======================================================Envoyer les lignes trouvées
	$json['lignes']=$lignes;

echo(json_encode($json));
?>