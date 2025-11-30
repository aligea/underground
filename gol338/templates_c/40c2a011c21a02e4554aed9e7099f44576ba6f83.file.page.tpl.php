<?php /* Smarty version Smarty-3.0.8, created on 2016-02-23 12:40:00
         compiled from "E:\xampp-php5.4\htdocs\underground\gol338/templates/responsive/page.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1818656cbf0b090b4c1-92506207%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '40c2a011c21a02e4554aed9e7099f44576ba6f83' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\gol338/templates/responsive/page.tpl',
      1 => 1456205993,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1818656cbf0b090b4c1-92506207',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>


<div class="container-fluid" id="content-wrapper">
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