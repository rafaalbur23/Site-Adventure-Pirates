<?php

/*
	Light Engine 1.0

	File: inc.functions.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.13.2017
*/

if(!defined('lightengine'))
{
	die('What are you doing here?');
}


// Зашифровать пароль
function HashPassword($password)
{
	return strtoupper(md5($password));
}

// Проверить логин аккаунта
function ValidateLogin($login)
{
	// Длина должна быть от 5 до 15 символов
	$length = strlen($login);
	if ($length < 5 || $length > 15)
	{
		return false;
	}

	// В логине должны быть только английские
	// буквы и цифры
	if (!preg_match('|^[A-Z0-9]+$|i', $login))
	{
		return false;
	}

	return true;
}

// Проверить адрес эл. почты (email)
function ValidateEmail($email)
{
	return preg_match("/^([a-zA-Z0-9])+([\.a-zA-Z0-9_-])*@([a-zA-Z0-9_-])+(\.[a-zA-Z0-9_-]+)*\.([a-zA-Z]{2,6})$/", $email);
}

// Проверить MD5 хэш
function ValidateHash($hash)
{
	return (!empty($hash) && preg_match('/^[a-fA-F0-9]{32}$/i', $hash));
}

// Проверить ReCaptcha V2
function CheckRecaptcha($secret_key) 
{
    if (isset($_POST['g-recaptcha-response']) == false)
	{
		return false;
	}
	
	try {

        $url = 'https://www.google.com/recaptcha/api/siteverify';
        $data = ['secret'   => $secret_key,
                 'response' => $_POST['g-recaptcha-response'],
                 'remoteip' => $_SERVER['REMOTE_ADDR']];

        $options = [
            'http' => [
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => http_build_query($data) 
            ]
        ];

        $context  = stream_context_create($options);
        $result = file_get_contents($url, false, $context);
        return json_decode($result)->success;
    }
    catch (Exception $e) {
        return false;
    }
}


// Определить размер файла
function GetFileSize($size)
{
	// Порядки размера файла
	$sizes = array('Bytes', 'KBytes', 'MBytes', 'GBytes', 'TBytes');

	// Порядок нашего размера
	$n = 0; 
 
	// Определяем порядок размера файла
	while ( $n < count($sizes) && 
				(floor($size / (($n + 1) * 1024)) > 0) )
	{
		$n++;
		$size = round($size / 1024, 2);
	}

	// Отдаем строку <Размер> <Размерность>
	return $size . ' ' . $sizes[$n];
}


// Получить название расы персонажа по ID
function getRaceById($id)
{
	// Расы персонажей
	$races = array(
		1 => 'Lance',
		2 => 'Carsise',
		3 => 'Phyllis',
		4 => 'Ami',
	);

	if (array_key_exists($id, $races))
	{
		return $races[$id];
	}

	return 'Unknown race';
}

// Получить ID профессии по названию
function getJobIdByName($name)
{

	// Массив Название професcии => ID
	$job = array(

		'Newbie' => 0,
		'Swordsman' => 1,
		'Hunter' => 2,
		'Sailor' => 3,
		'Explorer' => 4,
		'Herbalist' => 5,
		'Artisan' => 6,
		'Merchant' => 7,
		'Champion' => 8,
		'Crusader' => 9,
		'White Knight' => 10,
		'Animal Tamer' => 11,
		'Sharpshooter' => 12,
		'Cleric' => 13,
		'Seal Master' => 14,
		'Captain' => 15,
		'Voyager' => 16,
		'Upstart' => 17,
		'Engineer' => 18,

	);

	// Проверим, что нам передали ID професии
	if (is_numeric($name) && in_array($name, $job))
	{
		// Название в ID
		return $name;
	}

	// Преобразовываем ключи массива в нижний регистр
	$job_l = array_change_key_case($job);

	// Преобразовываем название профессии в нижний регистр
	$name_l = strtolower($name);

	// Ищем в массиве название
	if (array_key_exists($name_l, $job_l))
	{
		// Нашли профессию в списке
		return $job_l[$name_l];
	}

	// Профессия не найдена
	return 0;
}

// Получить профессию по ID
function getJobNameById($id)
{
	// Массив Название професcии => ID
	$job = array(
		0 => 'Newbie',
		1 => 'Swordsman',
		2 => 'Hunter',
		3 => 'Sailor',
		4 => 'Explorer',
		5 => 'Herbalist',
		6 => 'Artisan',
		7 => 'Merchant',
		8 => 'Champion',
		9 => 'Crusader',
		10 => 'White Knight',
		11 => 'Animal Tamer',
		12 => 'Sharpshooter',
		13 => 'Cleric',
		14 => 'Seal Master',
		15 => 'Captain',
		16 => 'Voyager',
		17 => 'Upstart',
		18 => 'Engineer',
	);


	if (array_key_exists($id, $job))
	{
		return $job[$id];
	}

	return $job[0];
}

// Получить профессию персонажа
function getJob($id)
{
	// Массив ID профессии => Название
	$job = array(

		0 => 'Newbie',
		1 => 'Swordsman',
		2 => 'Hunter',
		3 => 'Sailor',
		4 => 'Explorer',
		5 => 'Herbalist',
		6 => 'Artisan',
		7 => 'Merchant',
		8 => 'Champion',
		9 => 'Crusader',
		10 => 'White Knight',
		11 => 'Animal Tamer',
		12 => 'Sharpshooter',
		13 => 'Cleric',
		14 => 'Seal Master',
		15 => 'Captain',
		16 => 'Voyager',
		17 => 'Upstart',
		18 => 'Engineer',

	);


	// Проверим, что нам передали ID професии
	if (!is_numeric($id))
	{
		// Название в ID
		$id = getJobIdByName($id);
	}

	// Возвращаем название профессии
	if (array_key_exists($id, $job))
	{
		return $job[$id];
	}

	// Возвращаем название профессии с ID: 0
	return $job[0];
}

// Получить название изображения
function getChaImage($icon_id, $job_id)
{
	// Список рас персонажей
	// $icon = array(1, 2, 3, 4);

	// Список профессий
	// $job = array(0, 1, 2, 4, 5, 8, 9, 12, 13, 14, 16);

	// Название изображения
	$img_name = '0_0';

	// Список Раса => Возможные профессии
	$a = array(

		1 => array(0, 1, 2, 4, 9, 12, 16),
		2 => array(0, 1, 8),
		3 => array(0, 2, 4, 5, 9, 12, 13, 14, 16),
		4 => array(0, 4, 5, 13, 14, 16),

	);

	// Проверяем расу и профессию в списке
	if (array_key_exists($icon_id, $a))
	{
		if (in_array($job_id, $a[$icon_id]))
		{
			$img_name =  $icon_id . '_' . $job_id;
		}
	}

	return $img_name;
}

// Получить 
function getBirthCity($name)
{
	$cities = array(
		'Argent City' => 'Argent City',
		'Shaitan City' => 'Shaitan City',
		'Icicle Castle' => 'Icicle Castle', 
	);

	if (array_key_exists($name, $cities))
	{
		return $cities[$name];
	}

	return 'Неизвестный';
}

// Получить навание карты
function getMapName($name)
{
	$maps = array(
		'garner' => 'Ascaron',
		'magicsea' => 'Magical Ocean',
		'darkblue' => 'Deep Blue',
	);

	if (array_key_exists($name, $maps))
	{
		return $maps[$name];
	}

	return 'Unknown area';
}


// Перевести время в секундах
// в дни, часы, минуты, секунды
function TimePassed($time)
{
	// Собираем строку с прошедшим временем
	return sprintf('%02d d. %02d h. %02d m. %02d s.',  
					$time / 86400, 
					($time % 86400) / 3600, 
					($time % 3600) / 60, 
					($time % 3600) % 60); 
}

// Человеческое отображение прошедшего времени
function TimeAgo($time)
{
	// Получим разницу времени
	$time_dif = time() - $time;

	// Вычислим количество секунд
	if ($time_dif > 0 && $time_dif < 60)
	{
		return $time_dif . ' s. ago';
	}

	// Вычислим количество минут
	if ($time_dif >= 60 && $time_dif < 3600)
	{
		return floor($time_dif / 60) . ' m. ago';
	}

	// Вычислим количество часов
	if ($time_dif >= 3600 && $time_dif < 86400)
	{
		return floor($time_dif / 3600) . ' h. ago';
	}

	// Вычислим количество дней
	if ($time_dif >= 86400 && $time_dif < 259200)
	{
		return floor($time_dif / 86400) . ' d. ago';
	}

	// Прошло более 3 дней
	return date('H:i m/d/Y', $time);
}

// Создать пагинацию
function CreatePagination($page, $items_number, $page_size)
{
	$n = 6;

	// Определим количество страниц
	$page_number = ceil($items_number / $page_size);

	// Определим текущую страницу
	$page_current = min( max($page, 1), $page_number );

	// Начальная страница
	$page_start = ($page_current - 1) * $page_size;


	if ($page_current < floor($n / 2))
	{
		$start = 1;
		$end = $n;
	}
	else
	{
		if ($page_current > $page_number - floor($n / 2))
		{
			$start = $page_number - $n + 1;
			$end = $page_number;
		}
		else
		{
			$start = max(1, $page_current - floor($n / 2) + 1);
			$end = $page_current + floor($n / 2);	
		}
	}

	$start = max(1, $start);
	$end = min($page_number, $end);

	// Возвращаем массив с результатами расчета
	return array(
		'page_size'    => $page_size,
		'page_number'  => $page_number,
		'page_current' => $page_current,
		'page_start'   => $page_start,
		'start' => $start,
		'end' => $end,
	);
}

// Получить базовый URL
function GetBaseUrl()
{

	// Определим протокол
	if(array_key_exists('HTTPS', $_SERVER) && ($_SERVER['HTTPS'] == 'on'))
	{
		$url = 'https://';
	}
	else
	{
		$url = 'http://';
	}

	$url .= $_SERVER['SERVER_NAME'].$_SERVER['SCRIPT_NAME'];
	$parts = parse_url($url);

	if (substr($parts['path'],-1,1)=='/')
		$parts['dirpath'] = $parts['path'];
	else
		$parts['dirpath'] = substr($parts['path'], 0, strrpos($parts['path'],'/') + 1);
 
	if ((int)$_SERVER['SERVER_PORT'] != 80)
	{
		$url = $parts['scheme'].'://'.$parts['host'].':'.$_SERVER['SERVER_PORT'].$parts['dirpath'];
	}
	else
	{
		$url = $parts['scheme'].'://'.$parts['host'].$parts['dirpath'];	
	}

	return $url;
}

/**
* Truncates text.
*
* Cuts a string to the length of $length and replaces the last characters
* with the ending if the text is longer than length.
*
* ### Options:
*
* - `ending` Will be used as Ending and appended to the trimmed string
* - `exact` If false, $text will not be cut mid-word
* - `html` If true, HTML tags would be handled correctly
*
* @param string  $text String to truncate.
* @param integer $length Length of returned string, including ellipsis.
* @param array $options An array of html attributes and options.
* @return string Trimmed string.
* @access public
* @link http://book.cakephp.org/view/1469/Text#truncate-1625
*/
function truncate($text, $length = 100, $options = array()) {
    $default = array(
        'ending' => '...', 'exact' => true, 'html' => false
    );
    $options = array_merge($default, $options);
    extract($options);

    if ($html) {
        if (strlen(preg_replace('/<.*?>/', '', $text)) <= $length) {
            return $text;
        }
        $totalLength = strlen(strip_tags($ending));
        $openTags = array();
        $truncate = '';

        preg_match_all('/(<\/?([\w+]+)[^>]*>)?([^<>]*)/', $text, $tags, PREG_SET_ORDER);
        foreach ($tags as $tag) {
            if (!preg_match('/img|br|input|hr|area|base|basefont|col|frame|isindex|link|meta|param/s', $tag[2])) {
                if (preg_match('/<[\w]+[^>]*>/s', $tag[0])) {
                    array_unshift($openTags, $tag[2]);
                } else if (preg_match('/<\/([\w]+)[^>]*>/s', $tag[0], $closeTag)) {
                    $pos = array_search($closeTag[1], $openTags);
                    if ($pos !== false) {
                        array_splice($openTags, $pos, 1);
                    }
                }
            }
            $truncate .= $tag[1];

            $contentLength = strlen(preg_replace('/&[0-9a-z]{2,8};|&#[0-9]{1,7};|&#x[0-9a-f]{1,6};/i', ' ', $tag[3]));
            if ($contentLength + $totalLength > $length) {
                $left = $length - $totalLength;
                $entitiesLength = 0;
                if (preg_match_all('/&[0-9a-z]{2,8};|&#[0-9]{1,7};|&#x[0-9a-f]{1,6};/i', $tag[3], $entities, PREG_OFFSET_CAPTURE)) {
                    foreach ($entities[0] as $entity) {
                        if ($entity[1] + 1 - $entitiesLength <= $left) {
                            $left--;
                            $entitiesLength += strlen($entity[0]);
                        } else {
                            break;
                        }
                    }
                }

                $truncate .= substr($tag[3], 0 , $left + $entitiesLength);
                break;
            } else {
                $truncate .= $tag[3];
                $totalLength += $contentLength;
            }
            if ($totalLength >= $length) {
                break;
            }
        }
    } else {
        if (strlen($text) <= $length) {
            return $text;
        } else {
            $truncate = substr($text, 0, $length - strlen($ending));
        }
    }
    if (!$exact) {
        $spacepos = mb_strrpos($truncate, ' ');
        if (isset($spacepos)) {
            if ($html) {
                $bits = mb_substr($truncate, $spacepos);
                preg_match_all('/<\/([a-z]+)>/', $bits, $droppedTags, PREG_SET_ORDER);
                if (!empty($droppedTags)) {
                    foreach ($droppedTags as $closingTag) {
                        if (!in_array($closingTag[1], $openTags)) {
                            array_unshift($openTags, $closingTag[1]);
                        }
                    }
                }
            }
            $truncate = substr($truncate, 0, $spacepos);
        }
    }
    $truncate .= $ending;

    if ($html) {
        foreach ($openTags as $tag) {
            $truncate .= '</'.$tag.'>';
        }
    }

    return $truncate;
}

?>