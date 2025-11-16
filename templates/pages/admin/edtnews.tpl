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
								There were errors occurred while changing the news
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
						The news was successfully changed!
					</div>
				{/if}
			{/if}
			
			<form method="POST" action="{$base_url}index.php?act=edtnews&id={$news.id}">
				<input type="hidden" name="form" />
				<div class="form-group">
					<label for="title">Title</label>
					<input type="text" class="form-control" id="title" name="title" value="{$news.title}" />
				</div>
				
				<div class="form-group">
					<label for="category">Category</label>
					<select class="form-control" name="category">
							{foreach item=category from=$categories}
								<option {if $news.cat_id eq $category.id}selected {/if}value="{$category.id}">{$category.name}</option>
							{/foreach}
					</select>
				</div>
				
				<div class="form-group">
					<label for="editor">Text</label>
					<textarea class="form-control" id="editor" rows="3" name="text">{$news.text}</textarea>
				</div>
						
				<div class="form-group">
					<input type="submit" class="btn btn-success" value="Save" />
					<a href="{$base_url}index.php?act=listnews" class="btn btn-default">Back to the list of news</a>
				</div>
				
			</form>

		</div>
	</div>

{include file='file:core/footer.tpl'}