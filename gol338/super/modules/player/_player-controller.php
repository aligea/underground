<?php
//-- router
$app->get('/player', 'getview')->name('player-view');
$app->post('/player', 'postview')->name('player-view');

$app->get('/player/add', 'getadd')->name('player-insert');
$app->post('/player/add', 'postadd')->name('player-insert');

$app->get('/player/edit/:id', 'getedit')->name('player-update');
$app->post('/player/edit/:id', 'postedit')->name('player-update');

$app->post('/player/data', 'fetchdata')->name('player-view-query');
$app->post('/player/validate', 'validate')->name('novalidate');
$app->post('/player/query-insert', 'insertdata')->name('player-insert-query');
$app->post('/player/query-update', 'updatedata')->name('player-update-query');
$app->post('/player/query-delete', 'deletedata')->name('player-delete-query');
$app->post('/player/query-delete-selected-items', 'deleteSelectedItems')->name('room-delete-query');

$app->map('/player/popup-insert/:id', 'popup_insert')->via('POST', 'GET')->name('player-view');

//-- controller
function postedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_gamecustomer', $id);
	
	$smarty->assign('dataproduk', get_all_produk());
	$smarty->assign('nama_kategori', fetchGrupplayer());
	$smarty->assign('data', $data);
	$smarty->display(basepath.'/modules/player/edit-player.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_gamecustomer', $id);
	
	$smarty->assign('dataproduk', get_all_produk());
	$smarty->assign('nama_kategori', fetchGrupplayer());
	$smarty->assign('data', $data);
	$smarty->assign('content', basepath.'/modules/player/edit-player.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
		izy::exec('delete from tb_gamecustomer where id=?', array($dataid));	
		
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
			izy::exec('delete from tb_gamecustomer where id=?', array($value));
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

	$obj = izy::dispense('tb_gamecustomer');
	$obj->username = $request->params('username');
	$obj->gameid = $request->params('gameid');
	$obj->kodeagen = (string)$request->params('kodeagen');
	$obj->game = $request->params('game');
	$obj->keterangan = $request->params('keterangan');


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

	$obj = izy::load('tb_gamecustomer', $request->params('id'));
	$obj->username = $request->params('username');
	$obj->gameid = $request->params('gameid');
	$obj->kodeagen = $request->params('kodeagen');
	$obj->game = $request->params('game');
	$obj->keterangan = $request->params('keterangan');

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
	
	$row = izy::findOne('tb_gamecustomer', 'game=? AND gameid=?', array($request->params('username'),$request->params('gameid')));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'gameid';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "This gameid is already taken.!";
	}else{
		$arrayToJs[$i][0] = 'gameid';
		$arrayToJs[$i][1] = true;
	}
	
	$i++;
	$row = izy::findOne('tb_gamecustomer', 'username=?', array($request->params('username')));
	if($row->id <=0 && $row->id != $id){
		$arrayToJs[$i][0] = 'username';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "This gameid is not exist.!";
	}else{
		$arrayToJs[$i][0] = 'username';
		$arrayToJs[$i][1] = true;
	}

	echo json_encode($arrayToJs);	
};

function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	$smarty = newSmarty();
	
	$smarty->assign('dataproduk', get_all_produk());
	$smarty->assign('nama_kategori', fetchGrupplayer());
	$smarty->display(basepath.'/modules/player/add-player.tpl');
}

function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	$smarty = newSmarty();

	$smarty->assign('dataproduk', get_all_produk());
	$smarty->assign('nama_kategori', fetchGrupplayer());
	$smarty->assign('content', basepath.'/modules/player/add-player.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchdata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$barisdiinginkan = $request->params('jumlahbaris');
	$filterdata = $request->params('pilihfilter');
	$halaman = $request->params('halaman');
	$cari = $request->params('cari');

	$pilih_kategori = $request->params('pilih_kategori');
	$data_game = array();
	$sql_filter_kategori = "";

	if($pilih_kategori != ""){
		$data_game  = izy::getAll("SELECT id, kode, nama FROM tb_produk WHERE id_produk_kategori = '$pilih_kategori' ORDER BY nama ASC");
		$filter_kategori = " AND B.id_produk_kategori = '$pilih_kategori' ";
	}

	$pilih_game =  $request->params('pilih_game');
	$sql_filter_game = "";
	if($pilih_game != ""){
		$filter_game = " AND B.id = '$pilih_game' ";
	}


	$limitmulai = ($halaman == 1) ? 0 : ($halaman * $barisdiinginkan) - $barisdiinginkan;
	$limit_query = "LIMIT $limitmulai," . $barisdiinginkan;
	$filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";

	$db = mysqliConnection();
	$sql = "SELECT A.id, A.username, A.saldo, A.kodeagen, A.game, A.gameid, A.keterangan, B.nama as namagame, C.nama_kategori
			FROM tb_gamecustomer A LEFT JOIN tb_produk B ON A.game = B.kode LEFT JOIN tb_produk_kategori C ON B.id_produk_kategori = C.id
			WHERE A.id IS NOT NULL $filter_kategory $filter_game $filter_kategori $filter_query 
			ORDER BY A.username ASC ";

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

function postview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();


	$selectedgrup = $_REQUEST['grup'];
	$smarty->assign('selectedgrup', $selectedgrup);

	$smarty->assign('nama_kategori', fetchGrupplayer());
	$smarty->display(basepath.'/modules/player/view-player.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$selectedgrup = $_REQUEST['grup'];
	$smarty->assign('selectedgrup', $selectedgrup);


	$smarty->assign('nama_kategori', fetchGrupplayer());
	$smarty->assign('content', basepath.'/modules/player/view-player.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchGrupplayer(){
	return izy::getAll("SELECT A.*
		FROM tb_produk_kategori A
		ORDER BY A.nama_kategori ASC");
}

//untuk popup
function popup_insert($id){ 
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	$smarty = newSmarty();

	$data = izy::load('tb_customer', $id);

	$smarty->assign('data', $data);
	$smarty->assign('dataproduk', get_all_produk());

	$smarty->display(basepath.'/modules/player/add-player-popup.tpl');
}

?>