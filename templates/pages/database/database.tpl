{include file='file:core/header.tpl'}
<div class="col-xs-15">
		<div class="panel panel-default">
		
			<div class="panel-heading">Select database</div>
		
			<div class="panel-body">
				<ul class="nav nav-pills">
					<li class="active"><a href="index.php?act=items"><span class="glyphicon glyphicon-apple"></span> Items</a></li>
					<li><a href="index.php?act=monsters"><span class="glyphicon glyphicon-piggy-bank"></span> Monsters</a></li>
				</ul>
			</div>
			
		</div>

		<div class="panel panel-default">
			<div class="panel-heading">{$pagename}</div>
							
			<div class="panel-body">
			
			{if count ($items) > 0}
				{if $pagination.page_number > 1}
					<div class="text-center">
						<ul class="pagination">
						  <li{if $pagination.page_current eq 1} class="disabled"{/if}><a href="index.php?act=items&page={$pagination.page_current - 1}&item_name={$filters.item_name}&item_lvl_from={$filters.item_level_from}&item_lvl_to={$filters.item_level_to}&item_type={$filters.item_type_id}&item_race={$filters.item_race_id}&item_job={$filters.item_job_id}">&laquo; There</a></li>
							{for $i=$pagination.start to $pagination.end}
								<li{if $i eq $pagination.page_current} class="active"{/if}><a href="index.php?act=items&page={$i}&item_name={$filters.item_name}&item_lvl_from={$filters.item_level_from}&item_lvl_to={$filters.item_level_to}&item_type={$filters.item_type_id}&item_race={$filters.item_race_id}&item_job={$filters.item_job_id}">{$i}</a></li>
							{/for}
						  <li{if $pagination.page_current eq $pagination.page_number} class="disabled"{/if}><a href="index.php?act=items&page={$pagination.page_current + 1}&item_name={$filters.item_name}&item_lvl_from={$filters.item_level_from}&item_lvl_to={$filters.item_level_to}&item_type={$filters.item_type_id}&item_race={$filters.item_race_id}&item_job={$filters.item_job_id}">Here &raquo;</a></li>
						</ul>
					</div>
				{/if}
				
					<table class="table table-condensed table-hover table-striped">
						<tr>
							<th width="2%">ID</th>
							<th width="49%">Item name</th>
							<th>Description</th>
						</tr>
							
						{foreach item=$item from=$items}
							<tr>
								<td>{$item.id}</td>
								<td>
									<a href="index.php?act=viewitem&id={$item.id}">
										<img src="img/icon/{$item.icon}.png" />
										<strong>{$item.name}</strong>
									</a>
								</td>
								<td>{$item.description}</td>
							</tr>
						{/foreach}
					</table>
			{else}
				<div class="alert alert-warning">
					No items!
				</div>
			{/if}
			</div>	
			
		</div>
		</div>		
{include file='file:core/footer.tpl'}