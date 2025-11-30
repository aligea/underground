<?php
class TogelCtrl{
	static function view($kode){
		include_once basepath.'/libraries/class/classpage.php';

		$smarty = AppModules::init_smarty();

		$kode = str_replace('.html', '', $kode);

		$pasaran = izy::findOne('tb_pasaran', "kodepasaran=?", array($kode));
		if(!$pasaran->id){
			$app = \Slim\Slim::getInstance();
			$app->notFound();
		}

		$pasaran->jadwalhari = Helper::pembilang_jadwal_hari($pasaran->jadwalbuka);

		$url_tambahan="";

		$Paging = new PagedResults();
		$Paging->ResultsPerPage = 20;
		$Paging->LinksPerPage = 6;
		$Paging->PageVarName = "page";
		
		$endoffset = 0;
		if($_GET['page'] > 1){
			$endoffset = ($_GET['page'] * $Paging->ResultsPerPage) - $Paging->ResultsPerPage;
		}

		$limit_tanggal = date('Y-m-d');
		if(strtotime(date('Y-m-d '). $pasaran->jamtutup) > strtotime(date('Y-m-d H:i'))){
			$limit_tanggal = date('Y-m-d', strtotime("-1 day"));
		}

		$sql = "SELECT * FROM tb_periode 
			WHERE tanggal <= '$limit_tanggal' AND id_pasaran = '$pasaran->id' 
			ORDER BY tanggal DESC ";
		$db = mysqliConnection();
		$rs = $db->query($sql) or die($db->error);
		$Paging->TotalResults = $rs->num_rows;
		$db = $rs = null;
		$sqllimit = sprintf($sql.'LIMIT %d,%d', $endoffset, $Paging->ResultsPerPage);
		$datatogel = izy::getAll($sqllimit);

		$smarty->assign('pasaran', $pasaran);
		$smarty->assign("statuspagination", 1);
		$smarty->assign("InfoArray", $Paging->InfoArray());
		$smarty->assign("url_tambahan", $url_tambahan);
		$smarty->assign('datatogel', $datatogel);
		$smarty->display(basepath."/templates/$smarty->path_user/hasiltogel.tpl");
	}
}
?>