<?php /* Smarty version Smarty-3.0.8, created on 2016-04-08 15:57:22
         compiled from "E:\xampp-php5.4\htdocs\underground\28bwin\super/modules/banner/add-banner.tpl" */ ?>
<?php /*%%SmartyHeaderCode:12865707727297c586-43923885%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '35705b63d3d45361fa272c35bef815721ec1aa8f' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\28bwin\\super/modules/banner/add-banner.tpl',
      1 => 1460102768,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '12865707727297c586-43923885',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Add Banner</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/banner/validate">
  <div class="row">
    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="jenis">Jenis/Posisi Banner</label>
        <div class="col-md-8">
          <select name="jenis" id="jenis" class="form-control">
            <option value="atas">Atas (banner utama)</option>
            <option value="bawah">Bawah</option>
            <option value="kiri" selected="selected">Kiri</option>
            <option value="kanan">Kanan</option>
            <option value="tangah">Tengah</option>
            <option value="popup">Popup</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="col-md-4 control-label" for="title">Nama Banner</label>
        <div class="col-md-8">
          <input type="text" name="title" id="title"  placeholder="Tulis nama banner" class="form-control validate[required]" />
        </div>
      </div>
      
      <div class="form-group">
        <label class="col-md-4 control-label" for="link">Link</label>
        <div class="col-md-8">
          <input type="text" name="link" id="link"  placeholder="http://www.example.com" class="form-control" />
        </div>
      </div>

      

    </div>
    <div class="col-md-6">
      <div class="form-group">
        <label class="col-md-4 control-label" for="banner">Gambar banner</label>
        <div class="col-md-8">

          <div class="input-group">
            <input type="text" class="favico form-control validate[required]" id="banner" placeholder="url banner" name="banner" onchange="document.getElementById('view-banner').src = this.value;">
            <span class="input-group-btn">
              <a href="javascript:browseImage('banner');" class="btn btn-default" title="browse"><i class="fa fa-folder-open"></i></a>
            </span>
          </div>
          <span class="help-block">Ukuran banner yang disarankan adalah: 960x339 pixel</span>
          <img id="view-banner" class="img-responsive img-thumbnail thumbnail" src="http://www.placehold.it/960x339/EFEFEF/AAAAAA" style="width:320px;height:113px;" />
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/banner', 'Data Banner')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
  </div>
</form>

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
/banner/query-insert',	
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
		$(formElm)[0].reset();
		$('#view-banner').attr('src', '');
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

