<?php /* Smarty version Smarty-3.0.8, created on 2016-03-28 18:45:25
         compiled from "E:\xampp-php5.4\htdocs\underground\gol338/templates/responsive/detailnews.tpl" */ ?>
<?php /*%%SmartyHeaderCode:3054756f919556e13d3-42715481%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c62258e7d6d5952151d437e83b34b568264316d9' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\gol338/templates/responsive/detailnews.tpl',
      1 => 1456205974,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '3054756f919556e13d3-42715481',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>


<div class="container-fluid" id="content-wrapper">
    <ol class="breadcrumb">
      <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/">Home</a></li>
      <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/content/news">Berita</a></li>
      <li class="active"><?php echo $_smarty_tpl->getVariable('content')->value['name'];?>
</li>
    </ol>

	<div class="" align="center">
    <?php $_smarty_tpl->tpl_vars['fakefile_url'] = new Smarty_variable(Helper::create_fake_filename($_smarty_tpl->getVariable('content')->value['images']), null, null);?>
    <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
" class="img-thumbnail" alt="<?php echo $_smarty_tpl->getVariable('content')->value['name'];?>
" />
    </div>
    
	<div class="page-header"><h1><?php echo $_smarty_tpl->getVariable('content')->value['name'];?>
</h1>
    	<div class="tanggal">
        <?php echo Helper::namahari_indo($_smarty_tpl->getVariable('content')->value['tanggal']);?>
, 
        <?php echo date('d',strtotime($_smarty_tpl->getVariable('content')->value['tanggal']));?>

        <?php echo Helper::namabulan_indo($_smarty_tpl->getVariable('content')->value['tanggal']);?>

        <?php echo date('Y',strtotime($_smarty_tpl->getVariable('content')->value['tanggal']));?>

        </div>
    </div>
    <?php echo Helper::fix_content_url($_smarty_tpl->getVariable('content')->value['description']);?>

    <?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/sharebutton.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
</div>

<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>