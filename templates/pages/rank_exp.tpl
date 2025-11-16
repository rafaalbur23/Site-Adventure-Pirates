{include file='file:core/header.tpl'}

<style>
/* ====== PREMIUM LIGHT – RANKING EXP ====== */
.rank-panel {
    border-radius: 14px !important;
    background: linear-gradient(180deg,#ffffff,#f6f9ff);
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    border: none !important;
}

/* tabela premium */
.table-premium {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
}

.table-premium th {
    background: #eef4ff;
    font-weight: 700;
    color: #003f73;
}

.table-premium tr:hover {
    background: rgba(0,119,204,0.07) !important;
}

/* badges premium discretas */
.badge-premium {
    padding: 6px 10px;
    border-radius: 50%;
    font-weight: 700;
    font-size: 13px;
    color: white;
    display: inline-block;
    width: 34px;
    height: 34px;
    text-align: center;
    line-height: 22px;
    border: 3px solid rgba(255,255,255,0.5);
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}

.badge-1 { background: linear-gradient(145deg,#f6d10b,#e0a800); }
.badge-2 { background: linear-gradient(145deg,#c7cdd9,#9aa6b2); }
.badge-3 { background: linear-gradient(145deg,#e69d62,#d08134); }

.rank-title {
    font-weight: 700;
    font-size: 18px;
    color: #003f73;
}
</style>

<div class="panel rank-panel">

    <div class="panel-heading">
        <h3 class="panel-title">Select a rating</h3>
    </div>

    <div class="panel-body">
        <ul class="nav nav-pills">
            <li class="active"><a href="#">Strongest characters</a></li>
            <li><a href="{$base_url}index.php?act=rank&type=gold">Richest characters</a></li>
            <li><a href="{$base_url}index.php?act=rank&type=guild">Guilds</a></li>
        </ul>
    </div>
</div>

<div class="panel rank-panel">

    <div class="panel-heading">
        <h3 class="panel-title rank-title">Strongest characters</h3>
    </div>

    <div class="panel-body">

        {if count($characters) > 0}

        <table class="table table-hover table-premium">
            <tr>
                <th>Rank</th>
                <th>Character</th>
                <th>Level</th>
                <th>Race</th>
                <th>Profession</th>
                <th>Guild</th>
            </tr>

            {foreach item=character from=$characters}
                <tr>
                    <td>
                        {if $character.rank == 1}
                            <span class="badge-premium badge-1">1</span>
                        {elseif $character.rank == 2}
                            <span class="badge-premium badge-2">2</span>
                        {elseif $character.rank == 3}
                            <span class="badge-premium badge-3">3</span>
                        {else}
                            {$character.rank}
                        {/if}
                    </td>

                    <td>{$character.name}</td>
                    <td>{$character.level}</td>
                    <td>{$character.icon}</td>
                    <td>{$character.job}</td>
                    <td>{$character.guild}</td>
                </tr>
            {/foreach}

        </table>

        {else}
            <div class="alert alert-warning">No characters</div>
        {/if}

        <div class="alert alert-info">
            Ranking based on EXP amount.  
            Shows <strong>{$top_size}</strong> players.  
            Updated every <strong>{$update_time}</strong> hours.
        </div>
    </div>
</div>

{include file='file:core/footer.tpl'}
