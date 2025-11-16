<?php

/*
	Light Engine 1.1

	File: class.stallclient.cache.php
	Author: V3ct0r from PkoDEV.NET
	Date: 05.10.2020
*/

if(!defined('lightengine'))
{
	die('What are you doing here?');
}

// Класс для кеширования данных от сервера ларьков
class StallCache implements ICache
{
	// Название файла кэша
	private $cache_name;
	
	// Объект для кэширование
	private $cache;
	
	// Конструктор
	public function __construct($cache_name, $cache)
	{
		// Запомним название файла кэша
		$this->cache_name = $cache_name;
		
		// Установим объект для кэша
		$this->cache = $cache;
	}
	
	// Проверить, что ларьке есть в кеше
	public function is_cached() : bool
	{	
		// Очистим кэщ
		$this->cache->setCache($this->cache_name)->eraseExpired();
		
		// Проверим, что кэш ларьков не истек
		return $this->cache->isCached($this->cache_name) == true;
	}
	
	// Получить ларьки из кеша
	public function get_stalls() : array
	{
		return $this->cache->retrieve($this->cache_name);
	}
	
	// Кэшировать ларьки
	public function set_stalls($stalls, $time) : void
	{
		$this->cache->store($this->cache_name, $stalls, $time);
	}
};

?>