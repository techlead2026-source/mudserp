<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
require_once __DIR__.'/chklogin.php';
if (empty($val) || $val != 1 || empty($_SESSION['company_id'])) exit('Login required.');

function pcH($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function pcParam($key) {
    return isset($_GET[$key]) && is_string($_GET[$key]) ? trim($_GET[$key]) : '';
}
function pcPage($page) {
    global $pcQuery,$pcSize;
    return '?'.pcH(http_build_query(array('q'=>$pcQuery,'size'=>$pcSize,'p'=>$page)));
}
function pcRead($sql) {
    global $conn;
    $rs=mysqli_query($conn,$sql);
    if (!$rs) throw new Exception(mysqli_error($conn));
    return $rs;
}
function pcLabel($r) {
    $sub=trim((string)$r['sub_ticket']);
    if ($sub==='') return (string)$r['tkt_id'];
    if (strtoupper($sub)==='A') return $r['tkt_id'].' A';
    return $sub;
}
$pcCompany=(int)$_SESSION['company_id'];
$pcQuery=pcParam('q');
$pcSize=(int)pcParam('size');
if (!in_array($pcSize,array(15,30,50,100),true)) $pcSize=30;
$pcPage=max(1,(int)pcParam('p'));
$pcRows=array();
$pcError='';
try {
    if (!mysqli_set_charset($conn,'utf8mb4')) throw new Exception('Cannot set connection charset.');
    // Keep unidentified tickets separate. Names alone are not unique.
    $pcKey="CASE WHEN customer_id>0 THEN CONCAT('id:',customer_id)
        WHEN TRIM(COALESCE(customer_email,''))<>'' THEN CONCAT('email:',LOWER(TRIM(customer_email)))
        ELSE CONCAT('ticket:',tkt_id) END";
    $pcHaving='';
    if ($pcQuery!=='') {
        $term=mysqli_real_escape_string($conn,strtr($pcQuery,array('!'=>'!!','%'=>'!%','_'=>'!_')));
        $terms=array();
        foreach (array('customer_name','customer_id','customer_email','customer_phone','tkt_id','parent_ticket_no','sub_ticket',
            "CASE WHEN UPPER(TRIM(sub_ticket))='A' THEN CONCAT(tkt_id,' A') ELSE TRIM(sub_ticket) END") as $expr) {
            $terms[]="($expr LIKE '%$term%' ESCAPE '!')";
        }
        $pcHaving=' HAVING MAX(CASE WHEN '.implode(' OR ',$terms).' THEN 1 ELSE 0 END)=1';
    }
    // Search whole groups, then load all their ticket IDs without GROUP_CONCAT limits.
    $pcGroupSql="SELECT $pcKey AS customer_key,COUNT(*) AS tickets,MAX(saved_at) AS last_saved
        FROM policy_filtered_tickets WHERE company_id=$pcCompany GROUP BY $pcKey $pcHaving";
    $rs=pcRead("SELECT COUNT(*) AS customers,COALESCE(SUM(tickets),0) AS tickets,MAX(last_saved) AS last_saved
        FROM ($pcGroupSql) AS matched");
    $pcSummary=mysqli_fetch_assoc($rs);
    mysqli_free_result($rs);
    $pcCount=(int)$pcSummary['customers'];
    $pcPages=max(1,(int)ceil($pcCount/$pcSize));
    $pcPage=min($pcPage,$pcPages);
    $pcOffset=($pcPage-1)*$pcSize;
    if ($pcCount) {
        $rs=pcRead("SELECT t.tkt_id,t.parent_ticket_no,t.sub_ticket,t.customer_id,t.customer_name,
            t.customer_email,t.customer_phone,t.script_name,t.ticket_status,t.stage7,t.saved_at,g.customer_key
            FROM policy_filtered_tickets t
            INNER JOIN ($pcGroupSql ORDER BY last_saved DESC,customer_key LIMIT $pcSize OFFSET $pcOffset) g
                ON ($pcKey)=g.customer_key
            WHERE t.company_id=$pcCompany
            ORDER BY g.last_saved DESC,g.customer_key,t.parent_ticket_no,t.sub_ticket,t.tkt_id");
        while ($r=mysqli_fetch_assoc($rs)) {
            $key=$r['customer_key'];
            if (!isset($pcRows[$key])) $pcRows[$key]=array('profile'=>$r,'tickets'=>array());
            if ($r['saved_at']>$pcRows[$key]['profile']['saved_at']) $pcRows[$key]['profile']=$r;
            $pcRows[$key]['tickets'][]=$r;
        }
        mysqli_free_result($rs);
    }
} catch (Exception $ex) {
    error_log('Policy customer list: '.$ex->getMessage());
    $pcError='Unable to load saved tickets. Please check the policy_filtered_tickets table and PHP error log.';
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
#pc-list{clear:both;color:#20364a}
#pc-list .pc-bar{display:flex;flex-wrap:wrap;align-items:center;gap:12px;justify-content:space-between;margin:0 0 16px}
#pc-list h1{font-size:23px;font-weight:600;margin:0 0 5px}
#pc-list .pc-muted{color:#526c80;font-size:13px}
#pc-list .pc-counts{display:flex;gap:26px;background:#fff;padding:12px 22px;border-left:4px solid #21859a;border-radius:4px}
#pc-list .pc-counts strong{display:block;font-size:22px;color:#174b69}
#pc-list form{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin:6px 4px 15px}
#pc-list input{flex:1;min-width:200px}
#pc-list select{width:auto}
#pc-list .pc-grid{overflow-x:auto}
#pc-list .table>thead th{background:#edf4f8;color:#284e69;white-space:nowrap;border-bottom:1px solid #ccdbe5}
#pc-list .table>tbody>tr>td,#pc-list .table>thead th{padding:12px;vertical-align:top}
#pc-list .pc-tickets{min-width:290px;width:40%;white-space:normal}
#pc-list .pc-ticket{display:inline-block;text-decoration:none;border:1px solid #c3ddec;background:#f0f8fc;color:#16547a;padding:3px 8px;border-radius:4px;margin:0 4px 5px 0;white-space:nowrap;font-size:13px;font-weight:600}
#pc-list .pc-ticket:hover,#pc-list .pc-ticket:focus{background:#175e83;color:white}
#pc-list .pc-contact{overflow-wrap:anywhere;min-width:170px}
#pc-list .pc-pager{display:flex;align-items:center;flex-wrap:wrap;justify-content:space-between;gap:10px;padding:8px}
#pc-list .pagination{margin:0}
</style>
<section class="content" id="pc-list">
<div class="pc-bar">
<div><h1>Policy Update · Customer Tickets</h1>
<div class="pc-muted">Saved tickets for <?=pcH($_SESSION['company'])?><?php if (!empty($pcSummary['last_saved'])) { ?> &nbsp; · &nbsp; Latest save <?=pcH($pcSummary['last_saved'])?><?php } ?></div></div>
<?php if (!$pcError) { ?>
<div class="pc-counts"><div>Customers<strong><?=number_format($pcCount)?></strong></div><div>Tickets<strong><?=number_format($pcSummary['tickets'])?></strong></div></div>
<?php } ?></div>
<?php if ($pcError) { ?><div class="alert alert-warning"><?=pcH($pcError)?></div><?php } else { ?>
<div class="box box-primary"><div class="box-body">
<form method="get">
<input type="search" class="form-control" aria-label="Search customers or tickets" name="q" value="<?=pcH($pcQuery)?>" placeholder="Search by customer, email, phone or ticket ID">
<select name="size" aria-label="Customers per page" class="form-control">
<?php foreach (array(15,30,50,100) as $n) { ?><option value="<?=$n?>" <?=$n===$pcSize?'selected':''?>><?=$n?> customers</option><?php } ?>
</select>
<button class="btn btn-primary" type="submit">Search</button>
<a href="policy_customer_wise.php" class="btn btn-default">Reset</a>
</form>
<p class="pc-muted">Each row shows all saved tickets for one customer. Select a ticket ID to view its history.</p>
<div class="pc-grid"><table class="table table-hover">
<thead><tr><th>SN</th><th>Customer name</th><th>Email</th><th>Phone</th><th class="text-center">Tickets</th><th>All ticket IDs</th></tr></thead>
<tbody>
<?php
if (!$pcRows) echo '<tr><td colspan="6" class="text-center">'.($pcQuery!==''?'No customers match this search.':'No saved tickets yet. Use Save Filtered Data on the eligible ticket page.').'</td></tr>';
$pcSerial=$pcOffset;
foreach ($pcRows as $group) {
    $customer=$group['profile'];
?>
<tr>
<td><?=++$pcSerial?></td>
<td class="pc-contact"><strong><?=pcH(trim($customer['customer_name'])!==''?$customer['customer_name']:'Name unavailable')?></strong>
<?php if ($customer['customer_id']) { ?><div class="pc-muted">ID <?=pcH($customer['customer_id'])?></div><?php } ?></td>
<td class="pc-contact"><?=pcH($customer['customer_email']?:'—')?></td>
<td style="white-space:nowrap"><?=pcH($customer['customer_phone']?:'—')?></td>
<td class="text-center"><strong><?=php8_count($group['tickets'])?></strong></td>
<td class="pc-tickets">
<?php foreach ($group['tickets'] as $ticket) {
    $tip='Ticket ID '.$ticket['tkt_id'].' · '.$ticket['script_name'].' · '.$ticket['ticket_status'].' · Stage 7: '.$ticket['stage7'];
?><a class="pc-ticket" href="edit_ticket.php?id=<?=rawurlencode($ticket['tkt_id'])?>" target="_blank" rel="noopener" title="<?=pcH($tip)?>"><?=pcH(pcLabel($ticket))?></a><?php } ?>
</td></tr>
<?php } ?>
</tbody></table></div>
<div class="pc-pager"><span class="pc-muted"><?=$pcCount?$pcOffset+1:0?>–<?=$pcSerial?> of <?=number_format($pcCount)?> customers</span>
<ul class="pagination pagination-sm">
<?php
if ($pcPage>1) echo '<li><a href="'.pcPage(1).'">First</a></li><li><a href="'.pcPage($pcPage-1).'">Previous</a></li>';
for ($n=max(1,$pcPage-2);$n<=min($pcPages,$pcPage+2);$n++) {
    echo '<li'.($n===$pcPage?' class="active"':'').'><a href="'.pcPage($n).'">'.$n.'</a></li>';
}
if ($pcPage<$pcPages) echo '<li><a href="'.pcPage($pcPage+1).'">Next</a></li><li><a href="'.pcPage($pcPages).'">Last</a></li>';
?>
</ul></div></div></div>
<?php } ?>
</section></div>
<?php include_once __DIR__.'/footer.php'; ?>
