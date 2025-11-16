<?php

/*
	Light Engine 1.0

	File: inc.activation.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.20.2017
*/

if(!defined('lightengine'))
{
	die('What are you doing here?');
}

// Подключаем класс для работы с электронной почтой
require_once(BASE_PATH . 'class' . DIRECTORY_SEPARATOR . 'class.smtpmailer.php');

// Проверяем, что пользователь не авторизован
if ($auth->getLoggedIn())
{
	header('location: index.php?act=404');
	return;
}

// Получаем хэш
$hash = GET_String('hash');

// Проверим хеш
if (!ValidateHash($hash))
{
	header('location: index.php?act=404');
	return;
}

// Проверим хэш в базе данных
$dbh = $light_db->prepare('SELECT COUNT(id) AS number FROM activation WHERE hash=?');
$dbh->bindParam(1, $hash);
$dbh->execute();
$row = $dbh->fetchObject();
if ($row->number != 1)
{
	header('location: index.php?act=404');
	return;
}


// Получим логин пользователя
$dbh = $light_db->prepare('SELECT account, email FROM activation WHERE hash=?');
$dbh->bindParam(1, $hash);
$dbh->execute();
$row = $dbh->fetchObject();
$login = $row->account;
$email = $row->email;

// Разбаним аккаунт в AccountServer
$dbh = $account_db->prepare('UPDATE account_login SET ban=0 WHERE name=?');
$dbh->bindParam(1, $login);
$dbh->execute();

// Активируем пользователя
$dbh = $light_db->prepare('DELETE FROM activation WHERE hash=?');
$dbh->bindParam(1, $hash);
$dbh->execute();

// Передадим в шаблон логин
$smarty->assign('login', $login);

// Отправим письмо пользователю, что его аккаунт был активирован
$mail = new CSmtpMailer();
$mail->setHost($config['smtp']['host'], $config['smtp']['port']);
$mail->setUser($config['smtp']['login'], $config['smtp']['password']);
$mail->setFromName($config['server_name']);
$mail->setSubject('Registration on the server ' . $config['server_name']);
$mail->setBody($smarty->fetch('email/activation.tpl'));
$mail->addAddress($email);
$mail->Send();

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=register', 'caption' => 'Registration'),
	array('url' => '', 'caption' => 'Account activation'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Account activation');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'register');
$smarty->display('pages/account/activation_ok.tpl');

?>