{include file = "templates/$path_user/common/header.tpl"}

<div class="container">
    <div id="center">
        <div class="centercontent">
            <h1 class="centerheading">{$detailpage.title}</h1>
            {Helper::fix_content_url($detailpage.content)}
        </div>
    </div>
</div>

{include file = "templates/$path_user/common/footer.tpl"}