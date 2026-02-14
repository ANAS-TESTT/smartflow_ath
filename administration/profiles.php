<script language="javascript">
$(function(){
	chercher(1,"");	
$("#search").submit(function(){
		chercher('1','');
		return false;
		});
$("#lesdonnees").on("click","[name=listeMenus]",function(){
		cl=this.id;
		modifPermissions(cl);			
	});
$("#lesdonnees").on("click","[name=Modifier]",function(){
			cl=this.id;
			modifProfile(cl);
		});
$("#lesdonnees").on("click","[name=Supprimer]",function(){
	id=this.id;
		$.confirm({
			text:'<strong style="color:red;">Attention</strong><br>Voulez vous vraiment supprimer le profile : '+this.alt+'?',
			confirm:function(button){
				
		$.post("administration/ajax/profiles.ajax.php", 
		{idSupp:id} , 
		function(data){
		if(data.erreur!=null && data.erreur!="" ){
			messageBox(data.erreur,'../images/err.png','err');
		}	
		else {
			messageBox(data.message,'../images/valide.png','information');
			chercher(1,"");
			}
		},"json");	
			}})//====Confirm
	
	});
$("#ajout").click(function(){
	popup_small('AJOUT PROFILE',"administration/includes/add_profile.inc.php",'page');
		//}
	});
});
function chercher(page,tri){
		rnom=$("#rnom").val();
		loadingTable(10,'Patientez svp ..','images/ajax.loader.gif','#lesdonnees');
		$.post("administration/ajax/profiles_list.ajax.php",
		{page:page,Tri:tri,rnom:rnom},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				messageBox(data.erreur,'../images/err.png','err');
				}
			else{
				if(data.nbrePages!=null && data.nbrePages!='')
					{
						pagination(data.nbrePages,data.pageCourante);
						$("#pages").empty().append(data.lespages).hide().fadeIn('slow');
						}
				$("#nbreEnr").empty().append(data.nbreEnre).hide().fadeIn('slow');
				$("#lesdonnees").empty().append(data.lignes).hide().fadeIn('slow');
				
				$("#pages").empty().append(data.lespages).hide().fadeIn('slow');
				
				}
			
			},"json");
	
	}
function modifProfile(id){
	popup_small('MODIFICATION PROFILE',"administration/includes/add_profile.inc.php?idModif="+id,'page');
	}
function modifPermissions(id){
	afficher_pop('Modification permission',"administration/includes/permission_edit.inc.php?idModif="+id,'page');
	
	}
</script>
<div id="corp">
<div id="letitre">
        <div id="title">
           <?=titrePage($_GET['nop']);?> [ <span id="nbreEnr"> </span> ]
        </div> 
        <div id="ajout" class="button  adroite">
            <img src="images/add.png" align="absmiddle" style="margin-right:5px"> Ajouter
        </div>
</div>
   <table width="100%"  id="liste" cellspacing="0">
      <tr>
          <th width="30%" class="trier" id="nomProfile" scope="ASC">Nom profile</th>
          <th width="65%">observation</th>
          <th width="40" colspan="3" >&nbsp;</th>
      </tr>
      <form name="search" id="search" method="post">
      <tr>
          <td width="30%"><input type="text" id="rnom" name="rnom"></td>
          <td >&nbsp;</td>
          <td width="40" colspan="3"><input src="images/loop.gif" type="image" title="Rechercher" class="btn btn-default"></td>
      </tr>
      </form>
      <tbody id="lesdonnees">
     	<tr>
     		<td colspan="4" style="text-align:center;">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun profile à afficher
            </td>
     	</tr>
        </tbody>
        <tfoot>
       <tr>
          <td colspan="5"  style="text-align:center;border-top:1px dotted #000;padding-left:50px;padding-right:50px;">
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
</div>