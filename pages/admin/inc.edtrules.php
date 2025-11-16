<?php

/*
	Light Engine 1.0

	File: inc.edtrules.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.18.2017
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

// Проверим, что форма была отправлена
$sent = isset($_POST['form']);

// Пользователь отправил форму
if ($sent)
{
	// Массив с ошибками валидации
	$error = array();

	// Текст правил
	$text = trim($_POST['text']);

	// Текущее время
	$time = time();


	// Проверяем тест правил
	if (empty($text))
	{
		$error[] = 'You have not entered text of rules!';
	}


	// Обновляем правила
	if (count($error) == 0)
	{
		// Проверим, что у нас есть 1 запись в таблице
		$query = $light_db->query('SELECT COUNT(*) as test FROM rules WHERE id=1');
		$row = $query->fetch(PDO::FETCH_OBJ);
		
		// Запись правил есть
		if ($row->test == 1)
		{
			// Подготавливаем запрос
			$dbh = $light_db->prepare('UPDATE rules SET text=?, time=? WHERE id=1');
			$dbh->bindParam(1, $text);
			$dbh->bindParam(2, $time);

			// Выполняем запрос
			$dbh->execute();
		}
		else // Записи правил нет
		{
			// Подготавливаем запрос
			$id = 1;
			$dbh = $light_db->prepare('INSERT INTO rules (id, text, time) VALUES (?, ?, ?)');
			$dbh->bindParam(1, $id);
			$dbh->bindParam(2, $text);
			$dbh->bindParam(3, $time);

			// Выполняем запрос
			$dbh->execute();
		}
	}

	// Обновляем форму
	$rules = array(
		'text' => trim($text),
		'time' => date('H:i:s m/d/Y', $time),
	);

	// Передаем в шаблон список ошибок
	$smarty->assign('error', $error);
}
else
{
	// Выведем правила
	$query = $light_db->query('SELECT text, time FROM rules WHERE id=1');
	$row = $query->fetch(PDO::FETCH_OBJ);

	// Правила
	$rules = array(
		'text' => trim($row->text),
		'time' => date('H:i:s m/d/Y', $row->time),
	);
}

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=admin', 'caption' => 'Administration'),
	array('url' => '', 'caption' => 'Edit rules'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Edit rules');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'edtrules');
$smarty->assign('rules', $rules);
$smarty->assign('sent', $sent);
$smarty->display('pages/admin/edtrules.tpl');

?>