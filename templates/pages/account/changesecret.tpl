{include file='file:core/header.tpl'}

	<div class="panel panel-default">
		<div class="panel-heading">
			<h3 class="panel-title">{$pagename}</h3>
		</div>		
		
		<div class="panel-body">
		
			{if !$secret}
				<div class="alert alert-warning">
					The secret code has not been set yet.
				</div>
			{/if}
		
			{if $sent}
				{if count($error) > 0}
					<div class="panel panel-danger">
						<div class="panel-heading">
							<h3 class="panel-title">
								There were errors occurred while changing secret code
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
						The secret code for your account has been successfully changed!
					</div>
				{/if}
			{/if}
			
			<form method="POST" action="{$base_url}index.php?act=changesecret">
				<input type="hidden" name="form" />
				
				{if $secret}
					<div class="form-group">
						<label for="oldsecret">Old secret code</label>
						<input type="password" class="form-control" id="oldsecret" name="oldsecret" />
					</div>
				{/if}
							
				<div class="form-group">
					<label for="newsecret">New secret code</label>
					<input type="password" class="form-control" id="newsecret" name="newsecret" />
				</div>
							
				<div class="form-group">
					<label for="resecret">Confirm secret code</label>
					<input type="password" class="form-control" id="resecret" name="resecret" />
				</div>
						
				<div class="form-group">
					<div class="g-recaptcha" data-sitekey="{$recaptcha_key}"></div>
				</div>	
						
				<div class="form-group">
					<input type="submit" class="btn btn-success" value="{if $secret}Change secret code{else}Set secret code{/if}" />
				</div>
			</form>

			<div class="alert alert-info">
				<ul>
					<li>The secret code consists of digits;</li>
					<li>The length of the secret code should be from 6 to 12 digits.</li>
				</ul>
			</div>
		</div>
	</div>

{include file='file:core/footer.tpl'}