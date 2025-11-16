<?php

/*
	Light Engine 1.2

	File: inc.delcategory.php
	Author: V3ct0r from PkoDEV.NET
	Date: 05.16.2020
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
$cat_id = GET_Integer('id');

// Подготовим запрос
$dbh = $light_db->prepare('SELECT COUNT(*) as exist FROM news_categories WHERE id=?');
$dbh->bindParam(1, $cat_id);

// Выполняем запрос
$dbh->execute();

// Получаем результат
$row = $dbh->fetchObject();

// Список ошибок валидации
$error = array();

// Проверяем файл в базе данных
if ($row->exist != 1)
{
	$error[] = 'The news category not found or was deleted!';
}
else
{
	// Проверим, что нет новостей
	$dbh = $light_db->prepare('SELECT COUNT(*) as number FROM news WHERE cat_id=?');
	$dbh->bindParam(1, $cat_id);
	
	// Выполняем запрос
	$dbh->execute();
	
	// Получим число новостей
	$news_number = $dbh->fetchObject()->number;
	if ($news_number > 0)
	{
		$error[] = sprintf('You can\'t delete the category, since it used by %d news!', $news_number);
	}
	else
	{
		// Получим имя файла
		$dbh = $light_db->prepare('SELECT name FROM news_categories WHERE id=?');
		$dbh->bindParam(1, $cat_id);

		// Выполняем запрос
		$dbh->execute();
		$row = $dbh->fetchObject();
		$smarty->assign('category_name', $row->title);

		// Удаляем файл
		$dbh = $light_db->prepare('DELETE FROM news_categories WHERE id=?');
		$dbh->bindParam(1, $cat_id);
		$dbh->execute();
	}
}

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=admin', 'caption' => 'Administration'),
	array('url' => 'index.php?act=listnews', 'caption' => 'News'),
	array('url' => '', 'caption' => 'Delete news category'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Delete news category');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'edtnews');
$smarty->assign('error', $error);
$smarty->display('pages/admin/delcategory.tpl');
?>