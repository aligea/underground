<div class="page-header">
<h1>Laporan Withdraw</h1>
</div>

<form class="form-inline" id="frmlaporan" name="frmlaporan" method="post" action="javascript:return;">
<div class="row">
	<div class="col-md-12">
        <select name="produk" id="produk" class="form-control">
        	<option value="">--Semua Games--</option>
        	{foreach from=$dataproduk item=produk}
        		<option value="{$produk.produk}">{$produk.produk}</option>
        	{/foreach}
        </select>

        <select name="approveby" id="approveby" class="form-control">
        	<option value="">--Semua Approver--</option>
        	{foreach from=$dataapproveby item=approveby}
        		<option value="{$approveby.approveby}">{$approveby.approveby}</option>
        	{/foreach}
        </select>
	</div>
</div>
<div class="row">
	<div class="col-md-12">
		<div class="input-group">
			<input type="text" placeholder="Tgl.Mulai (dd-mm-yyyy)" title="Tanggal mulai" id="tglmulai" name="tglmulai" class="form-control datepicker " value="01-{date('m-Y')}" />
			<span class="input-group-btn">
				<button type="button" class="btn btn-default btn-flat" onclick="$('#tglmulai').focus();"><i class="fa fa-calendar"></i></button>
			</span>
		</div>
		<div class="input-group">
			<input type="text" placeholder="Tgl.Akhir (dd-mm-yyyy)" title="Tanggal akhir" id="tglakhir" name="tglakhir" class="form-control datepicker " value="{date('t-m-Y')}"  />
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
	  url : '{$baseurl}/lapwithdraw/view-data',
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
	var pageURL = '{$baseurl}/lapwithdraw/print?'+$('#frmlaporan').serialize();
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
    window.location = "{$baseurl}/lapwithdraw/export?" + $('#frmlaporan').serialize() + "&namafile=" + namafile;
  }
}

</script>