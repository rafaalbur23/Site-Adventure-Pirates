{include file='file:core/header.tpl'}

	<script>
		$(document).ready(function(){
			$('[data-toggle="tooltip"]').tooltip();
		});
	</script> 

	{if isset($error)}
		<div class="alert alert-danger">
			{$error}
		</div>
	{else}
		
		<div class="panel panel-default">
				
			<div class="panel-heading">
				<h3 class="panel-title">What do you want to buy?</h3>
			</div>
					  
			<div class="panel-body">
				<form class="form-inline" method="GET" action="{$base_url}index.php">
					<input type="hidden" name="act" value="stalls" />
					<div class="form-group">
						<input type="text" class="form-control" id="search" name="search" placeholder="Item name..." value="{$search}" />
					</div>
						
					<div class="form-group">
						<button type="sumbit" class="btn btn-success btn-md">Search</button>
					</div>
				</form>
			</div>
		</div>
			
		<div class="panel panel-default">
			
			<div class="panel-heading">
				<h3 class="panel-title">{$pagename}</h3>
			</div>		
				
			<div class="panel-body">
				{if count($stalls) > 0}
				
					{if $pagination.page_number > 1}
						<div class="text-center">
							<ul class="pagination">
							  <li{if $pagination.page_current eq 1} class="disabled"{/if}><a href="index.php?act=stalls&page={$pagination.page_current - 1}&search={$search}">&laquo; There</a></li>
								{for $i=$pagination.start to $pagination.end}
									<li{if $i eq $pagination.page_current} class="active"{/if}><a href="index.php?act=stalls&page={$i}&search={$search}">{$i}</a></li>
								{/for}
							  <li{if $pagination.page_current eq $pagination.page_number} class="disabled"{/if}><a href="index.php?act=stalls&page={$pagination.page_current + 1}&search={$search}">Here &raquo;</a></li>
							</ul>
						</div>
					{/if}
				
					<table class="table table-hover">
							
						<tr>
							<th>Stall name</th>
							<th>Character</th>
							<th>Location</th>
						</tr>
						
						{foreach item=stall from=$stalls}
							<tr>
								<td>
									<a href="{$base_url}index.php?act=viewstall&id={$stall.id}">
										{$stall.name}
									</a>
									
	
								</td>
								<td>@{$stall.player}</td>
								<td>{$stall.map} ({$stall.x}, {$stall.y})</td>
							</tr>
							<tr>
								<td colspan="3">
									{foreach item=grid from=$stall.items}
										<img width="26" height="26" src="{$base_url}img/icon/{$grid.icon}.png" class="img-thumbnail img-rounded" data-toggle="tooltip" title="{$grid.name} x {$grid.number}" />
									{/foreach}		
								</td>
							</tr>
						{/foreach}
						
					</table>
				{else}
					<div class="alert alert-warning">
						There are currently no trade stalls!
					</div>
				{/if}
			</div>

		</div>
		
		<div class="alert alert-info">
			<ul>
				<li>Total stalls online: <strong>{$online}</strong>;</li>
				<li>Trade stalls found: <strong>{$number}</strong>;</li>
				<li><strong>Note:</strong> The data on the site may differ from the situation in the game world;</li>
				<li>The list is updated every <strong>{$interval_time}</strong>;</li>
				<li>Latest stall list update <strong>{$update_time}</strong>.</li>
			</ul>
		</div>
	{/if}


{include file='file:core/footer.tpl'}