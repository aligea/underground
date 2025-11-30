<?php
class HomeCtrl{
	static function view(){
	    $smarty = AppModules::init_smarty();

	    
	    $smarty->assign('allbanner', Banner_Model::get_all_banner());
	    $smarty->assign('homenews', Content_Model::artikel_terakhir($jumlah_item=6));
	    $smarty->display(basepath."/templates/$smarty->path_user/index.tpl");
	}
}
?>