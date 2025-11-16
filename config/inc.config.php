<?php

/*
	Light Engine 1.2

	File: inc.config.php
	Author: V3ct0r from PkoDEV.NET
	Date: 05/17/2019
*/

$config = array(

	// Server name
	'server_name' => 'Pirates Of Adventure',
	
	// Forum URL
	'forum_url' => 'https://discord.gg/prgRWDSEy8',

	// Server rates
	'rates' => array(

		'exp'      => 10,
		'party'    => 10,
		'drop'     => 2,
		'ship'     => 1,
		'fairy'    => 100,
		'resource' => 1,

	),

	// MSSQL settings
	'db' => array(

		// GameDB
		'game' => array(
			'host' => 'INSTANCE-1',
			'user' => 'ROYGAMES1',
			'pass' => '@Thisroy2022',
			'name' => 'GameDB',
		),

		// AccountServer
		'account' => array(
			'host' => 'INSTANCE-1',
			'user' => 'ROYACCS2',
			'pass' => '@Metaroy2022',
			'name' => 'AccountServer',
		),
	),

	// Rankings settings
	'rank' => array(

		// Show GM characters in the TOP
		'show_gm' => true,

		// Strongest pirates
		'strongest' => array(
			'top' => 100, // Number of the characters in the TOP
			'update_time' => 10800, // Update time interval in seconds (10800 = 3 hours)
		),

		// Richest pirates
		'richest' => array(
			'top' => 100, // Number of the characters in the TOP
			'update_time' => 10800, // Update time interval in seconds (10800 = 3 hours)
		),

		// Guilds
		'guild' => array(
			'top' => 10, // Number of the guilds in the TOP
			'update_time' => 10800, // Update time interval in seconds (10800 = 3 hours)
		),

	),

	// ReCaptcha v2
	// https://www.google.com/recaptcha/admin
	'recaptcha' => array(

		// Public key
		'public_key' => '6Lce5tMaAAAAAANcykfZnwJMQGpw_cFIQjCBVRB5',

		// Private key
		'private_key' => '6Lce5tMaAAAAAD4gkaMZZzR-9a6-c5uPU0jODkNb',
	),
	
	// Account registration settings
	'registration' => array(

		// The number of accounts that can be registered to 1 email address
		'max_email' => 3,

		// Do need to activate accounts?
		'activation' => false,

	),


	// SMTP settings (email) 
	'smtp' => array(
		
		// Login (e-mail)
		'login' => '',
		
		// Password
		'password' => '',
		
		// SMTP server host
		'host' => 'smtp.gmail.com',
		
		// SMTP server port
		'port' => '465',

	),

	// GateServer settings
	'gateserver' => array(

		'host' => '127.0.0.1',
		'port' => 434,

	),

	// Number of news per page
	'news_on_page' => 3,

	// Number of downloads per page
	'download_on_page' => 5,
	
	
	// Link where to download the monster images
	//  for game database of monsters. %d = monster ID from CharacterInfo
	'sage_cha_pic_url' => 'http://mordo.info/images/monsters/%d.jpg',
	
	// OAuth settings
	'oauth' => array(
		
		// Google
		// https://console.developers.google.com/apis/credentials/oauthclient/
		'google' => array(
			'app_name' => '',
			'client_id' => '',
			'client_secret' => '',
		),
		
		// Facebook
		// https://developers.facebook.com/apps/
		'facebook' => array(
			'app_name' => 'Rise of Pirates',
			'client_id' => '998058724704880',
			'client_secret' => '9fe679c09082dc222d0052b905d3e184',
		),
	
	),
	
	// Stall monitoring settings
	'stall_monitoring' => array(
		'enabled' => false,      // Enable or disable extenstion 
		'host' => '127.0.0.1',  // Stall server address (without http://)
		'port' => 8192,         // Stall server monitoring port
		'key' => '07042020',    // Key from StallServer.cfg
		'cache_time' => 300,    // Stall list update time in seconds
		'page_size' => 10,      // Stalls per page
	),

);

?>