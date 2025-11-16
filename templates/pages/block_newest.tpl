				{if $newest_find}
					<div class="panel panel-default">
						<div class="panel-heading panel-heading-lgreen">
							<h3 class="panel-title">New character</h3>
						</div>
						
						<div class="panel-body">
						
							<div class="row">
								<div class="col-lg-5">
									<img src="{$base_url}img/character/{$newest_cha.image}.gif" class="img-rounded" />
								</div>
								<div>
									<p><h4>{$newest_cha.name}</h4></p>
									<p>{$newest_cha.race}</p>
									<p>{$newest_cha.create_time}</p>
								</div>
							</div>
							
						</div>
					</div>
				{/if}