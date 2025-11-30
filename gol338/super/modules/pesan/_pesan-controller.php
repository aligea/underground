<?php
//-- router
$app->get('/pesan', 'getview')->name('pesan-view');
$app->post('/pesan', 'postview')->name('pesan-view');

$app->get('/pesan/add', 'getadd')->name('pesan-insert');
$app->post('/pesan/add', 'postadd')->name('pesan-insert');

$app->get('/pesan/edit/:id', 'getedit')->name('pesan-update');
$app->post('/pesan/edit/:id', 'postedit')->name('pesan-update');

$app->post('/pesan/data', 'fetchdata')->name('pesan-view-query');
$app->post('/pesan/validate', 'validate')->name('novalidate');
$app->post('/pesan/detail', 'detaildata')->name('pesan-detail-query');
$app->post('/pesan/query-insert', 'insertdata')->name('pesan-insert-query');
$app->post('/pesan/query-update', 'updatedata')->name('pesan-update-query');
$app->post('/pesan/query-delete', 'deletedata')->name('pesan-delete-query');
$app->post('/pesan/query-delete-selected-items', 'deleteSelectedItems')->name('room-delete-query');
//-- controller

function detaildata($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_pesan', $id);
	
	$smarty->assign('data', $data);
	$smarty->assign('content', basepath.'/modules/pesan/edit-pesan.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function postedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_pesan', $id);
	
	$smarty->assign('data', $data);
	$smarty->display(basepath.'/modules/pesan/edit-pesan.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_pesan', $id);
	
	$smarty->assign('data', $data);
	$smarty->assign('content', basepath.'/modules/pesan/edit-pesan.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
		izy::exec('delete from tb_pesan where id=?', array($dataid));	
		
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
			izy::exec('delete from tb_pesan where id=?', array($value));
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

	$obj = izy::dispense('tb_pesan');
	$obj->gruppesan = $request->params('gruppesan');
	$obj->pesanname = $request->params('pesanname');
	$obj->email = $obj->pesanname;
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

	$obj = izy::load('tb_pesan', $request->params('id'));
	$obj->gruppesan = $request->params('gruppesan');
	$obj->pesanname = $request->params('pesanname');
	$obj->email = $obj->pesanname;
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
	
	$row = izy::findOne('tb_customer', 'username=?', array($request->params('kepada')));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'kepada';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "username customer tidak benar";
	}else{
		$arrayToJs[$i][0] = 'kepada';
		$arrayToJs[$i][1] = true;
	}
	
	echo json_encode($arrayToJs);	
};

function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->display(basepath.'/modules/pesan/add-pesan.tpl');
}

function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->assign('content', basepath.'/modules/pesan/add-pesan.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchdata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$barisdiinginkan = $request->params('jumlahbaris');
	$filterdata = $request->params('pilihfilter');
	$halaman = $request->params('halaman');
	$cari = $request->params('cari');

	$catid = $request->params('category');
	$filter_kategory = "";
	if($catid != ''){
		$filter_kategory = " AND gruppesan = '$catid' ";
	}

	$username = 'webmaster';
	$limitmulai = ($halaman == 1) ? 0 : ($halaman * $barisdiinginkan) - $barisdiinginkan;
	$limit_query = "LIMIT $limitmulai," . $barisdiinginkan;
	$filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";

	
	$status = $request->params('status');
	$filter_status = "";
	switch ($status) {
		case 'masuk':
			$filter_status = " AND kepada = '$username' ";
			break;
		case 'keluar':
			$filter_status = " AND dari = '$username' ";
			break;
		case 'broadcast':
			$filter_status = " AND is_broadcast = '1'  ";
			break;	
		case 'sudah':
			$filter_status = " AND kepada = '$username' AND is_read = '1'  ";
			break;	
		case 'belum':
			$filter_status = " AND kepada = '$username' AND is_read = '0'  ";
			break;				
	}

	$db = mysqliConnection();
	$sql = "SELECT id, parent_id, tanggal, dari, kepada, subjek, is_read, is_broadcast
			FROM tb_pesan 
			WHERE id IS NOT NULL $filter_kategory $filter_query $filter_status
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

function postview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();


	$smarty->display(basepath.'/modules/pesan/view-pesan.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->assign('content', basepath.'/modules/pesan/view-pesan.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

?>