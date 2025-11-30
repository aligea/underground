<div class="box">
	<div class="box-body">  
  <form class="form-horizontal" id="inputform_popup" name="inputform" method="post" onsubmit="submitForm_popup()">
                  <input type="hidden" name="id" id="id" value="{$approve.id}" />
                  <input type="hidden" name="status" id="status" value="" />
                  <input type="hidden" name="iddepo" id="iddepo" value="{$approve.id}">
                  <input type="hidden" name="username" id="username" value="{$approve.username}">
                  <input type="hidden" name="produk" id="produk" value="{$approve.produk}">
                  <input type="hidden" name="gameid" id="gameid" value="{$approve.gameid}">
                  <input type="hidden" name="tanggal" id="tanggal" value="{$approve.tanggal} / {$approve.waktu}">
                  <input type="hidden" name="bank" id="bank" value="{$approve.bank} / {$approve.noakun} - {$approve.namaakun}">
                  <input type="hidden" name="bank_tujuan" id="bank_tujuan" value="{$approve.banktujuan} / {$approve.rekeningtujuan} - {$approve.atas_nama_tujuan}">

  <div class="row">
    <div class="col-md-6">
      <div class="form-group">
        <label class="control-label col-md-4" for="">Username</label>
        <div class="col-md-8">
          <input type="text"  class="validate[required] form-control " value="{$approve.username}" readonly="readonly"  />
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="">Game</label>
        <div class="col-md-8">
          <input type="text"  class="validate[required] form-control " value="{$approve.produk}" readonly="readonly"  />
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="">IdGame</label>
        <div class="col-md-8">
          <input type="text"  class="validate[required] form-control " value="{$approve.gameid}" readonly="readonly"  />
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="">Tanggal</label>
        <div class="col-md-8">
          <input type="text"  class="validate[required] form-control " value="{$approve.tanggal} / {$approve.waktu}" readonly="readonly"  />
        </div>
      </div>
      
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <label class="control-label col-md-4" for="">Bank</label>
        <div class="col-md-8">
          <input type="text"  class="validate[required] form-control " value="{$approve.bank} / {$approve.noakun} - {$approve.namaakun}" readonly="readonly"   />
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="">Bank tujuan</label>
        <div class="col-md-8">
          <input type="text"  class="validate[required] form-control " value="{$approve.banktujuan} / {$approve.rekeningtujuan} - {$approve.atas_nama_tujuan}" readonly="readonly"  />
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="inputdepo">Jumlah</label>
        <div class="col-md-8">
          <input type="text" class="validate[required] form-control angka" name="inputdepo" id="inputdepo" value="{$approve.jumlah}">
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="keterangan">Keterangan</label>
        <div class="col-md-8">
          <textarea name="keterangan" class="form-control" id="keterangan"></textarea>
        </div>
      </div>
    
    </div>
  </div>
  
  <div class="row">
  	<div class="col-xs-6">
    <p class="bg-info" style="">Pesan Customer : {$approve.pesan}</p>
    </div>
    <div class="col-xs-6" align="center">
            <button type="button" class="btn btn-primary" onclick="prosesDepo();">Proses</button>
            <button type="button" class="btn btn-danger" onclick="rejectDepo();">Reject</button>
    </div>
  </div>


    <div class="row">
      <div class="col-md-12">
        
        
        <b>Deposit terakhir</b>
        <div class="table table-responsive">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Bank</th>
              <th>Jumlah</th>
              <th>Approval</th>
            </tr>
          </thead>
          <tbody>
          {foreach from=$history_depo key=myId item=data}
            {if $data.jumlah=="0"}
              <tr title="Ditolak">
                <td>{$data.bank}</td>
                <td class="text-danger text-right">{number_format($data.jumlah_reject)}</td>
                <td>{$data.approvedate} - by {$data.approveby}</td>
              </tr>
            {else}
              <tr title="Disetujui">
                <td>{$data.bank}</td>
                <td class="text-success text-right">{number_format($data.jumlah)}</td>
                <td>{$data.approvedate} - by {$data.approveby}</td>
              </tr>
            {/if}
          {/foreach}
          </tbody>
        </table>
      </div>

    </div>
	</div>
    
  </form>
	</div>
<div class="overlay loader-modal" style="display:none;"><i class="fa fa-refresh fa-spin"></i></div>
</div>
<script>

$(document).ready(function(){
  initApp();
  $("#inputform_popup").validationEngine({
    ajaxFormValidation : true,
  onBeforeAjaxFormValidation : function(formElm){
    disableThisForm(formElm);
  },
  onAjaxFormComplete : function(status, form, json, options){
    activateThisForm(form);
    if(status === true){
      submitForm_popup(form);
    }
  }
  });
});

function submitForm_popup(){
  var formElm = $('#inputform_popup');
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
      toastr["success"]("berhasil "+status+" untuk deposito user "+username );
	  if(callbackFromDashboard){
	  	window.fetch_depo();
	  }else{
	  	izydata(0);
	  }

    }else{
      toastr["error"](response);
    }
    $(".modal").modal("hide");
  }
  });
}
function disableThisForm(formElm){
  var btnsave = $(formElm).find("[type=submit]");
  btnsave.attr('disabled', 'disabled');
  $('#loader-form').show();
  $('.loader-modal').show();
}
function activateThisForm(formElm){
  var btnsave = $(formElm).find("[type=submit]");
  btnsave.removeAttr('disabled', 'disabled');
  $('#loader-form').hide();
  $('.loader-modal').hide();
}

function prosesDepo(){
  var konfirm = confirm('Setujui transaksi ini ?');
  var formElm = $('#inputform_popup');
  if(konfirm){
    disableThisForm(formElm)
    $('#status').val('approve');
    formElm.submit();
  }
}
function rejectDepo(){
  var konfirm = confirm('Batalkan transaksi ini ?');
  var formElm = $('#inputform_popup');
  if(konfirm){
    disableThisForm(formElm)
    $('#status').val('reject');
    
    formElm.submit();
  }
}

</script>
