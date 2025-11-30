<div class="page-header">
  <h3>Edit Periode Keluaran Angka</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/periode/validate">
<input type="hidden" id="id" name="id" value="{$data.id}"  />
  <div class="nav-tabs-custom">  
    <ul class="nav nav-tabs" id="myTab">
      <li class="active"><a href="#tab-utama">Umum</a></li>
      <li><a href="#tab-lainnya">Lainnya</a></li>
    </ul>
    
    <div class="tab-content">
      <div class="tab-pane active" id="tab-utama">
        <div class="row">
          <div class="col-md-6">
    <div class="form-group">
      <label class="control-label col-md-4" for="id_pasaran">Pasaran</label>
      <div class="col-md-8">
      	<select id="id_pasaran" name="id_pasaran" class="validate[required] form-control" >
        	<option value="">--Pilih Pasaran--</option>
          {foreach from=$datapasaran item=pasaran}    
            <option value="{$pasaran.id}" {if $pasaran.id == $data.id_pasaran} selected="selected" {/if}>{$pasaran.kodepasaran} - {$pasaran.nama}</option>
          {/foreach}  
        </select>
      </div>
    </div>
    
    <div class="form-group">
      <label class="control-label col-md-4" for="periode">Periode</label>
      <div class="col-md-8">
      <input type="text" id="periode" name="periode" class="validate[required] form-control"  value="{$data.periode}" />
      </div>
    </div>

      <div class="form-group">
        <label class="col-md-4 control-label" for="tanggal">Tanggal</label>
        <div class="col-md-8 ">
          <input type="text" class="form-control validate[] datepicker" name="tanggal" id="tanggal" placeholder="Format : dd-mm-yyyy" value="{date('d-m-Y', strtotime($data.tanggal))}"  />
          <a class="btn btn-small" onclick="$('#tanggal').focus();"><i class="splashy-calendar_day"></i></a>
        </div>
      </div>
          
          
          </div>
          <div class="col-md-6">
    <div class="form-group">
      <label class="control-label col-md-4" for="nomor">Nomor 1</label>
      <div class="col-md-8">
      <input type="text" id="nomor" name="nomor" class="validate[required] form-control"  value="{$data.nomor}" />
      </div>
    </div>
    <div class="form-group">
      <label class="control-label col-md-4" for="nomor2">Nomor 2</label>
      <div class="col-md-8">
      <input type="text" id="nomor2" name="nomor2" class="validate[required] form-control"  value="{$data.nomor2}" />
      </div>
    </div>
    <div class="form-group">
      <label class="control-label col-md-4" for="nomor3">Nomor 3</label>
      <div class="col-md-8">
      <input type="text" id="nomor3" name="nomor3" class="validate[required] form-control"  value="{$data.nomor3}" />
      </div>
    </div>

          </div>
        </div>
      </div>
      
      <div class="tab-pane" id="tab-lainnya">
        <div class="row">
          <div class="col-md-6">
          
    <div class="form-group">
      <label class="control-label col-md-4" for="">Special A</label>
      <div class="col-md-8">
        <div class="row">
        	<div class="col-sm-4"><input type="text" id="s1a" name="s1a" class="validate[required] form-control col-sm-4" value="{$data.s1a}" title="Special A 1" placeholder="S1A" /></div>
            <div class="col-sm-4"><input type="text" id="s2a" name="s2a" class="validate[required] form-control col-sm-4" value="{$data.s2a}" title="Special A 2" placeholder="S2A"  /></div>
            <div class="col-sm-4"><input type="text" id="s3a" name="s3a" class="validate[required] form-control col-sm-4" value="{$data.s3a}"  title="Special A 3" placeholder="S3A"  /></div>
            <div class="col-sm-4"><input type="text" id="s4a" name="s4a" class="validate[required] form-control col-sm-4" value="{$data.s4a}" placeholder="S4A"  /></div>
            <div class="col-sm-4"><input type="text" id="s5a" name="s5a" class="validate[required] form-control col-sm-4" value="{$data.s5a}" placeholder="S5A"  /></div>
        </div>
      </div>
    </div>
          
    <div class="form-group">
      <label class="control-label col-md-4" for="">Special B</label>
      <div class="col-md-8">
        <div class="row">
        	<div class="col-sm-4"><input type="text" id="s1b" name="s1b" class="validate[required] form-control col-sm-4" value="{$data.s1b}" title="Special B 1" placeholder="S1B" /></div>
            <div class="col-sm-4"><input type="text" id="s2b" name="s2b" class="validate[required] form-control col-sm-4" value="{$data.s2b}" title="Special B 2" placeholder="S2B"  /></div>
            <div class="col-sm-4"><input type="text" id="s3b" name="s3b" class="validate[required] form-control col-sm-4" value="{$data.s3b}"  title="Special B 3" placeholder="S3B"  /></div>
            <div class="col-sm-4"><input type="text" id="s4b" name="s4b" class="validate[required] form-control col-sm-4" value="{$data.s4b}" placeholder="S4B"  /></div>
            <div class="col-sm-4"><input type="text" id="s5b" name="s5b" class="validate[required] form-control col-sm-4" value="{$data.s5b}" placeholder="S5B"  /></div>
        </div>
      </div>
    </div>
          </div>
          <div class="col-md-6">

    <div class="form-group">
      <label class="control-label col-md-4" for="">Consolation A</label>
      <div class="col-md-8">
        <div class="row">
        	<div class="col-sm-4"><input type="text" id="c1a" name="c1a" class="validate[required] form-control col-sm-4" value="{$data.c1a}" title="Consolation A 1" placeholder="C1A" /></div>
            <div class="col-sm-4"><input type="text" id="c2a" name="c2a" class="validate[required] form-control col-sm-4" value="{$data.c2a}" title="Consolation A 2" placeholder="C2A" /></div>
            <div class="col-sm-4"><input type="text" id="c3a" name="c3a" class="validate[required] form-control col-sm-4" value="{$data.c3a}" title="Consolation A 3" placeholder="C3A" /></div>
            <div class="col-sm-4"><input type="text" id="c4a" name="c4a" class="validate[required] form-control col-sm-4" value="{$data.c4a}" title="Consolation A 4" placeholder="C4A" /></div>
            <div class="col-sm-4"><input type="text" id="c5a" name="c5a" class="validate[required] form-control col-sm-4" value="{$data.c5a}" title="Consolation A 5" placeholder="C5A" /></div>
        </div>
      </div>
    </div>
          
    <div class="form-group">
      <label class="control-label col-md-4" for="">Consolation B</label>
      <div class="col-md-8">
        <div class="row">
        	<div class="col-sm-4"><input type="text" id="c1b" name="c1b" class="validate[required] form-control col-sm-4" value="{$data.c1b}" title="Consolation B 1" placeholder="C1B" /></div>
            <div class="col-sm-4"><input type="text" id="c2b" name="c2b" class="validate[required] form-control col-sm-4" value="{$data.c2b}" title="Consolation B 2" placeholder="C2B" /></div>
            <div class="col-sm-4"><input type="text" id="c3b" name="c3b" class="validate[required] form-control col-sm-4" value="{$data.c3b}" title="Consolation B 3" placeholder="C3B" /></div>
            <div class="col-sm-4"><input type="text" id="c4b" name="c4b" class="validate[required] form-control col-sm-4" value="{$data.c4b}" title="Consolation B 4" placeholder="C4B" /></div>
            <div class="col-sm-4"><input type="text" id="c5b" name="c5b" class="validate[required] form-control col-sm-4" value="{$data.c5b}" title="Consolation B 5" placeholder="C5B" /></div>
        </div>
      </div>
    </div>

          </div>
        </div>
      </div>

    </div>
  </div>  

   <div class="box-footer">
    <div class="form-group">
      <div class="controls" align="right">
        <button class="btn btn-primary" type="submit">Simpan</button>
        <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/periode', 'Data Periode')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>        
   </div>


</form>

<style>
.tab-content{
overflow:hidden;
}
.nav-tabs{
border:1px thin #000;;
}
</style>
<script>
  $('#myTab a').click(function(e) {
	e.preventDefault();
	$(this).tab('show');
  });
</script>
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
      submitForm(form);
    }
  }
  });

});



function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '{$baseurl}/periode/query-update', 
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
      toastr["success"]("Berhasil disimpan.");
      //$(formElm)[0].reset();
    }else{
      toastr["error"](response);
    }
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
</script>