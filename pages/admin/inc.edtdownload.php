<?php
/*
	Light Engine 1.0

	File: inc.edtdownload.php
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

// Проверим, что файл есть в базе данных
if (!isset($_GET['id']))
{
	header('location: index.php?act=404');
	return;
}

// Получаем ID файла
$download_id = GET_Integer('id');

// Подготовим запрос
$dbh = $light_db->prepare('SELECT COUNT(*) as exist FROM downloads WHERE id=?');
$dbh->bindParam(1, $download_id);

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


	// Обновляем файл в базе данных
	if (count($error) == 0)
	{
		// Текущее время
		$time = time();

		// Подготавливаем запрос
		$dbh = $light_db->prepare('UPDATE downloads SET title=?, description=?, size=?, url=? WHERE id=?');

		$dbh->bindParam(1, $title);
		$dbh->bindParam(2, $description);
		$dbh->bindParam(3, $size);
		$dbh->bindParam(4, $url);
		$dbh->bindParam(5, $download_id);

		// Выполняем запрос
		$dbh->execute();
	}


	$download = array(
			'id' => $download_id,
			'title' => $title,
			'description' => $description,
			'size' => $size,
			'url' => $url,
	);

	// Отдаем в шаблон список ошибок
	$smarty->assign('error', $error);
}
else
{
	// Получаем данные файла
	$dbh = $light_db->prepare('SELECT id, title, description, size, url FROM downloads WHERE id=?');
	$dbh->bindParam(1, $download_id);

	// Выполняем запрос
	$dbh->execute();

	// Получаем результат
	$row = $dbh->fetchObject();

	$download = array(
		'id' => $row->id,
		'title' => $row->title,
		'description' => $row->description,
		'size' => $row->size,
		'url' => $row->url,
	);
}

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=admin', 'caption' => 'Administration'),
	array('url' => 'index.php?act=listdownload', 'caption' => 'Downloads'),
	array('url' => '', 'caption' => 'Edit file'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Edit file');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'edtdownloads');
$smarty->assign('sent', $sent);
$smarty->assign('download', $download);
$smarty->display('pages/admin/edtdownload.tpl');
?>