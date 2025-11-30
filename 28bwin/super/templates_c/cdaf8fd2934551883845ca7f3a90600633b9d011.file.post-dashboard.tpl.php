<?php /* Smarty version Smarty-3.0.8, created on 2016-04-04 16:13:24
         compiled from "E:\xampp-php5.4\htdocs\underground\28bwin\super/modules/dashboard/post-dashboard.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1951857023034eeb6a1-40117496%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'cdaf8fd2934551883845ca7f3a90600633b9d011' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\28bwin\\super/modules/dashboard/post-dashboard.tpl',
      1 => 1459330726,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1951857023034eeb6a1-40117496',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<style>
.blink_me {
  animation: blinker 1s linear infinite;
}

@keyframes blinker {  
  50% { opacity: 0.0; }
}
.badge-important{
background-color:#C82D2D;
}

</style>

<audio id="chatAudio_member">
	<source src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/sounds/Doorbell.wav" type="audio/wav">
</audio>
<audio id="chatAudio_depo">
	<source src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/sounds/Cash_Register_Cha_Ching-SoundBible.com-184076484.wav" type="audio/wav">
</audio>
<audio id="chatAudio_wd">
	<source src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/sounds/Cha_Ching_Register-Muska666-173262285.wav" type="audio/wav">	
</audio>

<div class="row">
  <div class="col-sm-4">
    <div class="small-box bg-aqua">
      <div class="inner">
        <h4 id="jumlah_member" value="<?php echo $_smarty_tpl->getVariable('data')->value['jumlahmember'];?>
"><?php echo number_format($_smarty_tpl->getVariable('data')->value['jumlahmember']);?>
</h4>
        <p>Total member.</p>
      </div>
      <div class="icon"> <i class="ion ion-bag"></i> </div>
      <a class="small-box-footer" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer">More info <i class="fa fa-arrow-circle-right"></i></a> </div>
  </div>

  <div class="col-sm-4">
    <div class="small-box bg-green">
      <div class="inner">
        <h4 id="jumlah_depo">Rp. <?php echo number_format($_smarty_tpl->getVariable('data')->value['jumlahdepo']);?>
</h4>
        <p>Jumlah deposit member.</p>
      </div>
      <div class="icon"> <i class="ion ion-stats-bars"></i> </div>
      <a class="small-box-footer" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/deposit">More info <i class="fa fa-arrow-circle-right"></i></a> 
   </div>
  </div>
  <div class="col-sm-4">
    <div class="small-box bg-red">
      <div class="inner">
        <h4 id="jumlah_wd">Rp. <?php echo number_format($_smarty_tpl->getVariable('data')->value['jumlahwd']);?>
</h4>
        <p>Jumlah withdraw member.</p>
      </div>
      <div class="icon"> <i class="ion ion-stats-bars"></i> </div>
      <a class="small-box-footer" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/withdraw">More info <i class="fa fa-arrow-circle-right"></i></a> 
   </div>
  </div>
</div>

<div class="row">
	<div class="col-md-6">
      <div class="box">
        <div class="box-header">
        	<h4>
            	Deposit pending terakhir 
            	<span class="badge badge-important blink_me" id="jumlah_pending_depo"></span>
                <span class="btn-group pull-right">
				<button type="button" class="btn btn-default btn-sm" onclick="fetch_depo()" title="Refresh"><i class="fa fa-refresh"></i></button>
                <button class="btn btn-default btn-sm" id="test_sound_depo" onclick="$('#chatAudio_depo')[0].play()" title="Klik untuk mendengarkan suara"><i class="fa fa-play"></i>
</button>
            	</span>
            </h4>
        </div>
        <div class="box-body">
        <div class="table-responsive">
        	<table class="table table-bordered table-condensed" id="tabel_depo">
              <thead>
                <tr>
                  <th>Tgl</th>
                  <th>Username</th>
                  <th>Jumlah depo</th>
                  <th>&nbsp;</th>
                </tr>
              </thead>
              <tbody>
               <!--
                <tr>
                <td>2016-03-28</td>
                <td>ardie88</td>
                <td class="text-right">2,000,000</td>
                <td><button type="button" class="btn btn-xs btn-danger">Pending</button></td>
                </tr>
               -->
              </tbody>
            </table>
        </div>
        	
        </div>
        <div class="overlay" id="loader-depo" style="display:none;"><i class="fa fa-refresh fa-spin"></i></div>

      </div>
    </div>
	<div class="col-md-6">
      <div class="box">
        <div class="box-header">
        	<h4>
            	Witdraw pending terahkir 
                <span class="badge badge-important blink_me" id="jumlah_pending_wd"></span>
                <button class="btn btn-default  pull-right" id="" onclick="$('#chatAudio_wd')[0].play()" title="Klik untuk mendengarkan suara"><i class="fa fa-play"></i>
</button>
            	<button type="button" class="btn btn-default pull-right" onclick="fetch_wd()"><i class="fa fa-refresh"></i></button>
                
            </h4>
        </div>
        <div class="box-body">
    	
        
        <div class="table-responsive">
        	<table class="table table-bordered table-condensed" id="tabel_wd">
              <thead>
                <tr>
                  <th>Tgl</th>
                  <th>Username</th>
                  <th>Jumlah wd</th>
                  <th>&nbsp;</th>
                </tr>
              </thead>
              <tbody>
              <!--
                <td>2016-03-28</td>
                <td>ardie88</td>
                <td class="text-right">2,000,000</td>
                <th><button type="button" class="btn btn-xs btn-warning">Pending</button></th>
              -->
              </tbody>
            </table>
        </div>
        </div>
        <div class="overlay loader" id="loader-withdraw" style="display:none;"><i class="fa fa-refresh fa-spin"></i></div>
      </div>
    </div>
</div>
<div class="row">
	<div class="col-xs-12">
      <div class="box">
        <div class="box-header"><h4>Member terbaru
        	<span class="badge badge-important blink_me" id="total_member"></span>
                <span class="btn-group pull-right">
				<button type="button" class="btn btn-default btn-sm" onclick="fetch_member()" title="Refresh"><i class="fa fa-refresh"></i></button>
                <button class="btn btn-default btn-sm" id="test_sound_depo" onclick="$('#chatAudio_member')[0].play()" title="Klik untuk mendengarkan suara"><i class="fa fa-play"></i>
</button>
            	</span>
        
        </h4></div>
        <div class="box-body">
    	
        <div class="table-responsive">
        	<table class="table table-bordered table-condensed" id="tabel_member">
              <thead>
                <tr>
                  <th>Tgl.Daftar</th>
                  <th>Username</th>
                  <th>Rekening</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
        </div>
        </div>
        <div class="overlay loader" id="loader-member" style="display:none;"><i class="fa fa-refresh fa-spin"></i></div>
      </div>
    </div>

</div>

<div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" id="approval_modal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="judul_modal">Riwayat Perubahan Aplikasi</h4>
      </div>
      <div class="modal-body">

      </div>
    </div>
  </div>
</div>

<script>
var callbackFromDashboard = true;
var timer_interval = 20000;
var timerWd, timerDepo, timerMember;
$(document).ready(function(){
	$('.loader').show();
	fetch_member();
	fetch_depo(fetch_wd);
	//fetch_wd;
});
function fetch_member(){
  $.ajax({
  	url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/dashboard/fetch-member',
	type : 'POST',
	beforeSend : function(){
		$('#loader-member').show();
	},
	complete : function(){
		$('#loader-member').hide();
	},
	success : function(response){
		var result = $.parseJSON(response);
		$('#tabel_member tbody').html('');
		$.each(result.databody, function(k, v){
			var tr = document.createElement('tr');
			
			tr.innerHTML += '<td>'+v.tgldaftar+'</td>';
			tr.innerHTML += '<td>'+v.username+'</td>';
			tr.innerHTML += '<td>'+v.bank+' - '+v.no_rekening+' - '+v.nama_rekening+'</td>';
			
			$('#tabel_member tbody').append(tr);
		});
		
		var jumlah_member = parseInt($('#jumlah_member').attr('value'));
		$('#total_member').html(numeral(result.jumlahmember).format('0,0'));
		$('#chatAudio_member')[0].play();
		
		$('#jumlah_member').attr('value', result.jumlahmember);
		$('#jumlah_member').html(numeral(result.jumlahmember).format('0,0'));
		
		clearInterval(timerMember);
		timerMember = setInterval("check_member()", timer_interval);
	}
  });
}

function check_depo(callback){
  $.ajax({
  	url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/dashboard/check-deposit',
	type : 'POST',
	beforeSend : function(){},
	complete : function(){},
	success : function(response){
		var result = $.parseJSON(response);
		if(parseInt(result.jumlah_pending_depo) > 0){
			$('#jumlah_pending_depo').html(result.jumlah_pending_depo);
			$('#chatAudio_depo')[0].play()
		}else{
			$('#jumlah_pending_depo').html('');
		}
	}
  });
}
function fetch_depo(callback){
  $.ajax({
  	url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/dashboard/fetch-deposit',
	type : 'POST',
	beforeSend : function(){
		$('#loader-depo').show();
	},
	complete : function(){
		$('#loader-depo').hide();
	},
	success : function(response){
		var result = $.parseJSON(response);
		$('#tabel_depo tbody').html('');
		$.each(result.databody, function(k, v){
			var tr = document.createElement('tr');
			
			tr.innerHTML += '<td>'+v.tanggal+'</td>';
			tr.innerHTML += '<td>'+v.username+'</td>';
			tr.innerHTML += '<td class="text-right">'+numeral(v.jumlah).format('0,0')+'</td>';
			tr.innerHTML += '<td><button type="button" class="btn btn-xs btn-danger" onclick="approval_depo(\''+v.id+'\')">Pending</button></td>';
			
			$('#tabel_depo tbody').append(tr);
		});
		
		if(parseInt(result.jumlah_pending_depo) > 0){
			$('#chatAudio_depo')[0].play();
			$('#jumlah_pending_depo').html(numeral(result.jumlah_pending_depo).format('0,0'));
		}else{
			$('#jumlah_pending_depo').html('');
		}
		clearInterval(timerDepo);
		timerDepo = setInterval("check_depo()", timer_interval);
		
		if(callback){
			callback();
		}
	}
  });
}
function check_wd(){
  $.ajax({
  	url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/dashboard/check-withdraw',
	type : 'POST',
	beforeSend : function(){},
	complete : function(){},
	success : function(response){
		var result = $.parseJSON(response);
		if(parseInt(result.jumlah_pending_withdraw) > 0){
			$('#jumlah_pending_wd').html(result.jumlah_pending_withdraw);
			$('#chatAudio_wd')[0].play()
		}else{
			$('#jumlah_pending_wd').html('');
		}
	}
  });
}
function check_member(){
  $.ajax({
  	url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/dashboard/check-member',
	type : 'POST',
	beforeSend : function(){},
	complete : function(){},
	success : function(response){
		var result = $.parseJSON(response);
		var jumlah_member = parseInt($('#jumlah_member').attr('value'));
		if(parseInt(result.total_member) > jumlah_member){
			$('#total_member').html(result.total_member);
			$('#chatAudio_member')[0].play();
		}else{
			$('#total_member').html('');
		}
	}
  });
}

function fetch_wd(){
  $.ajax({
  	url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/dashboard/fetch-withdraw',
	type : 'POST',
	beforeSend : function(){
		$('#loader-withdraw').show();
	},
	complete : function(){
		$('#loader-withdraw').hide();
	},
	success : function(response){
		var result = $.parseJSON(response);
		$('#tabel_wd tbody').html('');
		$.each(result.databody, function(k, v){
			var tr = document.createElement('tr');
			
			tr.innerHTML += '<td>'+v.tanggal+'</td>';
			tr.innerHTML += '<td>'+v.username+'</td>';
			tr.innerHTML += '<td class="text-right">'+numeral(v.jumlah).format('0,0')+'</td>';
			tr.innerHTML += '<td><button type="button" class="btn btn-xs btn-danger" onclick="approval_wd(\''+v.id+'\')">Pending</button></td>';
			
			$('#tabel_wd tbody').append(tr);
		});
		
		if(parseInt(result.jumlah_pending_wd) > 0){
			$('#chatAudio_wd')[0].play();
			$('#jumlah_pending_wd').html(numeral(result.jumlah_pending_wd).format('0,0'));
		}else{
			$('#jumlah_pending_wd').html('');
		}
		clearInterval(timerWd);
		timerWd = setInterval("check_wd()", timer_interval);
	}
  });
}
function approval_depo(id){
  $.ajax({
  	url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/deposit/confirm/'+id,
	type : 'POST',
	cache : false,
	beforeSend : function(){
		$('#loader').show();
	},
	complete : function(){
		$('#loader').hide();
	},
	success : function(response){
		$('#judul_modal').html("Approval Deposit");
		$('#approval_modal .modal-body').html(response);
		$('#approval_modal').modal('show');
	}
  });
}
function approval_wd(id){
  $.ajax({
  	url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/withdraw/confirm/'+id,
	type : 'POST',
	cache : false,
	beforeSend : function(){
		$('#loader').show();
	},
	complete : function(){
		$('#loader').hide();
	},
	success : function(response){
		$('#judul_modal').html("Approval Withdraw");
		$('#approval_modal .modal-body').html(response);
		$('#approval_modal').modal('show');
	}
  });
}
</script>

