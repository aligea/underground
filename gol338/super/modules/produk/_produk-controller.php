<?php
//-- router
$app->get('/produk', 'getview')->name('produk-view');
$app->post('/produk', 'postview')->name('produk-view');

$app->get('/produk/add', 'getadd')->name('produk-insert');
$app->post('/produk/add', 'postadd')->name('produk-insert');

$app->get('/produk/edit/:id', 'getedit')->name('produk-update');
$app->post('/produk/edit/:id', 'postedit')->name('produk-update');

$app->post('/produk/data', 'fetchdata')->name('produk-view-query');
$app->post('/produk/validate', 'validate')->name('novalidate');
$app->post('/produk/query-insert', 'insertdata')->name('produk-insert-query');
$app->post('/produk/query-update', 'updatedata')->name('produk-update-query');
$app->post('/produk/query-delete', 'deletedata')->name('produk-delete-query');
$app->post('/produk/query-delete-selected-items', 'deleteSelectedItems')->name('room-delete-query');
//-- controller
function postedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_produk', $id);
	
	$smarty->assign('datakategori', fetchCategory());
	$smarty->assign('data', $data);
	$smarty->display(basepath.'/modules/produk/edit-produk.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_produk', $id);
	
	$smarty->assign('datakategori', fetchCategory());
	$smarty->assign('data', $data);
	$smarty->assign('content', basepath.'/modules/produk/edit-produk.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
		izy::exec('delete from tb_produk where id=?', array($dataid));	
		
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
			izy::exec('delete from tb_produk where id=?', array($value));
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

	$obj = izy::dispense('tb_produk');
	$obj->kode = $request->params('kode');
	$obj->nama = $request->params('nama');
	$obj->logo = $request->params('logo');
	$obj->linkpage = $request->params('linkpage');
	$obj->keterangan = $request->params('keterangan');
	$obj->id_produk_kategori = $request->params('produk_kategori');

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

	$obj = izy::load('tb_produk', $request->params('id'));
	$obj->kode = $request->params('kode');
	$obj->nama = $request->params('nama');
	$obj->logo = $request->params('logo');
	$obj->linkpage = $request->params('linkpage');
	$obj->keterangan = $request->params('keterangan');
	$obj->id_produk_kategori = $request->params('produk_kategori');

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
	
	$row = izy::findOne('tb_produk', 'kode=?', array($request->params('kode')));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'kode';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "This code is already taken.!";
	}else{
		$arrayToJs[$i][0] = 'kode';
		$arrayToJs[$i][1] = true;
	}
	
	echo json_encode($arrayToJs);	
};

function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->assign('datakategori', fetchCategory());
	$smarty->display(basepath.'/modules/produk/add-produk.tpl');
}

function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->assign('datakategori', fetchCategory());

	$smarty->assign('content', basepath.'/modules/produk/add-produk.tpl');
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
		$filter_kategory = " AND A.id_produk_kategori = '$catid' ";
	}

	$limitmulai = ($halaman == 1) ? 0 : ($halaman * $barisdiinginkan) - $barisdiinginkan;
	$limit_query = "LIMIT $limitmulai," . $barisdiinginkan;
	$filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";

	$db = mysqliConnection();
	$sql = "SELECT A.id, A.nama, A.kode,  B.nama_kategori, A.logo, A.linkpage
			FROM tb_produk A LEFT JOIN tb_produk_kategori B ON A.id_produk_kategori = B.id
			WHERE A.id IS NOT NULL $filter_kategory $filter_query 
			ORDER BY B.nama_kategori ASC, A.nama ASC ";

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


	$selectedgrup = $_REQUEST['grup'];
	$smarty->assign('selectedgrup', $selectedgrup);

	$smarty->assign('datakategori', fetchCategory());
	$smarty->display(basepath.'/modules/produk/view-produk.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$selectedgrup = $_REQUEST['grup'];
	$smarty->assign('selectedgrup', $selectedgrup);



	$smarty->assign('datakategori', fetchCategory());
	$smarty->assign('content', basepath.'/modules/produk/view-produk.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchCategory(){
	return izy::getAll("select * from tb_produk_kategori order by nama_kategori asc");
}
?>