<?php
class TogelCtrl{
	static function view(){
		include_once basepath.'/libraries/class/classpage.php';

		$smarty = AppModules::init_smarty();
		$Paging = new PagedResults();
		$Paging->ResultsPerPage = 20;
		$Paging->LinksPerPage = 6;
		$Paging->PageVarName = "page";
		$url_tambahan="";

		$endoffset = 0;
		if($_GET['page'] > 1){
			//$endoffset = ($_GET['page'] - 1) * $Paging->ResultsPerPage;
			$endoffset = ($_GET['page'] * $Paging->ResultsPerPage) - $Paging->ResultsPerPage;
		}

		$Paging->TotalResults = Togel_Model::get_total_row();
		$datatogel = Togel_Model::fetch_togel($endoffset, $Paging->ResultsPerPage);
		
		$smarty->assign("statuspagination", 1);
		$smarty->assign("InfoArray", $Paging->InfoArray());
		$smarty->assign("url_tambahan", $url_tambahan);
		$smarty->assign('datatogel', $datatogel);
		$smarty->display(basepath."/templates/$smarty->path_user/hasiltogel.tpl");
	}
}
?>