<?php
//-- router
$app->map('/customer/adddeposit/:id', 'adddeposit')->via('POST', 'GET')->name('customer-insert');
$app->post('/customer/query-insert-deposit', 'insertdata_deposit')->name('customer-insert-query');

//-- controller

function insertdata_deposit(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$obj = izy::dispense('tb_transaksi');
	$obj->username = $request->params('username');
	$obj->gameid = $request->params('idgames');
	$obj->jumlah = $request->params('jumlah');
	$obj->pesan = $request->params('pesan');
	$obj->produk = $request->params('produk');
	$obj->tujuan = $request->params('tujuan');
	$obj->jenis = 'deposit';
	$obj->waktu = date('G:i:s');
	$obj->tanggal = date('Y-m-d');

	//-- penyesuaian
	$customer = izy::getRow("SELECT * FROM tb_customer WHERE username = ? ",array($obj->username));
	$obj->no_rekening = $customer['no_rekening'];
	$obj->nama_rekening = $customer['nama_rekening'];
	$obj->bank = $customer['bank'];
	$obj->nama = $customer['nama'];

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

function adddeposit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$customer = izy::load('tb_customer', $id);
	$username = $customer['username'];
	$gamecustomer = izy::getAll("SELECT * FROM tb_gamecustomer WHERE username = ? ",array($username));
	$side_bank = izy::getAll("SELECT * FROM tb_bank WHERE golongan = '" . $customer['golongan'] . "' ORDER BY id ASC");

	// d($gamecustomer);

	$smarty = newSmarty();
	$smarty -> assign("bankclient", $side_bank);
	$smarty -> assign('gamecustomer', $gamecustomer);
	$smarty -> assign('customer', $customer);
	$smarty -> assign("user", $username);

	if(strtolower($request->getMethod()) == 'get'){
		$smarty->assign('content', basepath.'/modules/customer/add-deposit-customer.tpl');
		$smarty->display(basepath."/modules/main.tpl");
	}else{
		$smarty->display(basepath.'/modules/customer/add-deposit-customer.tpl');
	}	

}

?>