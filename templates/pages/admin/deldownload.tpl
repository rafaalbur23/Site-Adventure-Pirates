{include file='file:core/header.tpl'}

	<div class="panel panel-default">
		<div class="panel-heading">
			<h3 class="panel-title">{$pagename}</h3>
		</div>		
		
		<div class="panel-body">
			
			{if count($error) > 0}
				<div class="alert alert-danger">
					{foreach item=text from=$error}
						{$text}
					{/foreach}
				</div>
			{else}
				<div class="alert alert-success">
					The file <strong>{$name}</strong> was successfully deleted!
				</div>
			{/if}
			
			<a href="{$base_url}index.php?act=admin" class="btn btn-success">Back to downloads</a>
		
		</div>
	</div>

{include file='file:core/footer.tpl'}