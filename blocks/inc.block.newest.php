<?php

/*
	Light Engine 1.0

	File: inc.block.newest.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.22.2017
*/

// Есть ли персонаж в базе данных
$find = true;

// Проверим последнего созданного персонажа в кэше
$cache->setCache('strongest')->eraseExpired();;
if (!$cache->isCached('newest_cha'))
{
	// Получим количество персонажей
	$sql = 'SELECT COUNT(c.cha_id) AS number FROM character AS c LEFT JOIN account AS a ON (a.act_id = c.act_id) WHERE ((c.delflag = 0)' . ( ($config['rank']['show_gm']) ? '' : ' AND (a.gm = 0)') . ')';
	
	// Выполняем запрос
	$query = $game_db->query($sql);

	// Получаем результат
	$row = $query->fetchObject();

	// Получаем персонажа, если он найден
	if ($row->number > 0)
	{
		// SQL запрос на получение богайтешего персонажа
		$sql = 'SELECT TOP 1 c.cha_name, c.icon, c.operdate FROM character AS c LEFT JOIN account AS a ON (a.act_id = c.act_id) WHERE ((c.delflag = 0) ' . ( ($config['rank']['show_gm']) ? '' : 'AND (a.gm = 0)') . ') ORDER BY c.operdate DESC';

		// Выполняем запрос
		$query = $game_db->query($sql);

		// Получаем результат
		$row = $query->fetchObject();

		// Заполняем массив с персонажем
		$character = array(
			'name' => $row->cha_name,
			'race' => getRaceById($row->icon),
			'image' => getChaImage($row->icon, 0),
			'create_time' => date('H:i m/d/Y', strtotime(trim($row->operdate))),
		);

		// Запоминаем персонажа в кэше
		$cache->store('newest_cha', $character, 300);
	}
	else
	{
		$find = false;
	}
}
else
{
	// Получаем персонажа из кэша
	$character = $cache->retrieve('newest_cha');
}

// Найден ли персонаж
$smarty->assign('newest_find', $find);

// Передаем персонажа в шаблон
if ($find)
{
	$smarty->assign('newest_cha', $character);
}

?>