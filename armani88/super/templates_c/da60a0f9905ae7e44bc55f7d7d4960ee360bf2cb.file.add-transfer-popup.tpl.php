<?php /* Smarty version Smarty-3.0.8, created on 2016-02-02 11:54:57
         compiled from "E:\xampp-php5.4\htdocs\underground\armani88\super/modules/transfer/add-transfer-popup.tpl" */ ?>
<?php /*%%SmartyHeaderCode:130756b036a1dcd791-60760035%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'da60a0f9905ae7e44bc55f7d7d4960ee360bf2cb' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\armani88\\super/modules/transfer/add-transfer-popup.tpl',
      1 => 1454388881,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '130756b036a1dcd791-60760035',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/css/print.css" />
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/css/print.css" media="print" />
<link rel="shortcut icon" href="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('allsettings')->value['favico']);?>
" />
<link rel="stylesheet" href="http://fonts.googleapis.com/css?family=PT+Sans" />
<link rel="icon" type="image/png" href="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('allsettings')->value['favico']);?>
" />
<link rel='shortcut icon' type='image/vnd.microsoft.icon' href='<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('allsettings')->value['favico']);?>
'/>
<link rel="icon" href='<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('allsettings')->value['favico']);?>
' type="image/x-icon" />
<link rel="shortcut icon" href='<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('allsettings')->value['favico']);?>
' type="image/x-icon" />
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/bootstrap/css/bootstrap.min.css">

    <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/js/jquery-migrate-1.2.1.min.js"></script>

<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/jQuery-Validation-Engine-master/css/validationEngine.jquery.css" type="text/css"/>
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/jQuery-Validation-Engine-master/js/jquery.validationEngine.js" type="text/javascript"></script>
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/jQuery-Validation-Engine-master/js/languages/jquery.validationEngine-en.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/toastr/toastr.min.css">
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/toastr/toastr.min.js"></script>


<title>Tambah Transfer Game</title>
</head>
<body>
<div class="container">


  <div class="page-header">
    <h3>Tambah Transfer Game</h3>
  </div>
  
  <form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/transfer/validate">
    <input type="hidden" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
">

    <div class="row">

      <div class="col-md-6">

        <div class="form-group">
          <label class="col-md-4 control-label">Username</label>
          <div class="col-md-8">
            <input type="text" name="username" id="username" value="<?php echo $_smarty_tpl->getVariable('data')->value['username'];?>
" class="form-control validate[required]" readonly="readonly">
          </div>
        </div>
        
        <div class="form-group">
          <label class="col-md-4 control-label" for="game_asal">Pilih Game Asal</label>
          <div class="col-md-8">
            <select name="game_asal" id="game_asal" class="form-control validate[required]">
                <option value="">--Pilih Game--</option>
                <?php  $_smarty_tpl->tpl_vars['game'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('gamecustomer')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['game']->key => $_smarty_tpl->tpl_vars['game']->value){
?>
                <option class="<?php echo $_smarty_tpl->tpl_vars['game']->value['game'];?>
"><?php echo $_smarty_tpl->tpl_vars['game']->value['game'];?>
</option>
                <?php }} ?>
            </select>
          </div>
        </div>
        
        <div class="form-group">
          <label class="col-md-4 control-label" for="idgames">ID Games Asal</label>
          <div class="col-md-8">
            <select name="idgames" id="idgames" class="form-control validate[required]">
              <option value="">--Pilih id games--</option>
            </select>
          </div>
        </div>
        
        <div class="form-group">
          <label class="col-md-4 control-label" for="">Tipe Transfer</label>
          <div class="col-md-8">
            <select name="tipe_transfer" id="tipe_transfer" class="form-control validate[required]">
              <option value="baru">Ke Game Baru</option>
              <option value="lama">Ke Game Lama</option>
            </select>
          </div>
        </div>
        
        <div class="form-group">
          <label class="col-md-4 control-label" for="game_transfer">Pilih Game Transfer</label>
          <div class="col-md-8">
            <select name="game_transfer" id="game_transfer" class="form-control validate[required]">
                <option value=""></option>
                <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('gamecustomer')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
                <option class="<?php echo $_smarty_tpl->tpl_vars['data']->value['game'];?>
"><?php echo $_smarty_tpl->tpl_vars['data']->value['game'];?>
</option>
                <?php }} ?>
            </select>
          </div>
        </div>
        
        <div class="form-group">
          <label class="col-md-4 control-label" for="idgames_transfer">ID Games Transfer</label>
          <div class="col-md-8">
            <input id="idgames_transfer" class="form-control validate[required]" type="text" placeholder="Isi ID sesuai game tujuan transfer" name="idgames_transfer"  disabled="disabled">
          </div>
        </div>
        
        <div class="form-group">
          <label class="col-md-4 control-label">Jumlah Transfer</label>
          <div class="col-md-8">
            <input type="text" class="form-control validate[required, custom[integer]] angka" name="jumlah" id="jumlah" >
          </div>
        </div>

        <div class="form-group">
          <label class="col-md-4 control-label" for="pesan">Pesan/Keterangan</label>
          <div class="col-md-8">
            <textarea class="form-control" name="pesan" id="pesan"></textarea>
          </div>
        </div>

      </div>

      <div class="col-md-6">

      </div>

    </div>

    <div class="row">
      <div class="col-md-6">
        <div class="box-footer" align="right">
            <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
        </div>
      </div>
    </div>

  </form>

</div>


<script>
$(document).ready(function(){
  ambil_data_game('baru');
  $("#inputform").validationEngine({
    ajaxFormValidation : true,
  onBeforeAjaxFormValidation : function(formElm){
    disableThisForm(formElm);
  },
  onAjaxFormComplete : function(status, form, json, options){
    activateThisForm(form);
    if(status === true){
      submitForm(form);
    }
  }
  });
});

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/transfer/query-insert-popup', 
    type:'POST',
  data : $(formElm).serialize(),
  beforeSend : function(){
    disableThisForm(formElm);
  },
  complete : function(){
    activateThisForm(formElm);
  },
  error : function(response){
    toastr["error"](response.statusText);
  },
  success: function(response){
    var result = $.trim(response);
    if(result == 'berhasil'){
      //pesan di pop up
      var jumlah = $("#jumlah").val();
      var username = $("#username").val();
      tambahkan(username,jumlah);  
      
    }else{
      toastr["error"](response);
    }
  }
  });
}
function disableThisForm(formElm){
  var btnsave = $(formElm).find("[type=submit]");
  btnsave.attr('disabled', 'disabled');
  $('#loader-form').show();
}
function activateThisForm(formElm){
  var btnsave = $(formElm).find("[type=submit]");
  btnsave.removeAttr('disabled', 'disabled');
  $('#loader-form').hide();
}

$("#game_asal").change(function() {
    var formElm = $("#inputform");
    var select = "";

    $.ajax({
      url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/transfer/idgames-customer', 
      type:'POST',
      data : {
        game_asal : $('#game_asal').val(),
        username : $('#username').val()
        },
      beforeSend : function(){
        disableThisForm(formElm);
      },
      complete : function(){
        activateThisForm(formElm);
      },
      error : function(response){
        toastr["error"](response.statusText);
      },
      success: function(r){
        var json = jQuery.parseJSON(r);
        console.log(json);
        $.each(json, function(key, item){
          select += '<option value="'+item.gameid+'" >'+item.gameid+'</option>';
        });
        $('#idgames').html('');
        $('#idgames').append(select);
        
      }
    })
});

function ambil_data_game(tipe){
  var formElm = $("#inputform");
    var select = "";

    $.ajax({
      url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/transfer/game-transfer', 
      type:'POST',
      data : {
        tipe : $('#tipe_transfer').val(),
        username : $('#username').val()
        },
      beforeSend : function(){
        disableThisForm(formElm);
      },
      complete : function(){
        activateThisForm(formElm);
      },
      error : function(response){
        toastr["error"](response.statusText);
      },
      success: function(r){
        var json = jQuery.parseJSON(r);
        console.log(json);
        $.each(json, function(key, item){
          select += '<option value="'+item.kode+'" >'+item.nama+'</option>';
        });
        $('#game_transfer').html('');
        $('#game_transfer').append(select);
        
      }
    })
}

$('#tipe_transfer').change(function(){
  var tipe = $(this).val();
  ambil_data_game(tipe);
  $('#idgames_transfer').val('');
  if(tipe == 'baru'){
    $('#idgames_transfer').removeClass('validate[required]');
    $('#idgames_transfer').attr('disabled', 'disabled');
  }else{
    $('#idgames_transfer').addClass('validate[required]');
    $('#idgames_transfer').removeAttr('disabled', 'disabled');
  }
});



</script>


</body>
</html>
