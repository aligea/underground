<?php /* Smarty version Smarty-3.0.8, created on 2016-01-18 19:47:21
         compiled from "E:\xampp-php5.4\htdocs\underground\armani88\super/modules/produk/add-produk.tpl" */ ?>
<?php /*%%SmartyHeaderCode:18309569cded99607e1-14032904%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '797f993ca5e557a27f4bdaee27f53486d268d100' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\armani88\\super/modules/produk/add-produk.tpl',
      1 => 1452309604,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '18309569cded99607e1-14032904',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Add Produk</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/produk/validate">

<div class="row">

  <div class="col-md-6">
    
    <div class="form-group">
      <label class="col-md-4 control-label" for="produk_kategori">Kategori Produk</label>
      <div class="col-md-8">
            <select name="produk_kategori" id="produk_kategori" class="form-control">
                <?php  $_smarty_tpl->tpl_vars['katproduk'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datakategori')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['katproduk']->key => $_smarty_tpl->tpl_vars['katproduk']->value){
?>
                    <option value="<?php echo $_smarty_tpl->tpl_vars['katproduk']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['katproduk']->value['nama_kategori'];?>
</option>
                <?php }} ?>
            </select>
      </div>
    </div>
    
    <div class="form-group">
      <label class="col-md-4 control-label" for="kode">Kode Produk</label>
      <div class="col-md-8">
        <input type="text" name="kode" id="kode" class="form-control validate[required]"  placeholder="Kode Produk Game"/>
      </div>
    </div>
    
    <div class="form-group">
      <label class="col-md-4 control-label" for="nama">Nama Produk</label>
      <div class="col-md-8">
        <input type="text" name="nama" id="nama" class="form-control validate[required]"  placeholder="Nama Produk"/>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-4 control-label" for="linkpage">Link Page</label>
      <div class="col-md-8">
        <input type="text" name="linkpage" id="linkpage" class="form-control validate[required]"  placeholder="Link halaman Game"/>
      </div>
    </div>

  </div>

  <div class="col-md-6">
     
   <div class="form-group">
      <label class="col-md-4 control-label" for="logo">Logo</label>
      <div class="col-md-8">

        <div class="input-group">
          <input type="text" class="favico form-control validate[required]" id="logo" placeholder="url gambar on" name="logo" onchange="document.getElementById('view-logo').src = this.value;">
          <span class="input-group-btn">
            <a href="javascript:browseImage('logo');" class="btn btn-default" title="browse logo"><i class="fa fa-folder-open"></i></a>
          </span>
        </div>
        <img id="view-logo" class="img-responsive img-thumbnail thumbnail" src="http://www.placehold.it/960x339/EFEFEF/AAAAAA" style="width:320px;height:113px;" />
      </div>
    </div>
    
    <div class="form-group">
      <label class="col-md-4 control-label" for="keterangan">Keterangan</label>
      <div class="col-md-8">
        <textarea id="keterangan" class="form-control" name="keterangan"></textarea>
      </div>
    </div>

  </div>

</div>

<div class="row">
  <div class="col-md-12">
    <div class="box-footer" align="right">
        <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
        <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/produk', 'Data Produk')" title="View Data"><i class="fa fa-list"></i></button>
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
/produk/query-insert', 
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