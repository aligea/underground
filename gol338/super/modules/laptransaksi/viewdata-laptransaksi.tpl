<table class="table table-bordered table-hover table-detail table-condensed" id="table-data" width="100%">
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
{$debit = 0}
{$kredit = 0} 
{counter assign=i start=1 print=false}
{foreach from=$datalaporan.databody item=data}
  <tr>
    <td>{$i}.</td>
    <td>{$data.tanggal} - {$data.waktu}</td>
    <td>{$data.username}</td>
    <td>{$data.games}</td>
    <td>{$data.idgames}</td>
    <td>{$data.banktujuan} / {$data.rekeningtujuan}</td>
    <td class="text-right">Rp. {$data.debet|number_format:0}</td>
    <td class="text-right">Rp. {$data.kredit|number_format:0}</td>
    {if ($data.debet == 0)}  {$warna = 'red'} {else} {$warna = 'green'} {/if}
    {foreach from=$datalaporan.kolom_tambahan item=tambahan}
      {$namakolom = $data.jenis|cat:"_"|cat:$data.nofak}
      {if ($namakolom == $tambahan)}
        <td style="text-align:right;color:{$warna};">Rp. {$data.total|number_format:0}</td>
      {else}
        <td style="text-align:center;" >-</td>
      {/if}
    {/foreach}
  </tr>
  {$debit = $debit + $data.debit}
  {$kredit = $kredit + $data.kredit}
  {counter}
{/foreach}
<tfoot>
  <tr>
    <td colspan="6" class="text-right">Jumlah</td>
    <td class="text-right">Rp. {$debit|number_format:0}</td>
    <td class="text-right">Rp. {$kredit|number_format:0}</td>
    {foreach from=$datalaporan.kolom_total item=total} 
      <td class="text-right">Rp. {$total|number_format:0}</td>
    {/foreach}
  </tr>
</tfoot>
</table>

