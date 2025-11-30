<?php
class PageCtrl{
  static function view($alias = false){
    $app = \Slim\Slim::getInstance();

    $smarty = AppModules::init_smarty();

    if($alias){
      $alias = str_replace('.html', '', $alias);
    }else{
      $alias = $app->request()->params('content');
    }
    
    $detailpage = izy::getRow("SELECT * FROM tb_pages WHERE page=? ", array($alias));

    if(!$detailpage['id']){
      $app->notFound();
    }

    $smarty->assign('meta_title', $detailpage['title'] . ' | ' . $smarty->getTemplateVars('setting')['metatitle']);
    $smarty->assign("meta_keyword", $detailpage['keyword']);
    $smarty->assign("meta_description", $detailpage['description']);
    $smarty->assign('detailpage', $detailpage);
    $smarty->display(basepath."/templates/$smarty->path_user/page.tpl");
  }

  static function view_games(){
    $app = \Slim\Slim::getInstance();

    $smarty = AppModules::init_smarty();

   

    $smarty->assign('meta_title', 'Games | ' . $smarty->getTemplateVars('setting')['metatitle']);
    $smarty->assign("meta_keyword", 'Games');
    $smarty->assign("meta_description", 'Games');
    $smarty->display(basepath."/templates/$smarty->path_user/games.tpl");
  }

    static function view_test(){
    $app = \Slim\Slim::getInstance();

    $smarty = AppModules::init_smarty();

   

    $smarty->assign('meta_title', 'test | ' . $smarty->getTemplateVars('setting')['metatitle']);
    $smarty->assign("meta_keyword", 'test');
    $smarty->assign("meta_description", 'test');
    $smarty->display(basepath."/templates/$smarty->path_user/games.tpl");
  }
}
?>
