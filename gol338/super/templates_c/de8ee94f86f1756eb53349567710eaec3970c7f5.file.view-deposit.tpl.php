<?php /* Smarty version Smarty-3.0.8, created on 2016-02-06 17:10:49
         compiled from "E:\xampp-php5.4\htdocs\underground\armani88\super/modules/deposit/view-deposit.tpl" */ ?>
<?php /*%%SmartyHeaderCode:326256b5c6a9902817-13123849%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'de8ee94f86f1756eb53349567710eaec3970c7f5' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\armani88\\super/modules/deposit/view-deposit.tpl',
      1 => 1454752593,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '326256b5c6a9902817-13123849',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Data Deposit</h3>
</div>
<form name="frmpage" id="frmpage"  method="post" action="javascript:return false;" >

<div class="row">
	<div class="col-md-8">
		<div class="row">
			<div class="col-md-4" align="left">
		    	<select name="pilih_status" id="pilih_status" class="form-control">
		        	<option value="">--Pilih status transaksi--</option>
		            <option value="pending">Belum disetujui</option>
		            <option value="approve">Disetujui</option>
		            <option value="reject">Dibatalkan</option>
		        </select>
		    </div>
		    <div class="col-md-4" align="left">
		    	<select name="pilih_kategori" id="pilih_kategori" class="form-control">
		        	<option value="">--Pilih Kategori--</option>
		            <?php  $_smarty_tpl->tpl_vars['katproduk'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datakatproduk')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['katproduk']->key => $_smarty_tpl->tpl_vars['katproduk']->value){
?>
		                <option value="<?php echo $_smarty_tpl->tpl_vars['katproduk']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['katproduk']->value['nama_kategori'];?>
</option>
		            <?php }} ?>
		        </select>
		    </div>
		    <div class="col-md-4" align="left">
		    	<select name="pilih_game" id="pilih_game" class="form-control">
		        	<option value="">--Pilih Game--</option>
		        </select>
			</div>
		</div>
	</div>
	<div class="col-md-4" align="right">   
		<a class="btn btn-default" title="Export to Excel" href="javascript:exportdata();">
    		<i class="splashy-document_a4_download"></i> Export this to xls
    	</a>  
	      <!-- <button type="button" class="btn btn-success" title="Add - Klik untuk tambah data ini." onclick="tambahdata()" ><i class="fa fa-plus"></i></button> -->
	    <button type="button" onclick="editSelectedItems()" class="btn btn-warning" title="Edit - Centang salah satu data lalu klik tombol ini." ><i class="fa fa-pencil"></i></button>
	    <button type="button" onclick="deleteSelectedItems()" class="btn btn-danger" title="Hapus - Centang salah satu data lalu klik tombol ini." ><i class="fa fa-trash-o"></i></button>
	</div>
</div>



<div class="row">
	<div class="col-md-6">
	  <select name="jumlahbaris" id="jumlahbaris" class="form-control input-100">
	    <option value="25" selected="selected">25</option>
	    <option value="50">50</option>
	    <option value="150">150</option>
	  </select>
	</div>
	<div class="col-md-6">
	  <div class="row">
	    <div class="col-md-4">
		  <select name="pilihfilter" class="form-control" id="pilihfilter">
		    <option value="" selected="selected">--Pilih Filter--</option>
	        <option value="username">Username</option>
	        <option value="bank">Bank</option>
	        <option value="nama_rekening">Nama Rekening</option>
	        <option value="no_rekening">No.Akun</option> 
	        <option value="tanggal">tanggal</option>
	        <option value="jumlah >">jumlah > </option>
	        <option value="jumlah <">jumlah < </option>
		  </select>
	    </div>
	    <div class="col-md-8">
	  <div class="input-group">
	  <input name="cari" type="text" id="cari" class="form-control" placeholder="Pilih lalu ketik disini...">
	  <span class="input-group-btn">
	  	<button type="submit" class="btn btn-default" title="Search" onclick="izydata(1);return false"><i class="fa fa-search"></i></button>
	    <button type="button" class="btn btn-info" title="Refresh" onclick="$('#pilihfilter').val('');$('#cari').val('');izydata(1);return false;" ><i class="fa fa-refresh"></i></button>
	  </span>
	  </div>
	    </div>
	  </div>
	</div>
</div>

<div class="table-responsive">
<table class="table table-striped table-bordered tabelview table-hover table-condensed" id="tabeldata">
  <thead id="head1">
    <tr>
	    <th width="1"><input id="checkall-baris" type="checkbox" onchange="$('.check-baris').prop('checked', $(this).prop('checked'));"></th>
	    <th>Tanggal</th>
        <th>Username</th>
        <th>Games</th>
        <th>idGames</th>
        <th>Bank/Rekening</th>
        <th>Bank Tujuan</th>
        <th>Keterangan</th>
        <th>Jumlah</th>
        <th>Approved By</th>
        <th>status</th>
      <th style="width:100px;" >Action</th>
    </tr>
  </thead>
  <tbody id="barisnomor1">
  </tbody>
</table>
</div>
<div class="row">
	<div class="col-md-6"><div class="form-control">Total : <span id="jumlahdata">0</span> records</div></div>
	<div class="col-md-6" align="right">
	  <button class="btn btn-gebo" name="butfirst" id="butfirst">First</button>
	  <button name="butprev" id="butprev" class="btn btn-gebo">Previous</button>
	  Page
	  <input type="text" name="halaman" id="halaman" class="input-100 form-control" value="1" />
	  / <span class="jumlahhalaman">1</span>
	  <button class="btn btn-gebo" name="butnext" id="butnext">Next</button>
	  <button name="butlast" id="butlast" class="btn btn-gebo">Last</button>
	</div>
</div>

</form>

<div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content box">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Konfirm</h4>
      </div>
      <div class="modal-body">

      </div>    
      <div class="overlay" id="loader-modal" style="display:none;"><i class="fa fa-refresh fa-spin"></i></div>
    </div>
  </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
	$('#pilih_status').change(izydata);
	$('#pilih_kategori').change(izydata);
	$('#pilih_game').change(izydata);
	izydata(0);
	$("#butnext").click(function() {
		jumlahhalaman = parseInt($(".jumlahhalaman").text());
		tambahhalaman = parseInt($("#halaman").val()) + 1;
		$("#halaman").val(tambahhalaman);

		if (jumlahhalaman == tambahhalaman) {
			$("#butnext").attr("disabled", "disabled");
			$("#butlast").attr("disabled", "disabled");
			$("#butprev").removeAttr("disabled", "disabled");
			$("#butfirst").removeAttr("disabled", "disabled");
		} else {
			$("#butprev").removeAttr("disabled", "disabled");
			$("#butfirst").removeAttr("disabled", "disabled");
		}
		izydata(1);
		return false;
	});

	$("#butprev").click(function() {
		jumlahhalaman = parseInt($(".jumlahhalaman").text());
		kuranghalaman = parseInt($("#halaman").val()) - 1;
		$("#halaman").val(kuranghalaman);

		if (kuranghalaman == 1) {
			$("#butprev").attr("disabled", "disabled");
			$("#butfirst").attr("disabled", "disabled");
			$("#butnext").removeAttr("disabled", "disabled");
			$("#butlast").removeAttr("disabled", "disabled");
		} else {
			$("#butnext").removeAttr("disabled", "disabled");
			$("#butlast").removeAttr("disabled", "disabled");
		}
		izydata(1);
		return false;
	});

	$("#butfirst").click(function() {
		$("#halaman").val("1");
		$("#butfirst").attr("disabled", "disabled");
		$("#butprev").attr("disabled", "disabled");
		$("#butnext").removeAttr("disabled", "disabled");
		$("#butlast").removeAttr("disabled", "disabled");
		izydata(1);
		return false;
	});

	$("#butlast").click(function() {
		jumlahhalaman = parseInt($(".jumlahhalaman").text());
		$("#halaman").val(jumlahhalaman);
		$("#butnext").attr("disabled", "disabled");
		$("#butlast").attr("disabled", "disabled");
		$("#butfirst").removeAttr("disabled", "disabled");
		$("#butprev").removeAttr("disabled", "disabled");
		izydata(1);
		return false;
	});

	$("#jumlahbaris").change(function() {
		no = $("#jumlahbaris").val();
		izydata(0);
		return false;
	});

});

function izydata(id) {
	var myData = $('#frmpage').serialize();
	
	$.ajax({
		type : "POST",
		url : "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/deposit/data",
		data : myData,
		datatype : "json",
		beforeSend : function(){
		  $("#loader").fadeIn("fast");
		},
		complete : function(){
		  $("#loader").fadeOut("fast");
		},
		success : function(r) {	
			

			var json = jQuery.parseJSON(r);
			var choosegame = jQuery.parseJSON(r).choosegame;

			$("#pilih_game").html("");
			$("#pilih_game").append('<option value="">--Pilih Game--</option>');

			if (json.datagame != null) {
				$.each(json.datagame, function(m, item) {		
				var selected_game = '';
				if (item.id == choosegame ) {
					selected_game = 'selected="selected"';
				};
					$("#pilih_game").append('<option '+selected_game+' value="'+item.id+'">'+item.nama+'</option>'); 

				});
			}
			// Data
			$("#tabeldata tbody").html("");
			no = 1;

			if (json.databody != null) {
				$.each(json.databody, function(m, item) {

					var modul2  = "confirm_approve("+item.id+"); return false";
					var modul  = "confirm_modal("+item.id+"); return false";
					var action = '';
					action += ' <a title="Edit" href="javascript:editdata('+item.id+')" class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i></a> ';
					action += ' <a title="Hapus" href="javascript:hapusdata('+item.id+')" class="btn btn-danger btn-xs"><i class="fa fa-trash-o"></i></a> ';

					var tr1 = '<tr id="baris_'+item.id+'">';
					var field = "";
					field += '<td><input id="check-baris_'+item.id+'" class="check-baris" type="checkbox" value="'+item.id+'"></td>';
					
					field += '<td>'+item.tanggal+'</td>';
					field += '<td>'+item.username+'</td>';
					field += '<td>'+item.produk+'</td>';
					field += '<td>'+item.gameid+'</td>';
					field += '<td>'+item.bank+' / '+item.no_rekening+'</td>';
					field += '<td>'+item.banktujuan+' / '+item.rekeningtujuan+'</td>';
					field += '<td>' + item.pesan + '</td>';
					field += '<td style="text-align:right;">'+numeral(item.jumlah).format('0,0')+'</td>';
					field += '<td>' + item.approveby + '</td>';
					
					if(item.status == 1){
						if(item.jenis_status == 'approve'){
							field += '<td><span class="btn btn-xs btn-success">Approved</span></td>';
						}else{
							field += '<td><span class="btn btn-xs btn-danger">Rejected</span></td>';
						}
						
					}else{
						field += "<td  class='tdstatus"+item.id+"'><button onclick='"+modul+"' title='Approval' class='btn btn-default'><i class='fa fa-check'></i></button></td>";
					}

					field += '<td style="text-align:right;">'+action+'</td>';
					var tr2 = "</tr>";

					$("#tabeldata tbody").append(tr1 + field + tr2);
					no++;
				});
			}

			if (json.databody == "") {
				$("#tabeldata tbody").append('<tr><td colspan="12" style="text-align:center;">No available data.</td></tr>');
			}

			// Pagination
			$(".jumlahhalaman").html(json.datasetting.jumlahhalaman);
			$("#jumlahdata").html(json.datasetting.jumlahdata);
			if (parseInt(json.datasetting.jumlahhalaman) <= 1 || parseInt(json.datasetting.jumlahhalaman) == parseInt($("#halaman").val())) {
				$("#butnext").attr("disabled", "disabled");
				$("#butlast").attr("disabled", "disabled");
			} else {
				$("#butnext").removeAttr("disabled");
				$("#butlast").removeAttr("disabled");
			}
			if (parseInt($("#halaman").val()) == 1) {
				$("#butprev").attr("disabled", "disabled");
				$("#butfirst").attr("disabled", "disabled");
			} else {
				$("#butprev").removeAttr("disabled");
				$("#butfirst").removeAttr("disabled");
			}
		}
	});
}

function editSelectedItems(){
	var items = $('.check-baris:checked');
	if(items.length == 0){
	  alert("Pilih/centang salah satu data pada checkbox terlebih dahulu.");
	  return;
	}
	var konfirm = confirm('Edit di tab baru ?');	
	$.each(items, function(key, value){
	  if(!konfirm){
	    editdata(items[key].value);
	  }
	  window.open('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/deposit/edit/'+items[key].value);
	});
}
function deleteSelectedItems(){
	var items = $('.check-baris:checked');
	if(items.length == 0){
	  alert("Pilih/centang salah satu data pada checkbox terlebih dahulu.");
	  return;
	}
	var konfirm = confirm('Yakin hapus data yg dicentang?');
	if(!konfirm){
	  return;
	}
	
	var itemToDelete = [];
	$.each(items, function(key, value){
	  itemToDelete.push(items[key].value);
	});

	$.ajax({
	  type : 'POST',
	  url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/deposit/query-delete-selected-items',
	  data : {
	    'dataid' : itemToDelete
	  },
	  beforeSend : function(){
	    $('#loader').show();
	  },
	  complete : function(){
	    $('#loader').hide();
	  },
	  error : function(response){
	    toastr["error"](response.statusText);
	  },
	  success: function(response){
	    var result = $.trim(response);
		if(response == 'berhasil'){
		  toastr["success"]("Berhasil di hapus.");
		  
		  $.each(itemToDelete, function(k,v){
		  	$('#baris_'+v).slideUp();
		  });
		  izydata(1);
		}else{
		  toastr["error"](response);
		}
	  }
	});	
}
function hapusdata(id) {
	var konfirm = confirm('Yakin hapus data ini?');
	if(!konfirm) return;
	$.ajax({
	  type : 'POST',
	  url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/deposit/query-delete',
	  data : {
	    'id' : id
	  },
	  beforeSend : function(){
	    $('#loader').show();
	  },
	  complete : function(){
	    $('#loader').hide();
	  },
	  error : function(response){
	    toastr["error"](response.statusText);
	  },
	  success: function(response){
	    var result = $.trim(response);
		if(response == 'berhasil'){
		  toastr["success"]("Berhasil di hapus.");
		  $('#baris_'+id).slideUp();
		  izydata(1);
		}else{
		  toastr["error"](response);
		}
	  }
	});
}

function tambahdata() {
	ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/deposit/add', 'Add Deposit');
}

function editdata(id) {
	ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/deposit/edit/'+id, 'Edit Deposit');
}



function confirm_approve(id) {
  	var pageURL = '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/deposit/confirm/'+id;
  	var title = '';  
	var w = 841;
	var h = 1189;
	var left = (screen.width / 2) - (w / 2);
	var top = (screen.height / 2) - (h / 2);

	browsewindow = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + top + ', left=' + left);
	browsewindow.approve = function(username,status){
	    toastr["success"]("berhasil "+status+" untuk deposito user "+username );
	    if (status == "approve") {
	    	$('.tdstatus'+id).html('<td><span class="btn btn-xs btn-success">Approved</span></td>');
	    }else{
	    	$('.tdstatus'+id).html('<td><span class="btn btn-xs btn-danger">Rejected</span></td>');
	    };
	    browsewindow.close();
	    izydata(0);
	};
	browsewindow.focus();
}

function exportdata(){
  var namafile = prompt('Masukkan nama file : ');
  if(namafile != null){
    window.location = "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/deposit/export?" + $('#frmpage').serialize() + "&namafile=" + namafile;
  }
}

function confirm_modal(id){
	$("#modal").modal("show");
	$(".modal-title").text("Konfirmasi Deposit");
	$('.modal-body').load("<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/deposit/confirm/" + id);
}

</script>