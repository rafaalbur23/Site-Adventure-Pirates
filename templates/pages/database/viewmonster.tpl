{include file='file:core/header.tpl'}

	<div class="panel panel-default">
		
		<div class="panel-heading">Select database</div>
		
		<div class="panel-body">
			<ul class="nav nav-pills">
				<li><a href="{$base_url}index.php?act=items"><span class="glyphicon glyphicon-apple"></span> Items</a></li>
				<li class="active"><a href="{$base_url}index.php?act=monsters"><span class="glyphicon glyphicon-piggy-bank"></span> Monsters</a></li>
			</ul>
		</div>
			
	</div>

	<div class="panel panel-default">
		<div class="panel-heading">
			<h2 class="panel-title">{$pagename}</h2>
		</div>	
		
		<div class="panel-body">
		
			<div class="row">
			  <div class="col-md-4">
				<div class="thumbnail">
				  <img src="{$character.pic_url}" />
				  <div class="caption">
					<h3>{$character.name}</h3>
				  </div>
				</div>

			  </div>
			  
			  <div class="col-sm-6 col-md-8">

				<table class="table table-hover">
					
						<tr>
							<th>Experience</th>
							<td>{$character.exp}</td>
						</tr>
					
						<tr>
							<th>Level</th>
							<td>{$character.level}</td>
						</tr>
						
						<tr>
							<th>Health Points</th>
							<td>{$character.hp}</td>
						</tr>
						
						<tr>
							<th>Spirit Points</th>
							<td>{$character.sp}</td>
						</tr>
						
						<tr>
							<th>HP recovery</th>
							<td>{$character.rehp}</td>
						</tr>
						
						<tr>
							<th>SP recovery</th>
							<td>{$character.resp}</td>
						</tr>
						
						<tr>
							<th>Damage</th>
							<td>{$character.min_atk} - {$character.max_atk}</td>
						</tr>
						
						<tr>
							<th>Attack speed</th>
							<td>{$character.aspd}</td>
						</tr>
						
						<tr>
							<th>Defense</th>
							<td>{$character.def}</td>
						</tr>
						
						<tr>
							<th>Physical resist</th>
							<td>{$character.pdef}</td>
						</tr>
				</table>
			  </div>
			  
			  <div class="panel-body">
					<table class="table table-hover">
						
						<tr>
							<th>Flee</th>
							<td>{$character.dodge}</td>
						</tr>
						
						<tr>
							<th>Hit rate</th>
							<td>{$character.dmg_chance}</td>
						</tr>
							
						<tr>
							<th>Crit rate</th>
							<td>{$character.crit_chance}</td>
						</tr>
						
						<tr>
							<th>Radius of the review</th>
							<td>{$character.view_radius}</td>
						</tr>
						
						<tr>
							<th>Radius of the prosecution</th>
							<td>{$character.atk_radius}</td>
						</tr>
							
						<tr>
							<th>Movement speed</th>
							<td>{$character.speed}</td>
						</tr>
						
						<tr>
							<th>Strength</th>
							<td>{$character.str}</td>
						</tr>
						
						<tr>
							<th>Constitution</th>
							<td>{$character.con}</td>
						</tr>	
						
						<tr>
							<th>Agility</th>
							<td>{$character.agi}</td>
						</tr>
						
						<tr>
							<th>Accuracy</th>
							<td>{$character.acc}</td>
						</tr>
						
						<tr>
							<th>Stamina</th>
							<td>{$character.spr}</td>
						</tr>
						
						<tr>
							<th>AI</th>
							<td>{$character.ai} ({$character.ai_desc})</td>
						</tr>
					</table>
				</div>
			</div>
			
			
			
		</div>
	</div>

	{if count($character.skills) > 0}
		<div class="panel panel-default">
			<div class="panel-heading">
				<h2 class="panel-title">Skill list</h2>
			</div>		
			
			<div class="panel-body">
				
				<table class="table table-condensed table-hover table-striped">
					<tr>
						<th width="2%">ID</th>
						<th width="49%">Skill name</th>
						<th>Description</th>
						<th>Chance</th>
					</tr>
						
					{foreach item=$skill from=$character.skills}
						<tr>
							<td>{$skill.id}</td>
							<td>
								<img src="img/icon/{$skill.icon}.png" />
								{$skill.name}
							</td>
							<td>{$skill.description}</td>
							<td>{$skill.chance}%</td>
						</tr>
					{/foreach}
				</table>
			</div>
		</div>
	{/if}
	
	{if count($character.drop) > 0}
		<div class="panel panel-default">
			<div class="panel-heading">
				<h2 class="panel-title">Drop list</h2>
			</div>		
			
			<div class="panel-body">
				
				<table class="table table-condensed table-hover table-striped">
					<tr>
						<th width="2%">ID</th>
						<th width="49%">Item name</th>
						<th>%</th>
					</tr>
						
					{foreach item=$item from=$character.drop}
						<tr>
							<td>{$item.id}</td>
							<td>
								<a href="{$base_url}index.php?act=viewitem&id={$item.id}">
									<img src="{$base_url}img/icon/{$item.icon}.png" />
									<strong>{$item.name}</strong>
								</a>
							</td>
							<td>{$item.chance}%</td>
						</tr>
					{/foreach}
				</table>
			</div>
		</div>
	{/if}


{include file='file:core/footer.tpl'}
