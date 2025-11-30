{include file = "templates/$path_user/common/header.tpl"}

<!-- awal dari yang paling penting di bagian body -->
<div class="popup">
  <div id="box"> <a class="close" href="#">X</a> <img src="{$baseurl}/templates/{$path_user}/assets/images/popup1209.jpg" width="648" height="344" alt="alert popup"/> </div>
</div>


<!-- akhir dari yang paling penting di bagian body -->
<style type="text/css">
ul.nav a.Home {
	color:#ffd800;
}
</style>
<!-- Floating Banner -->
<div style="width:120px;height:240px;position:fixed;left:20px;top:250px;overflow:hidden;"> <a href="http://capsapoker.com" rel="nofollow"><img src="{$baseurl}/templates/{$path_user}/assets/images/capsa.gif" alt="capsapoker.com"/></a> </div>


<div class="container">
  <link rel="stylesheet" href="{$baseurl}/templates/{$path_user}/assets/css/nivoslider/themes/default/default.css" type="text/css" media="screen" />
  <link rel="stylesheet" href="{$baseurl}/templates/{$path_user}/assets/css/nivoslider/nivo-slider.css" type="text/css" media="screen" />
  <link rel="stylesheet" href="{$baseurl}/templates/{$path_user}/assets/css/nivoslider/style-nivo.css" type="text/css" media="screen" />
  <script type="text/javascript" src="{$baseurl}/templates/{$path_user}/assets/js/jquery.nivo.slider.pack.js"></script>
  <script>
		$(function(){
			$('#slider99').nivoSlider({
				effect: 'fade',
				animSpeed: 500,
				pauseTime: 5000,
			});
		});
	</script>
  <style type="text/css">
.theme-default #slider99 {
    margin:0px auto 0 auto;
}

.theme-default #slider99, .theme-default #slider99 img {
    width:644px; /* Make sure your images are the same size */
    height:319px;/*  Make sure your images are the same size */
}

</style>
  <table cellpadding="0" cellspacing="0" border="0" style="margin-top:20px;">
    <tr valign="top">
      <td><div class="slideshow_wrapper">
          <div class="slider-wrapper theme-default">
            <div id="slider99" class="nivoSlider">
            	{foreach from=$allbanner.atas item=obj}
                	<a ><img src="{$obj.gambar}" alt="IMAGE BANNER" /></a>
                {/foreach}
                <!--<a ><img src="http://armani88.com/images/slideshow/slide-03-130915.jpg" alt="IMAGE BANNER" /></a> <a ><img src="http://armani88.com/images/slideshow/slide-02-130915.jpg" alt="IMAGE BANNER" /></a> <a ><img src="http://i63.tinypic.com/b8qmom.jpg" alt="IMAGE BANNER" /></a>-->
              <!--<div class="clear" style="clear:both; float:none;"></div>-->
            </div>
          </div>
        </div></td>
      <td><div class="side_livechat">
          <ul>
            <li class="ym"><a href="ymsgr:sendim?cs01_armani88">{$setting.ym1}</a></li>
            <li class="bbm">{$setting.bbm}</li>
            <li class="phone">{$setting.telpon}</li>
            <li class="whatsapp">{$setting.whatsapp}</li>
            <li class="line">{$setting.line}</li>
          </ul>
        </div></td>
    </tr>
  </table>
  <!-- end SLIDESHOW BANNER =========================================================================================== -->
  
  <div id="center">
    <div class="post-home">
      <table cellpadding="0" cellspacing="0" border="0">
        <tr valign="top">
          <td><img src="{$baseurl}/templates/{$path_user}/assets/images/step.png" style="margin-bottom:-5px;" alt="step by step"/></td>
          <td><a href="hasiltogel.php" class="fixed_togel">
            <div align="center"> <span class="tglTogel">Tgl.{$togelterkini.tanggal2}</span> <span class="hasilTogel">{$togelterkini.hasil}</span> <span class="togelSelanjutnya">Lihat data Periode sebelumnya</span> </div>
            </a> </td>
        </tr>
      </table>
    </div>
    <div class="hdg_homenews"><a href="news.php">&nbsp;</a></div>
    <div class="centercontent" style="padding:0;">
      <table cellpadding="0" cellspacing="0" border="0" class="homenews" align="center">
        <tr valign="top">
        {foreach from=$homenews item=data}
          <td width="33%"><a href="detailnews.php?id=1564" class="judulnews">
            <div class="cropimg" style="height:124px;"><img src="{$data.url_gambar}" width="290" /></div>
            <h3 class="mtop5" style="margin-bottom:0; margin-bottom:5px;">{$data.judul}</h3>
            </a>
            <div class="simple" style="display:none;">{$data.simple}</div>
            <br />
            <a href="{$baseurl}/content/{$data.alias}.html" class="readmore">&raquo; Selengkapnya</a> </td>
        {/foreach}
        </tr>
      </table>
    </div>
  </div>
</div>
<div id="game-slider">
  <link rel="stylesheet" type="text/css" href="{$baseurl}/templates/{$path_user}/assets/css/game_membership.css" media="screen"/>
  <script type="text/javascript">

function mycarousel_initCallback(carousel)
{
    // Disable autoscrolling if the user clicks the prev or next button.
    carousel.buttonNext.bind('click', function() {
        carousel.startAuto(0);
    });

    carousel.buttonPrev.bind('click', function() {
        carousel.startAuto(0);
    });

    // Pause autoscrolling if the user moves with the cursor over the clip.
    carousel.clip.hover(function() {
        carousel.stopAuto();
    }, function() {
        carousel.startAuto();
    });
};

$(document).ready(function() {
    $('#mycarousel').jcarousel({
        auto: 1,
        wrap: 'last',
        initCallback: mycarousel_initCallback
    });

});

</script>
  <div class=" jcarousel-skin-tango">
    <div style="position: relative; display: block;" class="jcarousel-container jcarousel-container-horizontal">
      <div style="overflow: hidden; position: relative;" class="jcarousel-clip jcarousel-clip-horizontal">
        <ul style="overflow: hidden; position: relative; top: 0px; margin: 0px; padding: 0px; width: 950px;" id="mycarousel" class="jcarousel-list jcarousel-list-horizontal">
        
  {foreach from=$dataproduk item=katproduk}
  	{foreach $katproduk.produk item=produk}
    	<li jcarouselindex="1" style="float: left; list-style: none outside none;" class="jcarousel-item jcarousel-item-horizontal jcarousel-item-1 jcarousel-item-1-horizontal"><img src="{Helper::fix_url($produk.logo)}" alt="{$produk.kode}" title="{$produk.nama}" width="117" /></li>
    {/foreach}
  {/foreach}                
        
        </ul>
      </div>
      <div disabled="true" style="display: block;" class="jcarousel-prev jcarousel-prev-horizontal jcarousel-prev-disabled jcarousel-prev-disabled-horizontal"></div>
      <div disabled="false" style="display: block;" class="jcarousel-next jcarousel-next-horizontal"> </div>
    </div>
  </div>
</div>



{include file = "templates/$path_user/common/footer.tpl"}