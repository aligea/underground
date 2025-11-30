{include file = "templates/{$path_user}/common/header.tpl"}


<div class="container-fluid" id="content-wrapper">
	<div class="page-header"><h1>{$detailpage.title}</h1></div>
    {Helper::fix_content_url($detailpage.content)}
    
    {include file = "templates/{$path_user}/common/sharebutton.tpl"}
<script>
$(document).ready(function(){
	$('#content-wrapper img').each(function(){
		var src = $(this).attr('src');
		var baseurl = decodeURIComponent(getCookie('baseurlroot'));
		$(this).attr('src', baseurl+'/img?file='+src);

	});
});
</script>
</div>

{include file = "templates/{$path_user}/common/footer.tpl"}