{include file = "templates/$path_user/common/header.tpl"}



 	

<section class="container-fluid" id="content-wrapper">
  <div class="page-header">
    <h1>GAMES</h1>
  </div>
  
  <div class="row">
	{foreach from=$dataproduk item=katproduk}
    	{foreach from=$katproduk.produk item=produk}
        	{if preg_match("~^(?:f|ht)tps?://~i", $produk.linkpage)}
				<div class="col-md-3 col-sm-6 text-center imgproduk">
                	<a class="hvr-float-shadow" title="{strtoupper($katproduk.nama_kategori)} - {strtoupper($produk.nama)}" href="{$produk.linkpage}" target="_blank">
                    	<img class="img-responsive img-rounded" src="{$produk.logo}" />
                    </a>
                    <h4>{strtoupper($produk.nama)}</h4>
                </div>
            {else}
				<div class="col-md-3 col-sm-6 text-center imgproduk">
                	<a class="hvr-float-shadow" title="{strtoupper($katproduk.nama_kategori)} - {strtoupper($produk.nama)}" href="{$baseurl}/page/{$produk.linkpage}.html">
                    	<img class="img-responsive img-rounded" src="{$produk.logo}" />
                    </a>
                    <h4>{strtoupper($produk.nama)}</h4>
                </div>            
            {/if}  
        {/foreach}
     {/foreach}
  
  
  </div>  
    
    
</section>

{include file = "templates/$path_user/common/footer.tpl"}