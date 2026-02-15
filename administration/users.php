<script language="javascript">
// JavaScript Document
chercher(1,"");
$(function(){
	
$("#search").submit(function(){
		chercher('1','');
		return false;
		});
$("#ajout").click(function(){
	afficher_pop('MODIFICATION UTILISATEUR',"administration/includes/add_user.inc.php?",'page');
	});
	
$("#lesdonnees").on("click","[name=Modifier]",function(){
			cl=this.id;
			modifUser(cl);
		});
$("#lesdonnees").on("click","[name=Supprimer]",function(){
	id=this.id;
		$.confirm({
			text:'<strong style="color:red;">Attention</strong><br>Voulez vous vraiment supprimer l\'utilisateur : '+this.alt+'?',
			confirm:function(button){
		$.post("administration/ajax/users.ajax.php", 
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
$(".actualiser").change(function(){
		chercher('1','');
	});
});
function chercher(page,tri){
		rnom=$("#rnom").val();
		rlogin=$("#rlogin").val();
		remail=$("#remail").val();
		rprofile=$("#rprofile").val();
		rdepartement=$("#rdepartement").val();
		rdesactive=$("#rdesactive").val();
		rste=$("#rste").val();
		loadingTable(10,'Patientez svp ..','images/ajax.loader.gif','#lesdonnees');
		$.post("administration/ajax/users_list.ajax.php",
		{page:page,Tri:tri,rnom:rnom,rlogin:rlogin,remail:remail,
		 rprofile:rprofile,rste:rste,rdepartement:rdepartement,rdesactive:rdesactive},
		function(data){
			if(data.erreur!=null && data.erreur!='')
			{
				messageBox(data.erreur,'images/err.png','err');
			}	
			else {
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
function modifUser(id){
	afficher_pop('MODIFICATION UTILISATEUR',"administration/includes/add_user.inc.php?idModif="+id,'page');
	
	}
</script>
<div id="corp">
<div style="width:100%">
        <div id="title">
            <?=titrePage($_GET['nop']);?> [ <span id="nbreEnr"> </span> ]
        </div> 
        <div id="ajout" class="button adroite">
            <img src="images/add.png" align="absmiddle" style="margin-right:5px"> Ajouter
        </div>
</div>
   <table width="100%"  id="liste" cellspacing="0">
      <tr>
          <th style="width:15%;" class="trier" id="nom" scope="ASC">Nom complet</th>
          <th style="width:15%;" class="trier" id="login" scope="ASC">Login</th>
          <th style="width:15%;" class="trier" id="email" scope="ASC">Email</th>
          <th style="width:15%;"  class="trier" id="profile" scope="ASC">Profile</th>
          <th style="width:15%;"  class="trier" id="soc" scope="ASC">Societe</th>
          <th style="width:15%;"  class="trier" id="departement" scope="ASC">Département</th>
           <th style="width:3%;"  class="trier" id="desactive" scope="ASC">inactif</th>   
           <th  style="width:3%;"  class="trier" id="supp" scope="ASC">S.Admin</th>      
          <th width="20" colspan="2" ></th>
      </tr>
      <form name="search" id="search" method="post">
      <tr>
          <td><input type="text" id="rnom" name="rnom" style="width:98%"></td>
          <td ><input type="text" id="rlogin" name="rlogin" style="width:98%"></td>
          <td ><input type="text" id="remail" name="remail" style="width:98%"></td>
          <td ><input type="text" id="rprofile" name="rprofile" style="width:98%"></td>
          <td ><input type="text" id="rste" name="rste" style="width:98%"></td>
          <td   >
          <select name="rdepartement"  class="actualiser" id="rdepartement" style="width:98%">
              <option value="">  </option>
              <?php
					$query_dep=mysql_query("SELECT p.*
									FROM departement p
									ORDER BY designation
									");
					
					while($departement=mysql_fetch_object($query_dep)){
				?>
              <option value="<?=$departement->id;?>" >
                <?=$departement->designation;?>
              </option>
              <?php
					}
				?>
            </select></td>
          <td ><select name="rdesactive" class="actualiser"  id="rdesactive" style="width:98%">
              <option value="">  </option>
              <option value="1" >Oui</option>
              <option value="0" >Non</option>
            </select></td>  <td ></td>
          <td width="20" colspan="2"><input src="images/loop.gif" type="image" title="Rechercher" class="btn btn-default"></td>
      </tr>
      </form>
      <tbody id="lesdonnees">
     	<tr>
     		<td colspan="10" style="text-align:center;">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun utilisateur à afficher
            </td>
     	</tr>
        </tbody>
        
        <tfoot>
       <tr>
          <td colspan="10"  style="text-align:center;border-top:1px dotted #000;padding-left:50px;padding-right:50px;">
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

</div>
	
</body>
</html>