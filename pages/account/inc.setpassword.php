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

// Проверяем, что пользователь не авторизован
if ($auth->getLoggedIn())
{
	header('location: index.php?act=404');
	return;
}

// Получаем хэш
$hash = GET_String('hash');

// Проверим хеш
if (empty($hash) || preg_match('/^[a-fA-F0-9]{32}$/i', $hash) == 0)
{
	header('location: index.php?act=404');
	return;
}

// Проверим хэш в базе данных
$dbh = $light_db->prepare('SELECT COUNT(id) AS number FROM restore WHERE hash=?');
$dbh->bindParam(1, $hash);
$dbh->execute();
$row = $dbh->fetchObject();
if ($row->number != 1)
{
	header('location: index.php?act=404');
	return;
}

// Была ли отправлена форма
$sent = isset($_POST['form']);

// Массив с ошибками валидации
$error = array();

// Пользователь отправил форму
if ($sent)
{

	// Новый пароль
	$password = POST_String('password');

	// Повтор пароля
	$repassword = POST_String('repassword');


	// Проверяем пароль
	if (empty($password))
	{
		$error[] = 'You have not entered a new password!';
	}
	else
	{
		$length = strlen($password);
		if ($length < 5 || $length > 15)
		{
			$error[] = 'The new password should be between 5 and 15 characters long!';
		}
		else
		{
			if (!preg_match('|^[A-Z0-9]+$|i', $password))
			{
				$error = 'You have entered an incorrect new password! Use only numbers and letters of the english alphabet!';
			}
		}
	}

	// Проверяем повтор пароля
	if (empty($repassword))
	{
		$error[] = 'You have not entered password confirmation!';
	}
	else
	{
		if (strcmp($repassword, $password) !== 0)
		{
			$error[] = 'The passwords you entered do not match!';
		}
	}

	// Проверякм что пользователь прошел капчу
	if (!CheckRecaptcha($config['recaptcha']['private_key']))
	{
		$error[] = 'Confirm that you are not a robot.';
	}


	// Изменяем пароль
	if (count($error) == 0)
	{
		// Получим логин пользователя из базы данных
		$dbh = $light_db->prepare('SELECT account FROM restore WHERE hash=?');
		$dbh->bindParam(1, $hash);
		$dbh->execute();
		$row = $dbh->fetchObject();

		// Логин
		$login = $row->account;

		// Новый зашифрованный пароль
		$hashed_password = HashPassword($password);

		// Обновим пароль в AccountLogin
		$dbh = $account_db->prepare('UPDATE account_login SET password=? WHERE name=?');
		$dbh->bindParam(1, $hashed_password);
		$dbh->bindParam(2, $login);
		$dbh->execute();

		// Удалить запись в таблице аккаунтов ожидающих восстановления
		$dbh = $light_db->prepare('DELETE FROM restore WHERE hash=?');
		$dbh->bindParam(1, $hash);
		$dbh->execute();
	}


	// Отдаем список ошибок в шаблон
	$smarty->assign('error', $error);
}

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=restore', 'caption' => 'Restore account'),
	array('url' => '', 'caption' => 'Set a new password'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Set a new password');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'index');
$smarty->assign('recaptcha_key', $config['recaptcha']['public_key']);
$smarty->assign('hash', $hash);
$smarty->assign('sent', $sent);
$smarty->assign('error', $error);
$smarty->display('pages/account/setpassword.tpl');
?>