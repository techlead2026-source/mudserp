<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
require_once __DIR__.'/chklogin.php';
if (empty($val) || $val != 1 || empty($_SESSION['company_id'])) exit('Login required.');

function petH($s) { return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8'); }
function petInput($name) { return isset($_GET[$name]) && is_string($_GET[$name]) ? trim($_GET[$name]) : ''; }
function petQuery($sql) {
    global $conn;
    $result = mysqli_query($conn,$sql);
    if (!$result) throw new Exception(mysqli_error($conn));
    return $result;
}
function petMoney($amount) {
    return $amount === null || $amount === '' ? '&mdash;' : number_format((float)$amount,2,'.',',');
}
function petText($s) { return $s === null || trim((string)$s)==='' ? '&mdash;' : petH($s); }
function petNumber($v) { return $v === null ? '&mdash;' : petH(strpos($v,'.')===false ? $v : rtrim(rtrim($v,'0'),'.')); }
function petTitle($k) { return petH(ucwords(str_replace('_',' ',$k))); }
function petLink($filters,$page) {
    $filters['p']=$page;
    return '?'.petH(http_build_query($filters));
}
function petItems($json,$title,$columns) {
    $entries=json_decode((string)$json,true);
    if (!$entries) {
        if ($json && !is_array($entries)) echo '<p>'.petH($title).' details unavailable.</p>';
        return;
    }
    echo '<h5>'.petH($title).'</h5><div class="pet-sub"><table class="table table-condensed"><thead><tr>';
    foreach ($columns as $label) echo '<th>'.petH($label).'</th>';
    echo '</tr></thead><tbody>';
    foreach ($entries as $entry) {
        echo '<tr>';
        foreach ($columns as $key=>$label) {
            $v=isset($entry[$key]) ? $entry[$key] : null;
            echo '<td>'.(in_array($key,array('milestone_amount','expense_amount','settlement_amount','received','settled'),true) ? petMoney($v) : petText($v)).'</td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table></div>';
}
$petCompany=(int)$_SESSION['company_id'];
$petScope="company_id=$petCompany AND is_active=1";
$petWhere=array($petScope);
$petDropdowns=array('assign_to'=>'Assignee','service'=>'Service','ticket_status'=>'Status','stage7'=>'Stage 7');
$petFilters=array('q'=>petInput('q'));
$petSize=(int)petInput('size');
if (!in_array($petSize,array(15,30,50,100),true)) $petSize=15;
$petFilters['size']=$petSize;
$petPage=max(1,(int)petInput('p'));
$petRows=array();
$petOptions=array();
$petError='';
try {
    if (!mysqli_set_charset($conn,'utf8mb4')) throw new Exception('Cannot set connection charset.');
    if ($petFilters['q']!=='') {
        $term=mysqli_real_escape_string($conn,strtr($petFilters['q'],array('!'=>'!!','%'=>'!%','_'=>'!_')));
        $parts=array();
        foreach (array('ticket_label','tkt_id','parent_ticket_no','customer_name','customer_id','script_name','subject','assignee_name','assign_to') as $col)
            $parts[]="$col LIKE '%$term%' ESCAPE '!'";
        $petWhere[]='('.implode(' OR ',$parts).')';
    }
    foreach ($petDropdowns as $key=>$label) {
        $value=petInput($key);
        $petFilters[$key]=$value;
        if ($value!=='') $petWhere[]="$key='".mysqli_real_escape_string($conn,$value)."'";
        $select=$key==='assign_to' ? 'assign_to AS code, MAX(assignee_name) AS display_name' : "$key AS code, $key AS display_name";
        $rs=petQuery("SELECT $select FROM policy_eligible_tickets WHERE $petScope AND $key IS NOT NULL AND $key<>'' GROUP BY $key ORDER BY display_name,code");
        $petOptions[$key]=array();
        while ($opt=mysqli_fetch_assoc($rs)) {
            $petOptions[$key][$opt['code']]=$key==='assign_to' && $opt['display_name']!=='' && $opt['display_name']!==null ? $opt['display_name'].' ('.$opt['code'].')' : $opt['code'];
        }
        mysqli_free_result($rs);
    }
    $petClause=implode(' AND ',$petWhere);
    $petTotals=mysqli_fetch_assoc(petQuery("SELECT COUNT(*) AS tickets, MAX(synced_at) AS synced,
        COALESCE(SUM(bill_amount),0) AS billed, COALESCE(SUM(received_amount),0) AS received,
        COALESCE(SUM(balance_receivable),0) AS balance, COALESCE(SUM(final_payment_due),0) AS final_due
        FROM policy_eligible_tickets WHERE $petClause"));
    $petCount=(int)$petTotals['tickets'];
    $petPages=max(1,(int)ceil($petCount/$petSize));
    $petPage=min($petPages,$petPage);
    $petOffset=($petPage-1)*$petSize;
    if ($petCount) {
        $rs=petQuery("SELECT * FROM policy_eligible_tickets WHERE $petClause ORDER BY tkt_id DESC LIMIT $petOffset,$petSize");
        while ($entry=mysqli_fetch_assoc($rs)) $petRows[]=$entry;
        mysqli_free_result($rs);
    }
} catch (Exception $ex) {
    error_log('Saved policy tickets: '.$ex->getMessage());
    $petError=mysqli_errno($conn)==1146 ? 'The saved ticket table is missing. Run Save / Refresh first.' : 'Unable to read the saved tickets. Check the PHP error log.';
}
$menu_active='list_ticket';
?>
<!DOCTYPE html>
<?php
include_once __DIR__.'/head.php';
include_once __DIR__.'/header.php';
include_once __DIR__.'/sidebar1.php';
?>
<style>
#pet{clear:both;color:#24394b}#pet .pet-head,#pet .pet-links{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:14px}
#pet h1{font-size:23px;margin:0 0 4px}#pet small{color:#577087}#pet .pet-stats,#pet form,#pet dl{display:flex;gap:10px;flex-wrap:wrap}
#pet .pet-stats>div{flex:1 1 155px;background:white;border-top:3px solid #3285ad;padding:13px;box-shadow:0 1px 2px #d9e3ea}
#pet strong{display:block;font-size:19px}#pet .pet-stats{margin-bottom:15px}#pet form{align-items:flex-end;padding:5px 4px 15px}
#pet label{flex:1 1 125px;margin:0;font-size:12px;min-width:0}#pet label:first-child{flex:2 1 220px}#pet select,#pet input{margin-top:4px;font-size:13px}
#pet .pet-scroll{overflow:auto;max-height:65vh;border:1px solid #dfE7ee}#pet table{margin:0;font-size:13px}
#pet th,#pet td{white-space:nowrap;vertical-align:middle;padding:10px}#pet .pet-main>thead th{position:sticky;top:0;background:#eef4f8;z-index:2}
#pet .pet-main>tbody>tr>td:first-child{position:sticky;left:0;background:#fff;z-index:1}#pet .pet-main>thead th:first-child{left:0;z-index:3}
#pet .pet-main>tbody>tr>td.pet-detail{white-space:normal;background:#f5f9fc;padding:15px}
#pet .pet-inner{max-width:min(76vw,1150px)}#pet dl{margin:0}#pet dl div{flex:1 1 180px;overflow-wrap:anywhere}#pet dt{font-size:11px;color:#536d82}#pet dd{margin:0}
#pet h5{font-weight:bold;color:#176587;border-bottom:1px solid #d4e2ea;padding-bottom:6px;margin:16px 0 8px}
#pet .pet-sub{overflow:auto;background:white}#pet .pet-links{margin:12px 0 0}#pet .pagination{margin:0}#pet .pet-toggle{font-weight:600}
</style>
<section class="content" id="pet">
<div class="pet-head"><div><h1>Policy Update &middot; Eligible Tickets</h1>
<small>Saved records &middot; Company <?php echo $petCompany; ?>
<?php if (!empty($petTotals['synced'])) echo ' &middot; Last sync '.petH($petTotals['synced']); ?></small></div>
<a class="btn btn-primary" href="save_policy_eligible_tickets.php">Save / Refresh</a></div>
<?php if ($petError) { ?><div class="alert alert-warning"><?php echo petH($petError); ?></div><?php } else { ?>
<div class="pet-stats">
<?php foreach (array('tickets'=>'Eligible tickets','billed'=>'Billed (₹)','received'=>'Received (₹)','balance'=>'Balance receivable (₹)','final_due'=>'Final payment due (₹)') as $key=>$title) { ?>
<div><small><?=petH($title)?></small><strong><?=$key==='tickets' ? number_format($petCount) : petMoney($petTotals[$key])?></strong></div>
<?php } ?></div>
<div class="box box-primary"><div class="box-body">
<form method="get">
<label>Search<input type="search" name="q" class="form-control" placeholder="Ticket, customer, script or subject" value="<?=petH($petFilters['q'])?>"></label>
<?php foreach ($petDropdowns as $key=>$title) { ?>
<label><?=petH($title)?><select class="form-control" name="<?=$key?>"><option value="">All</option>
<?php foreach ($petOptions[$key] as $code=>$display) { ?><option value="<?=petH($code)?>" <?=(string)$code===$petFilters[$key]?'selected':''?>><?=petH($display)?></option><?php } ?>
</select></label><?php } ?>
<label>Rows<select class="form-control" name="size"><?php foreach (array(15,30,50,100) as $size) { ?><option <?=$size===$petSize?'selected':''?>><?=$size?></option><?php } ?></select></label>
<button class="btn btn-primary" type="submit">Filter</button><a class="btn btn-default" href="policy_eligible_ticket_list.php">Reset</a>
</form>
<p class="text-muted">Totals cover all matching tickets. Select a ticket number for full details.</p>
<div class="pet-scroll"><table class="table table-hover pet-main"><thead><tr>
<?php foreach (array('Ticket','Customer','Script','Assignee','Stage 7','AMC contract','Billed','Received','Milestone due','Balance receivable','Final payment due','Status','Next follow-up') as $title) echo '<th>'.petH($title).'</th>'; ?>
</tr></thead><tbody>
<?php
if (!$petRows) echo '<tr><td colspan="13">'.(php8_count($petWhere)>1 ? 'No tickets match these filters.' : 'No active tickets saved. Use Save / Refresh to load eligible tickets.').'</td></tr>';
$petGroups=array(
'Ticket information'=>'tkt_id parent_ticket_no sub_ticket customer_id customer_name script_id script_name department category service subject ticket_status priority country state case_type creator_id creator_name assign_to assignee_name',
'Stages and dates'=>'stage1 stage2 stage3 stage4 stage5 stage6 stage7 last_stage7 opened_at last_log_updated prev_follow_up_date next_follow_up_date opened_month ticket_age_years previous_follow_month follow_bucket synced_at',
'Shares and contract'=>'shares_agreement shares_rta share_price valuation_agreement valuation_rta amc_percent amc_value amc_contract',
'Billing and payments'=>'bill_amount gst_amount received_amount payment_received_till_date refund settlement_from settlement_to final_settlement balance_receivable final_payment_due',
'Milestone totals'=>'total_milestone total_settlement milestone_due milestone_not_due milestone_received milestone_balance',
'Expenses and regulatory amounts'=>'expenses regulatory_expenses legal_heir_due legal_heir_received stamp_paper_due stamp_paper_received succession_due succession_received gazette_due gazette_received regulatory_receivable');
foreach ($petRows as $index=>$r) { ?>
<tr><td><button type="button" class="btn btn-link btn-xs pet-toggle" aria-expanded="false" aria-controls="pet-row-<?=$index?>" onclick="var el=document.getElementById(this.getAttribute('aria-controls'));var open=el.style.display==='none';el.style.display=open?'table-row':'none';this.setAttribute('aria-expanded',open?'true':'false');this.firstChild.textContent=open?'− ':'+ ';"><span>+ </span><?=petH($r['ticket_label']!=='' && $r['ticket_label']!==null?$r['ticket_label']:$r['tkt_id'])?></button></td>
<td><?=petText($r['customer_name'])?></td><td><?=petText($r['script_name'])?></td>
<td><?=petText($r['assignee_name'] ? $r['assignee_name'] : $r['assign_to'])?></td><td><?=petText($r['stage7'])?></td>
<?php foreach (array('amc_contract','bill_amount','received_amount','milestone_due','balance_receivable','final_payment_due') as $key) echo '<td class="text-right">'.petMoney($r[$key]).'</td>'; ?>
<td><?=petText($r['ticket_status'])?></td><td><?=petText($r['next_follow_up_date'])?></td></tr>
<tr id="pet-row-<?=$index?>" style="display:none"><td colspan="13" class="pet-detail"><div class="pet-inner">
<a href="edit_ticket.php?id=<?=rawurlencode($r['tkt_id'])?>" class="btn btn-default btn-sm">View ticket history</a>
<?php foreach ($petGroups as $heading=>$keys) {
    echo '<h5>'.petH($heading).'</h5><dl>';
    foreach (explode(' ',$keys) as $key) {
        $value=$r[$key];
        if ($heading==='Ticket information' || $heading==='Stages and dates') $formatted=petText($value);
        elseif (in_array($key,array('shares_agreement','shares_rta','share_price','amc_percent'),true)) $formatted=petNumber($value).($key==='amc_percent' && $value!==null?'%':'');
        else $formatted=petMoney($value);
        echo '<div><dt>'.petTitle($key).'</dt><dd>'.$formatted.'</dd></div>';
    }
    echo '</dl>';
}
petItems($r['milestones_json'],'Milestones',array('milestone_date'=>'Date','milestone_stage'=>'St