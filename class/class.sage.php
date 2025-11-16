<?php

/*
	Light Engine 1.0

	File: class.sage.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.22.2017
*/

if(!defined('lightengine'))
{
	die('What are you doing here?');
}


// Интерфейс парсера .txt файлов
interface TxtParser
{
	// Распарсить строку
	public function parse($raw);

	// Проверить формат файла
	public function check($n);

	// Очистить старую строку
	public function clear();
};

// Базовый класс для парсера .txt файлов
abstract class BaseTxtParser implements TxtParser
{
	// Конструктор
	public function __construct($db)
	{
		$this->_db = $db;
	}

	// Дескриптор соединения с базой данных
	protected $_db;
};

// Парсер CharacterInfo.txt
class CharacterInfoParser extends BaseTxtParser
{
	// Конструктор
	public function __construct($db)
	{
		parent::__construct($db);
	}
	
	// Разобрать строку с монстром
	public function parse($raw)
	{
		$id   = intval($raw[0]);
		$name = trim($raw[1]);
		$level = intval($raw[60]);
		$hp = intval($raw[61]);
		$sp = intval($raw[63]);
		$min_atk = intval($raw[65]);
		$max_atk = intval($raw[66]);
		$pdef = intval($raw[67]);
		$def = intval($raw[68]);
		$dmg_chance = intval($raw[69]);
		$dodge = intval($raw[70]);
		$crit_chance = intval($raw[71]);
		$re_hp = intval($raw[73]);
		$re_sp = intval($raw[74]);
		$aspd = intval($raw[75]);
		$atk_radius = intval($raw[77]);
		$view_radius = intval($raw[55]);
		$speed = intval($raw[78]);
		$str = intval($raw[80]);
		$agi = intval($raw[81]);
		$acc = intval($raw[82]);
		$con = intval($raw[83]);
		$spr = intval($raw[84]);
		$exp = intval($raw[90]);
		$skillid_list = trim($raw[44]);
		$skillchange_list = trim($raw[45]);
		$drop_list = trim($raw[46]);
		$chance_list = trim($raw[47]);
		$ai = intval($raw[53]);

		
		// Добавим умение в базу данных
		$sth = $this->_db->prepare('INSERT INTO characters (id,name,level,hp,re_hp,sp,re_sp,min_atk,max_atk,def,pdef,dodge,radius_view,radius_atk,chance_dmg,chance_crit,str,acc,spr,agi,con,ai,aspd,speed,drop_list,chance_list,exp, skill_list, skillchance_list) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
		$sth->bindParam(1, $id);
		$sth->bindParam(2, $name);
		$sth->bindParam(3, $level);
		$sth->bindParam(4, $hp);
		$sth->bindParam(5, $re_hp);
		$sth->bindParam(6, $sp);
		$sth->bindParam(7, $re_sp);
		$sth->bindParam(8, $min_atk);
		$sth->bindParam(9, $max_atk);
		$sth->bindParam(10, $def);
		$sth->bindParam(11, $pdef);
		$sth->bindParam(12, $dodge);
		$sth->bindParam(13, $view_radius);
		$sth->bindParam(14, $atk_radius);
		$sth->bindParam(15, $dmg_chance);
		$sth->bindParam(16, $crit_chance);
		$sth->bindParam(17, $str);
		$sth->bindParam(18, $acc);
		$sth->bindParam(19, $spr);
		$sth->bindParam(20, $agi);
		$sth->bindParam(21, $con);
		$sth->bindParam(22, $ai);
		$sth->bindParam(23, $aspd);
		$sth->bindParam(24, $speed);
		$sth->bindParam(25, $drop_list);
		$sth->bindParam(26, $chance_list);
		$sth->bindParam(27, $exp);
		$sth->bindParam(28, $skillid_list);
		$sth->bindParam(29, $skillchange_list);

		// Выполняем запрос
		$sth->execute();

		// Удаляем запрос
		$sth = null;
	}
	
	// Проверить формат строки
	public function check($n)
	{
		return ($n == 124);
	}

	// Очистить старую таблицу
	public function clear()
	{
		$this->_db->query('DELETE FROM characters');
	}
}

// Парсер SkillInfo.txt
class SkillInfoParser extends BaseTxtParser
{
	// Конструктор
	public function __construct($db)
	{
		parent::__construct($db);
	}

	// Разобрать строку с навыком
	public function parse($raw)
	{
		// Получаем необходимые поля умения
		$id   = intval($raw[0]);
		$name = trim($raw[1]);
		$type = intval($raw[2]);
		$desc = trim($raw[70]);
		$icon = trim($raw[67]);

		// Получим описание
		if ($desc == "0")
		{
			$desc = '';
		}

		// Получим название иконки
		$pos = strrpos($icon, '.');
		if ($pos > 0) {
			$icon = substr($icon, 0, $pos);
		}
		else {
			$icon = 'error';
		}

		// Добавим умение в базу данных
		$sth = $this->_db->prepare('INSERT INTO skills (id, name, type, description, icon) VALUES (?,?,?,?,?)');
		$sth->bindParam(1, $id);
		$sth->bindParam(2, $name);
		$sth->bindParam(3, $type);
		$sth->bindParam(4, $desc);
		$sth->bindParam(5, $icon);

		// Выполняем запрос
		$sth->execute();

		// Удаляем запрос
		$sth = null;
	}

	// Проверить формат файла
	public function check($n)
	{
		return ($n == 73 || $n == 74 || $n == 75);
	}

	// Очистить старую таблицу
	public function clear()
	{
		$this->_db->query('DELETE FROM skills');
	}
};

// Парсер ItemType.txt
class ItemTypeParser extends BaseTxtParser
{
	// Конструктор
	public function __construct($db)
	{
		parent::__construct($db);
	}

	// Разобрать строку с типом предмета
	public function parse($raw)
	{
		// Получаем необходимые поля типа
		$id = intval($raw[0]);
		$name = trim($raw[1]);

		// Добавим умение в базу данных
		$sth = $this->_db->prepare('INSERT INTO itemtype (id, name) VALUES (?,?)');
		$sth->bindParam(1, $id);
		$sth->bindParam(2, $name);

		// Выполняем запрос
		$sth->execute();

		// Удаляем запрос
		$sth = null;
	}

	// Проверить формат файла
	public function check($n)
	{
		return ($n == 2);
	}

	// Очистить старую таблицу
	public function clear()
	{
		$this->_db->query('DELETE FROM itemtype');
	}
};

// Парсер ItemInfo
class ItemInfoParser extends BaseTxtParser
{

	// Конструктор
	public function __construct($db)
	{
		parent::__construct($db);
	}

	// Разобрать строку с предметом
	public function parse($raw)
	{
		// Получаем необходимые поля
		$id = intval($raw[0]);
		$name = trim($raw[1]);
		$description = trim($raw[93]);
		$type = intval($raw[10]);
		$icon = trim($raw[2]);
		$script = trim($raw[86]);
		$race = trim($raw[23]);
		$job = trim($raw[25]);
		$level = intval($raw[24]);
		$price = intval($raw[22]);
		$stacksize = intval($raw[20]);
		$canTrade = boolval($raw[16]);
		$canThrow = boolval($raw[18]);
		$canDestroy = boolval($raw[19]);
		$canPick = boolval($raw[17]);
		$pstr = intval($raw[31]);
		$pagi = intval($raw[32]);
		$pacc = intval($raw[33]);
		$pcon = intval($raw[34]);
		$pspr = intval($raw[35]);
		$paspd = intval($raw[37]);
		$pminatk = intval($raw[39]);
		$pmaxatk = intval($raw[40]);
		$pdef = intval($raw[41]);
		$pmaxhp = intval($raw[42]);
		$pmaxsp = intval($raw[43]); 
		$pdodge = intval($raw[44]);
		$phit = intval($raw[45]);
		$pcrit = intval($raw[46]);
		$phprec = intval($raw[48]);
		$psprec = intval($raw[49]);
		$pspeed = intval($raw[50]);
		$vstr = trim($raw[52]);
		$vagi = trim($raw[53]);
		$vacc = trim($raw[54]);
		$vcon = trim($raw[55]);
		$vspr = trim($raw[56]);
		$vaspd = trim($raw[58]);
		$vminatk = trim($raw[60]);
		$vmaxatk = trim($raw[61]);
		$vdef = trim($raw[62]);
		$vmaxhp = trim($raw[63]);
		$vmaxsp = trim($raw[64]);
		$vdodge = trim($raw[65]);
		$vhit = trim($raw[66]);
		$vcrit = trim($raw[67]);
		$vhprec = trim($raw[69]);
		$vsprec = trim($raw[70]);
		$vspeed = trim($raw[71]);
		$vresist = trim($raw[73]);

		// Кладем умение в базу данных
		$sql = 'INSERT INTO items (id,name,description,icon,script,race,job,level,price,stacksize,tradeable,throwable,bankable,destroyable,pstr,pagi,pcon,pspr,pacc,paspd,pminatk,pmaxatk,pdef,pmaxhp,pmaxsp,pdodge,phit,pcrit,phprec,psprec,pspeed,vstr,vagi,vcon,vspr,vacc,vaspd,vminatk,vmaxatk,vdef,vmaxhp,vmaxsp,vdodge,vhit,vcrit,vhprec,vsprec,vspeed,vresist,type) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?);';

		// Подготоавливаем запрос
		$sth = $this->_db->prepare($sql);
		$sth->bindParam(1, $id);
		$sth->bindParam(2, $name);
		$sth->bindParam(3, $description);
		$sth->bindParam(4, $icon);
		$sth->bindParam(5, $script);
		$sth->bindParam(6, $race);
		$sth->bindParam(7, $job);
		$sth->bindParam(8, $level);
		$sth->bindParam(9, $price);
		$sth->bindParam(10, $stacksize);
		$sth->bindParam(11, $canTrade);
		$sth->bindParam(12, $canThrow);
		$sth->bindParam(13, $canPick);
		$sth->bindParam(14, $canDestroy);
		$sth->bindParam(15, $pstr);
		$sth->bindParam(16, $pagi);
		$sth->bindParam(17, $pcon);
		$sth->bindParam(18, $pspr);
		$sth->bindParam(19, $pacc);
		$sth->bindParam(20, $paspd);
		$sth->bindParam(21, $pminatk);
		$sth->bindParam(22, $pmaxatk);
		$sth->bindParam(23, $pdef);
		$sth->bindParam(24, $pmaxhp);
		$sth->bindParam(25, $pmaxsp);
		$sth->bindParam(26, $pdodge);
		$sth->bindParam(27, $phit);
		$sth->bindParam(28, $pcrit);
		$sth->bindParam(29, $phprec);
		$sth->bindParam(30, $psprec);
		$sth->bindParam(31, $pspeed);
		$sth->bindParam(32, $vstr);
		$sth->bindParam(33, $vagi);
		$sth->bindParam(34, $vcon);
		$sth->bindParam(35, $vspr);
		$sth->bindParam(36, $vacc);
		$sth->bindParam(37, $vaspd);
		$sth->bindParam(38, $vminatk);
		$sth->bindParam(39, $vmaxatk);
		$sth->bindParam(40, $vdef);
		$sth->bindParam(41, $vmaxhp);
		$sth->bindParam(42, $vmaxsp);
		$sth->bindParam(43, $vdodge);
		$sth->bindParam(44, $vhit);
		$sth->bindParam(45, $vcrit);
		$sth->bindParam(46, $vhprec);
		$sth->bindParam(47, $vsprec);
		$sth->bindParam(48, $vspeed);
		$sth->bindParam(49, $vresist);
		$sth->bindParam(50, $type);

		// Выполняем запрос
		$sth->execute();

		// Удаляем запрос
		$sth = null;
	}

	// Проверить формат файла
	public function check($n)
	{
		return ($n == 94) || ($n == 95);
	}

	// Очистить старую таблицу
	public function clear()
	{
		$this->_db->query('DELETE FROM items');
	}
};

// Игровая база данных для сайта
class CSage
{

	// Конструктор
	public function __construct($dbname)
	{
		// Подключаемся к базе данных
		$this->_sagedb = new PDO($dbname);
		
		// Рейты по умолчанию x 1
		$this->_drop_rate = 1;
		$this->_exp_rate = 1;
	}

	// Деструктор
	public function __destruct()
	{
		// Отключаемся от базы данных
		$this->_sagedb = null;
	}
	
	// Получить список ошибок
	public function getErrors()
	{
		return $this->_errors;
	}
	
	// Установить рейты на опыт
	public function setExpRate($rate)
	{
		$this->_exp_rate = $rate;
	}
	
	// Установить рейты на дроп
	public function setDropRate($rate)
	{
		$this->_drop_rate = $rate;
	}

	// Загрузить .txt файл
	public function loadTxt($path)
	{
		// Очистим список ошибок
		$this->_errors = array();
		
		// Откроем файл
		$fp = @file($path);
		if (!$fp)
		{
			// Не удалось открыть файл
			throw new Exception('Could not open file ' . $path . '!');
		}

		// Получим название файла
		$name = strtolower(basename($path, '.txt'));

		// Выбираем парсер
		switch ($name)
		{
			// ItemInfo.txt
			case 'iteminfo':
				$parser = new ItemInfoParser($this->_sagedb);
				break;
			
			// CharacterInfo.txt
			case 'characterinfo':
				$parser = new CharacterInfoParser($this->_sagedb);
				break;

			// ItemType.txt
			case 'itemtype':
				$parser = new ItemTypeParser($this->_sagedb);
				break;

			// SkillInfo.txt
			case 'skillinfo':
				$parser = new SkillInfoParser($this->_sagedb);
				break;	

			// Неизвестный обработчик
			default:
				throw new Exception('Unknown file ' . $name . '!');
				break;
		}

		// Очистим старую таблицу
		$parser->clear();
		
		// Счетчик строк
		$k = 1;

		// Читаем файл построчно
		foreach ($fp as $line)
		{
			// Удаляем из строки лишние пробелы
			$line = trim($line);

			// Пропускаем пустые строки
			if (empty($line))
			{
				continue;
			}

			// Пропускаем закомментированные строки
			if (strpos($line, '//') === 0)
			{
				continue;
			}

			// Разбиваем строку по разделителю
			$raw = explode("\t", $line);

			// Проверим формат файла
			$n = count($raw);
			if (!$parser->check($n))
			{
				// Некорректный формат файла
				$this->_errors[] = sprintf('Invalid format of %d string!', $k);
				//throw new Exception('Некорректный формат файла ' . $name . '! Полей: ' . $n . '.');
				continue;
			}

			// Парсим строку
			$parser->parse($raw);
			
			// Увеличиваем число обработанных строк
			$k++;
		}
	}

	// Получить умение под ID
	public function getSkillByID($id)
	{
		// Подготовим запрос
		$sth = $this->_sagedb->prepare('SELECT * FROM skills WHERE id=?');
		$sth->bindParam(1, $id);

		// Выполним запрос
		$sth->execute();

		// Получим результат
		$sth->setFetchMode(PDO::FETCH_CLASS, 'CSkill');
		$row = $sth->fetch();

		// Проверим, что умение было найдено в базе данных
		if ($row === false) {
			// Умение не найдено в базе данных
			throw new Exception('Skill ID ' . $id . ' is not found in database!');
		}

		// Возвращаем умение
		return $row;
	}


	// Получить количество предметов
	public function getItemNumber($filter = array())
	{	
		// Формируем запрос
		$sql = '
			SELECT COUNT(*) as number
			FROM items 
			WHERE 
			 name LIKE \'%' . $filter['item_name'] . '%\' 
			 ' . ( ($filter['item_level_from'] != 0) ? ('AND level BETWEEN '. $filter['item_level_from'] . ' AND ' . $filter['item_level_to']) : '') . '   
			 ' . ( ($filter['item_type_id'] != 0) ? ('AND type = ' . $filter['item_type_id']) : '') . '
			 ' . ( ($filter['item_race_id'] != -1) ? ('AND (\',\' || race || \',\') LIKE \'%,' . $filter['item_race_id'] . ',%\'') : '') . '
			 ' . ( ($filter['item_job_id'] != -1) ? ('AND (\',\' || job || \',\') LIKE \'%,' . $filter['item_job_id'] . ',%\'') : '');
	
		// Выполняем запрос
		$sth = $this->_sagedb->query($sql);

		// Получаем результат
		$result = $sth->fetchObject();

		return $result->number;
	}
	
	// Получить количество монстров
	public function getMonsterNumber($filter = array())
	{
		// Формируем запрос
		$sql = '
			SELECT COUNT(*) as number
			FROM characters 
			WHERE 
			  name LIKE \'%' . $filter['cha_name'] . '%\' 
			  ' . ( ($filter['item_level_from'] != 0) ? ('AND level BETWEEN '. $filter['cha_level_from'] . ' AND ' . $filter['cha_level_to']) : '');
		
		// Выполняем запрос
		$sth = $this->_sagedb->query($sql);

		// Получаем результат
		$result = $sth->fetchObject();

		return $result->number;
	}
	
	// Получить список предметов
	public function getItemList($number = 25, $start = 0, $filter = array())
	{
		// Список предметов
		$items = array();
		
		// Формируем запрос
		$sql = '
			SELECT id, name, icon, description 
			FROM items 
			WHERE 
			 name LIKE \'%' . $filter['item_name'] . '%\' 
			 ' . ( ($filter['item_level_from'] != 0) ? ('AND level BETWEEN '. $filter['item_level_from'] . ' AND ' . $filter['item_level_to']) : '') . '   
			 ' . ( ($filter['item_type_id'] != 0) ? ('AND type = ' . $filter['item_type_id']) : '') . '
			 ' . ( ($filter['item_race_id'] != -1) ? ('AND (\',\' || race || \',\') LIKE \'%,' . $filter['item_race_id'] . ',%\'') : '') . '
			 ' . ( ($filter['item_job_id'] != -1) ? ('AND (\',\' || job || \',\') LIKE \'%,' . $filter['item_job_id'] . ',%\'') : '') . '
			LIMIT ' . $start . ',' . $number;
		
		// Получаем список предметов из базы данных
		$sth = $this->_sagedb->query($sql);

		// Заполняем список предметов
		while ($row = $sth->fetchObject())
		{
			// Заполняем список предметов
			$items[] = array(
				'id' => $row->id,
				'name' => $row->name,
				'icon' => $this->getIcon($row->icon),
				'description' => empty($row->description) ? 'No description' : $row->description,
			);
		}

		// Удаляем запрос
		$sth = null;

		// Отдаем список предметов
		return $items;
	}
	
		// Получить список монстров
	public function getMonsterList($number = 25, $start = 0, $filter = array())
	{
		// Список монстров
		$monsters = array();
		
		// Формируем запрос
		$sql = '
			SELECT id,name,level,exp
			FROM characters 
			WHERE 
			  name LIKE \'%' . $filter['cha_name'] . '%\' 
			  ' . ( ($filter['cha_level_from'] != 0) ? ('AND level BETWEEN '. $filter['cha_level_from'] . ' AND ' . $filter['cha_level_to']) : '') . '
			  LIMIT ' . $start . ',' . $number;
		
		// Выполняем запрос
		$sth = $this->_sagedb->query($sql);
		
		// Заполняем список монстров
		while ($row = $sth->fetchObject())
		{
			// Заполняем список предметов
			$monsters[] = array(
				'id' => $row->id,
				'name' => $row->name,
				'level' => number_format($row->level, 0, '.', ' '),
				'exp' => number_format($row->exp * $this->_exp_rate, 0, '.', ' '),
			);
		}
		
		// Удаляем запрос
		$sth = null;

		// Отдаем список монстров
		return $monsters;
	}

	// Получить предмет
	public function getItem($id)
	{
		// Подготовим запрос
		$sth = $this->_sagedb->prepare('SELECT i.*, CASE WHEN t.name IS NULL THEN \'Unknown\' ELSE t.name END AS typename FROM items AS i LEFT JOIN itemtype AS t ON(i.type = t.id) WHERE i.id=?');
		$sth->bindParam(1, $id);

		// Выполним запрос
		$sth->execute();

		// Получим результат
		$row = $sth->fetchObject();

		// Проверим, что предмет был найден в базе данных
		if ($row === false) {
			// Предмет не найден в базе данных
			throw new Exception('Item ID ' . $id . ' is not found in database!');
		}

		// Получим описание предмета
		if ($row->description != "0") {
			$description = $row->description;
		}
		else {
			$description = 'No description';
		}

		// Создаем предмет
		$item = array(
			'id' => $row->id,
			'name' => $row->name,
			'description' => $description,
			'icon' => $this->getIcon($row->icon),
			'basic' => array(),
			'bonus' => array(),
			'monsters' => array(),
		);

		// Добавляем базовые характеристики
		$this->attachBasic($item, 'Type', $row->typename);

		// Добавляем предмету характеристики
		if ($row->level > 0) {
			$this->attachBasic($item, 'Level', $row->level);
		}

		// Получаем расы персонажа
		$this->attachRaceList($item, $row->race);
		$this->attachJobList($item, $row->job);
		$this->attachBasic($item, 'Price', number_format(floor($row->price / 2), 0, '.', ' '));
		$this->attachBasic($item, 'Traded', ($row->tradeable) ? 'Yes' : 'None');
		$this->attachBasic($item, 'Discard', ($row->throwable) ? 'Yes' : 'None');
		$this->attachBasic($item, 'Destroyed',  ($row->destroyable) ? 'Yes' : 'None');
		$this->attachBasic($item, 'Banked', ($row->bankable) ? 'Yes' : 'None');
		$this->attachBasic($item, 'Stackable', ($row->stacksize == 1) ? 'None' : sprintf('by %d s.', $row->stacksize));

		// Функция
		if ($row->script != "0") {
			$this->attachBasic($item, 'Script', $row->script);
		}

		// Добавляем к предмету бонусы в процентах
		$this->attachPercentBonus($item, 'Strength', $row->pstr);
		$this->attachPercentBonus($item, 'Agility', $row->pagi);
		$this->attachPercentBonus($item, 'Constitution', $row->pcon);
		$this->attachPercentBonus($item, 'Accuracy', $row->pacc);
		$this->attachPercentBonus($item, 'Spirit', $row->pspr);
		$this->attachPercentBonus($item, 'Min. damage', $row->pminatk);
		$this->attachPercentBonus($item, 'Max. damage', $row->pmaxatk);
		$this->attachPercentBonus($item, 'Attack rate', $row->paspd);
		$this->attachPercentBonus($item, 'Hit rate', $row->phit);
		$this->attachPercentBonus($item, 'Crit rate', $row->pcrit);
		$this->attachPercentBonus($item, 'Max. HP', $row->pmaxhp);
		$this->attachPercentBonus($item, 'Max. SP', $row->pmaxsp);
		$this->attachPercentBonus($item, 'HP recovery', $row->phprec);
		$this->attachPercentBonus($item, 'SP recovery', $row->psprec);
		$this->attachPercentBonus($item, 'Defense', $row->pdef);
		$this->attachPercentBonus($item, 'Flee', $row->pdodge);
		$this->attachPercentBonus($item, 'Movement speed', $row->pspeed);
		
		// Добавляем к предмету бонусы в единицах
		$this->attachValueBonus($item, 'Strength', $row->vstr);
		$this->attachValueBonus($item, 'Agility', $row->vagi);
		$this->attachValueBonus($item, 'Constitution', $row->vcon);
		$this->attachValueBonus($item, 'Accuracy', $row->vacc);
		$this->attachValueBonus($item, 'Spirit', $row->vspr);
		$this->attachValueBonus($item, 'Min. damage', $row->vminatk);
		$this->attachValueBonus($item, 'Max. damage', $row->vmaxatk);
		$this->attachValueBonus($item, 'Attack rate', $row->vaspd);
		$this->attachValueBonus($item, 'Hit rate', $row->vhit);
		$this->attachValueBonus($item, 'Crit rate', $row->vcrit);
		$this->attachValueBonus($item, 'Max. HP', $row->vmaxhp);
		$this->attachValueBonus($item, 'Max. SP', $row->vmaxsp);
		$this->attachValueBonus($item, 'HP recovery', $row->vhprec);
		$this->attachValueBonus($item, 'SP recovery', $row->vsprec);
		$this->attachValueBonus($item, 'Defense', $row->vdef);
		$this->attachValueBonus($item, 'Physical resist', $row->vresist);
		$this->attachValueBonus($item, 'Flee', $row->vdodge);
		$this->attachValueBonus($item, 'Movement speed', $row->vspeed);
		
		// Добавим монстров
		$sql = 'SELECT id, name, level, drop_list, chance_list 
			FROM characters 
			WHERE (\',\' || drop_list || \',\') LIKE \'%,' . $row->id . ',%\'
			OR (\',\' || drop_list || \',\') LIKE \'%,0' . $row->id . ',%\'
			OR (\',\' || drop_list || \',\') LIKE \'%,00' . $row->id . ',%\'
			OR (\',\' || drop_list || \',\') LIKE \'%,000' . $row->id . ',%\'';

		// Выполняем запрос
		$stmt = $this->_sagedb->query($sql);
		
		// Шансы дропа
		$drop_chances = array();
		
		// Обрабатываем результат
		while ($cha_row = $stmt->fetchObject())
		{
			// Парсим список дропа и шанса выпадения
			$drop = explode(",", $cha_row->drop_list);
			$chance = explode(",", $cha_row->chance_list);
			
			// Ищем наш предмет в списке предметов
			foreach($drop as $key => $item_id)
			{
				// Переведем значения в число
				$key = intval($key);
				$item_id = intval($item_id);
				
				// Проверяем ID предмета
				if ($item_id == $row->id)
				{
					// Вычислим шанс дропа
					$rate =  intval($chance[$key]);
					$drop_chance = ($rate > 0) ? min(round((100 / $rate) * 100 * $this->_drop_rate, 2), 100) : 0;
	
					// Добавляем монстра в список
					$item['monsters'][] = array(
						'id' => $cha_row->id,
						'name' => $cha_row->name,
						'level' => $cha_row->level,
						'chance' => $drop_chance
					);
					
					// Запомним шанс дропа
					$drop_chances[] = $drop_chance;
					
					// Выходим из цикла
					break;
				}
			}
		}
		
		// Отсортируем массив монстров
		array_multisort($drop_chances, SORT_DESC, $item['monsters'], SORT_DESC);
		
		
		// Возвращаем умение
		return $item;	
	}
	
	// Получить монстра из базы по ID
	public function getMonster($id)
	{
		// Сформируем SQL-запрос
		$sql = 'SELECT * FROM characters WHERE id=?';
		
		// Подготовим запрос
		$stmt = $this->_sagedb->prepare($sql);
		
		// Свяжем ID монстра с запросом
		$stmt->bindParam(1, $id);
		
		// Выполним запрос
		$stmt->execute();
		
		// Получим результат
		$row = $stmt->fetchObject();

		// Проверим, что предмет был найден в базе данных
		if ($row === false) {
			// Предмет не найден в базе данных
			throw new Exception('Character ID ' . $id . ' is not found in database!');
		}
		
		// Формируем массив с информацией о монстре
		$monster = array(
			'id' => $row->id,
			'name' => $row->name,
			'level' => number_format($row->level, 0, '.', ' '),
			'hp' => number_format($row->hp, 0, '.', ' '),
			'sp' => number_format($row->sp, 0, '.', ' '),
			'rehp' => number_format($row->re_hp, 0, '.', ' '),
			'resp' => number_format($row->re_sp, 0, '.', ' '),
			'def' => number_format($row->def, 0, '.', ' '),
			'pdef' => number_format($row->pdef, 0, '.', ' '),
			'dodge' => number_format($row->dodge, 0, '.', ' '),
			'view_radius' => number_format($row->radius_view, 0, '.', ' '),
			'atk_radius' => number_format($row->radius_atk, 0, '.', ' '),
			'str' => number_format($row->str, 0, '.', ' '),
			'acc' => number_format($row->acc, 0, '.', ' '),
			'agi' => number_format($row->agi, 0, '.', ' '),
			'con' => number_format($row->con, 0, '.', ' '),
			'spr' => number_format($row->spr, 0, '.', ' '),
			'ai' => $row->ai,
			'ai_desc' => $this->getAiDescription(intval($row->ai)),
			'dmg_chance' => number_format($row->chance_dmg, 0, '.', ' '),
			'crit_chance' => number_format($row->chance_crit, 0, '.', ' '),
			'aspd' => number_format($row->aspd, 0, '.', ' '),
			'speed' => number_format($row->speed, 0, '.', ' '),
			'min_atk' => number_format($row->min_atk, 0, '.', ' '),
			'max_atk' => number_format($row->max_atk, 0, '.', ' '),
			'exp' => number_format($row->exp * $this->_exp_rate, 0, '.', ' '),
			'drop' => array(),
			'skills' => array(),
		);
		
		// Распарсим список предметов
		$drop = explode(",", $row->drop_list);
		$chance = explode(",", $row->chance_list);
		
		// Отсортируем массивы по убыванию шанса
		array_multisort($chance, SORT_ASC, $drop, SORT_ASC);
		
		foreach ($drop as $key => $item_id)
		{
			// Переведем значения в числа
			$key = intval($key);
			$item_id = intval($item_id);
			
			// Получим предмет по ID
			try
			{
				// Получаем...
				$item = $this->getItem($item_id);

				// Добавляем предмет в список
				$monster['drop'][] = array(
					'id' => $item['id'],
					'name' => $item['name'],
					'icon' => $item['icon'],
					'chance' => min(round( (100 / intval($chance[$key])) * 100 * $this->_drop_rate, 2), 100),
				);
			}
			catch (Exception $e)
			{
				
			}
		}
		
		// Распарсим список скиллов
		$skills = explode(",", $row->skill_list);
		$skills_chance = explode(",", $row->skillchance_list);
		
		// Отсортируем массивы по убыванию шанса
		array_multisort($skills_chance, SORT_DESC, $skills, SORT_DESC);
		
		foreach ($skills as $key => $skill_id)
		{
			// Переведем значения в числа
			$key = intval($key);
			$skill_id = intval($skill_id);
			
			// Проверим, что есть пара шанса использования
			if (empty(trim($skills_chance[$key])))
			{
				// Пропускаем итерацию
				continue;
			}
			
			// Получим скилл по ID
			try
			{
				// Получаем...
				$skill = $this->getSkillByID($skill_id);
				
				// Добавляем скилл монстру
				$monster['skills'][] = array(
					'id' => $skill_id,
					'name' => $skill->getName(),
					'icon' => $skill->getIcon(),
					'description' => empty(trim($skill->getDescription())) ? 'No description' : $skill->getDescription(),
					'chance' => intval($skills_chance[$key]),
				);
			}
			catch (Exception $e)
			{

			}
		}
		
		
		// Закрываем запрос
		$stmt = null;
		
		// Отдаем монстра
		return $monster;
	}
	
	
	// Получить список типов предметов
	public function getItemTypeList()
	{
		// Выполняем запрос
		$query = $this->_sagedb->query('SELECT id, name FROM itemtype');
		
		// Формируем список типов
		$list = array();
		while ($row = $query->fetchObject())
		{
			$list[] = array(
				'id' => $row->id,
				'name' => $row->name,
			);
		}
		
		// Закрываем запрос
		$query = null;
		
		// Отадем результат
		return $list;
	}
	

	// Добавить бонус в процентах к предмету
	private function attachPercentBonus(&$item, $name, $value)
	{	
		if ($value != 0)
		{
			$item['bonus'][] = array(
				'name' => $name,
				'value' => '+' . round($value / 10, 2) . '%',
			);
		}
	}

	// Добавить бонус к предмету
	private function attachValueBonus(&$item, $name, $value)
	{
		// Разобьем строку со значением 
		// на минимальный и максимальный бонус
		$pieces = explode(",", $value);

		// Минимальный и максимальный бонусы
		$min = intval($pieces[0]);
		$max = intval($pieces[1]);

		// Проверим что бонусы не равны 0
		if ( ($min == 0) && ($max == 0) )
		{
			// Не добавляем бонус
			return;
		}

		// Добавляем бонус в список
		$item['bonus'][] = array(
			'name' => $name,
			'value' => '+ ' . $min . ' - ' . $max,
		);
	}

	// Проверить, что иконка существует
	private function getIcon($icon)
	{
		if ($icon != 'error')
		{
			$path = BASE_PATH . 'img' . DIRECTORY_SEPARATOR . 'icon' . DIRECTORY_SEPARATOR . $icon . '.png';
			if (!file_exists($path))
			{
				return 'error';
			}
		}

		return $icon;
	}

	// Прикрепить список рас
	private function attachRaceList(&$item, $race)
	{
		$list = 'Any race';
		
		
		
		// Разбиваем строку на подстроки
		$raw = explode(",", $race);
		
		// Список профессий
		$races = array();
		
		// Проходим по списку провессий
		foreach($raw as $race_id)
		{
			// Переводим ID в числовой вид
			$race_id = intval($race_id);
			
			// Проверяем, что ID не отрицательный
			if ($race_id > 0)
			{
				// Получаем человеческое название расы по ID
				$races[] = getRaceById($race_id);
			}
		}
		
		// Собираем расы в строку
		if (count($races) > 0)
		{
			$list = implode(", ", $races);	
		}
		
		// Добавляем предмету профессии
		$this->attachBasic($item, 'Race', $list);
	}

	// Прикрепить список профессий
	private function attachJobList(&$item, $job)
	{
		$list = 'Any profession';
		
		// Разбиваем строку на подстроки
		$raw = explode(",", $job);
		
		// Список профессий
		$jobs = array();
		
		// Проходим по списку провессий
		foreach($raw as $job_id)
		{
			// Переводим ID в числовой вид
			$job_id = intval($job_id);
			
			// Проверяем, что ID не отрицательный
			if ($job_id > 0)
			{
				// Получаем человеческое название расы по ID
				$jobs[] = getJob($job_id);
			}
		}
		
		// Собираем расы в строку
		if (count($jobs) > 0)
		{
			$list = implode(", ", $jobs);	
		}
		
		// Добавляем предмету профессии
		$this->attachBasic($item, 'Profession', $list);
	}

	// Добавить базовую характеристику
	private function attachBasic(&$item, $name, $value)
	{
		$item['basic'][] = array('name' => $name, 'value' => $value);
	}
	
	// Получить описание AI
	private function getAiDescription($ai)
	{
		// Массив с описаниями AI
		$desc = array(
			10 => 'Attacks',
			11 => 'Attacks',
			4 => 'Follows those who summoned',
			1 => 'Not attack',
			0 => 'Doing nothing',
			2 => 'Escapes the attack',
			5 => 'Counter-attack',
		);
		
		// Проверим, что AI есть в массиве
		if (array_key_exists($ai, $desc) == true)
		{
			// Отдаем описание
			return $desc[$ai];
		}
		
		// Неизвестный AI
		return 'Unknown';
	}

	// База данных SQLite
	private $_db;
	
	// Список ошибок
	private $_errors = array();
	
	// Рейт на опыт
	private $_exp_rate;
	
	// Рейт на дроп
	private $_drop_rate;
};


// Умение
class CSkill
{

	// Конструктор
	public function __construct()
	{

	}


	// Получить ID
	public function getId()
	{
		return $this->id;
	}

	// Получить название
	public function getName()
	{
		return $this->name;
	}

	// Получить тип умения
	public function getType()
	{
		return $this->type;
	}

	// Получить описание
	public function getDescription()
	{
		return $this->description;
	}

	// Получить иконку
	public function getIcon()
	{
		return $this->icon;
	}

	// Проверить тип умения: Мирный
	public function isLifeSkill()
	{
		return ($this->type == 0);
	}

	// Проверить тип умения: Боевой
	public function isAttackSkill()
	{
		return ($this->type == 1);
	}

	// Проверить тип умения: Особый
	public function isSpecialSkill()
	{
		return ($this->type == 2);
	}

	// Отображается ли умение
	public function isVisible()
	{
		return ($this->icon != 'error');
	}


	private $id;
	private $name;
	private $type;
	private $description;
	private $icon;
};

?>