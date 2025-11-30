<?php
//-- router
$app->get('/transfer', 'getview')->name('transfer-view');
$app->post('/transfer', 'postview')->name('transfer-view');

$app->get('/transfer/export', 'exportdata')->name('transfer-view');

$app->get('/transfer/add', 'getadd')->name('transfer-insert');
$app->post('/transfer/add', 'postadd')->name('transfer-insert');

$app->get('/transfer/edit/:id', 'getedit')->name('transfer-update');
$app->post('/transfer/edit/:id', 'postedit')->name('transfer-update');

$app->post('/transfer/data', 'fetchdata')->name('transfer-view-query');
$app->post('/transfer/validate', 'validate')->name('novalidate');
$app->post('/transfer/query-insert', 'insertdata')->name('transfer-insert-query');
$app->post('/transfer/query-update', 'updatedata')->name('transfer-update-query');
$app->post('/transfer/query-delete', 'deletedata')->name('transfer-delete-query');
$app->post('/transfer/query-delete-selected-items', 'deleteSelectedItems')->name('room-delete-query');

$app->map('/transfer/popup-insert/:id', 'popup_insert')->via('POST', 'GET')->name('transfer-view');
$app->post('/transfer/query-insert-popup', 'insert_from_customer')->name('transfer-insert-query');
$app->post('/transfer/idgames-customer', 'idgames_customer')->name('transfer-insert-query');
$app->post('/transfer/game-transfer', 'game_transfer')->name('transfer-insert-query');

$app->map('/transfer/confirm/:id', 'confirm')->via('POST', 'GET')->name('transfer-view');
$app->post('/transfer/approval', 'approval')->name('transfer-update-query');

//-- controller
function postedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_transaksi', $id);
	
	$smarty->assign('data', $data);
	$smarty->display(basepath.'/modules/transfer/edit-transfer.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_transaksi', $id);
	
	$smarty->assign('data', $data);
	$smarty->assign('content', basepath.'/modules/transfer/edit-transfer.tpl');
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
	$obj->gruptransfer = $request->params('gruptransfer');
	$obj->transfername = $request->params('transfername');
	$obj->email = $obj->transfername;
	$obj->nama = $request->params('nama');
	$obj->telp = $request->params('telp');
	$obj->password = $request->params('password');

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

function updatedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$obj = izy::load('tb_transaksi', $request->params('id'));
	$obj->gruptransfer = $request->params('gruptransfer');
	$obj->transfername = $request->params('transfername');
	$obj->email = $obj->transfername;
	$obj->nama = $request->params('nama');
	$obj->telp = $request->params('telp');
	$obj->password = $request->params('password');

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

function validate(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$id = $request->params('id');


	$arrayToJs = array();
	$i = 0;
	
	$row = izy::findOne('tb_transaksi', 'email=?', array($request->params('transfername')));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'transfername';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "This name is already taken.!";
	}else{
		$arrayToJs[$i][0] = 'transfername';
		$arrayToJs[$i][1] = true;
	}
	
	echo json_encode($arrayToJs);	
};

function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->display(basepath.'/modules/transfer/add-transfer.tpl');
}

function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->assign('content', basepath.'/modules/transfer/add-transfer.tpl');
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
	$sql = "SELECT A.id, A.gameid, A.keterangan, A.tanggal, A.username, A.bank, A.approveby, A.produk, A.waktu, A.produk_transfer, A.gameid_transfer,
				IF(A.jumlah > 0 AND A.status = 1, 'approve', 'reject') as jenis_status, 
				IF(A.jumlah > 0, A.jumlah, A.jumlah_reject) AS jumlah ,  A.status
			FROM tb_transaksi A LEFT JOIN tb_produk C ON C.kode = A.produk
			WHERE A.jenis = 'transfer' $filter_query $filter_game $filter_kategory $filter_status
			ORDER BY A.id DESC ";
			
	$rs = $db->query($sql) or die($db->error);

	$jumlahdata = $rs->num_rows;
	$jumlahhalaman = ceil($jumlahdata / $barisdiinginkan);

	$databody = izy::getAll($sql.$limit_query);
	$datasetting["jumlahdata"] = $jumlahdata;
	$datasetting["jumlahhalaman"] = $jumlahhalaman;

	$result = array();
	$result['datahead'] = array();
	$result['datagame'] = $data_game;
	$result['choosegame'] = $pilih_game;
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
	$sql = "SELECT A.tanggal , A.username, A.produk as 'game asal', A.gameid as 'id game', A.produk_transfer as 'game transfer', A.gameid_transfer as 'id game transfer', CONCAT(A.bank,' / ',A.no_rekening) as 'bank / rekening', CONCAT(B.nama,' / ',B.rekening) as 'Bank Tujuan' , A.pesan as keterangan, A.jumlah , IF(A.jumlah > 0 AND A.status = 1, 'approve', 'reject') as jenis_status, A.approveby
			FROM tb_transaksi A LEFT JOIN tb_produk C ON C.kode = A.produk
			WHERE A.jenis = 'transfer' $filter_query $filter_game $filter_kategory $filter_status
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
	$smarty->display(basepath.'/modules/transfer/view-transfer.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$selectedgrup = $_REQUEST['datakatproduk'];
	$smarty->assign('selectedkatproduk', $selectedgrup);

	$smarty->assign('datakatproduk', fetchGrupkategori());
	$smarty->assign('content', basepath.'/modules/transfer/view-transfer.tpl');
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

	$app = \Slim\Slim::getInstance();
	$request = $app->request();


	$game_asal = $request->params('game_asal');

	$customer = izy::getRow("SELECT * FROM tb_customer WHERE id = ? ",array($id));
	$gamecustomer = izy::getAll("SELECT * FROM tb_gamecustomer WHERE username = ? AND game!='' ",array($customer['username']));
	$bank = izy::getAll("SELECT * FROM tb_bank WHERE golongan = ? ORDER BY id ASC",array($customer['golongan']));

	$id_game_customer = array();
	if($game_asal!="") $id_game_customer = izy::getAll("SELECT gameid FROM tb_gamecustomer WHERE username = ? AND game = ?",array($customer['username'],$id_game_customer));

	$smarty->assign("bankclient", $bank);
	$smarty->assign("data", $customer);
	$smarty->assign("id_game_customer", json_encode($id_game_customer));
	$smarty->assign('gamecustomer', $gamecustomer);
	$smarty->assign('dataproduk', get_all_produk());
	$smarty->display(basepath.'/modules/transfer/add-transfer-popup.tpl');
}

function insert_from_customer(){	
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$obj = izy::dispense('tb_transaksi');
	$obj->jenis = 'transfer';
	$obj->produk_transfer = $request->params('game_transfer');
	$obj->gameid_transfer = $request->params('idgames_transfer');
	$obj->username = $request->params('username');
	$obj->produk = $request->params('game_asal');
	$obj->gameid = $request->params('idgames');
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

function idgames_customer(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$username = $request->params('username');
	$gameid = $request->params('game_asal');
	$id_game_customer = array();
	if($gameid!="" && $username!="") $id_game_customer = izy::getAll("SELECT gameid FROM tb_gamecustomer 
																		WHERE gameid IS NOT NULL AND gameid!='' AND username = ? AND game = ? ",array($username,$gameid));
	
	echo json_encode($id_game_customer);
}

function game_transfer(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$username = $request->params('username');
	$tipe = $request->params('tipe');

	if($tipe == "baru"){
		$id_produk_kategori = izy::getAll("SELECT DISTINCT a.id_produk_kategori
									FROM tb_produk a LEFT JOIN tb_produk_kategori b ON a.id_produk_kategori = b.id  
									ORDER BY b.nama_kategori asc, a.nama asc");

		$dataproduk = array();
		foreach ($id_produk_kategori as $key => $value) {
			$produk = izy::getAll("SELECT a.id, a.kode,  a.nama, b.nama_kategori, a.logo, a.linkpage 
							 FROM tb_produk a LEFT JOIN tb_produk_kategori b ON a.id_produk_kategori = b.id  
							 WHERE a.id_produk_kategori = ? 
							 ORDER BY b.nama_kategori asc, a.nama asc",array($value['id_produk_kategori']));

			foreach ($produk as $awalan => $nilai) {
				array_push($dataproduk, $nilai);
			}
		}
	}else{
		$dataproduk = izy::getAll("SELECT A.id, A.gameid, B.kode, B.nama
								FROM tb_gamecustomer A JOIN tb_produk B ON A.game = B.kode
								WHERE A.username = ?
								ORDER BY B.nama ASC
								",array($username));
	}

	echo json_encode($dataproduk);
}

function confirm($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	$smarty = newSmarty();
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$approve = izy::getRow("SELECT * from tb_transaksi where id= ? ",array($id));

	$smarty->assign("approve", $approve);
	$smarty->display(basepath.'/modules/transfer/confirm-transfer.tpl');
}

function approval(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	$smarty = newSmarty();
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$status = $request->params('status');

	$transaksi = izy::findOne('tb_transaksi','id=?',array($request->params('id')));

	//-- tranfer sebagai withdraw ke hedtrans
	$obj = izy::dispense('tb_headtrans');
	$obj->username = $transaksi['username'];
	$obj->nofak = 'Transfer';
	$obj->games = $transaksi['produk'];
	$obj->tanggal = date('Y-m-d');
	$obj->waktu = date('G:i:s');
	
	$nilaitransfer = $jumlah_reject = 0;
	if ($status == "reject") {
		$jumlah_reject = $request->params('inputtransfer');
		$nilaitransfer = 0;
	} else {
		$nilaitransfer = $request->params('inputtransfer');
	}

	$obj->total = (int)$nilaitransfer;
	$obj->jenis = 'debet';
	$obj->idgames = $transaksi['gameid'];
	$obj->sumber = $transaksi['id'];
	$obj->keterangan = $request->params('keterangan');


	//-- jika tipe transfer ke game baru, maka create game customer baru
	$obj2 = izy::dispense('tb_gamecustomer');
	$obj2->username = $obj->username;
	$obj2->game = $transaksi['produk_transfer'];
	$obj2->transfer_dari = $request->params('id');
	$obj2->keterangan = "transfer dari ".$transaksi['transaksi'];


	//-- tranfer sebagai deposit ke hedtrans
	$obj3 = $obj;
	$obj3->games = $transaksi['gameid_transfer'];
	$obj3->jenis = 'kredit';
	$obj3->idgames = $transaksi['gameid_transfer'];


	$result = "";
	izy::begin();
	try {
		izy::exec("UPDATE tb_transaksi SET 
				status = ? ,jumlah = ?,jumlah_reject = ?,approveby = ?,approvedate = ?,keterangan = ? WHERE id = ?",
				array(1,
					$nilaitransfer,
					$jumlah_reject,
					$_SESSION['login_admin']['username'],
					$obj->tanggal." ".$obj->waktu,
					$obj->keterangan,
					$request->params('id')));

		if ($status != "reject"){
			izy::store($obj);
			izy::store($obj3);
		}
		if($transaksi['gameid'] == ""){
			izy::store($obj2);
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