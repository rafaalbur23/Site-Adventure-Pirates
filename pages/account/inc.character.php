<?php

/*
	Light Engine 1.0

	File: inc.character.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.13.2017
*/

if(!defined('lightengine'))
{
	die('What are you doing here?');
}

// Проверяем, что пользователь авторизовался
if (!$auth->getLoggedIn())
{
	header('location: index.php?act=404');
	return;
}

// Получаем ID персонажа
$cha_id = isset($_GET['cha_id']) ? intval($_GET['cha_id']) : 0;

// Получаем ID аккаунта
$act_id = $auth->getActId();

// Проверяем, что персонаж принадлежит аккаунту
$dbh = $game_db->prepare('SELECT COUNT(cha_id) as has FROM character WHERE act_id=? AND cha_id=?');

// Подготавливаем запрос
$dbh->bindParam(1, $act_id);
$dbh->bindParam(2, $cha_id);

// Выполняем запрос
$dbh->execute();

// Получаем результат
$row = $dbh->fetchObject();

// Проверяем принадлежность персонажа аккаунту
if ($row->has != 1)
{
	// Персонаж не принадлежит данному аккаунту
	header('location: index.php?act=404');
	return;
}


// Получаем список персонажей
$dbh = $game_db->prepare('SELECT c.cha_id, c.cha_name, c.icon, c.mem_addr, c.job, c.degree, c.delflag, c.deldate, c.birth, c.operdate, c.str, c.dex, c.agi, c.con, c.sta, c.ap, c.map, c.map_x, c.map_y, c.skillbag, c.tp, c.live_tp, g.guild_name, g.leader_id FROM character AS c LEFT JOIN guild AS g ON (c.guild_id = g.guild_id AND g.leader_id > 0) WHERE cha_id=?');
$dbh->bindParam(1, $cha_id);

// Выполняем запрос
$dbh->execute();

// Получаем результат
$row = $dbh->fetchObject();
$job = trim($row->job);
$icon = intval($row->icon);
$guild_name = trim($row->guild_name);

// Умения персонажа
$skills_life = array();
$skills_attack = array();
$skills_special = array();

// Разбираем строку с умениями персонажа
$raw = explode(';', $row->skillbag);
for ($i = 1; $i < count($raw) - 1; $i++)
{
	// Разбиваем подстроки еще раз
	// ID, Уровень
	$raw_skill = explode(',', $raw[$i]);

	// Получим ID и уровень умения
	$id = intval($raw_skill[0]);
	$level = intval($raw_skill[1]);

	// Добавим умение в соотвествующий список
	try
	{
		// Получим описание умения из базы данных 
		$skill_info = $sage->getSkillById($id);
		// Проверим, что умение отображается
		if (!$skill_info->isVisible())
		{
			continue;
		}

		// Определим тип умения
		switch ($skill_info->getType())
		{
			// Мирный
			case 0:
				$skill_list = &$skills_life;
				break;

			// Боевой
			case 1:
				$skill_list = &$skills_attack;
				break;

			// Особый
			case 2:
				$skill_list = &$skills_special;
				break;
		}

		// Добавляем умение в соотвествющий список
		$skill_list[] = array(

			'id' => $id,
			'level' => $level,
			'name' => $skill_info->getName(),
			'description' => $skill_info->getDescription(),
			'icon' => $skill_info->getIcon(),

		);
	}
	catch (Exception $e)
	{
		continue;
	}
}


$character = array(
		'id'      => intval($row->cha_id),
		'name'    => trim($row->cha_name),
		'icon'    => getRaceById($icon),
		'online'  => boolval($row->mem_addr),
		'job'     => getJob($job),
		'level'   => intval($row->degree),
		'image'   => getChaImage($icon, getJobIdByName($job)),
		'delflag' => boolval($row->delflag),
		'deldate' => date('H:i m/d/Y', strtotime(trim($row->deldate))),
		'guild_name' => empty($guild_name) ? 'No guild' : $guild_name,
		'guild_leader' => ($row->cha_id == $row->leader_id),
		'birth_city' => getBirthCity(trim($row->birth)),
		'create_time' => date('H:i m/d/Y', strtotime(trim($row->operdate))),
		'str' => intval($row->str),
		'con' => intval($row->con),
		'agi' => intval($row->agi),
		'acc' => intval($row->dex),
		'spr' => intval($row->sta),
		'ap' => intval($row->ap),
		'map' => getMapName(trim($row->map)),
		'map_x' => floor(intval($row->map_x) / 100),
		'map_y' => floor(intval($row->map_y) / 100),
		'tp' => intval($row->tp),
		'live_tp' => intval($row->live_tp),
		'skills' => array(
			'life' => $skills_life,
			'attack' => $skills_attack,
			'special' => $skills_special,
		),

);

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=account', 'caption' => 'My account'),
	array('url' => 'index.php?act=characters', 'caption' => 'My characters'),
	array('url' => '', 'caption' => $character['name']),
);

// Отображаем страницу
$smarty->assign('pagename', $character['name']);
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'characters');
$smarty->assign('character', $character);
$smarty->display('pages/account/character.tpl');

?>