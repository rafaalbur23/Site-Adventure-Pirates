<?php

/*
	Light Engine 1.0

	File: inc.edtdatabase.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.25.2017
*/

if(!defined('lightengine'))
{
	die('What are you doing here?');
}

// Проверим, что пользователь администратор
if (!$auth->getIsAdmin())
{
	header('location: index.php?act=404');
	return;
}

// Список требуемых файлов
$files = array(

	array(
		'description' => 'Item list',
		'file' => 'ItemInfo.txt',
		'path' => '',
		'exists' => false,
	),
	
	array(
		'description' => 'Monster list',
		'file' => 'CharacterInfo.txt',
		'path' => '',
		'exists' => false,
	),

	array(
		'description' => 'Item types list',
		'file' => 'ItemType.txt',
		'path' => '',
		'exists' => false,
	),

	array(
		'description' => 'Skill list',
		'file' => 'SkillInfo.txt',
		'path' => '',
		'exists' => false,
	),

);

// Проверим, что требуемые файлы загружены
foreach ($files as &$file)
{
	$file['path'] = BASE_PATH . 'data' . DIRECTORY_SEPARATOR . $file['file'];
	if (file_exists($file['path']))
	{
		$file['exists'] = true;
	}
}

unset($file);

// Проверим, что пользователь отправил форму
$sent = isset($_POST['form']);
if ($sent)
{
	// Зададим бесконечное время выполнения скрипта
	$time = ini_get('max_execution_time');
	set_time_limit(0);

	// Массив с ошибками
	$error = array();

	// Массив с обновленными таблицами
	$success = array();

	// Обновляем базу данных
	foreach ($files as $file)
	{
		if ($file['exists'])
		{
			try {
				$sage->loadTxt($file['path']);
			}
			catch (Exception $e) {
				$error[] = $e->getMessage();
				continue;
			}
			
			// Получим список ошибок
			$warnings = $sage->getErrors();
			
			// Выведем список ошибок
			if (count($warnings) > 0)
			{
				$success[] = sprintf('There are warnings when processing the file <strong>%s</strong>:', $file['file']);
				foreach ($warnings as $warning) {
					$success[] = $warning;
				}
				$success[] = 'These lines were not added to the database.';
			}
			else
			{
				$success[] = '<strong>' . $file['file'] . '</strong> is successfully updated!';
			}
		}
	}

	// Возвращаем старое время выполнения скрипта
	set_time_limit($time);

	// Отдадим ошибки в шаблон
	$smarty->assign('error', $error);
	$smarty->assign('success', $success);
}

// Хлебные крошки
$breadcrumbs = array(
	array('url' => 'index.php', 'caption' => 'Main page'),
	array('url' => 'index.php?act=admin', 'caption' => 'Administration'),
	array('url' => '', 'caption' => 'Update game database'),
);

// Отображаем страницу
$smarty->assign('pagename', 'Update game database');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'edtdatabase');
$smarty->assign('sent', $sent);
$smarty->assign('files', $files);
$smarty->display('pages/admin/edtdatabase.tpl');

?>