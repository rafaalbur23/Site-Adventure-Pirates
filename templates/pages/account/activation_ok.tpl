{include file='file:core/header.tpl'}

	<div class="panel panel-default">
		<div class="panel-heading">
			<h3 class="panel-title">{$pagename}</h3>
		</div>		
		
		<div class="panel-body">
			<div class="alert alert-success">
				Your account <strong>{$login}</strong> has been successfully activated! Now you can <strong><a href="{$base_url}index.php?act=login&login={$login}">login</a></strong>.
			</div>
		</div>
	</div>

{include file='file:core/footer.tpl'}