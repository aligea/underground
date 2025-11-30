<?php
class ContentCtrl{
	static function view(){
		include_once basepath.'/libraries/class/classpage.php';


		$smarty = AppModules::init_smarty();
		$Paging = new PagedResults();
		$Paging->ResultsPerPage = 8;
		$Paging->LinksPerPage = 8;
		$Paging->PageVarName = "page";
		$url_tambahan="";

		$endoffset = 0;
		if($_GET['page'] > 1){
			$endoffset = ($_GET['page'] - 1) * $Paging->ResultsPerPage;
		}

		$Paging->TotalResults = Content_Model::get_total_row();
		$datanews = Content_Model::fetch_content($endoffset, $Paging->ResultsPerPage);
		
		$smarty->assign("statuspagination", 1);
		$smarty->assign("InfoArray", $Paging->InfoArray());
		$smarty->assign("url_tambahan", $url_tambahan);
		$smarty->assign('datanews', $datanews);
		$smarty->display(basepath."/templates/$smarty->path_user/news.tpl");
	}
	static function detail($alias = false){
		$smarty = AppModules::init_smarty();
		$alias = str_replace('.html', '', $alias);

		$content = (!$alias)? Content_Model::fetch_by_id($_GET['id']) : Content_Model::fetch_by_alias($alias);
		if(!$content['id']){
			$app = \Slim\Slim::getInstance();
			$app->notFound();
		}
		$setting = $smarty->getTemplateVars('setting');
		$metadesc = ($content['metadesc'] != "")? $content['metadesc'] : $setting['metadesc'];
		$metakey = ($content['keyword'] != "")? $content['keyword'] : $setting['metakey'];

		$og = $smarty->getTemplateVars('og');


		$og['type'] = 'article';
		$og['title'] = $content['name'];
		$og['image'] = Helper::fix_url($content['images']);
		$og['description'] = $metadesc;
		$smarty->assign('og', $og);

		$smarty->assign('meta_title', $content['name'] . ' | ' . $smarty->getTemplateVars('setting')['metatitle']);
	    $smarty->assign("meta_keyword", $metakey);
	    $smarty->assign("meta_description", $metadesc);

	    $smarty->assign('content', $content);
	    $smarty->display(basepath."/templates/$smarty->path_user/detailnews.tpl");
	    //echo Helper::selfURL();
	}
}
?>