<?php

/*
	Light Engine 1.0

	File: inc.listdonwload.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.19.2017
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

// Выведем список загрузок
$downloads = array();
$query = $light_db->query('SELECT id, title, size FROM downloads ORDER BY time DESC');

$n = 0;
while ($row = $query->fetch(PDO::FETCH_OBJ))
{
	$downloads[] = array(
		'n' => ++$n,
		'id' => $row->id,
		'title' => $row->title,
		'size' => GetFileSize($row->size),
	);
}

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=admin', 'caption' => 'Administration'),
	array('url' => '', 'caption' => 'Downloads'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Downloads');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'edtdownloads');
$smarty->assign('downloads', $downloads);
$smarty->display('pages/admin/listdownload.tpl');
?>