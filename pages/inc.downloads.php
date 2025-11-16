<?php

if(!defined('lightengine')) { die('What are you doing here?'); }

// Total de downloads
$dbh = $light_db->query('SELECT COUNT(*) as download_number FROM downloads');
$row = $dbh->fetchObject();

// Paginação
$pagination = CreatePagination(GET_Integer('page'), $row->download_number, $config['download_on_page']);

// Ordenação
$sort = GET_String('sort', 'date'); // date|size|type
$order_sql = "time DESC";

if ($sort == "size") {
    $order_sql = "size DESC";
} elseif ($sort == "type") {
    $order_sql = "title ASC";
}

// Carregar downloads
$downloads = array();
$query = $light_db->query("
    SELECT * FROM downloads
    ORDER BY $order_sql
    LIMIT {$pagination['page_start']}, {$pagination['page_size']}
");

while ($row = $query->fetch(PDO::FETCH_OBJ))
{
    $ext = strtolower(pathinfo($row->url, PATHINFO_EXTENSION));

    $is_new = (time() - $row->time <= 7 * 24 * 60 * 60);
    $is_updated = (time() - $row->time <= 3 * 24 * 60 * 60);

    $desc = trim($row->description);
    if ($desc == "") {
        $desc = "<div class='empty-desc'>No description available</div>";
    }

    $downloads[] = array(
        'id'        => $row->id,
        'title'     => $row->title,
        'description'=> $desc,
        'url'       => $row->url,
        'time'      => TimeAgo($row->time),
        'size'      => GetFileSize($row->size),
        'ext'       => $ext,
        'new'       => $is_new,
        'updated'   => $is_updated
    );
}

$breadcrumbs = array(
    array('url' => 'index.php', 'caption' => 'Main page'),
    array('url' => '', 'caption' => 'Downloads'),
);

$smarty->assign('pagename', 'Downloads');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'downloads');
$smarty->assign('downloads', $downloads);
$smarty->assign('sort', $sort);
$smarty->assign('pagination', $pagination);
$smarty->display('pages/downloads.tpl');
?>
