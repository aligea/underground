<?php /* Smarty version Smarty-3.0.8, created on 2016-01-23 13:50:25
         compiled from "E:\xampp-php5.4\htdocs\underground\armani88\super/modules/customer/add-game-customer.tpl" */ ?>
<?php /*%%SmartyHeaderCode:735756a322b1d44d99-79233885%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1100dbea2475af3ea278951ab3a881d3f941da2e' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\armani88\\super/modules/customer/add-game-customer.tpl',
      1 => 1453531821,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '735756a322b1d44d99-79233885',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Tambah Game Customer</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/validate_pass">

<div class="row">

  <div class="col-md-6">

    <div class="form-group">
      <label class="col-md-4 control-label" for="username">Username</label>
      <div class="col-md-8">
        <input type="hidden" name="username" id="username" value="<?php echo $_smarty_tpl->getVariable('datacustomer')->value['username'];?>
" />
        <input type="text" name="username" id="username" class="form-control" value="<?php echo $_smarty_tpl->getVariable('datacustomer')->value['username'];?>
" disabled/>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-4 control-label" for="game">Game</label>
      <div class="col-md-8">
        <select name="game" id="game" class="form-control validate[required]">
          <option value="">--Pilih Game--</option>
          <?php  $_smarty_tpl->tpl_vars['katproduk'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('dataproduk')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['katproduk']->key => $_smarty_tpl->tpl_vars['katproduk']->value){
?>
          <optgroup label="<?php echo $_smarty_tpl->tpl_vars['katproduk']->value['nama_kategori'];?>
">
            <?php  $_smarty_tpl->tpl_vars['produk'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['katproduk']->value['produk']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['produk']->key => $_smarty_tpl->tpl_vars['produk']->value){
?>
             <option value="<?php echo $_smarty_tpl->tpl_vars['produk']->value['kode'];?>
"><?php echo $_smarty_tpl->tpl_vars['produk']->value['nama'];?>
</option>
            <?php }} ?>
          </optgroup>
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
      <label class="col-md-4 control-label" for="keterangan">Keterangan</label>
      <div class="col-md-8">
        <textarea id="keterangan" name="keterangan" class="form-control"></textarea>
      </div>
    </div>            

  </div>

  <div class="col-md-6">
     

  </div>

</div>
<div class="row">
  <div class="col-md-12">
    <div class="box-footer" align="right">
        <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
        <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer', 'Data customer')" title="View Data"><i class="fa fa-list"></i></button>
    </div>
  </div>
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
/customer/query-insert-game', 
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
      toastr["success"]("Berhasil disimpan.");
    //$(formElm)[0].reset();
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

<!-- ============================================================================================================= -->