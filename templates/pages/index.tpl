{include file='file:core/header.tpl'}

<style>
/* ======== Premium Home News ======== */

/* Painel premium */
.news-panel {
    border-radius: 12px !important;
    overflow: hidden;
    border: 1px solid #dbe3ee !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transition: .25s ease;
}
.news-panel:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
}

/* Header */
.news-header {
    background: linear-gradient(135deg, #0d6efd, #1f8bff);
    color: #fff !important;
    padding: 14px 18px !important;
}
.news-header .panel-title {
    font-size: 18px;
    font-weight: 700;
}

/* Categoria */
.news-category {
    background: #28c76f !important;
    padding: 3px 8px;
    font-size: 11px;
    border-radius: 6px;
    font-weight: bold;
    margin-right: 8px;
}

/* Corpo */
.news-body {
    padding: 16px 20px;
    font-size: 14px;
    line-height: 1.6;
    color: #333;
}

/* Botão */
.news-btn {
    padding: 8px 16px !important;
    font-weight: 600 !important;
    border-radius: 8px !important;
    transition: .2s;
}
.news-btn:hover {
    opacity: .9;
}

/* Rodapé */
.news-footer {
    background: #f8fbff !important;
    font-size: 13px;
    padding: 14px 18px !important;
    color: #555;
}

/* Paginação */
.pagination > li > a {
    border-radius: 6px !important;
    padding: 6px 12px;
    font-weight: bold;
}
.pagination > .active > a {
    background: #0d6efd !important;
    border-color: #0d6efd !important;
}

/* Empty message */
.news-empty {
    font-size: 16px;
    font-weight: 600;
    padding: 18px;
    border-radius: 10px;
}

</style>

{if count($news) > 0}

    {foreach item=record from=$news}
        <div class="panel news-panel">

            <!-- HEADER -->
            <div class="panel-heading news-header">
                <h3 class="panel-title">
                    <span class="news-category">{$record.category_name}</span>
                    <u>
                        <a href="{$base_url}index.php?act=viewnews&id={$record.id}" 
                           style="color:white; text-decoration: underline;">
                            {$record.title}
                        </a>
                    </u>
                </h3>
            </div>

            <!-- BODY -->
            <div class="panel-body news-body">
                <p>{$record.text}</p>

                <a href="{$base_url}index.php?act=viewnews&id={$record.id}" class="btn btn-success news-btn">
                    Read more
                </a>
            </div>

            <!-- FOOTER -->
            <div class="panel-footer news-footer">
                <span class="glyphicon glyphicon-time"></span> {$record.time}

                <div class="pull-right">
                    {if $auth.admin}
                        <div class="btn-group">
                            <a class="btn btn-warning btn-xs" 
                               href="{$base_url}index.php?act=edtnews&id={$record.id}">
                                Edit
                            </a>
                        </div>

                        <div class="btn-group">
                            <a class="btn btn-danger btn-xs" 
                               href="{$base_url}index.php?act=delnews&id={$record.id}">
                                Delete
                            </a>
                        </div>
                    {/if}
                </div>
            </div>

        </div>
    {/foreach}

    <!-- PAGINATION -->
    {if $pagination.page_number > 1}
        <div class="text-center">
            <ul class="pagination">

                <li{if $pagination.page_current eq 1} class="disabled"{/if}>
                    <a href="{$base_url}index.php?act=index&page={$pagination.page_current - 1}">
                        &laquo; Back
                    </a>
                </li>

                {for $i=$pagination.start to $pagination.end}
                    <li{if $i eq $pagination.page_current} class="active"{/if}>
                        <a href="{$base_url}index.php?act=index&page={$i}">
                            {$i}
                        </a>
                    </li>
                {/for}

                <li{if $pagination.page_current eq $pagination.page_number} class="disabled"{/if}>
                    <a href="{$base_url}index.php?act=index&page={$pagination.page_current + 1}">
                        Next &raquo;
                    </a>
                </li>

            </ul>
        </div>
    {/if}

{else}

    <div class="alert alert-info news-empty">
        No news available!
    </div>

{/if}

{include file='file:core/footer.tpl'}
