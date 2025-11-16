<?php

/*
	Light Engine 1.0

	File: inc.functions.input.php
	Author: V3ct0r from PkoDEV.NET
	Date: 10.21.2017
*/

// Получить число через $_GET
function GET_Integer($name, $default = 0, $whitelist = array())
{
	if (isset($_GET[$name]))
	{
		$n = intval($_GET[$name]);

		if (empty($whitelist))
		{
			return $n;
		}

		if (in_array($n, $whitelist))
		{
			return $n;
		}
	}

	return $default;
}

// Получить строку через $_GET
function GET_String($name, $default = '', $whitelist = array())
{
	if (isset($_GET[$name]))
	{
		$str =  htmlspecialchars(htmlentities(strip_tags(trim($_GET[$name])), ENT_QUOTES, "UTF-8"), ENT_QUOTES);

		if (empty($whitelist))
		{
			return $str;
		}

		if (in_array($str, $whitelist))
		{
			return $str;
		}
	}

	return $default;
}

// Получить булево значение через $_GET
function GET_Boolean($name, $default = false)
{
	if (isset($_GET[$name]))
	{
		return boolval($_GET[$name]);
	}

	return $default;
}

// Получить число через $_POST
function POST_Integer($name, $default = 0, $whitelist = array())
{
	if (isset($_POST[$name]))
	{
		$n = intval($_POST[$name]);

		if (empty($whitelist))
		{
			return $n;
		}

		if (in_array($n, $whitelist))
		{
			return $n;
		}
	}

	return $default;
}

// Получить строку через $_POST
function POST_String($name, $default = '', $whitelist = array())
{
	if (isset($_POST[$name]))
	{
		$str = htmlspecialchars(htmlentities(strip_tags(trim($_POST[$name])), ENT_QUOTES, "UTF-8"), ENT_QUOTES);

		if (empty($whitelist))
		{
			return $str;
		}

		if (in_array($str, $whitelist))
		{
			return $str;
		}
	}

	return $default;
}

// Получить булево значение через $_POST
function POST_Boolean($name, $default = false)
{
	if (isset($_POST[$name]))
	{
		return boolval($_POST[$name]);
	}

	return $default;
}

?>