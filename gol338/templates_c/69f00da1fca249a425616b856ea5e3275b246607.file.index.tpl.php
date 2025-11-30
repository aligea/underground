<?php /* Smarty version Smarty-3.0.8, created on 2016-03-28 18:42:36
         compiled from "E:\xampp-php5.4\htdocs\underground\gol338/templates/responsive/index.tpl" */ ?>
<?php /*%%SmartyHeaderCode:3014856f918ac6ecbf1-08770929%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '69f00da1fca249a425616b856ea5e3275b246607' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\gol338/templates/responsive/index.tpl',
      1 => 1457426570,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '3014856f918ac6ecbf1-08770929',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<div class="">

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

<style>
#katproduk_wrapper{
margin-bottom:0px;

}
#katproduk_wrapper .item-produk-game{
background-repeat:no-repeat;
margin-bottom:10px;
min-height:215px;
}
#katproduk_wrapper ul{
display:block;
position:absolute;
bottom:12%;
right:15px;
padding:0;
margin:0;
text-align:right;
}

#katproduk_wrapper ul li{
padding:0;
margin:0;
list-style:none;
display:block;
height:30px;
background-color:#c90101;
color:#fff;
margin-bottom:10px;
margin-top:10px;
padding-left:10px;
padding-right:10px;
padding-top:5px;

}

#katproduk_wrapper ul li a{
color:#fff;
}
#katproduk_wrapper ul li a:hover{
text-decoration:none;
font-weight:bold;
}

#katproduk_wrapper #game_bola-tangkas{
background-image:url('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/katproduk-3.jpg');
}
#katproduk_wrapper #game_casino{
background-image:url('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/katproduk-2.jpg');
}
#katproduk_wrapper #game_sportsbook{
background-image:url('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/katproduk-1.jpg');
}
#katproduk_wrapper #game_togel{
background-image:url('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/katproduk-4.jpg');
}

#katproduk_wrapper #game_bola-tangkas, #katproduk_wrapper #game_casino, #katproduk_wrapper #game_sportsbook, #katproduk_wrapper #game_togel {
background-size:100%;
}

</style>

<div class="">
    <div id="langkahmain_wrapper">
      <div class="row ">
        <div class="col-sm-3 col-xs-6 animated bounceIn">
          <a title="Klik untuk registrasi" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/registration"><img class="img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/step-4.jpg" /></a>
        </div>
        <div class="col-sm-3 col-xs-6 animated bounceIn">
          <a title="Klik untuk deposit " href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/deposit"><img class="img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/step-3.jpg" /></a>
        </div>
        <div class="col-sm-3 col-xs-6 animated bounceIn">
          <a title="Klik untuk melihat cara main" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/peraturan.html"><img class="img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/step-2.jpg" /></a>
        </div>
        <div class="col-sm-3 col-xs-6 animated bounceIn">
          <a title="Klik untuk withdrap" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/withdraw"><img class="img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/step-1.jpg" /></a>
        </div>
      </div>
    </div>

    <div id="katproduk_wrapper">
      <div class="row">
        <?php  $_smarty_tpl->tpl_vars['katproduk'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('dataproduk')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['katproduk']->key => $_smarty_tpl->tpl_vars['katproduk']->value){
?>
          <div class="col-md-3 col-sm-6 col-xs-6 animated rotateIn">
            <div class="item-produk-game" id="game_<?php echo strtolower(Helper::friendlyString($_smarty_tpl->tpl_vars['katproduk']->value['nama_kategori']));?>
" title="<?php echo $_smarty_tpl->tpl_vars['katproduk']->value['nama_kategori'];?>
">
                <ul>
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
                </ul>
            	<div class="clearfix" style="clear:both;"></div>
            </div>
          </div>
        <?php }} ?>
      </div>
    </div>

  <div class="row">
  	<div class="col-sm-9">
    <div id="homenews_wrapper">
      <div class="page-header" id="homenews-header">
      	<h3>BERITA TERBARU</h3>
      </div>
      <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('homenews')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
      <div class="row item_berita">
      	<div class="col-sm-4">
            <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/resize?file=<?php echo $_smarty_tpl->tpl_vars['data']->value['fakefilename'];?>
&w=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_product_width'];?>
&h=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_product_height'];?>
" alt="image of <?php echo $_smarty_tpl->tpl_vars['data']->value['judul'];?>
" class="img-rounded img-responsive">
        </div>
        <div class="col-sm-8">
          <article>
            <h4><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/content/news/<?php echo $_smarty_tpl->tpl_vars['data']->value['alias'];?>
.html" class="hvr-grow-shadow" title="Klik untuk melihat detail"><?php echo $_smarty_tpl->tpl_vars['data']->value['judul'];?>
</a></h4>
            <time datetime="<?php echo $_smarty_tpl->tpl_vars['data']->value['tanggal'];?>
"><?php echo date('d/m/Y',strtotime($_smarty_tpl->tpl_vars['data']->value['tanggal']));?>
</time>
            <p title="<?php echo $_smarty_tpl->tpl_vars['data']->value['simple'];?>
"><?php echo $_smarty_tpl->tpl_vars['data']->value['simple'];?>
</p>
            <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/content/news/<?php echo $_smarty_tpl->tpl_vars['data']->value['alias'];?>
.html" class="hvr-pulse-shrink" role="button" title="Klik untuk melihat detail">Selengkapnya ...</a>
          </article>
              
        </div>
      </div>
      <?php }} ?>
      <div class="row item_berita"><div class="clearfix"></div></div>
    </div>
    
    </div>
    <div class="col-sm-3">
    
     <div class="row">
       <div class="col-sm-12 col-xs-6">
     <div id="jadwalbank_wrapper">
      <div class="page-header"  id="homenews-header2">
      	<h3 align="center">JADWAL BANK</h3>
      </div> 
      
            <div class="row jadwalbank">
              <div class="col-xs-6" align="center">
                <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/bank-bca.png" />
              </div>
              <div class="col-xs-6">
                <div class="txt-yellow">Senin - Jumat</div>
                <div>21.00 - 01.00</div>
                <br>
                <div class="txt-yellow">Sabtu - Minggu</div>
                <div>21.00 - 23.00</div>

              </div>
            </div>
            <div class="row jadwalbank">
              <div class="col-xs-6" align="center">
                <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/bank-bri.png" />
              </div>
              <div class="col-xs-6">
                <div class="txt-yellow">Senin - Minggu</div>
                <div>00.00 - 06.00</div>
              </div>
            </div>
            <div class="row jadwalbank">
              <div class="col-xs-6" align="center">
                <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/bank-bni.png" />
              </div>
              <div class="col-xs-6">
                <div class="txt-yellow">Senin - Minggu</div>
                <div>Online 24 Jam</div>
              </div>
            </div>
            <div class="row jadwalbank">
              <div class="col-xs-6" align="center">
                <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/bank-mandiri.png" />
              </div>
              <div class="col-xs-6">
                <div class="txt-yellow">Senin - Jumat</div>
                <div>22.45 - 04.00</div>
                <br>
                <div class="txt-yellow">Sabtu - Minggu</div>
                <div>22.00 - 04.00</div>
              </div>
            </div>
     <br />
     </div>     
       </div>
       <div class="col-sm-12 col-xs-6">
       <div id="twitterfeed_wrapper">
           <?php echo $_smarty_tpl->getVariable('allsettings')->value['twitter_api'];?>

           
             
            <div id="fb-root"></div>
            <script>(function(d, s, id) {
            var js, fjs = d.getElementsByTagName(s)[0];
            if (d.getElementById(id)) return;
            js = d.createElement(s); js.id = id;
            js.src = "//connect.facebook.net/id_ID/sdk.js#xfbml=1&version=v2.5";
            fjs.parentNode.insertBefore(js, fjs);
            }(document, 'script', 'facebook-jssdk'));</script>
            <div style="margin-bottom:10px; height:330px; overflow:hidden;" class="fb-page" data-href="https://www.facebook.com/fikalin323.terbaik.terpercaya/" data-tabs="timeline" data-small-header="true" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true"><div class="fb-xfbml-parse-ignore"><blockquote cite="https://www.facebook.com/fikalin323.terbaik.terpercaya/"><a href="https://www.facebook.com/fikalin323.terbaik.terpercaya/">Gol338, Terbaik &amp; Terpercaya</a></blockquote></div></div>
            
           
        </div>
       </div>
     </div>
               
	  
      </div>
  </div>
</div>

<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>