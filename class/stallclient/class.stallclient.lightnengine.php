<?php

/*
	Light Engine 1.1

	File: class.stallclient.lightengine.php
	Author: V3ct0r from PkoDEV.NET
	Date: 05.10.2020
*/

if(!defined('lightengine'))
{
	die('What are you doing here?');
}

require_once(BASE_PATH . 'class' . DIRECTORY_SEPARATOR . 'stallclient' . DIRECTORY_SEPARATOR . 'class.stallclient.php');
require_once(BASE_PATH . 'class' . DIRECTORY_SEPARATOR . 'stallclient' . DIRECTORY_SEPARATOR . 'class.stallclient.iteminfo.php');
require_once(BASE_PATH . 'class' . DIRECTORY_SEPARATOR . 'stallclient' . DIRECTORY_SEPARATOR . 'class.stallclient.cache.php');

// Класс для работы с мониторингом сервера ларьков
class StallClientLightengine extends StallClient
{
	// Конструктор
	public function __construct($config)
	{
		parent::__construct(
			$config['host'], 
			$config['port'],
			$config['key'],
			$config['cache_time']
		);
	}
};

// Создаем объект клиента для мониторинга сервера ларьков
$stall_client = new StallClientLightengine($config['stall_monitoring']);

// Устанавливаем объект для кеширования
$stall_client->set_cache_obj(new StallCache('stall_monitoring', $cache));

// Устанавливаем объект для работы с базой данных предметов
$stall_client->set_iteminfo_obj(new StallItemInfo($sage));

?>