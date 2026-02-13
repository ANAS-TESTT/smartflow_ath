<?php
function int2str($a){

	if ($a<0) return 'moins '.int2str(-$a);
	if ($a<17){
		switch ($a){
			case 0: return 'zero';
			case 1: return 'un';
			case 2: return 'deux';
			case 3: return 'trois';
			case 4: return 'quatre';
			case 5: return 'cinq';
			case 6: return 'six';
			case 7: return 'sept';
			case 8: return 'huit';
			case 9: return 'neuf';
			case 10: return 'dix';
			case 11: return 'onze';
			case 12: return 'douze';
			case 13: return 'treize';
			case 14: return 'quatorze';
			case 15: return 'quinze';
			case 16: return 'seize';
		}
	} else if ($a<20){
		return 'dix-'.int2str($a-10);
	} else if ($a<100){
		if ($a%10==0){
			switch ($a){
				case 20: return 'vingt';
				case 30: return 'trente';
				case 40: return 'quarante';
				case 50: return 'cinquante';
				case 60: return 'soixante';
				case 70: return 'soixante-dix';
				case 80: return 'quatre-vingt';
				case 90: return 'quatre-vingt-dix';
			}
		} else if ($a<70){
			return int2str($a-$a%10).' '.int2str($a%10);
		} else if ($a<80){
			return int2str(60).' '.int2str($a%20);
		} else{
			return int2str(80).' '.int2str($a%20);
		}
	} else if ($a==100){
		return 'cent';
	} else if ($a<200){
		return int2str(100).' '.int2str($a%100);
	} else if ($a<1000){
		return int2str((int)($a/100)).' '.int2str(100).' '.int2str($a%100);
	} else if ($a==1000){
		return 'mille';
	} else if ($a<2000){
		return int2str(1000).' '.int2str($a%1000).' ';
	} else if ($a<1000000){
		return int2str((int)($a/1000)).' '.int2str(1000).' '.int2str($a%1000);
	}  
	//on pourrait pousser pour aller plus loin, mais c'est sans interret pour ce projet, et pas interessant, c'est pas non plus compliqué...
}
function chifre_en_lettre($montant, $devise1='', $devise2='')
{
	if(empty($devise1)) $dev1='Dirhams';
	else $dev1=$devise1;
	if(empty($devise2)) $dev2='Centimes';
	else $dev2=$devise2;
	$valeur_entiere=intval($montant);
	$valeur_decimal=intval(round($montant-intval($montant), 2)*100);
	$dix_c=intval($valeur_decimal%100/10);
	$cent_c=intval($valeur_decimal%1000/100);
	$unite[1]=$valeur_entiere%10;
	$dix[1]=intval($valeur_entiere%100/10);
	$cent[1]=intval($valeur_entiere%1000/100);
	$unite[2]=intval($valeur_entiere%10000/1000);
	$dix[2]=intval($valeur_entiere%100000/10000);
	$cent[2]=intval($valeur_entiere%1000000/100000);
	$unite[3]=intval($valeur_entiere%10000000/1000000);
	$dix[3]=intval($valeur_entiere%100000000/10000000);
	$cent[3]=intval($valeur_entiere%1000000000/100000000);
	$chif=array('', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf', 'dix', 'onze', 'douze', 'treize', 'quatorze', 'quinze', 'seize', 'dix sept', 'dix huit', 'dix neuf');
		$secon_c='';
		$trio_c='';
	for($i=1; $i<=3; $i++){
		$prim[$i]='';
		$secon[$i]='';
		$trio[$i]='';
		if($dix[$i]==0){
			$secon[$i]='';
			$prim[$i]=$chif[$unite[$i]];
		}
		else if($dix[$i]==1){
			$secon[$i]='';
			$prim[$i]=$chif[($unite[$i]+10)];
		}
		else if($dix[$i]==2){
			if($unite[$i]==1){
			$secon[$i]='vingt et';
			$prim[$i]=$chif[$unite[$i]];
			}
			else {
			$secon[$i]='vingt';
			$prim[$i]=$chif[$unite[$i]];
			}
		}
		else if($dix[$i]==3){
			if($unite[$i]==1){
			$secon[$i]='trente et';
			$prim[$i]=$chif[$unite[$i]];
			}
			else {
			$secon[$i]='trente';
			$prim[$i]=$chif[$unite[$i]];
			}
		}
		else if($dix[$i]==4){
			if($unite[$i]==1){
			$secon[$i]='quarante et';
			$prim[$i]=$chif[$unite[$i]];
			}
			else {
			$secon[$i]='quarante';
			$prim[$i]=$chif[$unite[$i]];
			}
		}
		else if($dix[$i]==5){
			if($unite[$i]==1){
			$secon[$i]='cinquante et';
			$prim[$i]=$chif[$unite[$i]];
			}
			else {
			$secon[$i]='cinquante';
			$prim[$i]=$chif[$unite[$i]];
			}
		}
		else if($dix[$i]==6){
			if($unite[$i]==1){
			$secon[$i]='soixante et';
			$prim[$i]=$chif[$unite[$i]];
			}
			else {
			$secon[$i]='soixante';
			$prim[$i]=$chif[$unite[$i]];
			}
		}
		else if($dix[$i]==7){
			if($unite[$i]==1){
			$secon[$i]='soixante et';
			$prim[$i]=$chif[$unite[$i]+10];
			}
			else {
			$secon[$i]='soixante';
			$prim[$i]=$chif[$unite[$i]+10];
			}
		}
		else if($dix[$i]==8){
			if($unite[$i]==1){
			$secon[$i]='quatre-vingts et';
			$prim[$i]=$chif[$unite[$i]];
			}
			else {
			$secon[$i]='quatre-vingt';
			$prim[$i]=$chif[$unite[$i]];
			}
		}
		else if($dix[$i]==9){
			if($unite[$i]==1){
			$secon[$i]='quatre-vingts et';
			$prim[$i]=$chif[$unite[$i]+10];
			}
			else {
			$secon[$i]='quatre-vingts';
			$prim[$i]=$chif[$unite[$i]+10];
			}
		}
		if($cent[$i]==1) $trio[$i]='cent';
		else if($cent[$i]!=0 || $cent[$i]!='') $trio[$i]=$chif[$cent[$i]] .' cents';
	}
	
	
$chif2=array('', 'dix', 'vingt', 'trente', 'quarante', 'cinquante', 'soixante', 'soixante-dix', 'quatre-vingts', 'quatre-vingts dix');
	$secon_c=$chif2[$dix_c];
	if($cent_c==1) $trio_c='cent';
	else if($cent_c!=0 || $cent_c!='') $trio_c=$chif[$cent_c] .' cents';
	
	if(($cent[3]==0 || $cent[3]=='') && ($dix[3]==0 || $dix[3]=='') && ($unite[3]==1)) 
		echo $trio[3]. '  ' .$secon[3]. ' ' . $prim[3]. ' million ';
	else if(($cent[3]!=0 && $cent[3]!='') || ($dix[3]!=0 && $dix[3]!='') || ($unite[3]!=0 && $unite[3]!=''))
		echo $trio[3]. ' ' .$secon[3]. ' ' . $prim[3]. ' millions ';
	else
		echo $trio[3]. ' ' .$secon[3]. ' ' . $prim[3];
	
	if(($cent[2]==0 || $cent[2]=='') && ($dix[2]==0 || $dix[2]=='') && ($unite[2]==1)) 
		echo ' mille ';
	else if(($cent[2]!=0 && $cent[2]!='') || ($dix[2]!=0 && $dix[2]!='') || ($unite[2]!=0 && $unite[2]!=''))
		echo $trio[2]. ' ' .$secon[2]. ' ' . $prim[2]. ' mille ';
	else
		echo $trio[2]. ' ' .$secon[2]. ' ' . $prim[2];
	
	echo $trio[1]. ' ' .$secon[1]. ' ' . $prim[1];
	
	echo ' '. $dev1 .' ' ;
/*	
	if(($cent_c=='0' || $cent_c=='') && ($dix_c=='0' || $dix_c==''))
		echo '';
	else
		echo $trio_c. ' ' .$secon_c. ' ' . $dev2;
*/
$test=explode('.',$montant);
if(intval($test[1])>0){
echo (int2str($test[1]).' '.$dev2);
}	
}
