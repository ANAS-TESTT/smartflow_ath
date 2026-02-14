<style>
	
</style>
<?php
ob_start();
session_start();
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//=========================
extract($_GET);
//$Umoyen='vehicule de service';
$Upole=0;
if(isset($idModif)){
	
	$query_modif=mysql_query("SELECT u.*,p.idDepartement
								FROM ordre_mission u
								LEFT JOIN utilisateur p ON u.idCreate=p.id
								WHERE u.id=".$idModif);
	if($user=mysql_fetch_object($query_modif)){
		$Urefda=($user->om);
		$Udemandeur=($user->demandeur);
		$Ucollacorateur = ($user->collaborateur);
		$UfonctionCollaborateur = ($user->fonctionCollaborateur);
		$UtypeOrdre=($user->type);
		$Udestination=($user->destination);
		$Udevise=($user->devise);
		$Umontant1=($user->montant1);
		$Ulibelle1=($user->libelle1);
		$Umontant2=($user->montant2);
		$Ulibelle2=($user->libelle2);
		$Umontant3=($user->montant3);
		$Ulibelle3=($user->libelle3);
		$Ufonction=($user->fonction);
		$Upole=($user->pole);
		$Upays=($user->pays);
		$Uville=($user->ville);
		$Uville_depart=($user->ville_depart);
		$Ulieu=($user->lieu);
		$UdateDu=($user->date_du);
		$UdateAu=($user->date_au);
		$Uobjet=($user->objet);
		$Uduree=($user->duree);
		$UdotationJ=($user->dotation_journ);
		$Uhebergement=($user->hebergement);
		$UdotationT=($user->dotation_total);
		$Umoyen=($user->moyen_transport);
		$UdateVehD=($user->date_veh_du);
		$UdateVehA=($user->date_veh_au);
		$Upersonnes=($user->presonnes_transp);
		$UvehDem=($user->veh_demande);
		$UvehAcc=($user->veh_accorde);
		$idCreate=($user->idCreate);
		$statut=($user->statut);
		$UobservationRa=($user->observation_ra);
		$UobservationDe=($user->observation_de);
		$personnes=explode(',',$Upersonnes);
		$UmarqueV = $user->marqueV;
		$UpuissanceFiscale = $user->puissanceFiscale;
		$Uhotel = $user->montantHotel;
		$Upec = $user->pec;
		$Upetit_dej = $user->petit_dej;
		$UcategorieP = $user->idCategorieP;
		$Uzone = $user->idZone;
		$UidDepartement = $user->idDepartement;
		$UpersonnesAutres = ($user->personnesAutres);
		$nbrPdej = ($user->nbrPdej);
		$nbrDej = ($user->nbrDej);
		$nbrDinner = ($user->nbrDinner);
		
	}
}else{
	$statut='Brouillon';
}

$validerRp=0;
$validerRa=0;
$devalider=0;
$renvoyer=0;
$validerDe=0;
$envoiDemande=0;

if($statut=='Brouillon' && (( $_SESSION['util_gda_idUser']==$idCreate || $_SESSION['util_gda_supp']==1 ))){
	$envoiDemande=1;
	$enregistrer='oui';
}
if($statut=='Encours' && ( ($_SESSION['util_gda_idDept']==$UidDepartement  && $_SESSION['util_gda_resp']==1) || $_SESSION['util_gda_supp']==1 )){
	
	$validerRp=1;
	$enregistrer='oui';
}

if(($statut=='Valide RP' ) &&    ( $_SESSION['util_gda_respAdministratif']==1   ||  $_SESSION['util_gda_supp']==1 )){
	$validerRa=1;
}

if((($statut=='Valide RP' || $statut=='Encours' || $statut=='Valide RA') && ($_SESSION['util_gda_respAdministratif']==1 || $_SESSION['util_gda_supp']==1))
	|| (($statut=='Valide RP' || $statut=='Encours') && (($_SESSION['util_gda_idDept']==$UidDepartement  && $_SESSION['util_gda_resp']==1) ||$_SESSION['util_gda_supp']==1 )))
   {
	
	$devalider=1;
}

if($statut=='Retourne' && ( $_SESSION['util_gda_idUser']==$idCreate || $_SESSION['util_gda_supp']==1 )){
	$renvoyer=1;
	$enregistrer='oui';
}

if($statut=='Valide RA' && ( $_SESSION['util_gda_signataire']=='de' )){
	$validerDe=1;
}
if(isset($idModif)){
	if(($statut=='Brouillon' || $statut=='Retourne') && ( $_SESSION['util_gda_idUser']==$idCreate || $_SESSION['util_gda_supp']==1 ))$enregistrer='oui';
	else $enregistrer='non';
}else{
	$enregistrer='oui';
}

$readOnly='';
$readOnlyVa='';
$readOnlyVd='';
$disabled='';

 
if($enregistrer=='non'){
	$readOnly='readOnly';
	$disabledVa='disabled';
	$disabledVd='disabled';
	$disabled='disabled';
}
if($statut=='Valide RP' || $statut=='Renvoyer'){
	$disabledVa='';
}else{
	$disabledVa='disabled';
}

if($idCreate!=$_SESSION['util_gda_idUser'] && isset($idModif) && $_SESSION['util_gda_respAdministratif']==0){
	$readOnly='readOnly';
	$disabled='disabled';
}
$readOnlyRa="readOnly";
$readOnlyDe="readOnly";
if($_SESSION['util_gda_signataire']=='de') $readOnlyDe="";
if($_SESSION['util_gda_respAdministratif']==1)$readOnlyRa="";

if($_SESSION['util_gda_droit_devalider']==1 && $statut=='Valide DE'){
	$devalider_de=1;
}else $devalider_de=0;
?>
<form name="formulaire" id="formulaire" method="post">
      <table width="100%">
            
          <tr>
            <th style="width: 14%;text-decoration: underline;" scope="row"  >Référence :</th>
            <td  style="width: 20%; color: #840A2C;font-weight: bold" id="Ureference">
			  <?=$Urefda;?>
		    </td>
			<td colspan="2" style="width: 33%"></td>  
			<td colspan="2" style="width: 33%" id="lesbtns">
				<?php if($envoiDemande==1){ ?>
					<div id="Envoyer" class="button adroite">
						<input type="image" src="<?=URL_APP?>images/accrv.png"  tabindex="0"  align="absmiddle" style="margin-right:5px;height:18px" form="formulaire_v"> Envoyer
					</div> 
				<?php } 
				if($validerRp==1){ ?>
					<div id="validRp" class="button adroite">
						<input type="image" src="<?=URL_APP?>images/valide.png"  tabindex="0"  align="absmiddle" style="margin-right:5px" form="formulaire_v"> Valider RP
					</div> 
				<?php }
				if($validerRa==1){ ?>
					<div id="validRa" class="button adroite">
						<input type="image" src="<?=URL_APP?>images/valide.png"  tabindex="0"  align="absmiddle" style="margin-right:5px" form="formulaire_v"> Valider RA
					</div> 
				<?php }
				if($validerDe==1){ ?>
					<div id="validDe" class="button adroite">
						<input type="image" src="<?=URL_APP?>images/valide.png"  tabindex="0"  align="absmiddle" style="margin-right:5px" form="formulaire_v"> Valider DE
					</div> 
				<?php }
				if($devalider==1){ ?>
					<div id="Devalider" class="button adroite">
						<input type="image" src="<?=URL_APP?>images/maj.gif"  tabindex="0"  align="absmiddle" style="margin-right:5px" form="formulaire_v"> Dévalider
					</div>
				<?php } 
				if($renvoyer==1){ ?>
					<div id="renvoye" class="button adroite">
						<input type="image" src="<?=URL_APP?>images/maj.gif"  tabindex="0"  align="absmiddle" style="margin-right:5px" form="formulaire_v"> Renvoyer
					</div>
				<?php } 
				if($idModif!='')
					{
					 ?>
				 <div class="button adroite"  id="Imprimer">
				<img src="<?=URL_APP;?>images/print.png" align="absmiddle" style="margin-right:5px"> Imprimer
				</div>
				 <?php
				 }
				 ?>
				<?php
				if($devalider_de==1){
				?>
					<div  class="button adroite devalider_de">
					<img src="<?=URL_APP;?>images/devalider.png" align="absmiddle" style="margin-right:5px"> Dévalider DA
					</div>
				<?php
				}
				?>
			</td>  
            </tr>
		  <tr>
		  <th colspan="6" style="text-align: center;">
			  Ordre de mission :&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			  <input type="radio" <?=$disabled?> class="duree" name="typeOrdre"  required id="Omaroc" value="Maroc" <?=($UtypeOrdre=='Maroc')?'checked':''?>  />    
    		  <label  for="Omaroc" class="label" style="padding-top: 3px;color: black;font-size: 13px;cursor: pointer;">Maroc</label>
			  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			  <?php
			  if( $_SESSION['util_gda_respAdministratif']==1 || $_SESSION['util_gda_supp']==1)
				  $disp="inline";
				else
					$disp="none";
			  ?>
			  <input type="radio" <?=$disabled?> class="duree" name="typeOrdre" id="Oetranger" style="display: <?=$disp?>;" value="Etranger" <?=($UtypeOrdre=='Etranger')?'checked':''?>  />    
    		  <label for="Oetranger" class="label" style="padding-top: 3px;color: black;display: <?=$disp?>;font-size: 13px;cursor: pointer;">Etranger</label>
		 </th>
		  </tr>
		  <tr><td colspan="6">&nbsp;</td></tr>
		  <tr>
            <th style="width: 14%" scope="row"  >Demandeur :
              <input type="hidden" name="idModif" id="idModif" value="<?=@$idModif;?>"></th>
            <td  style="width: 20%">
			<select <?=$disabled?> id="Udemandeur" name="Udemandeur" required style="width:80%">
				<option value=""></option>
				<option value="autre" <?=$Udemandeur == 0 && $Ucollacorateur != '' ? 'selected' : ''?>>(Autre)</option>
				
			 <?php
				$req_devise='select id,nom from utilisateur ';
				$sql_devise=mysql_query($req_devise);
				while($rs=mysql_fetch_object($sql_devise)){
					if( $Udemandeur == $rs->id)$sel='selected';
					else $sel='';
					echo '<option value= "'.$rs->id.'" '.$sel.' > '.$rs->nom.' </option>';
				}
			  ?>
				</select>	
		    </td>
            <th  style="width: 13%" scope="row">Fonction :</th>
            <td  style="width: 20%">	
			  <select <?=$disabled?>  id="Ufonction" name="Ufonction"  style="width:80%">
				<option value=""></option>
				  <?php
					$req_devise='select fonction from utilisateur';
					$sql_devise=mysql_query($req_devise);

					while($rs=mysql_fetch_object($sql_devise)){
						if( $Ufonction == $rs->fonction)$sel='selected';
						else $sel='';
						echo '<option value= "'.$rs->fonction.'" '.$sel.' > '.$rs->fonction.' </option>';
					}
				  ?>
			  	</select>
			 </td>
            <th scope="row" style="width: 13%"  >Pole :
            <td style="width: 20%">
				<select <?=$disabled?>  id="Upole" name="Upole"  style="width:80%">
				<option value=""></option>	
				 <?php
					$req_devise='select id,designation from departement';
					$sql_devise=mysql_query($req_devise);
					while($rs=mysql_fetch_object($sql_devise)){
						if( $Upole == $rs->id)$sel='selected';
						else $sel='';
						echo '<option value= "'.$rs->id.'" '.$sel.'  > '.$rs->designation.' </option>';
					}
				  ?>
			</select>
				
			</td>
		    </tr>
		  <tr id="autre" style="display: none">
			  <th style="width: 14%">Collaborateur :</th>
		  	<td style="width: 20%">
				<input <?=$readOnly?> type="text" id="Ucollaborateur" style="width:80%" value="<?=$Ucollacorateur?>"/>
			</td>
			  <th style="width: 13%">Fonction:</th>
		  <td style="width: 20%">
			  <input type="text" <?=$readOnly?> id="UfonctionCollaborateur" style="width:80%" value="<?=$UfonctionCollaborateur?>" />
			</td>
			  <th style="width: 13%"> <span class="etranger" style="display: none;">Categorie: </span></th>
		  <td style="width: 20%">
			  <select id="UcategorieP" style="width: 80%; display: none" class="etranger">
				  <option value="">&nbsp;</option>
				  <?php 
				  	$rs_cat = mysql_query("SELECT id,designation FROM categorie_personnel");
					while($cat = mysql_fetch_object($rs_cat)){
						$sel = $UcategorieP == $cat->id ? 'selected' : '';
				  ?>
				  	<option <?=$sel?> value="<?=$cat->id?>"><?=$cat->designation?></option>
				  <?php } ?>
			  </select>
			</td>
			  
		  </tr>
			<tr>
		  <th  colspan="2" style="width: 34%;text-decoration: underline;">Durée de la mission :</th>
		   <th style="width: 13%">Ville départ :</th>
		   <td style="width: 20%"><input <?=$readOnly?> required name="Uville_depart" type="text" id="Uville_depart" value="<?=$Uville_depart;?>" style="width:80%"></td>
		   <td style="width: 13%"></td>
		   <td style="width: 20%"></td>	  
	      </tr>
		  <tr>
		  <th style="width: 14%" >Date du :</th>
		  <td style="width: 20%">
		    <input <?=$readOnly?> required name="UdateDu" class="duree" type="date" id="UdateDu" value="<?=$UdateDu;?>" style="width:80%">
		  </td>	 
		  <th style="width: 13%">Date au :</th>
		  <td style="width: 20%">
		    <input <?=$readOnly?> required name="UdateAu" class="duree" type="date" id="UdateAu" value="<?=$UdateAu;?>" style="width:80%">
		  </td>
		  <th style="width: 13%">Durée :</th>
		  <td   style="width: 20%">
			<input readonly name="Uduree" required type="number" id="Uduree" value="<?=$Uduree;?>" style="width:80%"> 
		  </td>  
		  </tr>		  
		    <tr>
				<th scope="row" style="width: 14%"  ><span class="etranger" style="display: none">Pays :</span><span class="maroc">Destination :</span>
				<td style="width: 20%">
					<input <?=$readOnly?> class="etranger"   name="Upays" type="text" id="Upays" value="<?=$Upays;?>" style="display: none;width:80%">
					<input <?=$readOnly?> class="maroc" name="Udestination" type="text" id="Udestination" value="<?=$Udestination;?>" style="width:80%">
				</td>
				<th scope="row" style="width: 13%"  >Ville Destination:
				<td style="width: 20%">
					<input <?=$readOnly?> required name="Uville" type="text" id="Uville" value="<?=$Uville;?>" style="width:80%">
				</td>
            <th scope="row" style="width: 13%"   >Objet :</th>
          <td  style="width: 20%"  >
		  <textarea <?=$readOnly?> name="Uobjet" id="Uobjet" required class="inputw" style="height: 55px;width:98%;"><?=$Uobjet;?></textarea>
		  </td>
            </tr>
		  <tr>
					<th scope="row" style="width: 14%"  >Moyen de transport :
				<td style="width: 20%">
					 <select  <?=$disabled?> id="Umoyen" name="Umoyen" required style="width:80%">
						<option value=""></option>
						 
						<option <?=($Umoyen=='autocar')?'selected':''?>  value="autocar">Autocar</option>
						<option <?=($Umoyen=='avion')?'selected':''?> value="avion">Avion</option>
						<option <?=($Umoyen=='bateau')?'selected':''?> value="bateau">Bateau</option>
						<option <?=($Umoyen=='Covoiturage avec voiture de service ')?'selected':''?>  value="Covoiturage avec voiture de service ">Covoiturage avec voiture de service </option>
						<option <?=($Umoyen=='Covoiturage voiture personnel')?'selected':''?>  value="Covoiturage voiture personnel">Covoiturage voiture personnel</option>
						<option <?=($Umoyen=='Navette')?'selected':''?>  value="Navette">Navette</option>
						<option <?=($Umoyen=='Taxi')?'selected':''?>  value="Taxi">Taxi</option>
						<option <?=($Umoyen=='TGV')?'selected':''?>  value="TGV">TGV</option>
						<option <?=($Umoyen=='train')?'selected':''?>  value="train">Train</option>
						<option <?=($Umoyen=='vehicule personnel')?'selected':''?>  value="vehicule personnel">Véhicule personnel</option>
						<option <?=($Umoyen=='vehicule de service')?'selected':''?>  value="vehicule de service">Véhicule de service</option>
					</select>
				</td>
				<th scope="row" style="width: 13%"  ><span class="vehic">Vehicule demandé :</span>
				<td style="width: 20%">		
					<select <?=$disabledVd?>  class="vehic" id="UvehDem" name="UvehDem"  style="width:80%">
						<option value=""></option>
						  <?php
							$req_devise='select nom_vehicule,immatricule from vehicule';
							$sql_devise=mysql_query($req_devise);

							while($rs=mysql_fetch_object($sql_devise)){
								if( $UvehDem == $rs->immatricule)$sel='selected';
								else $sel='';
								echo '<option value= "'.$rs->immatricule.'" '.$sel.' >'.$rs->nom_vehicule.'</option>';
							}
						  ?>
					</select>
				</td>
			  <th scope="row" style="width: 13%"   ><span class="vehic">Vehicule accordé :</span></th>
            <td  style="width: 20%"  >
					<select <?=$disabledVa?> class="vehic" id="UvehAcc" name="UvehAcc"  style="width:80%">
						<option value=""></option>
						  <?php
							$req_devise='select nom_vehicule,immatricule from vehicule';
							$sql_devise=mysql_query($req_devise);

							while($rs=mysql_fetch_object($sql_devise)){
								if( $UvehAcc == $rs->immatricule)$sel='selected';
								else $sel='';
								echo '<option value= "'.$rs->immatricule.'" '.$sel.' >'.$rs->nom_vehicule.'</option>';
							}
						  ?>
					</select>
		  </td>
            </tr>
		  <tr>
		  <th  colspan="2" style="width: 34%;text-decoration: underline;"><span class="vehic">Date de mise de disposition :</span></th>
		   <td colspan="4" style="width: 66%"></td>	  
		  </tr>
		  <tr>
		  <th style="width: 14%">
			  <span class="vehic">Date du :</span> 
			  <span class="vehicP">Marque de voiture  :</span> 
			</th>
		  <td style="width: 20%">
		    <input <?=$readOnly?> class="vehic" name="UdateVehD" type="date" id="UdateVehD" value="<?=$UdateVehD;?>" style="width:80%">
		    <input <?=$readOnly?> class="vehicP" name="UmarqueV" type="text" id="UmarqueV" value="<?=$UmarqueV;?>" style="width:80%">
		  </td>	 
		  <th style="width: 13%">
			  <span class="vehic">Date au :</span>
			  <span class="vehicP">Puissance fiscale :</span>
			  </th>
		  <td style="width: 20%">
		    <input <?=$readOnly?> class="vehic" name="UdateVehA" type="date" id="UdateVehA" value="<?=$UdateVehA;?>" style="width:80%">
			<input <?=$readOnly?> class="vehicP" name="UpuissanceFiscale" type="text" id="UpuissanceFiscale" value="<?=$UpuissanceFiscale;?>" style="width:80%">

		  </td>
		  <th style="width: 13%"><span class="personnesLbl">Personnes transportées :</span></th>
		  <td style="width: 20%" id="states">
			<select <?=$disabled?> class="Upersonnes" id="Upersonnes" multiple="multiple" name="Upersonnes"  style="width:80%">
				<option value=""></option>	
			 <?php
				$req_devise='select id,nom from utilisateur';
				$sql_devise=mysql_query($req_devise);
				while($rs=mysql_fetch_object($sql_devise)){
					if(in_array($rs->id,$personnes))$sel='selected';
					else $sel='';
					echo '<option value= "'.$rs->id.'" '.$sel.' > '.$rs->nom.' </option>';
				}
			  ?>
			</select>	  
		  </td>  
		  </tr>	
		  <tr>
			   <th style="width: 13%"><span class="personnesLbl">Autre Personnes :</span></th>
		  <td colspan="5" style="width: 20%" id="states">
			<input <?=$readOnly?>  class="UpersonnesAutres" id="UpersonnesAutres" style="width:40%" value="<?=$UpersonnesAutres?>">  
			  <span style="display: none;font-size: 12px;" class="UpersonnesAutres">Mettez les noms separés par (-)</span>
		  </td> 
			
			
<!--
		   <tr>
				<th scope="row" style="width: 14%"  ><span class="etranger" style="display: none;">Hebergement :</span></th>
				<td style="width: 20%">
					<input <?=$readOnly?> class="etranger"  name="Uhebergement" type="number" id="Uhebergement" value="<?=$Uhebergement;?>" style="display: none;width:80%">
				</td>
				<th scope="row" style="width: 13%"  ><span class="etranger" style="display: none;">Dotation journalier :</span></th>
				<td style="width: 20%">
					<input <?=$readOnly?>  name="UdotationJ" class="etranger" type="number" id="UdotationJ" value="<?=$UdotationJ;?>" style="display: none;width:80%">
				</td>
				<th scope="row" style="width: 13%"   ><span class="etranger" style="display: none;">Dotation Total :</span></th>
				<td  style="width: 20%"  >
			  		<input <?=$readOnly?> class="etranger"  name="UdotationT" type="number" id="UdotationT" value="<?=$UdotationT;?>" style="display: none;width:80%">
		 		 </td>
           </tr>
		  <tr>
			  <th scope="row" style="width: 14%"  >
			  		<input <?=$readOnly?> class="etranger" placeholder="Libelle 1"  name="Ulibelle1" type="text" id="Ulibelle1" value="<?=$Ulibelle1;?>" style="display: none;width:60%">
			  </th>
				<td style="width: 20%">
					<input <?=$readOnly?> class="etranger" placeholder="Montant 1"  name="Umontant1" type="number" id="Umontant1" value="<?=$Umontant1;?>" style="display: none;width:80%">
				</td>
				<th scope="row" style="width: 14%"  >
			  		<input <?=$readOnly?> class="etranger" placeholder="Libelle 2" name="Ulibelle2" type="text" id="Ulibelle2" value="<?=$Ulibelle2;?>" style="display: none;width:60%">
			  	</th>
				<td style="width: 20%">
					<input <?=$readOnly?> class="etranger" placeholder="Montant 2"  name="Umontant2" type="number" id="Umontant2" value="<?=$Umontant2;?>" style="display: none;width:80%">
				</td>
				<th scope="row" style="width: 14%"  >
			  		<input <?=$readOnly?> class="etranger" placeholder="Libelle 3"  name="Ulibelle3" type="text" id="Ulibelle3" value="<?=$Ulibelle3;?>" style="display: none;width:60%">
			  	</th>
				<td style="width: 20%">
					<input <?=$readOnly?> class="etranger" placeholder="Montant 3"  name="Umontant3" type="number" id="Umontant3" value="<?=$Umontant3;?>" style="display: none;width:80%">
				</td>
		  </tr>
		  <tr>
				<th scope="row" style="width: 14%"  ><span class="etranger" style="display: none;">Devise :</span></th>
				<td style="width: 20%">
					<input <?=$readOnly?> class="etranger"  name="Udevise" type="text" id="Udevise" value="<?=$Udevise;?>" style="display: none;width:80%">
				</td>
			  	<td colspan="4"></td>
		  </tr>	  
-->
		  
		  <tr>
			  <th scope="row" style="width: 14%">
				  <span class="etranger" style="display: none;">Zone Geographique</span>
			  </th>
			  <td style="width: 20%">
				  <select id="Uzone" style="width: 80%; display: none" class="etranger" <?=$disabled?>>
					  <option value="">&nbsp;</option>
					  <?php 
					  	$rs_zone = mysql_query("SELECT id,designation FROM zone_geographique");
					  	while($zone = mysql_fetch_object($rs_zone)){
							$sel = $Uzone == $zone->id ? 'selected' : '';
					  ?>
						<option <?=$sel?> value="<?=$zone->id?>"><?=$zone->designation?></option>
					  <?php } ?>
				  </select>
			  </td>
			  

			  <th scope="row" colspan="2" style="width: 34%;">
				  <input type="checkbox" style="display:none; padding-top: 3px;color: black;font-size: 13px;cursor: pointer;" name="Upec" id="Upec" class="etranger" <?=$disabled?> <?=$Upec == 'Oui' ? 'checked' : ''?>/>
				  <label for="Upec" style="display:none; padding-top: 3px;color: black;font-size: 13px;cursor: pointer;" class="label etranger" >Prise en charge</label>
				  <!--<input type="checkbox" style="display:none; margin-left: 20px; padding-top: 3px;color: black;font-size: 13px;cursor: pointer;" name="Udej" id="Udej" class="pet_dej" <?=$disabled?> <?=$Upetit_dej == 'Oui' ? 'checked' : ''?> />
				  <label for="Udej" style="display:none;padding-top: 3px;color: black;font-size: 13px;cursor: pointer;" class="label pet_dej" >Petit déjeuner</label>-->
				  <span style="display:none;" class="pet_dej etranger">P.Dej :</span> <input  class="pet_dej etranger" value="<?=$nbrPdej?>" <?=$disabled?> style="width: 8%;display:none;" type="number" id="UnbrPdej"  />&nbsp;<span style="display:none;" class="pet_dej etranger">Dej :</span> <input class="pet_dej etranger" value="<?=$nbrDej?>" <?=$disabled?> style="width: 8%;display:none;" type="number" id="UnbrDej" />&nbsp;<span style="display:none;" class="pet_dej etranger">Dinner :</span> <input class="pet_dej etranger" value="<?=$nbrDinner?>" <?=$disabled?> style="width: 8%;display:none;" type="number" id="UnbrDinner" />&nbsp;<span class="pet_dej etranger" style="font-size:11px;display:none;">(Nbre)</span>
			  </th>
			  
			  <th scope="row" style="width: 14%">
				  <span class="etranger" style="display: none;">Montant hôtel</span>

			  </th>
			  <td style="width: 20%">
			  	<input class="etranger" style="display: none;width: 80%" <?=$readOnly?> value="<?=$Uhotel?>" type="number" id="Uhotel" >
				 
			  </td>
			  
		  </tr>
		  <tr>
			  <th scope="row" style="width: 14%">
					<span class="etranger" style="display: none;">Devise demandée</span>
			  </th>
			  <td style="width: 20%">
				  <select class="etranger" style="display: none;" name="Udevise" id="Udevise">
					  <option value="">&nbsp;</option>
					  <?php 
						$rs_devis = mysql_query("SELECT * FROM devise");
						 while($devis = mysql_fetch_object($rs_devis)){
							 $sel = $Udevise == $devis->D_Intitule ?'selected' : '';
						 
					  ?>
					  	<option <?=$sel?> value="<?=$devis->D_Intitule?>"><?=$devis->D_CodeISO?></option>
					  <?php } ?>
				  </select>
			  </td>
			  <th scope="row" style="width: 14%">
					<span class="etranger" style="display: none;">Dotation journalière</span>
			  </th>
			  <td style="width: 20%">
			  	<input class="etranger" value="<?=$UdotationJ?>" style="display: none;width: 80%" type="number" id="UdotationJ" readonly >
			  </td>
			  <th scope="row" style="width: 14%">
					<span class="etranger" style="display: none;">Dotation Totale</span>
			  </th>
			  <td style="width: 20%">
			  	<input class="etranger" value="<?=$UdotationT?>" style="display: none;width: 80%" type="number" id="UdotationT" readonly >
			  </td>
			  
			  
		  </tr>
		  <tr><td colspan="6">&nbsp;</td></tr>
            <tr>
				<th scope="row">&nbsp;</th>            
              <td>&nbsp;</td>
			  <th scope="row">&nbsp;</th>            
              <td>&nbsp;</td>	
              <th scope="row"  > 
			  <?php
					if($enregistrer=='oui')
					{
						 ?>
					<input type="submit" name="enregistrer" id="enregistrer" value="Enregistrer" class="btn btn-default adroite">
			  <?php
					}
				?></th>
              <td>&nbsp;</td>
            </tr>
		  <tr><td colspan="6">&nbsp;</td></tr>
		  <tr>
			<th scope="row">Observation R.A :</th>            
              <td colspan="2">
			  <textarea <?=$readOnlyRa?> name="UobservationRa" id="UobservationRa"   style="height: 55px;width:80%;"><?=$UobservationRa;?></textarea>
				<?php if($_SESSION['util_gda_idDept']==11  && $_SESSION['util_gda_resp']==1){ ?>  
			  <img id="SobservationRa" type="image" src="<?=URL_APP?>images/bc.png"  tabindex="0"  align="absmiddle" style="margin-right:1px;width:8%;cursor: pointer;" >
				 <?php } ?> 
			  </td>
			  <th scope="row">Observation D.E :</th>            
            <td colspan="2">
			  <textarea <?=$readOnlyDe?> name="UobservationDe" id="UobservationDe"   style="height: 55px;width:80%;"><?=$UobservationDe;?></textarea>
			  <?php if($_SESSION['util_gda_signataire']=='de'){ ?>  	
			  <img id="SobservationDe" type="image" src="<?=URL_APP?>images/bc.png" title="Enregistrer l'observation DE" tabindex="0"  align="absmiddle" style="margin-right:1px;width:8%;cursor: pointer;" >
			   <?php } ?>	
		    </td>	
          </tr>   
          </table>
	
 
    </form>


<script language="javascript">
$(function(){
	//======select2
Umoyen=$("#Umoyen").val();	
$('.Upersonnes').select2({scrollAfterSelect:true});	
$('#Udemandeur').select2({scrollAfterSelect:true});	
if($('#Udemandeur').val() == 'autre'){
	$("#autre").show();
	
}else{
	$("#autre").hide();
	$(".hide").show();
}

if(Umoyen!='vehicule de service' && Umoyen != 'vehicule personnel'){	
	
	$('#Upersonnes').next(".select2-container").hide();	
	$(".personnesLbl").css('display','none');
	$(".UpersonnesAutres").hide();

}
if(Umoyen!='vehicule de service'){
	$(".vehic").css('display','none');	
}if(Umoyen!='vehicule personnel'){
	$(".vehicP").css('display','none');	
}

champs();	
$("[name=typeOrdre]").change(function(){
		champs();
		});		
$("#Udemandeur").change(function(){
	if($("#Udemandeur").val() == 'autre'){
		$("#autre").show();
		$(".hide").hide()
	}else{
		$("#autre").hide();
		$(".hide").show()
	}
});
	
$("input[name=Upec]").change(function(){
	checked = this.checked;
	console.log(checked);
	if(checked){
		$(".pet_dej").show();
	}else{
		$(".pet_dej").hide();
	}
})
$("[name=Umoyen]").change(function(){
	console.log('ok');
	Umoyen=$("#Umoyen").val();

	if(Umoyen=='vehicule de service' || Umoyen=='vehicule personnel'){
		$(".personnesLbl").css('display','block');
		$('#states').next(".select2-container").show();
		$('.Upersonnes').select2({scrollAfterSelect:true});	
		$('.UpersonnesAutres').show();

	}else{
		$('#Upersonnes').next(".select2-container").hide();	
		$(".personnesLbl").css('display','none');
		$('.UpersonnesAutres').hide();
	}

	if(Umoyen=='vehicule de service'){
		
		$(".vehic").css('display','block');
		$("#UdateVehD").val($("#UdateDu").val());
		$("#UdateVehA").val($("#UdateAu").val());
	}else{
		$(".vehic").css('display','none');	
		$("#UdateVehD").val("");
		$("#UdateVehA").val("");
	}
	if(Umoyen == 'vehicule personnel'){
		$(".vehicP").css('display','block');

	 }else{
		 $(".vehicP").css('display','none');	

	 }
})
$("#Udemandeur").change(function(){
	Udemandeur = $("#Udemandeur").val();
	$.post("gestion/ajax/demandeur.infos.ajax.php", 
					{Udemandeur:Udemandeur} , 
					function(data){
				if((data.erreur!=null && data.erreur!='')){
					messageBox(data.erreur,'images/err.png','err');
                    return false;
				}	
				else {
					$("#Ufonction").val(data.fonction);
					$("#Upole").val(data.pole);
					$("#UcategorieP").val(data.categorieP);
				}	
	},"json");
	
})	
$(".duree").change(function(){
	var duree = 0;
	UdateDu = $("#UdateDu").val();
	UdateAu = $("#UdateAu").val();
	var start = new Date(UdateDu);
    var end = new Date(UdateAu);
	if(UdateDu!='' && UdateAu!=''){
		var diff = new Date(end - start);
		duree = diff/1000/60/60/24;
		UtypeOrdre=$("[name=typeOrdre]:checked").val();
		if(UtypeOrdre=='Maroc' || (UdateDu==UdateAu)){
			duree+=1;
		}
		//if(UdateDu==UdateAu)duree=1;
		
	}
	if(duree>0) $("#Uduree").val(duree);
	else $("#Uduree").val('0');
})
	
$("#Uhotel, input[name=Upec], .duree, .pet_dej, #Uzone, input[name=Udej], #UcategorieP").change(function(){
	categorieP = $("#UcategorieP").val();
	idZone = $("#Uzone").val();
	pec = $("input[name=Upec]").is(":checked") ? 'Oui' : 'Non';
	pet_dej = $("input[name=Udej]").is(":checked") ? 'Oui' : 'Non';
	hotel = $("#Uhotel").val();
	duree = $("#Uduree").val();
	UnbrPdej = $("#UnbrPdej").val();
	UnbrDej = $("#UnbrDej").val();
	UnbrDinner = $("#UnbrDinner").val();
	if(categorieP == null || categorieP == '' || idZone == null || idZone=='' || duree == '' || duree==0 || UnbrDinner<0 || UnbrDej<0 || UnbrPdej<0 || UnbrDinner=='' || UnbrDej=='' || UnbrPdej=='' ){
		return;
	}
	$.post("gestion/ajax/om.ajax.php", 
		  {infosTarif : 1, idZone:idZone,duree:duree,hotel:hotel, categorieP:categorieP, pec:pec,pet_dej:pet_dej,UnbrPdej:UnbrPdej,UnbrDej:UnbrDej,UnbrDinner:UnbrDinner },
		  function(data){
				if(data.erreur!=null && data.erreur!=''){
					messageBox(data.erreur,'images/err.png','err');
                    return false;
				}
				else{
					$("#UdotationJ").val(data.dotatioJ);
					$("#UdotationT").val(data.dotationT);	
				}
			},"json")	
})

$("#SobservationRa").click(function(){	
	idModif=$("#idModif").val();
	UobservationRa=$("#UobservationRa").val();
	$.confirm({
			title:'Observation R.A',
			text:"Voulez vous ajouter l'observation du R.A ?<br>",
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');	
				$.post("gestion/ajax/validation.om.ajax.php", 
					{idObservationRa:idModif,UobservationRa:UobservationRa} , 
					function(data){
				if((data.erreur!=null && data.erreur!='')){
					messageBox(data.erreur,'images/err.png','err');
                    return false;
				}	
				else {
					messageBox(data.message,'images/valide.png','information');	
				}	
	},"json");
}		//========end confirm
			});
});
$("#SobservationDe").click(function(){	
	idModif=$("#idModif").val();
	UobservationDe=$("#UobservationDe").val();
	$.confirm({
			title:'Observation R.A',
			text:"Voulez vous ajouter l'observation du D.E ?<br>",
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');	
				$.post("gestion/ajax/validation.om.ajax.php", 
					{idObservationDe:idModif,UobservationDe:UobservationDe} , 
					function(data){
				if((data.erreur!=null && data.erreur!='')){
					messageBox(data.erreur,'images/err.png','err');
                    return false;
				}	
				else {
					messageBox(data.message,'images/valide.png','information');	
				}	
	},"json");
}		//========end confirm
			});
});

$("#validRp").click(function(){	
	idModif=$("#idModif").val();
	validerRp(idModif);
	
});
$("#Envoyer").click(function(){	
	idModif=$("#idModif").val();
	envoyerDem(idModif);
	
});



$("#validRa").click(function(){	
	idModif=$("#idModif").val();
	UvehAcc=$("#UvehAcc").val();
	$.confirm({
			title:'Validation Ordre de mission',
			text:"Voulez vous vraiment Valider l'OM?<br>",
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');	
				$.post("gestion/ajax/validation.om.ajax.php", 
					{idValidRa:idModif,UvehAcc:UvehAcc} , 
					function(data){
				if((data.erreur!=null && data.erreur!='')){
					messageBox(data.erreur,'images/err.png','err');
                    return false;
				}	
				else {
					messageBox(data.message,'images/valide.png','information');	
					setTimeout(
					  function() 
					  {
						chercher('1','');
						$("#message").fadeOut('slow');
						$("#box-background").fadeOut('slow');
					  }, 2000);
				}	
	},"json");
}		//========end confirm
			});
});
$(".devalider_de").click(function(){
	idModif= $("#idModif").val();
	$.confirm({
		text:"Voulez vous vraiment dévalider cette OM ?",
		confirm:function(button){

		messageBox('Patientez SVP...','../images/ajax.loader.gif','loading');
		$.post("gestion/ajax/devalidation.de.ajax.php", 
		{idModif:idModif,doc:'om'} ,
		function(data){
		if((data.erreur!=null && data.erreur!='')){
			messageBox(data.erreur,'../images/err.png','err');
		}	
		else {
			messageBox(data.message,'../images/valide.png','information');	
			setTimeout(
				  function() 
				  {
					chercher(1,'');
					$("#message").fadeOut('slow');
					$("#box-background").fadeOut('slow');
				  }, 2000);
		}	
		},"json");
		}
	});
});	
$("#validDe").click(function(){	
	idModif=$("#idModif").val();
	$.confirm({
			title:'Validation Ordre de mission',
			text:"Voulez vous vraiment Valider l'OM?<br>"+
			'<strong style="color:green">Code signature :</strong>  <input type="text" name="UcodeSignature"/>',
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');	
				codeSignature= $("input[name=UcodeSignature]").val();	
				$.post("gestion/ajax/validation.om.ajax.php", 
					{idValidDe:idModif,codeSignature:codeSignature} , 
					function(data){
				if((data.erreur!=null && data.erreur!='')){
					messageBox(data.erreur,'images/err.png','err');
                    return false;
				}	
				else {
					messageBox(data.message,'images/valide.png','information');	
					setTimeout(
					  function() 
					  {
						chercher('1','');
						$("#message").fadeOut('slow');
						$("#box-background").fadeOut('slow');
					  }, 2000);
				}	
	},"json");
				
}		//========end confirm
		
			});
	
		setTimeout(function(){
			$("input[name=UcodeSignature]").focus();
		},500)
});	
$(document).on('keyup',"[name=UcodeSignature]",function(e){
				if(e.keyCode==13){
					$(".confirm").click();
				}	
			});
$("#Devalider").click(function(){	
	idModif=$("#idModif").val();
	
	$.confirm({
			title:'Ordre de mission',
			text:"Voulez vous vraiment Dévalider l'OM?<br>",
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');	
				$.post("gestion/ajax/validation.om.ajax.php", 
					{idDevalider:idModif} , 
					function(data){
				if((data.erreur!=null && data.erreur!='')){
					messageBox(data.erreur,'images/err.png','err');
                    return false;
				}	
				else {
					messageBox(data.message,'images/valide.png','information');	
					setTimeout(
					  function() 
					  {
						chercher('1','');
						$("#message").fadeOut('slow');
						$("#box-background").fadeOut('slow');
					  }, 2000);
				}	
	},"json");
}		//========end confirm
			});
});	
	
$("#renvoye").click(function(){	
	idModif=$("#idModif").val();
	UvehDem=$("#UvehDem").val();
	if(UvehDem==''){
		messageBox('Veuillez choisir une vehicule','images/err.png','err');
        return false;
	}
	$.confirm({
			title:'Ordre de mission',
			text:"Voulez vous vraiment Renvoyer l'OM?<br>",
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');	
				$.post("gestion/ajax/validation.om.ajax.php", 
					{idRenvoie:idModif,UvehDem:UvehDem} , 
					function(data){
				if((data.erreur!=null && data.erreur!='')){
					messageBox(data.erreur,'images/err.png','err');
                    return false;
				}	
				else {
					messageBox(data.message,'images/valide.png','information');	
					setTimeout(
					  function() 
					  {
						chercher('1','');
						$("#message").fadeOut('slow');
						$("#box-background").fadeOut('slow');
					  }, 2000);
				}	
	},"json");
}		//========end confirm
			});
});		
	
$("#email_notify").click(function(){	
	idModif=$("#idModif").val();
    qui=$(this).attr('data-id');
	$.confirm({
			title:'Notification',
			text:"Envoyer une notification, Pour signer l'OP?",
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');
				$.post("gestion/ajax/notifier.op.ajax.php", 
					{demande:idModif,qui:qui} , 
					function(data){
					if((data.erreur!=null && data.erreur!='')){
						messageBox(data.erreur,'images/err.png','err');
					}	
					else {
						messageBox(data.message,'images/valide.png','information');	
						setTimeout(
						  function() 
						  {
							chercher('1','');
							$("#message").fadeOut('slow');
							$("#box-background").fadeOut('slow');
						  }, 5000);
					}	
	},"json");
}		//========end confirm
			});
});	
$("#Imprimer").click(function(e){
		var w = screen.width;
		var h = screen.height;
		var idModif = $("#idModif").val();
		var type = $("[name=typeOrdre]:checked").val() == 'Etranger' ? 'etranger' : 'maroc';
		window.open("gestion/pdf/demande.pdf.php?fichier=om_"+type+"&idModif="+idModif,"Impression OM","menubar=no, status=no, scrollbars=yes, menubar=no, width="+w+", height="+h+"");	
	});
$("#formulaire").submit(function(){	
	idModif = $("#idModif").val();		
	Udemandeur = $("#Udemandeur").val();
	Ufonction = $("#Ufonction").val();
	Ucollaborateur=$("#Ucollaborateur").val();
	UfonctionCollaborateur=$("#UfonctionCollaborateur").val();
	Upole = $("#Upole").val();
	UdateDu = $("#UdateDu").val();
	UdateAu = $("#UdateAu").val();
	Upays = $("#Upays").val();
	Uville = $("#Uville").val();
	Uville_depart = $("#Uville_depart").val();
	Uobjet = $("#Uobjet").val();
	UdotationJ = $("#UdotationJ").val();
	UdotationT = $("#UdotationT").val();
	Umoyen = $("#Umoyen").val();
	Uduree = $("#Uduree").val();
	Udevise = $("#Udevise").val();
	Udestination =$("#Udestination").val();
	UtypeOrdre=$("[name=typeOrdre]:checked").val();
	Upec = $("input[name=Upec]").is(":checked") ? 'Oui' : 'Non';
	Upetit_dej = $("input[name=Udej]").is(":checked") ? 'Oui' : 'Non';
	UdotationJ = $("#UdotationJ").val();
	UdotationT = $("#UdotationT").val();
	Uhotel = $("#Uhotel").val();
	Uzone= $("#Uzone").val();
	UcategorieP = $("#UcategorieP").val();
	UnbrPdej = $("#UnbrPdej").val();
	UnbrDej = $("#UnbrDej").val();
	UnbrDinner = $("#UnbrDinner").val();
	
	
	
	if(Umoyen=='vehicule de service' || Umoyen == 'vehicule personnel'){
		Upersonnes = $("#Upersonnes").val();
		UpersonnesAutres = $("#UpersonnesAutres").val();
		//alert(UpersonnesAutres);
	}else{
		Upersonnes = '';
		UpersonnesAutres ='';
	}
	if(Umoyen == 'vehicule personnel'){
		UmarqueV = $("#UmarqueV").val();
		UpuissanceFiscale = $("#UpuissanceFiscale").val();
	}else{
		UmarqueV = '';
		UpuissanceFiscale = '';
	}
	if(Umoyen=='vehicule de service'){
		UvehDem=$("#UvehDem").val();
		UdateVehA=$("#UdateVehA").val();
		UdateVehD=$("#UdateVehD").val();
		UvehAcc=$("#UvehAcc").val();
	}else{
		UvehDem='';
		UdateVehA='';
		UdateVehD='';
		UvehAcc='';
	}
//	console.log(UpersonnesAutres);
//	return false;
	
	//Ubc = ($("[name=Ubc]").is(':checked')==true)?1:0;
	//Udevis = ($("[name=Udevis]").is(':checked')==true)?1:0;
	$.post("gestion/ajax/om.ajax.php", 
	{idModif : idModif,Udemandeur:Udemandeur,Ufonction:Ufonction,Ucollaborateur:Ucollaborateur,UfonctionCollaborateur:UfonctionCollaborateur,Upole:Upole,UdateDu:UdateDu,
	 UdateAu:UdateAu,Upays:Upays,Uville:Uville,Uville_depart:Uville_depart,
	 Uobjet:Uobjet,UdotationJ:UdotationJ,UdotationT:UdotationT,Umoyen:Umoyen,Upersonnes:Upersonnes
	 ,UvehDem:UvehDem,UvehAcc:UvehAcc,UmarqueV:UmarqueV,UpuissanceFiscale:UpuissanceFiscale,UdateVehD:UdateVehD,UdateVehA:UdateVehA,Uduree:Uduree,Udevise:Udevise,Udestination:Udestination,UtypeOrdre:UtypeOrdre,
	 UcategorieP:UcategorieP,Upec:Upec,Uhotel:Uhotel,UdotationJ:UdotationJ,UdotationT:UdotationT,Upetit_dej:Upetit_dej, Uzone:Uzone,UpersonnesAutres:UpersonnesAutres,UnbrPdej:UnbrPdej,UnbrDej:UnbrDej,UnbrDinner:UnbrDinner} , 
	function(data){
	
	if((data.erreur!=null && data.erreur!='')){
		messageBox(data.erreur,'images/err.png','err');
	}	
	else {
		messageBox(data.message,'images/valide.png','information');
		
		if(data.isResp != null && data.isResp == 1 ){
			
			$("#lesbtns").html(data.btn);
		}else{
			setTimeout(
			function() {
				chercher('1','');
				$("#message").fadeOut('slow');
				$("#box-background").fadeOut('slow');
			}, 2000);
		}
		
	}	
	},"json");
	//$(".anim").fadeOut('slow');
	return false;
	});

									
})
function champs(){
	typeOrdre=$("[name=typeOrdre]:checked").val();
	if(typeOrdre=='Maroc'){
	
		$(".maroc").show();
		$(".etranger").hide();
	}else if(typeOrdre=='Etranger'){
		$(".etranger").show();
		$(".maroc").hide();
		if($("[name=Upec]").is(":checked")){
			$('.pet_dej').show();
		}
	}
}
function validerRp(idModif){
	$.confirm({
			title:'Validation Ordre de mission',
			text:"Voulez vous vraiment Valider l'OM?<br>",
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');	
				$.post("gestion/ajax/validation.om.ajax.php", 
					{idValidRp:idModif} , 
					function(data){
				if((data.erreur!=null && data.erreur!='')){
					messageBox(data.erreur,'images/err.png','err');
                    return false;
				}	
				else {
					messageBox(data.message,'images/valide.png','information');	
					setTimeout(
					  function() 
					  {
						chercher('1','');
						$("#message").fadeOut('slow');
						$("#box-background").fadeOut('slow');
					  }, 2000);
				}	
	},"json");
}		//========end confirm
			});
}
function envoyerDem(idModif){
	$.confirm({
			title:'Envoyer OM',
			text:"Voulez vous vraiment envoyer l'OM?<br>",
			confirm:function(button){
				messageBox('Patientez SVP...','images/ajax.loader.gif','loading');	
				$.post("gestion/ajax/validation.om.ajax.php", 
					{envoyerDem:idModif} , 
					function(data){
				if((data.erreur!=null && data.erreur!='')){
					messageBox(data.erreur,'images/err.png','err');
                    return false;
				}	
				else {
					messageBox(data.message,'images/valide.png','information');	
					setTimeout(
					  function() 
					  {
						chercher('1','');
						$("#message").fadeOut('slow');
						$("#box-background").fadeOut('slow');
					  }, 2000);
				}	
	},"json");
}		//========end confirm
			});
}


</script>