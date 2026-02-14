<div id="MenuVertical" >
	<div id="monmenu">
	<ul id="mbmcpebul_table" class="mbmcpebul_menulist css_menu" style="height: 20px;">

			<?php
	//===================== groupe de page
	 $sql="SELECT g.designation,g.id AS idG 
	 FROM page p JOIN profilePage pp ON p.id=pp.pageId
	 JOIN groupe g ON g.id=p.idGroupe
				WHERE pp.profileId=".$_SESSION['util_gda_profile']."

				GROUP BY g.designation,idG
				order by tri_groupe
			   ";
			   //die($sql);
			$result = mysql_query($sql);
			$nbre=mysql_num_rows($result);
	if($nbre>0){
			$i=0;
			while($groupe=mysql_fetch_object($result)){
	?>
			<li class="topitem spaced_li"><div class="buttonbg gradient_button gradient27" ><div class="arrow"><a class="button_2"  href="#"><?=utf8_encode($groupe->designation);?></a></div></div>
					 <ul class="gradient_menu gradient95">
			<?php
			//================== les pages sans groupe2

		 $sql_autre="SELECT DISTINCT p.* FROM page p JOIN profilePage pp ON p.id=pp.pageId
				WHERE pp.profileId=".$_SESSION['util_gda_profile']."
				AND p.idGroupe=".$groupe->idG."
				AND (p.groupe2 is null or p.groupe2='')
				order by p.tri
			   ";
			$rs_autre= mysql_query($sql_autre);
			$nb_autre=mysql_num_rows($rs_autre);
		if($nb_autre>0){
			while($menu_autre=mysql_fetch_object($rs_autre)){  
			if($menu_autre->inclue=='Oui')
				{
			?>
			<li class="gradient_menuitem gradient31 first_item"><a class="" href="<?=URL_APP.'index.php?nop='.trim($menu_autre->id);?>&no=<?=$menu_autre->idGroupe;?>"><?=trim(utf8_encode($menu_autre->titrePage));?></a></li>

				<?php
				}else{
				?>


			 <li class="gradient_menuitem gradient31 first_item"><a href="<?=URL_APP.$menu_autre->module."/".$menu_autre->nomPage."?no=".$menu_autre->id;?>"><?=trim(utf8_encode($menu_autre->titrePage));?></a></li>

				<?php
				}

			}

			}
		//======================== les  pages avec champs groupe2
		$sql_gd="SELECT DISTINCT p.groupe2 FROM page p JOIN profilePage pp ON p.id=pp.pageId
				WHERE pp.profileId=".$_SESSION['util_gda_profile']."
				AND p.idGroupe=".$groupe->idG."
				AND (p.groupe2 is not null AND p.groupe2<>'')
				order by p.tri
			   ";
			$rs_gd = mysql_query($sql_gd);
			$nb_gd=mysql_num_rows($rs_gd);
		if($nb_gd>0){
			while($menu_gd=mysql_fetch_object($rs_gd)){  

			?>
			<li class="gradient_menuitem gradient31 first_item"><a class="with_arrow" ><?=trim(utf8_encode($menu_gd->groupe2));?></a>
			<ul class="gradient_menu gradient33">

				<?php
		//=================== les sous-menu
		$sql_det="SELECT DISTINCT p.* FROM page p JOIN profilePage pp ON p.id=pp.pageId
				WHERE pp.profileId=".$_SESSION['util_gda_profile']."
				AND p.groupe2='".$menu_gd->groupe2."'			
				ORDER BY p.tri ASC
			   ";
					$rs_det = mysql_query($sql_det);
			$nb_det=mysql_num_rows($rs_det);
		if($nb_det>0){
			while($menu_det=mysql_fetch_object($rs_det)){ ?>
		   <li class="gradient_menuitem gradient31 first_item last_item"><a href="<?=URL_APP.'index.php?nop='.$menu_det->id;?>&no=<?=$menu_det->idGroupe;?>"><?=trim(utf8_encode($menu_det->titrePage));?></a></li>
			<?php
			}
		}

			?>
			</ul>      
			</li>
			<?php
			}
		}

		   ?>

		</ul>
		</li>
		<?php
			}
	}
		?>
	   </ul>
	   </div>
</div>
	
<!-------------------- POP UP------------------->
<div id='box-background'>
<div id='box-display'>
<div id="box-titre">
<span id="titre-box">
</span>
<div id='box-button-close'>
<img src="<?=URL_APP?>images/fermer.png">
</div></div>
<div id="pop-contenu">
</div>
</div>
</div>
<!---------------------------------------------->
	