<?php /* Smarty version Smarty-3.0.8, created on 2016-02-03 15:41:15
         compiled from "E:\xampp-php5.4\htdocs\underground\armani88\super/modules/laptransaksi/viewdata-laptransaksi.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2149956b1bd2b4d7c73-47103242%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '15596f95a7ffeba5b1c688f5b8d847b270310352' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\armani88\\super/modules/laptransaksi/viewdata-laptransaksi.tpl',
      1 => 1454488869,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2149956b1bd2b4d7c73-47103242',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_function_counter')) include 'E:\xampp-php5.4\htdocs\underground\armani88\super\libraries\smarty\plugins\function.counter.php';
?><table class="table table-bordered table-hover table-detail table-condensed" id="table-data" width="100%">
<thead>
  <tr>
    <th width="10">No.</th>
    <th>Tanggal</th>
    <th>Username</th>
    <th>Games</th>
    <th>IdGames</th>
    <th>Bank tujuan/sumber</th>
    <th>Debet</th>
    <th>Kredit</th>
    <th>Deposit</th>
    <th>Transfer</th>
  </tr>
</thead>
<tbody>
<?php $_smarty_tpl->tpl_vars['debit'] = new Smarty_variable(0, null, null);?>
<?php $_smarty_tpl->tpl_vars['kredit'] = new Smarty_variable(0, null, null);?> 
<?php echo smarty_function_counter(array('assign'=>'i','start'=>1,'print'=>false),$_smarty_tpl);?>

<?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datalaporan')->value['databody']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
  <tr>
    <td><?php echo $_smarty_tpl->getVariable('i')->value;?>
.</td>
    <td><?php echo $_smarty_tpl->tpl_vars['data']->value['tanggal'];?>
 - <?php echo $_smarty_tpl->tpl_vars['data']->value['waktu'];?>
</td>
    <td><?php echo $_smarty_tpl->tpl_vars['data']->value['username'];?>
</td>
    <td><?php echo $_smarty_tpl->tpl_vars['data']->value['games'];?>
</td>
    <td><?php echo $_smarty_tpl->tpl_vars['data']->value['idgames'];?>
</td>
    <td><?php echo $_smarty_tpl->tpl_vars['data']->value['banktujuan'];?>
 / <?php echo $_smarty_tpl->tpl_vars['data']->value['rekeningtujuan'];?>
</td>
    <td class="text-right">Rp. <?php echo number_format($_smarty_tpl->tpl_vars['data']->value['debet'],0);?>
</td>
    <td class="text-right">Rp. <?php echo number_format($_smarty_tpl->tpl_vars['data']->value['kredit'],0);?>
</td>
    <?php if (($_smarty_tpl->tpl_vars['data']->value['debet']==0)){?>  <?php $_smarty_tpl->tpl_vars['warna'] = new Smarty_variable('red', null, null);?> <?php }else{ ?> <?php $_smarty_tpl->tpl_vars['warna'] = new Smarty_variable('green', null, null);?> <?php }?>
    <?php  $_smarty_tpl->tpl_vars['tambahan'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datalaporan')->value['kolom_tambahan']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['tambahan']->key => $_smarty_tpl->tpl_vars['tambahan']->value){
?>
      <?php $_smarty_tpl->tpl_vars['namakolom'] = new Smarty_variable((($_smarty_tpl->tpl_vars['data']->value['jenis']).("_")).($_smarty_tpl->tpl_vars['data']->value['nofak']), null, null);?>
      <?php if (($_smarty_tpl->getVariable('namakolom')->value==$_smarty_tpl->tpl_vars['tambahan']->value)){?>
        <td style="text-align:right;color:<?php echo $_smarty_tpl->getVariable('warna')->value;?>
;">Rp. <?php echo number_format($_smarty_tpl->tpl_vars['data']->value['total'],0);?>
</td>
      <?php }else{ ?>
        <td style="text-align:center;" >-</td>
      <?php }?>
    <?php }} ?>
  </tr>
  <?php $_smarty_tpl->tpl_vars['debit'] = new Smarty_variable($_smarty_tpl->getVariable('debit')->value+$_smarty_tpl->tpl_vars['data']->value['debit'], null, null);?>
  <?php $_smarty_tpl->tpl_vars['kredit'] = new Smarty_variable($_smarty_tpl->getVariable('kredit')->value+$_smarty_tpl->tpl_vars['data']->value['kredit'], null, null);?>
  <?php echo smarty_function_counter(array(),$_smarty_tpl);?>

<?php }} ?>
<tfoot>
  <tr>
    <td colspan="6" class="text-right">Jumlah</td>
    <td class="text-right">Rp. <?php echo number_format($_smarty_tpl->getVariable('debit')->value,0);?>
</td>
    <td class="text-right">Rp. <?php echo number_format($_smarty_tpl->getVariable('kredit')->value,0);?>
</td>
    <?php  $_smarty_tpl->tpl_vars['total'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datalaporan')->value['kolom_total']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['total']->key => $_smarty_tpl->tpl_vars['total']->value){
?> 
      <td class="text-right">Rp. <?php echo number_format($_smarty_tpl->tpl_vars['total']->value,0);?>
</td>
    <?php }} ?>
  </tr>
</tfoot>
</table>

