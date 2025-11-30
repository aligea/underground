<?php /* Smarty version Smarty-3.0.8, created on 2016-04-05 14:04:09
         compiled from "templates/responsive/common/header.tpl" */ ?>
<?php /*%%SmartyHeaderCode:108055703636988b908-30500669%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'd3e4edeaf7068c7006883c5b922486ec7d2a2e77' => 
    array (
      0 => 'templates/responsive/common/header.tpl',
      1 => 1459337221,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '108055703636988b908-30500669',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!DOCTYPE html>
<html lang="id" xml:lang="en" prefix="og: http://ogp.me/ns#" xmlns:og="http://ogp.me/ns#" xmlns:fb="http://www.facebook.com/2008/fbml">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

<meta property="og:type" content="<?php echo $_smarty_tpl->getVariable('og')->value['type'];?>
" />
<meta property="og:title" content="<?php echo $_smarty_tpl->getVariable('og')->value['title'];?>
" />
<meta property="og:url" content="<?php echo $_smarty_tpl->getVariable('og')->value['url'];?>
" />
<meta property="og:image" content="<?php echo $_smarty_tpl->getVariable('og')->value['image'];?>
" />
<meta property="og:description" content="<?php echo $_smarty_tpl->getVariable('og')->value['description'];?>
" />
<meta property="og:site_name" content="<?php echo $_smarty_tpl->getVariable('og')->value['site_name'];?>
" />

<title><?php echo $_smarty_tpl->getVariable('meta_title')->value;?>
</title>

<meta name="description" content="<?php echo $_smarty_tpl->getVariable('meta_description')->value;?>
" />
<meta name="keywords" content="<?php echo $_smarty_tpl->getVariable('meta_keyword')->value;?>
" />

<link rel="icon" type="image/png" href="<?php echo $_smarty_tpl->getVariable('favico')->value;?>
" />
<link rel='shortcut icon' type='image/vnd.microsoft.icon' href='<?php echo $_smarty_tpl->getVariable('favico')->value;?>
'/>
<link rel="icon" href='<?php echo $_smarty_tpl->getVariable('favico')->value;?>
' type="image/x-icon" />
<link rel="shortcut icon" href='<?php echo $_smarty_tpl->getVariable('favico')->value;?>
' type="image/x-icon" />

<!-- Bootstrap core CSS -->
<link href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/bootstrap-3.3.5-dist/css/bootstrap.min.css" rel="stylesheet" type="text/css">
<link href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/css/animate.css" rel="stylesheet" type="text/css">
<link href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/css/font-awesome.min.css" rel="stylesheet" type="text/css">
<link href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/css/style.css" rel="stylesheet" type="text/css">
<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
<!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/js/jquery-1.9.1.min.js"></script>
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/js/jquery-migrate-1.2.1.min.js"></script>
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/bootstrap-3.3.5-dist/js/bootstrap.min.js"></script>

<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/js/jquery.number.min.js"></script>

<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/validation/js/jquery.validationEngine.js"></script>
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/validation/js/languages/jquery.validationEngine-en.js"></script>
<link href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/validation/css/validationEngine.jquery.css" rel="stylesheet" type="text/css" />

<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/js/script.js"></script>

<?php echo $_smarty_tpl->getVariable('allsettings')->value['script_head'];?>

</head>
<body style="background-image:url(<?php echo Helper::fix_url($_smarty_tpl->getVariable('allsettings')->value['wallpaper']);?>
);">

<aside id="sideleft" class="floatside visible-lg animated bounceInLeft">
    <div class="item_sidefloat">
      <div class="baris_kontak">
      	<span class="icon"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/bbm.png"></span>
        <span class="value"><?php echo $_smarty_tpl->getVariable('setting')->value['bb'];?>
</span>
      </div>
      <div class="baris_kontak">
      	<span class="icon"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/whatsapp.png"></span>
        <span class="value"><?php echo $_smarty_tpl->getVariable('setting')->value['whatsapp'];?>
</span>
      </div>
      <div class="baris_kontak">
      	<span class="icon"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/line.png"></span>
        <span class="value"><?php echo $_smarty_tpl->getVariable('setting')->value['line'];?>
</span>
      </div>
      <div class="baris_kontak">
      	<span class="icon"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/wechat.png"></span>
        <span class="value"><?php echo $_smarty_tpl->getVariable('allsettings')->value['wechat'];?>
</span>
      </div>
      
    </div>
</aside>
<aside id="sideright" class="floatside visible-lg animated bounceInRight">
            <div id="hasiltogel-wrapper" class="hvr-float-shadow item_sidefloat">
                <div class="row tgltogel" >
                	<div class="col-xs-6"> Tanggal.</div>
                    <div class="col-xs-6"><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/hasiltogel"><?php echo $_smarty_tpl->getVariable('togelterkini')->value['tanggal'];?>
</a></div>
                </div>
                <div class="hasiltogel"><?php echo $_smarty_tpl->getVariable('togelterkini')->value['hasil'];?>
</div>
                <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/hasiltogel">Lihat data periode sebelumnya</a>
            </div>

    <div class="item_sidefloat hvr-float-shadow">
        <a title="Download Nawala Unblocker" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/download/unblocknawala.zip"><img class="" alt="Nawala Unblocker" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/nawala.png"></a>
    </div>
    <div class="item_sidefloat hvr-float-shadow">
        <a title="Download Tangkas " href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/download/tangkasnet.exe"><img class="" alt="Tangkas" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/tangkas.png"></a>
    </div>
</aside>

<header id="header" class="container">
  <div class="row">
  	<div class="col-sm-4">
    	<a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/" title="<?php echo $_smarty_tpl->getVariable('allsettings')->value['nama'];?>
"><img class="img-responsive img-rounded animated bounceIn" src="<?php echo Helper::fix_url($_smarty_tpl->getVariable('logo')->value);?>
" alt="Logo <?php echo $_smarty_tpl->getVariable('allsettings')->value['nama'];?>
" /></a>
    </div>
    <div class="col-sm-8">
    	<div id="runningtext">
          <marquee behavior="scroll">
          <?php echo $_smarty_tpl->getVariable('runningtext')->value;?>

          </marquee>	
        </div>
    </div>
  </div>
</header>

<div class="container bgcontainer">
    <div id="navbar-wrapper">	
        <nav class="navbar">
          <div class="navbar-divider"></div>
          <div class="container" style="padding-left:5px;padding-right:5px;">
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
                <li class=""><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/">HOME</a></li>
                <li class="dropdown"> <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">PRODUCTS <span class="caret"></span></a>
                  <ul class="dropdown-menu">
                    <?php  $_smarty_tpl->tpl_vars['katproduk'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('dataproduk')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['katproduk']->key => $_smarty_tpl->tpl_vars['katproduk']->value){
?>
                      <?php  $_smarty_tpl->tpl_vars['produk'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['katproduk']->value['produk']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['produk']->key => $_smarty_tpl->tpl_vars['produk']->value){
?>
                          <?php if (preg_match("~^(?:f|ht)tps?://~i",$_smarty_tpl->tpl_vars['produk']->value['linkpage'])){?>
                            <li><a title="<?php echo $_smarty_tpl->tpl_vars['katproduk']->value['nama_kategori'];?>
 - <?php echo $_smarty_tpl->tpl_vars['produk']->value['nama'];?>
" href="<?php echo $_smarty_tpl->tpl_vars['produk']->value['linkpage'];?>
" target="_blank"><?php echo $_smarty_tpl->tpl_vars['produk']->value['nama'];?>
</a></li>
                          <?php }else{ ?>
                            <li><a title="<?php echo $_smarty_tpl->tpl_vars['katproduk']->value['nama_kategori'];?>
 - <?php echo $_smarty_tpl->tpl_vars['produk']->value['nama'];?>
" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/<?php echo $_smarty_tpl->tpl_vars['produk']->value['linkpage'];?>
.html"><?php echo $_smarty_tpl->tpl_vars['produk']->value['nama'];?>
</a></li>
                          <?php }?>  
                      <?php }} ?>
                    <?php }} ?>
                  </ul>
                </li>
                <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/peraturan.html">PERATURAN</a></li>
                <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/registration">DAFTAR</a></li>
                <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/promo.html">PROMO</a></li>
                <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/deposit">deposit</a></li>
                <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/withdraw">withdraw</a></li>
                <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/content/news" target="_blank">berita bola</a></li>
                <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/livescore.html">Livescore</a></li>
              </ul>
            </div><!--/.nav-collapse -->
          </div>
          <div class="navbar-divider"></div>
        </nav>
    </div>
