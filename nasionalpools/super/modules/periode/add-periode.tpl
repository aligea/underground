<div class="page-header">
  <h3>Tambah Periode Keluaran Angka</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/periode/validate">

<div class="row">

  <div class="col-md-6">
    	<div class="form-group">
            <label class="control-label col-md-4" for="tglmulai">Mulai tanggal </label>
            <div class="col-md-8">
                  <div class="input-group">
                  <input type="text" placeholder="Tgl.Mulai (dd-mm-yyyy)" title="Tanggal mulai" id="tglmulai" name="tglmulai" class="form-control datepicker">
                  <span class="input-group-btn">
                    <button type="button" class="btn btn-default btn-flat" onclick="$('#tglmulai').focus();"><i class="fa fa-calendar"></i></button>
                  </span>
                  </div>
            </div>
          </div>
    	<div class="form-group">
            <label class="control-label col-md-4" for="tglakhir">Sampai tanggal </label>
            <div class="col-md-8">
                  <div class="input-group">
                  <input type="text" placeholder="Tgl.Akhir (dd-mm-yyyy)" title="Tanggal akhir" id="tglakhir" name="tglakhir" class="form-control datepicker">
                  <span class="input-group-btn">
                    <button type="button" class="btn btn-default btn-flat" onclick="$('#tglakhir').focus();"><i class="fa fa-calendar"></i></button>
                  </span>
                  </div>
            </div>
          </div>
  
    <div class="form-group">
      <label class="control-label col-md-4" for="id_pasaran">Pasaran</label>
      <div class="col-md-8">
      <select name="id_pasaran" id="id_pasaran" class="form-control validate[required]">
      	<option value="">--Pilih Pasaran--</option>
      {foreach from=$datapasaran item=pasaran}
        <option value="{$pasaran.id}" >{$pasaran.nama}</option>
      {/foreach}  
      </select>
      </div>
    </div>
  
    <div class="box-footer" align="right">
        <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
        <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/periode', 'Data Periode Keluaran')" title="View Data"><i class="fa fa-list"></i></button>
    </div>

  </div>


  <div class="col-md-6">


  </div>
</div>

<div class="row">
  <div class="col-md-12">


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
    url : '{$baseurl}/periode/query-insert', 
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