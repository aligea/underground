<?php /* Smarty version Smarty-3.0.8, created on 2016-02-23 12:40:14
         compiled from "E:\xampp-php5.4\htdocs\underground\gol338/templates/responsive/withdraw.tpl" */ ?>
<?php /*%%SmartyHeaderCode:365256cbf0be8c2815-74922562%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '84a723143e4bc97c9919bbed45173a7fe8f1f781' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\gol338/templates/responsive/withdraw.tpl',
      1 => 1456206005,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '365256cbf0be8c2815-74922562',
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
/withdraw/submit',  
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
    <h1>WITHDRAW</h1>
  </div>
  <form action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/withdraw/validate" method="post" name="inputform" id="inputform" class="form-horizontal" >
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
          <label class="control-label col-md-4" for="no_rekening">No. Rekening <span class="text-danger">(*)</span></label>
          <div class="col-md-8">
            <input type="text" class="validate[required] form-control" placeholder="Harap tulis nomor rekening bank yang valid ..." id="no_rekening" name="no_rekening">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-4" for="bank">Bank <span class="text-danger">(*)</span></label>
          <div class="col-md-8">
            <input type="text" class="validate[required] form-control" placeholder="Tulis nama bank dengan benar ..." id="bank" name="bank">
          </div>
        </div>
        
        <div class="form-group">
          <label class="control-label col-md-4" for="nama_rekening">Nama Rekening <span class="text-danger">(*)</span></label>
          <div class="col-md-8">
            <input type="text" class="validate[required] form-control" placeholder="Tulis nama anda sesuai rekening bank ..." id="nama_rekening" name="nama_rekening">
          </div>
        </div>
      </div>
      
      <div class="col-md-6">
         
        <div class="form-group">
          <label class="control-label col-md-4" for="jumlah">Jumlah Withdraw<span class="text-danger">(*)</span></label>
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
  Staff kami akan segera melakukan pengecekan withdraw anda, dan segera mengkonfirmasi ke Bapak/Ibu secepatnya.
  <br />
  Hormat kami,<br />
  Admin
  </fieldset>
</div>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
