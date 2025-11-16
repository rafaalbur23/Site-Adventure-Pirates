<?php

/*
	Light Engine 1.2

	File: inc.addcategory.php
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

// Была ли отправлена форма
$sent = isset($_POST['form']);

// Пользователь отправил форму
if ($sent)
{
	// Массив с ошибками валидации
	$error = array();

	// Название файла
	$name = POST_String('name');

	// Проверяем название файла
	if (empty($name))
	{
		$error[] = 'You have not entered category name!';
	}
	// Добавляем файл в базу данных
	if (count($error) == 0)
	{
		// Текущее время
		$time = time();

		// Подготавливаем запрос
		$dbh = $light_db->prepare('INSERT INTO news_categories (name) VALUES (?)');

		$dbh->bindParam(1, $name);

		// Выполняем запрос
		$dbh->execute();
	}

	// Отдаем в шаблон список ошибок
	$smarty->assign('error', $error);
}

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=admin', 'caption' => 'Administration'),
	array('url' => 'index.php?act=listnews', 'caption' => 'News'),
	array('url' => '', 'caption' => 'Add news category'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Add news category');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'edtnews');
$smarty->assign('sent', $sent);
$smarty->display('pages/admin/addcategory.tpl');
?>