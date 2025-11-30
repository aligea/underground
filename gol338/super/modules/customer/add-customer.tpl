<div class="page-header">
  <h3>Tambah Data Pelanggan</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/customer/validate">

<div class="row">

  <div class="col-md-6">

     <div class="form-group">
        <label class="col-md-4 control-label">Username</label>
        <div class="col-md-8">
            <input type="text" name="username" id="username"class="form-control validate[required] span5" value="{$data.username}">
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label">Golongan</label>
        <div class="col-md-8">
            <select name="golongan" id="golongan" class="form-control validate[required] span5">
                <option value="" {if $data.golongan == ""} selected="selected" {/if}>--Pilih Golongan--</option>
                {foreach from=$datagolongan item=golongan}
                <option value="{$golongan.golongan}" {if $data.golongan == $golongan.golongan} selected="selected" {/if}>{$golongan.golongan}</option>
                {/foreach}
            </select>
        </div>
    </div>

    <!--<div class="form-group">
        <label class="col-md-4 control-label">Password</label>
        <div class="col-md-8">
            <input type="password" class="form-control validate[required, minSize[6]] span10" name="password" id="password" value="{$data.password}">
        </div>
    </div>-->

    <div class="form-group">
        <label class="col-md-4 control-label">Email</label>
        <div class="col-md-8">
            <input type="text" name="email" id="email" class="form-control validate[required, custom[email]] span10" value="{$data.email}">
        </div>
    </div>
    
    <div class="form-group">
        <label class="col-md-4 control-label">Nama</label>
        <div class="col-md-8">
            <input type="text" name="nama" id="nama" class="form-control validate[required] span10" value="{$data.nama}">
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label">Telpon</label>
        <div class="col-md-8">
            <input type="text" name="telpon" id="telpon" class="form-control validate[required] span10" value="{$data.telpon}">
        </div>
    </div>


  </div>

  <div class="col-md-6">
    <div class="form-group">
        <label class="col-md-4 control-label">Nama bank</label>
        <div class="col-md-8">
             <select name="bank" id="bank" class="form-control">
                  <option value="bca" {if $data.bank == "bca"} selected="selected" {/if} >BCA</option>
                    <option value="mandiri" {if $data.bank == "mandiri"} selected="selected" {/if} >Mandiri</option>
                    <option value="bri" {if $data.bank == "bri"} selected="selected" {/if} >BRI</option>
                    <option value="bni" {if $data.bank == "bni"} selected="selected" {/if} >BNI</option>
                    <option value="danamon" {if $data.bank == "danamon"} selected="selected" {/if} >Danamon</option>
                </select>
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label">Nama Rekening</label>
        <div class="col-md-8">
            <input type="text" name="nama_rekening" id="nama_rekening" class="form-control validate[required] span10" value="{$data.nama_rekening}">
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label">No. Rekening</label>
        <div class="col-md-8">
            <input type="text" name="no_rekening" id="no_rekening" class="form-control validate[required] span10" value="{$data.no_rekening}">
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label">Referral</label>
        <div class="col-md-8">
            <input type="text" name="referral" id="referral" class="form-control validate[required] span10" value="{$data.referral}">
        </div>
    </div>

  </div>

</div>
<div class="row">
  <div class="col-md-12">
    <div class="box-footer" align="right">
        <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
        <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/customer', 'Data Pelanggan')" title="View Data"><i class="fa fa-list"></i></button>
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
    url : '{$baseurl}/customer/query-insert', 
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