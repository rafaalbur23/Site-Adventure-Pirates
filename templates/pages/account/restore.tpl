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
								There were an errors when restoring your account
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
						Instructions for restoring your account have been sent to your email address!
					</div>
				{/if}
			{/if}
		
			<form method="POST" action="{$base_url}index.php?act=restore">
				<input type="hidden" name="form" />
				
				<div class="form-group">
					<label for="name">Username or email address</label>
					<input type="text" class="form-control" id="name" name="name" value="{$login}" />
				</div>
				
				<div class="form-group">
					<div class="g-recaptcha" data-sitekey="{$recaptcha_key}"></div>
				</div>

				<div class="form-group">
					<input type="submit" class="btn btn-success" value="Restore account" />
				</div>
			</form>
			
			<div class="alert alert-info">
				<ul>
					<li>Instructions for restoring account will be sent to your email address.</li>
				</ul>
			</div>
			
		</div>
	</div>

{include file='file:core/footer.tpl'}