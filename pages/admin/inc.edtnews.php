<?php

/*
	Light Engine 1.0

	File: inc.edtnews.php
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

// Проверим, что новость есть в базе данных
if (!isset($_GET['id']))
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
	// Заполняем список категорий
	$categories[] = array(
		'id' => $row->id,
		'name' => $row->name,
	);
}

// Удаляем запрос
$dbh = null;

// Получаем ID файла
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

// Проверяем, что форма была отправлена
$sent = isset($_POST['form']);

// Пользователь отправил форму
if ($sent)
{
	// Массив с ошибками валидации
	$error = array();

	// Название новости
	$title = POST_String('title');

	// Текст новости
	$text = trim($_POST['text']);
	
	// Категория
	$cat_id = POST_Integer('category', -1);


	// Проверяем название файла
	if (empty($title))
	{
		$error[] = 'You have not entered the name of the news!';
	}

	// Проверим категорию
	if ($cat_id == -1)
	{
		$error[] = 'You have not selected a news category!';
	}

	// Обновляем файл в базе данных
	if (count($error) == 0)
	{
		// Ищем категорию в базе данных
		$dbh = $light_db->prepare('SELECT COUNT(*) AS number FROM news_categories WHERE id=?');
		$dbh->bindParam(1, $cat_id);
		
		// Выполняем запрос
		$dbh->execute();

		// Получим категорию
		$number = $dbh->fetchObject()->number;
		
		// Проверим категорию
		if ($number == 1)
		{
		
			// Текущее время
			$time = time();

			// Подготавливаем запрос
			$dbh = $light_db->prepare('UPDATE news SET title=?, text=?, cat_id=? WHERE id=?');

			$dbh->bindParam(1, $title);
			$dbh->bindParam(2, $text);
			$dbh->bindParam(3, $cat_id);
			$dbh->bindParam(4, $news_id);

			// Выполняем запрос
			$dbh->execute();
		}
	}


	$news = array(
			'id' => $news_id,
			'title' => $title,
			'text' => $text,
			'cat_id' => $cat_id
	);

	// Отдаем в шаблон список ошибок
	$smarty->assign('error', $error);
}
else
{
	// Получаем данные файла
	$dbh = $light_db->prepare('SELECT id, title, text, cat_id FROM news WHERE id=?');
	$dbh->bindParam(1, $news_id);

	// Выполняем запрос
	$dbh->execute();

	// Получаем результат
	$row = $dbh->fetchObject();

	$news = array(
		'id' => $row->id,
		'title' => $row->title,
		'text' => $row->text,
		'cat_id' => $row->cat_id
	);
}

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=admin', 'caption' => 'Administration'),
	array('url' => 'index.php?act=listnews', 'caption' => 'News'),
	array('url' => '', 'caption' => 'Edit news'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Edit news');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'edtnews');
$smarty->assign('sent', $sent);
$smarty->assign('news', $news);
$smarty->assign('categories', $categories);
$smarty->display('pages/admin/edtnews.tpl');
?>