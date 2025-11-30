<?php /* Smarty version Smarty-3.0.8, created on 2016-02-02 10:01:39
         compiled from "E:\xampp-php5.4\htdocs\underground\nasionalpools/templates/nasionalpools/index.tpl" */ ?>
<?php /*%%SmartyHeaderCode:3218256b01c13074d31-20669527%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '382acfd91470b9113b5b750ffa3ee8920ad4f8ad' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\nasionalpools/templates/nasionalpools/index.tpl',
      1 => 1454382095,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '3218256b01c13074d31-20669527',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
<div class="container">   
    <div id="slideshow">
        <script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/js/jquery-1.9.1.min.js"></script>
        <script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/js/jssor.js"></script>
        <script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/js/jssor.slider.js"></script>
        
        <script>
            jQuery(document).ready(function ($) {
                //Reference http://www.jssor.com/development/slider-with-slideshow-jquery.html
                //Reference http://www.jssor.com/development/tool-slideshow-transition-viewer.html
        
                var _SlideshowTransitions = [
                //Swing Outside in Stairs
                {$Duration: 1200, x: 0.2, y: -0.1, $Delay: 20, $Cols: 8, $Rows: 4, $Clip: 15, $During: { $Left: [0.3, 0.7], $Top: [0.3, 0.7] }, $Formation: $JssorSlideshowFormations$.$FormationStraightStairs, $Assembly: 260, $Easing: { $Left: $JssorEasing$.$EaseInWave, $Top: $JssorEasing$.$EaseInWave, $Clip: $JssorEasing$.$EaseOutQuad }, $Outside: true, $Round: { $Left: 1.3, $Top: 2.5} }
        
                //Dodge Dance Outside out Stairs
                , { $Duration: 1500, x: 0.3, y: -0.3, $Delay: 20, $Cols: 8, $Rows: 4, $Clip: 15, $During: { $Left: [0.1, 0.9], $Top: [0.1, 0.9] }, $SlideOut: true, $Formation: $JssorSlideshowFormations$.$FormationStraightStairs, $Assembly: 260, $Easing: { $Left: $JssorEasing$.$EaseInJump, $Top: $JssorEasing$.$EaseInJump, $Clip: $JssorEasing$.$EaseOutQuad }, $Outside: true, $Round: { $Left: 0.8, $Top: 2.5} }
        
                //Dodge Pet Outside in Stairs
                , { $Duration: 1500, x: 0.2, y: -0.1, $Delay: 20, $Cols: 8, $Rows: 4, $Clip: 15, $During: { $Left: [0.3, 0.7], $Top: [0.3, 0.7] }, $Formation: $JssorSlideshowFormations$.$FormationStraightStairs, $Assembly: 260, $Easing: { $Left: $JssorEasing$.$EaseInWave, $Top: $JssorEasing$.$EaseInWave, $Clip: $JssorEasing$.$EaseOutQuad }, $Outside: true, $Round: { $Left: 0.8, $Top: 2.5} }
        
                //Dodge Dance Outside in Random
                , { $Duration: 1500, x: 0.3, y: -0.3, $Delay: 80, $Cols: 8, $Rows: 4, $Clip: 15, $During: { $Left: [0.3, 0.7], $Top: [0.3, 0.7] }, $Easing: { $Left: $JssorEasing$.$EaseInJump, $Top: $JssorEasing$.$EaseInJump, $Clip: $JssorEasing$.$EaseOutQuad }, $Outside: true, $Round: { $Left: 0.8, $Top: 2.5} }
        
                //Flutter out Wind
                , { $Duration: 1800, x: 1, y: 0.2, $Delay: 30, $Cols: 10, $Rows: 5, $Clip: 15, $During: { $Left: [0.3, 0.7], $Top: [0.3, 0.7] }, $SlideOut: true, $Reverse: true, $Formation: $JssorSlideshowFormations$.$FormationStraightStairs, $Assembly: 2050, $Easing: { $Left: $JssorEasing$.$EaseInOutSine, $Top: $JssorEasing$.$EaseOutWave, $Clip: $JssorEasing$.$EaseInOutQuad }, $Outside: true, $Round: { $Top: 1.3} }
        
                //Collapse Stairs
                , { $Duration: 1200, $Delay: 30, $Cols: 8, $Rows: 4, $Clip: 15, $SlideOut: true, $Formation: $JssorSlideshowFormations$.$FormationStraightStairs, $Assembly: 2049, $Easing: $JssorEasing$.$EaseOutQuad }
        
                //Collapse Random
                , { $Duration: 1000, $Delay: 80, $Cols: 8, $Rows: 4, $Clip: 15, $SlideOut: true, $Easing: $JssorEasing$.$EaseOutQuad }
        
                //Vertical Chess Stripe
                , { $Duration: 1000, y: -1, $Cols: 12, $Formation: $JssorSlideshowFormations$.$FormationStraight, $ChessMode: { $Column: 12} }
        
                //Extrude out Stripe
                , { $Duration: 1000, x: -0.2, $Delay: 40, $Cols: 12, $SlideOut: true, $Formation: $JssorSlideshowFormations$.$FormationStraight, $Assembly: 260, $Easing: { $Left: $JssorEasing$.$EaseInOutExpo, $Opacity: $JssorEasing$.$EaseInOutQuad }, $Opacity: 2, $Outside: true, $Round: { $Top: 0.5} }
        
                //Dominoes Stripe
                , { $Duration: 2000, y: -1, $Delay: 60, $Cols: 15, $SlideOut: true, $Formation: $JssorSlideshowFormations$.$FormationStraight, $Easing: $JssorEasing$.$EaseOutJump, $Round: { $Top: 1.5} }
                ];
        
                var options = {
                    $AutoPlay: true,                                    //[Optional] Whether to auto play, to enable slideshow, this option must be set to true, default value is false
                    $AutoPlaySteps: 1,                                  //[Optional] Steps to go for each navigation request (this options applys only when slideshow disabled), the default value is 1
                    $AutoPlayInterval: 4000,                            //[Optional] Interval (in milliseconds) to go for next slide since the previous stopped if the slider is auto playing, default value is 3000
                    $PauseOnHover: 1,                               //[Optional] Whether to pause when mouse over if a slider is auto playing, 0 no pause, 1 pause for desktop, 2 pause for touch device, 3 pause for desktop and touch device, 4 freeze for desktop, 8 freeze for touch device, 12 freeze for desktop and touch device, default value is 1
        
                    $ArrowKeyNavigation: true,   			            //[Optional] Allows keyboard (arrow key) navigation or not, default value is false
                    $SlideDuration: 500,                                //[Optional] Specifies default duration (swipe) for slide in milliseconds, default value is 500
                    $MinDragOffsetToSlide: 20,                          //[Optional] Minimum drag offset to trigger slide , default value is 20
                    //$SlideWidth: 600,                                 //[Optional] Width of every slide in pixels, default value is width of 'slides' container
                    //$SlideHeight: 300,                                //[Optional] Height of every slide in pixels, default value is height of 'slides' container
                    $SlideSpacing: 0, 					                //[Optional] Space between each slide in pixels, default value is 0
                    $DisplayPieces: 1,                                  //[Optional] Number of pieces to display (the slideshow would be disabled if the value is set to greater than 1), the default value is 1
                    $ParkingPosition: 0,                                //[Optional] The offset position to park slide (this options applys only when slideshow disabled), default value is 0.
                    $UISearchMode: 1,                                   //[Optional] The way (0 parellel, 1 recursive, default value is 1) to search UI components (slides container, loading screen, navigator container, arrow navigator container, thumbnail navigator container etc).
                    $PlayOrientation: 1,                                //[Optional] Orientation to play slide (for auto play, navigation), 1 horizental, 2 vertical, 5 horizental reverse, 6 vertical reverse, default value is 1
                    $DragOrientation: 3,                                //[Optional] Orientation to drag slide, 0 no drag, 1 horizental, 2 vertical, 3 either, default value is 1 (Note that the $DragOrientation should be the same as $PlayOrientation when $DisplayPieces is greater than 1, or parking position is not 0)
        
                    $SlideshowOptions: {                                //[Optional] Options to specify and enable slideshow or not
                        $Class: $JssorSlideshowRunner$,                 //[Required] Class to create instance of slideshow
                        $Transitions: _SlideshowTransitions,            //[Required] An array of slideshow transitions to play slideshow
                        $TransitionsOrder: 1,                           //[Optional] The way to choose transition to play slide, 1 Sequence, 0 Random
                        $ShowLink: true                                    //[Optional] Whether to bring slide link on top of the slider when slideshow is running, default value is false
                    },
        
                    $BulletNavigatorOptions: {                                //[Optional] Options to specify and enable navigator or not
                        $Class: $JssorBulletNavigator$,                       //[Required] Class to create navigator instance
                        $ChanceToShow: 2,                               //[Required] 0 Never, 1 Mouse Over, 2 Always
                        $AutoCenter: 0,                                 //[Optional] Auto center navigator in parent container, 0 None, 1 Horizontal, 2 Vertical, 3 Both, default value is 0
                        $Steps: 1,                                      //[Optional] Steps to go for each navigation request, default value is 1
                        $Lanes: 1,                                      //[Optional] Specify lanes to arrange items, default value is 1
                        $SpacingX: 10,                                   //[Optional] Horizontal space between each item in pixel, default value is 0
                        $SpacingY: 10,                                   //[Optional] Vertical space between each item in pixel, default value is 0
                        $Orientation: 1                                 //[Optional] The orientation of the navigator, 1 horizontal, 2 vertical, default value is 1
                    },
        
                    $ArrowNavigatorOptions: {
                        $Class: $JssorArrowNavigator$,              //[Requried] Class to create arrow navigator instance
                        $ChanceToShow: 2                                //[Required] 0 Never, 1 Mouse Over, 2 Always
                    }
                };
        
                var jssor_slider2 = new $JssorSlider$("slider2_container", options);
        
                //responsive code begin
                //you can remove responsive code if you don't want the slider scales while window resizes
                function ScaleSlider() {
                    var parentWidth = jssor_slider2.$Elmt.parentNode.clientWidth;
                    if (parentWidth)
                        jssor_slider2.$ScaleWidth(Math.min(parentWidth, 1034));
                    else
                        window.setTimeout(ScaleSlider, 30);
                }
        
                ScaleSlider();
        
                if (!navigator.userAgent.match(/(iPhone|iPod|iPad|BlackBerry|IEMobile)/)) {
                    $(window).bind('resize', ScaleSlider);
                }
        
        
            });
        </script>
        
        <div id="slider2_container" style="position: relative; width: 960px;z-index:1; height: 324px;">
        
            <!-- Loading Screen -->
            <div u="loading" style="position: absolute; top: 0px; left: 0px;">
                <div style="filter: alpha(opacity=70); opacity:0.7; position: absolute; display: block;
                    background-color: #000; top: 0px; left: 0px;width: 100%;height:100%;">
                </div>
                <div style="position: absolute; display: block; background: url(img/loading.gif) no-repeat center center;
                    top: 0px; left: 0px;width: 100%;height:100%;">
                </div>
            </div>
        
            <!-- Slides Container -->
            <div u="slides" style="cursor: move; position: absolute; left: 0px; top: 0px; width: 960px; height: 324px; overflow: hidden;">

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
            
            <!-- Bullet Navigator Skin Begin -->
            <!-- jssor slider bullet navigator skin 01 -->
            <style>
                /*
                .jssorb01 div           (normal)
                .jssorb01 div:hover     (normal mouseover)
                .jssorb01 .av           (active)
                .jssorb01 .av:hover     (active mouseover)
                .jssorb01 .dn           (mousedown)
                */
                .jssorb01 div, .jssorb01 div:hover, .jssorb01 .av
                {
                    filter: alpha(opacity=70);
                    opacity: .7;
                    overflow:hidden;
                    cursor: pointer;
                    border: #000 1px solid;
                }
                .jssorb01 div { background-color: gray; }
                .jssorb01 div:hover, .jssorb01 .av:hover { background-color: #d3d3d3; }
                .jssorb01 .av { background-color: #fff; }
                .jssorb01 .dn, .jssorb01 .dn:hover { background-color: #555555; }
            </style>
            <!-- bullet navigator container -->
            <div u="navigator" class="jssorb01" style="position: absolute; bottom: 16px; right: 10px;">
                <!-- bullet navigator item prototype -->
                <div u="prototype" style="POSITION: absolute; WIDTH: 12px; HEIGHT: 12px;"></div>
            </div>
            <!-- Bullet Navigator Skin End -->
            
            <!-- Arrow Navigator Skin Begin -->
            <style>
                /* jssor slider arrow navigator skin 05 css */
                /*
                .jssora05l              (normal)
                .jssora05r              (normal)
                .jssora05l:hover        (normal mouseover)
                .jssora05r:hover        (normal mouseover)
                .jssora05ldn            (mousedown)
                .jssora05rdn            (mousedown)
                */
                .jssora05l, .jssora05r, .jssora05ldn, .jssora05rdn
                {
                    position: absolute;
                    cursor: pointer;
                    display: block;
                    background: url(../img/a17.png) no-repeat;
                    overflow:hidden;
                }
                .jssora05l { background-position: -10px -40px; }
                .jssora05r { background-position: -70px -40px; }
                .jssora05l:hover { background-position: -130px -40px; }
                .jssora05r:hover { background-position: -190px -40px; }
                .jssora05ldn { background-position: -250px -40px; }
                .jssora05rdn { background-position: -310px -40px; }
            </style>
            <!-- Arrow Left -->
            <span u="arrowleft" class="jssora05l" style="width: 40px; height: 40px; top: 123px; left: 8px;">
            </span>
            <!-- Arrow Right -->
            <span u="arrowright" class="jssora05r" style="width: 40px; height: 40px; top: 123px; right: 8px">
            </span>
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
    
    <table cellpadding="0" cellspacing="0">
    	<tr> 
        	<td>

<script>
$(document).ready(function(){
	$('#jadwalpools li').mouseout(function(){
		$('.title-jadwal-pools').html('Nasional Pools');
		$('.desc-jadwal-pools-hari').html('');
		$('.desc-jadwal-pools-jam').html('');
	});
	
	$('#jadwalpools li').mouseover(function(){
		var dataid = $(this).attr('data-id');
		var a = $('#item-'+dataid+' nama').html();
		var b = $('#item-'+dataid+' hari').html();
		var c = $('#item-'+dataid+' jam').html();
	
		$('.title-jadwal-pools').html(a);
		$('.desc-jadwal-pools-hari').html(b);
		$('.desc-jadwal-pools-jam').html(c);
	});
});

</script>
            	<div class="jadwalpools" id="jadwalpools">
                	<ul>
                    <?php  $_smarty_tpl->tpl_vars['pasaran'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datapasaran')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['pasaran']->key => $_smarty_tpl->tpl_vars['pasaran']->value){
?>
                        <li class="<?php echo strtolower($_smarty_tpl->tpl_vars['pasaran']->value['daerah']);?>
" data-id="<?php echo $_smarty_tpl->tpl_vars['pasaran']->value['id'];?>
"><span><?php echo ucfirst($_smarty_tpl->tpl_vars['pasaran']->value['daerah']);?>
</span></li>
                    <?php }} ?>    
                    </ul>

                      <div id="infojadwal" class="infojadwal">
                        <div class="title-jadwal-pools">Nasional Pools</div>
                        <div class="desc-jadwal-pools">
                            <div class="desc-jadwal-pools-hari"></div>
                            <div class="desc-jadwal-pools-jam"></div>
                            <div style="clear:both; float:none;"></div>
                        </div>
                	  </div>

<data style="display:none;">
  <?php  $_smarty_tpl->tpl_vars['pasaran'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datapasaran')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['pasaran']->key => $_smarty_tpl->tpl_vars['pasaran']->value){
?>
	<item id="item-<?php echo $_smarty_tpl->tpl_vars['pasaran']->value['id'];?>
">
    	<nama><?php echo $_smarty_tpl->tpl_vars['pasaran']->value['nama'];?>
</nama>
        <hari><?php echo $_smarty_tpl->tpl_vars['pasaran']->value['jadwalhari'];?>
</hari>
        <jam>
        	Tutup pools <?php echo date('H:i',strtotime($_smarty_tpl->tpl_vars['pasaran']->value['jambuka']));?>
 | 
            Hasil <?php echo $_smarty_tpl->tpl_vars['pasaran']->value['nomor'];?>
 | 
            Selanjutnya <?php echo Helper::namahari_indo(date('Y-m-d',strtotime($_smarty_tpl->tpl_vars['pasaran']->value['nextdraw'])));?>
 <?php echo date('d-m-Y H:i',strtotime($_smarty_tpl->tpl_vars['pasaran']->value['nextdraw']));?>
</jam>
    </item>
  <?php }} ?>
</data>
                </div>
            </td>
            <td>
  
<script>
function acakangka(){
	var counter = 0;
	var generateAngka= function(){
		this.a = Math.random().toString();
		this.count = this.a.length;
		return this.a.substring(this.count - 1, this.count); 
	}
	var showAngka = function(){
		document.getElementById('slot1').innerHTML = generateAngka();
		document.getElementById('slot2').innerHTML = generateAngka();
		document.getElementById('slot3').innerHTML = generateAngka();
		document.getElementById('slot4').innerHTML = generateAngka();
		
		counter += 50;
		if(counter == 1500){
			window.clearInterval(intervalAngka);
			counter = 0;
		}
	}
	var intervalAngka = setInterval(showAngka, 50);
}
$(document).ready(acakangka);
</script>          
            	<div class="nomorhoki">
                	<div class="bgnomorhoki">
                    	<ul>
                        	<li class="slot_a">
                            	<div class="slot" id="slot1">1</div>
                            </li>
                        	<li class="slot_b">
                            	<div class="slot"  id="slot2">2</div>
                            </li>
                        	<li class="slot_c">
                            	<div class="slot"  id="slot3">3</div>
                            </li>
                        	<li class="slot_d">
                            	<div class="slot"  id="slot4">4</div>
                            </li>
                        </ul>
                        <div style="clear:both; float:none;"></div>
                    </div>
                    
                    <div class="ulang" align="center"><a href="javascript:acakangka();"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/images/ulang.png" /></a></div>
                </div>
            </td>
        </tr>
    </table>
    
  <div class="togeldaerah">  
    <ul>
    <?php  $_smarty_tpl->tpl_vars['pasaran'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datapasaran')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['pasaran']->key => $_smarty_tpl->tpl_vars['pasaran']->value){
?>
    	<li>
        	<a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/hasiltogel/<?php echo $_smarty_tpl->tpl_vars['pasaran']->value['kodepasaran'];?>
">
            	<div class="togeldaerah-kota"><?php echo strtoupper($_smarty_tpl->tpl_vars['pasaran']->value['nama']);?>
</div>
                <table cellpadding="0" cellspacing="0" width="90%" align="center">
                	<tr valign="top" title="Pools selanjutnya ">
                    	<td width="50%" align="left"><?php echo $_smarty_tpl->tpl_vars['pasaran']->value['jadwalhari'];?>
</td>
                    	<td align="right" >
                    	<div id="countdown-display-<?php echo $_smarty_tpl->tpl_vars['pasaran']->value['id'];?>
" class="countdown-pasaran" countdown-data="<?php echo $_smarty_tpl->tpl_vars['pasaran']->value['countdown'];?>
"></div>
                    	<div class="togeldaerah-hasil"><?php echo $_smarty_tpl->tpl_vars['pasaran']->value['nomor'];?>
</div>
                    	</td>
                    </tr>
                </table>
            </a>
        </li>
    <?php }} ?>	
    </ul>
    <div style="clear:both; float:none;"></div>
<script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/jquery.countdown.package-2.0.2/jquery.plugin.min.js"></script>   
<script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/jquery.countdown.package-2.0.2/jquery.countdown.min.js"></script>
<script>
$(document).ready(function(){
	$.each($('.countdown-pasaran'), function(key, value){
		console.log($(this).attr('countdown-data'));
		$(this).countdown({
			until: $(this).attr('countdown-data') +'s', 
			compact: true, 
    		format: 'HMS',
			description: ''
		});
	});
});
</script>

  </div>
    
</div>

<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
