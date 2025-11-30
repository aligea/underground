<?php
class DepositCtrl{
	static function view(){
		$smarty = AppModules::init_smarty();

		$smarty->assign('banktujuan', Bank_Model::get_all_bank());
		$smarty->assign('meta_title', 'Deposit | ' . $smarty->getTemplateVars('setting')['metatitle']);
	    $smarty->display(basepath."/templates/$smarty->path_user/deposit.tpl");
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

		$deposit = izy::dispense('tb_transaksi');
		$deposit->username = $request->params('username');
		$deposit->bank = $request->params('bank');
		$deposit->nama_rekening = $request->params('nama_rekening');
		$deposit->no_rekening = $request->params('no_rekening');
		$deposit->produk = $request->params('produk');
		$deposit->jumlah = $request->params('jumlah');
		$deposit->tanggal = date("Y-m-d");
		$deposit->jenis = "deposit";
		$deposit->nama = $request->params('nama_rekening');
		$deposit->waktu = date('G:i:s');
		$deposit->tujuan = $request->params('bank');
		$deposit->pesan = $request->params('pesan');

		$game_customer = izy::getRow("SELECT * FROM tb_gamecustomer WHERE username = ? AND game = ? ", array($deposit->username,$deposit->produk));
		// $deposit->gameid = $game_customer['gameid'];
		$deposit->gameid = (string)$game_customer['gameid'];


		izy::begin();
		try {
			izy::store($deposit);
			izy::commit();
			$deposit->email = $request->params('email');
			MailerCtrl::kirim_email_deposit($deposit);
			$result = 'berhasil';
		} catch(Exception $e) {
			izy::rollback();
			$result = $e->getMessage();
		}
		echo $result;
	}
}
?>