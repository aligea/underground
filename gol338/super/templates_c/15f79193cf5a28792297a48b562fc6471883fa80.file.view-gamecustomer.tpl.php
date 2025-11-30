<?php /* Smarty version Smarty-3.0.8, created on 2016-02-09 11:41:16
         compiled from "E:\xampp-php5.4\htdocs\underground\armani88\super/modules/customer/view-gamecustomer.tpl" */ ?>
<?php /*%%SmartyHeaderCode:182056b96dec2ca3d9-18104160%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '15f79193cf5a28792297a48b562fc6471883fa80' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\underground\\armani88\\super/modules/customer/view-gamecustomer.tpl',
      1 => 1454992769,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '182056b96dec2ca3d9-18104160',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
    <div class="row">

      <div class="col-md-12">
         <div class="table-responsive">
          <table class="table">
            <thead>
              <th>Username</th>
              <th>Game</th>
              <th>Game id</th>
            </thead>
            <tbody>
              <?php  $_smarty_tpl->tpl_vars['game'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('data')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['game']->key => $_smarty_tpl->tpl_vars['game']->value){
?>
                <tr>
                  <td><?php echo $_smarty_tpl->tpl_vars['game']->value['username'];?>
</td>
                  <td><?php echo $_smarty_tpl->tpl_vars['game']->value['game'];?>
</td>
                  <td><?php echo $_smarty_tpl->tpl_vars['game']->value['gameid'];?>
</td>
                </tr>
              <?php }} ?>
            </tbody>
          </table>
        </div> 
      </div>

    </div>
