<?php /* Smarty version Smarty-3.0.8, created on 2016-03-30 14:17:53
         compiled from "E:\xampp-php5.4\htdocs\underground\gol338/templates/responsive/livescore.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2765456fb7da1dafde9-34282982%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '153a118a8420b4d0adf77a4692d745f0dd85f080' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\gol338/templates/responsive/livescore.tpl',
      1 => 1459322267,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2765456fb7da1dafde9-34282982',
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