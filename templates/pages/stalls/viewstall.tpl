{include file='file:core/header.tpl'}

	<style>
		.table > tbody > tr > td {
			 vertical-align: middle;
		}
	</style>

	{if isset($error)}
		<div class="alert alert-danger">
			{$error}
		</div>
	{else}
	
		<div class="panel panel-default">
			
			<div class="panel-heading">
				<h3 class="panel-title">'{$stall.name}'</h3>
			</div>		
				
			<div class="panel-body">
				<table class="table table-hover">
				
					<tr>
						<th>Seller</th>
						<td>@{$stall.cha_name}</td>
					</tr>
					
					<tr>
						<th>Location</th>
						<td>{$stall.map} ({$stall.pos_x}, {$stall.pos_y})</td>
					</tr>
					
					<tr>
						<th>Online</th>
						<td>
							{if $stall.is_online eq true}
								<span class="label label-success">Yes</span>
							{else}
								<span class="label label-danger">No</span>
							{/if}
						</td>
					</tr>
					
					<tr>
						<th>Cells</th>
						<td>{$stall.total_cells}</td>
					</tr>
					
					<tr>
						<th>Total items</th>
						<td>x {$stall.total_items}</td>
					</tr>
					
					<tr>
						<th>Total earnings</th>
						<td>${$stall.total_price}</td>
					</tr>
					
					<tr>
						<th>Opened time</th>
						<td>{$stall.create_time}</td>
					</tr>
					
					<tr>
						<th>Working time</th>
						<td>{$stall.working_time}</td>
					</tr>
					
					<tr>
						<th>Last update</th>
						<td>{$stall.update_time}</td>
					</tr>
				</table>
			</div>

		</div>
		
		<div class="panel panel-default">
			
			<div class="panel-heading">
				<h3 class="panel-title">Items</h3>
			</div>		
				
			<div class="panel-body">
				<table class="table table-hover">
					<tr>
						<th>Cell</th>
						<th>Item</th>
						<th>Quantity left</th>
						<th>Price</th>
					</tr>
					
					{foreach item=cell from=$stall.items}
						<tr>
							<td>{$cell.pos + 1}</td>
							<td>
								<img src="{$base_url}img/icon/{$cell.icon}.png" class="img-thumbnail img-rounded" />
								<a href="{$base_url}index.php?act=viewitem&id={$cell.id}">{$cell.name}</a>
							</td>
							<td>x {$cell.number}</td>
							<td>${$cell.price}</td>
						</tr>
					{/foreach}
				
				</table>
			</div>

		</div>
		
		<div class="alert alert-info">
			<strong>Note:</strong> The data on the site may differ from the situation in the game world.
		</div>
	{/if}

{include file='file:core/footer.tpl'}