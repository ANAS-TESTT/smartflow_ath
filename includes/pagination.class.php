<?php
class pagination
{
	private $nbrInstances;
	private $pageEncour;
	private $nbrLignes;
	private $nbrPages;
	private $limit;
	private $lespages;
	public function __construct($_nbrInstances,$_nbrLignes,$_pageEncour){
		
		$this->nbrInstances=$_nbrInstances;
		$this->pageEncour=$_pageEncour;
		$this->nbrLignes=$_nbrLignes;
		$nbrePages=ceil($_nbrLignes/$_nbrInstances);
		$this->nbrPages=$nbrePages;
		$debut=($_pageEncour*$_nbrInstances)-$_nbrInstances;
		$this->limit=" LIMIT ".$debut.", ".$_nbrInstances;
		for($i=1;$i<=$nbrePages;$i++){
			if($i==$_pageEncour) $sel='selected="selected"'; else $sel='';
			$this->lespages.='<option value="'.$i.'" '.$sel.' >'.$i.'</option>';
			}
		}
	//=============================LIRE LES ATTRIBUTS PRIVE

	public function __get($attribut)
	{
		if(isset($attribut)) //VERIFIER SI L'ATTRIBUT EXISTE
		{
			return $this->$attribut;	
		}
	}

//============================

	function getNbrPage(){
		
		
		}//======get getNbrPage
	}
?>