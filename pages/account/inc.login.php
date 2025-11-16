<?php

/*
	Light Engine 1.0

	File: inc.login.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.13.2017
*/

if(!defined('lightengine'))
{
	die('What are you doing here?');
}

// Если пользователь уже авторизонван, то отправим его на главеую
if ($auth->getLoggedIn())
{
	header('location: index.php?act=account');
}

// Не выводим форму быстрой регистрации
$smarty->assign('oauth', array(
		'action' => 'login',
));

// Массив с ошибками валидации
$error = array();

// Проверяем, что пользователь выбрал аккаунт
if ( isset($_GET['id']) == true && isset($_SESSION['social']) == true 
		&& (isset($_SESSION['google']['access_token']) == true || (isset($_SESSION['facebook']['access_token']) == true) ))
{
	// Получим email
	switch($_SESSION['social'])
	{
		case 'google':
			
			// Устанавливаем токен
			$gClient->setAccessToken($_SESSION['google']['access_token']);
				
			// Проверим, что токен не истек
			if ($gClient->isAccessTokenExpired() == true)
			{
				
				// Удаляем даные сессии
				unset($_SESSION['social']);
				unset($_SESSION['google']['access_token']);
				unset($_SESSION['facebook']['access_token']);
					
				// Отправлям пользователя на страницу авторизации
				header(sprintf('location: %s', $gClient->createAuthUrl()));
			}
				
			// Создаем объект для работы с oAuth
			$oAuth = new Google_Service_Oauth2($gClient);
				
			// Получаем информацию о пользователе
			$userinfo = $oAuth->userinfo_v2_me->get();
			
				// Получаем email пользователя
			$email = $userinfo['email'];
				
			break;
				
		case 'facebook':
			
			// Устанавливаем токен
			$fb->setDefaultAccessToken($_SESSION['facebook']['access_token']);
				
			// Проверим, что токен не истек
			try {
					
				// Запрашиваем информацию о пользователе
				$res = $fb->get('/me?fields=email');
								
				// Получаем email пользователя
				$user = $res->getGraphUser();
				$email = $user->getField('email');
			}
			catch(Exception $e)
			{
				// Удаляем даные сессии
				unset($_SESSION['social']);
				unset($_SESSION['google']['access_token']);
				unset($_SESSION['facebook']['access_token']);

				// Отправлям пользователя на страницу авторизации
				header
				(
					$fb_helper->getLoginUrl( 
						sprintf('%sindex.php?act=login&from=facebook', GetBaseUrl()), ['email'] 
					)
				);		
			}
			
			break;
				
		default:
		
			// Удаляем даные сессии
			unset($_SESSION['social']);
			unset($_SESSION['google']['access_token']);
			unset($_SESSION['facebook']['access_token']);
			
			// Неизвестная сеть
			header('location: index.php?act=404');
			break;
	}

	// Получаем ID пользователя
	$account_id = GET_Integer('id');
	
	// Ищем пользователя в базе  данных
	$stmt = $account_db->prepare('SELECT id, name FROM account_login WHERE id=? AND email=?');
	$stmt->bindParam(1, $account_id);
	$stmt->bindParam(2, $email);
	
	// Выполняем запрос
	$stmt->execute();
	
	// Получаем строки результата
	if ( ($row = $stmt->fetchObject()) !== false)
	{
		// Запоминаем ID и email
		$id = $row->id;
		$name = $row->name;

		// Подготавливаем запрос на получение информации об аккаунте
		$sth = $game_db->prepare('SELECT act_id, act_name, gm FROM account WHERE act_name = ?');
		$sth->bindParam(1, $name);

		// Выполняем запрос
		$sth->execute();

		// Получаем результат
		$row = $sth->fetchObject();

		// Авторизуем пользователя
		$auth->login($id, $row->act_id, $row->act_name, $email, $row->gm);
		
		// Удаляем даные сессии
		unset($_SESSION['social']);
		unset($_SESSION['google']['access_token']);
		unset($_SESSION['facebook']['access_token']);
		
		// Переходим на страницу аккаунта
		header('location: index.php?act=account');
	}
	else
	{
		// Ошибка. Кидаем пользователя на 404
		header('location: index.php?act=404');
	}
}
// Проверяем, что пользователь авторизовался через Google или Facebook
elseif (isset($_GET['code']) == true && isset($_GET['from']) == true)
{
	// Получим код и социальную сеть из параметров запроса
	$code = GET_String('code');
	$social = GET_String('from');
	
	// Запомним в сессии соцсеть
	$_SESSION['social'] = $social;
	
	// Сохраним токен в сессии
	switch($social)
	{
		case 'google':
			
			// Получаем токен от Google
			if (isset($_SESSION['google']['access_token']) == false)
			{
				$gClient->authenticate($code);
				$_SESSION['google']['access_token'] = $gClient->getAccessToken();
			}
			
			// Устанавливаем токен
			$gClient->setAccessToken($_SESSION['google']['access_token']);
			
			// Проверим, что токен не истек
			if ($gClient->isAccessTokenExpired() == true)
			{
				// Удаляем даные сессии
				unset($_SESSION['social']);
				unset($_SESSION['google']['access_token']);
				unset($_SESSION['facebook']['access_token']);
				
				// Отправлям пользователя на страницу авторизации
				header(sprintf('location: %s', $gClient->createAuthUrl()));
			}
			
			// Создаем объект для работы с oAuth
			$oAuth = new Google_Service_Oauth2($gClient);
			
			// Получаем информацию о пользователе
			$userinfo = $oAuth->userinfo_v2_me->get();
			
			// Получаем email пользователя
			$email = $userinfo['email'];

			break;
			
		case 'facebook':
		
			// Получаем токен от Facebook
			if (isset($_SESSION['facebook']['access_token']) == false)
			{
				$_SESSION['facebook']['access_token'] = (string)$fb_helper->getAccessToken();
			}
			
			// Устанавливаем токен
			$fb->setDefaultAccessToken($_SESSION['facebook']['access_token']);
			
			// Проверим, что токен не истек
			try {
				
				// Запрашиваем информацию о пользователе
				$res = $fb->get('/me?fields=email');
							
				// Получаем email пользователя
				$user = $res->getGraphUser();
				$email = $user->getField('email');
			}
			catch(Exception $e)
			{
				// Удаляем даные сессии
				unset($_SESSION['social']);
				unset($_SESSION['google']['access_token']);
				unset($_SESSION['facebook']['access_token']);

				// Отправлям пользователя на страницу авторизации
				header
				(
					$fb_helper->getLoginUrl( 
						sprintf('%sindex.php?act=login&from=facebook', GetBaseUrl()), ['email'] 
					)
				);		
			}
		
			break;
			
		default:
		
			// Удаляем даные сессии
			unset($_SESSION['social']);
			unset($_SESSION['google']['access_token']);
			unset($_SESSION['facebook']['access_token']);
		
			// Неизвестная сеть
			header('location: index.php?act=404');
			break;
	}

	// Ищем пользователя в базе данных
	$stmt = $account_db->prepare('SELECT COUNT(*) AS number FROM account_login WHERE email=?');
	
	// Свяжем email с запросом
	$stmt->bindParam(1, $email);
	
	// Выполняем запрос
	$stmt->execute();
	
	// Получаем строки результата
	$row = $stmt->fetchObject();
	
	// Проверяем пользователя
	if ($row->number == 1)
	{
		// Пользватель найден
		// Подготавливаем запрос на получение адреса эл. почты
		$sth = $account_db->prepare('SELECT id, name FROM account_login WHERE email=?');
		$sth->bindParam(1, $email);

		// Выполняем запрос
		$sth->execute();

		// Получаем результат
		$row = $sth->fetchObject();

		// Запоминаем ID и email
		$id = $row->id;
		$name = $row->name;

		// Подготавливаем запрос на получение информации об аккаунте
		$sth = $game_db->prepare('SELECT act_id, act_name, gm FROM account WHERE act_name = ?');
		$sth->bindParam(1, $row->name);

		// Выполняем запрос
		$sth->execute();

		// Получаем результат
		$row = $sth->fetchObject();

		// Авторизуем пользователя
		$auth->login($id, $row->act_id, $row->act_name, $email, $row->gm);
		
		// Удаляем даные сессии
		unset($_SESSION['social']);
		unset($_SESSION['google']['access_token']);
		unset($_SESSION['facebook']['access_token']);

		// Переходим на страницу аккаунта
		header('location: index.php?act=account');
	}
	elseif($row->number > 1)
	{
		// Пользователей больше чем два
		// Получаем аккаунты с данным email
		
		// Получим email
		switch($_SESSION['social'])
		{
			case 'google':
				
				// Устанавливаем токен
				$gClient->setAccessToken($_SESSION['google']['access_token']);
					
				// Проверим, что токен не истек
				if ($gClient->isAccessTokenExpired() == true)
				{
					
					// Удаляем даные сессии
					unset($_SESSION['social']);
					unset($_SESSION['google']['access_token']);
					unset($_SESSION['facebook']['access_token']);
						
					// Отправлям пользователя на страницу авторизации
					header(sprintf('location: %s', $gClient->createAuthUrl()));
				}
					
				// Создаем объект для работы с oAuth
				$oAuth = new Google_Service_Oauth2($gClient);
					
				// Получаем информацию о пользователе
				$userinfo = $oAuth->userinfo_v2_me->get();
				
					// Получаем email пользователя
				$email = $userinfo['email'];
					
				break;
					
			case 'facebook':
				
				// Устанавливаем токен
				$fb->setDefaultAccessToken($_SESSION['facebook']['access_token']);
					
				// Проверим, что токен не истек
				try {
						
					// Запрашиваем информацию о пользователе
					$res = $fb->get('/me?fields=email');
									
					// Получаем email пользователя
					$user = $res->getGraphUser();
					$email = $user->getField('email');
				}
				catch(Exception $e)
				{
					// Удаляем даные сессии
					unset($_SESSION['social']);
					unset($_SESSION['google']['access_token']);
					unset($_SESSION['facebook']['access_token']);

					// Отправлям пользователя на страницу авторизации
					header
					(
						$fb_helper->getLoginUrl( 
							sprintf('%sindex.php?act=login&from=facebook', GetBaseUrl()), ['email'] 
						)
					);		
				}
				
				break;
					
			default:
			
				// Удаляем даные сессии
				unset($_SESSION['social']);
				unset($_SESSION['google']['access_token']);
				unset($_SESSION['facebook']['access_token']);
				
				// Неизвестная сеть
				header('location: index.php?act=404');
				break;
		}
		
		// Подготавливаем запрос на получение аккаунтов
		$sth = $account_db->prepare('SELECT id, name FROM account_login WHERE email=?');
		$sth->bindParam(1, $email);

		// Выполняем запрос
		$sth->execute();

		// Получаем аккаунты
		$accounts = array();
		while($row = $sth->fetchObject())
		{
			$accounts[] = array(
				'id' => $row->id,
				'login' => $row->name,
			);
		}
		
		// Отдаем аккаунты в шаблон
		$smarty->assign('accounts', $accounts);
		
		// Отдаем действие в шаблон
		$smarty->assign('oauth', array(
			'action' => 'select',
		));
	}
	else
	{
		// Пользователь не найден. Попросим ввести логин и пароль
		$smarty->assign('oauth', array(
			'action' => 'register',
		));
	}
}
// Форма входа
else if (isset($_POST['login_form']))
{
	// Логин
	$login = POST_String('login');

	// Пароль
	$password = POST_String('password');
	
	// Проверяем, что пользователь ввел логин
	if (empty($login))
	{
		$error[] = 'You have not entered username!';
	}
	else
	{
		// Проверяем, что пользователь ввел корректный логин
		if (!ValidateLogin($login))
		{
			$error[] = 'You have entered an incorrect username!';
		}
	}

	// Проверяем, что пользователь ввел пароль
	if (empty($password))
	{
		$error[] = 'You have not entered password!';
	}
	else
	{
		// Проверяем, что пользователь ввел корректный пароль
		$length = strlen($password);
		if ( ($length < 5 || $length > 15) || 
									!preg_match('|^[A-Z0-9]+$|i', $password) )
		{
			$error[] = 'You have entered an incorrect password!';
		}
	}
	
	// Проверякм что пользователь прошел капчу
	if (!CheckRecaptcha($config['recaptcha']['private_key']))
	{
		$error[] = 'Confirm that you are not a robot.';
	}

	// Проверяем пользователя в базе данных
	if (count($error) == 0)
	{
		// Хешируем пароль
		$hashed_password = HashPassword($password); 

		// Подготавливаем запрос на проверку логина и пароля
		$sth = $account_db->prepare('SELECT COUNT(id) as success FROM account_login WHERE name=? AND password=?');
		$sth->bindParam(1, $login);
		$sth->bindParam(2, $hashed_password);

		// Выполняем запрос
		$sth->execute();

		// Получаем результат
		$row = $sth->fetchObject();

		// Проверяем что пользователь ввел верные логин и пароль
		if ($row->success != 1)
		{
			// Неверный логин или пароль
			$error[] = 'Wrong login or password!';
		}
		else
		{
			// Проверим, что аккаунт активирован
			if ($config['registration']['activation'])
			{
				$dbh = $light_db->prepare('SELECT COUNT(*) as not_activated FROM activation WHERE account=?');
				$dbh->bindParam(1, $login);
				$dbh->execute();
				$row = $dbh->fetchObject();

				if ($row->not_activated == 1)
				{
					// Неверный логин или пароль
					$error[] = 'Wrong login or password!';
				}
			}
		}
	}

	// Входим на сайт
	if (count($error) == 0)
	{
		// Подготавливаем запрос на получение адреса эл. почты
		$sth = $account_db->prepare('SELECT id, email FROM account_login WHERE name=?');
		$sth->bindParam(1, $login);

		// Выполняем запрос
		$sth->execute();

		// Получаем результат
		$row = $sth->fetchObject();

		// Запоминаем ID и email
		$id = $row->id;
		$email = $row->email;


		// Подготавливаем запрос на получение информации об аккаунте
		$sth = $game_db->prepare('SELECT act_id, act_name, gm FROM account WHERE act_name = ?');
		$sth->bindParam(1, $login);

		// Выполняем запрос
		$sth->execute();

		// Получаем результат
		$row = $sth->fetchObject();

		// Авторизуем пользователя
		$auth->login($id, $row->act_id, $row->act_name, $email, $row->gm);
		
		// Переходим на страницу аккаунта
		header('location: index.php?act=account');
	}
}
// Форма регистрации
else if (isset($_POST['register_form']))
{
	// Логин
	$login = POST_String('login');

	// Пароль
	$password = POST_String('password');

	// Повтор пароля
	$repassword = POST_String('repassword');

	// Согласен ли с правилами
	$agreed = POST_Boolean('agreed');
	
	// Выводим форму быстрой регистрации
	$smarty->assign('oauth', array(
		'action' => 'register',
	));
	
	// Сохраним данные для регистрации
	$smarty->assign('form', array(
		'login' => $login,
		'password' => $password,
		'repassword' => $repassword,
		'agreed' => $agreed,
	));
	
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
	
	// Создаем аккаунт
	if (count($error) == 0)
	{
		// Хешируем пароль
		$hashed_password = HashPassword($password);

		// IP адрес пользователя
		$ip = $_SERVER['REMOTE_ADDR'];
		
		// Получим email
		switch($_SESSION['social'])
		{
			case 'google':
			
				// Устанавливаем токен
				$gClient->setAccessToken($_SESSION['google']['access_token']);
				
				// Проверим, что токен не истек
				if ($gClient->isAccessTokenExpired() == true)
				{
					// Удаляем даные сессии
					unset($_SESSION['social']);
					unset($_SESSION['google']['access_token']);
					unset($_SESSION['facebook']['access_token']);
					
					// Отправлям пользователя на страницу авторизации
					header(sprintf('location: %s', $gClient->createAuthUrl()));
				}
				
				// Создаем объект для работы с oAuth
				$oAuth = new Google_Service_Oauth2($gClient);
				
				// Получаем информацию о пользователе
				$userinfo = $oAuth->userinfo_v2_me->get();
				
				// Получаем email пользователя
				$email = $userinfo['email'];
				
				break;
				
			case 'facebook':
			
				// Устанавливаем токен
				$fb->setDefaultAccessToken($_SESSION['facebook']['access_token']);
				
				// Проверим, что токен не истек
				try {
					
					// Запрашиваем информацию о пользователе
					$res = $fb->get('/me?fields=email');
								
					// Получаем email пользователя
					$user = $res->getGraphUser();
					$email = $user->getField('email');
				}
				catch(Exception $e)
				{
					// Удаляем даные сессии
					unset($_SESSION['social']);
					unset($_SESSION['google']['access_token']);
					unset($_SESSION['facebook']['access_token']);

					// Отправлям пользователя на страницу авторизации
					header
					(
						$fb_helper->getLoginUrl( 
							sprintf('%sindex.php?act=login&from=facebook', GetBaseUrl()), ['email'] 
						)
					);		
				}
			
				break;
				
			default:
			
				// Удаляем даные сессии
				unset($_SESSION['social']);
				unset($_SESSION['google']['access_token']);
				unset($_SESSION['facebook']['access_token']);
		
				// Неизвестная сеть
				header('location: index.php?act=404');
				break;
		}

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
		
		// Входим на сайт

		// Подготавливаем запрос на получение ID аккаунта
		$sth = $account_db->prepare('SELECT id FROM account_login WHERE name=?');
		$sth->bindParam(1, $login);

		// Выполняем запрос
		$sth->execute();

		// Получаем результат
		$row = $sth->fetchObject();

		// Запоминаем ID
		$id = $row->id;

		// Подготавливаем запрос на получение информации об аккаунте
		$sth = $game_db->prepare('SELECT act_id, act_name, gm FROM account WHERE act_name = ?');
		$sth->bindParam(1, $login);

		// Выполняем запрос
		$sth->execute();

		// Получаем результат
		$row = $sth->fetchObject();

		// Авторизуем пользователя
		$auth->login($id, $row->act_id, $row->act_name, $email, $row->gm);
		
		// Удаляем даные сессии
		unset($_SESSION['social']);
		unset($_SESSION['google']['access_token']);
		unset($_SESSION['facebook']['access_token']);
		
		// Переходим на страницу аккаунта
		header('location: index.php?act=account');
	}
}

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => '', 'caption' => 'Login'),
);

// Сохраним данные для входа
if (isset($_POST['login']) == true && isset($_POST['password']) == true)
{
	$smarty->assign('form', array(
		'login' => POST_String('login'),
		'password' => POST_String('password'),
	));
}
else
{
	// Сохраним данные для входа
	$smarty->assign('form', array(
		'login' => '',
		'password' => '',
	));
}

// Отображаем страницу
$smarty->assign('pagename', 'Login');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'login');
$smarty->assign('recaptcha_key', $config['recaptcha']['public_key']);
$smarty->assign('error', $error);
$smarty->assign('login', GET_String('login'));
$smarty->display('pages/account/login.tpl');

?>