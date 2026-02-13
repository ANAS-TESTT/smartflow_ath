<?php
class permission
{
	private $page;
	private $profile;
	public function __construct($_page,$_profile){
		$this->page=$_page;
		$this->profile=$_profile;
		
		}
	function getPermission(){
		$resultat=mysql_query("SELECT * FROM profilePage
									WHERE profileId=".$this->profile." 
									AND pageId=".$this->page);
		if($perm=mysql_fetch_object($resultat))
		{
			return $perm->typePermission;
			}//=======if resultat
		return 'no';
		}//======get permission
	}
?>