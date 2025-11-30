<?php /* Smarty version Smarty-3.0.8, created on 2016-02-03 17:57:47
         compiled from "E:\xampp-php5.4\htdocs\underground\armani88\super/modules/laptransfer/viewdata-laptransfer.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1213956b1dd2b0d3a03-72295842%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'd37056bf6ddf56fdce8e611cc7b8d9605b57eec6' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\armani88\\super/modules/laptransfer/viewdata-laptransfer.tpl',
      1 => 1454497062,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1213956b1dd2b0d3a03-72295842',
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
    <th>Game Asal</th>
    <th>Game Transfer</th>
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
    <td><?php echo $_smarty_tpl->tpl_vars['data']->value['produk'];?>
</td>
    <td><?php echo $_smarty_tpl->tpl_vars['data']->value['produk_transfer'];?>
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
  <td colspan="7" class="text-right">Jumlah</td>
  <td class="text-right">Rp. <?php echo number_format($_smarty_tpl->getVariable('jumlah')->value,0);?>
</td>
</tfoot>
</table>

