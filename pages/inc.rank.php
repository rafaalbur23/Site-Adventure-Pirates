<?php

/*
    Light Engine - Rank System Updated
    GM Hidden + Name Exclusion (Abel, Rynor)
*/

if(!defined('lightengine'))
{
    die('What are you doing here?');
}

// Excluir nomes específicos do ranking
$exclude_players = "AND c.cha_name NOT IN ('Abel','Rynor')";

$rank = GET_String('type', 'exp', array('exp','gold','guild'));

switch ($rank)
{
    /* ===============================================
       STRONGEST (EXP)
    =============================================== */
    case 'exp':

        $race_id = POST_Integer('race', -1, array(1,2,3,4));
        $job_id  = POST_Integer('job', -1, array(0,1,2,4,5,8,9,12,13,14,16));

        $n = $config['rank']['strongest']['top'];
        $update_time = $config['rank']['strongest']['update_time'];

        $characters = array();
        $cache_key = md5("exp_".$race_id."_".$job_id);

        $cache->setCache('rank_strongest')->eraseExpired();

        if ($cache->isCached($cache_key))
        {
            $characters = $cache->retrieve($cache_key);
        }
        else
        {
            $sql = 'SELECT TOP '.$n.'
                    c.cha_name, c.icon, c.degree, c.job, g.guild_name
                FROM character AS c
                LEFT JOIN account AS a ON (a.act_id = c.act_id)
                LEFT JOIN guild AS g ON ((c.guild_id = g.guild_id) AND (g.leader_id > 0))
                WHERE c.delflag = 0 '
                . (($config['rank']['show_gm']) ? '' : 'AND a.gm = 0 ')
                . $exclude_players . ' '
                . (($race_id != -1) ? "AND c.icon = {$race_id} " : '')
                . (($job_id  != -1) ? "AND c.job = '".getJobNameById($job_id)."' " : '')
                . 'ORDER BY CASE WHEN c.exp < 0 THEN (c.exp + 4294967296) ELSE c.exp END DESC';

            $query = $game_db->query($sql);

            $pos = 0;
            while ($row = $query->fetchObject())
            {
                $characters[] = array(
                    'rank'  => ++$pos,
                    'name'  => $row->cha_name,
                    'icon'  => getRaceById($row->icon),
                    'level' => $row->degree,
                    'job'   => getJob($row->job),
                    'guild' => empty($row->guild_name) ? 'No guild' : $row->guild_name,
                );
            }

            $cache->store($cache_key, $characters, $update_time);
        }

        $template = 'rank_exp';
        $smarty->assign('characters', $characters);
        break;


    /* ===============================================
       RICHEST (GOLD)
    =============================================== */
    case 'gold':

        $race_id = POST_Integer('race', -1, array(1,2,3,4));
        $job_id  = POST_Integer('job', -1, array(0,1,2,4,5,8,9,12,13,14,16));

        $n = $config['rank']['richest']['top'];
        $update_time = $config['rank']['richest']['update_time'];

        $characters = array();
        $cache_key = md5("gold_".$race_id."_".$job_id);

        $cache->setCache('rank_richest')->eraseExpired();

        if ($cache->isCached($cache_key))
        {
            $characters = $cache->retrieve($cache_key);
        }
        else
        {
            $sql = 'SELECT TOP '.$n.'
                    c.cha_name, c.icon, c.job, c.gd
                FROM character AS c
                LEFT JOIN account AS a ON (a.act_id = c.act_id)
                WHERE c.delflag = 0 '
                . (($config['rank']['show_gm']) ? '' : 'AND a.gm = 0 ')
                . $exclude_players . ' '
                . (($race_id != -1) ? "AND c.icon = {$race_id} " : '')
                . (($job_id  != -1) ? "AND c.job = '".getJobNameById($job_id)."' " : '')
                . 'ORDER BY c.gd DESC';

            $query = $game_db->query($sql);

            $pos = 0;
            while ($row = $query->fetchObject())
            {
                $characters[] = array(
                    'rank' => ++$pos,
                    'name' => $row->cha_name,
                    'icon' => getRaceById($row->icon),
                    'job'  => getJob($row->job),
                    'gold' => number_format($row->gd, 0, '.', ' ')
                );
            }

            $cache->store($cache_key, $characters, $update_time);
        }

        $template = 'rank_gold';
        $smarty->assign('characters', $characters);
        break;


    /* ===============================================
       GUILDS
    =============================================== */
    case 'guild':

        $n = $config['rank']['guild']['top'];
        $update_time = $config['rank']['guild']['update_time'];

        $guilds = array();
        $cache_key = 'guild';

        $cache->setCache('rank_guild')->eraseExpired();

        if ($cache->isCached($cache_key))
        {
            $guilds = $cache->retrieve($cache_key);
        }
        else
        {
            $sql = 'SELECT TOP '.$n.'
                    g.guild_name, g.motto, g.member_total, c.cha_name
                FROM guild AS g
                LEFT JOIN character AS c ON (c.cha_id = g.leader_id)
                LEFT JOIN account AS a ON (a.act_id = c.act_id)
                WHERE g.member_total > 0
                AND g.leader_id > 0 '
                . (($config['rank']['show_gm']) ? '' : 'AND a.gm = 0 ')
                . "AND c.cha_name NOT IN ('Abel','Rynor') "
                . 'ORDER BY g.member_total DESC';

            $query = $game_db->query($sql);

            $pos = 0;
            while ($row = $query->fetchObject())
            {
                $guilds[] = array(
                    'rank'  => ++$pos,
                    'name'  => $row->guild_name,
                    'leader'=> $row->cha_name,
                    'motto' => empty($row->motto) ? 'No motto' : $row->motto,
                    'member_total' => $row->member_total
                );
            }

            $cache->store($cache_key, $guilds, $update_time);
        }

        $template = 'rank_guild';
        $smarty->assign('guilds', $guilds);
        break;
}


// Breadcrumbs
$breadcrumbs = array(
    array('url' => 'index.php', 'caption' => 'Main page'),
    array('url' => '', 'caption' => 'Rankings'),
);

$smarty->assign('pagename', 'Rankings');
$smarty->assign('breadcrumbs', $breadcrumbs);
$smarty->assign('active', 'rank');
$smarty->assign('rank', $rank);
$smarty->assign('top_size', $n);
$smarty->assign('update_time', round($update_time / 3600, 2));
$smarty->display('pages/'.$template.'.tpl');

?>
