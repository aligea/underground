<?php /* Smarty version Smarty-3.0.8, created on 2016-02-06 16:34:52
         compiled from "E:\xampp-php5.4\htdocs\underground\armani88\super/modules/transfer/confirm-transfer.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2758756b5be3c5f4436-95191664%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ff887b309f9bd92b5d6b2da2ee1f8aba8dd52703' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\armani88\\super/modules/transfer/confirm-transfer.tpl',
      1 => 1454751220,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2758756b5be3c5f4436-95191664',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
  <form class="form-horizontal" id="inputform" name="inputform" method="post" onsubmit="submitForm_popup()">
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
                  <input type="hidden" name="username" id="username" value="<?php echo $_smarty_tpl->getVariable('approve')->value['username'];?>
">
                </div>
            </div>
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
                <label class="col-md-4">Game Asal</label>
                <div class="col-md-8">
                  <?php echo $_smarty_tpl->getVariable('approve')->value['produk'];?>

                  <input type="hidden" name="produk" id="produk" value="<?php echo $_smarty_tpl->getVariable('approve')->value['produk'];?>
">
                </div>
            </div>
            
            <div class="form-group">
                <label class="col-md-4">Id Game Asal</label>
                <div class="col-md-8">
                  <?php echo $_smarty_tpl->getVariable('approve')->value['gameid'];?>

                  <input type="hidden" name="gameid" id="gamid" value="<?php echo $_smarty_tpl->getVariable('approve')->value['gameid'];?>
">
                </div>
            </div>
            
          </div>

          <div class="col-md-6">

            <div class="form-group">
                <label class="col-md-4">Tipe Transfer</label>
                <div class="col-md-8">
                  <?php $_smarty_tpl->tpl_vars['tipe_transfer'] = new Smarty_variable('Ke game baru', null, null);?>
                    <?php if ($_smarty_tpl->getVariable('approve')->value['idgames_tranfer']!=''){?>
                      <?php $_smarty_tpl->tpl_vars['tipe_transfer'] = new Smarty_variable('Ke game yang ada', null, null);?>
                    <?php }?>
                    <?php echo $_smarty_tpl->getVariable('tipe_transfer')->value;?>

                    <input type="hidden" name="tipe_transfer" id="tipe_transfer" value="<?php echo $_smarty_tpl->getVariable('tipe_transfer')->value;?>
">
                </div>
            </div>
            
            <div class="form-group">
                <label class="col-md-4">Game Transfer</label>
                <div class="col-md-8">
                  <?php echo $_smarty_tpl->getVariable('approve')->value['produk_transfer'];?>

                  <input type="hidden" name="produk_transfer" id="produk_transfer" value="<?php echo $_smarty_tpl->getVariable('approve')->value['produk_transfer'];?>
">
                </div>
            </div>
            
            <div class="form-group">
                <label class="col-md-4">Id Game Transfer</label>
                <div class="col-md-8">
                  <?php echo $_smarty_tpl->getVariable('approve')->value['gameid_transfer'];?>

                  <input type="hidden" name="gameid_transfer" id="gamid_transfer" value="<?php echo $_smarty_tpl->getVariable('approve')->value['gameid_transfer'];?>
">
                </div>
            </div>


          </div>
        </div>

        
        <div class="form-group">
            <label class="col-md-4">Jumlah</label>
            <div class="col-md-8">
                <input type="text" class="validate[required] form-control" name="inputtransfer" id="inputtransfer" value="<?php echo $_smarty_tpl->getVariable('approve')->value['jumlah'];?>
">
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
        <div class="alert alert-warning">Pesan Customer : <?php echo $_smarty_tpl->getVariable('approve')->value['pesan'];?>
</div>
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
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/transfer/approval', 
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
