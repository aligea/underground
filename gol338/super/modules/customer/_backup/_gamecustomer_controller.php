<?php
//-- router
$app->get('/customer/addgame/:id', 'getaddgame')->name('customer-insert');
$app->post('/customer/addgame/:id', 'postaddgame')->name('customer-insert');
$app->post('/customer/query-insert-game', 'insertdata_game')->name('customer-insert-query');
$app->post('/customer/validate_pass', 'validate_pass')->name('novalidate');

//-- controller

function insertdata_game(){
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
		izy::store($obj);
		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}

function postaddgame($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$dataproduk = $temp = array();
	$i=0;
	$datacustomer = izy::load('tb_customer', $id);
	$kategori_game = izy::getAll("SELECT DISTINCT a.id_produk_kategori
		FROM tb_produk a LEFT JOIN tb_produk_kategori b ON a.id_produk_kategori = b.id  
		ORDER BY b.nama_kategori asc, a.nama asc
		");

	foreach ($kategori_game as $key => $value) {
		$produk = izy::getAll("SELECT a.id, a.kode,  a.nama, b.nama_kategori 
				FROM tb_produk a LEFT JOIN tb_produk_kategori b ON a.id_produk_kategori = b.id  
				WHERE a.id_produk_kategori = '".$value['id_produk_kategori']."' 
				ORDER BY b.nama_kategori asc, a.nama asc
				");

		$temp = array();
		foreach ($produk as $key2 => $value2) {
			array_push($temp, $value2);
			$dataproduk[$i] ['nama_kategori'] = $value2['nama_kategori'];
		}
		$dataproduk[$i] ['produk'] = $temp;
		$i++;
	}
	// d($dataproduk);
	$smarty->assign('datacustomer', $datacustomer);
	$smarty->assign('dataproduk', $dataproduk);

	$smarty->display(basepath.'/modules/customer/add-game-customer.tpl');

}

function getaddgame($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$dataproduk = $temp = array();
	$i=0;
	$datacustomer = izy::load('tb_customer', $id);
	$kategori_game = izy::getAll("SELECT DISTINCT a.id_produk_kategori
		FROM tb_produk a LEFT JOIN tb_produk_kategori b ON a.id_produk_kategori = b.id  
		ORDER BY b.nama_kategori asc, a.nama asc
		");

	foreach ($kategori_game as $key => $value) {
		$produk = izy::getAll("SELECT a.id, a.kode,  a.nama, b.nama_kategori 
				FROM tb_produk a LEFT JOIN tb_produk_kategori b ON a.id_produk_kategori = b.id  
				WHERE a.id_produk_kategori = '".$value['id_produk_kategori']."' 
				ORDER BY b.nama_kategori asc, a.nama asc
				");

		$temp = array();
		foreach ($produk as $key2 => $value2) {
			array_push($temp, $value2);
			$dataproduk[$i] ['nama_kategori'] = $value2['nama_kategori'];
		}
		$dataproduk[$i] ['produk'] = $temp;
		$i++;
	}
	// d($dataproduk);
	$smarty->assign('datacustomer', $datacustomer);
	$smarty->assign('dataproduk', $dataproduk);
	$smarty->assign('content', basepath.'/modules/customer/add-game-customer.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}


function validate_pass(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$arrayToJs = array();
	$i = 0;	

		$arrayToJs[$i][0] = 'username';
		$arrayToJs[$i][1] = true;
	
	echo json_encode($arrayToJs);	
};



?>