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
{$jumlah = 0}
{foreach from=$datalaporan.databody item=data}
  <tr>
    <td>{$data.tanggal} - {$data.waktu}</td>
    <td>{$data.approvedate}</td>
    <td>{$data.username}</td>
    <td>{$data.produk}</td>
    <td>{$data.produk_transfer}</td>
    <td>{$data.bank} / {$data.no_rekening}</td>
    <td>{$data.approveby}</td>
    <td class="text-right">Rp. {$data.jumlah|number_format:0}</td>
  </tr>
  {$jumlah = $jumlah + $data.jumlah}
{/foreach}
<tfoot>
  <td colspan="7" class="text-right">Jumlah</td>
  <td class="text-right">Rp. {$jumlah|number_format:0}</td>
</tfoot>
</table>

