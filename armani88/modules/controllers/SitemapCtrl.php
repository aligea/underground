<?php
class SitemapCtrl{
	static function view_index(){
		$app = \Slim\Slim::getInstance();
		$app->response->headers->set('Content-Type', 'text/xml');

		$xmlstring = '
<?xml version="1.0" encoding="UTF-8"?>
<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <sitemap>
    <loc>{$baseurl}/sitemap-main.xml</loc>
  </sitemap>
  <sitemap>
    <loc>{$baseurl}/sitemap-berita.xml</loc>
  </sitemap>
  <sitemap>
    <loc>{$baseurl}/sitemap-page.xml</loc>
  </sitemap>
</sitemapindex>
';

		$xmlstring = str_replace('{$baseurl}', baseurl, $xmlstring);
		
		echo $xmlstring;
	}
}
?>