<?php
class LivescoreController{
  static function view(){
    $app = \Slim\Slim::getInstance();

    $smarty = AppModules::init_smarty();

    

    $smarty->assign('meta_title', 'Livescore | ' . $smarty->getTemplateVars('setting')['metatitle']);
    $smarty->display(basepath."/templates/$smarty->path_user/livescore.tpl");
  }
}
?>
