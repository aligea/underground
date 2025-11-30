<?php
$app = \Slim\Slim::getInstance();

//-- penyesuaian url lama, biar bisa pake juga

$app->get('/page.php', 'PageCtrl::view');
$app->get('/registration.php', 'RegistrationCtrl::view');
$app->get('/securimage_show.php', 'CaptchaCtrl::show_captcha_large');
$app->get('/detailnews.php', 'ContentCtrl::detail');
$app->get('/hasiltogel.php', 'TogelCtrl::view');
$app->get('/deposit.php', 'DepositCtrl::view');
$app->get('/withdraw.php', 'WithdrawCtrl::view');

$app->get('/games.html', 'PageCtrl::view_games');
$app->get('/games', 'PageCtrl::view_games');

$app->get('/test', 'PageCtrl::view_test');
$app->get('/test.html', 'PageCtrl::view_test');
$app->get('/test.php', 'PageCtrl::view_test');

$app->get('/', 'HomeCtrl::view');
$app->get('/home.html', 'HomeCtrl::view');

$app->get('/livescore.html', 'LivescoreController::view');

$app->get('/page/:alias', 'PageCtrl::view');

$app->get('/registration', 'RegistrationCtrl::view');
$app->post('/registration/validate', 'RegistrationCtrl::validate');
$app->post('/registration/submit', 'RegistrationCtrl::insert');

$app->get('/deposit', 'DepositCtrl::view');
$app->post('/deposit/validate', 'DepositCtrl::validate');
$app->post('/deposit/submit', 'DepositCtrl::insert');

$app->get('/withdraw', 'WithdrawCtrl::view');
$app->post('/withdraw/validate', 'WithdrawCtrl::validate');
$app->post('/withdraw/submit', 'WithdrawCtrl::insert');

$app->get('/content/news/:alias', 'ContentCtrl::detail');
$app->get('/content/news', 'ContentCtrl::view');

$app->get('/hasiltogel', 'TogelCtrl::view');

$app->get('/captcha_large', 'CaptchaCtrl::show_captcha_large');
$app->get('/captcha_small', 'CaptchaCtrl::show_captcha_small');
$app->get('/captcha/value', 'CaptchaCtrl::show_value');


$app->get('/img/resize', 'ImageCtrl::resize');
$app->get('/img/:filename', 'ImageCtrl::show_image');
$app->get('/img/resource', 'ImageCtrl::show_image');
$app->get('/img', 'ImageCtrl::show_image');

$app->map('/rss', 'RSS_ctrl::view')->via('POST', 'GET');
$app->map('/rssfeed', 'RSS_ctrl::view')->via('POST', 'GET');
$app->map('/rssfeed/', 'RSS_ctrl::view')->via('POST', 'GET');
$app->map('/rss.xml', 'RSS_ctrl::view')->via('POST', 'GET');

$app->post('/api/fake_filename', function(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	echo Helper::create_fake_filename($request->params('file'));
});

$app->get('/fix', function(){
	$datacontent = izy::findAll('tb_content');
	foreach ($datacontent as $content) {
		$content->alias = Helper::friendlyString($content->name);
		izy::store($content);
	}
});

//-- !!! fix bug web cm !!! jangan di hapus !!!
$app->get('/fixbug', function(){
	izy::exec("DELETE A
		FROM tb_gamecustomer A LEFT JOIN tb_customer B ON A.username = B.username 
		WHERE B.email IS NULL");
	izy::exec("DELETE FROM tb_headtrans WHERE YEAR(tanggal) < 2016");

	izy::exec("ALTER TABLE tb_headtrans ADD PRIMARY KEY (id)");

});

$app->get('/fix-username-email', function(){
	//-- customer, gamecustomer, headtrans, tb_transaksi

	izy::begin();
	try {
		$datacustomer = izy::findAll("tb_customer");
		foreach ($datacustomer as $customer) {
			
			izy::exec("UPDATE tb_gamecustomer 
				SET username ='$customer->email'
				WHERE username='$customer->username' ");
			
			izy::exec("UPDATE tb_headtrans 
				SET username ='$customer->email'
				WHERE username='$customer->username' ");

			izy::exec("UPDATE tb_transaksi 
				SET username ='$customer->email'
				WHERE username='$customer->username' ");

			$customer->email = trim(strtolower($customer->email));
			$customer->username = $customer->email;
			izy::store($customer);
		}

		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;

});
?>