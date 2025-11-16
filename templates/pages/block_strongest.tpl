				{if $strongest_find}
					<div class="panel panel-default">
						<div class="panel-heading panel-heading-lgreen">
							<h3 class="panel-title">Strongest character</h3>
						</div>
						
						<div class="panel-body">
						
							<div class="row">
								<div class="col-lg-5">
									<img src="{$base_url}img/character/{$strongest_cha.image}.gif" class="img-rounded" />
								</div>
								<div>
									<p><h4>{$strongest_cha.name}</h4></p>
									<p>{$strongest_cha.race}</p>
									<p>Level {$strongest_cha.level}, {$strongest_cha.job}</p>
								</div>
							</div>

						</div>
					</div>
				{/if}