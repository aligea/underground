<?php
$app = \Slim\Slim::getInstance();

//-- penyesuaian url lama, biar bisa pake juga
$app->get('/page.php', 'PageCtrl::view');


$app->get('/', 'HomeCtrl::view');
$app->get('/home.html', 'HomeCtrl::view');

$app->get('/page/:alias', 'PageCtrl::view');

$app->get('/content/news/:alias', 'ContentCtrl::detail');
$app->get('/content/news', 'ContentCtrl::view');

$app->get('/hasiltogel/:kode', 'TogelCtrl::view');

$app->get('/captcha_large', 'CaptchaCtrl::show_captcha_large');
$app->get('/captcha_small', 'CaptchaCtrl::show_captcha_small');
$app->get('/captcha/value', 'CaptchaCtrl::show_value');

$app->get('/img/product/:id', 'ImageCtrl::product');
$app->get('/img/banner/:id', 'ImageCtrl::banner');
$app->get('/img/resize', 'ImageCtrl::resize');
$app->map('/rss', 'RSS_ctrl::view')->via('POST', 'GET');
$app->map('/rssfeed', 'RSS_ctrl::view')->via('POST', 'GET');
$app->map('/rssfeed/', 'RSS_ctrl::view')->via('POST', 'GET');
$app->map('/rss.xml', 'RSS_ctrl::view')->via('POST', 'GET');

$app->get('/fix', function(){
	$datacontent = izy::findAll('tb_content');
	foreach ($datacontent as $content) {
		$content->alias = Helper::friendlyString($content->name);
		izy::store($content);
	}
});

?>