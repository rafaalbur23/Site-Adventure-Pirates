{include file='file:core/header.tpl'}

	<div class="panel panel-default">
		<div class="panel-heading">
			<h3 class="panel-title">{$pagename}</h3>
		</div>		
		
		<div class="panel-body">
			<div class="alert alert-success">
				Account <strong>{$login}</strong> was successfully activated!
			</div>
			
			<a href="{$base_url}index.php?act=admin" class="btn btn-default">Return to administration</a>
		</div>
	</div>

{include file='file:core/footer.tpl'}