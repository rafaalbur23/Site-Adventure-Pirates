<?php

/*
	Light Engine 1.1

	File: inc.viewstall.php
	Author: V3ct0r from PkoDEV.NET
	Date: 05.09.2020
*/

if(!defined('lightengine'))
{
	die('What are you doing here?');
}

// Проверим, что расширение включено
if ($config['stall_monitoring']['enabled'] == false)
{
	die('Extension is disabled!');
}

// Отдаем в шаблон пустую строку поиска
$smarty->assign('search', '');

// Признак ошибки
$ok = true;

// Получаем список ларьков от сервера
try
{
	$stalls = $stall_client->get_stall_list();
}
catch(StallClientException $e)
{
	// Установим флаг ошибки
	$ok = false;
	
	// Получим текст ошибки
	switch ($e->getCode())
	{
		case StallClientErrorCode::ERROR_CONNECT:
			$smarty->assign('error', 'Can\'t connect to server!');
			break;
			
		case StallClientErrorCode::ERROR_ANSWER:
		case StallClientErrorCode::ERROR_INVALID:
			$smarty->assign('error', 'An error occurred on server!');
			break;
	}
}

// Признак что ларек найден
$found = false;
	
// Проверим, что нет ошибок
if ($ok == true)
{
	// Получим ID ларька
	$id = GET_Integer('id');
	
	// Проверим ID
	if ($id == 0)
	{
		// Пользователь не указал ID
		header('location: index.php?act=404');
		return;
	}

	// Ларек
	$stall = array();
	
	// Ищем ларек в списке
	foreach ($stalls['data'] as $data)
	{
		if ($data['id'] == $id)
		{
			// Ларек найден!
			$found = true;
			$stall = $data;
			break;
		}
	}
	
	// Проверим, что ларек найден
	if ($found == false)
	{
		// Неизвестеный ID ларька
		header('location: index.php?act=404');
		return;
	}
	
	// Установим название карты
	$stall['map'] = getMapName($stall['map']);
	
	// Время работы
	$stall['working_time'] = date('H\h i\m s\s', time() - $stall['create_time']);
	
	// Установим время открытия
	$stall['create_time'] = date('H:i:s m/d/y', $stall['create_time']);
	
	// Время обновления
	$stall['update_time'] = date('H:i:s m/d/y', $stalls['time']);
	
	// Всего предметов
	$total_items = 0;
	
	// Всего денег 
	$total_price = 0;
	
	// Установим разряды стоимости каждого предмета
	foreach ($stall['items'] as &$item)
	{
		// Считаем деньги
		$total_price += $item['price'];
		
		// Считаем предметы
		$total_items += $item['number'];
		
		// Форматируем стоимость предмета
		$item['price'] = number_format(
			$item['price'], 
			0, 
			'', 
			' '
		);
	}
	
	// Всего предметов
	$stall['total_items'] = number_format(
		$total_items, 
		0, 
		'', 
		' '
	);
	
	// Всего денег 
	$stall['total_price'] = number_format(
		$total_price, 
		0, 
		'', 
		' '
	);
	
	// Всего ячеек
	$stall['total_cells'] = count($stall['items']);

	
	// Отдаем ларек в шаблон
	$smarty->assign('stall', $stall);
}

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=stalls', 'caption' => 'Trade stalls'),
	array('url' => '', 'caption' => ( ($ok == false) ? 'View stall' : $stall['name'] ) ),
);

// Отображаем страницу
$smarty->assign('pagename', ( ($ok == false) ? 'View stall' : $stall['name']) );
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'stalls');
$smarty->display('pages/stalls/viewstall.tpl');

?>