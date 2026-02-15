<?php
ob_start();
session_start();
include('config.inc.php');
extract($_GET);
?>
				<option value="">   </option>
                <?php
					$query_remplir=mysql_query("SELECT s.*
									FROM section s
									WHERE
									famille = '".$famille."'
									AND code_dne='".$_SESSION['util_gda_code_dne']."'
									ORDER BY cod
									");
					
					while($remplir=mysql_fetch_object($query_remplir)){
						if(@$s==$remplir->cod) $sel='selected="selected"'; else $sel='';
				?>
                	<option value="<?=$remplir->cod;?>" <?=$sel;?>><?=$remplir->cod.' '.$remplir->lib;?></option>
				<?php
					}
				?>
