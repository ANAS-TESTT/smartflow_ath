<?php
ob_start();
session_start();
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
extract($_GET);
$Ufrs_check=1;
if(isset($idModif)){
	$total=0;
	$query_modif=mysql_query("SELECT da.*
								FROM bl_ent da
								WHERE da.id=".$idModif);
	if($rech=mysql_fetch_object($query_modif)){
		$Urefda=$rech->id;
		$Udateda=$rech->dateda;
		$UidValid=$rech->idValid;
		$Uobservation=$rech->observation;
		$UobservationSG=$rech->observationSG;
		$UrefBc= $rech->refBc;
		$Ufrs_check=$rech->frs_check;
		$Ufrs1=$rech->fourniss1;
		$Ufrs2=$rech->fourniss2;
		$Ufrs3=$rech->fourniss3;
		$Ufrs4=$rech->fourniss4;
		$fournisseur1=$rech->frs1;
		$fournisseur2=$rech->frs2;
		$fournisseur3=$rech->frs3;
		$fournisseur4=$rech->frs4;
		$Udevise=$rech->idDevise;
		$Uobjet=$rech->objetDem;
		$UidVP=$rech->idVP;
		$UidSG=$rech->idSG;
		$UidTR=$rech->idTR;
		$UidVPRefus=$rech->idVPRefus;
		$UidSGRefus=$rech->idSGRefus;
		$UidTRRefus=$rech->idTRRefus;
		$UidVRefus=$rech->idVRefus;
		$UdateValid=DateFormating($rech->dateValid);
		$sql_detail="SELECT sum(pu*qte) as total
						FROM bl_detail bld JOIN bl_ent bl ON bl.id=bld.idDA
						WHERE idDA=$idModif
						AND  bl.idSociete = '".$_SESSION['util_gda_idSociete']."'
						";
						//die($sql_detail);
			$resultat_detail=mysql_query($sql_detail);
			if($retour=mysql_fetch_object($resultat_detail))
			$total= $retour->total;
	}else{
		die('Erreur id DA inexistant!!');
		}
}
?>
<style type="text/css">
#print{
	float:right;
	margin-top:5px;
	margin-right:5px;
	width:auto;
	cursor:pointer;
	color:#000;
	opacity:0.9;
	text-decoration:underline;
	background:#ACE3C2;
	border:1px solid #ccc;
	padding:2px 3px 2px 3px;
	border-radius:5px;}
#print:hover{
	background-color:#333;
	font-weight:bold;
	border:1px solid #FFF;
	color:#FFF;
	text-decoration:none;}
</style>
<form name="formulaire" id="formulaire" method="post" style="
	border-radius:5px;
	border:#063 solid 1px;
    padding:0px 5px 5px 5px;
	-webkit-box-shadow:2px 1px 3px rgba(93, 158, 206, 0.66);
	-moz-box-shadow: 2px 1px 3px rgba(93, 158, 206, 0.66);
	 box-shadow:     2px 1px 3px rgba(93, 158, 206, 0.66);
     margin-bottom:20px;
    ">
<table width="100%">
      	<tr>
        <td height="28" colspan="9" id="msg" align="center">
      <?php
        if(isset($idModif)) {
		?>
        <span style="float:left">
        Secretaire général : 
        <span id="contSG">
        <?php
        if($UidSGRefus!=0){ ?>
        <img src="../images/refuser.png" title="Refusé">
        <?php		
		}else if($UidSG!=0){ ?>
        <img src="../images/signer.png" title="signé">
        <?php
		}else{
		?>
        <img src="../images/attente.png" title="En attente de signature">
        <?php
		}
		?>
		<?php
			$disable="";
			if($_SESSION['util_gda_signataire'] != 2 )
				$disable="disabled";
			echo '<input type="text"  id="observationSG" placeholder="Observation SG " 
			value="'.$UobservationSG.'" '.$disable.'/>';
			?>
			<input type="text" id="refBc" placeholder="reférence du BC/BL de cette demande" value="<?=$UrefBc;?>" >
        </span>
        </span>
         <?php
		}
		?>
        <span class="anim"></span> 
        <div  id="print" class="button adroite">
        <img src="../images/print.png" align="absmiddle" style="margin-right:5px">Imprimer
 		</div>
 </td>
</tr>
<tr>
    <th scope="row" width="9%">Référence :
      <input type="hidden" name="idModif" id="idModif" value="<?=@$idModif;?>"></th>
    <td width="7%" id="Urefda"><?=@$Urefda;?>
    </td>
     <th width="6%" scope="row">Date :</th>
     <td width="12%">
      <input name="Udateda" type="date" id="Udateda" value="<?=@($Udateda);?>" style="width:97%" required  disabled /></td>
     <th width="5%" scope="row">Objet :</th>
     <td width="26%">
      <input name="Uobjet" type="text" id="Uobjet" value="<?=@($Uobjet);?>" style="width:97%" required disabled /></td>
     <th width="7%" >Valideurs : </th>
            <td width="18%" >
            <input type="checkbox" checked disabled><label style="color:#999">Secretaire générale</label><br>
            <label><input disabled type="checkbox" name="UidValid" id="UidValid" <?php if($UidValid!=0 && $UidValid==19) echo 'checked'; ?>> Directeur de production</label>
            </td>
      <td width="10%" align="left" >  
      </td>
 </tr>
<tr>
  <th scope="row">Observation</th>
  <td colspan="5"><textarea readonly name="Uobservation" id="Uobservation" style="width:100%;"><?=$Uobservation;?> </textarea></td>
<th>Devise</th>
  <td>
  <select id="Udevise" name="Udevise">
  <?php
  	$req_devise='select * from devise';
	$sql_devise=mysql_query($req_devise);
	
	while($rs=mysql_fetch_object($sql_devise)){
		if( $Udevise == $rs->sigle)
		 $sel='selected';
		else 
		 $sel='';
		echo '<option value= "'.$rs->sigle.'" '.$sel.' > '.$rs->sigle.' </option>';
	}
  ?>
  </select>
  </td>
  <td align="left" ><input type="submit" name="enregistrer" class="btn btn-default" id="enregistrer" value="Enregistrer" style="float:right">
	</td>
</tr>
<tr>
  <th colspan="9" scope="row" style="text-align:left;">
    <label>
    <input type="radio" name="frs" id="1" <?php if($Ufrs_check==1) echo 'checked'?> value="1"> 
    Fournisseur 1 
<select class="rafraichir" name="Ufrs1"  id="Ufrs1">
    <option value="0"></option>
    <?php
	$req=mysql_query("select * from fournisseur order by NomFrs ASC; ");
       while($rech=mysql_fetch_object($req)){
		   $sel="";
		   if($Ufrs1 == $rech->codeFrs) $sel="selected"; else $sel='';
		   echo "<option value='".$rech->codeFrs."' ".$sel."> ".$rech->NomFrs." </option>";
		}
	?>
    </select>
    <input id="fournisseur1" value="<?=@($fournisseur1); ?>" disabled />
    </label>
    <label><input type="radio" name="frs" id="2" value="2" <?php if($Ufrs_check==2) echo 'checked'?>> 
    Fournisseur 2 
    <select class="rafraichir" name="Ufrs2"  id="Ufrs2">
    <option value="0"></option>
    <?php
		$req=mysql_query("select * from fournisseur order by NomFrs ASC;");
       while($rech=mysql_fetch_object($req)){
		   $sel="";
		   if($Ufrs2 == $rech->codeFrs) $sel="selected";
		   echo "<option value='".$rech->codeFrs."' ".$sel."> ".$rech->NomFrs." </option>";
		}
	?>
    </select>
    <input id="fournisseur2" value="<?=@($fournisseur2); ?>" disabled />
	</label></th>
  </tr>
<tr>
  <th colspan="9" scope="row" style="text-align:left;">
    <label><input type="radio" name="frs" id="3" value="3" <?php if($Ufrs_check==3) echo 'checked'?>> 
    Fournisseur 3 
    <select class="rafraichir" name="Ufrs3"  id="Ufrs3">
    <option value="0"></option>
    <?php
		$req=mysql_query("select * from fournisseur order by NomFrs ASC;");
       while($rech=mysql_fetch_object($req)){
		   $sel="";
		   if($Ufrs3 == $rech->codeFrs) $sel="selected";
		   echo "<option value='".$rech->codeFrs."' ".$sel."> ".$rech->NomFrs." </option>";
		}
	?>
    </select>
    </label>
    <input id="fournisseur3" value="<?=@($fournisseur3); ?>" disabled />
    <label><input type="radio" name="frs" id="4" value="4" <?php if($Ufrs_check==4) echo 'checked'?>> 
    Fournisseur 4 
    <select class="rafraichir" name="Ufrs4"  id="Ufrs4">
    <option value="0"></option>
    <?php
		$req=mysql_query("select * from fournisseur order by NomFrs ASC;");
		 
       while($rech=mysql_fetch_object($req)){
		   $sel="";
		   if($Ufrs4 == $rech->codeFrs) $sel="selected";
		   echo "<option value='".$rech->codeFrs."' ".$sel."> ".$rech->NomFrs." </option>";
		}
	?>
    </select>
    <input id="fournisseur4" value="<?=@($fournisseur4); ?>" disabled />
    </label></th>
</tr>
<tr>
    	<td colspan="9">
            <input type="button" value="Details..." id="press" />
         </td>
    </tr>
  </table>
    <div id="MyDiv">
  		<?php
  			include('telechargements.inc.php');
  		?>
  	</div>
    </form>
    <form name="saveDetail" id="saveDetail" method="post">
<table width="100%" border="0" cellspacing="0" id="liste">
    <tr>
      <th scope="col" style="width:10%">code budget </th>
	  <th scope="col" style="width:15%">Famille</th>
      <th scope="col" style="width:10%">Article</th>
      <th scope="col" style="width:10%">Article Saisi</th>
      <th scope="col" style="width:5%">Unité</th>
      <th scope="col"  style="width:7%">Qte</th>
      <th scope="col"  style="width:7%">P.U.FRS1</th>
      <th scope="col"  style="width:7%">P.U.FRS2</th>
      <th scope="col"  style="width:7%">P.U.FRS3</th>
      <th scope="col"  style="width:7%">P.U.FRS4</th>
      <th scope="col" colspan="2"  style="width:12%">H.T<span id="totalblttc"> </span></th>
	  <th><input type="hidden" name="ligneModif" id="ligneModif" value="">
      </th>
    </tr>
    <tr>
      <td style="width:10%"><select  name="codeBudget" id="codeBudget"  style="width:100%" required >
            <option value="" ></option>
            <?php
            $sql="SELECT * FROM codeBudget  ORDER BY code ";
			$res=mysql_query($sql);
			while($data=mysql_fetch_object($res)){
			?>
            <option value="<?=$data->code2?>" ><?=utf8_encode($data->code2.' '.$data->libelle)?></option>
            <?php
			}
			?>
            </select></td>
      <td style="width:15%">
      <select class="rafraichir" id="famille" style="width:100%">
      <option></option>
      <?php
	  $query=mysql_query("SELECT distinct(famille) FROM article order by famille asc");
       while($rech=mysql_fetch_object($query)){
		   echo "<option value='".$rech->famille."' > ".$rech->famille." </option>";
		}
	  ?>
      </select>
      </td>
      <td style="width:10%">
      <label for="section">
        <select id="Uarticle" style="width:100%">
      <option></option>
      <?php
	  $query=mysql_query("SELECT * FROM article order by nomArticle");
       while($rech=mysql_fetch_object($query)){
		   echo "<option value='".$rech->codeArticle."' > ".$rech->nomArticle." </option>";
		}
	  ?>
      </select>
      </label></td>
      <td style="width:10%"><input type="text" name="articleSaisi" id="articleSaisi" readonly  style="width:100%"></td>
      <td style="width:5%"><label for="unite">
        <input type="text" name="Uunite" id="Uunite" readonly  style="width:100%"/>
      </label></td>
      <td style="width:7%">
        <input type="number" step="any" name="Uqte" id="Uqte" readonly style="width:100%" required/></td>
      <td style="width:7%">
        <input type="number" step="any" name="Upu1" id="Upu1"  readonly style="width:100%"/></td>
      <td style="width:7%">
        <input type="number" step="any" name="Upu2" id="Upu2" readonly  style="width:100%"/></td>
      <td style="width:7%">
        <input type="number" step="any" name="Upu3" id="Upu3" readonly  style="width:100%"/></td>
      <td style="width:7%">
        <input type="number" step="any" name="Upu4" id="Upu4" readonly style="width:100%"/></td>
      <td id="totallnttc" align="right" style="width:12%">&nbsp;</td>
      <td align="right">
      <input type="image" src="../images/valide.png" />
     </td>
      <td align="right">
      <img src="../images/cancel.png" style="display:none;cursor:pointer" id="cancelEdit"/>
      </td>
    </tr>
   <tbody id="lignesdetail">
   </tbody>
  </table>  
 </form>
<script language="javascript">

function calculTotal(prix,qte){
	if(prix!='' && qte!='')
	{
		n=parseFloat(prix*qte).toFixed(2);
		return n.replace(/(\d)(?=(\d{3})+\b)/g,'$1 ');}
	else
	{
		return '';
		}
}

function fixeTTC(prix){
		n=parseFloat(prix).toFixed(2);
		return n.replace(/(\d)(?=(\d{3})+\b)/g,'$1 ');
}

$(function(){
	
	$("#MyDiv").hide();
	$("#press").on('click',function() {
		//alert();
	initializer_upload();
		var dis=$("#MyDiv").css('display');
		if(dis=="none"){
		$("#MyDiv").show('blind');
		$(this).attr('value','Masquer détails');
	chargerLignes();
		}
		else{
		$("#MyDiv").hide('blind');
		$(this).attr('value',' Détails... ');
		}
		
	});
	
	$("#print").click(function(){
		var w = screen.width;
		var h = screen.height;
		idModif = $("#idModif").val();	
		window.open("pdf/da.pdf.php?idModif="+idModif,"Impression DA","menubar=no, status=no, scrollbars=yes, menubar=no, width="+w+", height="+h+"");

		});

	$("#lignesdetail").ready(function(){	
		idModif = $("#idModif").val();	
		if(idModif!=''){
			chercherdetail(idModif);
		}
	});
	$("#lignesdetail").on('click',"[name=ModifierD]",function(){
				cl=this.id;
				modifDETAIL(cl);			
			});
			
	$("#lignesdetail").on('click',"[name=DupliquerD]",function(){
				cl=this.id;
				var myid="dup:"+cl;
				$("#myHidden").val("true");
				modifDETAIL(cl);			
			});
	$("#lignesdetail").on('click',"[name=SupprimerD]",function(){
		
				id=this.id;
				idModif=$("#idModif").val();
		$.confirm({
				text:"Voulez vous vraiment supprimer cette ligne?",
				title:"Confirmer supression",
				confirm:function(button){
				$.post("ajax/da.ajax.php", 
				{detail:2,idSupp:id,idModif:idModif} , 
				function(data){
				if(data.erreur!=null && data.erreur!="" ){
					messageBox(data.erreur,'../images/err.png','err');
						}	
				else {
					messageBox(data.message,'../images/valide.png','information');
					$("#lignesdetail").empty().append(data.lignes).hide().fadeIn("slow");
					$("#totalblttc").empty().append(data.totalblttc).hide().fadeIn("slow");
					}

				},"json");			
			  }
			  });
			});
	$("#formulaire").submit(function(){	
		//======================Test de date
	var dtRegex = new RegExp(/\b\d{1,2}[\/]\d{1,2}[\/]\d{4}\b/);
	messageBox('Patientez SVP...','../images/ajax.loader.gif','loading');	
	idModif = $("#idModif").val();		
	
	sp=	$('input[type=checkbox][name=UidValid]').is(':checked');
	frs_check=	$('input[type=radio][name=frs]:checked').val();
	Ufrs1 = $("#Ufrs1").val();	
	Ufrs2 = $("#Ufrs2").val();	
	refBc=$("#refBc").val();
	Ufrs3 = $("#Ufrs3").val();	
	Ufrs4 = $("#Ufrs4").val();	
	Udevise = $("#Udevise").val();	
	$.post("ajax/da_achat.ajax.php", 
	{idModif : idModif,refBc:refBc,frs_check:frs_check,Ufrs1:Ufrs1,Ufrs2:Ufrs2,Ufrs3:Ufrs3,Ufrs4:Ufrs4,Udevise:Udevise} , 
	function(data){
	if((data.erreur!=null && data.erreur!='')){

				messageBox(data.erreur,'../images/err.png','err');
			}	
			else {
				messageBox(data.message,'../images/valide.png','information');
				chercherdetail(data.idModif);
				chercher('1','');
				 $("#idModif").val(data.idModif) ;
				 $("#Urefda").html(data.idModif);	
	}	
	},"json");
	return false;
	});
//=============================Detail BL
$('#saveDetail').submit(function(){

	var floatRegex = /^[0-9]{1,7}$|^[0-9]{1,7}[\.][0-9]{0,3}?$/ ; 
	messageBox('Patientez SVP...','../images/ajax.loader.gif','loading');	
	ligneModif = $("#ligneModif").val();
	idModif = $("#idModif").val();		
	Uarticle = $("#Uarticle").val();	
	famille= $("#famille").val();		
	codeBudget= $("#codeBudget").val();
	Uunite = $("#Uunite").val();			
	Uqte = $("#Uqte").val();
	frs_check=	$('input[type=radio][name=frs]:checked').val();
	Upu1 = $("#Upu1").val();			
	Upu2 = $("#Upu2").val();			
	Upu3 = $("#Upu3").val();			
	Upu4 = $("#Upu4").val();
	if(frs_check==1)	
	Upu=Upu1;
	else if(frs_check==2)	
	Upu=Upu2;
	else if(frs_check==3)	
	Upu=Upu3;
	else if(frs_check==4)	
	Upu=Upu4;			
    else
	{
		messageBox('<strong> il faut chosir un fournisseur!</strong>','../images/err.png','err');
		return false;
		}
	//Uobservation = $("#Uobservation").val();			
	if(idModif==''){
		messageBox('Veuillez enregistrer une DA d\'abord!','../images/err.png','err');
		return false;
		}
	$.post("ajax/da_achat.ajax.php", 

	{ligneModif:ligneModif,detail:1,idModif : idModif,famille:famille, codeBudget:codeBudget , Uarticle:Uarticle ,Uunite:Uunite,Uqte:Uqte,Upu:Upu,Upu1:Upu1,Upu2:Upu2,Upu3:Upu3,Upu4:Upu4} , 
	function(data){
	if((data.erreur!=null && data.erreur!='')){
				messageBox(data.erreur,'../images/err.png','err');
			}	
			else {
				messageBox(data.message,'../images/valide.png','information');
				$("#totalblttc").empty().append(data.totalblttc).hide().fadeIn('slow');
				$("#lignesdetail").empty().append(data.lignes).hide().fadeIn('slow');
				$("#ligneModif").val('');
				$("#Uarticle").val('');
				$("#articleSaisi").val('');
				$("#Uunite").val('');
				$("#Uqte").val('');
				$("#Upu1").val('');
				$("#Upu2").val('');
				$("#Upu3").val('');
				$("#Upu4").val('');
				$("#totallnttc").html('');
				$("#Uarticle").focus();
				chercher('1','');
				 $("#print").css('display','block');
				$("#cancelEdit").css('display','none');
	}
	},"json");
	return false;
	});
	$(".rafraichir").change(function (){
		id=this.id;
		myval=$(this).val();
		frs1=$("#Ufrs1").val();
		frs2=$("#Ufrs2").val();
		frs3=$("#Ufrs3").val();
		frs4=$("#Ufrs4").val();
		switch(id){
			case "Ufrs1":{
				if(myval==frs2){
				$(this).val('');
				return false;}
				if(myval==frs3){
				$(this).val('');
				return false;}
				if(myval==frs4){
				$(this).val('');
				return false;}
				break;}
			case "Ufrs2":{
				if(myval==frs1){
				$(this).val('');
				return false;}
				if(myval==frs3){
				$(this).val('');
				return false;}
				if(myval==frs4){
				$(this).val('');
				return false;}
				break;}
			case "Ufrs3":{
				if(myval==frs2){
				$(this).val('');
				return false;}
				if(myval==frs1){
				$(this).val('');
				return false;}
				if(myval==frs4){
				$(this).val('');
				return false;}
				break;}
			case "Ufrs4":{
				if(myval==frs2){
				$(this).val('');
				return false;}
				if(myval==frs3){
				$(this).val('');
				return false;}
				if(myval==frs1){
				$(this).val('');
				return false;}
				break;}
			}
		famille=$("#famille").val();
		$.post("ajax/da_achat.ajax.php", 
		{detail:0, rafraichir:1,famille:famille} , 
		function(data){
			$("#Uarticle").empty().append(data.famille);
		},"json");
});
	$("#cancelEdit").click(function(){
		$("#famille").val('');
		$("#codeBudget").val('');
		$("#ligneModif").val('');
		$("#Uarticle").val('');
		$("#articleSaisi").val('');
		$("#Uunite").val('');
		$("#Uqte").val('');
		$("#Upu1").val('');
		$("#Upu2").val('');
		$("#Upu3").val('');
		$("#Upu4").val('');
		$("#totallnttc").html('');
		$("#Uarticle").focus();
		$("#cancelEdit").css('display','none');
		});

});

function chercherdetail(idbl){
	$.post("ajax/da_achat.ajax.php", 
	{detail:0,idModif : idModif} , 
	function(data){
	if((data.erreur!=null && data.erreur!='')){
				messageBox(data.erreur,'../images/err.png','err');
	}	
	else {
		$("#totalblttc").empty().append(data.totalblttc).hide().fadeIn('slow');
		$("#lignesdetail").empty().append(data.lignes).hide().fadeIn('slow')
	}	
	},"json");
	}
function modifDETAIL(idligne){
	$("#ligneModif").val(idligne);
	$.post("ajax/da_achat.ajax.php", 
	{detail:0,recuperer : idligne} , 
	function(data){
	if((data.erreur!=null && data.erreur!='')){
		messageBox(data.erreur,'../images/err.png','err');
	}	
	else {
		$("#cancelEdit").css('display','block');
		$("#famille").val(data.famille);
		$("#codeBudget").val(data.codeBudget);
		$("#Uarticle").empty().append(data.article);
		$("#articleSaisi").val(data.articleSaisi);
		$("#Uunite").val(data.unite);
		$("#Uqte").val(data.qte);
		$("#Upu1").val(data.pu1);
		$("#Upu2").val(data.pu2);
		$("#Upu3").val(data.pu3);
		$("#Upu4").val(data.pu4);
		tt=calculTotal(data.pu,data.qte);
		$("#totallnttc").empty().append(fixeTTC(parseFloat(data.pu*data.qte)));
	}	
	},"json");
	}
	//======================= exportation vers sage !
	
	$("#exporter").click(function(){	
		//======================Test de date
	var dtRegex = new RegExp(/\b\d{1,2}[\/]\d{1,2}[\/]\d{4}\b/);
	messageBox(data.erreur,'../images/err.png','err');
	idModif = $("#idModif").val();		
	Udateda = $("#Udateda").val();		
	UidValid = $("#UidValid").val();	
	Uobjet = $("#Uobjet").val();		
	Uobservation = $("#Uobservation").val();	
	sp=	$('input[type=checkbox][name=UidValid]').is(':checked');
	frs_check=	$('input[type=radio][name=frs]:checked').val();
	Ufrs1 = $("#Ufrs1").val();	
	Ufrs2 = $("#Ufrs2").val();	
	Ufrs3 = $("#Ufrs3").val();	
	Ufrs4 = $("#Ufrs4").val();	
	if(sp==true)
	{
		UidValid='19';}
	else{
		UidValid='10';
		}
	
	if(Udateda==''){
		messageBox('Veuillez saisir une date DA SVP!','../images/err.png','err');
		return false;
		}
	if(UidValid==''){
		messageBox('Veuillez choisir un valideur SVP!','../images/err.png','err');
		return false;
		}
	$.post("ajax/da_achat.ajax.php", 
	{idModif : idModif, sage:'ok' ,Udateda:Udateda ,UidValid:UidValid,Uobjet:Uobjet,
	 Uobservation:Uobservation,frs_check:frs_check,
	 Ufrs1:Ufrs1,Ufrs2:Ufrs2,Ufrs3:Ufrs3,Ufrs4:Ufrs4} , 
	function(data){
	if((data.erreur!=null && data.erreur!='')){
				messageBox(data.erreur,'../images/err.png','err');
			}	
			else {
				messageBox(data.message,'../images/valide.png','information');
				chercherdetail(data.idModif);
				chercher('1','');
				 $("#idModif").val(data.idModif) ;
				 $("#Urefda").html(data.idModif);	
	}	
	},"json");
	return false;
	});

</script>