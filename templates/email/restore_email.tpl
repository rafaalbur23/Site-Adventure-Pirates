<html>
	
	<head>
		<title>Restoring your account on the server {$title}</title>
	</head>
	
	<body>
		<h1>Restoring your account on the server {$title}</h1>
		<p>You have requested the recovery of your account on the server <strong>{$title}</strong>!</p>
		<p>
			On this email address registered the following accounts:
			<ol>
				{foreach item=$account from=$accounts}
					<li><a href="{$base_url}index.php?act=restore&login={$account.login}">{$account.login}</a></li>
				{/foreach}
			</ol>
		</p>
		<p>Select the required account from the list and click on it.</p>
	</body>

</html>
