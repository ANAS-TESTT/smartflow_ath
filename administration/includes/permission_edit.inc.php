<?php
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
extract($_GET);
$id=$idModif;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>:: ::||<?=APP_NAME;?>: permission || :: :: </title>
<script language="javascript">

$(function(){
$('#onglets').css('display', 'block');
$('#onglets').click(function(event) {
				var actuel = event.target;
				if (!/li/i.test(actuel.nodeName) || actuel.className.indexOf('actif') > -1) {
					//$(actuel).css('background','red');
					return;
				}
				$(actuel).addClass('actif').siblings().removeClass('actif');
				setDisplay();
			});
function setDisplay() {
		var modeAffichage;
		$('#onglets li').each(function(rang) {
			modeAffichage = $(this).hasClass('actif') ? '' : 'none';
			$('.item').eq(rang).css('display', modeAffichage);
		});
			}
setDisplay();

	
	$("[name=check]").click(function(){		

		ch=this.checked;
		id=this.id;
		profile=$("#leprofile").val();
		if(ch==true)
		$("."+id).removeAttr('disabled');
		else
		$("."+id).attr('disabled','true');
	
		$.post("administration/ajax/permission_edit.ajax.php", { ch : ch,id:id,profile:profile } , function(data){					
			if(data.erreur!=null && data.erreur!='')
			{
				$("#mss").css('color','red');
				$("#mss").empty().hide().append(data.erreur).fadeIn('slow');
			}else
			{
				$("#mss").css('color','gray');
				$("#mss").empty().hide().append(data.message).fadeIn('slow');
				
				}
		}, "json");

});
	$("[name=permission]").change(function(){		

		ch='true';
		id=this.id;
		profile=$("#leprofile").val();
		access=$(this).val();
		$.post("administration/ajax/permission_edit.ajax.php", { ch : ch,id:id,profile:profile,access:access } , function(data){					
			if(data.erreur!=null && data.erreur!='')
			{
				$("#mss").css('color','red');
				$("#mss").empty().hide().append(data.erreur).fadeIn('slow');
			}else
			{
				$("#mss").css('color','gray');
				$("#mss").empty().hide().append(data.message).fadeIn('slow');
				
				}
		}, "json");

});
	});
</script>
</head>

<body>

<div id="lesonglets">
<div style="height:25px;background: #FFFFFF;text-align: left">
<span id="mss" style="float:right"> </span>
<span id="sum_total" style="float:left;">
<input type="hidden" id="leprofile" value="<?=$id;?>">
<span style="width:170px;color:#555F41;padding-top: 3px;padding-bottom: 3px;padding-left: 5px;margin-right: 5px;">PROFILE</span>  &nbsp;:&nbsp;&nbsp;
<?php
$sql_p="SELECT nomProfile 
 FROM  profile
where id=".$id."
		   ";
		   //die($sql);
$rsp = mysql_query($sql_p);
$l=mysql_fetch_object($rsp);
echo $l->nomProfile;
?>
 </span>
 
</div>
	<ul id="onglets">
<?php
$sql_d="SELECT g.designation,g.id AS idG ,tri_groupe
 FROM  groupe g 
			
			order by g.tri_groupe
		   ";
		   //die($sql);
		$rs = mysql_query($sql_d);
		$nb=mysql_num_rows($rs);
	if($nb>0){
		while($menu=mysql_fetch_object($rs)){
			?>
		<li style="width: auto;padding-left:10px;padding-right:10px;" class="ong_click <?=($menu->tri_groupe==1)?'actif':''?>" id="<?=utf8_encode($menu->id);?>"><?=utf8_encode($menu->designation);?></li>
	<?php
		}
	}
			?>
	</ul>
	<div id="contenuu">
	<?php
		$rs = mysql_query($sql_d);
		while($menu=mysql_fetch_object($rs)){
			?>	
		<div class="item">
		  <table cellspacing="0" id="liste" style="width: 100%">
      <tr>
          <th colspan="2" style="width:10%;font-size:10px"></th>
          <th  style="width:60%;font-size:10px">Menu
          </th>
          <th  style="width:30%;font-size:10px">Droit</th>
      </tr>
      
      <tbody id="lesdonnees">
      <?php
      $sql="SELECT p.*
	  	FROM page p WHERE p.idGroupe=".$menu->idG;
		//echo $sql;
		$resultat=mysql_query($sql);
		$nbr=mysql_num_rows($resultat);
		if($nbr>0){
			$alt=0;
			while($menu=mysql_fetch_object($resultat)){
				//=============permission
				$sql_perm="SELECT * FROM profilePage WHERE pageId=".$menu->id." AND profileId=$id";
				$res_perm=mysql_query($sql_perm);
				if($perm=mysql_fetch_object($res_perm))
				{
					$chk='Checked="checked"';
					$type_permission=$perm->typePermission;
					}
				else{
					$chk='';
					$type_permission=10;
					}
				$alt++;
				if(fmod($alt,2)==0) $cl="pair"; else $cl="impair";
			?>
            
      <tr class="<?=$cl;?>">
          <td ><label for="<?=$menu->id;?>"><img src="images/<?=$menu->image;?>" style="width:18px;height:18px"></label></td>
          <td  ><input type="checkbox" class="check" name="check" <?=$chk;?> id="<?=$menu->id;?>"></td>
          <td style="text-align: left"><label for="<?=$menu->id;?>"><?=utf8_encode($menu->titrePage);?><?=($menu->groupe2!='')?' ('.$menu->groupe2.') ':''?></label></td>
          <td  >
          <select name="permission" id="perm<?=$menu->id;?>" class="<?=$menu->id;?>" <? if($type_permission==10) echo 'disabled="disabled"';?> style="width:auto">
              <option value="1" <?php if($type_permission==1) echo 'selected';?>>Ecrire</option>
              <option value="0" <?php if($type_permission==0) echo 'selected';?>>Lire</option>
		   </select>
          </td>
      </tr>
            <?php
			
			}
		}else{
	  ?>
     	<tr>
     		<td colspan="4" style="text-align:center;">
            	<img src="images/grid.task.gif" align="absmiddle" style="cursor:"> Aucun menu à afficher
            </td>
     	</tr>
        <?php
		}
		?>
        </tbody>
        
      </table>
		</div>
		<?php
		}
	?>
	</div>
</div>

</body>
</html>