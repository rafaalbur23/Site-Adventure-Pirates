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
								There were errors occurred while updating game data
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
				{/if}
				
				{if count($success) > 0}
					<div class="panel panel-success">
						<div class="panel-heading">
							<h3 class="panel-title">
								Game data successfully updated
							</h3>
						</div>	
						
						<div class="panel-body">
							<ol>
								{foreach item=text from=$success}
									<li>{$text}</li>
								{/foreach}
							</ol>
						</div>
					</div>
				{/if}
			{/if}
					
			<table class="table">
				<tr>
					<th>File</th>
					<th>Description</th>
					<th>Found</th>
				</tr>
				
				{foreach item=$file from=$files}
					<tr>
						<td>{$file.file}</td>
						<td>{$file.description}</td>
						<td>
							{if $file.exists}
								<span class="label label-success">Yes</span>
							{else}
								<span class="label label-danger">No</span>
							{/if}
						</td>
					</tr>
				{/foreach}
			</table>
			
			<form method="POST" action="{$base_url}index.php?act=edtdatabase">
				<input type="hidden" name="form" />
				
				<div class="form-group">
					<input type="submit" class="btn btn-success" value="Update" />
					<a href="{$base_url}index.php?act=admin" class="btn btn-default">Return to administration</a>
				</div>
			</form>
			
			<div class="alert alert-info">
				Place the required files in the folder <strong>{$base_path}data</strong> to update the game data.
			</div>
		
		</div>
		
	</div>

{include file='file:core/footer.tpl'}