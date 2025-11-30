<?php
//-- router
$app->map('/pasaran', 'PasaranCtrl::view')->via('POST', 'GET')->name('pasaran-view');
$app->map('/pasaran/add', 'PasaranCtrl::add')->via('POST', 'GET')->name('pasaran-insert');
$app->map('/pasaran/edit/:id', 'PasaranCtrl::edit')->via('POST', 'GET')->name('pasaran-edit');


$app->post('/pasaran/data', 'PasaranCtrl::fetchdata')->name('pasaran-view-query');
$app->post('/pasaran/validate', 'PasaranCtrl::validate')->name('novalidate');
$app->post('/pasaran/query-insert', 'PasaranCtrl::insertdata')->name('pasaran-insert-query');
$app->post('/pasaran/query-update', 'PasaranCtrl::updatedata')->name('pasaran-update-query');

$app->post('/pasaran/query-delete', 'PasaranCtrl::deletedata')->name('pasaran-delete-query');
$app->post('/pasaran/query-delete-selected-items', 'PasaranCtrl::deleteSelectedItems')->name('pasaran-delete-query');



//-- controller
class PasaranCtrl{
	static function view(){
		require_once basepath.'/libraries/smarty/Smarty.class.php';

		$app = \Slim\Slim::getInstance();
		$smarty = newSmarty();
	
		if($app->request->isAjax()){
			$smarty->display(basepath.'/modules/pasaran/view-pasaran.tpl');
		}else{
			$smarty->assign('content', basepath.'/modules/pasaran/view-pasaran.tpl');
			$smarty->display(basepath."/modules/main.tpl");
		}	
	}

	static function add(){
		require_once basepath.'/libraries/smarty/Smarty.class.php';

		$app = \Slim\Slim::getInstance();

		$smarty = newSmarty();

		$smarty->assign('datadaerah', izy::find('tb_daerah'));
	
		if($app->request->isAjax()){
			$smarty->display(basepath.'/modules/pasaran/add-pasaran.tpl');
		}else{
			$smarty->assign('content', basepath.'/modules/pasaran/add-pasaran.tpl');
			$smarty->display(basepath."/modules/main.tpl");
		}
	}
	static function edit($id){
		require_once basepath.'/libraries/smarty/Smarty.class.php';

		$app = \Slim\Slim::getInstance();

		$smarty = newSmarty();

		$smarty->assign('data', izy::load('tb_pasaran', $id));

		$smarty->assign('datadaerah', izy::find('tb_daerah'));
	
		if($app->request->isAjax()){
			$smarty->display(basepath.'/modules/pasaran/edit-pasaran.tpl');
		}else{
			$smarty->assign('content', basepath.'/modules/pasaran/edit-pasaran.tpl');
			$smarty->display(basepath."/modules/main.tpl");
		}
	}
	
	static function validate(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		$id = $request->params('id');

		$arrayToJs = array();
		$i = 0;
		
		$row = izy::findOne('tb_pasaran', 
			'kodepasaran=?', 
			array($request->params('kodepasaran')));
		
		if($row->id >0 && $row->id != $id){
			$arrayToJs[$i][0] = 'kodepasaran';
			$arrayToJs[$i][1] = false;
			$arrayToJs[$i][2] = "This code is already taken.!";
		}else{
			$arrayToJs[$i][0] = 'kodepasaran';
			$arrayToJs[$i][1] = true;
		}

		echo json_encode($arrayToJs);	
	}

	static function insertdata(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		$obj = izy::dispense('tb_pasaran');
		$obj->kodepasaran = $request->params('kodepasaran');
		$obj->daerah = $request->params('daerah');
		$obj->jambuka = $request->params('jambuka');
		$obj->jamtutup = $request->params('jamtutup');	
		$obj->nama = $request->params('nama');	
		$obj->selisih_waktu = $request->params('selisih_waktu');
		$obj->jumlahangka = $request->params('jumlahangka');	
		$obj->jadwalbuka = json_encode($request->params('jadwalbuka'));	


		$result = "";
		izy::begin();
		try {
			$data_id = izy::store($obj);
			
			izy::commit();
			$result = 'berhasil';
		} catch(Exception $e) {
			izy::rollback();
			$result = $e->getMessage();
		}
		echo $result;
	}

	static function updatedata(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		$obj = izy::load('tb_pasaran', $request->params('id'));
		$obj->kodepasaran = $request->params('kodepasaran');
		$obj->daerah = $request->params('daerah');
		$obj->jambuka = $request->params('jambuka');
		$obj->jamtutup = $request->params('jamtutup');	
		$obj->nama = $request->params('nama');	
		$obj->selisih_waktu = $request->params('selisih_waktu');
		$obj->jumlahangka = $request->params('jumlahangka');
		$obj->jadwalbuka = json_encode($request->params('jadwalbuka'));
		$obj->counter = $request->params('counter');

		$result = "";
		izy::begin();
		try {
			$data_id = izy::store($obj);
			
			izy::commit();
			$result = 'berhasil';
		} catch(Exception $e) {
			izy::rollback();
			$result = $e->getMessage();
		}
		echo $result;
	}

	static function fetchdata(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		$barisdiinginkan = $request->params('jumlahbaris');
		$filterdata = $request->params('pilihfilter');
		$halaman = $request->params('halaman');
		$cari = $request->params('cari');

		$limitmulai = ($halaman == 1) ? 0 : ($halaman * $barisdiinginkan) - $barisdiinginkan;
		$limit_query = "LIMIT $limitmulai," . $barisdiinginkan;
		$filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";

		$db = mysqliConnection();
		$sql = "SELECT * 
		FROM tb_pasaran A
		WHERE A.id IS NOT NULL $filter_query
		ORDER BY A.kodepasaran ASC
		";
		
		$rs = $db->query($sql) or die($db->error);

		$jumlahdata = $rs->num_rows;
		$jumlahhalaman = ceil($jumlahdata / $barisdiinginkan);

		$databody = izy::getAll($sql.$limit_query);
		$datasetting["jumlahdata"] = $jumlahdata;
		$datasetting["jumlahhalaman"] = $jumlahhalaman;

		//-- penyesuaian data
		foreach ($databody as $key => $value) {
			$databody[$key]['jadwalhari'] = pembilang_jadwal_hari($databody[$key]['jadwalbuka']);
		}

		$result = array();
		$result['datahead'] = array();
		$result['databody'] = $databody;
		$result['datasetting'] = $datasetting;
		echo json_encode($result);
	}

	static function deletedata(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		$dataid = $request->params('id');
		$result = "";
		izy::begin();
		try {
			izy::exec('delete from tb_pasaran where id=?', array($dataid));	
			
			izy::commit();
			$result = 'berhasil';
		} catch(Exception $e) {
			izy::rollback();
			$result = $e->getMessage();
		}
		echo $result;
	}

	static function deleteSelectedItems(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();
		izy::begin();
		try {
			$dataid = $request->params('dataid');
			foreach ($dataid as $key => $value) {
				izy::exec('delete from tb_pasaran where id=?', array($value));
			}
			
			izy::commit();
			$result = 'berhasil';
		} catch(Exception $e) {
			izy::rollback();
			$result = $e->getMessage();
		}
		echo $result;
	}

	static function detail($id){
		require_once basepath.'/libraries/smarty/Smarty.class.php';

		$smarty = newSmarty();

		$main = izy::load('tb_transaksi_pasaran', $id);
		$sqldetail = "SELECT A.*,
		B.kode_pengirim, B.kode_penerima, 
		B.tanggal , B.daerah_tujuan, B.nama_barang, B.jumlah_koli, B.jumlah_berat, B.total_ongkos 
		FROM tb_transaksi_pasaran_detail A 
		INNER JOIN tb_transaksi_pengiriman B ON A.kode_pengiriman = B.kode_pengiriman 
		WHERE kode_pasaran=? ";
		$data_detail = izy::getAll($sqldetail, array($main['kode_pasaran']));

		$data = array();
		$data['main'] = $main;
		$data['detail'] = $data_detail;

		$smarty->assign('data', $data);
		$smarty->display(basepath.'/modules/pasaran/detail-pasaran.tpl');
	}

	static function print_pasaran($id){
		require_once basepath.'/libraries/smarty/Smarty.class.php';

		$smarty = newSmarty();

		$main = izy::load('tb_transaksi_pasaran', $id);
		$sqldetail = "SELECT A.*,
		B.kode_pengirim, B.kode_penerima, 
		B.tanggal , B.daerah_tujuan, B.nama_barang, B.jumlah_koli, B.jumlah_berat, B.total_ongkos 
		FROM tb_transaksi_pasaran_detail A 
		INNER JOIN tb_transaksi_pengiriman B ON A.kode_pengiriman = B.kode_pengiriman 
		WHERE kode_pasaran=? ";
		$data_detail = izy::getAll($sqldetail, array($main['kode_pasaran']));

		$data = array();
		$data['main'] = $main;
		$data['detail'] = $data_detail;

		$smarty->assign('data', $data);
		$smarty->display(basepath.'/modules/pasaran/print-pasaran.tpl');
	}

	static function print_invoice($id){
		require_once basepath.'/libraries/smarty/Smarty.class.php';
		$smarty = newSmarty();

		$sqldetail = "SELECT DISTINCT(A.kode_penerima) , A.* FROM tb_penerima_barang A 
						INNER JOIN tb_transaksi_pengiriman B ON A.kode_penerima = B.kode_penerima 
						INNER JOIN tb_transaksi_pasaran_detail C ON C.kode_pengiriman = B.kode_pengiriman 
						INNER JOIN tb_transaksi_pasaran D ON D.kode_pasaran = C.kode_pasaran
						WHERE D.id = ?
						";
		$data_penerima = izy::getAll($sqldetail, array($id));
		foreach ($data_penerima as $key => $value) {
			$invoice = izy::getAll("SELECT A.*,
									B.kode_pengirim, B.kode_penerima, 
									B.tanggal , B.daerah_tujuan, B.nama_barang, B.jumlah_koli, B.jumlah_berat, B.total_ongkos 
									FROM tb_transaksi_pasaran_detail A 
									INNER JOIN tb_transaksi_pengiriman B ON A.kode_pengiriman = B.kode_pengiriman 
									INNER JOIN tb_transaksi_pasaran C ON A.kode_pasaran = C.kode_pasaran
									WHERE C.id=? AND B.kode_penerima = ? 
									",array($id,$value['kode_penerima']));
		}

		d($data_penerima);
		$smarty->assign('data', $data);
		$smarty->display(basepath.'/modules/pasaran/print-invoice.tpl');
	}

}

function postedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_transaksi_pasaran', $id);
	$data_detail = izy::getAll("SELECT A.* , B.tanggal , B.daerah_tujuan, B.nama_barang, B.jumlah_koli FROM tb_transaksi_pasaran_detail A 
								INNER JOIN tb_transaksi_pengiriman B ON A.kode_pengiriman = B.kode_pengiriman 
								WHERE kode_pasaran=?", array($data['kode_pasaran']));
	
	$smarty->assign('data', $data);
	$smarty->assign('data_detail', $data_detail);
	$smarty->assign('jenis_pengiriman',get_jenis_pengiriman());
	$smarty->display(basepath.'/modules/pasaran/edit-pasaran.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_transaksi_pasaran', $id);
	$data_detail = izy::getAll("SELECT A.* , B.tanggal , B.daerah_tujuan, B.nama_barang, B.jumlah_koli FROM tb_transaksi_pasaran_detail A 
								INNER JOIN tb_transaksi_pengiriman B ON A.kode_pengiriman = B.kode_pengiriman 
								WHERE kode_pasaran=?", array($data['kode_pasaran']));
	
	$smarty->assign('data', $data);
	$smarty->assign('data_detail', $data_detail);
	$smarty->assign('jenis_pengiriman',get_jenis_pengiriman());
	$smarty->assign('content', basepath.'/modules/pasaran/edit-pasaran.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function updatedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$obj = izy::load('tb_transaksi_pasaran', $request->params('id'));
	$obj->tanggal = date('Y-m-d', strtotime($request->params('tanggal')));
	$obj->nama_supir = $request->params('nama_supir');
	$obj->platmobil = $request->params('plat');
	$obj->jenis_pengiriman = $request->params('jenis_pengiriman');
	$obj->keterangan = $request->params('keterangan');
	$obj->updateby = json_encode(array('by'=>$_SESSION['login_admin']['username'], 'on'=>date('Y-m-d G:i:s')));
	$kode_pengiriman = $request->params('kode_pengiriman');

	$result = "";
	izy::begin();
	try {
		$data_id = izy::store($obj);
		izy::exec('delete from tb_transaksi_pasaran_detail where kode_pasaran=?', array($obj->kode_pasaran));
		$i = 1;
		foreach ($kode_pengiriman as $key => $value) {
			$pasaran_detail = izy::dispense('tb_transaksi_pasaran_detail');
			$pasaran_detail->kode_pasaran = $obj->kode_pasaran;
			$pasaran_detail->alias = $obj->kode_pasaran."_".$i;
			$pasaran_detail->kode_pengiriman = $value;
			
			izy::store($pasaran_detail);
			$i++;
		}

		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;

}



?>