<?php /* Smarty version Smarty-3.0.8, created on 2016-02-04 10:52:40
         compiled from "E:\xampp-php5.4\htdocs\underground\armani88\super/modules/deposit/edit-deposit.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1839456b2cb08c38b73-96328368%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3a530d1281a9534289c0c5bfa4c417bb5537114b' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\armani88\\super/modules/deposit/edit-deposit.tpl',
      1 => 1454478707,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1839456b2cb08c38b73-96328368',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Edit Data Deposit</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/deposit/validate">
<input type="hidden" name="id" id="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />

<div class="row">

  <div class="col-md-6">

    <div class="form-group">
        <label class="col-md-4 control-label" for="tanggal">Tanggal</label>
        <div class="col-md-8">
            <div class="input-group">
              <input type="text" name="tanggal" id="tanggal" placeholder="Format : dd-mm-yyyy" class="validate[required] form-control datepicker" value="<?php echo date('d-m-Y',strtotime($_smarty_tpl->getVariable('data')->value['tanggal']));?>
"  />
              <span class="input-group-btn">
                <button type="button" class="btn btn-default btn-flat" onclick="$('#tanggal').focus();"><i class="fa fa-calendar"></i></button>
              </span>
            </div>
        </div>
    </div>
    
    <div class="form-group">
        <label class="col-md-4 control-label" for="waktu">Waktu</label>
        <div class="col-md-8">
            <input type="text" name="waktu" id="waktu" value="<?php echo $_smarty_tpl->getVariable('data')->value['waktu'];?>
" class="form-control validate[required]" placeholder="Format : HH:MM:SS">
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label" for="username">Username</label>
        <div class="col-md-8">
            <input type="text" name="username" id="username" value="<?php echo $_smarty_tpl->getVariable('data')->value['username'];?>
" class="form-control validate[required]">
        </div>
    </div>
    
    <div class="form-group">
        <label class="col-md-4 control-label" for="game">Game</label>
        <div class="col-md-8">
            <input type="text" name="produk" id="produk" value="<?php echo $_smarty_tpl->getVariable('data')->value['produk'];?>
" class="form-control validate[required]">
        </div>
    </div>
    
    <div class="form-group">
        <label class="col-md-4 control-label" for="gameid">Id Game</label>
        <div class="col-md-8">
            <input type="text" name="gameid" id="gameid" value="<?php echo $_smarty_tpl->getVariable('data')->value['gameid'];?>
" class="form-control">
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label" for="bank">Bank</label>
        <div class="col-md-8">
            <input type="text" name="bank" id="bank" value="<?php echo $_smarty_tpl->getVariable('data')->value['bank'];?>
" class="form-control validate[required]">
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label" for="nama_rekening">Nama Rekening</label>
        <div class="col-md-8">
            <input type="text" name="nama_rekening" id="nama_rekening" value="<?php echo $_smarty_tpl->getVariable('data')->value['nama_rekening'];?>
" class="form-control validate[required]">
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label" for="no_rekening">No. Rekening</label>
        <div class="col-md-8">
            <input type="text" name="no_rekening" id="no_rekening" value="<?php echo $_smarty_tpl->getVariable('data')->value['no_rekening'];?>
" class="form-control validate[required]">
        </div>
    </div>
    
    <div class="form-group">
        <label class="col-md-4 control-label" for="tujuan">Bank Tujuan</label>
        <div class="col-md-8">
            <select id="tujuan" name="tujuan" class="form-control">
                    <?php  $_smarty_tpl->tpl_vars['client'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('bankclient')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['client']->key => $_smarty_tpl->tpl_vars['client']->value){
?>
                      <option value="<?php echo $_smarty_tpl->tpl_vars['client']->value['id'];?>
" <?php if ($_smarty_tpl->tpl_vars['client']->value['id']==$_smarty_tpl->getVariable('data')->value['tujuan']){?> selected="selected" <?php }?>><?php echo $_smarty_tpl->tpl_vars['client']->value['nama'];?>
 - <?php echo $_smarty_tpl->tpl_vars['client']->value['rekening'];?>
/ An. <?php echo $_smarty_tpl->tpl_vars['client']->value['atas_nama'];?>
</option>
                    <?php }} ?>
            </select>
        </div>
    </div>

  </div>

  <div class="col-md-6">
     
    <div class="form-group">
        <label class="col-md-4 control-label" for="jumlah">Jumlah</label>
        <div class="col-md-8">
            <input type="text" class="form-control validate[required] angka" name="jumlah" id="jumlah" value="<?php echo $_smarty_tpl->getVariable('data')->value['jumlah'];?>
">
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label" for="jumlah_reject">Jumlah Reject</label>
        <div class="col-md-8">
            <input type="text" class="form-control validate[required] angka" name="jumlah_reject" id="jumlah_reject" value="<?php echo $_smarty_tpl->getVariable('data')->value['jumlah_reject'];?>
" disabled>
        </div>
    </div>
    
    <div class="form-group">
        <label class="col-md-4 control-label" for="pesan">Pesan Customer</label>
        <div class="col-md-8">
            <textarea name="pesan" id="pesan" class="form-control"><?php echo $_smarty_tpl->getVariable('data')->value['pesan'];?>
</textarea>
        </div>
    </div>
    
    <div class="form-group">
        <label class="col-md-4 control-label" for="keterangan">Keterangan</label>
        <div class="col-md-8">
            <textarea name="keterangan" id="keterangan" class="form-control"><?php echo $_smarty_tpl->getVariable('data')->value['keterangan'];?>
</textarea>
        </div>
    </div>
        
    <div class="form-group">
        <label class="col-md-4 control-label" for="str_status">Status</label>
        <div class="col-md-8">
            <select id="str_status" name="str_status" class="form-control">
              <option value="pending" <?php if ($_smarty_tpl->getVariable('str_status')->value=='pending'){?> selected="selected" <?php }?>>Pending</option>
                <option value="approved" <?php if ($_smarty_tpl->getVariable('str_status')->value=='approved'){?> selected="selected" <?php }?>>Approve</option>
                <option value="rejected" <?php if ($_smarty_tpl->getVariable('str_status')->value=='rejected'){?> selected="selected" <?php }?>>Reject</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label" for="approveby">Approve by</label>
        <div class="col-md-8">
            <input type="text" name="approveby" id="approveby" class="form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['approveby'];?>
" disabled="disabled" />
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label" for="approvedate">Approve on</label>
        <div class="col-md-8">
            <input type="text" name="approvedate" id="approvedate" class="form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['approvedate'];?>
" disabled="disabled" />
        </div>
    </div>

  </div>

</div>
<div class="row">
  <div class="col-md-12">
    <div class="box-footer" align="right">
        <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
        <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/deposit', 'Data Deposit')" title="View Data"><i class="fa fa-list"></i></button>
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
/deposit/query-update', 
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