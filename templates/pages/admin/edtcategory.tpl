{include file='file:core/header.tpl'}

	<div class="panel panel-default">
		<div class="panel-heading">
			<h3 class="panel-title">{$pagename}</h3>
		</div>		
		
		<div class="panel-body">
			
			{if $sent}
				{if count($error) > 0}
					<div class="panel panel-danger">
						<div class="panel-heading">
							<h3 class="panel-title">
								There were errors occurred while changing the news category
							</h3>
						</div>	
						
						<div class="panel-body">
							<ol>
								{foreach item=text from=$error}
									<li>{$text}</li>
								{/foreach}
							</ol>
						</div>
						
					</div>
				{else}
					<div class="alert alert-success">
						The news category was successfully changed!
					</div>
				{/if}
			{/if}
			
			<form method="POST" action="{$base_url}index.php?act=edtcategory&id={$category.id}">
				<input type="hidden" name="form" />
				<div class="form-group">
					<label for="name">Category name</label>
					<input type="text" class="form-control" id="name" name="name" value="{$category.name}" />
				</div>
				
				<div class="form-group">
					<input type="submit" class="btn btn-success" value="Save" />
					<a href="{$base_url}index.php?act=listnews" class="btn btn-default">Back to the list of news</a>
				</div>
				
			</form>

		</div>
	</div>

{include file='file:core/footer.tpl'}