<!DOCTYPE html>
<html lang="en">

	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="shortcut icon" href="{$base_url}img/icon.ico" type="image/x-icon">
		<title>{$pagename} - {$title}</title>
		<link href="{$base_url}css/bootstrap.min.css" rel="stylesheet">
		<link href="{$base_url}css/bootstrap-override.css" rel="stylesheet">
		<link href="{$base_url}css/jquery.cleditor.css" rel="stylesheet" />
		<script src="{$base_url}js/jquery.min.js"></script>
		<script src="{$base_url}js/bootstrap.min.js"></script>
		<script src="{$base_url}js/jquery.cleditor.min.js"></script>
		<script src="https://www.google.com/recaptcha/api.js"></script>
		<!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
		<!--[if lt IE 9]>
		  <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
		  <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
		<![endif]-->
		
		<script>
			$(document).ready(function () { $("#editor").cleditor(); });
		</script>
	
	</head>

	<body>

		<nav class="navbar navbar-default navbar-static-top">
			<div class="container-fluid">
				<img class="navbar-text img-rounded" src="{$base_url}img/icon.ico" alt="Icon">
				<h2 class="navbar-text">{$title}</h2>
				<span class="nav navbar-text"></span>
				<ul class="nav nav-pills navbar-text navbar-right">
					{if $auth.logged_in}
						<li><a href="{$base_url}index.php?act=logout">Logout</a></li>
					{else}
						<li{if $active eq 'login'} class="active"{/if}><a href="{$base_url}index.php?act=login">Login</a></li>
						<li{if $active eq 'register'} class="active"{/if}><a href="{$base_url}index.php?act=register">Registration</a></li>
					{/if}
				</ul>
			</div>
		</nav>

		<div class="container-fluid">

			{include file='file:sidebars/left.tpl'}