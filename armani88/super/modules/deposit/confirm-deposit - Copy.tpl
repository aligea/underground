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


<title>Confirm Deposit</title>
</head>
<body>
<div class="container">


  <div class="page-header">
    <h3>Confirm Deposit</h3>
  </div>
  <form class="form-horizontal" id="inputform" name="inputform" method="post" onsubmit="submitForm()">
    <div class="row">

      <div class="col-md-6">

        <div class="form-group">
            <label class="col-md-4">Username</label>
            <div class="col-md-8">
              <input type="hidden" name="id" id="id" value="{$approve.id}" />
                <input type="hidden" name="status" id="status" value="" />
                <input type="hidden" name="iddepo" id="iddepo" value="{$approve.id}">
                <input type="text" name="username" id="username" value="{$approve.username}" class="form-control" readonly="readonly">
            </div>
        </div>
        
        <div class="form-group">
            <label class="col-md-4">Game</label>
            <div class="col-md-8">
                <input type="text" name="produk" id="produk" value="{$approve.produk}" class="form-control" readonly="readonly">
            </div>
        </div>
        
        <div class="form-group">
            <label class="col-md-4">IdGame</label>
            <div class="col-md-8">
                <input type="text" name="gameid" id="gameid" value="{$approve.gameid}" class="form-control" readonly="readonly">
            </div>
        </div>
        
        <div class="form-group">
            <label class="col-md-4">Tanggal</label>
            <div class="col-md-8">
                <input type="text" name="tanggal" id="tanggal" value="{$approve.tanggal} / {$approve.waktu}" class="form-control" readonly="readonly">
            </div>
        </div>
        
        <div class="form-group">
            <label class="col-md-4">Bank</label>
            <div class="col-md-8">
                <input type="text" name="bank" id="bank" value="{$approve.bank} / {$approve.noakun} - {$approve.namaakun}" class="form-control" readonly="readonly">
            </div>
        </div>
        
        <div class="form-group">
            <label class="col-md-4">Bank Tujuan</label>
            <div class="col-md-8">
                <input type="text" name="bank_tujuan" id="bank_tujuan" value="{$approve.banktujuan} / {$approve.rekeningtujuan} - {$approve.atas_nama_tujuan}" class="form-control" readonly="readonly">
            </div>
        </div>
        
        <div class="form-group">
            <label class="col-md-4">Jumlah</label>
            <div class="col-md-8">
                <input type="text" class="validate[required] form-control" name="inputdepo" id="inputdepo" value="{$approve.jumlah}">
            </div>
        </div>
        
        <div class="form-group">
            <label class="col-md-4" for="keterangan">Keterangan</label>
            <div class="col-md-8">
                <textarea name="keterangan" class="form-control" id="keterangan"></textarea>
            </div>
        </div>

      </div>

    </div>

    <div class="row">
      <div class="col-md-6">
        <div class="box-footer" align="center">
            <button type="button" class="btn btn-primary" onclick="prosesDepo();">Proses</button>
            <button type="button" class="btn btn-danger" onclick="rejectDepo();">Reject</button>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-12">
        <div class="alert alert-warning">Pesan Customer : {$approve.pesan}</div>
    
        <div class="form-group">
          <div class="controls">
            <b>Last Depo</b>
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>Bank</th>
                  <th>Jumlah</th>
                  <th>Approve</th>
                </tr>
              <tbody>
              {foreach from=$datadepo key=myId item=data}
                {if $data.status=="reject"}
                  <tr>
                    <td>{$data.bank}</td>
                    <td><span style='color:red; text-decoration:line-through'>{$data.jumlah}</span></td>
                    <td>{$data.approvedate} - {$data.approveby}</td>
                  </tr>
                {else}
                  <tr>
                    <td>{$data.bank}</td>
                    <td><span style="color:green">{$data.jumlah}</span></td>
                    <td>{$data.approvedate} - {$data.approveby}</td>
                  </tr>
                {/if}
              {/foreach}
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>

  </form>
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

function submitForm(){
  var formElm = $('#inputform');
  $.ajax({
    url : '{$baseurl}/deposit/approval', 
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
      var username = $("#username").val();
      var status = $("#status").val();

      approve(username,status);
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

function prosesDepo(){
  var konfirm = confirm('Setujui transaksi ini ?');
  var formElm = $('#inputform');
  if(konfirm){
    disableThisForm(formElm)
    $('#status').val('approve');
    formElm.submit();
  }
}
function rejectDepo(){
  var konfirm = confirm('Batalkan transaksi ini ?');
  var formElm = $('#inputform');
  if(konfirm){
    disableThisForm(formElm)
    $('#status').val('reject');
    
    formElm.submit();
  }
}

</script>


</body>
</html>
