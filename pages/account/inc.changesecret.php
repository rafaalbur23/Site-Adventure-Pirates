<?php
/*
	Light Engine 1.0

	File: inc.changesecret.php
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


// Проверим, что пользователь установить секретный код
$act_id = $auth->getActId();
$dbh = $game_db->prepare('SELECT password FROM account WHERE act_id=?');
$dbh->bindParam(1, $act_id);
$dbh->execute();
$row = $dbh->fetchObject();

$secret = !empty(trim($row->password));

// Была ли отправлена форма
$sent = isset($_POST['form']);

// Получаем данные от пользователя
if ($sent)
{
	// Старый секретный код
	$old_secret = POST_String('oldsecret');

	// Новый секретный код
	$new_secret = POST_String('newsecret');

	// Повтор секретного кода
	$re_secret = POST_String('resecret');

	// Массив с ошибками валидации
	$error = array();


	// Провереям, что пользователь ввел старый секретный код
	if ($secret)
	{
		if (empty($old_secret))
		{
			$error[] = 'You have not entered the old secret code!';
		}
		else
		{
			// Проверяем, что пользователь ввел корректный старый секретный код
			$length = strlen($old_secret);
			if ( ($length < 6 || $length > 12) || !ctype_digit($old_secret) )
			{
				$error[] = 'You entered an incorrect old secret code!';
			}
		}
	}

	// Проверяем, что пользователь ввел новый секретный код
	if (empty($new_secret))
	{
		$error[] = 'You have not entered a new secret code!';
	}
	else
	{
		// Проверяем, что пользователь ввел корректный новый секретный код
		$length = strlen($new_secret);
		if ($length < 6 || $length > 12)
		{
			$error[] = 'The length of the new secret code should be from 6 to 12 characters inclusive!';
		}
		else
		{
			// Проверяем, что пользователь ввел корректный новый секретный код
			if(!ctype_digit($new_secret))
			{
				$error[] = 'You entered an incorrect secret code!';
			}
		}
	}

	// Проверяем, что пользователь ввел повтор пароля
	if (empty($re_secret))
	{
		$error[] = 'You have not entered a confirmation of the secret code!';
	}
	else
	{
		// Проверим, что введенные секретные коды совпадают
		if (strcmp($re_secret, $new_secret) !== 0)
		{
			$error[] = 'The entered secret codes do not match!';
		}
	}

	// Проверяем, что пользователь ввел капчу
	if (!CheckRecaptcha($config['recaptcha']['private_key']))
	{
		$error[] = 'Confirm that you are not a robot.';
	}

	// Меняем секретный код
	if (count($error) == 0)
	{
		// Получаем ID аккаунта
		$act_id = $auth->getActId();

		// Проверяем старый секретный код
		if ($secret)
		{
			// Хэшируем старый пароль
			$oldsecret_hashed = HashPassword($old_secret);

			// Подготавливаем запрос
			$dbh = $game_db->prepare('SELECT COUNT(act_id) AS success FROM account WHERE act_id=? AND password=?');
			$dbh->bindParam(1, $act_id);
			$dbh->bindParam(2, $oldsecret_hashed);

			// Выполняем запрос
			$dbh->execute();

			// Получаем результат
			$row = $dbh->fetchObject();

			if ($row->success == 0)
			{
				$error[] = 'You entered the wrong old secret code!';
			}
		}

		if (count($error) == 0)
		{
			// Хэшируем новый секретный код
			$newsecret_hashed = HashPassword($new_secret);

			// Пользователь ввел правильный пароль
			// Обновляем старый пароль
			// Подготавливаем запрос
			$dbh = $game_db->prepare('UPDATE account SET password=? WHERE act_id=?');
			$dbh->bindParam(1, $newsecret_hashed);
			$dbh->bindParam(2, $act_id);

			// Выполняем запрос
			$dbh->execute();

			// Секретный код установлен
			$secret = true;
		}

	}


	$smarty->assign('error', $error);

}

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=account', 'caption' => 'My account'),
	array('url' => '', 'caption' => 'Secret code'),
);


// Отображаем страницу
$smarty->assign('pagename', 'Secret code');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'changesecret');
$smarty->assign('recaptcha_key', $config['recaptcha']['public_key']);
$smarty->assign('sent', $sent);
$smarty->assign('secret', $secret);
$smarty->display('pages/account/changesecret.tpl');
?>