<?php

/*
	Light Engine 1.0

	File: inc.viewitem.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.26.2017
*/

if(!defined('lightengine')) {
	die('What are you doing here?');
}


// Получим ID монстра
$cha_id = GET_Integer('id');

// Получим монстра из базы
try
{
	// Получаем по ID...
	$character = $sage->getMonster($cha_id);
	
	// Установим персонажу ссылку на картинку
	//  с его изображением
	$character['pic_url'] = sprintf($config['sage_cha_pic_url'], $character['id']);
}
catch (Exception $e)
{
	header('location: index.php?act=404');
	return;
}

// Параметры фильтра поиска по базе
$filter = array(
	'cha_name' => '',
	'cha_level_from' => 0,
	'cha_level_to' => 100,
	'item_name' => '',
	'item_level_from' => 0,
	'item_level_to' => 100,
	'item_type_id' => 0,
	'item_job_id' => -1,
	'item_race_id' => -1,
);

// Отдаем параметры фильтра в шаблон
$smarty->assign('filters', $filter);

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=items', 'caption' => 'Game database'),
	array('url' => 'index.php?act=monsters', 'caption' => 'Monsters'),
	array('url' => '', 'caption' => $character['name']),
);

// Отображаем страницу
$smarty->assign('pagename', $character['name']);
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'database');
$smarty->assign('selected_db', 'monsters');
$smarty->assign('character', $character);
$smarty->assign('item_types', $sage->getItemTypeList());
$smarty->display('pages/database/viewmonster.tpl');

?>