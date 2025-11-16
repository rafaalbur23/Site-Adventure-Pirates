<?php

/*
	Light Engine 1.0

	File: inc.edtdatabase.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.25.2017
*/

if(!defined('lightengine'))
{
	die('What are you doing here?');
}

// Получаем параметры фильтра
$filter = array(
	'item_name' => GET_String('item_name', ''),
	'item_level_from' => GET_Integer('item_lvl_from', 0),
	'item_level_to' => GET_Integer('item_lvl_to', 100),
	'item_type_id' => GET_Integer('item_type', 0),
	'item_job_id' => GET_Integer('item_job', -1),
	'item_race_id' => GET_Integer('item_race', -1),
	'cha_name' => '',
	'cha_level_from' => 0,
	'cha_level_to' => 100,
);

// Отдаем параметры фильтра в шаблон
$smarty->assign('filters', $filter);

// Создаем пагинацию
$pagination = CreatePagination(GET_Integer('page'), $sage->getItemNumber($filter), 20);

// Получим список предметов
$items = $sage->getItemList($pagination['page_size'], $pagination['page_start'], $filter);

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=database', 'caption' => 'Game database'),
	array('url' => '', 'caption' => 'Items'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Items list');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'database');
$smarty->assign('selected_db', 'items');
$smarty->assign('pagination', $pagination);
$smarty->assign('items', $items);
$smarty->assign('item_types', $sage->getItemTypeList());
$smarty->display('pages/database/database.tpl');
?>