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
								There were errors occurred while changing the server rules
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
						Server rules have been successfully changed!
					</div>
				{/if}
			{/if}
			
			<form method="POST" action="{$base_url}index.php?act=edtrules">
				<input type="hidden" name="form" />
					
				<div class="form-group">
					<label for="editor">Text of rules</label>
					<textarea id="editor" class="form-control" rows="15" name="text">{$rules.text}</textarea>
				</div>
			
				<div class="form-group">
					<input type="submit" class="btn btn-success" value="Save" />
					<a href="{$base_url}index.php?act=admin" class="btn btn-default">Return to administration</a>
				</div>
				
				<div class="alert alert-info">
					The server rules were updated on {$rules.time}
				</div>
				
			</form>

		</div>
	</div>

{include file='file:core/footer.tpl'}