<?php
//-- router
$app->get('/togel', 'getview')->name('togel-view');
$app->post('/togel', 'postview')->name('togel-view');

$app->get('/togel/add', 'getadd')->name('togel-insert');
$app->post('/togel/add', 'postadd')->name('togel-insert');

$app->get('/togel/edit/:id', 'getedit')->name('togel-update');
$app->post('/togel/edit/:id', 'postedit')->name('togel-update');

$app->post('/togel/data', 'fetchdata')->name('togel-view-query');
$app->post('/togel/validate', 'validate')->name('novalidate');
$app->post('/togel/query-insert', 'insertdata')->name('togel-insert-query');
$app->post('/togel/query-update', 'updatedata')->name('togel-update-query');
$app->post('/togel/query-delete', 'deletedata')->name('togel-delete-query');
$app->post('/togel/query-delete-selected-items', 'deleteSelectedItems')->name('room-delete-query');
//-- controller
function postedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_togel', $id);

	if ($data['tanggal']!='') {
		$tanggal = explode('-', $data['tanggal']);
		$data['tanggal'] = $tanggal[2].'-'.$tanggal[1].'-'.$tanggal[0];
	}
	
	$smarty->assign('data', $data);
	$smarty->display(basepath.'/modules/togel/edit-togel.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_togel', $id);
	
	if ($data['tanggal']!='') {
		$tanggal = explode('-', $data['tanggal']);
		$data['tanggal'] = $tanggal[2].'-'.$tanggal[1].'-'.$tanggal[0];
	}

	$smarty->assign('data', $data);
	$smarty->assign('content', basepath.'/modules/togel/edit-togel.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
		izy::exec('delete from tb_togel where id=?', array($dataid));	
		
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
			izy::exec('delete from tb_togel where id=?', array($value));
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

	$obj = izy::dispense('tb_togel');

	$tanggal = explode('-', $request->params('tanggal'));

	$obj->tanggal = $tanggal[2].'-'.$tanggal[1].'-'.$tanggal[0];
	$obj->periode = $request->params('periode');
	$obj->hasil = $request->params('hasil');
	$obj->gg = GanjilGenap($request->params('hasil'));
	$obj->bk = BesarKecil($request->params('hasil'));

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

	$obj = izy::load('tb_togel', $request->params('id'));

	$tanggal = explode('-', $request->params('tanggal'));

	$obj->tanggal = $tanggal[2].'-'.$tanggal[1].'-'.$tanggal[0];
	$obj->periode = $request->params('periode');
	$obj->hasil = $request->params('hasil');
	$obj->gg = GanjilGenap($request->params('hasil'));
	$obj->bk = BesarKecil($request->params('hasil'));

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
	
	$row = izy::findOne('tb_togel', 'hasil=?', array($request->params('hasil')));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'hasil';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "nomor togel sudah pernah digunakan.!";
	}else{
		$arrayToJs[$i][0] = 'hasil';
		$arrayToJs[$i][1] = true;
	}
	
	echo json_encode($arrayToJs);	
};

function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->display(basepath.'/modules/togel/add-togel.tpl');
}

function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->assign('content', basepath.'/modules/togel/add-togel.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchdata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$barisdiinginkan = $request->params('jumlahbaris');
	$filterdata = $request->params('pilihfilter');
	$halaman = $request->params('halaman');
	$cari = $request->params('cari');

	// $catid = $request->params('category');
	// $filter_kategory = "";
	// if($catid != ''){
	// 	$filter_kategory = " AND gruptogel = '$catid' ";
	// }

	$limitmulai = ($halaman == 1) ? 0 : ($halaman * $barisdiinginkan) - $barisdiinginkan;
	$limit_query = "LIMIT $limitmulai," . $barisdiinginkan;
	$filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";

	$db = mysqliConnection();
	$sql = "SELECT A.*
	FROM tb_togel A 
	WHERE A.id IS NOT NULL $filter_query $filter_kategory
	ORDER BY A.tanggal ASC ";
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

	$smarty->display(basepath.'/modules/togel/view-togel.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->assign('content', basepath.'/modules/togel/view-togel.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function GanjilGenap($nomor) {
	$nomor = (int)($nomor);
	if ($nomor % 2 == 0) {
		return "genap";
	} else {
		return "ganjil";
	}
}

Function BesarKecil($nomor) {
	$nomor = substr($nomor, -2, 2);
	if ((int)$nomor < 50) {
		return "kecil";
	} else {
		return "besar";
	}
}


?>