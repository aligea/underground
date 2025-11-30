<!DOCTYPE html>
<html lang="id" xml:lang="en" prefix="og: http://ogp.me/ns#" xmlns:og="http://ogp.me/ns#" xmlns:fb="http://www.facebook.com/2008/fbml">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

<meta property="og:type" content="{$og.type}" />
<meta property="og:title" content="{$og.title}" />
<meta property="og:url" content="{$og.url}" />
<meta property="og:image" content="{$og.image}" />
<meta property="og:description" content="{$og.description}" />
<meta property="og:site_name" content="{$og.site_name}" />

<title>{$meta_title}</title>

<meta name="description" content="{$meta_description}" />
<meta name="keywords" content="{$meta_keyword}" />



<meta name="author" content="Ke-win Management" />
<meta name="copyright" content="armani88.com" />
<meta name="geo.placename" content="Jakarta" />
<meta name="geo.region" content="ID-JK" />
<meta name="geo.country" content="ID" />
<meta name="language" content="ID" />
<meta name="tgn.nation" content="Indonesia" />
<meta name="rating" content="general" />
<meta name="distribution" content="global" />
<meta name="publisher" content="armani88" />
<meta name="copyright" content="copyright@ 2014 armani88" />
<meta name="msvalidate.01" content="E6551C7F6F8D0391AC77251133341D39" />

<!-- Bing Subscribe -->
<meta name="norton-safeweb-site-verification" content="6gylch525nntco381zcx9cl-nyd7zr4hnjxjerzuar9m2hwvh5xe5l8x05dfwj3wz99kxccmw2re009jwkbgvdvazt-yapxbsfhpqaziixzsk-dfaif4omw1hljxh5oe" />

<!-- Norton Safeweb Subscribe -->
<meta name="wot-verification" content="b40c5193937e0e0b1d4b"/>

<!-- mywot subscribe -->
<meta content='Ke-Win Management' name='DC.Creator'/>
<meta content='Agen Bola Terbaik Terpercaya Casino Online Indonesia Armani88' lang='ind' name='DC.Title'/>
<meta content='Agen Bola Terbaik Terpercaya Casino Online Indonesia Armani88' lang='ind' name='DC.Subject'/>
<meta content='Armani88 Agen Bola Terbaik Terpercaya yang menyediakan permainan Taruhan Online dan Casino Online Indonesia.' lang='en' name='DC.Description'/>
<meta content='2015-09-02' name='DC.Date.LastModified' scheme='ISO 31-1'/>
<meta content='http://armani88.com' name='DC.Identifier'/>
<meta content='armani88' name='DC.Publisher'/>
<meta content='ind' name='DC.Language' scheme='ISO639-2'/>
<meta content='http://armani88.com' name='DC.Relation.IsPartOf'/>
<meta content='http://armani88.com' name='DC.Rights'/>

<link rel="icon" type="image/png" href="{$favico}" />
<link rel='shortcut icon' type='image/vnd.microsoft.icon' href='{$favico}'/>
<link rel="icon" href='{$favico}' type="image/x-icon" />
<link rel="shortcut icon" href='{$favico}' type="image/x-icon" />

<!-- Bootstrap core CSS -->
<link href="{$baseurl}/templates/{$path_user}/assets/bootstrap-3.3.5-dist/css/bootstrap.min.css" rel="stylesheet" type="text/css">
<link href="{$baseurl}/templates/{$path_user}/assets/css/animate.css" rel="stylesheet" type="text/css">
<link href="{$baseurl}/templates/{$path_user}/assets/css/font-awesome.min.css" rel="stylesheet" type="text/css">
<link href="{$baseurl}/templates/{$path_user}/assets/css/style.css" rel="stylesheet" type="text/css">
<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
<!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

<script src="{$baseurl}/templates/{$path_user}/assets/js/jquery-1.9.1.min.js"></script>
<script src="{$baseurl}/templates/{$path_user}/assets/js/jquery-migrate-1.2.1.min.js"></script>
<script src="{$baseurl}/templates/{$path_user}/assets/bootstrap-3.3.5-dist/js/bootstrap.min.js"></script>

<script src="{$baseurl}/templates/{$path_user}/assets/js/jquery.number.min.js"></script>

<script src="{$baseurl}/templates/{$path_user}/assets/plugins/validation/js/jquery.validationEngine.js"></script>
<script src="{$baseurl}/templates/{$path_user}/assets/plugins/validation/js/languages/jquery.validationEngine-en.js"></script>
<link href="{$baseurl}/templates/{$path_user}/assets/plugins/validation/css/validationEngine.jquery.css" rel="stylesheet" type="text/css" />

<script src="{$baseurl}/templates/{$path_user}/assets/js/script.js"></script>

{$allsettings.script_head}
</head>
<body style="background-image:url({Helper::fix_url($allsettings.wallpaper)});">

<div id="header">
<div id="runningtext-wrapper">
	<div class="container">
        <marquee behavior="scroll">
          {$runningtext}
          </marquee>	
    </div>
</div>

<div id="navbar-wrapper">	
    <nav class="navbar navbar-inverse">
      <div class="navbar-divider"></div>
      <div class="container">
        <div class="navbar-header">
          <button aria-controls="navbar" aria-expanded="false" data-target="#navbar" data-toggle="collapse" class="navbar-toggle collapsed" type="button">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <a href="#" class="navbar-brand"><img class="img-responsive animated bounceInDown" src="{$baseurl}/templates/{$path_user}/assets/img/logo.png"></a>
        </div>
        <div class="collapse navbar-collapse" id="navbar">
          <ul class="nav navbar-nav">
            <li class=""><a href="{$baseurl}/">HOME</a></li>
            <li class="dropdown"> <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">PRODUCTS <span class="caret"></span></a>
              <ul class="dropdown-menu">
                {foreach from=$dataproduk item=katproduk}
                  {foreach from=$katproduk.produk item=produk}
                  <li><a href="{$baseurl}/page/{$produk.linkpage}.html">{$produk.nama}</a></li>
                  {/foreach}
                {/foreach}
              </ul>
            </li>
            <li><a href="{$baseurl}/page/peraturan.html">PERATURAN</a></li>
            <li><a href="{$baseurl}/registration">DAFTAR</a></li>
            <li><a href="{$baseurl}/page/promo.html">PROMO</a></li>
            <li><a href="{$baseurl}/deposit">deposit</a></li>
            <li><a href="{$baseurl}/withdraw">withdraw</a></li>
            <li><a href="http://dewa-bola.net" target="_blank">berita bola</a></li>
          </ul>
        </div><!--/.nav-collapse -->
      </div>
      <div class="navbar-divider"></div>
    </nav>
</div>

</div>
