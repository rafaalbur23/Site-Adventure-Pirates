<?php

/*
	Light Engine 1.0

	File: class.smtpmailer.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.20.2017
*/
require_once(BASE_PATH . 'lib' . DIRECTORY_SEPARATOR . 'phpmailer' . DIRECTORY_SEPARATOR . 'class.phpmailer.php');

// Класс-обертка над PHPMailer
class CSmtpMailer extends PHPMailer
{
	// Конструктор
	public function __construct()
	{
		$this->isHTML(true); 
		$this->isSMTP();
		$this->SMTPSecure = 'ssl';
		$this->SMTPAuth = true;
		$this->SMTPDebug = 0;
		$this->CharSet = 'UTF-8';
	}

	// Установить адрес SMTP-сервера
	public function setHost($host, $port)
	{
		$this->Host = $host;
		$this->Port = $port;
	}

	// Установить пользователя
	public function setUser($login, $password)
	{
		$this->Username = $login;
		$this->Password = $password;
		$this->From = $this->Username;
	}

	// Установить отправителя письмо
	public function setFromName($from)
	{
		$this->FromName = $from;
	}

	// Установить тему письма
	public function setSubject($subject)
	{
		$this->Subject = $subject;
	}

	// Установить тело письма
	public function setBody($body)
	{
		$this->Body = $body;
	}
}

?>