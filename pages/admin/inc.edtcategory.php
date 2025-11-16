<?php

/*
	Light Engine 1.2

	File: inc.edtcategory.php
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

// Проверим, что новость есть в базе данных
if (!isset($_GET['id']))
{
	header('location: index.php?act=404');
	return;
}

// Получаем ID файла
$cat_id = GET_Integer('id');

// Подготовим запрос
$dbh = $light_db->prepare('SELECT COUNT(*) as exist FROM news_categories WHERE id=?');
$dbh->bindParam(1, $cat_id);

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

// Проверяем, что форма была отправлена
$sent = isset($_POST['form']);

// Пользователь отправил форму
if ($sent)
{
	// Массив с ошибками валидации
	$error = array();

	// Название новости
	$name = POST_String('name');

	// Проверяем название файла
	if (empty($name))
	{
		$error[] = 'You have not entered the name of the news category!';
	}


	// Обновляем файл в базе данных
	if (count($error) == 0)
	{
		// Подготавливаем запрос
		$dbh = $light_db->prepare('UPDATE news_categories SET name=? WHERE id=?');
		$dbh->bindParam(1, $name);
		$dbh->bindParam(2, $cat_id);

		// Выполняем запрос
		$dbh->execute();
	}

	$category = array(
			'id' => $cat_id,
			'name' => $name,
	);

	// Отдаем в шаблон список ошибок
	$smarty->assign('error', $error);
}
else
{
	// Получаем данные файла
	$dbh = $light_db->prepare('SELECT id, name FROM news_categories WHERE id=?');
	$dbh->bindParam(1, $cat_id);

	// Выполняем запрос
	$dbh->execute();

	// Получаем результат
	$row = $dbh->fetchObject();

	$category = array(
		'id' => $row->id,
		'name' => $row->name,
	);
}

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=admin', 'caption' => 'Administration'),
	array('url' => 'index.php?act=listnews', 'caption' => 'News'),
	array('url' => '', 'caption' => 'Edit news category'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Edit news category');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'edtnews');
$smarty->assign('sent', $sent);
$smarty->assign('category', $category);
$smarty->display('pages/admin/edtcategory.tpl');
?>