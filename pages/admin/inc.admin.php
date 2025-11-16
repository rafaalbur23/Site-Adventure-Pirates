<?php

/*
	Light Engine 1.0

	File: inc.restore.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.17.2017
*/

if(!defined('lightengine'))
{
	die('What are you doing here?');
}

// Проверим, что пользователь администратор
if (!$auth->getIsAdmin())
{
	header('location: index.php?act=404');
	return;
}

// Получим список аккаунтов, ожидающих восстановления
$restore_accounts = array();
$query = $light_db->query('SELECT account, time, email FROM restore ORDER BY time DESC');
while ($row = $query->fetchObject())
{
	$restore_accounts[] = array(
		'login' => $row->account,
		'email' => $row->email,
		'time' => date('H:i:s m/d/Y', $row->time),
	);
}

// Получим список аккаунтов, ожидающих активации
if ($config['registration']['activation'] == true)
{
	$pending_accounts = array();
	$query = $light_db->query('SELECT account, time, email, hash FROM activation ORDER BY time DESC');
	while ($row = $query->fetchObject())
	{
		$pending_accounts[] = array(
			'login' => $row->account,
			'email' => $row->email,
			'time' => date('H:i:s m/d/Y', $row->time),
			'hash' => $row->hash,
		);
	}
	
	$smarty->assign('pending_accounts', $pending_accounts);
}

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => '', 'caption' => 'Administration'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Administration');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'admin');
$smarty->assign('restore_accounts', $restore_accounts);
$smarty->assign('activation_enabled', $config['registration']['activation']);
$smarty->display('pages/admin/admin.tpl');
?>