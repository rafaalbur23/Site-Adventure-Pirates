<?php

/*
	Light Engine 1.0

	File: inc.account.php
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

// Получаем информацию об аккаунте
$act_id = $auth->getActId();
$id = $auth->getId();

// Создаем запрос
$dbh = $account_db->prepare('SELECT login_status, total_live_time, last_login_time, last_login_ip, last_login_mac, ban, email FROM account_login WHERE id=?');

// Подготавливаем запрос
$dbh->bindParam(1, $id);

// Выполняем запрос
$dbh->execute();

// Получаем результат 
$row = $dbh->fetchObject();

// Запоминаем 
$online = boolval($row->login_status);
$ban = boolval($row->ban);
$email = trim($row->email);
$last_login_time = trim($row->last_login_time);
$last_login_ip = trim($row->last_login_ip);
$last_login_mac = trim($row->last_login_mac);
$total_live_time = intval($row->total_live_time);

// Информация об аккаунте
$account = array(
	'login' => $auth->getLogin(),
	'last_login_time' => date('H:i:s m/d/Y', strtotime($last_login_time)),
	'ip' => (empty($last_login_ip) ? 'Unknown' : $last_login_ip),
	'mac' => (empty($last_login_mac) ? 'Unknown' : $last_login_mac),
	'online' => $online,
	'ban' => $ban,
	'email' => (empty($email) ? 'Not specified' : $email),
	'total_live_time' => TimePassed($row->total_live_time),
);

// Список персонажей
$characters = array();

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
			'image'  => getChaImage($icon, getJobIdByName($job)),
	);
}


// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => '', 'caption' => 'My account'),
);


// Отображаем страницу
$smarty->assign('pagename', 'My account');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('characters', $characters);
$smarty->assign('active', 'account');
$smarty->assign('account', $account);
$smarty->display('pages/account/account.tpl');

?>