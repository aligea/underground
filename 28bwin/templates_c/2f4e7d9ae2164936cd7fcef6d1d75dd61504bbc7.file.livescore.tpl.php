<?php /* Smarty version Smarty-3.0.8, created on 2016-04-05 16:00:15
         compiled from "E:\xampp-php5.4\htdocs\underground\28bwin/templates/responsive/livescore.tpl" */ ?>
<?php /*%%SmartyHeaderCode:683157037e9fc45409-65424877%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2f4e7d9ae2164936cd7fcef6d1d75dd61504bbc7' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\28bwin/templates/responsive/livescore.tpl',
      1 => 1459322267,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '683157037e9fc45409-65424877',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>


<div class="container-fluid" id="content-wrapper">
	<div class="page-header"><h1>Livescore</h1></div>

	<iframe src="http://www.unogoal.com/free_livescore.aspx" width="100%" height="1500" frameborder="0"></iframe>    
    


</div>

<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>