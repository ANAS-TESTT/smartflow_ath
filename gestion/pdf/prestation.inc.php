<style type="text/css">
p{
	line-height: 20px;
	margin: 10px 0;
}
ol{
	line-height: 25px;
	text-align: justify;
}
ol li{
	line-height: 25px;
	padding-bottom: 15px;
}
ol#alpa{
	list-style-type: upper-alpha;
	line-height: 25px;
 }
ol#numbers {
	list-style-type: upper-latin;
	line-height: 25px;
 }
 ol#alpa li {
padding-bottom:22px;
  display: list-item;
  list-style-position: inside;
 }
ul#simple{
	line-height: 25px;
	}
ul#simple li {
	line-height: 25px;
	list-style-position: outside;
	list-style-type: square;
	list-style-image: none;
	padding-bottom: 15px;
}	
	
ol.imbrique {
	list-style-type: upper-alpha;
}

ol.imbrique li {
    counter-increment: item;
}
	h5.normal{
		text-decoration: none;
	}
td.tdSignature{
	vertical-align: top;
}
</style>
<p><br></p>
	<p><br></p>
	<p><br></p>
	<p><br></p>
	<p><br></p>
	<p><br></p>
<h3 style="text-align: center">CONTRAT DE PRESTATION DE SERVICES</h3>
<br>
<h3 style="font-weight: normal;text-align: center">ENTRE ATH  ET <?=($prestataire)?> </h3>
<br>
<br>
<h4 style="text-align: center;line-height: 50px;">
	AU TITRE DE L’ORGANISATION DE <br>
	LA <?=$edition?><sup>ème</sup> EDITION  "<?=$event1?>" <br>
<?php
	if($event2!=''){
		?>
	ET DE <br>
	LA <?=$edition_clm?><sup>ème</sup> EDITION "<?=$event2?>" 
	<?php
	}else{
		echo '
	<p><br></p>
	<p><br></p>';
	}
	?>
</h4>
	<p><br></p>
	<p><br></p>
	<p><br></p>
	<p><br></p>
	<p><br></p>
	<p><br></p>
	<p><br></p>
	<p><br></p>
<h5>ENTRE LES SOUSSIGNEES</h5>
<p>
<strong>L'Association du Trophée Hassan II de Golf</strong> 
	 dont le siège social est situé au 5, 
	Rue Cadi Mehdi Moreno la Pinède - Souissi - Rabat, dûment représentée par Monsieur <strong>Mohamed IRAQI </strong>
	en tant que Directeur Exécutif.
   
</p>
<p style="text-align: left">
Ci-après, dénommée <strong>« ATH »,</strong>
</p>
<p style="text-align: right">
<strong>D'une part,</strong>
</p>
<p>
Et
</p>
<p>
<?php
	if($devise!='Dhs' && $devise!=''){
	?>
	<strong><?=$prestataire?></strong> 
 <?=($nDocument!='')?', Titulaire du '.$typeDocument.' N° '.$nDocument:''?>  
	sis &agrave; <?=$adresse?>. 
	<?php
	}elseif($typeCont=='Societe'){
	?>
    <strong><?=$prestataire?></strong> 
 <?=($rcCode!='')?', RC : '.$rcCode:''?> <?=($taxePro!='')?', Taxe Professionnelle :'.$taxePro:''?> , ICE : <?=$iceCode?>, 
	Identifiant fiscal n°  : <?=$ifCode?> <?=($adresse!='')?', Adresse :'.$adresse:''?>, 
Représenté par  <?=$representant?>. 
	<?php
	}else{
	?>
	<strong><?=$prestataire?></strong> 
 <?=($idAuto!='')?', N° Auto- Entrepreneur : '.$idAuto:''?> <?=($ifCode!='')?', Identifiant Fiscal :'.$ifCode:''?> 
	<?=($taxePro!='')?', Taxe Professionnelle :'.$taxePro:''?> <?=($adresse!='')?', Adresse :'.$adresse:''?>. 
	<?php
	}
	?>
	 <br>
</p>
<p style="text-align: left">
Ci-après dénommé le contractant ,
</p>
<p style="text-align: right">
<strong>D'autre part,</strong>
</p>
<p>
Chacun des signataires du présent contrat garantit que le pouvoir en vertu duquel il agit n’a pas été révoqué 
	ou limité et qu’il est suffisant pour obliger les représentés dans ce contrat.
</p>
<h5 >IL A ETE PREALABLEMENT EXPOSE CE QUI SUIT :</h5>
<p>
Créé en 1971, le Trophée Hassan II est inscrit depuis 2010 dans le circuit PGA de l'European Tour 
	puis adossé en 2023 au circuit américain « PGA Tour Champions ». 
</p>
<p>
La Coupe Lalla Meryem date de 1993, et est devenue depuis Juillet 2009 une étape importante du circuit 
	européen féminin (Ladies European Tour). 
</p>
<p>
ATH a parmi son objet statutaire la promotion et la gestion de tous les supports publicitaires liés au Trophée Hassan II de Golf et la Coupe Lalla Meryem, et les compétitions internationales qui lui sont rattachées, ainsi que toutes compétitions nationales, internationales satellites, régionales ou internationales ; et en général tous conseils, actions et activités de marketing et d’exploitation audiovisuelle et multimédia se rattachant directement ou indirectement &agrave; ces événements.
</p>
<p>
La <?=$edition;?><sup>ème</sup> édition   "<?=$event1?>" <?php if($event2!=''){?>et la <?=$edition_clm;?><sup>ème</sup> 
	édition  "<?=$event2?>" se dérouleront <?php }else{ echo 'se déroulera ';}?> au 
	<?=$lieu?> du <?=$edition_du?> au  <?=$edition_au?>.                            
</p>
<h5>EN CONSEQUENCE DE CE QUI PRECEDE, LES PARTIES ONT CONVENU CE QUI SUIT : </h5>
<nobreak>
<h5>ARTICLE 1 : NATURE DES OBLIGATIONS ET RESPONSABILITES </h5>
<p>
Le contractant est soumis &agrave; une obligation de résultat renforcée émanant d’un professionnel averti, 
	qualité qu’il déclare avoir par le seul fait de la signature du présent contrat. 
</p>
	</nobreak>
<p>Le contractant a en outre une obligation d’information et de conseil &agrave; l’égard de ATH 
	en sa qualité de professionnel et s’engage &agrave; assumer cette obligation en toute célérité 
	et conduire la réussite du projet. </p>
<p>
Sans considération des obligations contractuelles qui seront spécifiées au présent contrat, 
	la responsabilité du contractant est engagée de plein droit dès lors que les obligations 
	ci-avant spécifiées n’auraient pas été respectées même &agrave; titre subsidiaire ou/et indirect 
	et nonobstant les préjudices provoqués.
</p>
<nobreak>
<h5>ARTICLE 2 : OBJET DU CONTRAT </h5>
<p>
    Le présent contrat a pour objet de déterminer les conditions et les modalités dans lesquelles ATH confie &agrave; 
	<?=$prestataire;?>  
	<?php
	if($MiseAdispo=='Oui'){
	?>la mise &agrave; disposition de Mr <?=$mad_nom;?>, dénommé ci-après la « ressource » pour
	<?php } ?>
    la mission de <?=$mission;?> au titre de la  
	<?=$edition;?><sup>ème</sup> édition  "<?=$event1?>" <?php if($event2!=''){?>et la <?=$edition_clm;?><sup>ème</sup> édition  "<?=$event2?>" <?php }?>
	sur la base, entre autres, des éléments cités en annexe A de ce contrat sur la fiche de poste.
</p>
	</nobreak>
<!--<p>
 <?php if($MiseAdispo=='Oui'){	?>La ressource <?php }else{ ?>Le contractant<?php } ?> 
	sera placé(e) sous la responsabilité de :
	<?php
	$sql="select dd.*,s.nom nomComplet,s.fonction
	FROM contratinterlocuteur dd JOIN utilisateur s ON s.id=dd.idSignataire
	WHERE dd.idContrat = ".$idModif."
	ORDER BY dd.id";
	$result =mysql_query($sql);
	 while($pres=mysql_fetch_object($result))
	  {?>
      	<br/>- <?=$pres->nomComplet.' ('.$pres->fonction.')';?>.
	  <?php	}	
	
	?>
</p>-->

<p>
	 <?php if($MiseAdispo=='Oui'){	?>La ressource <?php }else{ ?>Le contractant<?php } ?>   doit en outre observer pendant la durée du contrat, comme après son expiration,
	la discrétion la plus totale &agrave; l’égard de tout fait, information et document dont il a pris connaissance pendant
	l’exercice de ses fonctions.
</p>
<p>
	<?php if($MiseAdispo=='Oui'){	?>La ressource <?php }else{ ?>Le contractant<?php } ?>  s’engage &agrave; respecter le secret professionnel. Il s’engage &agrave; considérer toutes les informations, 
	documents et supports comme propriété de ATH et de les restituer &agrave; la fin de sa mission.
</p>
<nobreak>
<h5>ARTICLE 3 : DUREE DES PRESTATIONS  </h5>
<p>
La mission confiée 
	<?php if($MiseAdispo=='Oui'){	?>&agrave; la ressource <?php }else{ ?>au contractant<?php } ?>
	 s’étale sur une période de <?=$duree?> mois <?=($jrs>0)?' et '.$jrs.' jours':''?>:<br>
	Du <?=$debut_contrat?> au <?=$fin_contrat?>                         
</p>
</nobreak>
<p>
Les modalités pratiques d’intervention <?php if($MiseAdispo=='Oui'){	?>de la ressource <?php }else{ ?>du contractant<?php } ?>  feront l’objet d’un retro planning commun entre les deux parties  (Annexe B).
</p>
<p> 
Ce contrat n'est pas renouvelable par tacite reconduction.
</p> 
<p>
<?php if($MiseAdispo=='Oui'){	?>La ressource <?php }else{ ?>Le contractant<?php } ?>  ne pourra en aucun cas réclamer une quelconque indemnisation &agrave; ATH au terme de l'expiration du contrat.
</p>
<p>
Toute prolongation de ce contrat fera l’objet d’un nouveau contrat entre les deux parties.
</p>
<nobreak>
<h5>ARTICLE 4 : LIEU DES PRESTATIONS </h5>
<p>
Les prestations &agrave; exécuter auront lieu au siège de ATH &agrave; l’adresse suivante : 
	5 rue Cadi Mehdi Moreno, La Pinède, Souissi – Rabat, au Royal Golf Dar Es Salam et tout autre endroit jugé nécessaire par ATH.
</p>
</nobreak>
<nobreak>	
<h5>ARTICLE 5 : OBLIGATIONS ET RESPONSABILITES DES INTERVENANTS</h5>
<h5 class="normal">5.1 Obligations <?php if($MiseAdispo=='Oui'){	?>de la ressource <?php }else{ ?>du contractant<?php } ?></h5>
<p>
<strong><?php if($MiseAdispo=='Oui'){	?>La ressource <?php }else{ ?>Le contractant<?php } ?> </strong> assumera une obligation générale d’information et de conseil concernant le contenu et les 
	modalités d’exécution des prestations convenues.
</p>
</nobreak>
<p>
<strong><?php if($MiseAdispo=='Oui'){	?>La ressource <?php }else{ ?>Le contractant<?php } ?> </strong> assurera la maîtrise complète des missions qui lui seront confiées en application des 
	présentes et des accords, comme  cela est précisé en préambule du présent contrat.
</p>
<p>
<strong><?php if($MiseAdispo=='Oui'){	?>La ressource <?php }else{ ?>Le contractant<?php } ?> </strong> s’engage &agrave; respecter scrupuleusement les différents processus administratifs mis 
	en place par ATH et &agrave; ne les transgresser sous aucune condition.
</p>
<p>
Toute dérogation devra avoir l’aval écrit de ATH représentée par la Direction Exécutive.
</p>
<p>
<strong><?php if($MiseAdispo=='Oui'){	?>La ressource <?php }else{ ?>Le contractant<?php } ?> </strong> assurera une collaboration pleine et entière avec le cabinet de conseil et d’audit GQC qui a été mandaté par ATH pour la mise en place du système qualité y compris le manuel de procédures. 
</p>
<h5 class="normal">5.2 Responsabilité <?php if($MiseAdispo=='Oui'){	?>de la ressource <?php }else{ ?>du contractant<?php } ?></h5>
<p>
<?php if($MiseAdispo=='Oui'){	?>La ressource <?php }else{ ?>Le contractant<?php } ?>  répond des faits et fautes de ses préposés, ayant entraîné un préjudice quelconque &agrave; ATH et aux 
	personnels et partenaires de celui-ci.
</p>
<p>
<?php if($MiseAdispo=='Oui'){	?>La ressource <?php }else{ ?>Le contractant<?php } ?>  supportera seul l’assurance et les conséquences pécuniaires des accidents corporels survenant au 
	cours ou &agrave; l’occasion de l’exécution de sa mission.
</p>
<p>
<?php if($MiseAdispo=='Oui'){	?>La ressource <?php }else{ ?>Le contractant<?php } ?>  s’engage, en conséquence, &agrave; garantir ATH contre tout recours qui pourrait être exercé contre lui,
	en tant que tiers responsable de l’accident, par la victime ou ses ayants droits et par la caisse de sécurité sociale.
</p>
<h5 class="normal">
5.3 Interlocuteurs <?php if($MiseAdispo=='Oui'){	?>de la ressource <?php }else{ ?>du contractant<?php } ?>
</h5>
<p>
	Les principaux interlocuteurs <?php if($MiseAdispo=='Oui'){	?>de la ressource <?php }else{ ?>du contractant<?php } ?> sont :
</p>
<ul id="simple">
	<?php
	$sql="select dd.*,s.nom nomComplet,s.fonction
	FROM contratinterlocuteur dd JOIN utilisateur s ON s.id=dd.idSignataire
	WHERE dd.idContrat = ".$idModif."
	ORDER BY dd.id";
	$result =mysql_query($sql);
	 while($pres=mysql_fetch_object($result))
	  {?>
      	<li><?=$pres->nomComplet;?>, <?=$pres->fonction;?> de ATH</li>
	  <?php	}	
	?>
	</ul>
<nobreak>
<h5>ARTICLE 6 : OBLIGATIONS DE ATH</h5>
<p>
ATH s’engage &agrave; fournir <?php if($MiseAdispo=='Oui'){	?>&agrave; la ressource <?php }else{ ?>au contractant<?php } ?> les informations nécessaires &agrave; l’exécution de sa mission.
	Elle s’oblige &agrave; collaborer activement et étroitement avec <?php if($MiseAdispo=='Oui'){	?> la ressource <?php }else{ ?>le contractant<?php } ?>.
</p> 
</nobreak>
<nobreak>
<h5>ARTICLE 7: LIVRABLES DE LA MISSION</h5>
<p>
<strong><?php if($MiseAdispo=='Oui'){	?>La ressource <?php }else{ ?>Le contractant<?php } ?> </strong> fournira &agrave; ATH :
	<br/>
	- Durant sa mission, un état hebdomadaire d’avancement des travaux conformément au rétroplanning établi par ses soins et attirer l’attention sur les retards éventuels.<br/>
- ⁠A l’issue de l’édition, un rapport final sur tous les aspects liés  &agrave;  sa  mission.
</p>
	</nobreak>
<nobreak>
<h5>ARTICLE 8 : PRIX DES PRESTATIONS, DEBOURS ET MODALITES DE PAIEMENT</h5>
<h5 class="normal">8.1 Prix des prestations</h5>
<p>
	<?php
	if($devise!='Dhs' && $devise!=''){
	?>
	En rémunération de ses prestations, <?php if($MiseAdispo=='Oui'){	?>La ressource <?php }else{ ?>Le contractant<?php } ?>  recevra des honoraires forfaitaires pour un montant de
	<?=number_format($montantNet,2,',',' ').' '.$devise;?>  
	(<?=chifre_en_lettre(number_format($montantNet,2,'.',''),$devise)?>) nets, 
	soit un montant brut de <?=number_format($montantBrut,2,',',' ').' '.$devise?> 
	(<?=chifre_en_lettre(number_format($montantBrut,2,'.',''),$devise)?>) après une retenue &agrave; la source de 10 % non libératoire au titre de l'impôt sur le revenu, conformément au Code Général des Impôts. 
	<?php
	}else{
	?>
	En rémunération de ses prestations, <?php if($MiseAdispo=='Oui'){	?>La ressource <?php }else{ ?>Le contractant<?php } ?>  recevra des honoraires forfaitaires pour 
	un montant de 
	<?php
	if($typeCont=='Autoentrepreneur'){
		?>
	<?=number_format($montantBrut,2,',',' ')?> dirhams (<?=chifre_en_lettre(number_format($montantBrut,2,'.',''),'dirhams')?> TTC).
	<?php
	}else{
	?>
	<?=number_format($montantBrut,2,',',' ')?>  dirhams hors TVA (<?=chifre_en_lettre(number_format($montantBrut,2,'.',''),'dirhams')?> HT, soit <?=number_format($montantNet,2,',',' ')?>
	TTC (<?=chifre_en_lettre(number_format($montantNet,2,'.',''),'dirhams')?> TTC).
	<?php
	}
	}?>
	
</p>
	</nobreak>
<p>
Ces honoraires n’incluent pas les défraiements et les débours liés &agrave; la mission qui seront remboursés 
	sur présentation de justificatifs et ce, sur la base des barèmes en vigueur &agrave; <strong>ATH</strong>. 
	Les défraiements et les débours devront être clairement spécifiés au niveau de l’ordre de mission.
</p>
<p>
ATH mettra &agrave; la disposition <?php if($MiseAdispo=='Oui'){	?>de la ressource <?php }else{ ?>du contractant<?php } ?> un ou des téléphone(s) portable(s) (Flotte ATH) qu’il devra utiliser exclusivement pour les besoins des activités liées &agrave; l’organisation del la <?=$edition;?> <sup>ème</sup> édition  "<?=$event1?>" <?php if($event2!=''){?>et la <?=$edition_clm;?><sup>ème</sup> édition  "<?=$event2?>" <?php }?>.
</p>
<p>
Les coordonnées bancaires du contractant sont les suivantes :
</p>
<p>
•	Banque : <?=$agence;?><br>
•	Domiciliation : <?=$domiciliation;?><br>
•	Titulaire: <?=$prestataire;?><br>
•	RIB : <?=$rib;?> <br>  
</p>
<h5 class="normal">8.2 Modalités de paiement</h5>
<p>Le règlement des honoraires se fera, sur présentation d’une facture, selon le calendrier suivant :</p>

	<ul id="simple">
	<?php
	$sql="select dd.*
	FROM contratecheancier dd 
	WHERE dd.idContrat = ".$idModif."
	ORDER BY dd.id";
	$result =mysql_query($sql);
	 while($pres=mysql_fetch_object($result))
	  {?>
      	<li><?= htmlentities($pres->designation);?></li>
	  <?php	}	
	?>
	</ul>
<h5 class="normal">8.3 Délai de paiement : </h5>
<p>
Le paiement des factures dues s'effectuera dans un délai raisonnable sans dépasser les cent vingt (120) jours suivant le dépôt de la facture en trois exemplaires, la facture devant être émise au plus tard la fin du mois de la prestation, tel que détaillé dans les conditions de délai de paiement, en annexe de ce dernier. 
</p>
<h5 class="normal">8.4 Fiscalité : </h5>
<p>Si le contractant ne réside pas au Maroc et qu’il existe une convention de non double imposition entre le Maroc et le pays du contractant, il lui sera appliqué une retenue &agrave; la source en fonction des dispositions de ladite convention fiscale avec le pays de résidence ou du CGI marocain.
</p>
<p>
Si le contractant ne réside pas au Maroc et qu’il n’existe pas une convention de non double imposition entre le Maroc et le pays du contractant, il lui sera appliqué une retenue &agrave; la source de 10% conformément au CGI marocain.
</p>
<p>
Dans le cas d’une prestation de service taxable, si le contractant est une personne physique marocaine assujettie &agrave; la TVA, il fera l’objet d’une retenue &agrave; la source de 10% du montant Hors TVA ainsi que d’une retenue &agrave; la source de la TVA de 100% si le contractant ne fournit pas une attestation de régularité fiscale vierge de toute infraction ou &agrave; défaut d’une retenue &agrave; la source de la TVA de 75%.
</p>
<p>
Si le contractant est assujettie au régime autoentrepreneur ou CPU, une retenue &agrave; la source de 30% sera retenue sur sa facturation, une fois cette dernière dépassera la valeur de 80 000.00 Dhs HT annuellement. 

</p>
<nobreak>
<h5>ARTICLE 9 : AVENANTS AU CONTRAT  </h5>

<p>
Les parties conviennent expressément que tout changement, engagement nouveau ou modification, 
	ne pourra intervenir que par un avenant écrit, accepté par les deux parties et annexé au présent contrat. 
</p>
</nobreak>
<nobreak>
<h5>ARTICLE 10 : RESILIATION   </h5>
<p>
Le présent contrat pourra être résilié &agrave; tout moment par l’une ou l’autre des parties par lettre recommandée avec avis de réception adressée &agrave; l’autre partie, en cas de non-respect par l’autre partie de ses obligations découlant du présent contrat 
</p>
</nobreak>
<nobreak>
<h5>ARTICLE 11 : CONFIDENTIALITE</h5>

<p>
<strong><?php if($MiseAdispo=='Oui'){	?>La ressource <?php }else{ ?>Le contractant<?php } ?> </strong> s’engage &agrave; conserver secrètes et &agrave; ne communiquer &agrave; aucun tiers, sous quelle que forme que ce soit, 
	toutes les informations, de quelque nature que ce soit et quel qu’en soit le support dont elle pourrait avoir 
	connaissance au cours de l’exécution du contrat, sauf pour les besoins de l’exécution du contrat.
</p>
	</nobreak>
<p>
D’une manière générale, <strong><?php if($MiseAdispo=='Oui'){	?>La ressource <?php }else{ ?>Le contractant<?php } ?> </strong> est tenu &agrave; l’obligation de confidentialité. Cette obligation demeure valable après 
	l’expiration du présent contrat.
</p>
<nobreak>
<h5>
ARTICLE 12 : PROTECTION DES DONNEES A CARACTERE PERSONNEL
</h5>
<p>
Chacune des Parties garantit l'autre Partie du respect des obligations légales et réglementaires lui incombant au titre 
	de la protection des données &agrave; caractère personnel, prévues par la loi marocaine n°09-08 relative &agrave; la protection des 
	personnes physiques &agrave; l'égard du traitement des données &agrave; caractère personnel du 18 février 2009.
</p>
	</nobreak>
<p>
A ce titre, les informations ayant un caractère personnel et recueillies font l’objet d’un traitement informatique 
	destiné &agrave; permettre la bonne exécution de ce contrat et la gestion de ses différentes étapes. 
</p>
<p>
De manière générale, chacune des Parties s’engage &agrave; ne pas utiliser, céder ou mettre &agrave; disposition des tiers, 
	pour quelque cause que ce soit, les données &agrave; caractère personnel mises &agrave; sa disposition." 

</p>
<nobreak>
<h5>ARTICLE 13 : EVENEMENTS EXCEPTIONNELS </h5>
<p>
Si, indépendamment du fait ou de la volonté des Parties, des événements (bouleversement des conditions économiques, 
	modifications substantielles résultant d’un changement de réglementation spécifique, contraintes techniques nouvelles …) 
	imprévisibles au moment de la conclusion du Contrat, ont pour conséquence d’affecter gravement et durablement le bon 
	déroulement de la manifestation, les Parties s’engagent &agrave; faire leurs meilleurs efforts pour parvenir dans un délai
	de 5 (cinq) jours &agrave; compter de la survenance de l’évènement en question (relevée par la partie la plus diligente 
	par notification écrite &agrave; l’autre partie) &agrave; un accord sur les mesures transitoires permettant de rétablir la situation 
	par des engagements équilibrés des deux parties et ce, par application des principes de droit commun. 
</p>
	</nobreak>
<p>
Dans l’Hypothèse où, au terme de ladite période de dix (10) jours &agrave; compter de la notification visée au paragraphe précédent, 
	la situation ne pourrait être rétablie, le contrat pourra être résilié par notification écrite de l’une des Parties &agrave; 
	l’autre en application des stipulations des présentes. 
</p>

<p>
Dans le cas d’application du présent article, tous honoraires correspondant &agrave; des prestations déj&agrave; effectuées ou 
	remboursement de frais déj&agrave; engagés et ainsi dus au contractant subsisteront et seront alors exigibles immédiatement 
	par cette dernière.
</p>
<nobreak>
<h5>ARTICLE 14 : ASSURANCE RC ET AT</h5>
<p>
Pendant la durée du présent contrat, <?php if($MiseAdispo=='Oui'){	?>La ressource <?php }else{ ?>Le contractant<?php } ?>  s’engage &agrave; souscrire toutes assurances nécessaires &agrave; la couverture de ses 
	activités et des dommages qui pourraient résulter de la mise en Œuvre de sa responsabilité civile &agrave; l’occasion de la mission 
	décrite au présent contrat et &agrave; remettre &agrave; ATH les attestations d’assurances dès la signature de son contrat.
</p>
	</nobreak>
<p>
<?php if($MiseAdispo=='Oui'){	?>La ressource <?php }else{ ?>Le contractant<?php } ?>  s'engage également &agrave; appliquer cette même démarche &agrave; l’ensemble des prestataires auxquels il fera appel durant sa
	collaboration avec ATH.
</p>
<nobreak>
<h5>ARTICLE 15 : FORCE MAJEURE </h5>

<p>
Aucune Partie ne pourra être tenue pour responsable, ou considérée en violation des présentes, lorsque le retard dans 
	l’exécution ou l’inexécution d’une obligation quelconque résultant des présentes aura été causée par un cas de force majeure. 
</p>
	</nobreak>
<p>
La force majeure sera constituée de tout événement extérieur, imprévisible, irrésistible ou de toute circonstance ou état de 
	fait indépendant de la volonté et hors du contrôle raisonnable de la partie concernée et notamment, des inondations ou 
	toutes autres conditions climatiques hostiles, des émeutes, troubles ou désordres sauf s’ils sont uniquement attribuables 
	aux employés du contractant. 
</p>
<p>
Si <?php if($MiseAdispo=='Oui'){	?>La ressource <?php }else{ ?>Le contractant<?php } ?>  invoque un cas de force majeure pour justifier l’inexécution totale ou partielle de l’une de ses obligations 
	aux termes des présentes, elle doit le notifier, par écrit, &agrave; ATH au plus tard dans les soixante-douze (72) heures 
	ouvrables de sa survenance, en fournissant toutes informations utiles s’y rapportant. 
</p>
<p>
En toutes hypothèses, <?php if($MiseAdispo=='Oui'){	?>La ressource <?php }else{ ?>Le contractant<?php } ?>  doit prendre toutes dispositions utiles afin d’assurer dans les plus brefs délais 
	la reprise normale de l’exécution des obligations affectées par le cas de force majeure. 
</p>
<p>
Si le retard ou l’impossibilité d’exécuter l’obligation concernée résultant de la survenance du cas de force majeure 
	considérée dépasse sept (7) jours ouvrables, le contrat sera résilié par ATH par simple notification écrite au contractant.
</p>
<p>
Dans le cas d’application du présent article, tous honoraires correspondant &agrave; des prestations déj&agrave; effectuées ou remboursement de frais déj&agrave; engagés et ainsi dus au contractant subsisteront et seront alors exigibles immédiatement par cette dernière.
</p>

<nobreak>
<h5>ARTICLE 16 : CLAUSE ATTRIBUTIVE DE JURIDICTION </h5>

<p>
	Le présent contrat est conclu conformément au droit en vigueur. 
</p>
<p>
Les parties s’engagent &agrave; résoudre &agrave; l’amiable tous les litiges auxquels le présent contrat pourrait donner lieu, 
	notamment au sujet de son interprétation et de son exécution. 
</p>
<p>
	A défaut d’accord amiable, les litiges seront soumis &agrave; la compétence des juridictions de Rabat. 
</p>

<p>Fait en double exemplaire &agrave; Rabat, le <?=$fait_le?>
</p>

<br>
<table style="width:100%;margin-top:7px;" id="donnees" cellspacing="0">
<tr>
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
			
				$signature1='<br><img src="'.URL_APP.'data/signatures/'.$sign_img1.'" style="height:100px">';
				}
            ?>
        <td style="width: 50%" class="tdSignature">
           Pour l’Association du Trophée Hassan II<br><br>
            Mohamed IRAQI<br>
			Directeur Exécutif de ATH<br>
            <?=$signature1?>
        </td>
        <td style="width: 50%" class="tdSignature">
			Le contactant
			<br>
			<br>
			<?=$prestataire;?><br>
			
			<?=$representant;?>
        </td>
    </tr>
        
    </table>
	
</nobreak>