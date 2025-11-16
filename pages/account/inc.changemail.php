<?php
/*
	Light Engine 1.0

	File: inc.changemail.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.14.2017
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


// Была ли отправлена форма
$sent = isset($_POST['form']);

// Получаем данные от пользователя
if ($sent)
{
	// Новый адрес электронной почты
	$email = POST_String('email');

	// Массив с ошибками
	$error = array();

	// Проверяем, что пользователь ввел адрес эл. почты
	if (empty($email))
	{
		$error[] = 'You have not entered an email address!';
	}
	else
	{
		// Проверим, что пользователь ввел новый адрес
		if (!strcasecmp($email, $auth->getEmail()))
		{
			$error[] = 'Enter a new email address!';
		}
		else
		{
			// Проверим, что пользователь ввел корректный email
			if (!ValidateEmail($email)) 
			{
				$error[] = 'You entered an incorrect email address!';
			}
		}
	}

	// Проверяем, что пользователь ввел капчу
	if (!CheckRecaptcha($config['recaptcha']['private_key']))
	{
		$error[] = 'Confirm that you are not a robot.
';
	}

	// Проверяем не зарегистрировано ли максимальное число аккаунтов
	// на данный адрес электронной почты (email)
	if (count($error) == 0)
	{
		// Подготавливаем запрос
		$dbh = $account_db->prepare('SELECT COUNT(id) as email_number FROM account_login WHERE email=?');
		$dbh->bindParam(1, $email);

		// Выполняем запрос
		$dbh->execute();

		// Получаем результат
		$row = $dbh->fetchObject();

		// Проверяем
		if ($row->email_number >= $config['registration']['max_email'])
		{
			$error[] = 'The maximum number of accounts already registered to the specified email address!';
		}
	}

	// Изменяем адрес электронной почты
	if (count($error) == 0)
	{
		// Получим ID аккаунта
		$id = $auth->getId();

		// Подготавливаем запрос
		$dbh = $account_db->prepare('UPDATE account_login SET email=? WHERE id=?');
		$dbh->bindParam(1, $email);
		$dbh->bindParam(2, $id);

		// Выполняем запрос
		$dbh->execute();

		// Обновляем email
		$auth->setEmail($email);
	}

	$smarty->assign('error', $error);
	
}

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=account', 'caption' => 'My account'),
	array('url' => '', 'caption' => 'Change email'),
);


// Отображаем страницу
$smarty->assign('pagename', 'Change email');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'changemail');
$smarty->assign('recaptcha_key', $config['recaptcha']['public_key']);
$smarty->assign('sent', $sent);
$smarty->assign('email', $auth->getEmail());
$smarty->display('pages/account/changemail.tpl');
?>