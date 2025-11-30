<?php /* Smarty version Smarty-3.0.8, created on 2016-02-03 17:30:37
         compiled from "E:\xampp-php5.4\htdocs\underground\armani88\super/modules/lapwithdraw/view-lapwithdraw.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1111956b1d6cd9a1c56-66286805%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '8bb124c188d4b04d98a4763c18b748af412ca3a9' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\armani88\\super/modules/lapwithdraw/view-lapwithdraw.tpl',
      1 => 1454494505,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1111956b1d6cd9a1c56-66286805',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
<h1>Laporan Withdraw</h1>
</div>

<form class="form-inline" id="frmlaporan" name="frmlaporan" method="post" action="javascript:return;">
<div class="row">
	<div class="col-md-12">
        <select name="produk" id="produk" class="form-control">
        	<option value="">--Semua Games--</option>
        	<?php  $_smarty_tpl->tpl_vars['produk'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('dataproduk')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['produk']->key => $_smarty_tpl->tpl_vars['produk']->value){
?>
        		<option value="<?php echo $_smarty_tpl->tpl_vars['produk']->value['produk'];?>
"><?php echo $_smarty_tpl->tpl_vars['produk']->value['produk'];?>
</option>
        	<?php }} ?>
        </select>

        <select name="approveby" id="approveby" class="form-control">
        	<option value="">--Semua Approver--</option>
        	<?php  $_smarty_tpl->tpl_vars['approveby'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('dataapproveby')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['approveby']->key => $_smarty_tpl->tpl_vars['approveby']->value){
?>
        		<option value="<?php echo $_smarty_tpl->tpl_vars['approveby']->value['approveby'];?>
"><?php echo $_smarty_tpl->tpl_vars['approveby']->value['approveby'];?>
</option>
        	<?php }} ?>
        </select>
	</div>
</div>
<div class="row">
	<div class="col-md-12">
		<div class="input-group">
			<input type="text" placeholder="Tgl.Mulai (dd-mm-yyyy)" title="Tanggal mulai" id="tglmulai" name="tglmulai" class="form-control datepicker " value="01-<?php echo date('m-Y');?>
" />
			<span class="input-group-btn">
				<button type="button" class="btn btn-default btn-flat" onclick="$('#tglmulai').focus();"><i class="fa fa-calendar"></i></button>
			</span>
		</div>
		<div class="input-group">
			<input type="text" placeholder="Tgl.Akhir (dd-mm-yyyy)" title="Tanggal akhir" id="tglakhir" name="tglakhir" class="form-control datepicker " value="<?php echo date('t-m-Y');?>
"  />
			<span class="input-group-btn">
				<button type="button" class="btn btn-default btn-flat" onclick="$('#tglakhir').focus();"><i class="fa fa-calendar"></i></button>
			</span>
		</div>

		<select name="bank" id="bank" class="form-control">
	        <option value="">--Semua Bank--</option>
	        <option value="bca">BCA</option>
	        <option value="mandiri">MANDIRI</option>
	        <option value="bri">BRI</option>
	        <option value="bni">BNI</option>
	        <option value="danamon">DANAMON</option>
        </select>

		<button type="button" class="btn" title="Search" onclick="fetchLaporan();"><i class="fa fa-search"></i> Lihat</button>
		<button type="button" class="btn" title="Print" onclick="printLaporan();"><i class="fa fa-print"></i> Print</button>
		<button type="button" class="btn" title="Export" onclick="exportdata();"><i class="fa fa-download"></i> Export xls</button>
	</div>
</div>

</form>
<div class="table-responsive" id="viewdata"></div>

<script>

function fetchLaporan(){
var res = $('#tglmulai').val().split('-');
var tgl = parseInt(res[0]);
/*if(tgl != 1){
  alert('Tanggal mulai harus diisi dengan awal bulan');
  return false;
}*/
	$.ajax({
	  type : 'POST',
	  url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/lapwithdraw/view-data',
	  data : $('#frmlaporan').serialize(),
	  beforeSend : function(){
	    $('#loader').show();
	  },
	  complete : function(){
	    $('#loader').hide();
	  },
	  error : function(response){
	    //toastr["error"](response.statusText);
	  },
	  success: function(response){
	    $('#viewdata').html(response);
	  }	
	});
}

function printLaporan() {
	var pageURL = '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/lapwithdraw/print?'+$('#frmlaporan').serialize();
	var title = 'Cetak Order';
	var w = 841;
	var h = 1189;
	var left = (screen.width / 2) - (w / 2);
	var top = (screen.height / 2) - (h / 2);
	var popupWindow = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + top + ', left=' + left);
	popupWindow.addEventListener('load', this.print);
	popupWindow.focus();
}

function exportdata(){
  var namafile = prompt('Masukkan nama file : ');
  if(namafile != null){
    window.location = "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/lapwithdraw/export?" + $('#frmlaporan').serialize() + "&namafile=" + namafile;
  }
}

</script>