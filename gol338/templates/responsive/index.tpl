{include file = "templates/$path_user/common/header.tpl"}

<div class="">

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
background-image:url('{$baseurl}/templates/{$path_user}/assets/img/katproduk-3.jpg');
}
#katproduk_wrapper #game_casino{
background-image:url('{$baseurl}/templates/{$path_user}/assets/img/katproduk-2.jpg');
}
#katproduk_wrapper #game_sportsbook{
background-image:url('{$baseurl}/templates/{$path_user}/assets/img/katproduk-1.jpg');
}
#katproduk_wrapper #game_togel{
background-image:url('{$baseurl}/templates/{$path_user}/assets/img/katproduk-4.jpg');
}

#katproduk_wrapper #game_bola-tangkas, #katproduk_wrapper #game_casino, #katproduk_wrapper #game_sportsbook, #katproduk_wrapper #game_togel {
background-size:100%;
}

</style>

<div class="">
    <div id="langkahmain_wrapper">
      <div class="row ">
        <div class="col-sm-3 col-xs-6 animated bounceIn">
          <a title="Klik untuk registrasi" href="{$baseurl}/registration"><img class="img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/step-4.jpg" /></a>
        </div>
        <div class="col-sm-3 col-xs-6 animated bounceIn">
          <a title="Klik untuk deposit " href="{$baseurl}/deposit"><img class="img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/step-3.jpg" /></a>
        </div>
        <div class="col-sm-3 col-xs-6 animated bounceIn">
          <a title="Klik untuk melihat cara main" href="{$baseurl}/page/peraturan.html"><img class="img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/step-2.jpg" /></a>
        </div>
        <div class="col-sm-3 col-xs-6 animated bounceIn">
          <a title="Klik untuk withdrap" href="{$baseurl}/withdraw"><img class="img-responsive" src="{$baseurl}/templates/{$path_user}/assets/img/step-1.jpg" /></a>
        </div>
      </div>
    </div>

    <div id="katproduk_wrapper">
      <div class="row">
        {foreach from=$dataproduk item=katproduk}
          <div class="col-md-3 col-sm-6 col-xs-6 animated rotateIn">
            <div class="item-produk-game" id="game_{strtolower(Helper::friendlyString($katproduk.nama_kategori))}" title="{$katproduk.nama_kategori}">
                <ul>
                {foreach $katproduk.produk item=produk}
                  {if preg_match("~^(?:f|ht)tps?://~i", $produk.linkpage)}
                    <li><a title="{$katproduk.nama_kategori} - {$produk.nama}" href="{$produk.linkpage}" target="_blank">{$produk.nama}</a></li>
                  {else}
                    <li><a title="{$katproduk.nama_kategori} - {$produk.nama}" href="{$baseurl}/page/{$produk.linkpage}.html">{$produk.nama}</a></li>
                  {/if}  
                {/foreach}    
                </ul>
            	<div class="clearfix" style="clear:both;"></div>
            </div>
          </div>
        {/foreach}
      </div>
    </div>

  <div class="row">
  	<div class="col-sm-9">
    <div id="homenews_wrapper">
      <div class="page-header" id="homenews-header">
      	<h3>BERITA TERBARU</h3>
      </div>
      {foreach from=$homenews item=data}
      <div class="row item_berita">
      	<div class="col-sm-4">
            <img src="{$baseurl}/img/resize?file={$data.fakefilename}&w={$allsettings.image_product_width}&h={$allsettings.image_product_height}" alt="image of {$data.judul}" class="img-rounded img-responsive">
        </div>
        <div class="col-sm-8">
          <article>
            <h4><a href="{$baseurl}/content/news/{$data.alias}.html" class="hvr-grow-shadow" title="Klik untuk melihat detail">{$data.judul}</a></h4>
            <time datetime="{$data.tanggal}">{date('d/m/Y', strtotime($data.tanggal))}</time>
            <p title="{$data.simple}">{$data.simple}</p>
            <a href="{$baseurl}/content/news/{$data.alias}.html" class="hvr-pulse-shrink" role="button" title="Klik untuk melihat detail">Selengkapnya ...</a>
          </article>
              
        </div>
      </div>
      {/foreach}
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
                <img src="{$baseurl}/templates/{$path_user}/assets/img/bank-bca.png" />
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
                <img src="{$baseurl}/templates/{$path_user}/assets/img/bank-bri.png" />
              </div>
              <div class="col-xs-6">
                <div class="txt-yellow">Senin - Minggu</div>
                <div>00.00 - 06.00</div>
              </div>
            </div>
            <div class="row jadwalbank">
              <div class="col-xs-6" align="center">
                <img src="{$baseurl}/templates/{$path_user}/assets/img/bank-bni.png" />
              </div>
              <div class="col-xs-6">
                <div class="txt-yellow">Senin - Minggu</div>
                <div>Online 24 Jam</div>
              </div>
            </div>
            <div class="row jadwalbank">
              <div class="col-xs-6" align="center">
                <img src="{$baseurl}/templates/{$path_user}/assets/img/bank-mandiri.png" />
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
           {$allsettings.twitter_api}
           
             {literal}
            <div id="fb-root"></div>
            <script>(function(d, s, id) {
            var js, fjs = d.getElementsByTagName(s)[0];
            if (d.getElementById(id)) return;
            js = d.createElement(s); js.id = id;
            js.src = "//connect.facebook.net/id_ID/sdk.js#xfbml=1&version=v2.5";
            fjs.parentNode.insertBefore(js, fjs);
            }(document, 'script', 'facebook-jssdk'));</script>
            <div style="margin-bottom:10px; height:330px; overflow:hidden;" class="fb-page" data-href="https://www.facebook.com/fikalin323.terbaik.terpercaya/" data-tabs="timeline" data-small-header="true" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true"><div class="fb-xfbml-parse-ignore"><blockquote cite="https://www.facebook.com/fikalin323.terbaik.terpercaya/"><a href="https://www.facebook.com/fikalin323.terbaik.terpercaya/">Gol338, Terbaik &amp; Terpercaya</a></blockquote></div></div>
            {/literal}
           
        </div>
       </div>
     </div>
               
	  
      </div>
  </div>
</div>

{include file = "templates/$path_user/common/footer.tpl"}