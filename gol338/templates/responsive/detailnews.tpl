{include file = "templates/{$path_user}/common/header.tpl"}


<div class="container-fluid" id="content-wrapper">
    <ol class="breadcrumb">
      <li><a href="{$baseurl}/">Home</a></li>
      <li><a href="{$baseurl}/content/news">Berita</a></li>
      <li class="active">{$content.name}</li>
    </ol>

	<div class="" align="center">
    {$fakefile_url = Helper::create_fake_filename($content.images)}
    <img src="{$baseurl}/img/{$fakefile_url}" class="img-thumbnail" alt="{$content.name}" />
    </div>
    
	<div class="page-header"><h1>{$content.name}</h1>
    	<div class="tanggal">
        {Helper::namahari_indo($content.tanggal)}, 
        {date('d', strtotime($content.tanggal))}
        {Helper::namabulan_indo($content.tanggal)}
        {date('Y', strtotime($content.tanggal))}
        </div>
    </div>
    {Helper::fix_content_url($content.description)}
    {include file = "templates/{$path_user}/common/sharebutton.tpl"}
</div>

{include file = "templates/{$path_user}/common/footer.tpl"}