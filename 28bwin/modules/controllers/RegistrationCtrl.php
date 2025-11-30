<?php
class RegistrationCtrl{
	static function view(){
		$smarty = AppModules::init_smarty();

		$smarty->assign('meta_title', 'Registration | ' . $smarty->getTemplateVars('setting')['metatitle']);
	    $smarty->display(basepath."/templates/$smarty->path_user/registration.tpl");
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

		if ($row['jumlah_baris'] > 0) {
			$arrayToJs[$i][0] = 'username';
				$arrayToJs[$i][1] = false;
				$arrayToJs[$i][2] = "Username sudah pernah digunakan";
		} else {
			$arrayToJs[$i][0] = 'username';
			$arrayToJs[$i][1] = true;
			$arrayToJs[$i][2] = "username tersedia";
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

		if ($row2['jumlah_baris'] > 0) {
			$arrayToJs[$i][0] = 'email';
			$arrayToJs[$i][1] = false;
			$arrayToJs[$i][2] = "Email sudah pernah digunakan";
		} else {
			$arrayToJs[$i][0] = 'email';
			$arrayToJs[$i][1] = true;
			$arrayToJs[$i][2] = "Email tersedia";
		}
		$i++;

		//-- cek email
		$row2 = izy::getRow("SELECT count(*) as jumlah_baris 
			FROM tb_customer WHERE no_rekening=? ", array($request->params('no_rekening')));

		if ($row2['jumlah_baris'] > 0) {
			$arrayToJs[$i][0] = 'no_rekening';
			$arrayToJs[$i][1] = false;
			$arrayToJs[$i][2] = "No rekening sudah pernah digunakan";
		} else {
			$arrayToJs[$i][0] = 'no_rekening';
			$arrayToJs[$i][1] = true;
			//$arrayToJs[$i][2] = "No rekening";
		}

		echo json_encode($arrayToJs);
	}

	static function insert(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		/*
			2016-03-30 gak pake username, jadi username = email - ali
		*/

		$customer = izy::dispense('tb_customer');
		$customer->grupuser = 1;
		//$customer->username = $request->params('username');
		$customer->username = trim(strtolower($request->params('email')));
		$customer->nama = $request->params('nama');
		$customer->bank = $request->params('bank');
		$customer->email = trim(strtolower($request->params('email')));
		$customer->nama_rekening = $request->params('nama_rekening');
		$customer->no_rekening = $request->params('no_rekening');
		$customer->telpon = $request->params('hp');
		$customer->no_telpon = $customer->telpon;
		$customer->hp = $customer->telpon;
		$customer->produk = $request->params('produk');
		$customer->tgldaftar = date("Y-m-d");
		$customer->referral = $request->params('referal');
		$customer->golongan = 'A';
		$customer->password = substr(md5(time()), 0, 5);


		izy::begin();
		try {
			izy::store($customer);
			izy::exec('INSERT INTO tb_gamecustomer(username, game) VALUES(?,?)', array($customer->username,$customer->produk));
			izy::commit();
			MailerCtrl::kirim_email_registrasi($customer);
			$result = 'berhasil';
		} catch(Exception $e) {
			izy::rollback();
			$result = $e->getMessage();
		}
		echo $result;
	}
}
?>