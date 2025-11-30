<?php /* Smarty version Smarty-3.0.8, created on 2016-02-06 17:10:56
         compiled from "E:\xampp-php5.4\htdocs\underground\armani88\super/modules/deposit/confirm-deposit.tpl" */ ?>
<?php /*%%SmartyHeaderCode:28756b5c6b0a0b7f6-34568634%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e2e47a107e6f3f2555d871766807151b8e97a3f2' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\armani88\\super/modules/deposit/confirm-deposit.tpl',
      1 => 1454752629,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '28756b5c6b0a0b7f6-34568634',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
  <form class="form-horizontal" id="inputform_popup" name="inputform" method="post" onsubmit="submitForm_popup()">
    <div class="row">

      <div class="col-md-12">

        <div class="row">
          <div class="col-md-6">

            <div class="form-group">
                <label class="col-md-4">Username</label>
                <div class="col-md-8">
                  <?php echo $_smarty_tpl->getVariable('approve')->value['username'];?>

                  <input type="hidden" name="id" id="id" value="<?php echo $_smarty_tpl->getVariable('approve')->value['id'];?>
" />
                  <input type="hidden" name="status" id="status" value="" />
                  <input type="hidden" name="iddepo" id="iddepo" value="<?php echo $_smarty_tpl->getVariable('approve')->value['id'];?>
">
                  <input type="hidden" name="username" id="username" value="<?php echo $_smarty_tpl->getVariable('approve')->value['username'];?>
">
                </div>
            </div>
            
            <div class="form-group">
                <label class="col-md-4">Game</label>
                <div class="col-md-8">
                  <?php echo $_smarty_tpl->getVariable('approve')->value['produk'];?>

                  <input type="hidden" name="produk" id="produk" value="<?php echo $_smarty_tpl->getVariable('approve')->value['produk'];?>
">
                </div>
            </div>
            
            <div class="form-group">
                <label class="col-md-4">IdGame</label>
                <div class="col-md-8">
                  <?php echo $_smarty_tpl->getVariable('approve')->value['gameid'];?>

                  <input type="hidden" name="gameid" id="gameid" value="<?php echo $_smarty_tpl->getVariable('approve')->value['gameid'];?>
">
                </div>
            </div>
  
          </div>

          <div class="col-md-6">

            <div class="form-group">
                <label class="col-md-4">Tanggal</label>
                <div class="col-md-8">
                  <?php echo $_smarty_tpl->getVariable('approve')->value['tanggal'];?>
 / <?php echo $_smarty_tpl->getVariable('approve')->value['waktu'];?>

                  <input type="hidden" name="tanggal" id="tanggal" value="<?php echo $_smarty_tpl->getVariable('approve')->value['tanggal'];?>
 / <?php echo $_smarty_tpl->getVariable('approve')->value['waktu'];?>
">
                </div>
            </div>
            
            <div class="form-group">
                <label class="col-md-4">Bank</label>
                <div class="col-md-8">
                  <?php echo $_smarty_tpl->getVariable('approve')->value['bank'];?>
 / <?php echo $_smarty_tpl->getVariable('approve')->value['noakun'];?>
 - <?php echo $_smarty_tpl->getVariable('approve')->value['namaakun'];?>

                  <input type="hidden" name="bank" id="bank" value="<?php echo $_smarty_tpl->getVariable('approve')->value['bank'];?>
 / <?php echo $_smarty_tpl->getVariable('approve')->value['noakun'];?>
 - <?php echo $_smarty_tpl->getVariable('approve')->value['namaakun'];?>
">
                </div>
            </div>
            
            <div class="form-group">
                <label class="col-md-4">Bank Tujuan</label>
                <div class="col-md-8">
                  <?php echo $_smarty_tpl->getVariable('approve')->value['banktujuan'];?>
 / <?php echo $_smarty_tpl->getVariable('approve')->value['rekeningtujuan'];?>
 - <?php echo $_smarty_tpl->getVariable('approve')->value['atas_nama_tujuan'];?>

                    <input type="hidden" name="bank_tujuan" id="bank_tujuan" value="<?php echo $_smarty_tpl->getVariable('approve')->value['banktujuan'];?>
 / <?php echo $_smarty_tpl->getVariable('approve')->value['rekeningtujuan'];?>
 - <?php echo $_smarty_tpl->getVariable('approve')->value['atas_nama_tujuan'];?>
">
                </div>
            </div>
          
          </div>
        </div>

        
        <div class="form-group">
            <label class="col-md-4">Jumlah</label>
            <div class="col-md-8">
                <input type="text" class="validate[required] form-control angka" name="inputdepo" id="inputdepo" value="<?php echo $_smarty_tpl->getVariable('approve')->value['jumlah'];?>
">
            </div>
        </div>
        
        <div class="form-group">
            <label class="col-md-4" for="keterangan">Keterangan</label>
            <div class="col-md-8">
                <textarea name="keterangan" class="form-control" id="keterangan"></textarea>
            </div>
        </div>

      </div>

    </div>

    <div class="row">
      <div class="col-md-12" align="center">
        <div class="box-footer" align="center">
            <button type="button" class="btn btn-primary" onclick="prosesDepo();">Proses</button>
            <button type="button" class="btn btn-danger" onclick="rejectDepo();">Reject</button>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-12">
        <div class="alert alert-warning">Pesan Customer : <?php echo $_smarty_tpl->getVariable('approve')->value['pesan'];?>
</div>
        <b>Last Depo</b>
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Bank</th>
              <th>Jumlah</th>
              <th>Approve</th>
            </tr>
          <tbody>
          <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datadepo')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['data']->key;
?>
            <?php if ($_smarty_tpl->tpl_vars['data']->value['status']=="reject"){?>
              <tr>
                <td><?php echo $_smarty_tpl->tpl_vars['data']->value['bank'];?>
</td>
                <td><span style='color:red; text-decoration:line-through'><?php echo $_smarty_tpl->tpl_vars['data']->value['jumlah'];?>
</span></td>
                <td><?php echo $_smarty_tpl->tpl_vars['data']->value['approvedate'];?>
 - <?php echo $_smarty_tpl->tpl_vars['data']->value['approveby'];?>
</td>
              </tr>
            <?php }else{ ?>
              <tr>
                <td><?php echo $_smarty_tpl->tpl_vars['data']->value['bank'];?>
</td>
                <td><span style="color:green"><?php echo $_smarty_tpl->tpl_vars['data']->value['jumlah'];?>
</span></td>
                <td><?php echo $_smarty_tpl->tpl_vars['data']->value['approvedate'];?>
 - <?php echo $_smarty_tpl->tpl_vars['data']->value['approveby'];?>
</td>
              </tr>
            <?php }?>
          <?php }} ?>
          </tbody>
        </table>
      </div>

    </div>

  </form>


<script>
$(document).ready(function(){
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
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/deposit/approval', 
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
