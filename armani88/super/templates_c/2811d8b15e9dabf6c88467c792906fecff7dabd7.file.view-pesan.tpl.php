<?php /* Smarty version Smarty-3.0.8, created on 2016-02-09 11:51:55
         compiled from "E:\xampp-php5.4\htdocs\underground\armani88\super/modules/pesan/view-pesan.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1966256b9706be51578-32782193%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2811d8b15e9dabf6c88467c792906fecff7dabd7' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\armani88\\super/modules/pesan/view-pesan.tpl',
      1 => 1454993512,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1966256b9706be51578-32782193',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Pesan</h3>
</div>
<form name="frmpage" id="frmpage"  method="post" action="javascript:return false;" >
<div class="row">
	<div class="col-md-12" align="right">    
	      <button type="button" class="btn btn-success" title="Add - Klik untuk tambah data ini." onclick="tambahdata()" ><i class="fa fa-plus"></i></button>
	      <button type="button" onclick="editSelectedItems()" class="btn btn-warning" title="Edit - Centang salah satu data lalu klik tombol ini." ><i class="fa fa-pencil"></i></button>
	      <button type="button" onclick="deleteSelectedItems()" class="btn btn-danger" title="Hapus - Centang salah satu data lalu klik tombol ini." ><i class="fa fa-trash-o"></i></button>
	</div>
</div>

<div class="row">
	<div class="col-md-12" align="left">
		<select name="status" class="form-control input-150" id="status">
			<option value="">--Semua Pesan--</option>
			<option value="masuk">Pesan Masuk</option>
			<option value="broadcast">Pesan Broadcast</option>
			<option value="keluar">Pesan Keluar</option>
			<option value="sudah">Sudah dibaca</option>
			<option value="belum">Belum dibaca</option>
		</select>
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
        <option value="kepada">Penerima</option>
        <option value="dari">pengirim</option>
        <option value="tanggal">Tanggal</option>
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
        <th>Pengirim</th>
        <th>Kepada</th>
        <th>Subject</th>
        <th>Status</th>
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

<div class="row">
	<div class="col-md-12" align="right">
		<p>
			<strong>Keterangan : </strong><br>
			<a class="btn btn-xs btn-danger">Pesan masuk belum dibaca</a> <br>
			<a class="btn btn-xs btn-success">Pesan masuk sudah dibaca</a> <br>
			<a class="btn btn-xs btn-info">Pesan keluar</a> <br>
			<a class="btn btn-xs btn-warning">Pesan broadcast</a> <br>
		</p>
	</div>
</div>

</form>

<script type="text/javascript">
$(document).ready(function() {
	$('#category').trigger('chosen:update');
	$('#category').change(izydata);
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

	$('#status').change(function(){
		izydata(1);
	});;

});

function izydata(id) {
	var myData = $('#frmpage').serialize();
	
	$.ajax({
		type : "POST",
		url : "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/pesan/data",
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

			// Heading -- no need heading

			// Data
			$("#tabeldata tbody").html("");
			no = 1;

			if (json.databody != null) {
				$.each(json.databody, function(m, item) {
					var action = '';
					var status = '';
					var classbutton = '';

					action += ' <a title="view" href="javascript:detailPesan('+item.id+')" class="btn btn-default btn-xs"><i class="fa fa-eye"></i></a> ';
					action += ' <a title="Hapus" href="javascript:hapusdata('+item.id+')" class="btn btn-danger btn-xs"><i class="fa fa-trash-o"></i></a> ';

					if(item.is_read == 1){
						status = 'Sudah dibaca';
						class_status = 'success';
					}else{
						status = 'Belum dibaca';
						class_status = 'danger';
					}

					if(item.dari == 'webmaster'){
						status = 'Lihat Pesan';
						class_status = 'info';
					}

					if(item.is_broadcast == 1){
						status = 'Lihat pesan';
						class_status = 'warning';
					}

					var tr1 = '<tr id="baris_'+item.id+'">';
					var field = "";
					field += '<td><input id="check-baris_'+item.id+'" class="check-baris" type="checkbox" value="'+item.id+'"></td>';
					
					field += "<td>" + item.tanggal + "</td>";
					field += "<td>" + item.dari + "</td>";
					field += "<td>" + item.kepada+ "</td>";
					field += "<td>" + item.subjek+ "</td>";
					field += '<td><a class="btn btn-xs btn-'+class_status+'" href="javascript:detailPesan('+item.id+');">'+status+'</a></td>';

					field += '<td style="text-align:right;">'+action+'</td>';
					var tr2 = "</tr>";

					$("#tabeldata tbody").append(tr1 + field + tr2);
					no++;
				});
			}

			if (json.databody == "") {
				$("#tabeldata tbody").append('<tr><td colspan="7" style="text-align:center;">No available data.</td></tr>');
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
/pesan/edit/'+items[key].value);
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
/pesan/query-delete-selected-items',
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
/pesan/query-delete',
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
/pesan/add', 'Tambah Data');
}

function editdata(id) {
	ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/pesan/edit/'+id, 'Edit Data');
}

function detailPesan(id) {
	ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/pesan/detail/'+id, 'Detail Pesan');
}

</script>