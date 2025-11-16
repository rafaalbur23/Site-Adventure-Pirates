<?php

/*
	Light Engine 1.0

	File: inc.block.richest.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.21.2017
*/

// Есть ли персонаж в базе данных
$find = true;

// Проверим богайтешего персонажа в кэше
$cache->setCache('strongest')->eraseExpired();;
if (!$cache->isCached('richest_cha'))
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
		$sql = 'SELECT TOP 1 c.cha_name, c.icon, c.gd, c.job FROM character AS c LEFT JOIN account AS a ON (a.act_id = c.act_id) WHERE ((c.delflag = 0) ' . ( ($config['rank']['show_gm']) ? '' : 'AND (a.gm = 0)') . ') ORDER BY c.gd DESC';

		// Выполняем запрос
		$query = $game_db->query($sql);

		// Получаем результат
		$row = $query->fetchObject();

		// Заполняем массив с персонажем
		$character = array(
			'name' => $row->cha_name,
			'race' => getRaceById($row->icon),
			'gold' => number_format($row->gd, 0, '.', ' '),
			'image' => getChaImage($row->icon, getJobIdByName($row->job)),
		);

		// Запоминаем персонажа в кэше
		$cache->store('richest_cha', $character, $config['rank']['richest']['update_time']);
	}
	else
	{
		$find = false;
	}
}
else
{
	// Получаем персонажа из кэша
	$character = $cache->retrieve('richest_cha');
}

// Найден ли персонаж
$smarty->assign('richest_find', $find);

// Передаем персонажа в шаблон
if ($find)
{
	$smarty->assign('richest_cha', $character);
}

?>