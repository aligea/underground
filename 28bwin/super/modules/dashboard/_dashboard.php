<?php
//-- router
$app->map('/dashboard', 'DashboardCtrl::view_dashboard')
	->via('POST', 'GET')
	->name('novalidate');
$app->map('/dashboard/fetch-member', 'DashboardCtrl::fetch_member')
	->via('POST', 'GET')
	->name('novalidate');
$app->map('/dashboard/check-member', 'DashboardCtrl::check_member')
	->via('POST', 'GET')
	->name('novalidate');
$app->map('/dashboard/fetch-deposit', 'DashboardCtrl::fetch_deposit')
	->via('POST', 'GET')
	->name('novalidate');
$app->map('/dashboard/check-deposit', 'DashboardCtrl::check_deposit')
	->via('POST', 'GET')
	->name('novalidate');
$app->map('/dashboard/check-withdraw', 'DashboardCtrl::check_withdraw')
	->via('POST', 'GET')
	->name('novalidate');
$app->map('/dashboard/fetch-withdraw', 'DashboardCtrl::fetch_withdraw')
	->via('POST', 'GET')
	->name('novalidate');
class DashboardCtrl{
	static function fetch_member(){
		$result = array();

		//-- ambil total member
		$row = izy::getRow("SELECT COUNT(id) as jumlahmember
			FROM tb_customer");
		$result['jumlahmember'] = $row['jumlahmember'];

		//-- fetch 5 last member
		$result['databody'] = izy::getAll("SELECT id, email, username, nama, tgldaftar, 
			bank, nama_rekening, no_rekening  
			FROM tb_customer 
			ORDER BY id DESC 
			LIMIT 0,5");
		echo json_encode($result);
	}
	static function check_deposit(){
		$row = izy::getRow("SELECT COUNT(id) as jumlah_pending_depo
			FROM tb_transaksi
			WHERE jumlah > 0 AND jenis='deposit' AND status != '1' 
			ORDER BY status ASC,  id DESC ");
		echo json_encode($row);
	}
	static function check_member(){
		$row = izy::getRow("SELECT COUNT(id) as total_member
			FROM tb_customer
			");
		echo json_encode($row);
	}
	static function check_withdraw(){
		$row = izy::getRow("SELECT COUNT(id) as jumlah_pending_withdraw
			FROM tb_transaksi
			WHERE jumlah > 0 AND jenis='withdraw' AND status != '1' 
			ORDER BY status ASC,  id DESC ");
		echo json_encode($row);
	}
	static function fetch_deposit(){
		$result = array();

		//-- ambil jumlah depo pending
		$row = izy::getRow("SELECT COUNT(id) as jumlah_pending_depo
			FROM tb_transaksi
			WHERE jumlah > 0 AND jenis='deposit' AND status != '1' 
			ORDER BY status ASC,  id DESC ");
		$result['jumlah_pending_depo'] = $row['jumlah_pending_depo'];

		//-- fetch depo pending
		$result['databody'] = izy::getAll("SELECT id, tanggal, username, bank, no_rekening, 
			nama_rekening, jumlah, status 
			FROM tb_transaksi
			WHERE jumlah > 0 AND jenis='deposit' AND status != '1' 
			ORDER BY status ASC,  id DESC 
			LIMIT 0,5");
		echo json_encode($result);
	}
	static function fetch_withdraw(){
		$result = array();

		//-- ambil jumlah wd pending
		$row = izy::getRow("SELECT COUNT(id) as jumlah_pending_wd
			FROM tb_transaksi
			WHERE jumlah > 0 AND jenis='withdraw' AND status != '1' 
			ORDER BY status ASC,  id DESC ");
		$result['jumlah_pending_wd'] = $row['jumlah_pending_wd'];

		//-- fetch wd pending
		$result['databody'] = izy::getAll("SELECT id, tanggal, username, bank, no_rekening, 
			nama_rekening, jumlah, status 
			FROM tb_transaksi
			WHERE jumlah > 0 AND jenis='withdraw' AND status != '1' 
			ORDER BY status ASC,  id DESC 
			LIMIT 0,5");
		echo json_encode($result);
	}
	static function view_dashboard(){
		require_once basepath.'/libraries/smarty/Smarty.class.php';

		$app = \Slim\Slim::getInstance();
		$request = $app->request();
		$method = strtolower($request->getMethod());
		$smarty = newSmarty();

		$data = array();

		//-- jumlah member
		$row = izy::getRow("SELECT COUNT(id) as jumlahmember
			FROM tb_customer");
		$data['jumlahmember'] = $row['jumlahmember'];

		//-- jumlah depo
		$row = izy::getRow("SELECT SUM(jumlah) as jumlahdepo 
			FROM tb_transaksi 
			WHERE jenis='deposit' AND status = 1 ");
		$data['jumlahdepo'] = $row['jumlahdepo'];

		//-- jumlah wd
		$row = izy::getRow("SELECT SUM(jumlah) as jumlahwd 
			FROM tb_transaksi 
			WHERE jenis='withdraw' AND status = 1 ");
		$data['jumlahwd'] = $row['jumlahwd'];

		$smarty->assign('data', $data);

		if($method == 'get'){
			$smarty->assign('content', basepath.'/modules/dashboard/post-dashboard.tpl');
			$smarty->display(basepath."/modules/main.tpl");
		}else{
			$smarty->display(basepath.'/modules/dashboard/post-dashboard.tpl');
		}		
	}
}

?>