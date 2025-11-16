<?php
/*
	Light Engine 1.0

	File: inc.changepass.php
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
	// Старый пароль
	$old_password = POST_String('oldpass');

	// Новый пароль
	$new_password = POST_String('newpass');

	// Повтор пароля
	$re_password = POST_String('repass');

	// Массив с ошибками валидации
	$error = array();


	// Провереям, что пользователь ввел старый пароль
	if (empty($old_password))
	{
		$error[] = 'You have not entered the old password!';
	}
	else
	{
		// Проверяем, что пользователь ввел корректный старый пароль
		$length = strlen($old_password);
		if ( ($length < 5 || $length > 15) || !preg_match('|^[A-Z0-9]+$|i', $old_password) )
		{
			$error[] = 'You entered an incorrect old password!';
		}
	}

	// Проверяем, что пользователь ввел новый пароль
	if (empty($new_password))
	{
		$error[] = 'You have not entered a new password!';
	}
	else
	{
		// Проверяем, что пользователь ввел корректный новый пароль
		$length = strlen($new_password);
		if ($length < 5 || $length > 15)
		{
			$error[] = 'The new password should be between 5 and 15 characters long!';
		}
		else
		{
			// Проверяем, что пользователь ввел корректный новый пароль
			if(!preg_match('|^[A-Z0-9]+$|i', $new_password))
			{
				$error[] = 'You have entered an incorrect new password! Use only numbers and letters of the english alphabet!';
			}
		}
	}

	// Проверяем, что пользователь ввел повтор пароля
	if (empty($re_password))
	{
		$error[] = 'You have not entered password confirmation!';
	}
	else
	{
		// Проверим, что введенные пароли совпадают
		if (strcmp($re_password, $new_password) !== 0)
		{
			$error[] = 'The passwords you entered do not match!';
		}
	}

	// Проверяем, что пользователь ввел капчу
	if (!CheckRecaptcha($config['recaptcha']['private_key']))
	{
		$error[] = 'Confirm that you are not a robot.';
	}

	// Проверяем старый пароль
	if (count($error) == 0)
	{
		// Получаем ID аккаунта
		$id = $auth->getId();

		// Хэшируем старый пароль
		$oldpass_hashed = HashPassword($old_password);

		// Подготавливаем запрос
		$dbh = $account_db->prepare('SELECT COUNT(id) AS success FROM account_login WHERE id=? AND password=?');
		$dbh->bindParam(1, $id);
		$dbh->bindParam(2, $oldpass_hashed);

		// Выполняем запрос
		$dbh->execute();

		// Получаем результат
		$row = $dbh->fetchObject();

		// Проверяем
		if ($row->success == 1)
		{
			// Хэшируем новый пароль
			$newpass_hashed = HashPassword($new_password);

			// Пользователь ввел правильный пароль
			// Обновляем старый пароль
			// Подготавливаем запрос
			$dbh = $account_db->prepare('UPDATE account_login SET password=? WHERE id=?');
			$dbh->bindParam(1, $newpass_hashed);
			$dbh->bindParam(2, $id);

			// Выполняем запрос
			$dbh->execute();
		}
		else
		{
			$error[] = 'You entered the wrong old password!';
		}
	}

	$smarty->assign('error', $error);

}

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=account', 'caption' => 'My account'),
	array('url' => '', 'caption' => 'Change password'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Change password');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'changepass');
$smarty->assign('recaptcha_key', $config['recaptcha']['public_key']);
$smarty->assign('sent', $sent);
$smarty->display('pages/account/changepass.tpl');
?>