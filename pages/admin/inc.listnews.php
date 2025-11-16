<?php

/*
	Light Engine 1.0

	File: inc.listnews.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.21.2017
*/

if(!defined('lightengine'))
{
	die('What are you doing here?');
}

// Проверим, что пользователь администратор
if (!$auth->getIsAdmin())
{
	header('location: index.php?act=404');
	return;
}

// Получаем список категорий
$categories = array();
$dbh = $light_db->query('SELECT * FROM news_categories ORDER BY id ASC');

// Формируем список категорий
while ($row = $dbh->fetchObject())
{
	// Получим число новостей из данной категории
	$dbh_row = $light_db->query('SELECT COUNT(*) AS number FROM news WHERE cat_id=?');
	$dbh_row->bindParam(1, $row->id);
	
	// Выполняем запрос
	$dbh_row->execute();
	
	// Выполняем запрос
	$count = $dbh_row->fetchObject()->number;
	
	// Удаляем запрос
	$dbh_row = null;
	
	// Заполняем список категорий
	$categories[] = array(
		'id' => $row->id,
		'name' => $row->name,
		'news' => $count,
	);
}

// Получаем список новостей
$news = array();
$dbh = $light_db->query('SELECT n.id AS id, n.title AS title, n.time AS time, c.name AS category FROM news AS n LEFT JOIN news_categories AS c ON (n.cat_id = c.id) ORDER BY time DESC');

// Номер новости
$n = 0;

// Заполнем список новостей
while ($row = $dbh->fetchObject())
{
	$news[] = array(
		'n' => ++$n,
		'id' => $row->id,
		'title' => $row->title,
		'category' => $row->category,
		'time' => date('H:i m/d/Y', $row->time),
	);
}


// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=admin', 'caption' => 'Administration'),
	array('url' => '', 'caption' => 'News'),
);

// Отображаем страницу
$smarty->assign('pagename', 'News');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'edtnews');
$smarty->assign('news', $news);
$smarty->assign('categories', $categories);
$smarty->display('pages/admin/listnews.tpl');
?>