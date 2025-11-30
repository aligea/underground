<div class="page-header">
  <h3>Edit Setting Bank</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/bank/validate">
<input type="hidden" name="id" id="id" value="{$data.id}" />

<div class="row">

  <div class="col-md-6">
    
    <div class="form-group">
        <label class="col-md-4 control-label">Golongan</label>
        <div class="col-md-8  uni-radio">
            <select name="golongan" id="golongan" class="form-control" >
            <option {if $data.golongan == 'A'} selected="selected" {/if} value="A">A</option>
            <option {if $data.golongan == 'B'} selected="selected" {/if} value="B">B</option>
            <option {if $data.golongan == 'C'} selected="selected" {/if} value="C">C</option>
            <option {if $data.golongan == 'D'} selected="selected" {/if} value="D">D</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label">Bank</label>
        <div class="col-md-8 ">
            <select name="bank" id="bank"  class="form-control">
              <option {if $data.nama == 'bca'} selected="selected" {/if} value="bca">BCA</option>
              <option {if $data.nama == 'mandiri'} selected="selected" {/if} value="mandiri">MANDIRI</option>
              <option {if $data.nama == 'bri'} selected="selected" {/if} value="bri">BRI</option>
              <option {if $data.nama == 'bni'} selected="selected" {/if} value="bni">BNI</option>
              <option {if $data.nama == 'danamon'} selected="selected" {/if} value="danamon">DANAMON</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label">Status</label>
        <div class="col-md-8  uni-radio">
            <select name="status" id="status" class="form-control">
            <option {if $data.status == '1'} selected="selected" {/if} value="1">ONLINE</option>
            <option {if $data.status == '0'} selected="selected" {/if} value="0">OFFLINE</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label">Atas Nama</label>
        <div class="col-md-8 ">
            <input type="text" class="form-control validate[required]" value="{$data.atas_nama}" name="atasnama" id="atasnama" >
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label">No. Akun</label>
        <div class="col-md-8 ">
            <input type="text" class="form-control validate[required]" value="{$data.rekening}" name="no_akun" id="no_akun"  >
        </div>
    </div>

  </div>

  <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="logo">Logo</label>
        <div class="col-md-8">

          <div class="input-group">
            <input type="text" class="favico form-control validate[required]" id="logo" value="{$data.logo}" placeholder="url gambar on" name="logo" onchange="document.getElementById('view-logo').src = this.value;">
            <span class="input-group-btn">
              <a href="javascript:browseImage('logo');" class="btn btn-default" title="browse logo"><i class="fa fa-folder-open"></i></a>
            </span>
          </div>
          <img id="view-logo" class="img-responsive img-thumbnail thumbnail" src="{$data.logo}" style="width:320px;height:113px;" />
        </div>
      </div>

      <div class="form-group">
        <label class="col-md-4 control-label" for="logo_off">Logo off</label>
        <div class="col-md-8">

          <div class="input-group">
            <input type="text" class="favico form-control validate[required]" id="logo_off" placeholder="url gambar off" name="logo_off" value="{$data.logo_off}" onchange="document.getElementById('view-logo_off').src = this.value;">
            <span class="input-group-btn">
              <a href="javascript:browseImage('logo_off');" class="btn btn-default" title="browse logo_off"><i class="fa fa-folder-open"></i></a>
            </span>
          </div>
          <img id="view-logo_off" class="img-responsive img-thumbnail thumbnail" src="{$data.logo_off}" style="width:320px;height:113px;" />
        </div>
      </div>

  </div>

</div>

<div class="row">
  <div class="col-md-12">
     <div class="box-footer" align="right">
        <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
        <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/bank', 'Data Bank')" title="View Data"><i class="fa fa-list"></i></button>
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
    url : '{$baseurl}/bank/query-update', 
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