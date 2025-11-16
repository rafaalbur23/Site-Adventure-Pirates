<?php

/*
	Light Engine 1.0

	File: inc.monsters.php
	Author: V3ct0r from PkoDEV.NET
	Date: 05.02/2019
*/

if(!defined('lightengine'))
{
	die('What are you doing here?');
}

// Получаем параметры фильтра
$filter = array(
	'cha_name' => GET_String('cha_name', ''),
	'cha_level_from' => GET_Integer('cha_lvl_from', 0),
	'cha_level_to' => GET_Integer('cha_lvl_to', 100),
	'item_name' => '',
	'item_level_from' => 0,
	'item_level_to' => 100,
	'item_type_id' => 0,
	'item_job_id' => -1,
	'item_race_id' => -1,
);

// Отдаем параметры фильтра в шаблон
$smarty->assign('filters', $filter);

// Создаем пагинацию
$pagination = CreatePagination(GET_Integer('page'), $sage->getMonsterNumber($filter), 20);

// Получим список монстров
$monsters = $sage->getMonsterList($pagination['page_size'], $pagination['page_start'], $filter);

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=items', 'caption' => 'Game database'),
	array('url' => '', 'caption' => 'Monsters'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Monsters list');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'database');
$smarty->assign('selected_db', 'monsters');
$smarty->assign('pagination', $pagination);
$smarty->assign('monsters', $monsters);
$smarty->assign('item_types', $sage->getItemTypeList());
$smarty->display('pages/database/monsters.tpl');
?>