<?php

/*
	Light Engine 1.0

	File: inc.restore.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.20.2017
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


// Получим логин через GET
$login = GET_String('login');

// Была ли отпавлена форма
$sent = isset($_POST['form']);

// Массив с ошибками валидации
$error = array();

// Пользователь отправил форму
if ($sent)
{
	// Логин или адрес email
	$name = POST_String('name');

	// Логин или email
	$is_email = strripos($name, '@');

	// Проверяем, что пользователь ввел логин
	if (empty($name))
	{
		$error[] = 'Enter login or email address!';
	}
	else
	{
		if ($is_email === false)
		{
			// Пользователь ввел логин
			if (!ValidateLogin($name))
			{
				$error[] = 'You entered an incorrect login!';
			}
		}
		else
		{
			// Пользователь ввел email
			if (!ValidateEmail($name)) 
			{
				$error[] = 'You have entered an incorrect email address!';
			}
		}
	}

	// Проверяем капчу
	// Проверяем, что пользователь ввел капчу
	if (!CheckRecaptcha($config['recaptcha']['private_key']))
	{
		$error[] = 'Confirm that you are not a robot.';
	}


	// Проверим наличие аккаунта в базе данных
	if (count($error) == 0)
	{
		// SQL запрос
		if ($is_email)
		{
			// Ищем email
			$sql = 'SELECT COUNT(id) as number FROM account_login WHERE email=?';
		}
		else
		{
			// Ищем логин
			$sql = 'SELECT COUNT(id) as number FROM account_login WHERE name=?';
		}


		// Подготоваливаем запрос
		$dbh = $account_db->prepare($sql);
		$dbh->bindParam(1, $name);
		$dbh->execute();

		// Получаем результат
		$row = $dbh->fetchObject();

		// Проверяем наличие
		if ($row->number == 0)
		{
			$error[] = 'An account with such login (email) was not found!';
		}
	}

	// Отправляем письмо
	if (count($error) == 0)
	{
		// Создаем объект для отправки почты
		$mail = new CSmtpMailer();
		$mail->setHost($config['smtp']['host'], $config['smtp']['port']);
		$mail->setUser($config['smtp']['login'], $config['smtp']['password']);
		$mail->setFromName($config['server_name']);
		$mail->setSubject('Restoring an account on the server ' . $config['server_name']);
		$mail->Mailer = 'smtp';
		$mail->isSMTP(); 
		
		// Создаем письмо
		if ($is_email)
		{
			// Получить список аккаунтов и отправить его на мыло пользователю
			$dbh = $account_db->prepare('SELECT name FROM account_login WHERE email=?');
			$dbh->bindParam(1, $name);
			$dbh->execute();

			// Список аккаунтов
			$accounts = array();

			// Получаем список аккаунтов
			while ($row = $dbh->fetchObject())
			{
				$accounts[] = array(
					'login' => $row->name,
				);
			}

			// Собираем шаблон
			$smarty->assign('accounts', $accounts);

			// Устанавливаем сообщение
			$mail->setBody($smarty->fetch('email/restore_email.tpl')); 

			// Устанавливаем email получателя
			$mail->addAddress($name);
		}
		else
		{
			// Получим email пользователя
			$dbh = $account_db->prepare('SELECT email FROM account_login WHERE name=?');
			$dbh->bindParam(1, $name);
			$dbh->execute();
			$row = $dbh->fetchObject();

			// Проверим email
			if (empty(trim($row->email)))
			{
				$error[] = 'No email address specified for this account!';
			}

			// Получим email
			$email = $row->email;

			// Текущее время
			$time = time();

			// Сгенерим хэш
			$hash = md5($name + time());


			// Проверим запись в таблице восстановления
			$dbh = $light_db->prepare('SELECT COUNT(id) AS number FROM restore WHERE account=?');
			$dbh->bindParam(1, $name);
			$dbh->execute();
			$row = $dbh->fetchObject();

			if ($row->number == 0)
			{
				// Создаем запись в базе данных
				$dbh = $light_db->prepare('INSERT INTO restore (account, email, hash, time) VALUES (?,?,?,?)');
				$dbh->bindParam(1, $name);
				$dbh->bindParam(2, $email);
				$dbh->bindParam(3, $hash);
				$dbh->bindParam(4, $time);
				$dbh->execute();
			}
			else
			{
				// Обновляем запись в базе данных
				$dbh = $light_db->prepare('UPDATE restore SET hash=?, time=? WHERE account=?');
				$dbh->bindParam(1, $hash);
				$dbh->bindParam(2, $time);
				$dbh->bindParam(3, $name);
				$dbh->execute();
			}

			// Собираем шаблон
			$smarty->assign('login', $name);
			$smarty->assign('hash', $hash);

			// Устанавливаем сообщение
			$mail->setBody($smarty->fetch('email/restore_login.tpl')); 

			// Отправим его 
			$mail->addAddress($email);
		}

		// Отправляем письмо
		$mail->Send();
	}
}
	

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => '', 'caption' => 'Restore account'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Restore account');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'index');
$smarty->assign('error', $error);
$smarty->assign('recaptcha_key', $config['recaptcha']['public_key']);
$smarty->assign('sent', $sent);
$smarty->assign('login', $login);
$smarty->display('pages/account/restore.tpl');
