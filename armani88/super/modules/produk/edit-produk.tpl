<div class="page-header">
  <h3>Edit Produk</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/produk/validate">
<input type="hidden" name="id" id="id" value="{$data.id}" />

<div class="row">

  <div class="col-md-6">
    
    <div class="form-group">
      <label class="col-md-4 control-label" for="produk_kategori">Kategori Produk</label>
      <div class="col-md-8">
            <select name="produk_kategori" id="produk_kategori" class="form-control">
                {foreach from=$datakategori item=katproduk}
                    <option {if $data.id_produk_kategori == $katproduk.id} selected="selected" {/if} value="{$katproduk.id}">{$katproduk.nama_kategori}</option>
                {/foreach}
            </select>
      </div>
    </div>
    
    <div class="form-group">
      <label class="col-md-4 control-label" for="kode">Kode Produk</label>
      <div class="col-md-8">
        <input type="text" name="kode" id="kode" class="form-control validate[required]" value="{$data.kode}" placeholder="Kode Produk Game"/>
      </div>
    </div>
    
    <div class="form-group">
      <label class="col-md-4 control-label" for="nama">Nama Produk</label>
      <div class="col-md-8">
        <input type="text" name="nama" id="nama" class="form-control validate[required]" value="{$data.nama}"  placeholder="Nama Produk"/>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-4 control-label" for="linkpage">Link Page</label>
      <div class="col-md-8">
        <input type="text" name="linkpage" id="linkpage" class="form-control validate[required]" value="{$data.linkpage}" placeholder="Link halaman Game"/>
      </div>
    </div>

  </div>

  <div class="col-md-6">
     
   <div class="form-group">
      <label class="col-md-4 control-label" for="logo">Logo</label>
      <div class="col-md-8">

        <div class="input-group">
          <input type="text" class="favico form-control validate[required]" value="{$data.logo}" id="logo" placeholder="url gambar on" name="logo" onchange="document.getElementById('view-logo').src = this.value;">
          <span class="input-group-btn">
            <a href="javascript:browseImage('logo');" class="btn btn-default" title="browse logo"><i class="fa fa-folder-open"></i></a>
          </span>
        </div>
        <img id="view-logo" class="img-responsive img-thumbnail thumbnail" src="{$data.logo}" style="width:320px;height:113px;" />
      </div>
    </div>
    
    <div class="form-group">
      <label class="col-md-4 control-label" for="keterangan">Keterangan</label>
      <div class="col-md-8">
        <textarea id="keterangan" class="form-control" name="keterangan">{$data.keterangan}</textarea>
      </div>
    </div>
    
    <div class="box-footer" align="right">
        <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
        <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/produk', 'Data Produk')" title="View Data"><i class="fa fa-list"></i></button>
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
    url : '{$baseurl}/produk/query-update', 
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