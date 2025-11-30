<?php /* Smarty version Smarty-3.0.8, created on 2016-04-22 17:13:16
         compiled from "E:\xampp-php5.4\htdocs\underground\28bwin/templates/responsive/games.tpl" */ ?>
<?php /*%%SmartyHeaderCode:93795719f93ca29cc2-12376478%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c61d1cb82af6f277bd2884fcda48961ae9927f74' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\28bwin/templates/responsive/games.tpl',
      1 => 1461319954,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '93795719f93ca29cc2-12376478',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>



 	

<section class="container-fluid" id="content-wrapper">
  <div class="page-header">
    <h1>GAMES</h1>
  </div>
  
  <div class="row">
	<?php  $_smarty_tpl->tpl_vars['katproduk'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('dataproduk')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['katproduk']->key => $_smarty_tpl->tpl_vars['katproduk']->value){
?>
    	<?php  $_smarty_tpl->tpl_vars['produk'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['katproduk']->value['produk']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['produk']->key => $_smarty_tpl->tpl_vars['produk']->value){
?>
        	<?php if (preg_match("~^(?:f|ht)tps?://~i",$_smarty_tpl->tpl_vars['produk']->value['linkpage'])){?>
				<div class="col-md-3 col-sm-6 text-center imgproduk">
                	<a class="hvr-float-shadow" title="<?php echo strtoupper($_smarty_tpl->tpl_vars['katproduk']->value['nama_kategori']);?>
 - <?php echo strtoupper($_smarty_tpl->tpl_vars['produk']->value['nama']);?>
" href="<?php echo $_smarty_tpl->tpl_vars['produk']->value['linkpage'];?>
" target="_blank">
                    	<img class="img-responsive img-rounded" src="<?php echo $_smarty_tpl->tpl_vars['produk']->value['logo'];?>
" />
                    </a>
                    <h4><?php echo strtoupper($_smarty_tpl->tpl_vars['produk']->value['nama']);?>
</h4>
                </div>
            <?php }else{ ?>
				<div class="col-md-3 col-sm-6 text-center imgproduk">
                	<a class="hvr-float-shadow" title="<?php echo strtoupper($_smarty_tpl->tpl_vars['katproduk']->value['nama_kategori']);?>
 - <?php echo strtoupper($_smarty_tpl->tpl_vars['produk']->value['nama']);?>
" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/<?php echo $_smarty_tpl->tpl_vars['produk']->value['linkpage'];?>
.html">
                    	<img class="img-responsive img-rounded" src="<?php echo $_smarty_tpl->tpl_vars['produk']->value['logo'];?>
" />
                    </a>
                    <h4><?php echo strtoupper($_smarty_tpl->tpl_vars['produk']->value['nama']);?>
</h4>
                </div>            
            <?php }?>  
        <?php }} ?>
     <?php }} ?>
  
  
  </div>  
    
    
</section>

<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>