{include file='file:core/header.tpl'}
	
	
		<div class="panel panel-default">
	
			<div class="panel-heading">
				<h3 class="panel-title">News Categories</h3>
			</div>		
		
			<div class="panel-body">
			
				{if count($categories) > 0}
					<table class="table table-hover">
						
						<tr>
							<th>№</th>
							<th>Title</th>
							<th>Total news</th>
							<th>Actions</th>
						</tr>
					
						{foreach item=category from=$categories}
							<tr>
								<td>{$category.id}</td>
								<td>{$category.name}</td>
								<td>{$category.news}</td>
								<td>
									<div class="btn-group">
										<a class="btn btn-warning btn-xs" href="{$base_url}index.php?act=edtcategory&id={$category.id}">Edit</a>
									</div>
									
									<div class="btn-group">
										<a class="btn btn-danger btn-xs" href="{$base_url}index.php?act=delcategory&id={$category.id}">Delete</a>
									</div>
								</td>
							</tr>
						{/foreach}
					
					</table>
				{else}
					<div class="alert alert-warning">
						No news categories!
					</div>
				{/if}
			
				<a href="{$base_url}index.php?act=addcategory" class="btn btn-success">
					Add news category
				</a>
			</div>
		
		</div>
	
		<div class="panel panel-default">
	
			<div class="panel-heading">
				<h3 class="panel-title">News</h3>
			</div>		
		
			<div class="panel-body">
			
				{if count($news) > 0}
					<table class="table table-hover">
						
						<tr>
							<th>№</th>
							<th>Title</th>
							<th>Category</th>
							<th>Time of publication</th>
							<th>Actions</th>
						</tr>
					
						{foreach item=record from=$news}
							<tr>
								<td>{$record.n}</td>
								<td>{$record.title}</td>
								<td>{$record.category}</td>
								<td>{$record.time}</td>
								<td>
									<div class="btn-group">
										<a class="btn btn-warning btn-xs" href="{$base_url}index.php?act=edtnews&id={$record.id}">Edit</a>
									</div>
									
									<div class="btn-group">
										<a class="btn btn-danger btn-xs" href="{$base_url}index.php?act=delnews&id={$record.id}">Delete</a>
									</div>
								</td>
							</tr>
						{/foreach}
					
					</table>
				{else}
					<div class="alert alert-warning">
						No published news!
					</div>
				{/if}
			
				<a href="{$base_url}index.php?act=addnews" class="btn btn-success">
					Publish the news
				</a>
			</div>
		
		</div>

{include file='file:core/footer.tpl'}