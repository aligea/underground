<div class="box">
	<div class="box-body">  

<form class="form-horizontal" id="inputform" name="inputform" method="post" onsubmit="submitForm_popup()">
                  <input type="hidden" name="id" id="id" value="{$approve.id}" />
                  <input type="hidden" name="status" id="status" value="" />
                  <input type="hidden" name="iddepo" id="iddepo" value="{$approve.id}">
                  <input type="hidden" name="username" id="username" value="{$approve.username}">
                  <input type="hidden" name="produk" id="produk" value="{$approve.produk}">
                  <input type="hidden" name="gameid" id="gameid" value="{$approve.gameid}">
                  <input type="hidden" name="tanggal" id="tanggal" value="{$approve.tanggal} / {$approve.waktu}">
                  <input type="hidden" name="bank" id="bank" value="{$approve.bank} / {$approve.noakun} - {$approve.namaakun}">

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
        <label class="control-label col-md-4" for="tujuan">Bank withdraw</label>
        <div class="col-md-8">
              <select name="tujuan" id="tujuan" class=" validate[required] form-control">
                {foreach from=$databank item=bank}
                  <option value="{$bank.id}">{$bank.nama} - {$bank.rekening} / An. {$bank.atas_nama}</option>
                {/foreach}
              </select>
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="inputwd">Jumlah</label>
        <div class="col-md-8">
          <input type="text" class="validate[required] form-control angka" name="inputwd" id="inputwd" value="{$approve.jumlah}">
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
            <button type="button" class="btn btn-primary" onclick="prosesWd();">Proses</button>
            <button type="button" class="btn btn-danger" onclick="rejectWd();">Reject</button>
    </div>
  </div>


  <div class="row">
    <div class="col-md-12">
      <b>Last Withdraw</b>
      <div class="table-responsive">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Bank</th>
            <th>Jumlah</th>
            <th>Approve</th>
          </tr>
        </thead>  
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

  </div>

</form>

	</div>
<div class="overlay loader-modal" style="display:none;"><i class="fa fa-refresh fa-spin"></i></div>
</div>

<script>
$(document).ready(function(){
  initApp();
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
	  if(callbackFromDashboard){
	  	window.fetch_wd();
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

function prosesWd(){
  var konfirm = confirm('Setujui transaksi ini ?');
  var formElm = $('#inputform');
  if(konfirm){
    disableThisForm(formElm)
    $('#status').val('approve');
    formElm.submit();
  }
}
function rejectWd(){
  var konfirm = confirm('Batalkan transaksi ini ?');
  var formElm = $('#inputform');
  if(konfirm){
    disableThisForm(formElm)
    $('#status').val('reject');
    
    formElm.submit();
  }
}

</script>
