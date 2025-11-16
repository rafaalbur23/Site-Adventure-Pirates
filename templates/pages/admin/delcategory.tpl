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
					The news category <strong>{$category_name}</strong> was successfully deleted!
				</div>
			{/if}
			
			<a href="index.php?act=listnews" class="btn btn-success">Back to the list of news</a>
		
		</div>
	</div>

{include file='file:core/footer.tpl'}