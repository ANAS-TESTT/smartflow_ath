<div class="titre_menu" id="parametrage">
<?php 
$sql_tt="SELECT pic,designation FROM groupe
			WHERE id=".$_GET['no'];
			$res = mysql_query($sql_tt);
			if($don=mysql_fetch_object($res)){
		?><img src="<?="images/".$don->pic;?>" style="vertical-align:middle;margin-right:3px;width:24px">
		<?php 
		echo $don->designation;		
		}
?>
</div>
<div id="lesmenus">
    <?php
    
	
		$sql="SELECT p.* FROM page p JOIN profilePage pp ON p.id=pp.pageId
			WHERE pp.profileId=".$_SESSION['util_gda_profile']."
			AND p.idGroupe=".$_GET['no']."
		  	ORDER BY tri
		   ";
		
		   //die($sql);
		$result = mysql_query($sql);
		$nbre=mysql_num_rows($result);
	if($nbre>0){
		$i=0;
		while($menu=mysql_fetch_object($result)){
			
			if($_GET['nop']==$menu->id) $class=' activec'; else $class='';
			if($menu->inclue=='Oui')
			{
			echo '<div class="titre '.$class.'" > 
			<img src="images/'.$menu->image.'" align="absmiddle" style="width:18px"/>
			<a href="index.php?nop='.$menu->id.'&no='.$menu->idGroupe.'">'.trim(utf8_encode($menu->titrePage)).'</a> </div>';
			}else{
				echo '<div class="titre '.$class.'"> 
			<img src="images/'.$menu->image.'" align="absmiddle" style="width:18px"/>
			<a  href="'.URL_APP.$menu->module."/".$menu->nomPage."?no=".$menu->id.'">'.trim(utf8_encode($menu->titrePage)).'</a> </div>';
			}
			}
		
		}
	$b=13-$nbre;
	if($b>0){
		$h=$b*30;
			echo '<div style="height:'.$h.'px" >&nbsp;</div>';
			
		}
	?>  
  </div> 
      
 
      