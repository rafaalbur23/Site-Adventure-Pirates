<?php

/*
	Light Engine 1.0

	File: inc.block.random.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.21.2017
*/


// Рендомно сгенерируем блок
$random_block = rand(0 , 2);

// Название блока
$block_name = '';

// Определяем название блока
switch ($random_block)
{
	// Сильнейший персонаж
	case 0:
		$block_name = 'strongest';
		break;

	// Богайтеший персонаж
	case 1:
		$block_name = 'richest';
		break;

	// Последний созданный персонаж
	case 2:
		$block_name = 'newest';
		break;
}


// Подключим соотвествующий блок
require_once(BASE_PATH . 'blocks' . DIRECTORY_SEPARATOR . 'inc.block.' . $block_name . '.php');

// Передаем название блока в шаблон
$smarty->assign('block_name', $block_name);

?>