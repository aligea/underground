<?php /* Smarty version Smarty-3.0.8, created on 2016-02-02 04:30:59
         compiled from "E:\xampp-php5.4\htdocs\underground\armani88/templates/responsive/index.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1093556b03103550ca6-95223155%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7a9384e051288d01edb5372c331255960ca0278e' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\armani88/templates/responsive/index.tpl',
      1 => 1454387454,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1093556b03103550ca6-95223155',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<div id="banner-wrapper" class="container">
<div class="row">
	<div class="col-sm-8">
     
 <div id="" class="">
<script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/banner-rotator.slider/js/jssor.slider.min.js"></script> 
<script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/banner-rotator.slider/script.js"></script>    
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/banner-rotator.slider/style.css" type="text/css" />

    <div id="jssor_1" style="position: relative; margin: 0 ; top: 0px; left: 0px; width: 644px; height: 319px; overflow: hidden; visibility: hidden;">
        <!-- Loading Screen -->
        <div data-u="loading" style="position: absolute; top: 0px; left: 0px;">
            <div style="filter: alpha(opacity=70); opacity: 0.7; position: absolute; display: block; top: 0px; left: 0px; width: 100%; height: 100%;"></div>
            <div style="position:absolute;display:block;background:url('img/loading.gif') no-repeat center center;top:0px;left:0px;width:100%;height:100%;"></div>
        </div>
        <div data-u="slides" style="cursor: default; position: relative; top: 0px; left: 0px; width: 644px; height: 319px; overflow: hidden;">
            
          <?php  $_smarty_tpl->tpl_vars['banner'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('allbanner')->value['atas']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['banner']->key => $_smarty_tpl->tpl_vars['banner']->value){
?>
          	<div>
            	<a class="fancybox" rel="gallery1" href="<?php echo $_smarty_tpl->tpl_vars['banner']->value['url_image'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['banner']->value['title'];?>
">
                <img data-u="image" src="<?php echo $_smarty_tpl->tpl_vars['banner']->value['url_image'];?>
" />
                </a>
            </div>
          <?php }} ?>
        </div>
        <!-- Bullet Navigator -->
        <div data-u="navigator" class="jssorb01" style="bottom:16px;right:16px;">
            <div data-u="prototype" style="width:12px;height:12px;"></div>
        </div>
        <!-- Arrow Navigator -->
        <span data-u="arrowleft" class="jssora05l" style="top:0px;left:8px;width:40px;height:40px;" data-autocenter="2"></span>
        <span data-u="arrowright" class="jssora05r" style="top:0px;right:8px;width:40px;height:40px;" data-autocenter="2"></span>
        <a href="http://www.jssor.com" style="display:none">Bootstrap Carousel</a>
    </div>
    <script>
        jssor_1_slider_init();
    </script>
 
   <!-- Add fancyBox -->
  <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/fancyapps-fancyBox-18d1712/source/jquery.fancybox.css?v=2.1.5" type="text/css" media="screen" />
  <script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/fancyapps-fancyBox-18d1712/source/jquery.fancybox.pack.js?v=2.1.5"></script> 

  <script>
$(document).ready(function() {
	$(".fancybox").fancybox({
		'padding'		: 0,
		openEffect	: 'elastic',
		closeEffect	: 'elastic'
	});
});
</script> 
 
 
 <?php $_smarty_tpl->tpl_vars['bannerpopup'] = new Smarty_variable('', null, null);?>
 <?php  $_smarty_tpl->tpl_vars['popup'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('allbanner')->value['popup']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['popup']->key => $_smarty_tpl->tpl_vars['popup']->value){
?>
 	<?php $_smarty_tpl->tpl_vars['bannerpopup'] = new Smarty_variable($_smarty_tpl->tpl_vars['popup']->value['url_image'], null, null);?>
 <?php }} ?>
 <?php if ($_smarty_tpl->getVariable('bannerpopup')->value!=''){?>
  <script>
  $(document).ready(function(){
  	$.fancybox({
			'padding'		: 0,
			'href'			: '<?php echo $_smarty_tpl->getVariable('bannerpopup')->value;?>
',
			'title'   		: '',
			'transitionIn'	: 'elastic',
			'transitionOut'	: 'elastic'
	});
  });
  </script>
  <?php }?>
  
 </div>
    
    </div>
    <div class="col-sm-4">
    	<div id="side_livechat" class="row">
              <div class="col-sm-12 col-xs-6 ym"><a href="ymsgr:sendim?<?php echo $_smarty_tpl->getVariable('setting')->value['ym1'];?>
"><?php echo $_smarty_tpl->getVariable('setting')->value['ym1'];?>
</a></div>
              <div class="col-sm-12 col-xs-6 bbm"><?php echo $_smarty_tpl->getVariable('setting')->value['bb'];?>
</div>
              <div class="col-sm-12 col-xs-6 phone"><?php echo $_smarty_tpl->getVariable('setting')->value['telpon'];?>
</div>
              <div class="col-sm-12 col-xs-6 whatsapp"><?php echo $_smarty_tpl->getVariable('setting')->value['whatsapp'];?>
</div>
              <div class="col-sm-12 col-xs-6 line"><?php echo $_smarty_tpl->getVariable('setting')->value['line'];?>
</div>
        </div>
    </div>
</div>


</div>

<div class="container hidden-md hidden-sm hidden-xs" id="content-wrapper">
    <div class="row">
        <div class="col-sm-3 col-xs-6">
            <img class="img-responsive" alt="step by step" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/images/crop1.png">
        </div>
        <div class="col-sm-3 col-xs-6">
            <img class="img-responsive" alt="step by step" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/images/crop2.png">
        </div>
        <div class="col-sm-3 col-xs-6" >
            <img class="img-responsive" alt="step by step" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/images/crop3.png">
        </div>
        <div class="col-sm-3 col-xs-6">
            <div id="hasiltogel-wrapper">
                <div class="tgltogel">Tgl. <?php echo $_smarty_tpl->getVariable('togelterkini')->value['tanggal'];?>
</div>
                <div class="hasiltogel"><?php echo $_smarty_tpl->getVariable('togelterkini')->value['hasil'];?>
</div>
                <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/hasiltogel">Lihat data periode sebelumnya</a>
            </div>
        </div>
    </div>

</div>

<div class="container" id="homenews-wrapper">
<div class="row" id="homenews-header">
	<div class="col-xs-6"><h3>BERITA TERBARU</h3></div>
    <div class="col-xs-6" align="right"><h3 class="hvr-float-shadow"><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/content/news">BERITA LAINNYA</a></h3></div>
</div>

<div class="row">
<?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('homenews')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
  <div class="col-sm-6 col-md-4">
    <div class="thumbnail">
      <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/resize?file=<?php echo $_smarty_tpl->tpl_vars['data']->value['fakefilename'];?>
&w=290&h=125" alt="image of <?php echo $_smarty_tpl->tpl_vars['data']->value['judul'];?>
">
      <div class="caption">
        <h3 title="<?php echo $_smarty_tpl->tpl_vars['data']->value['judul'];?>
"><?php echo $_smarty_tpl->tpl_vars['data']->value['judul'];?>
</h3>
        <p title="<?php echo $_smarty_tpl->tpl_vars['data']->value['simple'];?>
"><?php echo $_smarty_tpl->tpl_vars['data']->value['simple'];?>
</p>
        <p><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/content/news/<?php echo $_smarty_tpl->tpl_vars['data']->value['alias'];?>
.html" class="btn btn-link hvr-pulse-shrink" role="button" title="Klik untuk melihat detail">Selengkapnya ...</a></p>
      </div>
    </div>
  </div> 
<?php }} ?>
</div>
</div>

<div id="game-slider">
<div class="container">
<div class="" id="slider-produk">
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
  <div class="item"><img src="<?php echo $_smarty_tpl->tpl_vars['produk']->value['logo'];?>
" /></div>
  <?php }} ?>
<?php }} ?>
  
  <!--<div class="item"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/images/games/icon/88tangkas.png" /></div>
  <div class="item"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/images/games/icon/cbo855.png" /></div>
  <div class="item"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/images/games/icon/1scasino.png" /></div>
  <div class="item"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/images/games/icon/88tangkas.png" /></div>
  <div class="item"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/images/games/icon/cbo855.png" /></div>
  <div class="item"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/images/games/icon/1scasino.png" /></div>
  <div class="item"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/images/games/icon/88tangkas.png" /></div>
  <div class="item"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/images/games/icon/cbo855.png" /></div>-->
</div>
</div>

<script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/owl.carousel/owl-carousel/owl.carousel.min.js"></script>
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/owl.carousel/owl-carousel/owl.carousel.css" type="text/css" />
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/owl.carousel/owl-carousel/owl.transitions.css" type="text/css" />
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/owl.carousel/owl-carousel/owl.theme.css" type="text/css" />
<script>
$(document).ready(function(){
   $("#slider-produk").owlCarousel({
      autoPlay: 3000, //Set AutoPlay to 3 seconds
 	  navigation : false,
	  pagination : false,
      items : 4,
      /*itemsDesktop : [1199,6],
      itemsDesktopSmall : [979,6]*/
 
  }); 
 });
</script>
	

</div>

<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
