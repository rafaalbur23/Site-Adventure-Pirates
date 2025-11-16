{include file='file:core/header.tpl'}
<div class="col-xs-15">
		<div class="panel panel-default">
		
			<div class="panel-heading">Select database</div>
		
			<div class="panel-body">
				<ul class="nav nav-pills">
					<li><a href="index.php?act=items"><span class="glyphicon glyphicon-apple"></span> Items</a></li>
					<li class="active"><a href="index.php?act=monsters"><span class="glyphicon glyphicon-piggy-bank"></span> Monsters</a></li>
				</ul>
			</div>
			
		</div>

		<div class="panel panel-default">
			<div class="panel-heading">{$pagename}</div>
							
			<div class="panel-body">
			
			{if count ($monsters) > 0}
				{if $pagination.page_number > 1}
					<div class="text-center">
						<ul class="pagination">
						  <li{if $pagination.page_current eq 1} class="disabled"{/if}><a href="index.php?act=monsters&page={$pagination.page_current - 1}&cha_name={$filters.cha_name}&cha_lvl_from={$filters.cha_level_from}&cha_lvl_to={$filters.cha_level_to}">&laquo; There</a></li>
							{for $i=$pagination.start to $pagination.end}
								<li{if $i eq $pagination.page_current} class="active"{/if}><a href="index.php?act=monsters&page={$i}&cha_name={$filters.cha_name}&cha_lvl_from={$filters.cha_level_from}&cha_lvl_to={$filters.cha_level_to}">{$i}</a></li>
							{/for}
						  <li{if $pagination.page_current eq $pagination.page_number} class="disabled"{/if}><a href="index.php?act=monsters&page={$pagination.page_current + 1}&cha_name={$filters.cha_name}&cha_lvl_from={$filters.cha_level_from}&cha_lvl_to={$filters.cha_level_to}">Here &raquo;</a></li>
						</ul>
					</div>
				{/if}
				
					<table class="table table-condensed table-hover table-striped">
						<tr>
							<th width="2%">ID</th>
							<th width="49%">Monster name</th>
							<th>Level</th>
							<th>Experience</th>
						</tr>
							
						{foreach item=$monster from=$monsters}
							<tr>
								<td>{$monster.id}</td>
								<td>
									<a href="index.php?act=viewmonster&id={$monster.id}"><strong>{$monster.name}</strong></a>
								</td>
								<td>{$monster.level}</td>
								<td>{$monster.exp}</td>
							</tr>
						{/foreach}
					</table>
			{else}
				<div class="alert alert-warning">
					No monsters!
				</div>
			{/if}
			</div>	
			
		</div>
	</div>			
{include file='file:core/footer.tpl'}