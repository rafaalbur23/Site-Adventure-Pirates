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
								There were errors occurred while adding the file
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
						The file was successfully added!
					</div>
				{/if}
			{/if}
			
			<form method="POST" action="{$base_url}index.php?act=adddownload">
				<input type="hidden" name="form" />
				<div class="form-group">
					<label for="title">Name</label>
					<input type="text" class="form-control" id="title" name="title" />
				</div>

				<div class="form-group">
					<label for="size">Size in bytes</label>
					<input type="text" class="form-control" id="size" name="size" />
				</div>
				
				<div class="form-group">
					<label for="url">URL</label>
					<input type="text" class="form-control" id="url" name="url" />
				</div>
				
				<div class="form-group">
					<label for="editor">Description</label>
					<textarea class="form-control" id="editor" rows="3" name="description"></textarea>
				</div>

				<div class="form-group">
					<input type="submit" class="btn btn-success" value="Add file" />
					<a href="{$base_url}index.php?act=listdownload" class="btn btn-default">Back to downloads</a>
				</div>
				
			</form>

		</div>
	</div>

{include file='file:core/footer.tpl'}