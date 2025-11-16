{include file='file:core/header.tpl'}

	<div class="panel panel-default">
	
		<div class="panel-heading">
			<h3 class="panel-title">{$pagename}</h3>
		</div>	
		
		<div class="panel-body">
			
			{if $oauth.action eq 'login'}
		
				{if count($error) > 0}
				
					<div class="panel panel-danger">
						<div class="panel-heading">
							<h3 class="panel-title">
								There were errors during the login
							</h3>
						</div>	
						
						<div class="panel-body">
							<ol>
								{foreach item=text from=$error}
									<li>{$text}</li>
								{/foreach}
							</ol>
						</div>
						
					</div>
				
				{/if}
			
				<form method="POST" action="{$base_url}index.php?act=login">
				
					<input type="hidden" name="login_form" />
					
					<div class="form-group">
						<label for="login">Username</label>
						<input type="text" class="form-control" id="login" name="login" value="{$form.login}" />
					</div>
					
					<div class="form-group">
						<label for="password">Password</label>
						<input type="password" class="form-control" id="password" name="password" value="{$form.password}" />
					</div>
					
					<div class="form-group">
						<div class="g-recaptcha" data-sitekey="{$recaptcha_key}"></div>
					</div>	
						
					<div class="form-group">	
						<a href="{$base_url}index.php?act=restore" class="btn btn-default">Forgot password?</a>
						<button type="submit" class="btn btn-success pull-right">Login</button>
						<a href="{$auth_url.google}">
							<img src="{$base_url}/img/social_icon/google.png" alt="Google" class="img-rounded" />
						</a>
				
						<a href="{$auth_url.facebook}">
							<img src="{$base_url}/img/social_icon/facebook.png" alt="Facebook" class="img-rounded" />
						</a>
					
					</div>
					
				</form>
				
			{/if}
			
			{if $oauth.action eq 'register'}
			
				{if count($error) > 0}
				
					<div class="panel panel-danger">
						<div class="panel-heading">
							<h3 class="panel-title">
								There were errors during the login
							</h3>
						</div>	
						
						<div class="panel-body">
							<ol>
								{foreach item=text from=$error}
									<li>{$text}</li>
								{/foreach}
							</ol>
						</div>
						
					</div>
				
				{/if}

				<form method="POST" action="{$base_url}index.php?act=login">
				
					<input type="hidden" name="register_form" />
					
					<div class="form-group">
						<label for="login">Username</label>
						<input type="text" class="form-control" id="login" name="login" value="{$form.login}" />
					</div>
					
					<div class="form-group">
						<label for="password">Password</label>
						<input type="password" class="form-control" id="password" name="password" value="{$form.repassword}" />
					</div>
					
					<div class="form-group">
						<label for="password">Confirm password</label>
						<input type="password" class="form-control" id="repassword" name="repassword" value="{$form.repassword}"/>
					</div>
					
					<div class="form-check">
						<label class="form-check-label">
							<input type="checkbox" class="form-check-input" name="agreed"{if $form.agreed eq 1} checked{/if} />
							I read <a href="{$base_url}index.php?act=rules">the server rules</a> and I accept them
						</label>
					</div>
					
					<div class="form-group">
						<div class="g-recaptcha" data-sitekey="{$recaptcha_key}"></div>
					</div>	
									
					<button type="submit" class="btn btn-success pull-right">Login</button>
					
				</form>
				
			{/if}
			
			{if $oauth.action eq 'select'}
			
				<div class="alert alert-info">
					<p>Select the account you want to login to</p>
				</div>
				
				<table class="table table-condensed table-hover table-striped">
					<tr>
						<th>Account</th>
						<th>Action</th>
					</tr>
							
					{foreach item=$account from=$accounts}
						<tr>
							<td>{$account.login}</td>
							<td><a href="{$base_url}index.php?act=login&id={$account.id}"><span class="label label-success">Login</span></a></td>
						</tr>
					{/foreach}
				</table>
			{/if}
			
		</div>
	</div>


{include file='file:core/footer.tpl'}