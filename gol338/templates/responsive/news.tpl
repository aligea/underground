{include file = "templates/{$path_user}/common/header.tpl"}


<div class="container-fluid" id="content-wrapper">
	<div class="page-header"><h1>Berita</h1></div>

<div id="news-wrapper">
{foreach from=$datanews item=data}
<div class="row">
	<div class="col-sm-4"><img class="img-responsive img-rounded" src="{$baseurl}/img/resize?file={$data.url_gambar}&w=290&h=125" /></div>
    <div class="col-sm-8"><h3>{$data.judul}</h3><p>{$data.simple}</p><p><a href="{$baseurl}/content/news/{$data.alias}.html" class="btn btn-link" role="button" title="Klik untuk melihat detail">Selengkapnya ...</a></p></div>
</div>
{/foreach}

<div id="pagination-wrapper" align="center">
<nav>
{if $statuspagination==1}
<ul class='pagination'>
	{if $InfoArray.CURRENT_PAGE !=1}
     <li><a class='pageposition' href='?page=1{$url_tambahan}'  title='First Page'>&laquo; First</a></li>
    {/if}
    
	{if $InfoArray.PREV_PAGE}
      <li><a class='pageposition' href='?page={$InfoArray.PREV_PAGE}{$url_tambahan}' title='Previous Page'>&laquo; Previous</a></li>
    {/if}

   {section name=ke loop=$InfoArray.PAGE_NUMBERS}
        {if $InfoArray.CURRENT_PAGE == $InfoArray.PAGE_NUMBERS[ke]}
         <li class="active"><a class='number current'>{$InfoArray.PAGE_NUMBERS[ke]} </a></li>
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
{/if}
</nav>
</div>


</div>   


</div>

{include file = "templates/{$path_user}/common/footer.tpl"}