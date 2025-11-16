<?php

/*
	Light Engine 1.0

	File: inc.adddownload.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.13.2017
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
	$title = POST_String('title');

	// Описание файла
	$description = trim($_POST['description']);

	// Размер файла
	$size = POST_String('size');

	// Ссылка
	$url = POST_String('url');


	// Проверяем название файла
	if (empty($title))
	{
		$error[] = 'You have not entered a file name!';
	}

	// Проверяем размер файла
	if (empty($size))
	{
		$error[] = 'You have not entered a file size!';
	}
	else
	{
		if(!ctype_digit($size))
		{
			$error[] = 'You entered an incorrect file size!';
		}
	}

	// Проверяем ссылку
	if (empty($url))
	{
		$error[] = 'You did not provide a link to the file!';
	}


	// Добавляем файл в базу данных
	if (count($error) == 0)
	{
		// Текущее время
		$time = time();

		// Подготавливаем запрос
		$dbh = $light_db->prepare('INSERT INTO downloads (title, description, size, url, time) VALUES (?,?,?,?,?)');

		$dbh->bindParam(1, $title);
		$dbh->bindParam(2, $description);
		$dbh->bindParam(3, $size);
		$dbh->bindParam(4, $url);
		$dbh->bindParam(5, $time);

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
	array('url' => 'index.php?act=listdownload', 'caption' => 'Downloads'),
	array('url' => '', 'caption' => 'Add file'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Add file');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'edtdownloads');
$smarty->assign('sent', $sent);
$smarty->display('pages/admin/adddownload.tpl');
?>