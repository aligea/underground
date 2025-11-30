<?php /* Smarty version Smarty-3.0.8, created on 2016-02-02 13:59:21
         compiled from "E:\xampp-php5.4\htdocs\underground\armani88\super/modules/deposit/add-deposit-popup.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1957556b053c9cc1750-24776066%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f44d1cbca6b1292cf941d9b3bb00fc6c292f13a7' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\armani88\\super/modules/deposit/add-deposit-popup.tpl',
      1 => 1454391190,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1957556b053c9cc1750-24776066',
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


<title>Tambah Deposit</title>
</head>
<body>
<div class="container">


  <div class="page-header">
    <h3>Tambah Deposit</h3>
  </div>
  <form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/deposit/validate">
    <input type="hidden" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
">
    <div class="row">

      <div class="col-md-6">

        <div class="form-group">
          <label class="col-md-4 control-label" for="username">Username</label>
          <div class="col-md-8">
            <input type="text" name="username" id="username" class="form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['username'];?>
" readonly/>
          </div>
        </div>

        <div class="form-group">
          <label class="col-md-4 control-label" for="game">Game</label>
          <div class="col-md-8">
            <select name="game" id="game" class="form-control validate[required]">
              <option value="">--Pilih Game--</option>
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
          <label class="col-md-4 control-label" for="gameid">Game ID</label>
          <div class="col-md-8">
            <input type="text" name="gameid" id="gameid" class="form-control validate[required]">
          </div>
        </div>

        <div class="form-group">
          <label class="col-md-4 control-label" for="tujuan">Bank Tujuan</label>
          <div class="col-md-8">
            <select name="tujuan" id="tujuan" class="form-control validate[required] labelinput">
              <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('bankclient')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
                <option value="<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['data']->value['nama'];?>
 - <?php echo $_smarty_tpl->tpl_vars['data']->value['rekening'];?>
/ An. <?php echo $_smarty_tpl->tpl_vars['data']->value['atas_nama'];?>
</option>
              <?php }} ?>
            </select>
          </div>
        </div>
        
        
        <div class="form-group">
          <label class="col-md-4 control-label">Jumlah Deposito</label>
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
/deposit/query-insert-popup', 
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
</script>


</body>
</html>
