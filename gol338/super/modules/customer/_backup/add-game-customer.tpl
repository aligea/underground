<div class="page-header">
  <h3>Tambah Game Customer</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/customer/validate_pass">

<div class="row">

  <div class="col-md-6">

    <div class="form-group">
      <label class="col-md-4 control-label" for="username">Username</label>
      <div class="col-md-8">
        <input type="hidden" name="username" id="username" value="{$datacustomer.username}" />
        <input type="text" name="username" id="username" class="form-control" value="{$datacustomer.username}" disabled/>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-4 control-label" for="game">Game</label>
      <div class="col-md-8">
        <select name="game" id="game" class="form-control validate[required]">
          <option value="">--Pilih Game--</option>
          {foreach from=$dataproduk item=katproduk}
          <optgroup label="{$katproduk.nama_kategori}">
            {foreach $katproduk.produk item=produk}
             <option value="{$produk.kode}">{$produk.nama}</option>
            {/foreach}
          </optgroup>
          {/foreach}
        </select>
      </div>
    </div>
    
    <div class="form-group">
      <label class="col-md-4 control-label" for="gameid">Game ID</label>
      <div class="col-md-8">
        <input type="text" name="gameid" id="gameid" class="form-control validate[required]">
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-4 control-label" for="keterangan">Keterangan</label>
      <div class="col-md-8">
        <textarea id="keterangan" name="keterangan" class="form-control"></textarea>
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
    url : '{$baseurl}/customer/query-insert-game', 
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