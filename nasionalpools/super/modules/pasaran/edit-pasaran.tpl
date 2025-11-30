<div class="page-header">
  <h3>Edit Pasaran</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/pasaran/validate">
<input type="hidden" id="id" name="id" value="{$data.id}"  />
<div class="row">

  <div class="col-md-6">
    
    <div class="form-group">
      <label class="control-label col-md-4" for="kodepasaran">Kode Pasaran</label>
      <div class="col-md-8">
      <input type="text" id="kodepasaran" name="kodepasaran" class="validate[required] form-control" maxlength="3" value="{$data.kodepasaran}" />
      </div>
    </div>

    <div class="form-group">
      <label class="control-label col-md-4" for="nama">Nama Pasaran</label>
      <div class="col-md-8">
      <input type="text" id="nama" name="nama" class="validate[required] form-control" value="{$data.nama}" />
      </div>
    </div>

    <div class="form-group">
      <label class="control-label col-md-4" for="daerah">Daerah</label>
      <div class="col-md-8">
      <select name="daerah" id="daerah" class="form-control validate[required]">
      	<option value="">--Pilih Daerah--</option>
      {foreach from=$datadaerah item=daerah}
        <option value="{$daerah.kota}" {if $data.daerah == $daerah.kota} selected="selected" {/if}>{$daerah.kota}</option>
      {/foreach}  
      </select>
      </div>
    </div>

    <div class="form-group">
          <label class="control-label col-md-4" for="jumlahangka">Jumlah Angka</label>
          <div class="col-md-8">
          <select name="jumlahangka" id="jumlahangka" class="form-control validate[required]">
            <option value="4" {if $data.jumlahangka == 4} selected="selected" {/if}>4 digit</option>
            <option value="6" {if $data.jumlahangka == 6} selected="selected" {/if}>6 digit</option>
          </select>
        </div>
      </div>

  </div>


  <div class="col-md-6">
      <div class="form-group">
        <label class="control-label col-md-4" for="jadwalbuka">Jadwal Hari</label>
        <div class="col-md-8">
        	{$jadwalbuka = json_decode($data.jadwalbuka, true)}
            <div class="checkbox">
              <label title="Senin">
                <input type="checkbox" name="jadwalbuka[]" id="monday" value="monday" {if in_array("monday", $jadwalbuka)} checked="checked" {/if}>
                Senin
              </label>
              <label title="Selasa">
                <input type="checkbox" name="jadwalbuka[]" id="tuesday" value="tuesday" {if in_array("tuesday", $jadwalbuka)} checked="checked" {/if}>
                Selasa
              </label>
              <label title="Rabu">
                <input type="checkbox" name="jadwalbuka[]" id="wednesday" value="wednesday" {if in_array("wednesday", $jadwalbuka)} checked="checked" {/if}>
                Rabu
              </label>
              <label title="Kamis">
                <input type="checkbox" name="jadwalbuka[]" id="thursday" value="thursday" {if in_array("thursday", $jadwalbuka)} checked="checked" {/if}>
                Kamis
              </label>
              <label title="Jumat">
                <input type="checkbox" name="jadwalbuka[]" id="friday" value="friday" {if in_array("friday", $jadwalbuka)} checked="checked" {/if}>
                Jumat
              </label>
              <label title="Sabtu">
                <input type="checkbox" name="jadwalbuka[]" id="saturday" value="saturday" {if in_array("saturday", $jadwalbuka)} checked="checked" {/if}>
                Sabtu
              </label>
              <label title="Minggu">
                <input type="checkbox" name="jadwalbuka[]" id="sunday" value="sunday" {if in_array("sunday", $jadwalbuka)} checked="checked" {/if}>
                Minggu
              </label>
            </div>        
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="jam_masuk">Jam Buka-Tutup</label>
        <div class="col-md-8">
          <div class="row">
          <div class="col-xs-6">
          <input type="text" name="jambuka" id="jambuka" placeholder="Jam Buka" title="Jam Buka" class="validate[required] form-control tpicker" value="{$data.jambuka}" />
          </div>
          <div class="col-xs-6">
           <input type="text" name="jamtutup" id="jamtutup" placeholder="Jam Tutup" title="Jam Tutup" class="validate[required] form-control tpicker" value="{$data.jamtutup}" />
          </div>
          </div>
        </div>
      </div>

    <div class="form-group">
      <label class="control-label col-md-4" for="selisih_waktu">Selisih waktu</label>
      <div class="col-md-8">
      <input type="text" id="selisih_waktu" name="selisih_waktu" class="validate[required] form-control" placeholder="Cth : +2 , -1 dari timezone Asia/Jakarta" value="{$data.selisih_waktu}" />
      </div>
    </div>
    <div class="form-group">
      <label class="control-label col-md-4" for="counter">Counter Periode</label>
      <div class="col-md-8">
      <input type="text" id="counter" name="counter" class="validate[required] form-control angka" value="{$data.counter}" />
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">

    <div class="box-footer" align="right">
        <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
        <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/pasaran', 'Data Pasaran')" title="View Data"><i class="fa fa-list"></i></button>
    </div>

  </div>
</div>
</form>
<script src="{$baseurl}/assets/plugins/bootstrap-timepicker/js/bootstrap-timepicker.min.js"></script>
<link href="{$baseurl}/assets/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css" rel="stylesheet" type="text/css" />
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

	$('.tpicker').timepicker({
	  defaultTime : false,
	  showMeridian : false,
	  template : false
	});  
});



function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '{$baseurl}/pasaran/query-update', 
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