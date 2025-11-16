{include file='file:core/header.tpl'}

<style>
/* ===== Premium Download Page ===== */

.dl-card {
    border-radius: 14px !important;
    background: linear-gradient(180deg,#ffffff,#f3f7ff);
    box-shadow: 0 6px 18px rgba(0,0,0,0.12);
    transition: .25s;
}
.dl-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.18);
}

.file-icon {
    width: 22px;
    height: 22px;
    display: inline-block;
    margin-right: 6px;
    vertical-align: middle;
    background-size: cover;
}

/* ===== Base64 ICONS ===== */

.file-zip { background-image:url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAA4AAAAOCAMAAABhv5f/AAAAP1BMVEUAAABVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVWn1jzAAAAFHRSTlMA7b1r2WKMtCwPFjN0nKNgXDCtAoAAAEpSURBVHjaPc9BDoAgDARQwQDdz/P/f2txFqMqOkHaimMQGlUKNvUjQCZpUSPpFHphcdTYcLT9HhRbwPl6lz0mR2RRLuKxMIOHyil8c29kFwOsyEY2rgekkX8CtVxQ47gvciGadqG9AAAAAElFTkSuQmCC'); }

.file-rar { background-image:url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAA4AAAAOCAMAAABhv5f/AAAAQlBMVEUAAABVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVWQiRS5AAAAFHRSTlMAbchc6acqpIpF7v7czNoKi5PnAAAAR0lEQVQY02MQAxIDBgYGBhCEAQMDQ0NjZ2BgYGBuYGBg+GdgYGDNjYGBgYmBgYIQiOKAARJgYGALg8jpbrsYoTAAAAABJRU5ErkJggg=='); }

.file-exe { background-image:url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAA4AAAAOCAMAAABhv5f/AAAARVBMVEUAAABVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVWTmh7dAAAAGHRSTlMA4N2wUl/OgIeLgx26I0dEhLrbt611uvHbAAAAUklEQVQY02NgQAdZoGBg4GJgYGAAQxkYGBgYGA0MjBgYGNnZGJhYGBg4GNgYGBiYBBEoGBgYBQGNgYGVgYHBicEQIDAwOEQZJgAvoQANdBUzuOzXN9AAAAAElFTkSuQmCC'); }

.file-pdf { background-image:url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAA4AAAAOCAMAAABhv5f/AAAAQlBMVEUAAABVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVMZa7OAAAAFHRSTlMAqcoGFDam+fHw9UpEC8w7N1eK9n1GAAAAS0lEQVQY02NgQAWMZGBgYGBgQBAARGZgYGBlYGDwYmBgYGBgYMBgZmBgYGBgYODAwMDADEQkGpg4GA0MDAyM7AwAbgMDAGBMgAHAiCAAAk8A/ryxAlcAAAAASUVORK5CYII='); }

.file-txt { background-image:url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAA4AAAAOCAMAAABhv5f/AAAAP1BMVEUAAABVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVWn1jzAAAAFHRSTlMAh/oJzFjKWwCmy7VGWMkhQE6UAAAAQklEQVQY02NgQAdYoGBgYGBgQBAgBjAwMDAwMDA4GBhYGBgYGBgcDAwMDA4NIGBgYGRgYEQkGhgYGBg4GhgAHYPAGlTt68kAAAAASUVORK5CYII='); }

.file-img { background-image:url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAA4AAAAOCAMAAABhv5f/AAAAQlBMVEUAAABVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVMZa7OAAAAFHRSTlMAVAkVqzPwLgLHTpxWOkUk0qwQogAAAEFJREFUGNNjYAADRgZGNgYGBgaGAgxgYGNgYGhhYGBgYGNhAQbGBkY2RiYmBkYGBgYGRgYmBgYmBkYwBgSnBwAvzkTwf4MMl5AAAAAElFTkSuQmCC'); }

.file-default { background-image:url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAA4AAAAOCAMAAABhv5f/AAAAP1BMVEUAAABVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVVWn1jzAAAAFHRSTlMA5gMEWNhcMXl2Q8U2QSc7Frt0AAABEUlEQVQY02NgQAdcoGBgYGBgYDACxgYGZoYGBgWBgYGJiYGBgeGRgYGJiYmBgYGRkYmBjYmBgYGBkYGDgYGBgaCAAACswAiOYbK0pAAAAAElFTkSuQmCC'); }

/* DESC */
.empty-desc {
    background:#eef3ff;
    padding:10px;
    border-radius:8px;
    font-style:italic;
    color:#567;
}

/* BADGES */
.badge-new {
    background:#28c76f;
    color:#fff;
    font-size:10px;
}
.badge-updated {
    background:#ffc439;
    color:#000;
    font-size:10px;
}

/* INFO */
.dl-info {
    margin-top:12px;
    font-size:13px;
    color:#3c4d5f;
}
.dl-info span {
    margin-right:14px;
}
</style>

<h3><b>Downloads</b></h3>

<div class="sort-bar" style="margin-bottom:15px;">
    <a href="{$base_url}index.php?act=downloads&sort=date" class="btn btn-default btn-sm {if $sort=='date'}active{/if}">Newest</a>
    <a href="{$base_url}index.php?act=downloads&sort=size" class="btn btn-default btn-sm {if $sort=='size'}active{/if}">Largest</a>
    <a href="{$base_url}index.php?act=downloads&sort=type" class="btn btn-default btn-sm {if $sort=='type'}active{/if}">Type</a>
</div>

{foreach item=download from=$downloads}

<div class="panel panel-default dl-card">

    <div class="panel-heading">
        <h3 class="panel-title">
            <span class="file-icon file-{if in_array($download.ext,['jpg','png','gif'])}img{else}{$download.ext}{/if}"></span>
            {$download.title}

            {if $download.new}<span class="badge badge-new">NEW</span>{/if}
            {if $download.updated}<span class="badge badge-updated">UPDATED</span>{/if}
        </h3>
    </div>

    <div class="panel-body">
        {$download.description}

        <div class="dl-info">
            <span><b>Type:</b> {$download.ext|upper}</span>
            <span><b>Size:</b> {$download.size}</span>
            <span><b>Uploaded:</b> {$download.time}</span>
        </div>
    </div>

    <div class="panel-footer">
        <a href="{$download.url}" class="btn btn-success btn-xs">
            <span class="glyphicon glyphicon-download"></span> Download
        </a>
    </div>

</div>

{/foreach}

{include file='file:core/footer.tpl'}
