<?php /* Smarty version Smarty-3.0.8, created on 2016-02-01 18:26:00
         compiled from "E:\xampp-php5.4\htdocs\underground\nasionalpools/templates/nasionalpools/hasiltogel.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1499256af40c8b5a2a6-69112911%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '487254e5f0c71d408c16d07ad1c7e5c01bd3c48d' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\nasionalpools/templates/nasionalpools/hasiltogel.tpl',
      1 => 1454306497,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1499256af40c8b5a2a6-69112911',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
<div class="container">   
   <div class="centercontent">
   		<h1 class="centerheading"><?php echo $_smarty_tpl->getVariable('pasaran')->value['nama'];?>
</h1>
        
        <div align="center">
        	Buka Pools : <?php echo date('H:i',strtotime($_smarty_tpl->getVariable('pasaran')->value['jambuka']));?>
 <br />
            Tutup Pools : <?php echo date('H:i',strtotime($_smarty_tpl->getVariable('pasaran')->value['jamtutup']));?>
 <br />
            <?php echo $_smarty_tpl->getVariable('pasaran')->value['jadwalhari'];?>

        </div>
        
        
   		<div class="contentpage">
        <table width="70%" cellpadding="0" cellspacing="0" align="center">
            <thead>
            <tr>
              <th width="20">No.</th>
              <th>Hari</th>
              <th>Tanggal</th>
              <th>Keluaran</th>
            </tr>
            </thead>    
            <tbody>
            <?php  $_smarty_tpl->tpl_vars['togel'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datatogel')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['togel']->key => $_smarty_tpl->tpl_vars['togel']->value){
?>
                <tr>
                    <td><?php echo $_smarty_tpl->tpl_vars['togel']->value['periode'];?>
</td>
                    <td><?php echo Helper::namahari_indo($_smarty_tpl->tpl_vars['togel']->value['tanggal']);?>
</td>
                    <td><?php echo date('Y-m-d',strtotime($_smarty_tpl->tpl_vars['togel']->value['tanggal']));?>
</td>
                    <td><?php echo $_smarty_tpl->tpl_vars['togel']->value['nomor'];?>
</td>
                </tr>
            <?php }} ?>    
            </tbody>
        </table>
        </div>
        
        <table cellpadding="0" cellspacing="0" align="center">
            <tr>
                <td>
                
<div class="pagination red" align="center">
<?php if ($_smarty_tpl->getVariable('statuspagination')->value==1){?>
<ul class='number'>
	<?php if ($_smarty_tpl->getVariable('InfoArray')->value['CURRENT_PAGE']!=1){?>
     <li><a class='pageposition' href='?page=1<?php echo $_smarty_tpl->getVariable('url_tambahan')->value;?>
'  title='First Page'>&laquo; First</a></li>
    <?php }?>
    
	<?php if ($_smarty_tpl->getVariable('InfoArray')->value['PREV_PAGE']){?>
      <li><a class='pageposition' href='?page=<?php echo $_smarty_tpl->getVariable('InfoArray')->value['PREV_PAGE'];?>
<?php echo $_smarty_tpl->getVariable('url_tambahan')->value;?>
' title='Previous Page'>&laquo; Previous</a></li>
    <?php }?>

   <?php unset($_smarty_tpl->tpl_vars['smarty']->value['section']['ke']);
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['name'] = 'ke';
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['loop'] = is_array($_loop=$_smarty_tpl->getVariable('InfoArray')->value['PAGE_NUMBERS']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['show'] = true;
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['max'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['loop'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['step'] = 1;
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['start'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['step'] > 0 ? 0 : $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['loop']-1;
if ($_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['show']) {
    $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['total'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['loop'];
    if ($_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['total'] == 0)
        $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['show'] = false;
} else
    $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['total'] = 0;
if ($_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['show']):

            for ($_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['index'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['start'], $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['iteration'] = 1;
                 $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['iteration'] <= $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['total'];
                 $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['index'] += $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['step'], $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['iteration']++):
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['rownum'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['iteration'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['index_prev'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['index'] - $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['step'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['index_next'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['index'] + $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['step'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['first']      = ($_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['iteration'] == 1);
$_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['last']       = ($_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['iteration'] == $_smarty_tpl->tpl_vars['smarty']->value['section']['ke']['total']);
?>
        <?php if ($_smarty_tpl->getVariable('InfoArray')->value['CURRENT_PAGE']==$_smarty_tpl->getVariable('InfoArray')->value['PAGE_NUMBERS'][$_smarty_tpl->getVariable('smarty')->value['section']['ke']['index']]){?>
         <li><a class='number current'><?php echo $_smarty_tpl->getVariable('InfoArray')->value['PAGE_NUMBERS'][$_smarty_tpl->getVariable('smarty')->value['section']['ke']['index']];?>
 </a></li>
        <?php }else{ ?>
         <li><a class='number' href='?page=<?php echo $_smarty_tpl->getVariable('InfoArray')->value['PAGE_NUMBERS'][$_smarty_tpl->getVariable('smarty')->value['section']['ke']['index']];?>
<?php echo $_smarty_tpl->getVariable('url_tambahan')->value;?>
'>  <?php echo $_smarty_tpl->getVariable('InfoArray')->value['PAGE_NUMBERS'][$_smarty_tpl->getVariable('smarty')->value['section']['ke']['index']];?>
 </a></li>
        <?php }?>
   <?php endfor; endif; ?>
   
         <?php if ($_smarty_tpl->getVariable('InfoArray')->value['NEXT_PAGE']){?>
         <li><a  class='pageposition' href='?page=<?php echo $_smarty_tpl->getVariable('InfoArray')->value['NEXT_PAGE'];?>
<?php echo $_smarty_tpl->getVariable('url_tambahan')->value;?>
' title='Next Page'>Next &raquo;</a></li>
 		 <?php }?>
         
   <?php if ($_smarty_tpl->getVariable('InfoArray')->value['CURRENT_PAGE']!=$_smarty_tpl->getVariable('InfoArray')->value['TOTAL_PAGES']&&$_smarty_tpl->getVariable('InfoArray')->value['TOTAL_PAGES']!=''){?>
         <li><a  class='pageposition' href='?page=<?php echo $_smarty_tpl->getVariable('InfoArray')->value['TOTAL_PAGES'];?>
<?php echo $_smarty_tpl->getVariable('url_tambahan')->value;?>
'   title='Last Page'> Last &raquo; </a></li>
	 
   <?php }?>
   </ul>
   <div class="clear"></div>
<?php }?>
</div>            
                </td>
            </tr>
        </table>
        
   </div> 
</div>

<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
