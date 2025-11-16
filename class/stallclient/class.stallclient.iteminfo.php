<?php

/*
	Light Engine 1.1

	File: class.stallclient.iteminfo.php
	Author: V3ct0r from PkoDEV.NET
	Date: 05.10.2020
*/

if(!defined('lightengine'))
{
	die('What are you doing here?');
}

// Класс для получения информации о предметах
class StallItemInfo implements IItemInfo
{
	// Объект базы данных
	private $sage_db;
	
	// Конструктор
	public function __construct($sage_db)
	{
		// Установим объект для работы с базой данных
		$this->sage_db = $sage_db;
	}
	
	// Получить предмет по ID
	public function get_item_info($id) : StallClientItem
	{
		// Создаем объект предмета
		$iteminfo = new StallClientItem();
		
		// Получим предмет из базы
		try
		{
			// Получим предмет из базы
			$item = $this->sage_db->getItem($id);
			
			// Установим поля предмета
			$iteminfo->name = $item['name'];
			$iteminfo->icon = $item['icon'];
			$iteminfo->description = $item['description'];
		}
		catch (Exception $e)
		{
			// Предмет не найден!
		}	
		
		// Отдаем предмет
		return $iteminfo;
	}
};
?>