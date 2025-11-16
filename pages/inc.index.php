<?php

/*
	Light Engine 1.0

	File: inc.index.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.13.2017
*/

if(!defined('lightengine'))
{
	die('What are you doing here?');
}

// Получим количество новостей в базе данных
$dbh = $light_db->query('SELECT COUNT(*) as news_number FROM news');
$row = $dbh->fetchObject();

// Создаем панинацию
$pagination = CreatePagination(GET_Integer('page'), $row->news_number, $config['news_on_page']);

// Получаем список новостей
$news = array();
$dbh = $light_db->query('SELECT n.id AS id, n.title AS title, n.text AS text, n.time AS time, n.cat_id AS cat_id, c.name AS cat_name FROM news AS n LEFT JOIN news_categories AS c ON (n.cat_id = c.id) ORDER BY time DESC LIMIT ' . $pagination['page_start'] . ',' . $pagination ['page_size']);

while ($row = $dbh->fetchObject())
{

	$news[] = array(
		'id' => $row->id,
		'title' => $row->title,
		'text' => truncate($row->text, 100, array('html' => true, 'ending' => '...')),
		'time' => TimeAgo($row->time),
		'category_id' => $row->cat_id,
		'category_name' => $row->cat_name
	);
}

// Хлебные крошки
$breadcrumbs = array(
	array('url' => '', 'caption' => 'Main page'),
);

// Отображаем главную страницу
$smarty->assign('pagename', 'Main page');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'index');
$smarty->assign('news', $news);
$smarty->assign('pagination', $pagination);
$smarty->display('pages/index.tpl');

?>