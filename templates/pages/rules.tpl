{include file='file:core/header.tpl'}

	<div class="panel panel-default">
	
		<div class="panel-heading">
			<h3 class="panel-title">{$pagename}</h3>
		</div>		
		
		<div class="panel-body">
			{$rules.text}
		</div>
		
		<div class="panel-footer">
			<span class="glyphicon glyphicon-pencil"></span>
			From {$rules.time}
			
			{if $auth.admin}
				<div class="btn-group pull-right">
					<a class="btn btn-warning btn-xs" href="{$base_url}index.php?act=edtrules">Edit</a>
				</div>
			{/if}
		</div>
		
	</div>

{include file='file:core/footer.tpl'}