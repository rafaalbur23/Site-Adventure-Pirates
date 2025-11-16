{include file='file:core/header.tpl'}

		<div class="panel panel-primary">
	
			<div class="panel-heading">
				<h3 class="panel-title">Actions</h3>
			</div>		
			
			<div class="panel-body">
				<ul class="nav nav-pills">
					<li><a href="{$base_url}index.php?act=listnews"><span class="glyphicon glyphicon-pencil"></span> News</a></li>
					<li><a href="{$base_url}index.php?act=listdownload"><span class="glyphicon glyphicon-download"></span> Downloads</a></li>
					<li><a href="{$base_url}index.php?act=edtrules"><span class="glyphicon glyphicon-exclamation-sign"></span> Server rules</a></li>
					<li><a href="{$base_url}index.php?act=edtdatabase"><span class="glyphicon glyphicon-search"></span> Game data</a></li>
				</ul>
			</div>
		</div>
	
	
		<div class="panel panel-default">
	
			<div class="panel-heading">
				<h3 class="panel-title">Requests for account recovery</h3>
			</div>		
			
			<div class="panel-body">
				{if count($restore_accounts) > 0}
					<table class="table table-hover">
						
						<tr>
							<th>Account</th>
							<th>Email</th>
							<th>Request time</th>
						</tr>
					
						{foreach item=account from=$restore_accounts}
							<tr>
								<td>{$account.login}</td>
								<td>{$account.email}</td>
								<td>{$account.time}</td>
							</tr>
						{/foreach}
					</table>
				{else}
					<div class="alert alert-success">
						No requests
					</div>
				{/if}
			</div>
		</div>
	
	
	{if $activation_enabled}
		<div class="panel panel-default">
	
			<div class="panel-heading">
				<h3 class="panel-title">Accounts pending activation</h3>
			</div>		
		
			<div class="panel-body">
				{if count($pending_accounts) > 0}
					<table class="table table-hover">
						
						<tr>
							<th>Account</th>
							<th>Email</th>
							<th>Actions</th>
						</tr>
					
						{foreach item=account from=$pending_accounts}
							<tr>
								<td>{$account.login}</td>
								<td>{$account.email}</td>
								<td>
									<div class="btn-group">
										<a class="btn btn-success btn-xs" href="{$base_url}index.php?act=activate&hash={$account.hash}">Activate</a>
									</div>
								</td>
							</tr>
						{/foreach}
					</table>
				{else}
					<div class="alert alert-success">
						All accounts are activated
					</div>
				{/if}
			</div>
		</div>
	{/if}


{include file='file:core/footer.tpl'}