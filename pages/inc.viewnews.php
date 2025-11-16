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

// Проверим ID новости
if (!isset($_GET['id']))
{
	header('location: index.php?act=404');
	return;
}

// Получим ID новости
$news_id = GET_Integer('id');

// Подготовим запрос
$dbh = $light_db->prepare('SELECT COUNT(*) as exist FROM news WHERE id=?');
$dbh->bindParam(1, $news_id);

// Выполняем запрос
$dbh->execute();

// Получаем результат
$row = $dbh->fetchObject();

// Проверяем файл в базе данных
if ($row->exist != 1)
{
	header('location: index.php?act=404');
	return;
}

// Получаем новость по ID
$dbh = $light_db->prepare('SELECT n.id AS id, n.title AS title, n.text AS text, n.time AS time, n.cat_id AS cat_id, c.name AS cat_name FROM news AS n LEFT JOIN news_categories AS c ON (n.cat_id = c.id) WHERE n.id=?');
$dbh->bindParam(1, $news_id);

// Выполняем запрос
$dbh->execute();

// Получаем результат
$row = $dbh->fetchObject();

// Сфомируем данные новости
$news = array(
	'id' => $row->id,
	'title' => $row->title,
	'text' => $row->text,
	'time' => TimeAgo($row->time),
	'category_id' => $row->cat_id,
	'category_name' => $row->cat_name,
);

// Хлебные крошки
$breadcrumbs = array(
	array('url' => '', 'caption' => 'Main page'),
	array('url' => '', 'caption' => $news['title']),
);

// Отображаем главную страницу
$smarty->assign('pagename', $news['title']);
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'index');
$smarty->assign('news', $news);
$smarty->display('pages/viewnews.tpl');

?>