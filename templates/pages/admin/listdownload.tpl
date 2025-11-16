{include file='file:core/header.tpl'}
	
		<div class="panel panel-default">
	
			<div class="panel-heading">
				<h3 class="panel-title">{$pagename}</h3>
			</div>		
		
			<div class="panel-body">
			
				{if count($downloads) > 0}
					<table class="table table-hover">
						
						<tr>
							<th>№</th>
							<th>File</th>
							<th>Size</th>
							<th>Actions</th>

						</tr>
					
						{foreach item=download from=$downloads}
							<tr>
								<td>{$download.n}</td>
								<td>{$download.title}</td>
								<td>{$download.size}</td>
								<td>
									<div class="btn-group">
										<a class="btn btn-warning btn-xs" href="{$base_url}index.php?act=edtdownload&id={$download.id}">Edit</a>
									</div>
									
									<div class="btn-group">
										<a class="btn btn-danger btn-xs" href="{$base_url}index.php?act=deldownload&id={$download.id}">Delete</a>
									</div>
								</td>
							</tr>
						{/foreach}
					
					</table>
				{else}
					<div class="alert alert-warning">
						No downloads!
					</div>
				{/if}
			
				<a href="{$base_url}index.php?act=adddownload" class="btn btn-success">
					Add file
				</a>
			</div>
		
		</div>

{include file='file:core/footer.tpl'}