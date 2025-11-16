				
				<script type="text/javascript">
				
					function ResetItemSearch() {
						$('#item_name').val('');
						$('#item_lvl_from').val('0');
						$('#item_lvl_to').val('100');
						$('select[name="item_type"] option[value=0]').prop('selected', true);
						$('select[name="item_race"] option[value=-1]').prop('selected', true);
						$('select[name="item_job"] option[value=-1]').prop('selected', true);
					}
					
					function ResetMonsterSearch() {
						$('#cha_name').val('');
						$('#cha_lvl_from').val('0');
						$('#cha_lvl_to').val('100');
					}
					
				</script>
				
				<div class="col-md-3">
				
					<div class="panel panel-default">
						<div class="panel-heading panel-heading-deepskyblue">
							<h3 class="panel-title">Menu</h3>
						</div>
						<div class="panel-body">
							<ul class="nav nav-pills nav-stacked">
							  <li{if $active eq 'index'} class="active"{/if}><a href="{$base_url}index.php?act=index"><span class="glyphicon glyphicon-home"></span> Main page</a></li>
							  <li><a href="{$forum_url}"><span class="glyphicon glyphicon-comment"></span> Forum</a></li>
							  <li{if $active eq 'rules'} class="active"{/if}><a href="{$base_url}index.php?act=rules"><span class="glyphicon glyphicon-exclamation-sign"></span> Server rules</a></li>
								{if !$auth.logged_in}
									<li {if $active eq 'register'} class="active"{/if}><a href="{$base_url}index.php?act=register"><span class="glyphicon glyphicon-plus-sign"></span> Registration</a></li>
								{/if}
							  <li{if $active eq 'downloads'} class="active"{/if}><a href="{$base_url}index.php?act=downloads"><span class="glyphicon glyphicon-download"></span> Downloads</a></li>
							  <li{if $active eq 'rank'} class="active"{/if}><a href="{$base_url}index.php?act=rank"><span class="glyphicon glyphicon-th-list"></span> Rankings</a></li>
							  <li{if $active eq 'database'} class="active"{/if}><a href="{$base_url}index.php?act=items"><span class="glyphicon glyphicon-search"></span> Game database</a></li>
								{if $stalls_enabled eq true}
									<li{if $active eq 'stalls'} class="active"{/if}><a href="{$base_url}index.php?act=stalls"><span class="glyphicon glyphicon-usd"></span> Trade stalls</a></li>
								{/if}
							  <li{if $active eq 'donate'} class="active"{/if}><a href="{$base_url}index.php?act=donate"><span class="glyphicon glyphicon-usd"></span> Donations</a></li>
							
							</ul>
						</div>
					</div>
					
					{if $active eq 'stalls'}
						<div class="panel panel-default">
							<div class="panel-heading panel-heading-orange">
								<h3 class="panel-title">Stall search</h3>
							</div>
							
							<div class="panel-body">
								<form method="GET" action="{$base_url}index.php">

									<input type="hidden" name="act" value="stalls" />

									<div class="form-group">
										<input type="text" class="form-control" id="search" name="search" placeholder="Item name..." value="{$search}"/>
									</div>

									<div class="form-group">
										<input type="submit" class="btn btn-success" value="Search" />
									</div>

								</form>
							</div>
						</div>
					{/if}
					
					{if $active eq 'database'}
					<div class="panel panel-default">
						<div class="panel-heading panel-heading-orange">
							<h3 class="panel-title">Database search</h3>
						</div>
						
						
						<div class="panel-body">
						
							<ul class="nav nav-tabs">
							  <li{if $selected_db eq 'items'} class="active"{/if}><a href="#items" data-toggle="tab">Items</a></li>
							  <li{if $selected_db eq 'monsters'} class="active"{/if}><a href="#monsters" data-toggle="tab">Monsters</a></li>
							</ul>
						
							<div class="tab-content">	
								<div class="tab-pane{if $selected_db eq 'items'} active{/if}" id="items">
									<div class="panel-body">
										<form method="GET" action="{$base_url}index.php">
										
											<input type="hidden" name="act" value="items" />
											
											<div class="form-group">
												<input type="text" class="form-control" id="item_name" name="item_name" placeholder="Item name" value="{$filters.item_name}" />
											</div>
									
											<div class="form-group">
												Level from &nbsp &nbsp &nbsp to
												<div class="row">
													<div class="col-sm-4 tight-gutter"><input type="text" class="form-control" id="item_lvl_from" name="item_lvl_from" value="{$filters.item_level_from}" /></div>
													 <div class="col-sm-4 tight-gutter"><input type="text" class="form-control" id="item_lvl_to" name="item_lvl_to" value="{$filters.item_level_to}" /></div>
												</div>
											</div>
											
											<div class="form-group">
												<select class="form-control" name="item_type">
													<option value="0">Any type</option>
													{foreach item=item_type from=$item_types}
														<option {if $filters.item_type_id eq $item_type.id}selected {/if}value="{$item_type.id}">{$item_type.name}</option>
													{/foreach}
												</select>
											</div>
											
											<div class="form-group">
												<select class="form-control" name="item_race">
													<option {if $filters.item_race_id eq -1}selected {/if} value="-1">Any race</option>
													<option {if $filters.item_race_id eq 1}selected {/if} value="1">Lance</option>
													<option {if $filters.item_race_id eq 2}selected {/if} value="2">Carsise</option>
													<option {if $filters.item_race_id eq 3}selected {/if} value="3">Phyllis</option>
													<option {if $filters.item_race_id eq 4}selected {/if} value="4">Ami</option>
												</select>
											</div>
											
											<div class="form-group">
												<select class="form-control" name="item_job">
													<option {if $filters.item_job_id eq -1}selected {/if}value="-1">Any profession</option>
													<option {if $filters.item_job_id eq 0}selected {/if}value="0">Newbie</option>
													<option {if $filters.item_job_id eq 1}selected {/if}value="1">Swordsman</option>
													<option {if $filters.item_job_id eq 2}selected {/if}value="2">Hunter</option>
													<option {if $filters.item_job_id eq 4}selected {/if}value="4">Explorer</option>
													<option {if $filters.item_job_id eq 5}selected {/if}value="5">Herbalist</option>
													<option {if $filters.item_job_id eq 8}selected {/if}value="8">Champion</option>
													<option {if $filters.item_job_id eq 9}selected {/if}value="9">Crusader</option>
													<option {if $filters.item_job_id eq 12}selected {/if}value="12">Sharpshooter</option>
													<option {if $filters.item_job_id eq 13}selected {/if}value="13">Cleric</option>
													<option {if $filters.item_job_id eq 14}selected {/if}value="14">Seal Master</option>
													<option {if $filters.item_job_id eq 16}selected {/if}value="16">Voyager</option>
												</select>
											</div>
											
											<div class="form-group">
												<input type="submit" class="btn btn-success" value="Search" />
												<input type="button" class="btn btn-danger" value="Reset" onClick="ResetItemSearch();" />
											</div>
										
										</form>
								</div>
							</div>
							
							<div class="tab-pane{if $selected_db eq 'monsters'} active{/if}" id="monsters">
								<div class="panel-body">
									<form method="GET" action="{$base_url}index.php">
										
											<input type="hidden" name="act" value="monsters" />
											
											<div class="form-group">
												<input type="text" class="form-control" id="cha_name" name="cha_name" placeholder="Monster name" value="{$filters.cha_name}"/>
											</div>
									
											<div class="form-group">
												Level from &nbsp &nbsp &nbsp to
												<div class="row">
													<div class="col-sm-4 tight-gutter"><input type="text" class="form-control" id="cha_lvl_from" name="cha_lvl_from" value="{$filters.cha_level_from}" /></div>
													 <div class="col-sm-4 tight-gutter"><input type="text" class="form-control" id="cha_lvl_to" name="cha_lvl_to" value="{$filters.cha_level_to}" /></div>
												</div>
											</div>
											
											<div class="form-group">
												<input type="submit" class="btn btn-success" value="Search" />
												<input type="button" class="btn btn-danger" value="Reset" onClick="ResetMonsterSearch();" />
											</div>
										
									</form>
								</div>
							</div>
							
						</div>
					</div>
				</div>
				{/if}
						
					<div class="panel panel-default">
						<div class="panel-heading panel-heading-orange">
							<h3 class="panel-title">Server rates</h3>
						</div>
						<div class="panel-body">
							<ul class="list-group">
								<li class="list-group-item borderless">
									<span class="badge">{$rates.exp}x</span>
									Exp Solo
								</li>
								<li class="list-group-item borderless">
									<span class="badge">{$rates.party}x</span>
									Exp Party
								</li>
								<li class="list-group-item borderless">
									<span class="badge">{$rates.drop}x</span>
									Drop
								</li>
								<li class="list-group-item borderless">
									<span class="badge">{$rates.fairy}x</span>
									Pet Growth
								</li>
								<li class="list-group-item borderless">
									<span class="badge">{$rates.ship}x</span>
									Exp Ship
								</li>
								<li class="list-group-item borderless">
									<span class="badge">{$rates.resource}x</span>
									Resources Drop
								</li>
							</ul>
						</div>
					</div>
					
					{include file="file:pages/block_$block_name.tpl"}
					
				</div>

				<div class="col-md-6">			
				
				<ol class="breadcrumb">
					{foreach item=breadcrumb from=$breadcrumbs}
						
							{if $breadcrumb.url eq ""}
								<li class="active">
									{$breadcrumb.caption}
								</li>
							{else}
								<li>
									<a href="{$breadcrumb.url}">{$breadcrumb.caption}</a>
								</li>
							{/if}
					{/foreach}
				</ol>
				    