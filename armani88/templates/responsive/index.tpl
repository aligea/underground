{include file = "templates/{$path_user}/common/header.tpl"}

<div id="banner-wrapper" class="container">
<div class="row">
	<div class="col-sm-8">
     
 <div id="" class="">
<script type="text/javascript" src="{$baseurl}/templates/{$path_user}/assets/plugins/banner-rotator.slider/js/jssor.slider.min.js"></script> 
<script type="text/javascript" src="{$baseurl}/templates/{$path_user}/assets/plugins/banner-rotator.slider/script.js"></script>    
<link rel="stylesheet" href="{$baseurl}/templates/{$path_user}/assets/plugins/banner-rotator.slider/style.css" type="text/css" />

    <div id="jssor_1" style="position: relative; margin: 0 ; top: 0px; left: 0px; width: 644px; height: 319px; overflow: hidden; visibility: hidden;">
        <!-- Loading Screen -->
        <div data-u="loading" style="position: absolute; top: 0px; left: 0px;">
            <div style="filter: alpha(opacity=70); opacity: 0.7; position: absolute; display: block; top: 0px; left: 0px; width: 100%; height: 100%;"></div>
            <div style="position:absolute;display:block;background:url('img/loading.gif') no-repeat center center;top:0px;left:0px;width:100%;height:100%;"></div>
        </div>
        <div data-u="slides" style="cursor: default; position: relative; top: 0px; left: 0px; width: 644px; height: 319px; overflow: hidden;">
            
          {foreach from=$allbanner.atas item=banner}
          	<div>
            	<a class="fancybox" rel="gallery1" href="{$banner.url_image}" title="{$banner.title}">
                <img data-u="image" src="{$banner.url_image}" />
                </a>
            </div>
          {/foreach}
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
  <link rel="stylesheet" href="{$baseurl}/templates/{$path_user}/assets/plugins/fancyapps-fancyBox-18d1712/source/jquery.fancybox.css?v=2.1.5" type="text/css" media="screen" />
  <script type="text/javascript" src="{$baseurl}/templates/{$path_user}/assets/plugins/fancyapps-fancyBox-18d1712/source/jquery.fancybox.pack.js?v=2.1.5"></script> 

  <script>
$(document).ready(function() {
	$(".fancybox").fancybox({
		'padding'		: 0,
		openEffect	: 'elastic',
		closeEffect	: 'elastic'
	});
});
</script> 
 
 
 {$bannerpopup = ""}
 {foreach from=$allbanner.popup item=popup}
 	{$bannerpopup = $popup.url_image}
 {/foreach}
 {if $bannerpopup != ""}
  <script>
  $(document).ready(function(){
  	$.fancybox({
			'padding'		: 0,
			'href'			: '{$bannerpopup}',
			'title'   		: '',
			'transitionIn'	: 'elastic',
			'transitionOut'	: 'elastic'
	});
  });
  </script>
  {/if}
  
 </div>
    
    </div>
    <div class="col-sm-4">
    	<div id="side_livechat" class="row">
              <div class="col-sm-12 col-xs-6 ym"><a href="ymsgr:sendim?{$setting.ym1}">{$setting.ym1}</a></div>
              <div class="col-sm-12 col-xs-6 bbm">{$setting.bb}</div>
              <div class="col-sm-12 col-xs-6 phone">{$setting.telpon}</div>
              <div class="col-sm-12 col-xs-6 whatsapp">{$setting.whatsapp}</div>
              <div class="col-sm-12 col-xs-6 line">{$setting.line}</div>
        </div>
    </div>
</div>


</div>

<div class="container hidden-md hidden-sm hidden-xs" id="content-wrapper">
    <div class="row">
        <div class="col-sm-3 col-xs-6">
            <img class="img-responsive" alt="step by step" src="{$baseurl}/templates/{$path_user}/assets/images/crop1.png">
        </div>
        <div class="col-sm-3 col-xs-6">
            <img class="img-responsive" alt="step by step" src="{$baseurl}/templates/{$path_user}/assets/images/crop2.png">
        </div>
        <div class="col-sm-3 col-xs-6" >
            <img class="img-responsive" alt="step by step" src="{$baseurl}/templates/{$path_user}/assets/images/crop3.png">
        </div>
        <div class="col-sm-3 col-xs-6">
            <div id="hasiltogel-wrapper">
                <div class="tgltogel">Tgl. {$togelterkini.tanggal}</div>
                <div class="hasiltogel">{$togelterkini.hasil}</div>
                <a href="{$baseurl}/hasiltogel">Lihat data periode sebelumnya</a>
            </div>
        </div>
    </div>

</div>

<div class="container" id="homenews-wrapper">
<div class="row" id="homenews-header">
	<div class="col-xs-6"><h3>BERITA TERBARU</h3></div>
    <div class="col-xs-6" align="right"><h3 class="hvr-float-shadow"><a href="{$baseurl}/content/news">BERITA LAINNYA</a></h3></div>
</div>

<div class="row">
{foreach from=$homenews item=data}
  <div class="col-sm-6 col-md-4">
    <div class="thumbnail">
      <img src="{$baseurl}/img/resize?file={$data.fakefilename}&w=290&h=125" alt="image of {$data.judul}">
      <div class="caption">
        <h3 title="{$data.judul}">{$data.judul}</h3>
        <p title="{$data.simple}">{$data.simple}</p>
        <p><a href="{$baseurl}/content/news/{$data.alias}.html" class="btn btn-link hvr-pulse-shrink" role="button" title="Klik untuk melihat detail">Selengkapnya ...</a></p>
      </div>
    </div>
  </div> 
{/foreach}
</div>
</div>

<div id="game-slider">
<div class="container">
<div class="" id="slider-produk">
{foreach from=$dataproduk item=katproduk}
  {foreach from=$katproduk.produk item=produk}
  <div class="item"><img src="{$produk.logo}" /></div>
  {/foreach}
{/foreach}
  
  <!--<div class="item"><img src="{$baseurl}/images/games/icon/88tangkas.png" /></div>
  <div class="item"><img src="{$baseurl}/images/games/icon/cbo855.png" /></div>
  <div class="item"><img src="{$baseurl}/images/games/icon/1scasino.png" /></div>
  <div class="item"><img src="{$baseurl}/images/games/icon/88tangkas.png" /></div>
  <div class="item"><img src="{$baseurl}/images/games/icon/cbo855.png" /></div>
  <div class="item"><img src="{$baseurl}/images/games/icon/1scasino.png" /></div>
  <div class="item"><img src="{$baseurl}/images/games/icon/88tangkas.png" /></div>
  <div class="item"><img src="{$baseurl}/images/games/icon/cbo855.png" /></div>-->
</div>
</div>

<script type="text/javascript" src="{$baseurl}/templates/{$path_user}/assets/plugins/owl.carousel/owl-carousel/owl.carousel.min.js"></script>
<link rel="stylesheet" href="{$baseurl}/templates/{$path_user}/assets/plugins/owl.carousel/owl-carousel/owl.carousel.css" type="text/css" />
<link rel="stylesheet" href="{$baseurl}/templates/{$path_user}/assets/plugins/owl.carousel/owl-carousel/owl.transitions.css" type="text/css" />
<link rel="stylesheet" href="{$baseurl}/templates/{$path_user}/assets/plugins/owl.carousel/owl-carousel/owl.theme.css" type="text/css" />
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

{include file = "templates/{$path_user}/common/footer.tpl"}
