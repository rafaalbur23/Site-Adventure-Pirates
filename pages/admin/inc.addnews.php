<?php

/*
	Light Engine 1.0

	File: inc.addnews.php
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
	// Заполняем список категорий
	$categories[] = array(
		'id' => $row->id,
		'name' => $row->name,
	);
}

// Удаляем запрос
$dbh = null;

// Была ли отправлена форма
$sent = isset($_POST['form']);

// Пользователь отправил форму
if ($sent)
{
	// Массив с ошибками валидации
	$error = array();


	// Название Новость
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

	// Добавляем файл в базу данных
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
			$dbh = $light_db->prepare('INSERT INTO news (title, text, time, cat_id) VALUES (?,?,?,?)');
			$dbh->bindParam(1, $title);
			$dbh->bindParam(2, $text);
			$dbh->bindParam(3, $time);
			$dbh->bindParam(4, $cat_id);

			// Выполняем запрос
			$dbh->execute();
		}
		else
		{
			$error[] = 'News category not found!';
		}
	}

	// Отдаем в шаблон список ошибок
	$smarty->assign('error', $error);
}


// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=admin', 'caption' => 'Administration'),
	array('url' => 'index.php?act=listnews', 'caption' => 'News'),
	array('url' => '', 'caption' => 'Publish the news'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Publish the news');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'edtnews');
$smarty->assign('sent', $sent);
$smarty->assign('categories', $categories);
$smarty->display('pages/admin/addnews.tpl');
?>