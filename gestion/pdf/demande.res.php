<?php
$Ulogo='../../images/logof.png';
$Ufoot='../../images/foot.png';
if(isset($idModif)){
	$query_modif=mysql_query("SELECT u.*,e.debut,e.fin
								FROM demandevisa u LEFT JOIN edition e ON e.edition=u.edition
								WHERE u.id=".$idModif);
	if($user=mysql_fetch_object($query_modif)){
		$date=($user->date);
		$Ua_qui=($user->a_qui);
		$civilite=($user->civilite);
		$nom=($user->nom);
		$prenom=($user->prenom);
		$passeport=($user->passeport);
		$residence=str_replace('à','&agrave;',$user->residence);
		$nationalite=($user->nationalite);
		$fonction=($user->fonction);
		$edition=($user->edition);
		$type_demande=($user->type_demande);
		$signer=($user->signer);
		$dateSigner=DateFormatingN($user->dateSigner);
		$date_du=($user->debut);
		$date_au=($user->fin);
	}
}
?>

<style type="text/css">
    <?php
    if($type_demande=='demande de visa'){
        ?>
p{
	line-height: 25px;
    text-align: justify;
        font-size: 15px;
    
}
    <?php
    }else{
        ?>
    
p{
	line-height: 23px;
    text-align: justify;
    font-size: 15px;
    margin-top: 2px;
    
}
    <?php
    }
    ?>
    body{
    }
</style>
<page backbottom="15mm" backtop="30mm">
<page_header>
<table style="width: 100%;padding-bottom:2px; padding:0px">
  <tr>
		<td style="text-align: center;width:50%;vertical-align:middle;font-size:12px;">
		<img src="<?=$Ulogo;?>" style="height:110px"/> 
		</td>
		<td style="text-align: right;width:50%;vertical-align:middle;font-size:12px;">
		Rabat, le <?=DateFormating($date)?>
		</td>
  </tr>
</table>
</page_header>
<page_footer>
<table style="width: 100%;font-family: Arial, serif; font-size:11px;">
	<tr>
	  <td style="text-align: center;width: 100%;vertical-align: bottom;color:#5F023E">
				  
				  <strong>Association Trophée Hassan ii </strong><br>
          T&eacute;l: +212 (0) 537 755 636 - E-mail : contact@ath.ma - La Pinède Souissi, Rabat-Maroc  www.hassan2golftrophy.com
	  </td>
	</tr>
  </table>
</page_footer>
<?php
    if($type_demande=='demande de visa'){
        ?>
        <p style="text-align: right;font-weight: bold"><?=$Ua_qui?>  du Royaume du Maroc <?=$residence?></p>
    <?php
    if($signer=='Non'){
    ?>
    <p></p>
    
<?php }   }else{
    ?>
<p style="text-align: right;font-weight: bold">Monsieur le Directeur des Affaires Consulaires et Sociales</p>
<p style="text-align: right;font-weight: bold">Ministère des Affaires Etrangères et de la Coopération</p>
  <?php    }
    ?>  
<p style="text-decoration: underline;"><strong>Objet :</strong> Demande de visa dans le cadre d’une invitation professionnelle</p>	
 <?php
    if($type_demande!='demande de visa'){
        ?>
<p>Monsieur le Directeur,</p>
    <?php
    }else{
    if($signer=='Non'){
    ?>
    <p></p>
    
<?php } 
        
         }?>
    
<p>L'Association Trophée Hassan ii, présidée par Son Altesse Royale le Prince Moulay Rachid, organise la <?=$edition?><sup>ème</sup>  édition 
	du Trophée Hassan II du <?=DateFormating($date_du)?> au <?=DateFormating($date_au)?>.
</p>
<p>
    Dans le cadre de sa programmation, l'Association souhaite inviter <?=$civilite.' '.$nom.' '.$prenom?>, 
	de nationalité  <?=$nationalite?>, titulaire du passeport N° <?=$passeport?> en sa qualité de "<?=$fonction?>" 
	afin de participer au Trophée Hassan II.
    </p>
    
    <p>Les frais de séjour de <?=$civilite.' '.$nom.' '.$prenom?> seront pris en charge par l'Association Trophée Hassan II.</p>
    <?php
    if($type_demande=='demande de visa'){
        ?>
    <p>
    A cet égard, je vous saurais gré de bien vouloir donner vos instructions aux 
		départements concernés pour faciliter l’octroi d’un visa d’entrée &agrave; <?=$civilite.' '.$nom.' '.$prenom?> 
		pour assister au Trophée Hassan II pour la période du [Date début] au [Date fin].

    </p>
<p>
Je vous prie d’agréer,<?=$Ua_qui;?> , l’expression de ma haute considération.
</p>
    <?php
    if($signer=='Non'){
    ?>
    <p></p>
    
<?php } 
    }else{
        ?>
    
    <p>
    En raison des nombreux déplacements professionnels que doit honorer <?=$civilite.' '.$nom.' '.$prenom?>, 
		il ne bénéficiera pas du délai nécessaire &agrave; l’obtention de son visa &agrave; 
		l’Ambassade du Royaume du Maroc <?=($residence) ?>. A cet égard, 
		je vous saurais gré de bien vouloir faciliter l’octroi d’un visa d’entrée au Maroc lors de son arrivée sur le territoire marocain 
		pour assister au Trophée Hassan II pour la période du [Date début] au [Date fin].
    </p>
<p>
    Je vous prie d’agréer, Monsieur le Directeur, l’expression de ma haute considération.
</p>
    <?php
    }
    ?>
<p style="text-align: right;width: 100%">
<strong>Nom Prénom</strong>
    <br>
    
Secrétaire Générale
    
   <?php if($signer=='Oui'){?>
				<br><img src="<?=URL_APP?>data/signatures/sg.png" style="width:150px;height:auto">
    <?php
}
        ?>  
</p>
  <?php
    if($signer=='Non'){
    ?>
    <p></p>
    
<?php } ?>

<p style="text-align: left">
Copie &agrave; <strong><?=$nom.' '.$prenom?></strong>
    
</p>
    
</page> 