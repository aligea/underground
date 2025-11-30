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
                  <input type="hidden" name="username" id="username" value="{$approve.username}">
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-4">Tanggal</label>
                <div class="col-md-8">
                    {$approve.tanggal} / {$approve.waktu}
                    <input type="hidden" name="tanggal" id="tanggal" value="{$approve.tanggal} / {$approve.waktu}">
                </div>
            </div>
            
            <div class="form-group">
                <label class="col-md-4">Game Asal</label>
                <div class="col-md-8">
                  {$approve.produk}
                  <input type="hidden" name="produk" id="produk" value="{$approve.produk}">
                </div>
            </div>
            
            <div class="form-group">
                <label class="col-md-4">Id Game Asal</label>
                <div class="col-md-8">
                  {$approve.gameid}
                  <input type="hidden" name="gameid" id="gamid" value="{$approve.gameid}">
                </div>
            </div>
            
          </div>

          <div class="col-md-6">

            <div class="form-group">
                <label class="col-md-4">Tipe Transfer</label>
                <div class="col-md-8">
                  {$tipe_transfer = 'Ke game baru'}
                    {if $approve.idgames_tranfer != ""}
                      {$tipe_transfer = 'Ke game yang ada'}
                    {/if}
                    {$tipe_transfer}
                    <input type="hidden" name="tipe_transfer" id="tipe_transfer" value="{$tipe_transfer}">
                </div>
            </div>
            
            <div class="form-group">
                <label class="col-md-4">Game Transfer</label>
                <div class="col-md-8">
                  {$approve.produk_transfer}
                  <input type="hidden" name="produk_transfer" id="produk_transfer" value="{$approve.produk_transfer}">
                </div>
            </div>
            
            <div class="form-group">
                <label class="col-md-4">Id Game Transfer</label>
                <div class="col-md-8">
                  {$approve.gameid_transfer}
                  <input type="hidden" name="gameid_transfer" id="gamid_transfer" value="{$approve.gameid_transfer}">
                </div>
            </div>


          </div>
        </div>

        
        <div class="form-group">
            <label class="col-md-4">Jumlah</label>
            <div class="col-md-8">
                <input type="text" class="validate[required] form-control" name="inputtransfer" id="inputtransfer" value="{$approve.jumlah}">
            </div>
        </div>
        
        <div class="form-group">
            <label class="col-md-4" for="keterangan">Keterangan</label>
            <div class="col-md-8">
                <textarea name="keterangan" id="keterangan" class="form-control"></textarea>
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
    url : '{$baseurl}/transfer/approval', 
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
      toastr["success"]("berhasil "+status+" untuk transfer user "+username );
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


</body>
</html>
