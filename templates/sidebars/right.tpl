				
				</div>
				<div class="col-md-3">
				
					<div class="panel panel-default">
						<div class="panel-heading panel-heading-lgreen">
							<h3 class="panel-title">Server status</h3>
						</div>
						<div class="panel-body">
							
							<p class="text-center">
								{if $server_online}
									<span class="label label-success text-center">Online</span>
								{else}
									<span class="label label-danger text-center">Offline</span>
								{/if}
							</p>
							
							<p>
								Server time: {$server_time}
							</p>
							
							{if $server_online}
								<p>
									{$server_stuff}
								</p>
							{/if}
						</div>
					</div>
				
				
				{if $auth.logged_in}
					<div class="panel panel-default">
						<div class="panel-heading panel-heading-lred">
							<h3 class="panel-title">Personal area</h3>
						</div>
						
						<div class="panel-body">
							<p>Hello, <span class="label label-success">{$auth.login}!</span></p>
							<div class="panel-body">
								<ul class="nav nav-pills nav-stacked">
									<li{if $active eq 'account'} class="active"{/if}><a href="{$base_url}index.php?act=account"><span class="glyphicon glyphicon-user"></span> My account</a></li>
									<li{if $active eq 'characters'} class="active"{/if}><a href="{$base_url}index.php?act=characters"><span class="glyphicon glyphicon-flash"></span> My characters</a></li>
									<li{if $active eq 'changemail'} class="active"{/if}><a href="{$base_url}index.php?act=changemail"><span class="glyphicon glyphicon-envelope"></span> Change email</a></li>
									<li{if $active eq 'changepass'} class="active"{/if}><a href="{$base_url}index.php?act=changepass"><span class="glyphicon glyphicon-asterisk"></span> Change password</a></li>
									<li{if $active eq 'changesecret'} class="active"{/if}><a href="{$base_url}index.php?act=changesecret"><span class="glyphicon glyphicon-exclamation-sign"></span> Secret code</a></li>
									<li><a href="{$base_url}index.php?act=logout"><span class="glyphicon glyphicon-log-out"></span> Logout</a></li>
								</ul>
							</div>
						</div>
					</div>
				{else}
					<div class="panel panel-default">
						<div class="panel-heading panel-heading-lred">
							<h3 class="panel-title">Login</h3>
						</div>
						
						<div class="panel-body">
							<form method="POST" action="{$base_url}index.php?act=login">
							
								<input type="hidden" name="login_form" />
								
								<div class="form-group">
									<label for="login">Username</label>
									<input type="text" class="form-control" id="login" name="login" />
								</div>
								
								<div class="form-group">
									<label for="password">Password</label>
									<input type="password" class="form-control" id="password" name="password" />
								</div>
								
								<div class="form-group">
									<a href="index.php?act=restore" class="btn btn-default">Forgot password?</a>
									<button type="submit" class="btn btn-success pull-right">Login</button>
								</div>
								
												
								<div class="form-group text-center">
									<a href="{$auth_url.google}">
										<img src="{$base_url}/img/social_icon/google.png" alt="Google" class="img-rounded" />
									</a>
									<a href="{$auth_url.facebook}">
										<img src="{$base_url}/img/social_icon/facebook.png" alt="Facebook" class="img-rounded" />
									</a>
								</div>
								
							</form>
						</div>
					</div>
				{/if}
				
				{if $auth.admin}
					
					<div class="panel panel-default">
						<div class="panel-heading panel-heading-lred">
							<h3 class="panel-title">Administration</h3>
						</div>
						
						<div class="panel-body">
							<div class="panel-body">
								<ul class="nav nav-pills nav-stacked">
									<li{if $active eq 'admin'} class="active"{/if}><a href="{$base_url}index.php?act=admin"><span class="glyphicon glyphicon-file"></span> Main</a></li>
									<li{if $active eq 'edtnews'} class="active"{/if}><a href="{$base_url}index.php?act=listnews"><span class="glyphicon glyphicon-pencil"></span> News</a></li>
									<li{if $active eq 'edtdownloads'} class="active"{/if}><a href="{$base_url}index.php?act=listdownload"><span class="glyphicon glyphicon-download"></span> Downloads</a></li>
									<li{if $active eq 'edtrules'} class="active"{/if}><a href="{$base_url}index.php?act=edtrules"><span class="glyphicon glyphicon-exclamation-sign"></span> Rules</a></li>
									<li{if $active eq 'edtdatabase'} class="active"{/if}><a href="{$base_url}index.php?act=edtdatabase"><span class="glyphicon glyphicon-search"></span> Game database</a></li>
								</ul>
							</div>
						</div>
					</div>
					
				{/if}

					
					<div class="panel panel-default">
						<div class="panel-heading panel-heading-lgreen">
							<h3 class="panel-title">Statistics</h3>
						</div>
						<div class="panel-body">
							<ul class="list-group">
							
								<li class="list-group-item borderless">
									Characters
									{if $delta.characters > 0}
										<span class="label label-success">	
											+{$delta.characters}
										</span>
									
									{/if}
									
									<span class="badge">
										{$stats.characters}
									</span>
								</li>
								
								<li class="list-group-item borderless">
									Accounts
									{if $delta.accounts > 0}
										<span class="label label-success">	
											+{$delta.accounts}
										</span>
									
									{/if}
									
									<span class="badge">
										{$stats.accounts}
									</span>
								</li>
								
								<li class="list-group-item borderless">
									Players
									{if $delta.users > 0}
										<span class="label label-success">		
											+{$delta.users}
										</span>
									
									{/if}
									
									<span class="badge">
										{$stats.users}
									</span>
								</li>
								
								<li class="list-group-item borderless">
									Online peak
									{if $delta.max_online > 0}
										<span class="label label-success">	
											+{$delta.max_online}
										</span>
									
									{/if}
									
									<span class="badge">
										{$stats.max_online}
									</span>
								</li>
								
								<li class="list-group-item borderless">
									Now playing
									{if $delta.online > 0}
										<span class="label label-success">	
											+{$delta.online}
										</span>
									
									{/if}
									
									<span class="badge">
										{$stats.online}
									</span>
								</li>
								
							</ul>
						</div>
					</div>
				</div>