<div class="page-header">
  <h3>Tambah Pasaran</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/pasaran/validate">

<div class="row">

  <div class="col-md-6">
    
    <div class="form-group">
      <label class="control-label col-md-4" for="kodepasaran">Kode Pasaran</label>
      <div class="col-md-8">
      <input type="text" id="kodepasaran" name="kodepasaran" class="validate[required] form-control" maxlength="3" />
      </div>
    </div>

    <div class="form-group">
      <label class="control-label col-md-4" for="nama">Nama Pasaran</label>
      <div class="col-md-8">
      <input type="text" id="nama" name="nama" class="validate[required] form-control" />
      </div>
    </div>

    <div class="form-group">
      <label class="control-label col-md-4" for="daerah">Daerah</label>
      <div class="col-md-8">
      <select name="daerah" id="daerah" class="form-control validate[required]">
      	<option value="">--Pilih Daerah--</option>
      {foreach from=$datadaerah item=daerah}
        <option value="{$daerah.kota}">{$daerah.kota}</option>
      {/foreach}  
      </select>
      </div>
    </div>

    <div class="form-group">
      <label class="control-label col-md-4" for="jumlahangka">Jumlah Angka</label>
      <div class="col-md-8">
      <select name="jumlahangka" id="jumlahangka" class="form-control validate[required]">
        <option value="4">4 digit</option>
        <option value="6">6 digit</option>
      </select>
    </div>
	</div>
    
  </div>


  <div class="col-md-6">
      <div class="form-group">
        <label class="control-label col-md-4" for="jadwalbuka">Jadwal Hari</label>
        <div class="col-md-8">
            <div class="checkbox">
              <label title="Senin">
                <input type="checkbox" name="jadwalbuka[]" id="monday" value="monday" checked="checked">
                Senin
              </label>
              <label title="Selasa">
                <input type="checkbox" name="jadwalbuka[]" id="tuesday" value="tuesday" checked="checked">
                Selasa
              </label>
              <label title="Rabu">
                <input type="checkbox" name="jadwalbuka[]" id="wednesday" value="wednesday" checked="checked">
                Rabu
              </label>
              <label title="Kamis">
                <input type="checkbox" name="jadwalbuka[]" id="thursday" value="thursday" checked="checked">
                Kamis
              </label>
              <label title="Jumat">
                <input type="checkbox" name="jadwalbuka[]" id="friday" value="friday" checked="checked">
                Jumat
              </label>
              <label title="Sabtu">
                <input type="checkbox" name="jadwalbuka[]" id="saturday" value="saturday">
                Sabtu
              </label>
              <label title="Minggu">
                <input type="checkbox" name="jadwalbuka[]" id="sunday" value="sunday">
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
          <input type="text" name="jambuka" id="jambuka" placeholder="Jam Buka" title="Jam Buka" class="validate[required] form-control tpicker" />
          </div>
          <div class="col-xs-6">
           <input type="text" name="jamtutup" id="jamtutup" placeholder="Jam Tutup" title="Jam Tutup" class="validate[required] form-control tpicker" />
          </div>
          </div>
        </div>
      </div>

    <div class="form-group">
      <label class="control-label col-md-4" for="selisih_waktu">Selisih waktu</label>
      <div class="col-md-8">
      <input type="text" id="selisih_waktu" name="selisih_waktu" class="validate[required] form-control" placeholder="Cth : +2 , -1 dari timezone Asia/Jakarta" />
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
    url : '{$baseurl}/pasaran/query-insert', 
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