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
								There were errors occurred while changing the file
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
						The file was changed successfully!
					</div>
				{/if}
			{/if}
			
			<form method="POST" action="index.php?act=edtdownload&id={$download.id}">
				<input type="hidden" name="form" />
				<div class="form-group">
					<label for="title">Name</label>
					<input type="text" class="form-control" id="title" name="title" value="{$download.title}" />
				</div>
							
				<div class="form-group">
					<label for="size">Size in bytes</label>
					<input type="text" class="form-control" id="size" name="size" value="{$download.size}" />
				</div>
				
				<div class="form-group">
					<label for="url">URL</label>
					<input type="text" class="form-control" id="url" name="url" value="{$download.url}" />
				</div>
				
				<div class="form-group">
					<label for="editor">Description</label>
					<textarea class="form-control" id="editor" rows="3" name="description">{$download.description}</textarea>
				</div>
						
				<div class="form-group">
					<input type="submit" class="btn btn-success" value="Save" />
					<a href="index.php?act=listdownload" class="btn btn-default">Back to downloads</a>
				</div>
				
			</form>

		</div>
	</div>

{include file='file:core/footer.tpl'}