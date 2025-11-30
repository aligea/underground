<div class="page-header">
  <h3>Add Data Deposit</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/deposit/validate">

<div class="row">

  <div class="col-md-6">

    <div class="form-group">
        <label class="col-md-4 control-label" for="tanggal">Tanggal</label>
        <div class="col-md-8">
            <div class="input-group">
              <input type="text" name="tanggal" id="tanggal" placeholder="Format : dd-mm-yyyy" class="validate[required] form-control datepicker" value="{date('d-m-Y')}"  />
              <span class="input-group-btn">
                <button type="button" class="btn btn-default btn-flat" onclick="$('#tanggal').focus();"><i class="fa fa-calendar"></i></button>
              </span>
            </div>
        </div>
    </div>
    
    <div class="form-group">
        <label class="col-md-4 control-label" for="waktu">Waktu</label>
        <div class="col-md-8">
            <input type="text" name="waktu" id="waktu" value="{$data.waktu}" class="form-control validate[required]" placeholder="Format : HH:MM:SS">
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label" for="username">Username</label>
        <div class="col-md-8">
            <input type="text" name="username" id="username" value="{$data.username}" class="form-control validate[required]">
        </div>
    </div>
    
    <div class="form-group">
        <label class="col-md-4 control-label" for="game">Game</label>
        <div class="col-md-8">
            <input type="text" name="produk" id="produk" value="{$data.produk}" class="form-control validate[required]">
        </div>
    </div>
    
    <div class="form-group">
        <label class="col-md-4 control-label" for="gameid">Id Game</label>
        <div class="col-md-8">
            <input type="text" name="gameid" id="gameid" value="{$data.gameid}" class="form-control">
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label" for="bank">Bank</label>
        <div class="col-md-8">
            <input type="text" name="bank" id="bank" value="{$data.bank}" class="form-control validate[required]">
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label" for="nama_rekening">Nama Rekening</label>
        <div class="col-md-8">
            <input type="text" name="nama_rekening" id="nama_rekening" value="{$data.nama_rekening}" class="form-control validate[required]">
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label" for="no_rekening">No. Rekening</label>
        <div class="col-md-8">
            <input type="text" name="no_rekening" id="no_rekening" value="{$data.no_rekening}" class="form-control validate[required]">
        </div>
    </div>
    
    <div class="form-group">
        <label class="col-md-4 control-label" for="tujuan">Bank Tujuan</label>
        <div class="col-md-8">
            <select id="tujuan" name="tujuan" class="form-control">
                    {foreach from=$bankclient item=client}
                      <option value="{$client.id}" {if $client.id == $client.tujuan} selected="selected" {/if}>{$client.nama} - {$client.rekening}/ An. {$client.atas_nama}</option>
                    {/foreach}
            </select>
        </div>
    </div>

  </div>

  <div class="col-md-6">
     
    <div class="form-group">
        <label class="col-md-4 control-label" for="jumlah">Jumlah</label>
        <div class="col-md-8">
            <input type="text" class="form-control validate[required] angka" name="jumlah" id="jumlah" value="{$data.jumlah}">
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label" for="jumlah_reject">Jumlah Reject</label>
        <div class="col-md-8">
            <input type="text" class="form-control validate[required] angka" name="jumlah_reject" id="jumlah_reject" value="{$data.jumlah_reject}">
        </div>
    </div>
    
    <div class="form-group">
        <label class="col-md-4 control-label" for="pesan">Pesan Customer</label>
        <div class="col-md-8">
            <textarea name="pesan" id="pesan" class="form-control">{$data.pesan}</textarea>
        </div>
    </div>
    
    <div class="form-group">
        <label class="col-md-4 control-label" for="keterangan">Keterangan</label>
        <div class="col-md-8">
            <textarea name="keterangan" id="keterangan" class="form-control">{$data.keterangan}</textarea>
        </div>
    </div>
        
    <div class="form-group">
        <label class="col-md-4 control-label" for="str_status">Status</label>
        <div class="col-md-8">
            <select id="str_status" name="str_status" class="form-control">
              <option value="pending" {if $str_status == 'pending'} selected="selected" {/if}>Pending</option>
                <option value="approved" {if $str_status == 'approved'} selected="selected" {/if}>Approve</option>
                <option value="rejected" {if $str_status == 'rejected'} selected="selected" {/if}>Reject</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label" for="approveby">Approve by</label>
        <div class="col-md-8">
            <input type="text" name="approveby" id="approveby" class="form-control" value="{$data.approveby}" disabled="disabled" />
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label" for="approvedate">Approve on</label>
        <div class="col-md-8">
            <input type="text" name="approvedate" id="approvedate" class="form-control" value="{$data.approvedate}" disabled="disabled" />
        </div>
    </div>

  </div>

</div>
<div class="row">
  <div class="col-md-12">
    <div class="box-footer" align="right">
        <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
        <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/deposit', 'Data Deposit')" title="View Data"><i class="fa fa-list"></i></button>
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
    url : '{$baseurl}/deposit/query-insert', 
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