<?php /* Smarty version Smarty-3.0.8, created on 2016-02-03 17:37:44
         compiled from "E:\xampp-php5.4\htdocs\underground\armani88\super/modules/lapwithdraw/viewdata-lapwithdraw.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2492256b1d878b2e879-59489506%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '67a26d05cd78674fdcdfad107c9e93867ac917d9' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\armani88\\super/modules/lapwithdraw/viewdata-lapwithdraw.tpl',
      1 => 1454495854,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2492256b1d878b2e879-59489506',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<table class="table table-bordered table-hover table-detail table-condensed" id="table-data" width="100%">
<thead>
  <tr>
    <th>Tanggal</th>
    <th>Approved On</th>
    <th>Username</th>
    <th>Bank/Rekening</th>
    <th>Approved By</th>
    <th>Jumlah</th>
  </tr>
</thead>
<tbody>
<?php $_smarty_tpl->tpl_vars['jumlah'] = new Smarty_variable(0, null, null);?>
<?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datalaporan')->value['databody']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
  <tr>
    <td><?php echo $_smarty_tpl->tpl_vars['data']->value['tanggal'];?>
 - <?php echo $_smarty_tpl->tpl_vars['data']->value['waktu'];?>
</td>
    <td><?php echo $_smarty_tpl->tpl_vars['data']->value['approvedate'];?>
</td>
    <td><?php echo $_smarty_tpl->tpl_vars['data']->value['username'];?>
</td>
    <td><?php echo $_smarty_tpl->tpl_vars['data']->value['bank'];?>
 / <?php echo $_smarty_tpl->tpl_vars['data']->value['no_rekening'];?>
</td>
    <td><?php echo $_smarty_tpl->tpl_vars['data']->value['approveby'];?>
</td>
    <td class="text-right">Rp. <?php echo number_format($_smarty_tpl->tpl_vars['data']->value['jumlah'],0);?>
</td>
  </tr>
  <?php $_smarty_tpl->tpl_vars['jumlah'] = new Smarty_variable($_smarty_tpl->getVariable('jumlah')->value+$_smarty_tpl->tpl_vars['data']->value['jumlah'], null, null);?>
<?php }} ?>
<tfoot>
  <td colspan="5" class="text-right">Jumlah</td>
  <td class="text-right">Rp. <?php echo number_format($_smarty_tpl->getVariable('jumlah')->value,0);?>
</td>
</tfoot>
</table>

