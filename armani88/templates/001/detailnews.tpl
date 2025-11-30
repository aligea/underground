{include file = "templates/$path_user/common/header.tpl"}

<div class="container">
    <div id="center">
        <div class="centercontent">
<div class="title">NEWS</div>

        <div class="detnews" style="padding:30px 0px 10px 0px;">
            <h2 class="color1 mbottom20">{$content.name}</h2>
            <div class="clear"></div>
            <img style="max-width:100%" src="{$content.images}" />
            {$content.description}
        </div>
    </div>
    </div>
</div>

{include file = "templates/$path_user/common/footer.tpl"}