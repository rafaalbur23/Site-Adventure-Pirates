<?php

/*
	Light Engine 1.0

	File: inc.downloads.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.17.2017
*/

if(!defined('lightengine'))
{
	die('What are you doing here?');
}

// Выведем правила
$query = $light_db->query('SELECT text, time FROM rules WHERE id=1');
$row = $query->fetch(PDO::FETCH_OBJ);

// Правила
$rules = array(
	'text' => empty(trim($row->text)) ? 'No rules' : $row->text,
	'time' => date('d.m.Y', $row->time),
);


// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => '', 'caption' => 'Server rules'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Server rules');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'rules');
$smarty->assign('rules', $rules);
$smarty->display('pages/rules.tpl');

?>