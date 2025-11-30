<!DOCTYPE html>
<html lang="id" xml:lang="en" prefix="og: http://ogp.me/ns#" xmlns:og="http://ogp.me/ns#" xmlns:fb="http://www.facebook.com/2008/fbml">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<!--<meta name="viewport" content="width=device-width, initial-scale=1">-->
<!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

<meta property="og:type" content="{$og.type}" />
<meta property="og:title" content="{$og.title}" />
<meta property="og:url" content="{$og.url}" />
<meta property="og:image" content="{$og.image}" />
<meta property="og:description" content="{$og.description}" />
<meta property="og:site_name" content="{$og.site_name}" />

<title>{$meta_title}</title>

<meta name="description" content="{$meta_description}" />
<meta name="keywords" content="{$meta_keyword}" />

<link rel="icon" type="image/png" href="{$favico}" />
<link rel='shortcut icon' type='image/vnd.microsoft.icon' href='{$favico}'/>
<link rel="icon" href='{$favico}' type="image/x-icon" />
<link rel="shortcut icon" href='{$favico}' type="image/x-icon" />

<link rel="stylesheet" type="text/css" href="{$baseurl}/templates/{$path_user}/assets/css/style.css" media="screen"/>
<link rel="stylesheet" type="text/css" href="{$baseurl}/templates/{$path_user}/assets/css/fonts.css" media="screen"/>
<link rel="stylesheet" type="text/css" href="{$baseurl}/templates/{$path_user}/assets/css/pagination.css" media="screen"/>

<script type="text/javascript" src="{$baseurl}/templates/{$path_user}/assets/js/jquery-1.9.1.min.js"></script>
<script type="text/javascript" src="{$baseurl}/templates/{$path_user}/assets/js/jquery-migrate-1.2.1.min.js"></script>
<script src="{$baseurl}/templates/{$path_user}/assets/js/script.js"></script>

{$allsettings.script_head}

</head>
<body>

<div class="container">
    <table cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td>
                <div class="logoWrapper"><a href="{$baseurl}/"><img src="{$logo}" class="logo" /></a></div>
            </td>
            <td width="514">
                <table class="contact">
                    <tr>
                        <td class="bbm">{$setting.bb}</td>
                        <td class="phone">{$setting.telpon}</td>
                        <td style="font-size:12px;padding:0;margin:0;">
  <input type="hidden" id="timestamp" name="timestamp" value="{$waktu_server}" />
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
                <div id="runningtext"><marquee>{$runningtext}</marquee></div>	
            </td>
        </tr>
    </table>
</div>

