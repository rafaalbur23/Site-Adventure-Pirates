<?php

/*
	Light Engine 1.0

	File: inc.block.strongest.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.21.2017
*/

// Есть ли персонаж в базе данных
$find = true;

// Проверим сильнейшего персонажа в кэше
$cache->setCache('strongest')->eraseExpired();;
if (!$cache->isCached('strongest_cha'))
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
		// SQL запрос на получение сильнейшего персонажа
		$sql = 'SELECT TOP 1 c.cha_name, c.icon, c.degree, c.job FROM character AS c LEFT JOIN account AS a ON (a.act_id = c.act_id) WHERE ((c.delflag = 0) ' . ( ($config['rank']['show_gm']) ? '' : 'AND (a.gm = 0)') . ') ORDER BY CASE WHEN (c.exp < 0) THEN (c.exp+4294967296) ELSE c.exp END DESC';

		// Выполняем запрос
		$query = $game_db->query($sql);

		// Получаем результат
		$row = $query->fetchObject();

		// Заполняем массив с персонажем
		$character = array(
				'name' => $row->cha_name,
				'race' => getRaceById($row->icon),
				'job' => getJob($row->job),
				'level' => $row->degree,
				'image' => getChaImage($row->icon, getJobIdByName($row->job)),
		);

		// Запоминаем персонажа в кэше
		$cache->store('strongest_cha', $character, $config['rank']['strongest']['update_time']);
	}
	else
	{
		// Персонаж не найден
		$find = false;
	}
}
else
{
	// Получаем персонажа из кэша
	$character = $cache->retrieve('strongest_cha');
}


// Найден ли персонаж
$smarty->assign('strongest_find', $find);

// Передаем персонажа в шаблон
if ($find)
{
	$smarty->assign('strongest_cha', $character);
}

?>