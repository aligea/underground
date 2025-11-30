<?php /* Smarty version Smarty-3.0.8, created on 2016-04-05 14:31:47
         compiled from "E:\xampp-php5.4\htdocs\underground\28bwin/templates/responsive/registration.tpl" */ ?>
<?php /*%%SmartyHeaderCode:23139570369e3d06f82-44041106%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'cf61126e67e4873f772c18f3158cd51748a5bce0' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\28bwin/templates/responsive/registration.tpl',
      1 => 1459326710,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '23139570369e3d06f82-44041106',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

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
      url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/registration/submit',  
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
    <h1>PENDAFTARAN</h1>
  </div>
  <form action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/registration/validate" method="post" name="inputform" id="inputform" class="form-horizontal" >
    <div class="row">
      <div class="col-md-6">
        <!--
        <div class="form-group">
          <label class="control-label col-md-4" for="username">Username <span class="text-danger">(*)</span></label>
          <div class="col-md-8">
            <input type="text" maxlength="10" class="validate[required, maxSize[10]] form-control" placeholder="Username anda ..." id="username" name="username">
          </div>
        </div>
    	-->
    <?php if ($_smarty_tpl->getVariable('config')->value['pakai_login']==true){?>    
        <div class="form-group">
          <label class="control-label col-md-4" for="password">Password <span class="text-danger">(*)</span></label>
          <div class="col-md-8">
            <input type="password" class="validate[required form-control" placeholder="Ketik password anda ..." id="password" name="password">
          </div>
        </div>
        
        <div class="form-group">
          <label class="control-label col-md-4" for="password2">Ulangi Password <span class="text-danger">(*)</span></label>
          <div class="col-md-8">
            <input type="password" class="validate[required, equals[password]] form-control" placeholder="Ulangi ketik password anda sebelumnya ..." id="password2" name="password2">
          </div>
        </div>
    <?php }?>
        
        <div class="form-group">
          <label class="control-label col-md-4" for="email">Email <span class="text-danger">(*)</span></label>
          <div class="col-md-8">
            <input type="text" class="validate[required, custom[email]] form-control" placeholder="example@domainname.com" id="email" name="email">
          </div>
        </div>
        
        <div class="form-group">
          <label class="control-label col-md-4" for="nama">Nama Lengkap <span class="text-danger">(*)</span></label>
          <div class="col-md-8">
            <input type="text" class="validate[required] form-control" placeholder="Tulis nama lengkap anda..." id="nama" name="nama">
          </div>
        </div>
        
        <div class="form-group">
          <label class="control-label col-md-4" for="hp">No. HP <span class="text-danger">(*)</span></label>
          <div class="col-md-8">
            <input type="text" class="validate[required] form-control" placeholder="Harap tulis nomor telp/hp yg valid..." id="hp" name="hp">
          </div>
        </div>
        
        <div class="form-group">
          <label class="control-label col-md-4" for="produk">Pilih Game <span class="text-danger">(*)</span></label>
          <div class="col-md-8">
            <select class="form-control validate[required]" id="produk" name="produk">
                      <?php  $_smarty_tpl->tpl_vars['katproduk'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('dataproduk')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['katproduk']->key => $_smarty_tpl->tpl_vars['katproduk']->value){
?>
                          <optgroup label="<?php echo $_smarty_tpl->tpl_vars['katproduk']->value['nama_kategori'];?>
">
                            <?php  $_smarty_tpl->tpl_vars['produk'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['katproduk']->value['produk']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['produk']->key => $_smarty_tpl->tpl_vars['produk']->value){
?>
                              <option value="<?php echo $_smarty_tpl->tpl_vars['produk']->value['kode'];?>
"><?php echo $_smarty_tpl->tpl_vars['produk']->value['nama'];?>
</option>
                            <?php }} ?>
                            </optgroup>
                        <?php }} ?>
            </select>
          </div>
        </div>
        
        <div class="form-group">
          <label class="control-label col-md-4" for="bank">Pilih Bank <span class="text-danger">(*)</span></label>
          <div class="col-md-8">
          <select name="bank" id="bank" class="form-control validate[required]">
            <!--<option value="bca">BCA</option>
            <option value="mandiri">Mandiri</option>
            <option value="bni">BNI</option>
            <option value="danamon" style="display:none;">Danamon</option>
            <option value="bri">BRI</option>-->
            <?php  $_smarty_tpl->tpl_vars['bank'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('available_bank')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['bank']->key => $_smarty_tpl->tpl_vars['bank']->value){
?>
              <option value="<?php echo $_smarty_tpl->tpl_vars['bank']->value['nama'];?>
"><?php echo strtoupper($_smarty_tpl->tpl_vars['bank']->value['nama']);?>
</option>
            <?php }} ?>
          </select>
          </div>
        </div>
      
      </div>
      
      <div class="col-md-6">
        
        <div class="form-group">
          <label class="control-label col-md-4" for="no_rekening">No. Rekening <span class="text-danger">(*)</span></label>
          <div class="col-md-8">
            <input type="text" class="validate[required] form-control" placeholder="Harap tulis nomor rekening bank yang valid ..." id="no_rekening" name="no_rekening">
          </div>
        </div>
        
        <div class="form-group">
          <label class="control-label col-md-4" for="nama_rekening">Nama Rekening <span class="text-danger">(*)</span></label>
          <div class="col-md-8">
            <input type="text" class="validate[required] form-control" placeholder="Tulis nama anda sesuai rekening bank ..." id="nama_rekening" name="nama_rekening">
          </div>
        </div>
        
      <?php if ($_smarty_tpl->getVariable('logincustomer')->value['status']==true){?>
        <input type="hidden" id="referal" name="referal" value="<?php echo $_smarty_tpl->getVariable('loginclient')->value['username'];?>
" />
      <?php }else{ ?>
        <div class="form-group">
          <label class="control-label col-md-4" for="nama_rekening">Referensi <span class="text-danger">(*)</span></label>
          <div class="col-md-8">          
         <select class="validate[required] form-control" id="referal" name="referal">
          	<option value="">--Pilih Referansi--</option>
            <option value="Google">Google</option>
            <option value="Forum">Forum</option>
            <option value="Teman">Teman</option>
            <option value="Email">Email</option>
            <option value="Lainnya">Lainnya</option>
          </select>

          </div>
        </div>
      <?php }?>  
      
        <div class="form-group">
          <div class="col-xs-4" align="right">
          	<a href="javascript:refreshCaptcha('gambarCaptcha')" title="Klik untuk refresh gambar captcha"><img id="gambarCaptcha" class="img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/captcha_large?_<?php echo time();?>
" /></a>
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
  Pendaftaran anda sudah berhasil. Informasi username dan password sudah kami kirimkan ke email anda. Silahkan melakukan deposit terlebih dahulu untuk bermain. Atau silahkan bertanya kepada CS kami yang sedang online untuk informasi lebih lanjut.
  </fieldset>
</div>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
