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
								There were errors occurred while changing email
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
						Your email address has been successfully changed to <strong>{$email}</strong>!
					</div>
				{/if}
			{/if}
			
			
			<form method="POST" action="{$base_url}index.php?act=changemail">
			
				<input type="hidden" name="form" />
				
				
				<div class="form-group input-group">
					<span class="input-group-addon">@</span>
					<input type="text" class="form-control" name="email" placeholder="email" value="{$email}"/>
				</div>
				
				<div class="form-group">
					<div class="g-recaptcha" data-sitekey="{$recaptcha_key}"></div>
				</div>
				
				<div class="form-group">
					<input type="submit" class="btn btn-success" value="Change email" />
				</div>
				
			</form>
		</div>
		
	</div>

{include file='file:core/footer.tpl'}