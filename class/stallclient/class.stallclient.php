<?php

/*
	Light Engine 1.1

	File: class.stallclient.php
	Author: V3ct0r from PkoDEV.NET
	Date: 05.10.2020
*/

if(!defined('lightengine'))
{
	die('What are you doing here?');
}

// Коды ошибок сервера
abstract class StallClientErrorCode
{
    const ERROR_NONE = 0;
    const ERROR_CONNECT = 1;
	const ERROR_ANSWER = 2;
	const ERROR_INVALID = 3;
};

// Интерфейс для класса кэширования
interface ICache
{
	// Проверить, что ларьке есть в кеше
	public function is_cached(): bool;
	
	// Получить ларьки из кеша
	public function get_stalls() : array;
	
	// Кэшировать ларьки
	public function set_stalls($stalls, $time) : void;
};

// Класс предмета
class StallClientItem
{
	// Название предмета
	public $name;
	
	// Иконка
	public $icon;
	
	// Описание предмета
	public $description;
	
	// Конструктор
	public function __construct()
	{
		$this->name = 'Unknown item';
		$this->icon = 'error';
		$this->description = 'No description'; 		
	}
};

// Интерфейс для получения информации о предмете
interface IItemInfo
{
	// Получить данные о предмете
	public function get_item_info($id) : StallClientItem;
};


// Исключение для клиента мониторинга торговых ларьков
class StallClientException extends Exception
{
	// Конструктор
	public function __construct($message, $code = 0, Exception $previous = null)
	{
		parent::__construct($message, $code, $previous);
	}
};

// Класс для работы с мониторингом сервера ларьков
class StallClient
{
	// Адрес сервера
	private $host;
	
	// Порт сервера
	private $port;
	
	// Ключ API
	private $api_key;
	
	// Время обновления списка ларьков
	private $cache_time;
	
	// Объект для получения информации о предмета по его ID
	private $iteminfo_obj;
	
	// Объект для кэширования данных от сервера
	private $cache_obj;
	
	
	
	// Конструктор
	public function __construct($host, $port, $key, $cache_time)
	{
		// Инициализирем данные для подключения к серверу
		$this->host = $host;
		$this->port = $port;
		$this->api_key = $key;
		
		// Запоминаем время кэширования
		$this->cache_time = $cache_time;
		
		// Устанавливаем нулевой указатель на объект предметов
		$this->iteminfo_obj = null;
		
		// Устанавливаем нулевой указатель на объект кэширования
		$this->cache_obj = null;
	}
	
	// Установить объект для получения информации о предмета по его ID
	public function set_iteminfo_obj(IItemInfo $iteminfo) : void
	{
		$this->iteminfo_obj = $iteminfo;
	}
	
	// Установить объект для кэширования данных от сервера
	public function set_cache_obj(ICache $cache) : void
	{
		$this->cache_obj = $cache;
	}
	
	
	// Получить список ларьков
	public function get_stall_list() : array
	{
		// Проверим, что установлен объект для кэширования
		if ($this->cache_obj != null)
		{
			// Проверим, что список ларьков есть в кэше
			if ($this->cache_obj->is_cached() == true)
			{
				// Отдаем данные из кэша
				return $this->cache_obj->get_stalls();
			}
		}
		
		// Загружаем список ларьков из сервера
		$stalls = $this->load_from_server();
		
		// Добавляем список ларьков в кэш
		if ($this->cache_obj != null)
		{
			$this->cache_obj->set_stalls($stalls, $this->cache_time);
		}
		
		return $stalls;
	}
	
	// Загрузить список ларьков с сервера
	private function load_from_server() : array
	{
		// Настройки функции file_get_contents
		$ctx = stream_context_create(
			array(
				'http' => array(
					'timeout' => 10, // 10 секунд
					'ignore_errors' => true,
				),
			),
		);

		// Подключаемся к серверу
		$data = @file_get_contents(
			sprintf(
				'http://%s:%d/stalls?api_key=%s',
				$this->host,
				$this->port,
				$this->api_key
			),
			false,
			$ctx
		);
		
		// Проверим работу функции file_get_contents
		if ($data === false || is_array($http_response_header) === false)
		{
			// Не удалось подключиться к серверу
			throw new StallClientException(
				'Cannot connect to StallServer!',
				StallClientErrorCode::ERROR_CONNECT
			);
		}
		
		// Разберем код ошибки
		preg_match(
			'{HTTP\/\S*\s(\d{3})}',
			$http_response_header[0], 
			$match
		);
		
		// Получим код ошибки
		$status = intval($match[1]);
		
		// Проверим код ошибки
		if ($status != 200)
		{
			// Сервер отдал ошибку
			throw new StallClientException(
				sprintf('StallServer returned error %d!', $status),
				StallClientErrorCode::ERROR_ANSWER
			);
		}
		
		// Разбираем данные от сервера
		$ret = @json_decode($data, true);
	
		// Проверим данные от сервера
		if (is_array($ret) === false)
		{
			// Сервер отдал некорректные данные
			throw new StallClientException(
				sprintf('StallServer returned invalid data!', $status),
				StallClientErrorCode::ERROR_INVALID
			);
		}
		
		// Список ларьков
		$stalls = array();
		
		// Перебираем данные от сервера
		foreach ($ret as $stall)
		{
			// Сформируем список предметов текущего ларька
			$items = array();
			
			// Пройдемся по предметам
			foreach ($stall['items'] as $item)
			{
				// Создаем предмет
				$extended_item = array(
					'pos' => intval($item['grid']),
					'id' => intval($item['id']),
					'price' => intval($item['gold']),
					'number' => intval($item['n']),
				);
				
				// Проверим, что подключен объект для работы с ItemInfo
				if ($this->iteminfo_obj == null)
				{
					// Создаем информацию о предмете по умолчанию
					$iteminfo = new StallClientItem();
				}
				else
				{
					// Получаем предмет по ID
					$iteminfo = $this->iteminfo_obj->get_item_info(
						$extended_item['id']
					);
				}
				
				// Устанавливаем информацю о предмете
				$extended_item['name'] = $iteminfo->name;
				$extended_item['icon'] = $iteminfo->icon;
				$extended_item['description'] = $iteminfo->description; 	
				
				// Кладем предмет в список
				$items[] = $extended_item;
			}
			
			// Создаем ларек
			$stalls[] = array(
				'id' => intval($stall['id']),
				'name' => $stall['title'],
				'cha_name' => $stall['name'],
				'map' => $stall['map'],
				'pos_x' => intval($stall['x']),
				'pos_y' => intval($stall['y']),
				'create_time' => intval($stall['time']),
				'is_online' => boolval($stall['online']),
				'items' => $items,
			);
		}
		
		// Отдаем результат
		return array(
			'time' => time(),
			'data' => $stalls
		);
	}
	
};

?>