<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//=============================Tableau json
$json=array();
//==============================Extraire les variables du post
extract($_POST); 
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//====================tri
$adresses=array();
 	$sujet="Notification SMARTFLOW : Nouvelle DA \n\n";
     $mesg='<html>
	 			<head><title>Notification SMARTFLOW</title>
	 		<body>';
	 
	 $sql_bl="SELECT v.email AS v_email,sg.email AS sg_email,bl.notifierDP,bl.signe_dp,
	 bl.dateValid,idSG,d.nom AS demandeur,bl.objetDem,
	bl.dateda,bl.id AS refda,bl.idValid
	  FROM bl_ent bl JOIN utilisateur v ON bl.idValid=v.id
	  LEFT JOIN utilisateur d ON d.id=bl.user_creat
	 LEFT JOIN utilisateur sg ON sg.id=bl.idSG
	  WHERE bl.id=$idModif
	  AND (dateValid ='0000-00-00' OR idSG=0)";
	 // die($sql_bl);
	 $res_bl=mysql_query($sql_bl);
	 if($bl=mysql_fetch_object($res_bl)){
		 $refda=$bl->refda;
		 $dateda=$bl->dateda;
		 
		 if($bl->idValid==19){
             if($bl->signe_dp=='Non')
			     array_push($adresses,$bl->v_email);
             else
             {
                 $sql_v="SELECT v.email AS sg_email FROM utilisateur v WHERE id=10";
                 $res_v=mysql_query($sql_v);
                 if($v=mysql_fetch_object($res_v)){
                     array_push($adresses,$v->sg_email);
                 }
             }
             
			}else{
			 array_push($adresses,$bl->v_email);
            }
		 
		 $mesg.='
		 <div class="info" style="color:#C90; font-size:13;margin-bottom:15px; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
		 Demande d\'achat en attente de validation. </div>
		 <table border="0">
		 	<tr>
				<td style="color:#F63; font-size:14;text-decoration:underline;  font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
				Demandeur : </td>
				<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
				'.$bl->demandeur.'</td>
			</tr>
		 	<tr>
				<td style="color:#F63; font-size:14;text-decoration:underline;  font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
				Objet : </td>
				<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">'.$bl->objetDem.'</td>
			</tr>
		 	<tr>
				<td style="color:#F63; font-size:14;text-decoration:underline;  font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
				R&eacute;f : </td>
				<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
				'.$bl->refda.'</td>
			</tr>
		 	<tr>
				<td style="color:#F63; font-size:14;text-decoration:underline;  font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
				Date : </td>
				<td style="color:#999; font-size:12; font-family:\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif">
				'.DateFormating($bl->dateda).'</td>
			</tr>
		 </table>';
	$mesg.='
			<table>
				<tr>
					<th>Référence</th>
					<th>Désignation</th>
					<th>Qte cmde</th>
					<th>Prix unitaire (TTC)</th>
					<th>Total TTC</th>
				</tr>';	 
	 $sql="SELECT  cb.code2,cb.libelle,bl.frs_check,bld.id,bld.unite,bld.pu ,bld.qte,e.designation evenement,
						bld.articleSaisi ,ar.nomArticle article,pu*qte as totalttc,pu1,pu2,pu3,pu4,bl.idCreate,
						bl.dateValidDem,bl.idValidDem,  bld.codeBudget as code, bl.statut,
						bld.familleArticle, cb.libelle AS codeBudget
						FROM bl_ent bl LEFT JOIN bl_detail bld ON bl.id=bld.idDA
						LEFT JOIN evenement e ON e.code=bld.evenement
						LEFT JOIN article ar ON ar.codeArticle=bld.article
						LEFT JOIN codebudget cb on cb.code2 = bld.codeBudget
						WHERE idDA= '$idModif'";

	$result =mysql_query($sql);
	echo (mysql_error());
	$nbre=mysql_num_rows($result);

		 while($table=mysql_fetch_object($result))
		  {

		  $alt++;
		  if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";

		$mesg.='<tr>
			<td>'.$table->code.'</td>
			<td>'.($table->article).'</td>
			<td>'.ReformatterNbre($table->qte,2,'').'</td>
			<td>'.ReformatterNbre($table->pu,2,'').'</td>
			<td>'.ReformatterNbre($table->totalttc,2,'').'</td>
		</tr>';

		  }	 
	 $mesg.="
	  			</table>
			<div>
		 </div>
		 ";	 
	 $mesg.="
	<br>Ceci est un message automatique, veuillez ne pas
	 r&eacute;pondre directement &agrave; ce message.";
	$mesg.='</body></html>';
      //   print_r($adresses);
	$mailing=notify_mail($sujet,$mesg,$adresses);	 
	if($mailing[0]=='erreur') {
	   $json['erreur']=$mailing[1];
		die(json_encode($json));
	} else {
		$json['message']='E-mail envoyé avec succès!';
		die(json_encode($json));
	}

	}
else{
		$json['erreur']='Cette DA est déjà validée!';
		die(json_encode($json));
		}
?>