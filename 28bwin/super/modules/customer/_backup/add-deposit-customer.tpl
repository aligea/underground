<div class="page-header">
  <h3>Tambah Deposit</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/customer/validate_pass">

<div class="row">

  <div class="col-md-6">

     <div class="form-group">
      <label class="col-md-4 control-label">Username</label>
      <div class="col-md-8">
        <input type="text" name="username" id="username" value="{$user}" class="form-control validate[required]" readonly="readonly">
      </div>
    </div>
    
    <div class="form-group">
      <label class="col-md-4 control-label" for="produk">Pilih Game</label>
      <div class="col-md-8">
        <select name="produk" id="produk" class="form-control validate[required]">
          <option value="">--Pilih Game--</option>
            {foreach from=$gamecustomer item=data}
            <option class="{$data.game}">{$data.game}</option>
            {/foreach}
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
          {foreach from=$bankclient item=data}
            <option value="{$data.id}">{$data.nama} - {$data.rekening}/ An. {$data.atas_nama}</option>
          {/foreach}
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
        <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/customer', 'Data customer')" title="View Data"><i class="fa fa-list"></i></button>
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
    url : '{$baseurl}/customer/query-insert-deposit', 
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