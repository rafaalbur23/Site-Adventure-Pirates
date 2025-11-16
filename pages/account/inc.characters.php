<?php

/*
	Light Engine 1.0

	File: inc.characters.php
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

// Список персонажей
$characters = array();

// Список удаленных персонажей
$deleted = array();

// Получаем список персонажей
$act_id = $auth->getActId();
$dbh = $game_db->prepare('SELECT cha_id, cha_name, icon, mem_addr, job, degree FROM character WHERE act_id=? AND delflag=0');
$dbh->bindParam(1, $act_id);

// Выполняем запрос
$dbh->execute();

// Заполняем список персонажей
while($row = $dbh->fetchObject())
{
	$job = trim($row->job);
	$icon = intval($row->icon);

	$characters[] = array(
			'id'     => intval($row->cha_id),
			'name'   => trim($row->cha_name),
			'icon'   => getRaceById($icon),
			'online' => boolval($row->mem_addr),
			'job'    => getJob($job),
			'level'  => intval($row->degree),
	);
}

// Получим список удаленных персонажей
$dbh = $game_db->prepare('SELECT cha_id, cha_name, icon, job, degree, deldate FROM character WHERE act_id=? AND delflag=1');
$dbh->bindParam(1, $act_id);

// Выполняем запрос
$dbh->execute();

// Заполняем список персонажей
while($row = $dbh->fetchObject())
{
	$job = trim($row->job);
	$icon = intval($row->icon);

	$deleted[] = array(
			'id'      => intval($row->cha_id),
			'name'    => trim($row->cha_name),
			'icon'    => getRaceById($icon),
			'job'     => getJob($job),
			'level'   => intval($row->degree),
			'deldate' => date('H:i m/d/Y', strtotime(trim($row->deldate))),
	);
}

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=account', 'caption' => 'My account'),
	array('url' => '', 'caption' => 'My characters'),
);

// Отображаем страницу
$smarty->assign('pagename', 'My characters');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'characters');
$smarty->assign('characters', $characters);
$smarty->assign('deleted', $deleted);
$smarty->display('pages/account/characters.tpl');

?>