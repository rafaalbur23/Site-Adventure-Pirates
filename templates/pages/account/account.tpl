{include file='file:core/header.tpl'}

	<div class="panel panel-default">
		<div class="panel-heading">
			<h3 class="panel-title">Your account</h3>
		</div>		
		
		<div class="panel-body">
			<table class="table table-hover">
			
				<tr>
					<th>Username</th>
					<td>{$account.login}</td>
				</tr>
				
				<tr>
					<th>Email</th>
					<td>{$account.email} <a href="{$base_url}index.php?act=changemail"><span class="label label-primary">Change</span></a></td>
				</tr>
				
				<tr>
					<th>Online</th>
					<td>
						{if $account.online}
							<span class="label label-success">Yes</span>
						{else}
							<span class="label label-danger">No</span>
						{/if}
					</td>
				</tr>
				
				<tr>
					<th>Banned</th>
					<td>
						{if $account.ban}
							<span class="label label-danger">Yes</span>
						{else}
							<span class="label label-success">No</span>
						{/if}
					</td>
				</tr>
				
				<tr>
					<th>Last login time</th>
					<td>{$account.last_login_time}</td>
				</tr>
				
				<tr>
					<th>IP address</th>
					<td>{$account.ip}</td>
				</tr>
				
				<tr>
					<th>MAC address</th>
					<td>{$account.mac}</td>
				</tr>
				
				<tr>
					<th>Total time in the game</th>
					<td>{$account.total_live_time}</td>
				</tr>
			
			</table>
		</div>
	</div>
	
	{if count($characters) > 0}
		<div class="panel panel-default">
			<div class="panel-heading">
				<h3 class="panel-title">Your characters</h3>
			</div>		
			
			<div class="panel-body">
				<ul class="list-inline text-center characters">
					{foreach item=character from=$characters}
						<li>
							<a href="{$base_url}index.php?act=character&cha_id={$character.id}">
								<p><img src="{$base_url}img/character/{$character.image}.gif" class="img-rounded" /></p>
								<p>{$character.name}</p>
							</a>
						</li>
					{/foreach}
				</ul>
			</div>
		</div>
	{/if}

{include file='file:core/footer.tpl'}