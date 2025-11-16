{include file='file:core/header.tpl'}

	<div class="panel panel-default">
		<div class="panel-heading">
			<h3 class="panel-title">{$pagename}</h3>
		</div>		
		
		<div class="panel-body">
		
			{if $sent}
				{if count($error) > 0}
					<div class="panel panel-danger">
						<div class="panel-heading">
							<h3 class="panel-title">
								There were errors occurred while changing password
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
				{else}
					<div class="alert alert-success">
						The password for your account was successfully changed!
					</div>
					<a href="{$base_url}index.php?act=login" class="btn btn-success">Login</a>
				{/if}
			{/if}
			
			{if !$sent or count($error) > 0}
				<form method="POST" action="{$base_url}index.php?act=setpassword&hash={$hash}">
					<input type="hidden" name="form" />
								
					<div class="form-group">
						<label for="password">New password</label>
						<input type="password" class="form-control" id="password" name="password" />
					</div>
								
					<div class="form-group">
						<label for="repassword">Password confirmation</label>
						<input type="password" class="form-control" id="repassword" name="repassword" />
					</div>
					
					<div class="form-group">
						<div class="g-recaptcha" data-sitekey="{$recaptcha_key}"></div>
					</div>
							
					<div class="form-group">
						<input type="submit" class="btn btn-success" value="Save" />
					</div>
					
				</form>

				<div class="alert alert-info">
					<ul>
						<li>Password can be <strong>5-20</strong> characters long inclusive;</li>
						<li>Password can contain the following characters: <strong>a-z A-Z 0-9</strong>;</li>
						<li>The case of letters in the Password <strong>has a value</strong>. For example, QwErTy and Qwerty are two <strong>different</strong> passwords.</li>
					</ul>
				</div>
			{/if}
		</div>
	</div>

{include file='file:core/footer.tpl'}