<?php

/*
	Light Engine 1.0

	File: inc.register.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.13.2017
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

// Подключаем класс для работы с электронной почтой
require_once(BASE_PATH . 'class' . DIRECTORY_SEPARATOR . 'class.smtpmailer.php');


// Отправил ли пользователь форму
$sent = isset($_POST['form']);

// Проверяем, что пришла форма
if ($sent)
{
	// Логин
	$login = POST_String('login');

	// Пароль
	$password = POST_String('password');

	// Повтор пароля
	$repassword = POST_String('repassword');

	// Адрес эл. почты
	$email = POST_String('email');

	// Согласен ли с правилами
	$agreed = POST_Boolean('agreed');

	// Массив с ошибками валидации
	$error = array();


	// Проверяем логин
	if (empty($login))
	{
		$error[] = 'You have not entered login!';
	}
	else
	{
		$length = strlen($login);
		if ($length < 5 || $length > 15)
		{
			$error[] = 'Login length should be from 5 to 15 characters inclusive!';
		}
		else
		{
			if (!preg_match('|^[A-Z0-9]+$|i', $login))
			{
				$error[] = 'You have entered an incorrect login! Use only numbers and letters of the english alphabet!';
			}
		}
	}

	// Проверяем пароль
	if (empty($password))
	{
		$error[] = 'You have not entered password!';
	}
	else
	{
		$length = strlen($password);
		if ($length < 5 || $length > 15)
		{
			$error[] = 'Password length should be from 5 to 15 characters inclusive!';
		}
		else
		{
			if (!preg_match('|^[A-Z0-9]+$|i', $password))
			{
				$error[] = 'You have entered an incorrect password! Use only numbers and letters of the english alphabet!';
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

	// Проверяем адрес электронной почты
	if (empty($email))
	{
		$error[] = 'You have not entered email address!';
	}
	else
	{
		if (!ValidateEmail($email))
		{
			$error[] = 'You entered an incorrect email address!';
		}
	}

	// Проверяем, что пользователь согласился с правилами
	if (!$agreed)
	{
		$error[] = 'You have not agreed with the server rules!';
	}

	// Проверякм что пользователь прошел капчу
	if (!CheckRecaptcha($config['recaptcha']['private_key']))
	{
		$error[] = 'Confirm that you are not a robot.';
	}


	// Проверяем не занят ли логин
	if (count($error) == 0)
	{
		$dbh = $account_db->prepare('SELECT COUNT(id) as counter FROM account_login WHERE name=?');
		$dbh->bindParam(1, $login);
		$dbh->execute();
		$row = $dbh->fetchObject();

		if ($row->counter > 0)
		{
			$error[] = 'Account <strong>' . $login . '</strong> already exists!';
		}
	}

	// Проверяем не зарегистрировано ли максимальное число аккаунтов
	// на данный адрес электронной почты (email)
	if (count($error) == 0)
	{
		$dbh = $account_db->prepare('SELECT COUNT(id) AS email_number FROM account_login WHERE email=?');
		$dbh->bindParam(1, $email);
		$dbh->execute();
		$row = $dbh->fetchObject();

		if ($row->email_number >= $config['registration']['max_email'])
		{
			$error[] = 'The maximum number of accounts already registered to the specified email address!';
		}
	}

	// Создаем аккаунт
	if (count($error) == 0)
	{
		// Хешируем пароль
		$hashed_password = HashPassword($password);

		// IP адрес пользователя
		$ip = $_SERVER['REMOTE_ADDR'];

		// Создаем аккаунт в AccountServer
		$dbh = $account_db->prepare('INSERT INTO account_login (name, password, last_login_ip, email) VALUES (?,?,?,?)');
		$dbh->bindParam(1, $login);
		$dbh->bindParam(2, $hashed_password);
		$dbh->bindParam(3, $ip);
		$dbh->bindParam(4, $email);
		$dbh->execute();

		// Создаем аккаунт в GameDB
		$dbh = $game_db->prepare('INSERT INTO account (act_id, act_name) VALUES ((SELECT MAX(act_id) + 1 FROM account), ?)');
		$dbh->bindParam(1, $login);
		$dbh->execute();

		// Отправляем письмо с активацией
		if ($config['registration']['activation'])
		{
			// Блокируем аккаунт
			$dbh = $account_db->prepare('UPDATE account_login SET ban=1 WHERE name=?');
			$dbh->bindParam(1, $login);
			$dbh->execute();

			// Создаем хэш
			$hash = md5($login);

			// Получаем текущее время
			$time = time();

			// Создаем запись в таблице неактивированных аккаунтов
			$dbh = $light_db->prepare('INSERT INTO activation (account, email, hash, time, ip) VALUES (?,?,?,?,?)');
			$dbh->bindParam(1, $login);
			$dbh->bindParam(2, $email);
			$dbh->bindParam(3, $hash);
			$dbh->bindParam(4, $time);
			$dbh->bindParam(5, $ip);
			$dbh->execute();

			// Создадим шаблон письма
			$smarty->assign('login', $login);
			$smarty->assign('hash', $hash);

			// Отправляем письмо с активацией
			$mail = new CSmtpMailer();
			$mail->setHost($config['smtp']['host'], $config['smtp']['port']);
			$mail->setUser($config['smtp']['login'], $config['smtp']['password']);
			$mail->setFromName($config['server_name']);
			$mail->setSubject('Registration on the server ' . $config['server_name']);
			$mail->setBody($smarty->fetch('email/register.tpl'));
			$mail->addAddress($email);
			$mail->Send();
		}
	}

	// Отдаем список ошибок в шаблон
	$smarty->assign('login', $login);
	$smarty->assign('error', $error);

}


// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => '', 'caption' => 'Registration'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Registration');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'register');
$smarty->assign('sent', $sent);
$smarty->assign('recaptcha_key', $config['recaptcha']['public_key']);
$smarty->assign('max_email', $config['registration']['max_email']);
$smarty->assign('activation', $config['registration']['activation']);
$smarty->display('pages/register.tpl');

?>