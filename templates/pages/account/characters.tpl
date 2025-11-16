{include file='file:core/header.tpl'}

	<div class="panel panel-default">
		<div class="panel-heading">
			<h3 class="panel-title">Your characters</h3>
		</div>		
		<div class="panel-body">
			{if count($characters) > 0}
				<table class="table table-hover">
					<tr>
						<th>Character</th>
						<th>Race</th>
						<th>Level</th>
						<th>Profession</th>
						<th>Online</th>
					</tr>
					
					{foreach item=character from=$characters}
						<tr>
							<td><a href="{$base_url}index.php?act=character&cha_id={$character.id}">{$character.name}</a></td>
							<td>{$character.icon}</td>
							<td>{$character.level}</td>
							<td>{$character.job}</td>
							<td>
								{if $character.online}
									<span class="label label-success">Yes</span>
								{else}
									<span class="label label-danger">No</span>
								{/if}
							</td>
						</tr>
					{/foreach}
				</table>
			{else}
				<div class="alert alert-info">
					<p>
						You do not have any characters yet. Go into the game and create your first character!
					</p>
				</div>
			{/if}
		</div>
	</div>
	
	{if count($deleted) > 0}
		<div class="panel panel-danger">
			<div class="panel-heading">
				<h3 class="panel-title">Deleted characters</h3>
			</div>	

			
			<div class="panel-body">
				<table class="table table-hover">
					<tr>
						<th>Character</th>
						<th>Race</th>
						<th>Level</th>
						<th>Profession</th>
						<th>Removal time</th>
					</tr>
					
					{foreach item=character from=$deleted}
						<tr>
							<td><a href="{$base_url}index.php?act=character&cha_id={$character.id}">{$character.name}</a></td>
							<td>{$character.icon}</td>
							<td>{$character.level}</td>
							<td>{$character.job}</td>
							<td>{$character.deldate}</td>
						</tr>
					{/foreach}
				</table>
			</div>
			
		</div>
	{/if}
	
{include file='file:core/footer.tpl'}