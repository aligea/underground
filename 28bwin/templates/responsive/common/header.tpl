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

<link rel="icon" type="image/png" href="{$favico}" />
<link rel='shortcut icon' type='image/vnd.microsoft.icon' href='{$favico}'/>
<link rel="icon" href='{$favico}' type="image/x-icon" />
<link rel="shortcut icon" href='{$favico}' type="image/x-icon" />

<!-- Bootstrap core CSS -->
<link href="{$baseurl}/templates/{$path_user}/assets/bootstrap-3.3.5-dist/css/bootstrap.min.css" rel="stylesheet" type="text/css">
<link href="{$baseurl}/templates/{$path_user}/assets/css/animate.css" rel="stylesheet" type="text/css">
<link href="{$baseurl}/templates/{$path_user}/assets/css/font-awesome.min.css" rel="stylesheet" type="text/css">
<link href="{$baseurl}/templates/{$path_user}/assets/css/style.css?_{time()}" rel="stylesheet" type="text/css">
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

<aside id="sideleft" class="floatside visible-lg animated bounceInLeft">
    <!--<div class="item_sidefloat">
      <div class="baris_kontak">
      	<span class="icon"><img src="{$baseurl}/templates/{$path_user}/assets/img/bbm.png"></span>
        <span class="value">{$setting.bb}</span>
      </div>
      <div class="baris_kontak">
      	<span class="icon"><img src="{$baseurl}/templates/{$path_user}/assets/img/whatsapp.png"></span>
        <span class="value">{$setting.whatsapp}</span>
      </div>
      <div class="baris_kontak">
      	<span class="icon"><img src="{$baseurl}/templates/{$path_user}/assets/img/line.png"></span>
        <span class="value">{$setting.line}</span>
      </div>
      <div class="baris_kontak">
      	<span class="icon"><img src="{$baseurl}/templates/{$path_user}/assets/img/wechat.png"></span>
        <span class="value">{$allsettings.wechat}</span>
      </div>
      
    </div>-->
</aside>
<aside id="sideright" class="floatside visible-lg animated bounceInRight">
  <div id="sidesosial">
  	<div class="instagram">
    	<i class="fa fa-instagram"></i> <a href="{$allsettings.instagram}" target="_blank">Instagram</a>
    </div>
  	<div class="twitter">
    	<i class="fa fa-twitter"></i> <a href="{$allsettings.twitter}" target="_blank">Twitter</a>
    </div>
  	<div class="googleplus">
    	<i class="fa fa-google-plus"></i> <a  href="{$allsettings.googleplus}" target="_blank">Google Plus</a>
    </div>
  	<div class="facebook">
    	<i class="fa fa-facebook"></i> <a href="{$allsettings.facebook}" target="_blank">Facebook</a>
    </div>
  	<div class="pinterest">
    	<i class="fa fa-pinterest"></i> <a href="{$allsettings.pinterest}" target="_blank">Pinterest</a>
    </div>
  </div>
</aside>

<div class="container bgcontainer">
<header id="header" class="">
  <div class="row">
  	<div class="col-sm-3 animated rollIn">
    	<a href="{$baseurl}/" title="{$allsettings.nama}"><img class="img-responsive img-rounded animated bounceIn" src="{Helper::fix_url($logo)}" alt="Logo {$allsettings.nama}" /></a>
    </div>
    <div class="col-sm-9">
    	<div class="row">
        	<div class="col-sm-7">
                <div id="contact_wrapper">
                    <div class="row" style="">
                        <div class="col-sm-7"><img src="{$baseurl}/templates/{$path_user}/assets/img/email.png" /> &nbsp; <a href="mailto:{$allsettings.email}"><!--<img src="{$baseurl}/templates/{$path_user}/assets/img/facebook.png" />--> {$allsettings.email}</a></div>
                        <div class="col-sm-4"><a href="#"><img src="{$baseurl}/templates/{$path_user}/assets/img/bbm.png" /> {$allsettings.bb}</a></div>
                    </div>
                    <div class="row">
                        <div class="col-sm-7"><a href="#"><img src="{$baseurl}/templates/{$path_user}/assets/img/whatsapp.png" /> {$allsettings.whatsapp}</a></div>
                        <div class="col-sm-5"><a href="ymsgr:sendim?{$allsettings.ym}" ><img src="{$baseurl}/templates/{$path_user}/assets/img/ym.png" /> {$allsettings.ym}</a></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-5">
                <a href="{$baseurl}/hasiltogel">
                    <div id="hasiltogel-wrapper">
                        <div class="row">
                            <div class="col-sm-7">
                                <div class="togelheading">HASIL TOGEL</div>
                                <div class="togelsub">HASIL SELENGKAPNYA</div>
                            </div>
                            <div class="col-sm-5"><div class="hasiltogel">{$togelterkini.hasil}</div></div>
                        </div>
                    </div>
                </a> 	
            </div>
        </div>
    </div>
  </div>
</header>

    <div id="navbar-wrapper">	
        <nav class="navbar">
          <div class="navbar-divider"></div>
          <div class="container" >
            <div class="navbar-header">
              <button aria-controls="navbar" aria-expanded="false" data-target="#navbar" data-toggle="collapse" class="navbar-toggle collapsed" type="button">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
              </button>
            </div>
            <div class="collapse navbar-collapse" id="navbar">
              <ul class="nav navbar-nav">
                <li class=""><a href="{$baseurl}/"><i class="fa fa-home"></i></a></li>
                <!--<li class="dropdown"> <a href="{$baseurl}/games" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">GAMES <span class="caret"></span></a>
                  <ul class="dropdown-menu">
                    {foreach from=$dataproduk item=katproduk}
                      {foreach from=$katproduk.produk item=produk}
                          {if preg_match("~^(?:f|ht)tps?://~i", $produk.linkpage)}
                            <li><a title="{$katproduk.nama_kategori} - {$produk.nama}" href="{$produk.linkpage}" target="_blank">{$produk.nama}</a></li>
                          {else}
                            <li><a title="{$katproduk.nama_kategori} - {$produk.nama}" href="{$baseurl}/page/{$produk.linkpage}.html">{$produk.nama}</a></li>
                          {/if}  
                      {/foreach}
                    {/foreach}
                  </ul>
                </li>-->
                <li><a href="{$baseurl}/games">GAMES</a></li>
                <li><a href="{$baseurl}/page/peraturan.html">PERATURAN</a></li>
                <li><a href="{$baseurl}/registration">DAFTAR</a></li>
                <li><a href="{$baseurl}/page/promo.html">PROMO</a></li>
                <li><a href="{$baseurl}/deposit">deposit</a></li>
                <li><a href="{$baseurl}/withdraw">withdraw</a></li>
                <li><a href="{$baseurl}/content/news" >berita bola</a></li>
                <li><a href="{$baseurl}/livescore.html">Livescore</a></li>
              </ul>
            </div><!--/.nav-collapse -->
          </div>
          <div class="navbar-divider"></div>
        </nav>
    </div>
    	<div id="runningtext">
          <marquee behavior="scroll">
          {$runningtext}
          </marquee>	
        </div>
