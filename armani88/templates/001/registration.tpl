{include file = "templates/$path_user/common/header.tpl"}
<div class="container">
  <div id="center"> {literal}
    <script type="text/javascript">
$(document).ready(function(){
	$("#frmregister").validationEngine({
	ajaxFormValidation: true,
	onAjaxFormComplete: ajaxValidationCallback,
	});
});

function ajaxValidationCallback(status, form, json, options){
	if (window.console) 
	console.log(status);
	if (status == true) {
	// Jika tombol submit ditekan
		var myData = $('#frmregister').serialize();
			$.ajax({
					type: "POST",
					url: "query/insertCustomer.php",
					data: myData,
					success: function(r){
						if(r=="berhasil"){
						$("#frmregister").fadeOut();
						$("#registrasiSukses").fadeIn();
						}else{
							$("#simpan").removeAttr("disabled");
							alert("Sudah Pernah Daftar sebelumnya");
						}
					}
				});
		return false;

	}
}

</script>
    {/literal}
    <div class="centercontent">
      <div class="mainheading"> {if $is_login == true}
        Daftarkan Teman Anda
        {else}	
        Pendaftaran
        {/if} </div>
      <div id="forms">
        <form action="query/ajaxValidateRegister.php" id="frmregister" name="frmregister">
          <table width="100%" cellspacing="0" class="form1" border="0">
            <tr valign="top">
              <td colspan="2" width="48%"><h4>Username</h4>
                <input type="text" name="username" id="username" class="validate[required, minSize[6]] labelinput" value="" />
                <h4>Fullname</h4>
                <input type="text" name="nama" id="nama" class="validate[required] labelinput" value="" />
                <h4>Email</h4>
                <input type="text" name="email" id="email" class="validate[required, custom[email]] labelinput" value="" />
                <h4>Phone</h4>
                <input type="text" name="no_telp" id="no_telp" class="validate[required, custom[phone]] labelinput" value="" />
                
                <h4>Game</h4>
                <select name="produk" id="produk" class="labelinput">
                  
                    	{foreach from=$dataproduk item=katproduk}
                        	
                  <optgroup label="{$katproduk.nama_kategori}">
                            {foreach $katproduk.produk item=produk}
                            	
                  <option value="{$produk.kode}">{$produk.nama}</option>
                  
                            {/foreach}
                            </optgroup>
                  
                        {/foreach}
          
          
          
          
                </select>
                <h4>Bank</h4>
                <select name="bank" id="bank" class="labelinput">
                  <option value="bca">BCA</option>
                  <option value="mandiri">Mandiri</option>
                  <option value="bni">BNI</option>
                  <option value="danamon" style="display:none;">Danamon</option>
                  <option value="bri">BRI</option>
                </select>
              </td>
              <td colspan="2" style="padding-left:20px;"><h4>Password</h4>
                <input type="password" name="password" id="password" class="validate[required, minSize[6]] labelinput" />
                <h4>Re-type Password</h4>
                <input type="password" name="password2" id="password2" class="validate[required, equals[password]] labelinput"  />
                <h4>Account Name</h4>
                <input type="text" name="nama_rekening" id="nama_rekening" class="validate[required] labelinput" value="" />
                <h4>Account No.</h4>
                <input type="text" name="no_rekening" id="no_rekening" class="validate[required] labelinput" value="" />
                {if $is_login == true}
                <input type="hidden" id="referal" name="referal" value="{$loginclient.username}" />
                {else}
                <h4>Referensi</h4>
                <select name="referal" id="referal" class="validate[required] labelinput" >
                  <option value="">--Pilih Referansi--</option>
                  <option value="Google">Google</option>
                  <option value="Forum">Forum</option>
                  <option value="Teman">Teman</option>
                  <option value="Email">Email</option>
                  <option value="Lainnya">Lainnya</option>
                </select>
                {/if}
                <table cellpadding="0" cellspacing="0" border="0">
                  <tr>
                    <td><p><br />
                        <a href="#" onclick="document.getElementById('cgambar').src = 'securimage_show.php?sid=' + Math.random(); this.blur(); return false">Refresh</a> <a href="#" onclick="document.getElementById('cgambar').src = 'securimage_show.php?sid=' + Math.random(); this.blur(); return false"><img class="mtop20" id="cgambar" src="securimage_show.php?sid={md5(uniqid(time()))}" align="absmiddle" /></a> <br />
                      </p></td>
                    <td><span style="font-size:14px;">&nbsp; &nbsp; *) Type the text</span> <br />
                      <input class="validate[required] txtinput" type="text" name="txtcaptcha" id="txtcaptcha" value="" style="height:35px; width:100px; text-transform:uppercase; margin-left:10px; font-size:24px; letter-spacing:1px;" />
                    </td>
                  </tr>
                </table>
                <p style="margin-top:15px;">
                  <input type="submit" name="simpan" id="simpan" value="" class="register-button" />
                </p>
                <div class="clear"></div></td>
            </tr>
          </table>
        </form>
        <fieldset id="registrasiSukses" style="display:none">
        <h3>{$pesan_sukses.title}</h3>
        {$pesan_sukses.content}
        </fieldset>
      </div>
      <div class="clear"></div>
      <div class="clear"></div>
    </div>
  </div>
</div>
{include file = "templates/$path_user/common/footer.tpl"}