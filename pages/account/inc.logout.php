<?php

/*
	Light Engine 1.0

	File: inc.logout.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.13.2017
*/

if(!defined('lightengine'))
{
	die('What are you doing here?');
}
	
// Выходим
$auth->logout();

// Переходим на главную страницу
header('location: index.php');

?>