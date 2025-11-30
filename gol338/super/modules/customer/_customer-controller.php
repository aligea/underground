<?php
//-- router
$app->get('/customer', 'getview')->name('customer-view');
$app->post('/customer', 'postview')->name('customer-view');

$app->get('/customer/export', 'exportdata')->name('customer-view');

$app->get('/customer/add', 'getadd')->name('customer-insert');
$app->post('/customer/add', 'postadd')->name('customer-insert');

$app->get('/customer/edit/:id', 'getedit')->name('customer-update');
$app->post('/customer/edit/:id', 'postedit')->name('customer-update');

$app->post('/customer/data', 'fetchdata')->name('customer-view-query');
$app->post('/customer/validate', 'validate')->name('novalidate');
$app->post('/customer/query-insert', 'insertdata')->name('customer-insert-query');
$app->post('/customer/query-update', 'updatedata')->name('customer-update-query');
$app->post('/customer/query-delete', 'deletedata')->name('customer-delete-query');
$app->post('/customer/query-delete-selected-items', 'deleteSelectedItems')->name('room-delete-query');

$app->map('/customer/game/:id', 'view_game_customer')->via('POST', 'GET')->name('customer-view');

//-- controller
function postedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_customer', $id);
	$datagolongan =  izy::getAll("SELECT DISTINCT golongan FROM tb_bank ORDER BY golongan DESC");
	

	$smarty->assign('datagolongan', $datagolongan);
	$smarty->assign('data', $data);
	$smarty->display(basepath.'/modules/customer/edit-customer.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_customer', $id);
	$datagolongan =  izy::getAll("SELECT DISTINCT golongan FROM tb_bank ORDER BY golongan DESC");
	
	$smarty->assign('datagolongan', $datagolongan);
	$smarty->assign('data', $data);
	$smarty->assign('content', basepath.'/modules/customer/edit-customer.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	$data = izy::load('tb_customer', $dataid);

	$result = "";
	izy::begin();
	try {
		izy::exec('delete from tb_customer where id=?', array($dataid));	
		izy::exec('delete from tb_saldotransaksi where username=?', array($data['username']));	
		izy::exec('delete from tb_gamecustomer where username=?', array($data['username']));	
		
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
			$data = izy::load('tb_customer', $value);

			izy::exec('delete from tb_customer where id=?', array($value));
			izy::exec('delete from tb_saldotransaksi where username=?', array($data['username']));	
			izy::exec('delete from tb_gamecustomer where username=?', array($data['username']));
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

	$obj = izy::dispense('tb_customer');
	$obj->username = $request->params('username');
	$obj->nama = $request->params('nama');
	$obj->email = $request->params('email');
	$obj->password = $request->params('password');
	$obj->telpon = $request->params('telpon');
	$obj->bank = $request->params('bank');
	$obj->nama_rekening = $request->params('nama_rekening');
	$obj->no_rekening = $request->params('no_rekening');
	$obj->produk = (string)$request->params('produk');
	$obj->idgames = (string)$request->params('idgames');
	$obj->golongan = $request->params('golongan');
	$obj->blacklist = 0;
	$obj->referral = $request->params('referral');
	$obj->tgldaftar = date('Y-m-d');
	$obj->produk = '';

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

	$id = $request->params('id');
	$username_old =  izy::findOne('tb_customer','id=?',array($id));

	$obj = izy::load('tb_customer', $request->params('id'));
	$obj->id = $id;
	$obj->username = $request->params('username');
	$obj->nama = $request->params('nama');
	$obj->email = $request->params('email');
	$obj->password = $request->params('password');
	$obj->telpon = $request->params('telpon');
	$obj->bank = $request->params('bank');
	$obj->nama_rekening = $request->params('nama_rekening');
	$obj->no_rekening = $request->params('no_rekening');
	$obj->produk = $request->params('produk');
	$obj->idgames = $request->params('idgames');
	$obj->golongan = $request->params('golongan');
	$obj->blacklist = $request->params('blacklist');
	$obj->referral = $request->params('referral');

	$result = "";
	izy::begin();
	try {
		$data_id = izy::store($obj);

		if ($username_old['username'] != $obj->username) {
			izy::exec('UPDATE tb_saldotransaksi SET username = ? WHERE username = ?', array($obj->username,$username_old));
			izy::exec('UPDATE tb_gamecustomer SET username = ? WHERE username = ? ', array($obj->username,$username_old));
			izy::exec('UPDATE tb_transaksi SET username = ? WHERE username = ? ', array($obj->username,$username_old));
			izy::exec('UPDATE tb_headtrans SET username = ? WHERE username = ? ', array($obj->username,$username_old));

			for ($i=1;$i<=12;$i++){
				$namatabel = "tb_history".$i;
				//izy::exec('UPDATE $namatabel SET username = ? WHERE username = ? ', array($obj->username,$username_old));
			}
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
	
	$row = izy::findOne('tb_customer', 'username=?', array($request->params('username')));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'username';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "This username is already taken.!";
	}else{
		$arrayToJs[$i][0] = 'username';
		$arrayToJs[$i][1] = true;
	}
	
	echo json_encode($arrayToJs);	
};

function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$datagolongan =  izy::getAll("SELECT DISTINCT golongan FROM tb_bank ORDER BY golongan DESC");
	
	$smarty->assign('datagolongan', $datagolongan);
	$smarty->display(basepath.'/modules/customer/add-customer.tpl');
}

function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$datagolongan =  izy::getAll("SELECT DISTINCT golongan FROM tb_bank ORDER BY golongan DESC");
	
	$smarty->assign('datagolongan', $datagolongan);

	$smarty->assign('content', basepath.'/modules/customer/add-customer.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchdata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$barisdiinginkan = $request->params('jumlahbaris');
	$filterdata = $request->params('pilihfilter');
	$halaman = $request->params('halaman');
	$cari = $request->params('cari');

	$limitmulai = ($halaman == 1) ? 0 : ($halaman * $barisdiinginkan) - $barisdiinginkan;
	$limit_query = "LIMIT $limitmulai," . $barisdiinginkan;
	$filter_query = ($filterdata != "") ? " AND A.$filterdata  LIKE  '%$cari%' " : "";

	$db = mysqliConnection();
	$sql = "SELECT A.id, A.telpon, A.produk, A.tgldaftar, A.username, A.email, A.bank, A.no_rekening, A.nama_rekening, A.golongan, A.referral,
			(SELECT SUM(B.saldo) FROM tb_gamecustomer B WHERE A.username = B.username) as totalsaldo,
			(SELECT COUNT(C.id) FROM tb_gamecustomer C WHERE A.username = C.username) as totalgame
			FROM tb_customer A
			WHERE id IS NOT NULL $filter_query 
			ORDER BY id DESC ";
	$rs = $db->query($sql) or die($db->error);

	$jumlahdata = $rs->num_rows;
	$jumlahhalaman = ceil($jumlahdata / $barisdiinginkan);

	$databody = izy::getAll($sql.$limit_query);
	$datasetting["jumlahdata"] = $jumlahdata;
	$datasetting["jumlahhalaman"] = $jumlahhalaman;

	$result = array();
	$result['datahead'] = array();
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

	$filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";

	$db = mysqliConnection();
	$sql = "SELECT A.id, A.telpon, A.produk, A.tgldaftar, A.username, A.email, A.bank, A.no_rekening, A.nama_rekening, A.golongan, A.referral,
			(SELECT SUM(B.saldo) FROM tb_gamecustomer B WHERE A.username = B.username) as totalsaldo,
			(SELECT COUNT(C.id) FROM tb_gamecustomer C WHERE A.username = C.username) as totalgame
			FROM tb_customer A
			WHERE id IS NOT NULL $filter_query 
			ORDER BY id DESC ";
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

			$split_norekening = str_split($data[$j]['no_rekening']);
			if ((int)$split_norekening[0] == 0) {
				$data[$j]['no_rekening'] = "'".$data[$j]['no_rekening'];
			}
			$split_telpon = str_split($data[$j]['telpon']);
			if ((int)$split_telpon[0] == 0) {
				$data[$j]['telpon'] = "'".$data[$j]['telpon'];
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

	$smarty->display(basepath.'/modules/customer/view-customer.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->assign('content', basepath.'/modules/customer/view-customer.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function view_game_customer($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	$smarty = newSmarty();

	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$game = izy::getAll("SELECT A.* FROM tb_gamecustomer A 
							INNER JOIN tb_customer B ON B.username = A.username
							WHERE B.id = ? ",array($id));

	$smarty->assign('data', $game);
	$smarty->display(basepath.'/modules/customer/view-gamecustomer.tpl');
}

?>