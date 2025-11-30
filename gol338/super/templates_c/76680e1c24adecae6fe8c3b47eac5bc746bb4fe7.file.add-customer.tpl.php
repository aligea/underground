<?php /* Smarty version Smarty-3.0.8, created on 2016-01-19 16:36:51
         compiled from "E:\xampp-php5.4\htdocs\underground\armani88\super/modules/customer/add-customer.tpl" */ ?>
<?php /*%%SmartyHeaderCode:19959569e03b37b3dc6-99401038%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '76680e1c24adecae6fe8c3b47eac5bc746bb4fe7' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\armani88\\super/modules/customer/add-customer.tpl',
      1 => 1453196207,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '19959569e03b37b3dc6-99401038',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Tambah Data Pelanggan</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/validate">

<div class="row">

  <div class="col-md-6">

     <div class="form-group">
        <label class="col-md-4 control-label">Username</label>
        <div class="col-md-8">
            <input type="text" name="username" id="username"class="form-control validate[required] span5" value="<?php echo $_smarty_tpl->getVariable('data')->value['username'];?>
">
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label">Golongan</label>
        <div class="col-md-8">
            <select name="golongan" id="golongan" class="form-control validate[required] span5">
                <option value="" <?php if ($_smarty_tpl->getVariable('data')->value['golongan']==''){?> selected="selected" <?php }?>>--Pilih Golongan--</option>
                <?php  $_smarty_tpl->tpl_vars['golongan'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datagolongan')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['golongan']->key => $_smarty_tpl->tpl_vars['golongan']->value){
?>
                <option value="<?php echo $_smarty_tpl->tpl_vars['golongan']->value['golongan'];?>
" <?php if ($_smarty_tpl->getVariable('data')->value['golongan']==$_smarty_tpl->tpl_vars['golongan']->value['golongan']){?> selected="selected" <?php }?>><?php echo $_smarty_tpl->tpl_vars['golongan']->value['golongan'];?>
</option>
                <?php }} ?>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label">Password</label>
        <div class="col-md-8">
            <input type="password" class="form-control validate[required, minSize[6]] span10" name="password" id="password" value="<?php echo $_smarty_tpl->getVariable('data')->value['password'];?>
">
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label">Email</label>
        <div class="col-md-8">
            <input type="text" name="email" id="email" class="form-control validate[required, custom[email]] span10" value="<?php echo $_smarty_tpl->getVariable('data')->value['email'];?>
">
        </div>
    </div>
    
    <div class="form-group">
        <label class="col-md-4 control-label">Nama</label>
        <div class="col-md-8">
            <input type="text" name="nama" id="nama" class="form-control validate[required] span10" value="<?php echo $_smarty_tpl->getVariable('data')->value['nama'];?>
">
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label">Telpon</label>
        <div class="col-md-8">
            <input type="text" name="telpon" id="telpon" class="form-control validate[required] span10" value="<?php echo $_smarty_tpl->getVariable('data')->value['telpon'];?>
">
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label">Nama bank</label>
        <div class="col-md-8">
             <select name="bank" id="bank" class="form-control">
                  <option value="bca" <?php if ($_smarty_tpl->getVariable('data')->value['bank']=="bca"){?> selected="selected" <?php }?> >BCA</option>
                    <option value="mandiri" <?php if ($_smarty_tpl->getVariable('data')->value['bank']=="mandiri"){?> selected="selected" <?php }?> >Mandiri</option>
                    <option value="bri" <?php if ($_smarty_tpl->getVariable('data')->value['bank']=="bri"){?> selected="selected" <?php }?> >BRI</option>
                    <option value="bni" <?php if ($_smarty_tpl->getVariable('data')->value['bank']=="bni"){?> selected="selected" <?php }?> >BNI</option>
                    <option value="danamon" <?php if ($_smarty_tpl->getVariable('data')->value['bank']=="danamon"){?> selected="selected" <?php }?> >Danamon</option>
                </select>
        </div>
    </div>

  </div>

  <div class="col-md-6">
     
    <div class="form-group">
        <label class="col-md-4 control-label">Nama Rekening</label>
        <div class="col-md-8">
            <input type="text" name="nama_rekening" id="nama_rekening" class="form-control validate[required] span10" value="<?php echo $_smarty_tpl->getVariable('data')->value['nama_rekening'];?>
">
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label">No. Rekening</label>
        <div class="col-md-8">
            <input type="text" name="no_rekening" id="no_rekening" class="form-control validate[required] span10" value="<?php echo $_smarty_tpl->getVariable('data')->value['no_rekening'];?>
">
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label">Referral</label>
        <div class="col-md-8">
            <input type="text" name="referral" id="referral" class="form-control validate[required] span10" value="<?php echo $_smarty_tpl->getVariable('data')->value['referral'];?>
">
        </div>
    </div>

  </div>

</div>
<div class="row">
  <div class="col-md-12">
    <div class="box-footer" align="right">
        <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
        <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer', 'Data Pelanggan')" title="View Data"><i class="fa fa-list"></i></button>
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
/customer/query-insert', 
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