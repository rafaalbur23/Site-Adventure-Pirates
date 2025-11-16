{include file='file:core/header.tpl'}

	<div class="panel panel-default">
		<div class="panel-heading">
			<h3 class="panel-title">Character {$character.name}</h3>
		</div>		
		
		<div class="panel-body">
			{if $character.delflag}
				
				<div class="alert alert-danger">The character was deleted {$character.deldate}</div>
			
			{/if}
		
			<table class="table">
			
				<tr>
					<td class="col-xs-2" style="vertical-align: middle;" rowspan="5"><img src="{$base_url}img/character/{$character.image}.gif" class="img-rounded" /></td>
					
				</tr>
				
				<tr>
					<td>
					
						{$character.name}
							{if !$character.delflag}
								{if $character.online}
									<span class="label label-success">Online</span>
								{else}
									<span class="label label-danger">Offline</span>
								{/if}
							{/if}
					</td>
				</tr>
				
				<tr>
					<td>{$character.icon}</td>
				</tr>
				
				<tr>
					<td>Level {$character.level}, {$character.job}</td>
				</tr>
				
				<tr>
					<td>
						{if $character.guild_leader}
							<span class="label label-warning">Leader</span>
						{/if}
						{$character.guild_name}
					</td>
				</tr>
			</table>
			
			<div class="alert alert-success">
				Was born <strong>{$character.create_time}</strong> in the city of <strong>{$character.birth_city}</strong>.
			</div>
			
			<div class="panel panel-warning">
			
				<div class="panel-heading">
					<h3 class="panel-title">Location</h3>
				</div>	
				
				<div class="panel-body">
					<div class="container-fluid">
						<div class="row">
							<div class="col-md-6">
								<p>
									{$character.map} ({$character.map_x}, {$character.map_y})
								</p>
							</div>
						</div>
					</div>
				</div>
			
			</div>
			
			<div class="panel panel-success">
			
				<div class="panel-heading">
					<h3 class="panel-title">Base attributes</h3>
				</div>	
				
				<div class="panel-body">
					<ul class="list-group">
						<li class="list-group-item">Available attributes points<span class="badge badge-warning">+{$character.ap}</span></li>
						<li class="list-group-item">Strength <span class="badge badge-success">{$character.str}</span></li>
						<li class="list-group-item">Agility <span class="badge badge-success">{$character.agi}</span></li>        
						<li class="list-group-item">Constitution <span class="badge badge-success">{$character.con}</span></li>
						<li class="list-group-item">Spirit <span class="badge badge-success">{$character.spr}</span></li>
						<li class="list-group-item">Accuracy <span class="badge badge-success">{$character.acc}</span></li>
					</ul>

				</div>
			</div>

			<div class="panel panel-success">
			
				<div class="panel-heading">
					<h3 class="panel-title">Skills</h3>
				</div>	
				
				<div class="panel-body">
				
					<!-- Nav tabs -->
					<ul class="nav nav-tabs">
					  <li class="active"><a href="#attack" data-toggle="tab">Combat ({count($character.skills.attack)})</a></li>
					  <li><a href="#life" data-toggle="tab">Peaceful ({count($character.skills.life)})</a></li>
					  <li><a href="#special" data-toggle="tab">Special ({count($character.skills.special)})</a></li>
					</ul>
					
					<div class="tab-content">
					  <div class="tab-pane active" id="attack">
						<div class="panel">
							<ul class="list-group">
								<li class="list-group-item">Available skill points <span class="badge badge-warning">+{$character.tp}</span></li>
								{if count($character.skills.attack) > 0}
									{foreach item=$skill from=$character.skills.attack}
										<li class="list-group-item">
											<p>
												<img src="{$base_url}img/icon/{$skill.icon}.png" class="img-rounded" />
												<span class="label label-warning">Lv. {$skill.level}</span>
												{$skill.name}
											</p>
											{if $skill.description !== ""}<p>{$skill.description}</p>{/if}
										</li>
									{/foreach}
								{else}
									<div class="alert alert-warning">No combat skills</div>
								{/if}
							</ul>
						</div>
					  </div>
					  
					  
					  <div class="tab-pane" id="life">
						<div class="panel">
						<ul class="list-group">
							<li class="list-group-item">Available skill points <span class="badge badge-warning">+{$character.live_tp}</span></li>
							{if count($character.skills.life) > 0}
								{foreach item=$skill from=$character.skills.life}
									<li class="list-group-item">
										<p>
											<img src="{$base_url}img/icon/{$skill.icon}.png" class="img-rounded" />
											<span class="label label-warning">Lv. {$skill.level}</span>
											{$skill.name}
										</p>
										{if $skill.description !== ""}<p>{$skill.description}</p>{/if}
									</li>
								{/foreach}
							{else}
								<div class="alert alert-warning">No peaceful skills</div>
							{/if}
						</ul>
						</div>
					  </div>
					  
					  <div class="tab-pane" id="special">
						<div class="panel">
						<ul class="list-group">
		
							{if count($character.skills.special) > 0}
								{foreach item=$skill from=$character.skills.special}
									<li class="list-group-item">
										<p>
											<img src="{$base_url}img/icon/{$skill.icon}.png" class="img-rounded" />
											<span class="label label-warning">Lv. {$skill.level}</span>
											{$skill.name}
										</p>
										{if $skill.description !== ""}<p>{$skill.description}</p>{/if}
									</li>
								{/foreach}
							{else}
								<div class="alert alert-warning">No special skills</div>
							{/if}
						</ul>
						</div>
					  </div>
					</div>
				


				</div>
			</div>
			
		</div>
	</div>

{include file='file:core/footer.tpl'}