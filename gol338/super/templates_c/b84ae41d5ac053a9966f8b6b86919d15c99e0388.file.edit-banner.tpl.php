<?php /* Smarty version Smarty-3.0.8, created on 2016-01-20 12:34:02
         compiled from "E:\xampp-php5.4\htdocs\underground\armani88\super/modules/banner/edit-banner.tpl" */ ?>
<?php /*%%SmartyHeaderCode:7102569f1c4a570b95-69820766%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b84ae41d5ac053a9966f8b6b86919d15c99e0388' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\armani88\\super/modules/banner/edit-banner.tpl',
      1 => 1453122516,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '7102569f1c4a570b95-69820766',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Edit Banner</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/banner/validate">
  <input type="hidden" id="id" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
  <div class="row">
    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="jenis">Jenis/Posisi Banner</label>
        <div class="col-md-8">
          <select name="jenis" id="jenis" class="form-control">
            <option value="atas" <?php if ($_smarty_tpl->getVariable('data')->value['jenis']=="atas"){?> selected="selected" <?php }?>>Atas (banner utama)</option>
            <option value="bawah" <?php if ($_smarty_tpl->getVariable('data')->value['jenis']=="bawah"){?> selected="selected" <?php }?>>Bawah</option>
            <option value="kiri" <?php if ($_smarty_tpl->getVariable('data')->value['jenis']=="kiri"){?> selected="selected" <?php }?>>Kiri</option>
            <option value="kanan" <?php if ($_smarty_tpl->getVariable('data')->value['jenis']=="kanan"){?> selected="selected" <?php }?>>Kanan</option>
            <option value="tangah" <?php if ($_smarty_tpl->getVariable('data')->value['jenis']=="tengah"){?> selected="selected" <?php }?>>Tengah</option>
            <option value="popup" <?php if ($_smarty_tpl->getVariable('data')->value['jenis']=="popup"){?> selected="selected" <?php }?>>Popup</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="col-md-4 control-label" for="title">Nama Banner</label>
        <div class="col-md-8">
          <input type="text" name="title" id="title" value="<?php echo $_smarty_tpl->getVariable('data')->value['title'];?>
" placeholder="Tulis nama banner" class="form-control validate[required]" />
        </div>
      </div>

      <div class="form-group">
        <label class="col-md-4 control-label" for="banner">Gambar banner</label>
        <div class="col-md-8">

          <div class="input-group">
            <input type="text" class="favico form-control validate[required]" id="banner" value="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['banner']);?>
" placeholder="url banner" name="banner" onchange="document.getElementById('view-banner').src = this.value;">
            <span class="input-group-btn">
              <a href="javascript:browseImage('banner');" class="btn btn-default" title="browse"><i class="fa fa-folder-open"></i></a>
            </span>
          </div>
          <span class="help-block">Ukuran banner yang disarankan adalah: 960x339 pixel</span>
          <img id="view-banner" class="img-responsive img-thumbnail thumbnail" src="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['banner']);?>
" style="width:320px;height:113px;" />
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
function browseImage(field_id){
	var url = "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/responsive_filemanager/filemanager/dialog.php?type=1&popup=1&field_id=" + field_id;
	var browseWindow = window.open(url, 'Browse Gambar','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=900,height=500');
	browseWindow.focus();
}
</script>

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
/banner/query-update',	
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
		//$('#view-banner').attr('src', '');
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

