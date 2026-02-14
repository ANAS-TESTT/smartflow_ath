<script language="javascript">
$(function(){	
	chercher('1','');
$(".envoi").change(function(){
	chercher('1','');
	});
$("#ajout").click(function(){
	afficher_pop('MODIFICATION UTILISATEUR',"configuration/includes/add_frs.inc.php",'page');
	});

$("#lesdonnees").on("click","[name=Modifier]",function(){
				cl=this.id;
				modifBL(cl);			
			});
$("#lesdonnees").on("click","[name=Supprimer]",function(){
	id=this.id;
		$.confirm({
			text:'<strong style="color:red;">Attention</strong><br>Voulez vous vraiment supprimer le FRS : '+this.alt+' et toutes les contrats?',
			confirm:function(button){
				
		$.post("configuration/ajax/frs.ajax.php", 
		{idSupp:id} , 
		function(data){
		if(data.erreur!=null && data.erreur!="" ){
			messageBox(data.erreur,'images/err.png','err');
		}	
		else {
			messageBox(data.message,'images/valide.png','information');
			chercher(1,"");
			}
		},"json");	
			}})//====Confirm
	
	});
});
function chercher(page,tri){
		var dtRegex = new RegExp(/\b\d{1,2}[\/]\d{1,2}[\/]\d{4}\b/);
		rnom=$("#rnom").val();
		radresse=$("#radresse").val();
		ractivite=$("#ractivite").val();
		$("#message").attr('class','vide');
		loadingTable(10,'Patientez svp ..','images/ajax.loader.gif','#lesdonnees');
		$.post("configuration/ajax/frs_list.ajax.php",
		{page:page,Tri:tri,rnom:rnom,radresse:radresse,ractivite:ractivite},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				messageBox(data.erreur,'images/err.png','err');
				}
			else{
				if(data.nbrePages!=null && data.nbrePages!='')
					{
						pagination(data.nbrePages,data.pageCourante);
						$("#pages").empty().append(data.lespages).hide().fadeIn('slow');
						}
				$("#nbreEnr").empty().append(data.nbreEnre+' enregistrement(s) ').hide().fadeIn('slow');
				$("#lesdonnees").empty().append(data.lignes).hide().fadeIn('slow');
				$("#pages").empty().append(data.lespages).hide().fadeIn('slow');
				}
			
			},"json");
	
	}
function modifBL(id){
	afficher_pop('MODIFICATION UTILISATEUR',"configuration/includes/add_frs.inc.php?idModif="+id,'page');
	
	}

</script>
<div id="corp">
<div id="letitre">
        <div id="title">
            FOURNISSEURS / BENEFICIAIRES[ <span id="nbreEnr"> </span> ]
        </div> 
        <div id="ajout" class="button adroite">
            <img src="images/add.png" align="absmiddle" style="margin-right:5px"> Nouveau
        </div>
</div>
<form name="search" id="search" method="post">

   <table width="100%"  id="liste" cellspacing="0">
      <tr>
          <th style="width:20%" class="trier" id="nom" scope="ASC">Nom</th>
          <th style="width:28%" class="trier" id="adresse" scope="ASC">Adresse</th>
          <th style="width:11%" class="trier" id="tel" scope="ASC">Tel</th>
          <th style="width:11%" class="trier" id="email" scope="ASC">E-Mail</th>
          <th style="width:28%" class="trier" id="activite" scope="ASC">Activite</th>
          <th width="40" colspan="2" >&nbsp;</th>
      </tr>
      <tr>
      <td><input type="text" id="rnom" name="rnom" style="width:100%"></td>
          <td ><input type="text" id="radresse" name="radresse" style="width:100%"></td>
          <td >&nbsp;</td>
          <td >&nbsp;</td>
          <td >
          <input type="text" name="ractivite" id="ractivite" style="width:98%">
          </td>
          <td width="40" colspan="2"><input src="images/loop.gif" type="image" title="Rechercher"></td>
      </tr>
      <tbody id="lesdonnees">
     	<tr>
     		<td colspan="7" style="text-align:center;">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun compte à afficher
            </td>
     	</tr>
        </tbody>
        <tfoot>
       <tr>
          <td colspan="7"  style="text-align:center;border-top:1px dotted #000;padding-left:50px;padding-right:50px;">
                <img src="images/buttons/premier.png" id="premier" title="premier"  name="pg" align="absmiddle" class="pg"/>
                <img src="images/buttons/precedent.png" id="precedent" title="precedent"  name="pg" align="absmiddle" class="pg"/>
                <select name="pges" id="pages" style="border:1px #09C solid;width:45px"> 
                 </select>
                <img src="images/buttons/suivant.png" id="suivant" title="suivant"  name="pg" align="absmiddle" class="pg" />
                <img src="images/buttons/dernier.png" id="dernier" title="dernier"  name="pg" align="absmiddle" class="pg" />
			</td>
        </tr>
    </tfoot>
      </table>
      </form>
</div>
</div>
</body>
</html>