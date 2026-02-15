<style type="text/css">
<!--
table.cnt tr td{
    padding:2px;
    vertical-align:top;
	font-size:10px;
		}
p{
	line-height: 13px;
	margin: 10px 0;
	text-align:justify;
    }
h5{
	font-size:12px;
    line-height: 12px;
	margin-bottom: 5px;
	margin-top: 5px;
	}		 
.nbr{
	text-align:right;}

li{
	List-Style-Type:circle;
	text-align: justify;}
    
ul,ul#simple{
	padding-top: 8px;
	}
ul li,ul#simple li {
		padding-bottom: 8px;
		line-height: 14px;
		list-style-position: outside;
		list-style-type: square;
		list-style-image: none;
 }	
-->
</style>
<table style="width:100%" class="cnt">
	<tr><td colspan="2" style="font-weight: bold;font-size:20px;color: #A6A6A6;text-align: center">
		CONTRAT DE PRESTATION DE SERVICE <br>
POUR UNE MISSION A DUREE  DETERMINEE
		</td>
	</tr>
<tr>
<td style="width:50%;text-align: justify">
<h5>Entre les soussign&eacute;s :</h5>
 <p>
<strong>L’ASSOCIATION DU TROPHEE HASSAN II (ATH), sise au 5 rue Cadi Mehdi Mor&eacute;no, La Pin&eacute;de, Souissi, Rabat et </strong> 
	 repr&eacute;sent&eacute;e par <strong>son Directeur Ex&eacute;cutif, </strong>
	 Ci-apr&egrave;s, d&eacute;nomm&eacute;e L'Entreprise, 
<strong>D'une part,</strong>
	</p>
<p>Et 

<!--<?php
	if($typeCont=='Societe'){
	?>
    <strong><?=$prestataire?></strong> 
 <?=($rcCode!='')?', RC : '.$rcCode:''?> <?=($taxePro!='')?', Taxe Professionnelle :'.$taxePro:''?> , ICE : <?=$iceCode?>, 
	Identifiant fiscal n°  : <?=$ifCode?>,
Repr&eacute;sent&eacute; par  <?=$representant?>, 
	<?php
	}elseif($typeCont=='Personne'){
	?>
	<?=$prestataire?> , <?=$typeDocument?> n° <?=$nDocument?> demeurant &agrave; <?=$adresse?>
	<strong><?=$prestataire?></strong> 
 <?=($idAuto!='')?', N° Auto- Entrepreneur : '.$idAuto:''?> <?=($ifCode!='')?', Identifiant Fiscal :'.$ifCode:''?> 
	<?=($taxePro!='')?', Taxe Professionnelle :'.$taxePro:''?>.
	<?php
	}else{
	?>
	<strong><?=$prestataire?></strong> 
 <?=($idAuto!='')?', N° Auto- Entrepreneur : '.$idAuto:''?> <?=($ifCode!='')?', Identifiant Fiscal :'.$ifCode:''?> 
	<?=($taxePro!='')?', Taxe Professionnelle :'.$taxePro:''?>.
	<?php
	}
	?>-->
		<strong><?=$prestataire?></strong> , <?=$typeDocument?> n° <?=$nDocument?> demeurant &agrave; <?=$adresse?>
	
 ,
Ci-apr&egrave;s, d&eacute;nomm&eacute; le contractant, <strong>D'autre part,</strong>
</p>

<h5>Article 1: Objet du contrat</h5>
<p>
	<?php
	if($typeCont=='Personne'){
	?>
	Le contractant est recrut&eacute; par l’Association du Troph&eacute;e Hassan II de Golf dans le cadre de ses &eacute;v&eacute;nements. Il exercera la fonction de  <?=($mission);?>.<br>
	
	Le pr&eacute;sent contrat est r&eacute;gi par les dispositions de la loi n° 65-99 relative au code du travail.  Le contractant s’engage d’une manière exclusive, constante et avec loyaut&eacute; &agrave; accomplir les fonctions dont il sera investi 
	<?php
	}else{
	?>
	
	Le contractant est li&eacute; avec ATH dans le cadre de la <?=$edition?><sup>&egrave;me</sup> &eacute;dition (du / de la) 
	<?=$event1;?>
	  qui se d&eacute;roulera du  <?=$edition_du?> au <?=$edition_au?>. Il exercera la fonction de 
	<strong><?=($mission);?></strong>, Il d&eacute;pendra hi&eacute;rarchiquement du :
	<?php
	$sql="select dd.*,s.nom nomComplet,s.fonction
	FROM contratinterlocuteur dd JOIN utilisateur s ON s.id=dd.idSignataire
	WHERE dd.idContrat = ".$idModif."
	ORDER BY dd.id";
	$result =mysql_query($sql);
	 while($pres=mysql_fetch_object($result))
	  {?>
      <br>	- <?=$pres->nomComplet;?>
	  <?php	}	
	?>
	<br>
	les travaux qu’il devra ex&eacute;cuter sont en annexe B. 
	<?php	}	
	?>
	
	</p>

<h5>Article 2 : Dur&eacute;e de la Mission </h5>
<p>

le contractant accomplira sa mission du <strong><?=($debut_contrat);?> </strong>
	au  <strong><?=($fin_contrat);?></strong>.  
</p>

<h5>Article 3 :<?php
	if($typeCont=='Personne'){
	?> R&eacute;mun&eacute;rations et modalit&eacute;s de paiement 
	<?php
	}else{
	?>
	Montant de la prestation et modalit&eacute;s de paiement
	<?php
	}
	?>
	</h5>
	<?php
	if($typeCont=='Personne'){
	?>
<p><strong>Le contractant</strong> percevra une r&eacute;mun&eacute;ration de <strong> <?=number_format($montantNet,2,',',' ')?> dhs net par <?=str_replace(array('mensuel','journalier'),array('mois','jour'),$typeHonoraire)?></strong>. Il est express&eacute;ment entendu entre les parties au pr&eacute;sent contrat que la r&eacute;mun&eacute;ration qui sera perçue par le contractant englobe ses &eacute;ventuels droits aux cong&eacute;s et fait office &agrave; l’achèvement de l'&eacute;v&eacute;nement de solde de tout compte.
	</p><?php
	}else{
	?>
<p><strong>Le contractant</strong>  facturera un montant total de  <?=number_format($montantBrut,2,',',' ')?> 
	qui sera pay&eacute; comme suit :</p>
  <ul id="simple">
	<?php
	$sql="select dd.*
	FROM contratecheancier dd 
	WHERE dd.idContrat = ".$idModif."
	ORDER BY dd.id";
	$result =mysql_query($sql);
	 while($pres=mysql_fetch_object($result))
	  {?>
      	<li><?=$pres->designation;?></li>
	  <?php	}	
	?>
	</ul>
	
<p>Le reliquat a la livraison d’un rapport de fin de mission validé par son chef de pôle. </p>
    <p>Le contractant bénéficiera également d’un téléphone portable et d’indemnités de déplacement selon les conditions, 
		barèmes et les modalités en vigueur &agrave; ATH.</p>
	<?php
	}
	?>
<h5>Article 4 : Obligations mises &agrave; la charge du contractant</h5>
<p>
Le contractant s’engage &agrave; informer par écrit ATH de tout changement de son adresse ou de tout autre événement susceptible 
	d’affecter le bon déroulement de sa mission. Le contractant  s'engage &agrave; respecter les lois, les règlements et les règles 
	déontologiques, dont il a connaissance, qui régissent les activités exercées par  ATH en matière notamment de secret professionnel. II accomplira ses tâches avec impartialité et conscience. II s'engage &agrave; ne commettre aucun acte susceptible de mettre en cause son indépendance économique ou intellectuelle ou celle d’ATH vis-&agrave;-vis des fournisseurs et des partenaires. 	
</p>

<h5>Article 5 : Confidentialité des renseignements & Secret professionnel</h5>
<p>
L’annexe ci-après récapitule les obligations du contractant en matière de confidentialité et de secret professionnel
	</p>
</td>
<td style="width:50%;text-align: justify">
<h5>Article 6 : Incompatibilit&eacute;s et conflits d'int&eacute;r&ecirc;ts</h5>
<p>
Le contactant déclare n’être frappé d’aucune restriction de quelque nature que ce soit, &agrave; sa capacité de contracter avec ATH. 
	Tout événement de nature &agrave; entraver cette capacité, survenant au cours de l’exécution du présent contrat, 
	devra obligatoirement être portée sans délai &agrave; la connaissance d’ATH. Le contractant s’engage également &agrave; ne 
	pas être en situation de conflit d’intérêt eu égard aux missions qui lui sont confiées par ATH. 
	</p>

<h5>Article 7 : Rupture anticipée pour faute grave ou force majeure</h5>
<p>
	Chacune des parties se réserve mutuellement le droit de mettre fin au contrat immédiatement en cas de faute grave de l’autre 
	partie ou de force majeure. En cas de manquement aux obligations précitées comme en cas de faute grave, 
	ATH <strong>pourra mettre fin de plein droit et immédiatement, sans préavis ni indemnité au présent contrat, 
	par l’envoi d’une simple lettre soit par voie recommandée ou par huissier au contractant</strong> tout en se réservant la 
	faculté d'obtenir réparation du dommage subi.
	</p>


<h5>Article 8: Modification du contrat  </h5>
<p>
Aucune modification du pr&eacute;sent contrat ne peut &ecirc;tre faite sans qu'elle ne soit soumise &agrave; 
	une approbation &eacute;crite des deux parties,<strong> moyennant la conclusion d'un avenant par les parties.</strong></p>

<h5>Article 9 : Cession et transmission du contrat</h5>
<p>
Le présent contrat est conclu intuitu personae et ne peut être cédé par le contractant totalement ou partiellement, 
	sans accord express et écrit d’ATH.</p>
<h5>ARTICLE 10 : Assurance</h5>
<p>
	<?php
	if($typeCont=='Personne'){
	?>
	Le contractant sera couvert par les assurances prévues par la législation en vigueur.
	<?php
	}else{
	?>
Le contractant devra se couvrir par les assurances prévues par la législation en vigueur notamment en matière de 
	responsabilité civile et d’accidents de travail. <?php
	}
	?>
</p>
<h5>ARTICLE 11 : Clause attributive de comp&eacute;tence</h5>
<p>
A d&eacute;faut d'accord amiable, les litiges seront soumis &agrave; la comp&eacute;tence des 
	<strong>juridictions de Rabat.</strong></p>
<p>Fait en deux exemplaires &agrave; Rabat, le <?=$fait_le?></p>
<p style="padding-top:7px;">
<table style="width:100%"><tr>
<td style="width:50%;text-align:left">
<strong>Pour ATH </strong> 
	<br>
	<?php
	
        if($UsignerDE=='Oui'){
			$sql_sg="SELECT fichier_signature signature 
			FROM utilisateur 
			WHERE signataire = 'de'";
				$res_sg=mysql_query($sql_sg);
				//die( mysql_error());
				if($sg_ret=mysql_fetch_object($res_sg)){
					$sign_img1=$sg_ret->signature;
				}
			
				echo '<br><img src="'.URL_APP.'data/signatures/'.$sign_img1.'" style="width:100%">';
				}
            ?>
</td>
<td style="width:50%;text-align:right">
<strong>Pour le contractant</strong>
</td>
</tr>
</table>
</p>
</td>
</tr>
</table>
<p >
</p>
<nobreak>
<div style="text-align:center;font-weight:bold;padding-top:20px;">ANNEXE A :</div>
<p style="text-align: justify">Le contractant doit observer pendant la dur&eacute;e du contrat, comme apr&egrave;s son expiration, la discr&eacute;tion la plus totale &agrave; l'&eacute;gard de tout fait, information et document dont il a pris connaissance pendant l'exercice de ses fonctions. L'annexe aux pr&eacute;sentes en fait partie int&eacute;grante. Toute infraction &agrave; la pr&eacute;sente clause constitue une faute lourde et justifie le cong&eacute;diement sans pr&eacute;avis ni indemnit&eacute; et, &eacute;ventuellement, des poursuites en r&eacute;paration du pr&eacute;judice caus&eacute;. Toutefois, le respect des dispositions des articles 62 et suivants du code du travail est de mise. Le contractant s'engage express&eacute;ment et irr&eacute;vocablement par la pr&eacute;sente &agrave; :   </p>
<ul class="annexe_ul">
<li>Respecter  strictement la confidentialit&eacute; des informations qui lui seront communiqu&eacute;es relativement &agrave; l'&eacute;v&eacute;nement, dont il a pu avoir connaissance &agrave; l'occasion de l'exercice de ses missions,</li>
<li>Respecter sans aucune r&eacute;serve cet engagement de confidentialit&eacute;.</li>
<li>Ne jamais utiliser ou reproduire les informations, de quelque nature qu'elles soient, qui lui ont &eacute;t&eacute; communiqu&eacute;es &agrave; l'occasion de l'accomplissement de ses missions : qu'elles soient publiques, techniques, obsol&egrave;tes, ou d&eacute;couvertes de mani&egrave;re fortuite lors de l'exercice de ses missions. </li>
<li>Lors de l'exercice de ses missions, outre les informations n&eacute;cessaires &agrave; l'accomplissement de sa mission, le contractant pourra avoir acc&egrave;s &agrave; d'autres informations ne touchant ni directement ni indirectement la mission qui lui a &eacute;t&eacute; confi&eacute;e. Il sera par cons&eacute;quent tenu, en ce qui concerne ces informations, &agrave; la m&ecirc;me obligation de confidentialit&eacute; que pour les informations qui lui seront communiqu&eacute;es par  l'Association ou dans le cadre de sa mission, et devra les traiter comme hautement confidentielles.</li>
<li>Ne pas faire de commentaire sur sa mission avant, pendant, ou apr&egrave;s la fin de son contrat, sur twitter, facebook….ou tout autre support internet de ce type ou tout autre m&eacute;dia public qu'il soit virtuel, audiovisuel ou support &eacute;crit.</li>
<li>Tenir secr&egrave;tes la nature des prestations qu'il effectue pour le compte de l'Association et la teneur du pr&eacute;sent engagement.</li>
<li>Tenir constamment secr&egrave;tes, confidentielles et prot&eacute;g&eacute;es  toutes les informations recueillies ou 
	qui lui ont &eacute;t&eacute; communiqu&eacute;es par ATH. A cet effet, il s'engage &agrave; prendre toutes les mesures n&eacute;cessaires pour en interdire l'acc&egrave;s aux tiers. </li>
<li>Aviser imm&eacute;diatement l'Association dans un d&eacute;lai maximum de vingt-quatre (24) heures, en cas d'effraction ou de vol, et en justifier la r&eacute;alit&eacute; par un proc&egrave;s-verbal &eacute;tabli par un Officier de Police Judiciaire.  </li>
<li>Le pr&eacute;sent engagement restera valable non seulement pendant l'ex&eacute;cution de ce contrat, mais aussi en cas d'expiration ou de r&eacute;siliation du contrat. Le contractant restera par cons&eacute;quent, tenu &agrave; la confidentialit&eacute; la plus absolue, quand bien m&ecirc;me le contrat serait r&eacute;sili&eacute; ou que sa dur&eacute;e venait &agrave; expirer.</li>
<li>En cas d'expiration ou de r&eacute;siliation du pr&eacute;sent contrat, lui restituer l'int&eacute;gralit&eacute; des documents qu'il aura pris &eacute;ventuellement sur les locaux ou du mat&eacute;riel technique qu'il a pu utiliser &agrave; l'occasion de l'exercice de ses missions. A cet effet, un proc&egrave;s-verbal contradictoire sera &eacute;tabli par les deux parties pour faire &eacute;tat de ladite restitution. </li>
</ul>

<p>Lu et accept&eacute; </p>
<p>Le contractant</p>
</nobreak>
