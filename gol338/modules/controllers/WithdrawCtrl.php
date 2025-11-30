<?php
class WithdrawCtrl{
	static function view(){
		$smarty = AppModules::init_smarty();

		$smarty->assign('meta_title', 'Withdraw | ' . $smarty->getTemplateVars('setting')['metatitle']);
	    $smarty->display(basepath."/templates/$smarty->path_user/withdraw.tpl");
	}

	static function validate(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();
		$i = 0;

		$arrayToJs[$i][0] = 'token';
		$arrayToJs[$i][1] = true;
		$arrayToJs[$i][2] = Helper::create_form_token('registration');

		$i++;

		// cek game customer di tb_gamecustomer
		$row = izy::getRow("SELECT count(id) as jumlah_baris 
			FROM tb_gamecustomer WHERE username=? AND  game=? ", 
			array($request->params('username'), $request->params('produk')));

		if ($row['jumlah_baris'] == 0) {
			$arrayToJs[$i][0] = 'username';
				$arrayToJs[$i][1] = false;
				$arrayToJs[$i][2] = "Username tidak terdaftar";
		} else {
			$arrayToJs[$i][0] = 'username';
			$arrayToJs[$i][1] = true;
		}

		//-- cegah agar gak sembarangan pilih username
		$restricted_username = array('admin', 'webmaster', 'master');
		if(in_array(strtolower($request->params('username')), $restricted_username)){
			$arrayToJs[$i][0] = 'username';
			$arrayToJs[$i][1] = false;
			$arrayToJs[$i][2] = "Username tidak valid";
		}else{

			// $arrayToJs[$i][0] = 'username';
			// $arrayToJs[$i][1] = true;
			// $arrayToJs[$i][2] = "username tersedia";
		}
		$i++;

		//-- cek email
		$row2 = izy::getRow("SELECT count(*) as jumlah_baris 
			FROM tb_customer WHERE email=? ", array($request->params('email')));

		if ($row2['jumlah_baris'] == 0) {
			$arrayToJs[$i][0] = 'email';
			$arrayToJs[$i][1] = false;
			$arrayToJs[$i][2] = "Email tidak terdaftar";
		} else {
			$arrayToJs[$i][0] = 'email';
			$arrayToJs[$i][1] = true;
		}
		$i++;

		//-- cek email
		$row2 = izy::getRow("SELECT count(*) as jumlah_baris 
			FROM tb_customer WHERE no_rekening=? ", array($request->params('no_rekening')));

		if ($row2['jumlah_baris'] == 0) {
			$arrayToJs[$i][0] = 'no_rekening';
			$arrayToJs[$i][1] = false;
			$arrayToJs[$i][2] = "No rekening tidak terdaftar";
		} else {
			$arrayToJs[$i][0] = 'no_rekening';
			$arrayToJs[$i][1] = true;
		}

		echo json_encode($arrayToJs);
	}

	static function insert(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		$withdraw = izy::dispense('tb_transaksi');
		$withdraw->username = $request->params('username');
		$withdraw->bank = $request->params('bank');
		$withdraw->nama_rekening = $request->params('nama_rekening');
		$withdraw->no_rekening = $request->params('no_rekening');
		$withdraw->produk = $game = $request->params('produk');
		$withdraw->jumlah = $request->params('jumlah');
		$withdraw->tanggal = date("Y-m-d");
		$withdraw->waktu = date('G:i:s');
		$withdraw->jenis = "withdraw";
		$withdraw->nama = $request->params('nama_rekening');
		$withdraw->pesan = $request->params('pesan');


		$game_customer = izy::getRow("SELECT * FROM tb_gamecustomer WHERE username = ? AND game = ? ", array($withdraw->username,$withdraw->produk));
		$withdraw->gameid = $game_customer['gameid'];


		izy::begin();
		try {
			izy::store($withdraw);
			izy::commit();
			$withdraw->email = $request->params('email');
			MailerCtrl::kirim_email_withdraw($withdraw);
			$result = 'berhasil';
		} catch(Exception $e) {
			izy::rollback();
			$result = $e->getMessage();
		}
		echo $result;
	}
}
?>