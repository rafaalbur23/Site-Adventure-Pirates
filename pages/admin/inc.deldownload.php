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

// Проверим ID файла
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

// Список ошибок валидации
$error = array();

// Проверяем файл в базе данных
if ($row->exist != 1)
{
	$error[] = 'File not found or was deleted!';
}
else
{
	// Получим имя файла
	$dbh = $light_db->prepare('SELECT title FROM downloads WHERE id=?');
	$dbh->bindParam(1, $download_id);

	// Выполняем запрос
	$dbh->execute();
	$row = $dbh->fetchObject();
	$smarty->assign('name', $row->title);

	// Удаляем файл
	$dbh = $light_db->prepare('DELETE FROM downloads WHERE id=?');
	$dbh->bindParam(1, $download_id);
	$dbh->execute();
}

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=admin', 'caption' => 'Administration'),
	array('url' => 'index.php?act=listdownload', 'caption' => 'Downloads'),
	array('url' => '', 'caption' => 'Delete file'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Delete file');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'edtdownloads');
$smarty->assign('error', $error);
$smarty->display('pages/admin/deldownload.tpl');
?>