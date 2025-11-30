<?php /* Smarty version Smarty-3.0.8, created on 2016-04-23 10:46:11
         compiled from "E:\xampp-php5.4\htdocs\underground\28bwin/templates/responsive/index.tpl" */ ?>
<?php /*%%SmartyHeaderCode:17493571af0038a6814-93665082%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '973899fc64ab6a814d32c749cfb9751ef542b9fc' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\28bwin/templates/responsive/index.tpl',
      1 => 1461383164,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '17493571af0038a6814-93665082',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<section class="row" style="margin-bottom:10px;">
	<div class="col-md-8" style="padding-right:0;">
        <div id="slider-carousel" class="carousel slide" data-ride="carousel">
          <ol class="carousel-indicators">
            <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable(0, null, null);?>
            <?php  $_smarty_tpl->tpl_vars['itemBanner'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('allbanner')->value['atas']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['itemBanner']->key => $_smarty_tpl->tpl_vars['itemBanner']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['itemBanner']->key;
?>
            <li data-target="#slider-carousel" data-slide-to="<?php echo $_smarty_tpl->getVariable('index')->value;?>
" <?php if ($_smarty_tpl->getVariable('index')->value==0){?> class="active" <?php }?>></li>
            <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable($_smarty_tpl->getVariable('index')->value+1, null, null);?>
            <?php }} ?>
          </ol>
          <div class="carousel-inner"> <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable(0, null, null);?>
            <?php  $_smarty_tpl->tpl_vars['bannerobjek'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('allbanner')->value['atas']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['bannerobjek']->key => $_smarty_tpl->tpl_vars['bannerobjek']->value){
?>
            <div class="item <?php if ($_smarty_tpl->getVariable('index')->value==0){?> active <?php }?>" style="padding-left:0;" align="center"> 
            	<?php $_smarty_tpl->tpl_vars['fakefile_url'] = new Smarty_variable(Helper::create_fake_filename($_smarty_tpl->tpl_vars['bannerobjek']->value['banner']), null, null);?>
            	<a class="fancybox" rel="gallery1" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
" title="<?php echo $_smarty_tpl->tpl_vars['bannerobjek']->value['title'];?>
"> 
                  <img class="img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/resize?file=<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
&w=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_banner_width'];?>
&h=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_banner_height'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['bannerobjek']->value['title'];?>
" original="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
"> 
                </a> 
            </div>
            <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable($_smarty_tpl->getVariable('index')->value+1, null, null);?>
            <?php }} ?> </div>
          <!--<a href="#slider-carousel" class="left control-carousel hidden-xs" data-slide="prev"> <i class="fa fa-angle-left"></i> </a> <a href="#slider-carousel" class="right control-carousel hidden-xs" data-slide="next"> <i class="fa fa-angle-right"></i> </a> -->
          </div>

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
    <div class="col-md-4" align="center" style="padding-left:0; padding-left:20px;">
    <?php  $_smarty_tpl->tpl_vars['bannerobjek'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('allbanner')->value['kanan']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['bannerobjek']->key => $_smarty_tpl->tpl_vars['bannerobjek']->value){
?>
    	<?php $_smarty_tpl->tpl_vars['fakefile_url'] = new Smarty_variable(Helper::create_fake_filename($_smarty_tpl->tpl_vars['bannerobjek']->value['banner']), null, null);?>
        <a  href="<?php echo $_smarty_tpl->tpl_vars['bannerobjek']->value['link'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['bannerobjek']->value['title'];?>
"> 
            <img class="img-responsive full-width" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
" />
        </a>
    <?php }} ?>
    </div>
</section>

<section class="row">
	<div class="col-md-4">
    <section class="row">
        <div class="col-xs-6 animated rotateIn" align="center">
            <a href="#" class=""><img class="img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/gm1.jpg" /></a>
        </div>
        <div class="col-xs-6 animated rotateIn" align="center">
            <a href="#" class=""><img class="img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/gm2.jpg" /></a>
        </div>
        </section>
    </div>
    
    <div class="col-md-4">
    <section class="row">
        <div class="col-xs-6 animated rotateIn" align="center">
            <a href="#" class=""><img class="img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/gm3.jpg" /></a>
        </div>
        <div class="col-xs-6 animated rotateIn" align="center">
            <a href="#" class=""><img class="img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/gm4.jpg" /></a>
        </div>
    </section>
    </div>
    
	
	<div class="col-md-4">
    <section class="row">
        <div class="col-xs-6 animated rotateIn" align="center">
            <a href="#" class=""><img class="img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/gm5.jpg" /></a>
        </div>
        <div class="col-xs-6 animated rotateIn" align="center">
            <a href="#" class=""><img class="img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/gm6.jpg" /></a>
        </div>
        </section>
    </div>
</section>


<section class="container-fluid" id="content-wrapper">

    <div class="row">
    <p>&nbsp;</p>
    	<div class="col-md-3">WE ACCEPT PAYMENT FROM</div>
        <div class="col-md-6">
          <div class="row">
          	<div class="col-sm-3 col-xs-6"><img class="img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/bank-bca.png" /></div>
            <div class="col-sm-3 col-xs-6"><img class="img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/bank-mandiri.png" /></div>
            <div class="col-sm-3 col-xs-6"><img class="img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/bank-bni.png" /></div>
            <div class="col-sm-3 col-xs-6"><img class="img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/bank-bri.png" /></div>
          </div>
        </div>
        <div class="col-md-3"><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/jadwalbank.html">INFORMASI JAM ONLINE</a></div>
    </div>
    <hr class="border" />
    <div class="row">
    	<div class="col-xs-12">
        	<div class="page-header">
            	<h2 style="line-height:16px; font-size:24px;">BERITA BOLA</h2>
                <h4 style="color:#fff; opacity:0.5; font-size:14px; font-weight:normal;">TERUPDATE &amp; TERLENGKAP</h4>
            </div>
        </div>
    </div>
    <div class="row" id="homenews-wrapper">
    <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('homenews')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
    	<div class="col-md-4">
        	<h4><?php echo $_smarty_tpl->tpl_vars['data']->value['judul'];?>
</h4>
            <p title="<?php echo $_smarty_tpl->tpl_vars['data']->value['simple'];?>
" class="text-muted"><?php echo $_smarty_tpl->tpl_vars['data']->value['simple'];?>
</p>
            <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/content/news/<?php echo $_smarty_tpl->tpl_vars['data']->value['alias'];?>
.html" class="hvr-pulse-shrink" role="button" title="Klik untuk melihat detail">Selengkapnya ...</a>
        </div>
    <?php }} ?>
    </div>
</section>

<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>