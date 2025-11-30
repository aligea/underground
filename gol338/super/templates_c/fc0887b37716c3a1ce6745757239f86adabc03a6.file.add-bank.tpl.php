<?php /* Smarty version Smarty-3.0.8, created on 2016-01-09 10:08:25
         compiled from "E:\xampp-php5.4\htdocs\source-backend\admin-cm/modules/bank/add-bank.tpl" */ ?>
<?php /*%%SmartyHeaderCode:30687569079a9380a65-41342645%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'fc0887b37716c3a1ce6745757239f86adabc03a6' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\source-backend\\admin-cm/modules/bank/add-bank.tpl',
      1 => 1452239406,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '30687569079a9380a65-41342645',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Add Data Setting Bank</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/bank/validate">

<div class="row">

  <div class="col-md-6">
    
    <div class="form-group">
        <label class="col-md-4 control-label">Golongan</label>
        <div class="col-md-8  uni-radio">
            <select name="golongan" id="golongan" class="form-control" >
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
            <option value="D">D</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label">Bank</label>
        <div class="col-md-8 ">
            <select name="bank" id="bank"  class="form-control">
            <option value="bca">BCA</option>
            <option value="mandiri">MANDIRI</option>
            <option value="bri">BRI</option>
            <option value="bni">BNI</option>
            <option value="danamon">DANAMON</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label">Status</label>
        <div class="col-md-8  uni-radio">
            <select name="status" id="status" class="form-control">
            <option value="1">ONLINE</option>
            <option value="0">OFFLINE</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label">Atas Nama</label>
        <div class="col-md-8 ">
            <input type="text" class="form-control validate[required]" name="atasnama" id="atasnama" >
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label">No. Akun</label>
        <div class="col-md-8 ">
            <input type="text" class="form-control validate[required]" name="no_akun" id="no_akun"  >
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
        <label class="col-md-4 control-label" for="logo_off">Logo off</label>
        <div class="col-md-8">

          <div class="input-group">
            <input type="text" class="favico form-control validate[required]" id="logo_off" placeholder="url gambar off" name="logo_off" onchange="document.getElementById('view-logo_off').src = this.value;">
            <span class="input-group-btn">
              <a href="javascript:browseImage('logo_off');" class="btn btn-default" title="browse logo_off"><i class="fa fa-folder-open"></i></a>
            </span>
          </div>
          <img id="view-logo_off" class="img-responsive img-thumbnail thumbnail" src="http://www.placehold.it/960x339/EFEFEF/AAAAAA" style="width:320px;height:113px;" />
        </div>
      </div>

  </div>

  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/bank', 'Setting Bank')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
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
/bank/query-insert', 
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