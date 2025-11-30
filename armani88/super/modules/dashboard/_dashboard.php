<?php
//-- router
$app->map('/dashboard', 'DashboardCtrl::view_dashboard')->via('POST', 'GET')->name('payroll-view');


class DashboardCtrl{
	static function view_dashboard(){
		require_once basepath.'/libraries/smarty/Smarty.class.php';

		$app = \Slim\Slim::getInstance();
		$request = $app->request();
		$method = strtolower($request->getMethod());
		$smarty = newSmarty();
		if($method == 'get'){
			$smarty->assign('content', basepath.'/modules/dashboard/post-dashboard.tpl');
			$smarty->display(basepath."/modules/main.tpl");
		}else{
			$smarty->display(basepath.'/modules/dashboard/post-dashboard.tpl');
		}		
	}
}

?>