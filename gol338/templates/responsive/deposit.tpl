{include file = "templates/{$path_user}/common/header.tpl"}

<!-- inisisasi js yg digunakan -->
<script>

$(document).ready(init_registrasi);

function init_registrasi(){
  $("#inputform").validationEngine({
      ajaxFormValidation : true,
    ajaxFormValidationMethod : 'POST',
    onBeforeAjaxFormValidation : function(formElm){
      disableThisForm(formElm);
    },
    onAjaxFormComplete : function(status, form, json, options){
      activateThisForm(form);
      if(status === true){
        submit_registrasi(form);
      }
    }
});
}

function submit_registrasi(formElm){
  $.ajax({
      url : '{$baseurl}/deposit/submit',  
      type:'POST',
    data : $(formElm).serialize(),
    beforeSend : function(){
      disableThisForm(formElm);
    },
    complete : function(){
      activateThisForm(formElm);
    },
    error : function(response){
      alert(response.statusText);
    },
    success: function(response){
      var result = $.trim(response);
      if (result == 'berhasil') {
        $('#inputform').slideUp();
        $('#formSukses').show();
      };

    }
  });
}

</script>

<div class="container-fluid" id="content-wrapper">
  <div class="page-header">
    <h1>DEPOSIT</h1>
  </div>
  <form action="{$baseurl}/deposit/validate" method="post" name="inputform" id="inputform" class="form-horizontal" >
    <div class="row">
      <div class="col-md-6">
        <div class="form-group">
          <label class="control-label col-md-4" for="username">Username <span class="text-danger">(*)</span></label>
          <div class="col-md-8">
            <input type="text" maxlength="10" class="validate[required, maxSize[10]] form-control" placeholder="Username anda ..." id="username" name="username">
          </div>
        </div>
    
        <div class="form-group">
          <label class="control-label col-md-4" for="email">Email <span class="text-danger">(*)</span></label>
          <div class="col-md-8">
            <input type="text" class="validate[required, custom[email]] form-control" placeholder="example@domainname.com" id="email" name="email">
          </div>
        </div>
                
        <div class="form-group">
          <label class="control-label col-md-4" for="produk">Pilih Game <span class="text-danger">(*)</span></label>
          <div class="col-md-8">
            <select class="form-control validate[required]" id="produk" name="produk">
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
          <label class="control-label col-md-4" for="bank">Bank Tujuan<span class="text-danger"> (*)</span></label>
          <div class="col-md-8">
          <select name="bank" id="bank" class="form-control validate[required]">
            {foreach from=$banktujuan item=bank}
              <option value="{$bank.id}">{strtoupper($bank.nama)}-{$bank.rekening} / An. {strtoupper($bank.atas_nama)}</option>
            {/foreach}
          </select>
          </div>
        </div>
      
        <div class="form-group">
          <label class="control-label col-md-4" for="no_rekening">No. Rekening <span class="text-danger">(*)</span></label>
          <div class="col-md-8">
            <input type="text" class="validate[required] form-control" placeholder="Harap tulis nomor rekening bank yang valid ..." id="no_rekening" name="no_rekening">
          </div>
        </div>
        
      
      </div>
      
      <div class="col-md-6">
        <div class="form-group">
          <label class="control-label col-md-4" for="nama_rekening">Nama Rekening <span class="text-danger">(*)</span></label>
          <div class="col-md-8">
            <input type="text" class="validate[required] form-control" placeholder="Tulis nama anda sesuai rekening bank ..." id="nama_rekening" name="nama_rekening">
          </div>
        </div>
         
        <div class="form-group">
          <label class="control-label col-md-4" for="jumlah">Jumlah Deposit<span class="text-danger">(*)</span></label>
          <div class="col-md-8">
            <input type="text"  class="validate[required, custom[integer]] form-control angka" placeholder="Jumlah deposit" id="jumlah" name="jumlah">
          </div>
        </div>
        <div class="form-group">
          <label class="control-label col-md-4" for="pesan">Pesan/keterangan<span class="text-danger"></span></label>
          <div class="col-md-8">
            <textarea class="form-control" id="pesan" name="pesan"></textarea>
          </div>
        </div>
        <div class="form-group">
          <div class="col-xs-4" align="right">
          	<a href="javascript:refreshCaptcha('gambarCaptcha')" title="Klik untuk refresh gambar captcha"><img id="gambarCaptcha" class="img-responsive" src="{$baseurl}/captcha_large?_{time()}" /></a>
          </div>
          <div class="col-xs-8">
            <input type="text" class="validate[required] form-control" placeholder="Captcha" id="txtcaptcha" name="txtcaptcha">
          </div>
        </div>

        <div class="box-footer">
          <button name="btnSubmit" class="btn btn-primary" type="submit">SUBMIT</button>
          <div id="loader" style="display:none;"><i class="glyphicon glyphicon-refresh"></i></div>
        </div>

      </div>
    </div>


  </form>
  <fieldset style="display:none" id="formSukses">
  <h4>Terima Kasih, </h4>
  Staff kami akan segera melakukan pengecekan deposit anda, dan segera mengkonfirmasi ke Bapak/Ibu secepatnya.
  <br />
  Hormat kami,<br />
  Admin
  </fieldset>
</div>
{include file = "templates/{$path_user}/common/footer.tpl"}
