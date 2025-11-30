<?php /* Smarty version Smarty-3.0.8, created on 2016-02-01 17:53:29
         compiled from "templates/nasionalpools/common/header.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1642056af3929d3e926-78676298%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'd4ccb888ecbca2366adef45381f22c28421a59ab' => 
    array (
      0 => 'templates/nasionalpools/common/header.tpl',
      1 => 1454304123,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1642056af3929d3e926-78676298',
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
<!--<meta name="viewport" content="width=device-width, initial-scale=1">-->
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

<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/css/style.css" media="screen"/>
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/css/fonts.css" media="screen"/>
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/css/pagination.css" media="screen"/>

<script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/js/jquery-1.9.1.min.js"></script>
<script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/js/jquery-migrate-1.2.1.min.js"></script>
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/js/script.js"></script>

<?php echo $_smarty_tpl->getVariable('allsettings')->value['script_head'];?>


</head>
<body>

<div class="container">
    <table cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td>
                <div class="logoWrapper"><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/"><img src="<?php echo $_smarty_tpl->getVariable('logo')->value;?>
" class="logo" /></a></div>
            </td>
            <td width="514">
                <table class="contact">
                    <tr>
                        <td class="bbm"><?php echo $_smarty_tpl->getVariable('setting')->value['bb'];?>
</td>
                        <td class="phone"><?php echo $_smarty_tpl->getVariable('setting')->value['telpon'];?>
</td>
                        <td style="font-size:12px;padding:0;margin:0;">
  <input type="hidden" id="timestamp" name="timestamp" value="<?php echo $_smarty_tpl->getVariable('waktu_server')->value;?>
" />
  <script type="text/javascript">
	var currenttime = $('#timestamp').val();
	var montharray = new Array('Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des');
	var serverdate = new Date(currenttime);
	var dayarray = new Array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');

	function padlength(what) {
		var output = (what.toString().length == 1) ? "0" + what : what;
		return output;
	}

	function displaytime() {
		serverdate.setSeconds(serverdate.getSeconds() + 1);
		var hari = dayarray[serverdate.getDay()];
		var tanggal = padlength(serverdate.getDate());
		var bulan = montharray[serverdate.getMonth()];
		var tahun = serverdate.getFullYear();

		//var datestring = montharray[serverdate.getMonth()] + " " + padlength(serverdate.getDate()) + ", " + serverdate.getFullYear();

		var format = 'Selasa, 12-Feb-2014 16:22:20';
		var datestring = hari + ', ' + tanggal + '-' + bulan + '-' + tahun + ' ';
		var timestring = padlength(serverdate.getHours()) + ":" + padlength(serverdate.getMinutes()) + ":" + padlength(serverdate.getSeconds());
		document.getElementById("waktu_server").innerHTML = datestring + " " + timestring;
	}

	$(function() {
		setInterval("displaytime()", 1000);
	});

</script>

                        <span id="waktu_server"></span>
                        
                        
                        </td>
                    </tr>
                </table>
                <div id="runningtext"><marquee><?php echo $_smarty_tpl->getVariable('runningtext')->value;?>
</marquee></div>	
            </td>
        </tr>
    </table>
</div>

