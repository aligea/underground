<?php /* Smarty version Smarty-3.0.8, created on 2016-01-23 15:51:52
         compiled from "E:\xampp-php5.4\htdocs\underground\armani88\super/modules/customer/add-deposit-customer.tpl" */ ?>
<?php /*%%SmartyHeaderCode:3009856a33f287ed4f6-56880811%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3d8e3e8323bd6eac7c602ddab48db44b4695b266' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\armani88\\super/modules/customer/add-deposit-customer.tpl',
      1 => 1453538307,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '3009856a33f287ed4f6-56880811',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Tambah Deposit</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/validate_pass">

<div class="row">

  <div class="col-md-6">

     <div class="form-group">
      <label class="col-md-4 control-label">Username</label>
      <div class="col-md-8">
        <input type="text" name="username" id="username" value="<?php echo $_smarty_tpl->getVariable('user')->value;?>
" class="form-control validate[required]" readonly="readonly">
      </div>
    </div>
    
    <div class="form-group">
      <label class="col-md-4 control-label" for="produk">Pilih Game</label>
      <div class="col-md-8">
        <select name="produk" id="produk" class="form-control validate[required]">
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
      <label class="col-md-4 control-label" for="idgames">ID Games</label>
      <div class="col-md-8">
        <input type="text" class="form-control validate[required]" name="idgames" id="idgames" />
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
      <label class="col-md-4 control-label">Jumlah Depo</label>
      <div class="col-md-8">
        <input type="text" class="form-control validate[required, custom[integer]]" name="jumlah" id="jumlah" >
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-4 control-label" for="pesan">Pesan/Keterangan</label>
      <div class="col-md-8">
        <textarea name="pesan" id="pesan" class="form-control"></textarea>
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
/customer/query-insert-deposit', 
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