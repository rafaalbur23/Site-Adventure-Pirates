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
		<div class="panel-heading">
			<h2 class="panel-title">{$pagename}</h2>
		</div>		
		
		<div class="panel-body">
			<img src="img/icon/{$item.icon}.png" />
			{$item.description}
		</div>
	</div>

	<div class="panel panel-default">
		<div class="panel-heading">
			<h2 class="panel-title">Summary</h2>
		</div>		
		
		<div class="panel-body">
			
			<table class="table table-bordered">
				{foreach item=$basic from=$item.basic}
					<tr>
						<th>
							{$basic.name}
						</th>
						
						<td>
							{$basic.value}
						</td>
					</tr>
				{/foreach}
			</table>
		</div>
	</div>
	
	{if count($item.bonus) > 0}
		<div class="panel panel-default">
			<div class="panel-heading">
				<h2 class="panel-title">Bonuses</h2>
			</div>		
			
			<div class="panel-body">
				
				<table class="table table-bordered">
					{foreach item=$bonus from=$item.bonus}
						<tr>
							<th>
								{$bonus.name}
							</th>
							
							<td>
								{$bonus.value}
							</td>
						</tr>
					{/foreach}
				</table>
			</div>
		</div>
	{/if}
	
	{if count($item.monsters) > 0}
		<div class="panel panel-default">
			<div class="panel-heading">
				<h2 class="panel-title">Dropped from</h2>
			</div>		
			
			<div class="panel-body">
				
				<table class="table table-condensed table-hover table-striped">
					<tr>
						<th width="2%">ID</th>
						<th width="49%">Monster name</th>
						<th>Level</th>
						<th>%</th>
					</tr>
						
					{foreach item=$monster from=$item.monsters}
						<tr>
							<td>{$monster.id}</td>
							<td>
								<a href="index.php?act=viewmonster&id={$monster.id}">
									<strong>{$monster.name}</strong>
								</a>
							</td>
							<td>{$monster.level}</td>
							<td>{$monster.chance}%</td>
						</tr>
					{/foreach}
				</table>
			</div>
		</div>
	{/if}
</div>
{include file='file:core/footer.tpl'}
