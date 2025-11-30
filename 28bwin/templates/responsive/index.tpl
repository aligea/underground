{include file = "templates/$path_user/common/header.tpl"}

<section class="row" style="margin-bottom:10px;">
	<div class="col-md-8" style="padding-right:0;">
        <div id="slider-carousel" class="carousel slide" data-ride="carousel">
          <ol class="carousel-indicators">
            {$index = 0}
            {foreach from=$allbanner.atas key=myId item=itemBanner}
            <li data-target="#slider-carousel" data-slide-to="{$index}" {if $index==0} class="active" {/if}></li>
            {$index = $index + 1}
            {/foreach}
          </ol>
          <div class="carousel-inner"> {$index = 0}
            {foreach from=$allbanner.atas item=bannerobjek}
            <div class="item {if $index==0} active {/if}" style="padding-left:0;" align="center"> 
            	{$fakefile_url = Helper::create_fake_filename($bannerobjek.banner)}
            	<a class="fancybox" rel="gallery1" href="{$baseurl}/img/{$fakefile_url}" title="{$bannerobjek.title}"> 
                  <img class="img-responsive" src="{$baseurl}/img/resize?file={$fakefile_url}&w={$allsettings.image_banner_width}&h={$allsettings.image_banner_height}" alt="{$bannerobjek.title}" original="{$baseurl}/img/{$fakefile_url}"> 
                </a> 
            </div>
            {$index = $index + 1}
            {/foreach} </div>
          <!--<a href="#slider-carousel" class="left control-carousel hidden-xs" data-slide="prev"> <i class="fa fa-angle-left"></i> </a> <a href="#slider-carousel" class="right control-carousel hidden-xs" data-slide="next"> <i class="fa fa-angle-right"></i> </a> -->
          </div>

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
    <div class="col-md-4" align="center" style="padding-left:0; padding-left:20px;">
    {foreach from=$allbanner.kanan item=bannerobjek}
    	{$fakefile_url = Helper::create_fake_filename($bannerobjek.banner)}
        <a  href="{$bannerobjek.link}" title="{$bannerobjek.title}"> 
            <img class="img-responsive full-width" src="{$baseurl}/img/{$fakefile_url}" />
        </a>
    {/foreach}
    </div>
</section>

<section class="row">
	<div class="col-md-4">
    <section class="row">
        <div class="col-xs-6 animated rotateIn" align="center">
            <a href="#" class=""><img class="img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/gm1.jpg" /></a>
        </div>
        <div class="col-xs-6 animated rotateIn" align="center">
            <a href="#" class=""><img class="img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/gm2.jpg" /></a>
        </div>
        </section>
    </div>
    
    <div class="col-md-4">
    <section class="row">
        <div class="col-xs-6 animated rotateIn" align="center">
            <a href="#" class=""><img class="img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/gm3.jpg" /></a>
        </div>
        <div class="col-xs-6 animated rotateIn" align="center">
            <a href="#" class=""><img class="img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/gm4.jpg" /></a>
        </div>
    </section>
    </div>
    
	
	<div class="col-md-4">
    <section class="row">
        <div class="col-xs-6 animated rotateIn" align="center">
            <a href="#" class=""><img class="img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/gm5.jpg" /></a>
        </div>
        <div class="col-xs-6 animated rotateIn" align="center">
            <a href="#" class=""><img class="img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/gm6.jpg" /></a>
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
          	<div class="col-sm-3 col-xs-6"><img class="img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/bank-bca.png" /></div>
            <div class="col-sm-3 col-xs-6"><img class="img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/bank-mandiri.png" /></div>
            <div class="col-sm-3 col-xs-6"><img class="img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/bank-bni.png" /></div>
            <div class="col-sm-3 col-xs-6"><img class="img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/bank-bri.png" /></div>
          </div>
        </div>
        <div class="col-md-3"><a href="{$baseurl}/page/jadwalbank.html">INFORMASI JAM ONLINE</a></div>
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
    {foreach from=$homenews item=data}
    	<div class="col-md-4">
        	<h4>{$data.judul}</h4>
            <p title="{$data.simple}" class="text-muted">{$data.simple}</p>
            <a href="{$baseurl}/content/news/{$data.alias}.html" class="hvr-pulse-shrink" role="button" title="Klik untuk melihat detail">Selengkapnya ...</a>
        </div>
    {/foreach}
    </div>
</section>

{include file = "templates/$path_user/common/footer.tpl"}