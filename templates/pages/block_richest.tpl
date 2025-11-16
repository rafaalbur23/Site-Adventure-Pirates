				{if $richest_find}
					<div class="panel panel-default">
						<div class="panel-heading panel-heading-lgreen">
							<h3 class="panel-title">Richest character</h3>
						</div>
						
						<div class="panel-body">
						
							<div class="row">
								<div class="col-lg-5">
									<img src="{$base_url}img/character/{$richest_cha.image}.gif" class="img-rounded" />
								</div>
								<div>
									<p><h4>{$richest_cha.name}</h4></p>
									<p>{$richest_cha.race}</p>
									<p>{$richest_cha.gold} gold</p>
								</div>
							</div>
							
						</div>
					</div>
				{/if}