<?php
//-- router 
$app->get('/deposit', 'getview')->name('deposit-view');
$app->post('/deposit', 'postview')->name('deposit-view');

$app->get('/deposit/export', 'exportdata')->name('deposit-view');

$app->get('/deposit/add', 'getadd')->name('deposit-insert');
$app->post('/deposit/add', 'postadd')->name('deposit-insert');

$app->get('/deposit/edit/:id', 'getedit')->name('deposit-update');
$app->post('/deposit/edit/:id', 'postedit')->name('deposit-update');

$app->post('/deposit/data', 'fetchdata')->name('deposit-view-query');
$app->post('/deposit/validate', 'validate')->name('novalidate');
$app->post('/deposit/query-insert', 'insertdata')->name('deposit-insert-query');
$app->post('/deposit/query-update', 'updatedata')->name('deposit-update-query');
$app->post('/deposit/query-delete', 'deletedata')->name('deposit-delete-query');
$app->post('/deposit/query-delete-selected-items', 'deleteSelectedItems')->name('room-delete-query');

$app->map('/deposit/popup-insert/:id', 'popup_insert')->via('POST', 'GET')->name('deposit-view');
$app->post('/deposit/query-insert-popup', 'insert_from_customer')->name('deposit-insert-query');

$app->map('/deposit/confirm/:id', 'confirm')->via('POST', 'GET')->name('deposit-view');
$app->post('/deposit/approval', 'approval')->name('deposit-update-query');

//-- controller
function postedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$jenis = 'Deposit';

	$row_transaksi = izy::findOne('tb_transaksi','id = ? AND jenis = ?',array($id,$jenis));
	$username = $row_transaksi['username']; //ambil username
	$row_customer = izy::getRow("SELECT * FROM tb_customer WHERE username = ? ",array($username));
	$gamecustomer = izy::getAll("SELECT * FROM tb_gamecustomer WHERE username = ? ",array($username));
	$rowbank = izy::getAll("SELECT * FROM tb_bank WHERE golongan = ? ORDER BY id ASC",array($row_customer['golongan']));

	//-- penyesuaian
	$str_status = 'pending';
	if((int)$row_transaksi['jumlah'] > 0 && $row_transaksi['status'] == 1)$str_status = 'approved';
	if((int)$row_transaksi['jumlah_reject'] > 0 && $row_transaksi['status'] == 0)$str_status = 'rejected';
	$temp_jumlah = ((int)$row_transaksi['jumlah'] > (int)$row_transaksi['jumlah_reject']) ? (int)$row_transaksi['jumlah'] : (int)$row_transaksi['jumlah_reject'];

	$smarty->assign('temp_jumlah', $temp_jumlah);
	$smarty->assign('str_status', $str_status);
	$smarty->assign("bankclient", $rowbank);
	$smarty->assign('gamecustomer', $gamecustomer);
	$smarty->assign('row_customer', $row_customer);
	$smarty->assign('data', $row_transaksi);

	$smarty->display(basepath.'/modules/deposit/edit-deposit.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$jenis = 'Deposit';

	$row_transaksi = izy::findOne('tb_transaksi','id = ? AND jenis = ?',array($id,$jenis));
	$username = $row_transaksi['username']; //ambil username
	$row_customer = izy::getRow("SELECT * FROM tb_customer WHERE username = ? ",array($username));
	$gamecustomer = izy::getAll("SELECT * FROM tb_gamecustomer WHERE username = '$username' ");
	$rowbank = izy::getAll("SELECT * FROM tb_bank WHERE golongan = '".$row_customer['golongan']."' ORDER BY id ASC");

	//-- penyesuaian
	$str_status = 'pending';
	if((int)$row_transaksi['jumlah'] > 0 && $row_transaksi['status'] == 1)$str_status = 'approved';
	if((int)$row_transaksi['jumlah_reject'] > 0 && $row_transaksi['status'] == 0)$str_status = 'rejected';
	$temp_jumlah = ((int)$row_transaksi['jumlah'] > (int)$row_transaksi['jumlah_reject']) ? (int)$row_transaksi['jumlah'] : (int)$row_transaksi['jumlah_reject'];

	$smarty->assign('temp_jumlah', $temp_jumlah);
	$smarty->assign('str_status', $str_status);
	$smarty->assign("bankclient", $rowbank);
	$smarty->assign('gamecustomer', $gamecustomer);
	$smarty->assign('row_customer', $row_customer);
	$smarty->assign('data', $row_transaksi);
	$smarty->assign('content', basepath.'/modules/deposit/edit-deposit.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
		izy::exec('delete from tb_transaksi where id=?', array($dataid));	
		
		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}
function deleteSelectedItems(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();
	izy::begin();
	try {
		$dataid = $request->params('dataid');
		foreach ($dataid as $key => $value) {
			izy::exec('delete from tb_transaksi where id=?', array($value));
		}
		
		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}
function insertdata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$obj = izy::dispense('tb_transaksi');
	$obj->sumber = 1;
	$obj->jenis = 'Deposit';
	$obj->produk = '';
	$obj->username = $request->params('email');
	$obj->captcha = $request->params('captcha');
	$obj->jumlah = $request->params('jumlah');
	$obj->nama = $request->params('username');
	$obj->bank = $request->params('bank');
	$obj->nama_rekening = $request->params('akun');
		$nomorakun1 = $request->params('nomorakun1');
		$nomorakun2 = $request->params('nomorakun2');
		$nomorakun3 = $request->params('noakun');
	$obj->no_rekening = $nomorakun1."-".$nomorakun2."-".$nomorakun3;

	$sqlperiode=izy::getAll("SELECT * from tb_periode order by id desc limit 0,1");

	$obj->periode = $rowperiode[0]['periode'];
	$obj->tanggalperiode = $rowperiode[0]['tanggal'];

	$result = "";
	izy::begin();
	try {
		izy::store($obj);
		izy::commit();

		//kirim email

		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}

function updatedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();
	$id = $request->params('id');

	$obj = izy::load('tb_transaksi', $id);
	$obj->id = $id;
	$obj->bank = $request->params('bank');
	$obj->gameid = $request->params('gameid');
	$obj->jumlah = $request->params('jumlah');
	$obj->jumlah_reject = $request->params('jumlah_reject');
	$obj->keterangan = $request->params('keterangan');
	$obj->nama_rekening = $request->params('nama_rekening');
	$obj->no_rekening = $request->params('no_rekening');
	$obj->pesan = $request->params('pesan');
	$obj->produk = $request->params('produk');
	$str_status = $request->params('str_status');
	$obj->tanggal =  date('Y-m-d', strtotime($request->params('tanggal')));
	$obj->tujuan = $request->params('tujuan');
	$obj->username = $request->params('username');
	$obj->waktu = $request->params('waktu');

	//-- ambil data transaksi
	$row_transaksi = izy::getRow("SELECT * FROM tb_transaksi WHERE id = ? AND jenis = 'deposit' ",array($id));
	$str_status_transaksi = 'pending';
	if((int)$row_transaksi['jumlah'] > 0 && $row_transaksi['status'] == 1){
		$str_status_transaksi = 'approved';
	}
	if((int)$row_transaksi['jumlah_reject'] > 0 && $row_transaksi['status'] == 0){
		$str_status_transaksi = 'rejected';
	}

	//-- penyesuaian
	$update_by = $_SESSION['login_admin']['username'];
	$update_on = date('Y-m-d G:i:s');
	$obj->approveby = $row_transaksi['approveby'];
	$obj->approvedate = $row_transaksi['approvedate'];
	$obj->status = $row_transaksi['status'];
	$is_perubahan_status = false;

	if($str_status != $str_status_transaksi){
		$is_perubahan_status = true;
		switch ($str_status) {
			case 'pending':
				$obj->approveby = "";
				$obj->approvedate = "";
				$obj->status = '';
				break;

			case 'approved':
				$obj->approveby = $update_by;
				$obj->approvedate = $update_on;
				$obj->status = '1';
				break;

			case 'rejected':
				$obj->approveby = $update_by;
				$obj->approvedate = $update_on;
				$obj->status = '0';
				break;
		}
	}

	$result = "";
	izy::begin();
	try {
		$data_id = izy::store($obj);
		izy::exec('DELETE FROM tb_headtrans WHERE sumber = ?', array($id));

		//-- insert data headtrans jika di approve
		$sumber = $row_transaksi['id'];
		$idgames = $row_transaksi['gameid'];
		$nofak = 'Deposit';
		$games = $row_transaksi['produk'];
		$waktu = date('G:i:s');
		$total = (int)$jumlah;
		$jenis = 'kredit';
		$bank_tujuan = $row_transaksi['tujuan'];

		if ($str_status == "approved") {
			izy::exec('INSERT INTO tb_headtrans
			(username, nofak, games, tanggal, waktu, total, jenis, idgames, sumber, bank_tujuan, keterangan) 
			values(:username, :nofak, :games, :tanggal, :waktu, :total, :jenis, :idgames, :sumber, :bank_tujuan, :keterangan)',
			array(':username'=>$obj->username , ':nofak'=>$nofak , ':games'=>$games , ':tanggal'=>$obj->tanggal , ':waktu'=>$waktu ,
			':total'=>$total , ':jenis'=>$jenis , ':idgames'=>$idgames , ':sumber'=>$sumber , ':bank_tujuan'=>$bank_tujuan , ':keterangan'=>$obj->keterangan));
		}

		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}

function validate(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$id = $request->params('id');


	$arrayToJs = array();
	$i = 0;
	
	$row = izy::findOne('tb_gamecustomer', 'username=? AND gameid = ?' , array($request->params('username'),$request->params('gameid')));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'gameid';
		$arrayToJs[$i][1] = true;
	}else{
		$arrayToJs[$i][0] = 'gameid';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = 'ID games tidak valid';
	}
	
	echo json_encode($arrayToJs);	
};

function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->assign('datakatproduk', fetchGrupkategori());
	$smarty->display(basepath.'/modules/deposit/add-deposit.tpl');
}

function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->assign('datakatproduk', fetchGrupkategori());
	$smarty->assign('content', basepath.'/modules/deposit/add-deposit.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchdata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$barisdiinginkan = $request->params('jumlahbaris');
	$filterdata = $request->params('pilihfilter');
	$halaman = $request->params('halaman');
	$cari = $request->params('cari');
	$pilih_status = $request->params('pilih_status');
	$pilih_game =  $request->params('pilih_game');
	$catid = $request->params('pilih_kategori');

	$filter_kategory = "";
	if($catid != ''){
		$data_game  = izy::getAll("SELECT id, kode, nama FROM tb_produk WHERE id_produk_kategori = '$catid' ORDER BY nama ASC");
		$filter_kategory =  " AND C.id_produk_kategori = '$catid' ";
	}

	$filter_query = "";
		if($filterdata != ""){
			$filter_query = " AND A.$filterdata LIKE '%$cari%' ";
		}
		if($filterdata == "saldo >" || $filterdata == "saldo <"){
			$filter_query = " AND A.$filterdata $cari ";
		}

	$limitmulai = ($halaman == 1) ? 0 : ($halaman * $barisdiinginkan) - $barisdiinginkan;
	$limit_query = "LIMIT $limitmulai," . $barisdiinginkan;

	$filter_game = "";
	if($pilih_game != ""){
		$filter_game = " AND C.id = '$pilih_game' ";
	}

	$filter_status  = "";
	if($pilih_status != ""){
		switch ($pilih_status) {
			case 'pending':
				$filter_status = " AND A.status <> 1";
				break;
			case 'approve':
				$filter_status = " AND A.status = 1 AND A.jumlah_reject = 0";
				break;
			case 'reject':
				$filter_status = " AND A.status = 1 AND A.jumlah_reject > 0";
				break;
			default:
				$filter_status  = "";
				break;
		}
	}

	$db = mysqliConnection();
	$sql = "SELECT A.gameid, A.keterangan, A.pesan, A.id, A.tanggal, A.username, A.bank, A.no_rekening, IF(A.jumlah > 0 AND A.status = 1, 'approve', 'reject') as jenis_status, IF(A.jumlah > 0, A.jumlah, A.jumlah_reject) AS jumlah, A.approveby, A.status, A.produk, A.waktu, B.nama as banktujuan, B.rekening as rekeningtujuan
			FROM tb_transaksi A LEFT JOIN tb_bank B ON A.tujuan = B.id LEFT JOIN tb_produk C ON C.kode = A.produk
			WHERE A.jenis = 'deposit' $filter_query $filter_game $filter_kategory $filter_status
			ORDER BY A.id DESC ";
	$rs = $db->query($sql) or die($db->error);

	$jumlahdata = $rs->num_rows;
	$jumlahhalaman = ceil($jumlahdata / $barisdiinginkan);

	$databody = izy::getAll($sql.$limit_query);
	$datasetting["jumlahdata"] = $jumlahdata;
	$datasetting["jumlahhalaman"] = $jumlahhalaman;

	$result = array();
	$result['datahead'] = array();
	$result['choosegame'] = $pilih_game;
	$result['datagame'] = $data_game;
	$result['databody'] = $databody;
	$result['datasetting'] = $datasetting;

	echo json_encode($result);
}

function exportdata(){
	require_once basepath.'/libraries/class/export-xls.class.php';

	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$filterdata = $_REQUEST['pilihfilter'];
	$cari = $_REQUEST['cari'];
	$pilih_status = $request->params('pilih_status');
	$pilih_game =  $request->params('pilih_game');
	$catid = $request->params('pilih_kategori');

	$filter_kategory = "";
	if($catid != ''){
		$data_game  = izy::getAll("SELECT id, kode, nama FROM tb_produk WHERE id_produk_kategori = '$catid' ORDER BY nama ASC");
		$filter_kategory =  " AND C.id_produk_kategori = '$catid' ";
	}

	$filter_query = "";
		if($filterdata != ""){
			$filter_query = " AND A.$filterdata LIKE '%$cari%' ";
		}
		if($filterdata == "saldo >" || $filterdata == "saldo <"){
			$filter_query = " AND A.$filterdata $cari ";
		}


	$filter_game = "";
	if($pilih_game != ""){
		$filter_game = " AND C.id = '$pilih_game' ";
	}

	$filter_status  = "";
	if($pilih_status != ""){
		switch ($pilih_status) {
			case 'pending':
				$filter_status = " AND A.status <> 1";
				break;
			case 'approve':
				$filter_status = " AND A.status = 1 AND A.jumlah_reject = 0";
				break;
			case 'reject':
				$filter_status = " AND A.status = 1 AND A.jumlah_reject > 0";
				break;
			default:
				$filter_status  = "";
				break;
		}
	}

	$db = mysqliConnection();
	$sql = "SELECT A.tanggal , A.username, A.produk, A.gameid, CONCAT(A.bank,' / ',A.no_rekening) as 'bank / rekening', CONCAT(B.nama,' / ',B.rekening) as 'Bank Tujuan' , A.pesan as keterangan, A.jumlah , IF(A.jumlah > 0 AND A.status = 1, 'approve', 'reject') as jenis_status, A.approveby
			FROM tb_transaksi A LEFT JOIN tb_bank B ON A.tujuan = B.id LEFT JOIN tb_produk C ON C.kode = A.produk, A.jumlah
			WHERE A.jenis = 'deposit' $filter_query $filter_game $filter_kategory $filter_status
			ORDER BY A.id DESC ";
	$rs = $db->query($sql) or die($db->error);

	$filename = $_REQUEST['namafile'];
	$filename = ($filename == "") ? "export.xls" : $filename.'.xls';
	$xls = new ExportXLS($filename);
	$kolom = array();

	$i = 0;
	while ($rowfield = $rs->fetch_field()) {
		$kolom[$i] = $rowfield->name;
		$i++;
	}

	//-- head
	$xls -> addHeader($kolom);

	//-- body/data
	$data = array();
	$i = $j = 0;
	while ($rowdata = $rs->fetch_assoc()) {
		for ($i = 0; $i < count($kolom); $i++) {
			$data[$j][$kolom[$i]] = $rowdata[$kolom[$i]];
		}

		$xls-> addRow($data[$j]);
		$j++;
	}

	$db = $rs = null;

	//-- output
	$xls -> sendFile();
}

function postview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();


	$selectedgrup = $_REQUEST['datakatproduk'];
	$smarty->assign('selectedkatproduk', $selectedgrup);

	$smarty->assign('datakatproduk', fetchGrupkategori());
	$smarty->display(basepath.'/modules/deposit/view-deposit.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$selectedgrup = $_REQUEST['datakatproduk'];
	$smarty->assign('selectedkatproduk', $selectedgrup);



	$smarty->assign('datakatproduk', fetchGrupkategori());
	$smarty->assign('content', basepath.'/modules/deposit/view-deposit.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchGrupkategori(){
	return izy::getAll("SELECT A.*
		FROM tb_produk_kategori A
		ORDER BY A.nama_kategori ASC");
}

//untuk popup
function popup_insert($id){ 
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	$smarty = newSmarty();

	$customer = izy::getRow("SELECT * FROM tb_customer WHERE id = ? ",array($id));
	$bank = izy::getAll("SELECT * FROM tb_bank WHERE golongan = ? ORDER BY id ASC",array($customer['golongan']));
	$gamecustomer = izy::getAll("SELECT * FROM tb_gamecustomer WHERE username = ?",array($customer['username']));

	$smarty->assign("bankclient", $bank);
	$smarty->assign("data", $customer);
	$smarty->assign("gamecustomer", $gamecustomer);
	$smarty->display(basepath.'/modules/deposit/add-deposit-popup.tpl');
}

function insert_from_customer(){	
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$obj = izy::dispense('tb_transaksi');
	$obj->jenis = 'Deposit';
	$obj->username = $request->params('username');
	$obj->tujuan = $request->params('tujuan');
	$obj->produk = $request->params('game');
	$obj->gameid = $request->params('gameid');
	$obj->jumlah = $request->params('jumlah');
	$obj->pesan = $request->params('pesan');
	$obj->waktu = date('G:i:s');
	$obj->tanggal = date('Y-m-d');

	$customer = izy::findOne("tb_customer","id=?",array($request->params('id')));
	$obj->nama = $customer['nama'];
	$obj->bank = $customer['bank'];
	$obj->nama_rekening = $customer['nama_rekening'];
	$obj->no_rekening = $customer['no_rekening'];


	$result = "";
	izy::begin();
	try {
		izy::store($obj);
		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}

function confirm($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	$smarty = newSmarty();
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$transaksi = izy::getRow("SELECT A.*, B.nama as banktujuan, B.rekening as rekeningtujuan, B.atas_nama as atas_nama_tujuan
							FROM tb_transaksi A LEFT JOIN tb_bank B ON A.tujuan = B.id 
							WHERE A.id = ? ",array($id));

	/*
	$datadepo = izy::getAll("SELECT A.*,  SUM(jumlah) as totalapprove, SUM(jumlah_reject) as totalreject 
								FROM tb_transaksi A
								WHERE A.username = ? AND A.jenis='deposit' AND A.approveby !='' 
								ORDER BY A.id DESC 
								LIMIT 5", array($transaksi['username']));
	
	foreach ($datadepo as $key => $value) {
		if ($value['jumlah'] == 0) {
			$datadepo[$key]["jumlah"] = $value['jumlah_reject'];
			$datadepo[$key]["status"] = "reject";
		} else {
			$datadepo[$key]["jumlah"] = $value['jumlah'];
			$datadepo[$key]["status"] = "approve";
		}
	}
	*/
	
	$transdepo = (object)$transaksi;
	$sql = "SELECT * 
	FROM tb_transaksi
	WHERE jenis = 'deposit' AND approveby !='' AND username='$transdepo->username'
	ORDER BY id DESC
	LIMIT 5 ";
	$history_depo = izy::getAll($sql);

	$totalreject = $transaksi['totalreject'];
	$totalapprove = $transaksi['totalapprove'];

	$smarty->assign('history_depo', $history_depo);

	$smarty -> assign("totalreject", $totalreject);
	$smarty -> assign("totalapprove", $totalapprove);
	$smarty -> assign("datadepo", $datadepo);
	$smarty -> assign("approve", $transaksi);
	$smarty->assign("data", $data);
	$smarty->display(basepath.'/modules/deposit/confirm-deposit.tpl');
}

function approval(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	$smarty = newSmarty();
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$status = $request->params('status');

	$transaksi = izy::findOne('tb_transaksi','id=?',array($request->params('id')));

	$obj = izy::dispense('tb_headtrans');
	$obj->username = $transaksi['username'];
	$obj->nofak = 'deposit';
	$obj->games = $transaksi['produk'];
	$obj->tanggal = date('Y-m-d');
	$obj->waktu = date('G:i:s');
	
	$nilaidepo = $jumlah_reject = 0;
	if ($status == "reject") {
		$jumlah_reject = $request->params('inputdepo');
		$nilaidepo = 0;
	} else {
		$nilaidepo = $request->params('inputdepo');
	}

	$obj->total = (int)$nilaidepo;
	$obj->jenis = 'kredit';
	$obj->idgames = $transaksi['gameid'];
	$obj->sumber = $transaksi['id'];
	$obj->bank_tujuan = $transaksi['tujuan'];
	$obj->keterangan = $request->params('keterangan');
	$obj->approvedate = date('Y-m-d G:i:s');

	izy::exec("UPDATE tb_transaksi SET 
				status = ? ,jumlah = ?,jumlah_reject = ?,approveby = ?,approvedate = ?,keterangan = ? WHERE id = ?",
				array(1,
					$nilaidepo,
					$jumlah_reject,
					$_SESSION['login_admin']['username'],
					$tanggal." ".$waktu,
					$obj->keterangan,
					$request->params('id')));

	$result = "";
	izy::begin();
	try {
		if ($status != "reject"){
			izy::store($obj);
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