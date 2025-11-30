<?php /* Smarty version Smarty-3.0.8, created on 2016-01-08 16:31:42
         compiled from "E:\xampp-php5.4\htdocs\source-backend\admin-cm/modules/togel/add-togel.tpl" */ ?>
<?php /*%%SmartyHeaderCode:6376568f81fef29324-40612603%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2dfce4cc0c76633d24de88f63020831d10a5c56c' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\source-backend\\admin-cm/modules/togel/add-togel.tpl',
      1 => 1452244110,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '6376568f81fef29324-40612603',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Add User</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/togel/validate">

<div class="row">

  <div class="col-md-6">
    
    <div class="form-group">
      <label class="col-md-4 control-label" for="tanggal">Tanggal</label>
        <div class="col-md-8">
            <input type="text" class="form-control datepicker validate[required]" name="tanggal" id="tanggal" placeholder="Format : dd-mm-yyyy" />
            <a class="btn btn-small" onclick="$('#tanggal').focus();"><i class="splashy-calendar_day"></i></a>
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label" for="periode">Periode</label>
            <div class="col-md-8">
                <input name="periode" type="text" class="form-control validate[required]" id="periode" size="6" maxlength="5"/>
            </div>
    </div>
    
    <div class="form-group">
        <label class="col-md-4 control-label" for="hasil">Hasil</label>
            <div class="col-md-8">
                <input name="hasil" type="text" class="form-control validate[required]" id="hasil" size="4" maxlength="4" />       
            </div>
    </div>    
    
    <div class="box-footer" align="right">
        <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
        <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/togel', 'Data User')" title="View Data"><i class="fa fa-list"></i></button>
    </div>

  </div>

  <div class="col-md-6">
     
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
/togel/query-insert', 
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