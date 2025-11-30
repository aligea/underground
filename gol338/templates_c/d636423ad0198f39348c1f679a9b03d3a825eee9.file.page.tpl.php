<?php /* Smarty version Smarty-3.0.8, created on 2016-02-02 07:09:13
         compiled from "E:\xampp-php5.4\htdocs\underground\armani88/templates/responsive/page.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1461156b05619653b34-14321392%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'd636423ad0198f39348c1f679a9b03d3a825eee9' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\armani88/templates/responsive/page.tpl',
      1 => 1454396925,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1461156b05619653b34-14321392',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>


<div class="container" id="content-wrapper">
	<div class="page-header"><h1><?php echo $_smarty_tpl->getVariable('detailpage')->value['title'];?>
</h1></div>
    <?php echo Helper::fix_content_url($_smarty_tpl->getVariable('detailpage')->value['content']);?>

    
    <?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/sharebutton.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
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

<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>