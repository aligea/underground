<?php /* Smarty version Smarty-3.0.8, created on 2016-04-07 16:33:14
         compiled from "E:\xampp-php5.4\htdocs\underground\28bwin\super/modules/deposit/confirm-deposit.tpl" */ ?>
<?php /*%%SmartyHeaderCode:193475706295a4c85d3-00090754%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '81d4a927fdf120af885c1883045e0095f2b1a33d' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\28bwin\\super/modules/deposit/confirm-deposit.tpl',
      1 => 1459247361,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '193475706295a4c85d3-00090754',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="box">
	<div class="box-body">  
  <form class="form-horizontal" id="inputform_popup" name="inputform" method="post" onsubmit="submitForm_popup()">
                  <input type="hidden" name="id" id="id" value="<?php echo $_smarty_tpl->getVariable('approve')->value['id'];?>
" />
                  <input type="hidden" name="status" id="status" value="" />
                  <input type="hidden" name="iddepo" id="iddepo" value="<?php echo $_smarty_tpl->getVariable('approve')->value['id'];?>
">
                  <input type="hidden" name="username" id="username" value="<?php echo $_smarty_tpl->getVariable('approve')->value['username'];?>
">
                  <input type="hidden" name="produk" id="produk" value="<?php echo $_smarty_tpl->getVariable('approve')->value['produk'];?>
">
                  <input type="hidden" name="gameid" id="gameid" value="<?php echo $_smarty_tpl->getVariable('approve')->value['gameid'];?>
">
                  <input type="hidden" name="tanggal" id="tanggal" value="<?php echo $_smarty_tpl->getVariable('approve')->value['tanggal'];?>
 / <?php echo $_smarty_tpl->getVariable('approve')->value['waktu'];?>
">
                  <input type="hidden" name="bank" id="bank" value="<?php echo $_smarty_tpl->getVariable('approve')->value['bank'];?>
 / <?php echo $_smarty_tpl->getVariable('approve')->value['noakun'];?>
 - <?php echo $_smarty_tpl->getVariable('approve')->value['namaakun'];?>
">
                  <input type="hidden" name="bank_tujuan" id="bank_tujuan" value="<?php echo $_smarty_tpl->getVariable('approve')->value['banktujuan'];?>
 / <?php echo $_smarty_tpl->getVariable('approve')->value['rekeningtujuan'];?>
 - <?php echo $_smarty_tpl->getVariable('approve')->value['atas_nama_tujuan'];?>
">

  <div class="row">
    <div class="col-md-6">
      <div class="form-group">
        <label class="control-label col-md-4" for="">Username</label>
        <div class="col-md-8">
          <input type="text"  class="validate[required] form-control " value="<?php echo $_smarty_tpl->getVariable('approve')->value['username'];?>
" readonly="readonly"  />
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="">Game</label>
        <div class="col-md-8">
          <input type="text"  class="validate[required] form-control " value="<?php echo $_smarty_tpl->getVariable('approve')->value['produk'];?>
" readonly="readonly"  />
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="">IdGame</label>
        <div class="col-md-8">
          <input type="text"  class="validate[required] form-control " value="<?php echo $_smarty_tpl->getVariable('approve')->value['gameid'];?>
" readonly="readonly"  />
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="">Tanggal</label>
        <div class="col-md-8">
          <input type="text"  class="validate[required] form-control " value="<?php echo $_smarty_tpl->getVariable('approve')->value['tanggal'];?>
 / <?php echo $_smarty_tpl->getVariable('approve')->value['waktu'];?>
" readonly="readonly"  />
        </div>
      </div>
      
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <label class="control-label col-md-4" for="">Bank</label>
        <div class="col-md-8">
          <input type="text"  class="validate[required] form-control " value="<?php echo $_smarty_tpl->getVariable('approve')->value['bank'];?>
 / <?php echo $_smarty_tpl->getVariable('approve')->value['noakun'];?>
 - <?php echo $_smarty_tpl->getVariable('approve')->value['namaakun'];?>
" readonly="readonly"   />
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="">Bank tujuan</label>
        <div class="col-md-8">
          <input type="text"  class="validate[required] form-control " value="<?php echo $_smarty_tpl->getVariable('approve')->value['banktujuan'];?>
 / <?php echo $_smarty_tpl->getVariable('approve')->value['rekeningtujuan'];?>
 - <?php echo $_smarty_tpl->getVariable('approve')->value['atas_nama_tujuan'];?>
" readonly="readonly"  />
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-4" for="inputdepo">Jumlah</label>
        <div class="col-md-8">
          <input type="text" class="validate[required] form-control angka" name="inputdepo" id="inputdepo" value="<?php echo $_smarty_tpl->getVariable('approve')->value['jumlah'];?>
">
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
    <p class="bg-info" style="">Pesan Customer : <?php echo $_smarty_tpl->getVariable('approve')->value['pesan'];?>
</p>
    </div>
    <div class="col-xs-6" align="center">
            <button type="button" class="btn btn-primary" onclick="prosesDepo();">Proses</button>
            <button type="button" class="btn btn-danger" onclick="rejectDepo();">Reject</button>
    </div>
  </div>


    <div class="row">
      <div class="col-md-12">
        
        
        <b>Deposit terakhir</b>
        <div class="table table-responsive">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Bank</th>
              <th>Jumlah</th>
              <th>Approval</th>
            </tr>
          </thead>
          <tbody>
          <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('history_depo')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['data']->key;
?>
            <?php if ($_smarty_tpl->tpl_vars['data']->value['jumlah']=="0"){?>
              <tr title="Ditolak">
                <td><?php echo $_smarty_tpl->tpl_vars['data']->value['bank'];?>
</td>
                <td class="text-danger text-right"><?php echo number_format($_smarty_tpl->tpl_vars['data']->value['jumlah_reject']);?>
</td>
                <td><?php echo $_smarty_tpl->tpl_vars['data']->value['approvedate'];?>
 - by <?php echo $_smarty_tpl->tpl_vars['data']->value['approveby'];?>
</td>
              </tr>
            <?php }else{ ?>
              <tr title="Disetujui">
                <td><?php echo $_smarty_tpl->tpl_vars['data']->value['bank'];?>
</td>
                <td class="text-success text-right"><?php echo number_format($_smarty_tpl->tpl_vars['data']->value['jumlah']);?>
</td>
                <td><?php echo $_smarty_tpl->tpl_vars['data']->value['approvedate'];?>
 - by <?php echo $_smarty_tpl->tpl_vars['data']->value['approveby'];?>
</td>
              </tr>
            <?php }?>
          <?php }} ?>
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
	  if(callbackFromDashboard){
	  	window.fetch_depo();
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
