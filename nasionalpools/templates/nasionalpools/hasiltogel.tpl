{include file = "templates/$path_user/common/header.tpl"}
<div class="container">   
   <div class="centercontent">
   		<h1 class="centerheading">{$pasaran.nama}</h1>
        
        <div align="center">
        	Buka Pools : {date('H:i', strtotime($pasaran.jambuka))} <br />
            Tutup Pools : {date('H:i', strtotime($pasaran.jamtutup))} <br />
            {$pasaran.jadwalhari}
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
            {foreach from=$datatogel item=togel}
                <tr>
                    <td>{$togel.periode}</td>
                    <td>{Helper::namahari_indo($togel.tanggal)}</td>
                    <td>{date('Y-m-d', strtotime($togel.tanggal))}</td>
                    <td>{$togel.nomor}</td>
                </tr>
            {/foreach}    
            </tbody>
        </table>
        </div>
        
        <table cellpadding="0" cellspacing="0" align="center">
            <tr>
                <td>
                
<div class="pagination red" align="center">
{if $statuspagination==1}
<ul class='number'>
	{if $InfoArray.CURRENT_PAGE !=1}
     <li><a class='pageposition' href='?page=1{$url_tambahan}'  title='First Page'>&laquo; First</a></li>
    {/if}
    
	{if $InfoArray.PREV_PAGE}
      <li><a class='pageposition' href='?page={$InfoArray.PREV_PAGE}{$url_tambahan}' title='Previous Page'>&laquo; Previous</a></li>
    {/if}

   {section name=ke loop=$InfoArray.PAGE_NUMBERS}
        {if $InfoArray.CURRENT_PAGE == $InfoArray.PAGE_NUMBERS[ke]}
         <li><a class='number current'>{$InfoArray.PAGE_NUMBERS[ke]} </a></li>
        {else}
         <li><a class='number' href='?page={$InfoArray.PAGE_NUMBERS[ke]}{$url_tambahan}'>  {$InfoArray.PAGE_NUMBERS[ke]} </a></li>
        {/if}
   {/section}
   
         {if $InfoArray.NEXT_PAGE}
         <li><a  class='pageposition' href='?page={$InfoArray.NEXT_PAGE}{$url_tambahan}' title='Next Page'>Next &raquo;</a></li>
 		 {/if}
         
   {if $InfoArray.CURRENT_PAGE != $InfoArray.TOTAL_PAGES && $InfoArray.TOTAL_PAGES <> ""}
         <li><a  class='pageposition' href='?page={$InfoArray.TOTAL_PAGES}{$url_tambahan}'   title='Last Page'> Last &raquo; </a></li>
	 
   {/if}
   </ul>
   <div class="clear"></div>
{/if}
</div>            
                </td>
            </tr>
        </table>
        
   </div> 
</div>

{include file = "templates/$path_user/common/footer.tpl"}
