<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="{$baseurl}/assets/css/print.css" />
<link rel="stylesheet" href="{$baseurl}/assets/css/print.css" media="print" />
<link rel="shortcut icon" href="{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}" />
<link rel="stylesheet" href="http://fonts.googleapis.com/css?family=PT+Sans" />
<link rel="icon" type="image/png" href="{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}" />
<link rel='shortcut icon' type='image/vnd.microsoft.icon' href='{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}'/>
<link rel="icon" href='{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}' type="image/x-icon" />
<link rel="shortcut icon" href='{str_replace('[baseurlroot]', $baseurlroot, $allsettings.favico)}' type="image/x-icon" />
<link rel="stylesheet" href="{$baseurl}/assets/bootstrap/css/bootstrap.min.css">

    <script src="{$baseurl}/assets/plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <script src="{$baseurl}/assets/js/jquery-migrate-1.2.1.min.js"></script>

<link rel="stylesheet" href="{$baseurl}/assets/plugins/jQuery-Validation-Engine-master/css/validationEngine.jquery.css" type="text/css"/>
<script src="{$baseurl}/assets/plugins/jQuery-Validation-Engine-master/js/jquery.validationEngine.js" type="text/javascript"></script>
<script src="{$baseurl}/assets/plugins/jQuery-Validation-Engine-master/js/languages/jquery.validationEngine-en.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="{$baseurl}/assets/plugins/toastr/toastr.min.css">
<script src="{$baseurl}/assets/plugins/toastr/toastr.min.js"></script>

<title>Tambah Game Customer</title>
</head>
<body>
<div class="container">


  <div class="page-header">
    <h3>Tambah Game</h3>
  </div>
  <form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/player/validate">

  <div class="row">

    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="username">Username</label>
        <div class="col-md-8">
          <input type="text" name="username" id="username" class="form-control" value="{$data.username}" readonly/>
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

  </div>

  <div class="row">
    <div class="col-md-6">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
      </div>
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
    url : '{$baseurl}/player/query-insert', 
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
      //pesan di pop up
      var gameid = $("#gameid").val();
      var username = $("#username").val();
      tambahkan(username,gameid);  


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


</body>
</html>
