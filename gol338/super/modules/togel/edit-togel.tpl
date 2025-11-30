<div class="page-header">
  <h3>Edit Togel</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/togel/validate">
<input type="hidden" name="id" id="id" value="{$data.id}" />

<div class="row">

  <div class="col-md-6">
    
      <div class="form-group">
      <label class="col-md-4 control-label" for="tanggal">Tanggal</label>
        <div class="col-md-8">
            <input type="text" class="form-control datepicker validate[required]" value="{$data.tanggal}" name="tanggal" id="tanggal" placeholder="Format : dd-mm-yyyy"  />
            <a class="btn btn-small" onclick="$('#tanggal').focus();"><i class="splashy-calendar_day"></i></a>
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label" for="periode">Periode</label>
            <div class="col-md-8">
                <input name="periode" type="text" class="form-control validate[required]" value="{$data.periode}" id="periode" size="6" maxlength="5"/>
            </div>
    </div>
    
    <div class="form-group">
        <label class="col-md-4 control-label" for="hasil">Hasil</label>
            <div class="col-md-8">
                <input name="hasil" type="text" class="form-control validate[required]" value="{$data.hasil}" id="hasil" size="4" maxlength="4" />       
            </div>
    </div>    
    
    <div class="box-footer" align="right">
        <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
        <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/togel', 'Data Togel')" title="View Data"><i class="fa fa-list"></i></button>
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
    url : '{$baseurl}/togel/query-update', 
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