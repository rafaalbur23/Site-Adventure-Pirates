<?php

/*
	Light Engine 1.1

	File: inc.stalls.php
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

// Проверим, что нет ошибок
if ($ok == true)
{
	// Отдаем в шаблон число ларьков онайлн
	$smarty->assign('online', count($stalls['data']));
	
	// Получим название предмета
	$search = GET_String('search');
	
	// Кладем название предмета в шаблон
	$smarty->assign('search', $search);
	
	// Проверим, что пользователь ввел название предмета
	if (empty($search) == false)
	{
		// Применим фильтр
		$new_data = array();
		
		// Ищем предмет
		foreach ($stalls['data'] as $stall)
		{
			foreach($stall['items'] as $item)
			{
				// Ищем текст в названии предмета
				if (strripos($item['name'], $search) !== false)
				{
					// Предмет найден!
					$new_data[] = $stall;
					break;
				}
			}
		}
		
		// Заменяем старый массив на отфильтрованный
		$stalls['data'] = $new_data;
	}
	
	// Создаем пагинацию
	$pagination = CreatePagination(
		GET_Integer('page'), 
		count($stalls['data']),
		$config['stall_monitoring']['page_size']
	);
	
	// Сформируем массив со списком ларьков
	$data = array_slice(
		$stalls['data'], 
		$pagination['page_start'], 
		$pagination['page_size']
	);

	// Отдаем пагинацию в шаблон
	$smarty->assign('pagination', $pagination);
	
	// Отдаем в шаблон число найденных ларьков
	$smarty->assign('number', count($stalls['data']));
	
	// Список ларьков
	$list = array();
	
	// Сформируем данные для шаблона
	foreach ($data as $stall)
	{
		// Сформируем список предметов
		$items = array();
		foreach ($stall['items'] as $item)
		{
			// Кладем очередной предмет в список
			$items[] = array(
				'name' => $item['name'],
				'icon' => $item['icon'],
				'number' => $item['number'],
			);
		}
		
		// Кладем очередной ларек в список
		$list[] = array(
			'id' => $stall['id'],
			'name' => $stall['name'],
			'player' => $stall['cha_name'],
			'map' => getMapName($stall['map']),
			'x' => $stall['pos_x'],
			'y' => $stall['pos_y'],
			'items' => $items,
		);
	}
	
	// Отдаем в шаблон список ларьков
	$smarty->assign('stalls', $list);
	
	
	// Получим время кеша
	$cache_time = $config['stall_monitoring']['cache_time'];
	
	// Единицы измерения времени
	$uint_time = 'second(s)';
	
	// Получим интервал
	if ($cache_time >= 3600)
	{
		$cache_time = ceil($cache_time / 3600);
		$uint_time = 'hour(s)';
	}
	else
	{
		if ($cache_time >= 60)
		{
			$cache_time = ceil($cache_time / 60);
			$uint_time = 'minutes(s)';	
		}
	}
	
	// Интервал обновления
	$smarty->assign(
		'interval_time',
		sprintf(
			'%d %s',
			$cache_time,
			$uint_time
		)
	);
	
	// Время обновления
	$smarty->assign(
		'update_time',
		date(
			'H:i:s m/d/y',
			$stalls['time']
		)
	);
	
	
}

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => '', 'caption' => 'Trade stalls'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Trade stalls');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'stalls');
$smarty->display('pages/stalls/stalls.tpl');

?>