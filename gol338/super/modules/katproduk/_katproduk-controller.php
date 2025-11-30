<?php
//-- router
$app->get('/katproduk', 'getview')->name('katproduk-view');
$app->post('/katproduk', 'postview')->name('katproduk-view');

$app->get('/katproduk/add', 'getadd')->name('katproduk-insert');
$app->post('/katproduk/add', 'postadd')->name('katproduk-insert');

$app->get('/katproduk/edit/:id', 'getedit')->name('katproduk-update');
$app->post('/katproduk/edit/:id', 'postedit')->name('katproduk-update');

$app->post('/katproduk/data', 'fetchdata')->name('katproduk-view-query');
$app->post('/katproduk/validate', 'validate')->name('novalidate');
$app->post('/katproduk/query-insert', 'insertdata')->name('katproduk-insert-query');
$app->post('/katproduk/query-update', 'updatedata')->name('katproduk-update-query');
$app->post('/katproduk/query-delete', 'deletedata')->name('katproduk-delete-query');
$app->post('/katproduk/query-delete-selected-items', 'deleteSelectedItems')->name('room-delete-query');

//-- controller
function postedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$data = izy::load('tb_produk_kategori', $id);

	$smarty->assign('data', $data);
	$smarty->display(basepath.'/modules/katproduk/edit-katproduk.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_produk_kategori', $id);
	$smarty->assign('data', $data);
	$smarty->assign('content', basepath.'/modules/katproduk/edit-katproduk.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {

		izy::exec('delete from tb_produk_kategori where id=?', array($dataid));	
		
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

			izy::exec('delete from tb_produk_kategori where id=?', array($value));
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

	$obj = izy::dispense('tb_produk_kategori');
	$obj->nama_kategori = $request->params('namakategori');
	$obj->keterangan = $request->params('keterangan');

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

function updatedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$obj = izy::load('tb_produk_kategori', $request->params('id'));
	$obj->nama_kategori = $request->params('namakategori');
	$obj->keterangan = $request->params('keterangan');

	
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

function validate(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$id = $request->params('id');

	$arrayToJs = array();
	$i = 0;
	
	$row = izy::findOne('tb_produk_kategori', 'kodekategori=?', array($request->params('kodekategori')));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'kodekategori';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "This name is already taken.!";
	}else{
		$arrayToJs[$i][0] = 'kodekategori';
		$arrayToJs[$i][1] = true;
	}
	
	echo json_encode($arrayToJs);	
};

function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->display(basepath.'/modules/katproduk/add-katproduk.tpl');
}

function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	

	$smarty->assign('content', basepath.'/modules/katproduk/add-katproduk.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchdata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$barisdiinginkan = $request->params('jumlahbaris');
	$filterdata = $request->params('pilihfilter');
	$halaman = $request->params('halaman');
	$cari = $request->params('cari');

	$catproduk =  $request->params('nama_kategori');
	$filter_catproduk = "";
	if($catproduk != ""){
		$filter_catproduk = " AND nama_kategori = '$catproduk' ";
	}

	$limitmulai = ($halaman == 1) ? 0 : ($halaman * $barisdiinginkan) - $barisdiinginkan;
	$limit_query = "LIMIT $limitmulai," . $barisdiinginkan;
	$filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";

	$db = mysqliConnection();
	$sql = "SELECT id, nama_kategori, keterangan
				FROM tb_produk_kategori
				WHERE id IS NOT NULL $filter_catproduk $filter_query 
				ORDER BY nama_kategori ASC
	";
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
	$smarty->display(basepath.'/modules/katproduk/view-katproduk.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('content', basepath.'/modules/katproduk/view-katproduk.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}


?>