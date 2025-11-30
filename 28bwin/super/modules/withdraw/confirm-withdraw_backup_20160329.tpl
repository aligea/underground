<form class="form-horizontal" id="inputform" name="inputform" method="post" onsubmit="submitForm_popup()">
  <div class="row">

    <div class="col-md-12">

      <div class="row">
          <div class="col-md-6">

            <div class="form-group">
                <label class="col-md-4">Username</label>
                <div class="col-md-8">
                  {$approve.username}
                  <input type="hidden" name="id" id="id" value="{$approve.id}" />
                  <input type="hidden" name="status" id="status" value="" />
                  <input type="hidden" name="iddepo" id="iddepo" value="{$approve.id}">
                  <input type="hidden" name="username" id="username" value="{$approve.username}">
                </div>
            </div>
            
            <div class="form-group">
                <label class="col-md-4">Game</label>
                <div class="col-md-8">
                  {$approve.produk}
                  <input type="hidden" name="produk" id="produk" value="{$approve.produk}">
                </div>
            </div>
            
            <div class="form-group">
                <label class="col-md-4">IdGame</label>
                <div class="col-md-8">
                  {$approve.gameid}
                  <input type="hidden" name="gameid" id="gameid" value="{$approve.gameid}">
                </div>
            </div>
  
          </div>

          <div class="col-md-6">

            <div class="form-group">
                <label class="col-md-4">Tanggal</label>
                <div class="col-md-8">
                  {$approve.tanggal} / {$approve.waktu}
                  <input type="hidden" name="tanggal" id="tanggal" value="{$approve.tanggal} / {$approve.waktu}">
                </div>
            </div>
            
            <div class="form-group">
                <label class="col-md-4">Bank</label>
                <div class="col-md-8">
                  {$approve.bank} / {$approve.noakun} - {$approve.namaakun}
                  <input type="hidden" name="bank" id="bank" value="{$approve.bank} / {$approve.noakun} - {$approve.namaakun}">
                </div>
            </div>
          
          </div>
      </div>

      <div class="form-group">
          <label class="col-md-4">Withdraw Bank</label>
          <div class="col-md-8">
              <select name="tujuan" id="tujuan" class=" validate[required] form-control">
                {foreach from=$databank item=bank}
                  <option value="{$bank.id}">{$bank.nama} - {$bank.rekening} / An. {$bank.atas_nama}</option>
                {/foreach}
              </select>
          </div>
      </div>

      <div class="form-group">
          <label class="col-md-4">Jumlah</label>
          <div class="col-md-8">
              <input type="text" class="validate[required] form-control" name="inputwd" id="inputwd" value="{$approve.jumlah}">
          </div>
      </div>

      <div class="form-group">
          <label class="col-md-4" for="keterangan">Keterangan</label>
          <div class="col-md-8">
              <textarea class="form-control" name="keterangan" id="keterangan"></textarea>
          </div>
      </div>

    </div>

  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="center">
          <button type="button" class="btn btn-primary" onclick="prosesDepo();">Proses</button>
          <button type="button" class="btn btn-danger" onclick="rejectDepo();">Reject</button>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="alert alert-warning">Pesan Customer : {$approve.pesan}</div>
      <b>Last Withdraw</b>
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Bank</th>
            <th>Jumlah</th>
            <th>Approve</th>
          </tr>
        <tbody>
        {foreach from=$datawd key=myId item=data}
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
      submitForm_popup(form);
    }
  }
  });
});

function submitForm_popup(){
  var formElm = $('#inputform');
  $.ajax({
    url : '{$baseurl}/withdraw/approval', 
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
      toastr["success"]("berhasil "+status+" untuk Withdraw user "+username );

    }else{
      toastr["error"](response);
    }
    $("#modal").modal("hide");
    izydata(0);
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
