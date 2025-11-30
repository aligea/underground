<?php
class RSS_ctrl{
	static function view(){
		include_once basepath.'/libraries/class/rss_factory.inc.php';
		$app = \Slim\Slim::getInstance();
		$app->response->headers->set('Content-Type', 'text/xml');

		$setting = izy::findOne('tb_setting');

		$aStoriesRSS = array();
		$datacontent = Content_Model::artikel_terakhir(20);
		foreach ($datacontent as $iID => $value) {
			$content = (object)$value;
			$url_gambar = baseurl.'/img/resize?w=290&h=125&file='.$content->url_gambar;
			$image = sprintf('<div><img src="%s" alt="%s"></div>',
				$url_gambar,
				$content->judul);

		    $aStoriesRSS[$iID]['Guid'] = $content->id;
		    $aStoriesRSS[$iID]['Title'] = $content->judul;
		    $aStoriesRSS[$iID]['Link'] = baseurl.'/content/news/'.$content->alias.'.html';
		    $aStoriesRSS[$iID]['Desc'] = $image.$content->simple;
		    $aStoriesRSS[$iID]['DateTime'] = $content->tanggalwaktu;
		}

		//header('Content-Type:text/xml; charset=utf-8');
		//header('Content-Type:image/jpeg');
		$oRssFactory = new RssFactory();
		echo $oRssFactory->GenRssByData(
			$aStoriesRSS, 
			$setting->nama, 
			baseurl, 
			$sRssIcon = Helper::fix_url($setting->logo));
	}
}
?>