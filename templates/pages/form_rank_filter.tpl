	<div class="panel panel-default">
		
		<div class="panel-heading">
			<h3 class="panel-title">Filters</h3>
		</div>
			  
		<div class="panel-body">
			<form class="form-inline" method="POST" action="{$base_url}index.php?act=rank&type={$rank}">
				<div class="form-group">
					<label for="race">Race</label>
					<select class="form-control" id="race" name="race">
						<option {if $race_id eq -1}selected {/if}value="-1">All races</option>
						<option {if $race_id eq 1}selected {/if}value="1">Lance</option>
						<option {if $race_id eq 2}selected {/if}value="2">Carsise</option>
						<option {if $race_id eq 3}selected {/if}value="3">Phyllis</option>
						<option {if $race_id eq 4}selected {/if}value="4">Ami</option>
					</select>
				</div>
					
				<div class="form-group">
					<label for="job">Profession</label>
					<select class="form-control" id="job" name="job">
						<option {if $job_id eq -1}selected {/if}value="-1">All professions</option>
						<option {if $job_id eq 0}selected {/if}value="0">Newbie</option>
						<option {if $job_id eq 1}selected {/if}value="1">Swordsman</option>
						<option {if $job_id eq 2}selected {/if}value="2">Hunter</option>
						<option {if $job_id eq 4}selected {/if}value="4">Explorer</option>
						<option {if $job_id eq 5}selected {/if}value="5">Herbalist</option>
						<option {if $job_id eq 8}selected {/if}value="8">Champion</option>
						<option {if $job_id eq 9}selected {/if}value="9">Crusader</option>
						<option {if $job_id eq 12}selected {/if}value="12">Sharpshooter</option>
						<option {if $job_id eq 13}selected {/if}value="13">Cleric</option>
						<option {if $job_id eq 14}selected {/if}value="14">Seal Master</option>
						<option {if $job_id eq 16}selected {/if}value="16">Voyager</option>
					</select>
				</div>
				
				<div class="form-group">
					<button type="sumbit" class="btn btn-success btn-md">Accept</button>
				</div>
			</form>
		</div>
	</div>