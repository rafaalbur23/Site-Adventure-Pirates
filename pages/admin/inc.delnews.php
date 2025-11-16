<?php

/*
	Light Engine 1.0

	File: inc.delnews.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.21.2017
*/

if(!defined('lightengine'))
{
	die('What are you doing here?');
}

// Проверяем, что пользователь авторизовался
if (!$auth->getIsAdmin())
{
	header('location: index.php?act=404');
	return;
}

// Проверим ID новости
if (!isset($_GET['id']))
{
	header('location: index.php?act=404');
	return;
}

// Получаем ID новости
$news_id = GET_Integer('id');

// Подготовим запрос
$dbh = $light_db->prepare('SELECT COUNT(*) as exist FROM news WHERE id=?');
$dbh->bindParam(1, $news_id);

// Выполняем запрос
$dbh->execute();

// Получаем результат
$row = $dbh->fetchObject();

// Список ошибок валидации
$error = array();

// Проверяем файл в базе данных
if ($row->exist != 1)
{
	$error[] = 'The news not found or was deleted!';
}
else
{
	// Получим имя файла
	$dbh = $light_db->prepare('SELECT title FROM news WHERE id=?');
	$dbh->bindParam(1, $news_id);

	// Выполняем запрос
	$dbh->execute();
	$row = $dbh->fetchObject();
	$smarty->assign('news_title', $row->title);

	// Удаляем файл
	$dbh = $light_db->prepare('DELETE FROM news WHERE id=?');
	$dbh->bindParam(1, $news_id);
	$dbh->execute();
}


// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=admin', 'caption' => 'Administration'),
	array('url' => 'index.php?act=listnews', 'caption' => 'News'),
	array('url' => '', 'caption' => 'Delete news'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Delete news');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'edtnews');
$smarty->assign('error', $error);
$smarty->display('pages/admin/delnews.tpl');
?>