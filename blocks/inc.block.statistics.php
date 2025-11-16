<?php

/*
	Light Engine 1.0

	File: inc.block.statistics.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.21.2017
*/

// Проверим статистику в кэше
$cache->setCache('server_stats')->eraseExpired();
if (!$cache->isCached('server_stats'))
{
	// SQL запрос на статистику сервера
	$sql = 'SELECT (SELECT COUNT(*) FROM character WHERE delflag=0)  as characters, (SELECT COUNT(*) FROM character WHERE mem_addr>0) AS online, (SELECT COUNT(*) FROM account) AS accounts, (SELECT COUNT(DISTINCT last_ip) FROM account) as users, (SELECT MAX(login_num) FROM stat_log) as max_online';

	// Выполняем запрос
	$query = $game_db->query($sql);

	// Получаем результат
	$row = $query->fetch(PDO::FETCH_OBJ);

	// Создаем массив под статистику
	$current_stats = array(
		'accounts' => $row->accounts,
		'users' => $row->users,
		'characters' => $row->characters,
		'online' => $row->online,
		'max_online' => $row->max_online,
	);

	// Запишем массив в кэш до 00:00
	if (!$cache->isCached('server_stats_start'))
	{
		// Запишем текущую статистику в кэш
		$cache->store( 'server_stats_start', $current_stats, (mktime(24,0,0) - time()) );

		// Начальная статистика равна текущей
		$start_stats = $current_stats;
	}
	else
	{
		// Получим начальную статистику из кеша
		$start_stats = $cache->retrieve('server_stats_start');
	}

	// Вычислим прирост статистики
	$delta = array(
		'accounts' => max($current_stats['accounts'] - $start_stats['accounts'], 0),
		'users' => max($current_stats['users'] - $start_stats['users'], 0),
		'characters' => max($current_stats['characters'] - $start_stats['characters'], 0),
		'online' => max($current_stats['online'] - $start_stats['online'], 0),
		'max_online' => max($current_stats['max_online'] - $start_stats['max_online'], 0),
	);

	// Запоминаем статистику в кэше
	$cache->store('server_stats', $current_stats, 300);
	$cache->store('server_stats_delta', $delta, 300);
}
else
{
	// Получаем статистику из кэша
	$current_stats = $cache->retrieve('server_stats');
	$delta = $cache->retrieve('server_stats_delta');
}

// Передаем статистику в шаблон
$smarty->assign('stats', $current_stats);
$smarty->assign('delta', $delta);

?>