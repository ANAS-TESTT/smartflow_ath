<style type="text/css">
	#menu_centre {
		vertical-align: middle !important;
	}
</style>
<table id="listeDeMenu" cellpadding="8" cellspacing="8">
         <?php
		 $sql="SELECT p.* FROM page p JOIN profilePage pp ON p.id=pp.pageId
			WHERE pp.profileId=".$_SESSION['util_gda_profile']."
		  	ORDER BY p.id
		   ";
		   //die($sql);
		$result = mysql_query($sql);
		$nbre=mysql_num_rows($result);
	if($nbre>0){
		$i=0;
		while($menu=mysql_fetch_object($result)){
			$i++;
			if($i==1) echo '<tr>';
			if($menu->inclue=='Oui')
			$pg=URL_APP.'index.php?nop='.$menu->id.'&no='.$menu->idGroupe;
			else
			$pg=URL_APP.$menu->module."/".$menu->nomPage."?no=".$menu->id;
				
			echo '<td class="element" id="'.$pg.'"> 
			<img src="images/'.$menu->image.'" align="left" style="width:32px;height:32px;margin-right:12px;margin-bottom:8px;opacity:0.7"/>
			<span style="font-weight:500">'.trim($menu->titrePage).'</span> </td>';
			if($i==4) {echo '</tr>';$i=0;}
			}
		//============completer la ligne
		$rest=4-$i;
		if($rest>0) {
			for($j=1;$j<=$rest;$j++){
				echo '<td >  </td>';
				}
			
				echo '</tr>';
			}
		//=================end ligne
	}
	else{
		?>
        <tr>
                         <td align="center" id="messageP"> Pas de menu à afficher!!</td>
         </tr>
		<?php
		}
		 ?>
  </table>
