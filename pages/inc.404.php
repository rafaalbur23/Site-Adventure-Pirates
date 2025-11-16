<?php

/*
	Light Engine 1.0

	File: inc.404.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.13.2017
*/

if(!defined('lightengine'))
{
	die('What are you doing here?');
}

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => '', 'caption' => 'Error'),
);

// Отображаем главную страницу
$smarty->assign('pagename', 'Error');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'index');
$smarty->display('pages/404.tpl');

?>