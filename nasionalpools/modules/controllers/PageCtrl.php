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
    $detailpage['content'] = Helper::fix_content_url($detailpage['content']); 

    $smarty->assign('meta_title', $detailpage['title'] . ' | ' . $smarty->getTemplateVars('setting')['metatitle']);
    $smarty->assign("meta_keyword", $detailpage['keyword']);
    $smarty->assign("meta_description", $detailpage['description']);
    $smarty->assign('detailpage', $detailpage);
    $smarty->display(basepath."/templates/$smarty->path_user/page.tpl");
  }
}
?>
