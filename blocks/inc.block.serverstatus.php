<?php

/*
	Light Engine 1.0

	File: inc.block.serverstatus.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.21.2017
*/

// Статус сервера
$online = false;

// Проверим, что статус сервера есть в кэше
$cache->setCache('server_status')->eraseExpired();;
if (!$cache->isCached('server_status'))
{
	// Список GM в игре
	$stuff_online = array();

	// Подключаемся к серверу
	$fp = @fsockopen('tcp://' . $config['gateserver']['host'], $config['gateserver']['port'], $errno, $errstr, 3);

	// Удалось подключиться к серверу
	if ($fp) 
	{
		// Сервер онлайн
		$online = true;
		fclose($fp);

		// Получим список GM в игре
		$dbh = $game_db->query('SELECT c.cha_name FROM character AS c LEFT JOIN account AS a ON (c.act_id = a.act_id) WHERE c.mem_addr > 0 AND a.gm > 0');
		$stuff_online = $dbh->fetchAll(PDO::FETCH_OBJ);
	}

	// Соберем список GM в строку
	$n = min(count($stuff_online), 10);
	if ($n > 0)
	{
		$stuff_str = 'GM online: ';
		for ($i = 0; $i < $n; $i++)
		{
			$stuff_str .= '@' . $stuff_online[$i]->cha_name;

			if ($i != ($n - 1)) {
				$stuff_str .= ', ';
			}
			else {
				$stuff_str .= '.';
			}
		}
	}
	else
	{
		$stuff_str = 'No GM online.';
	}

	// Запоминаем состояние в кэше
	$cache->store('server_status', $online, 300);
	$cache->store('server_stuff', $stuff_str, 300);
}
else
{
	$online = $cache->retrieve('server_status');
	$stuff_str = $cache->retrieve('server_stuff');
}


$smarty->assign('server_online', $online);
$smarty->assign('server_time', date('H:i m/d/Y', time()));
$smarty->assign('server_stuff', $stuff_str);
?>