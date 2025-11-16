<?php
/*
	Light Engine 1.0

	File: class.auth.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.12.2017
*/

if(!defined('lightengine'))
{
	die('What are you doing here?');
}


// Класс для хранения данных пользователя в сессии
class CAuth
{

	// Конструктор
	public function __construct()
	{
		if (!$this->getLoggedIn())
		{
			$_SESSION['id']     = 0;
			$_SESSION['act_id'] = 0;
			$_SESSION['login']  = 'Guest';
			$_SESSION['email']  = '';
			$_SESSION['gm']     = 0;
		}
	}

	// Авторизовать пользователя
	public function login($id, $act_id, $login, $email, $gm)
	{
		$_SESSION['auth']   = true;
		$_SESSION['id']     = $id;
		$_SESSION['act_id'] = $act_id;
		$_SESSION['login']  = $login;
		$_SESSION['email']  = $email;
		$_SESSION['gm']     = $gm;
	}

	// Выйти
	public function logout()
	{
		unset($_SESSION['auth']);
		unset($_SESSION['id']);
		unset($_SESSION['act_id']);
		unset($_SESSION['login']);
		unset($_SESSION['email']);
		unset($_SESSION['gm']);
	}

	// Авторизован ли пользователь
	public function getLoggedIn()
	{
		return (isset($_SESSION['auth']) && $_SESSION['auth'] == true);
	}

	// Администратор ли пользователь
	public function getIsAdmin()
	{
		return (isset($_SESSION['gm']) && $_SESSION['gm'] == 99);
	}

	// Получить логин
	public function getLogin()
	{
		return $_SESSION['login'];
	}

	// Получить ID из AccountServer
	public function getId()
	{
		return $_SESSION['id'];
	}

	// Получить ID из GameDB
	public function getActId()
	{
		return $_SESSION['act_id'];
	}

	// Получить e-mail
	public function getEmail()
	{
		return $_SESSION['email'];
	}

	// Получить GM уровень
	public function getGmLevel()
	{
		return $_SESSION['gm'];
	}


	// Установить логин
	public function setLogin($login)
	{
		$_SESSION['login'] = $login;
	}

	// Установить ID из AccountServer
	public function setId($id)
	{
		$_SESSION['id']  = $id;
	}

	// Установить ID из GameDB
	public function setActId($act_id)
	{
		$_SESSION['act_id']  = $act_id;
	}

	// Установить e-mail
	public function setEmail($email)
	{
		$_SESSION['email']  = $email;
	}

	// Установить GM уровень
	public function setGmLevel($gm)
	{
		$_SESSION['gm']  = $gm;
	}

};

?>