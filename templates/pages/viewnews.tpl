{include file='file:core/header.tpl'}

<style>
/* ======== Premium Single News Page ======== */

.news-view-panel {
    border-radius: 12px !important;
    border: 1px solid #dbe3ee !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    overflow: hidden;
}

/* Header */
.news-view-header {
    background: linear-gradient(135deg, #0d6efd, #1f8bff);
    color: white !important;
    padding: 16px 20px !important;
}

.news-view-title {
    font-size: 20px;
    font-weight: 700;
}

.news-category {
    background: #28c76f !important;
    padding: 4px 8px;
    font-size: 11px;
    border-radius: 6px;
    font-weight: bold;
    margin-right: 8px;
}

/* Body */
.news-view-body {
    padding: 20px;
    font-size: 15px;
    line-height: 1.65;
    color: #333;
}

/* Footer */
.news-view-footer {
    background: #f8fbff !important;
    padding: 14px 20px !important;
    font-size: 13px;
    color: #555;
}

/* Buttons */
.news-btn {
    padding: 7px 14px !important;
    border-radius: 8px !important;
    font-weight: 600 !important;
    transition: .2s;
}
.news-btn:hover {
    opacity: .9;
}

</style>

<div class="panel news-view-panel">

    <!-- HEADER -->
    <div class="panel-heading news-view-header">
        <h3 class="panel-title news-view-title">
            <span class="news-category">{$news.category_name}</span>
            {$news.title}
        </h3>
    </div>

    <!-- BODY -->
    <div class="panel-body news-view-body">
        {$news.text}
    </div>

    <!-- FOOTER -->
    <div class="panel-footer news-view-footer">

        <span class="glyphicon glyphicon-time"></span> {$news.time}

        <div class="pull-right">

            <a class="btn btn-success btn-xs news-btn" 
               href="{$base_url}index.php?act=index">
               Return to news
            </a>

            {if $auth.admin}
                <a class="btn btn-warning btn-xs news-btn" 
                   href="{$base_url}index.php?act=edtnews&id={$news.id}">
                    Edit
                </a>

                <a class="btn btn-danger btn-xs news-btn" 
                   href="{$base_url}index.php?act=delnews&id={$news.id}">
                    Delete
                </a>
            {/if}

        </div>

    </div>

</div>

{include file='file:core/footer.tpl'}
