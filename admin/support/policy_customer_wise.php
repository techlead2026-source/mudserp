<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
if (isset($_POST["pc_bulk"])) ob_start();
ini_set('display_errors','0');
ini_set('log_errors','1');
error_reporting(E_ALL);
$pcStep='login';
register_shutdown_function(function() {
    global $pcStep;
    $err=error_get_last();
    if (!$err || !in_array($err['type'],array(E_ERROR,E_PARSE,E_CORE_ERROR,E_COMPILE_ERROR,E_USER_ERROR),true)) return;
    error_log('Policy page / '.$pcStep.' / '.$err['message'].' in '.$err['file'].' line '.$err['line']);
    echo '<div style="background:white;color:#902018;padding:18px">Policy page stopped during '.
        htmlspecialchars($pcStep,ENT_QUOTES,'UTF-8').' ('.htmlspecialchars(basename($err['file']),ENT_QUOTES,'UTF-8').
        ', line '.(int)$err['line'].'). Check the PHP error log.</div>';
});
function pcFindFile($dirs,$file) {
    foreach (array_unique($dirs) as $dir) {
        if (!$dir) continue;
        $path=rtrim($dir,'/').'/'.$file;
        if (is_file($path) && is_readable($path)) return $path;
    }
    return false;
}
$pcDirs=array(__DIR__,dirname(__DIR__));
$pcLogin=pcFindFile($pcDirs,'chklogin.php');
if (!$pcLogin) exit('Cannot find chklogin.php in admin/support or admin.');
require_once $pcLogin;
if (empty($val) || $val != 1 || empty($_SESSION['company_id'])) exit('Login required.');

$pcStep='database connection';
if (!function_exists('mysqli_query')) exit('The mysqli extension is missing.');
if (!isset($conn) || !($conn instanceof mysqli)) {
    if (isset($db) && $db instanceof mysqli) $conn=$db;
    else exit('No mysqli connection found after chklogin.php. Check config.php.');
}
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
define('MUDS_POLICY_ENTRY',true);
$pcStep='workflow setup';
$pcRoot=isset($_SERVER['DOCUMENT_ROOT']) ? $_SERVER['DOCUMENT_ROOT'] : '';
$pcWorkflow=pcFindFile(array($pcRoot,__DIR__,dirname(__DIR__),dirname(dirname(__DIR__))), 'policy_workflow.php');



$pwEnabled=$pcCompany===527 && !empty($_SESSION['user_id']);
$pwNotice=''; $pwError=false; $pwStates=array();
if ($pwEnabled) {
    try {
        if (!$pcWorkflow) throw new RuntimeException('Read-only mode. Place policy_workflow.php in public_html.');
        require_once $pcWorkflow;
        foreach (array('pwStore','pwRandom','pwCustomerKey','pwQuote','openssl_encrypt') as $fn) {
            if (!function_exists($fn)) throw new RuntimeException('Read-only mode. Missing function: '.$fn);
        }
        if (!function_exists('random_bytes') && !function_exists('openssl_random_pseudo_bytes'))
            throw new RuntimeException('Read-only mode. Secure random generator unavailable.');
        if (empty($_SESSION['pw_nonce'])) $_SESSION['pw_nonce']=bin2hex(pwRandom(32));
        pcRead('SELECT customer_hash,email_hash,approved_at FROM policy_update_requests LIMIT 0');
    } catch (Exception $e) {
        error_log('Policy setup: '.$e->getMessage());
        $pwError=true;
        $pwEnabled=false;
        $pwNotice=($e instanceof RuntimeException && strpos($e->getMessage(),'Read-only mode.')===0)
            ? $e->getMessage() : 'Read-only mode. Check policy_requests.sql, policy_update_requests and the PHP error log.';
    }
}
$pcStep='policy action';
if ($pwEnabled) {
    $pwNonce=$_SESSION['pw_nonce'];
    if (isset($_POST['policy_customer'])) {
        try {
            $key=is_string($_POST['policy_customer']) ? $_POST['policy_customer'] : '';
            $expected=isset($_POST['policy_count'])?(int)$_POST['policy_count']:0;
            if (!$expected || !isset($_POST['policy_sig']) || $_POST['policy_sig']!==hash_hmac('sha256',$key.'|'.$expected,$pwNonce))
                throw new PolicyProblem('Reload this page and try again.');
            $pwNotice=pwStore($key,$_SESSION['user_id'],$expected);
        } catch (Exception $e) {
            $pwError=true;
            $pwNotice=$e instanceof PolicyProblem ? $e->getMessage() : 'Unable to store the policy request.';
        }
    }
}
$pcStep='customer listing';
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
    if (isset($_POST['pc_bulk'])) {
        if (!$pwEnabled || !isset($_POST['nonce']) || $_POST['nonce']!==$pwNonce) exit('Reload required');
        if (ob_get_level()) ob_clean();
        header('Content-Type: application/json; charset=utf-8');
        $result=array();
        if ($_POST['pc_bulk']==='plan') {
            $known=array();
            $rs=pcRead("SELECT customer_hash,email_hash FROM policy_update_requests WHERE company_id=527");
            while ($r=mysqli_fetch_assoc($rs)) {
                $known[$r['customer_hash']]=true;
                $known[$r['email_hash']]=true;
            }
            mysqli_free_result($rs);
            $rs=pcRead(str_replace('COUNT(*) AS tickets','MIN(LOWER(TRIM(customer_email))) AS addr, COUNT(*) AS tickets',$pcGroupSql));
            $skip=0;
            while ($r=mysqli_fetch_assoc($rs)) {
                $key=$r['customer_key'];
                if (isset($known[hash('sha256',$key)]) || isset($known[hash('sha256',(string)$r['addr'])])) {
                    ++$skip; continue;
                }
                $qty=(int)$r['tickets'];
                $result[]=array($key,$qty,hash_hmac('sha256','bulk|'.$key.'|'.$qty,$pwNonce));
            }
            echo json_encode(array('items'=>$result,'skip'=>$skip));
            exit;
        }
        $items=isset($_POST['items']) ? json_decode($_POST['items'],true) : null;
        if ($_POST['pc_bulk']!=='run' || !is_array($items) || php8_count($items)>10) exit('Invalid batch');
        foreach ($items as $item) {
            if (!isset($item[0],$item[1],$item[2]) || !is_string($item[0]) || !is_int($item[1]) ||
                $item[2]!==hash_hmac('sha256','bulk|'.$item[0].'|'.$item[1],$pwNonce)) exit('Invalid signature');
        }
        foreach ($items as $item) {
            try {
                pwStore($item[0],$_SESSION['user_id'],$item[1]);
                $result[]=true;
            } catch (Exception $e) {
                $result[]=$item[0].' - '.($e instanceof PolicyProblem ? $e->getMessage() : 'Check PHP log.');
            }
        }
        echo json_encode($result);
        exit;
    }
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
    if ($pwEnabled && $pcRows) {
        $hashes=array();
        foreach ($pcRows as $g) {
            $hashes[]=pwQuote(hash('sha256',pwCustomerKey($g['profile'])));
            $hashes[]=pwQuote(hash('sha256',strtolower(trim($g['profile']['customer_email']))));
        }
        $in=implode(',',$hashes);
        $states=pcRead("SELECT customer_hash,email_hash,approved_at FROM policy_update_requests
            WHERE company_id=527 AND (customer_hash IN ($in) OR email_hash IN ($in))");
        while ($st=mysqli_fetch_assoc($states)) {
            $pwStates[$st['customer_hash']]=$st['approved_at'] ? 'Approved' : 'Pending';
            $pwStates[$st['email_hash']]=$pwStates[$st['customer_hash']];
        }
    }
} catch (Exception $ex) {
    error_log('Policy customer list: '.$ex->getMessage());
    $pcError='Unable to load saved tickets. Please check the policy_filtered_tickets table and PHP error log.';
}
$menu_active='list_ticket';
?>
<!DOCTYPE html>
<?php
$pcLayout=true;
foreach (array('head.php','header.php','sidebar1.php','footer.php') as $pcPart) {
    $pcFiles[$pcPart]=pcFindFile($pcDirs,$pcPart);
    if (!$pcFiles[$pcPart]) $pcLayout=false;
}
if ($pcLayout) {
    foreach (array('head.php','header.php','sidebar1.php') as $pcPart) {
        $pcStep=$pcPart;
        include_once $pcFiles[$pcPart];
    }
} else {
    echo '<html><head><meta charset="UTF-8"><title>Policy customers</title></head><body><div>';
}
$pcStep='rendering customers';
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
<?php if ($pwNotice!=='') { ?><div role="status" class="alert <?=$pwError?'alert-danger':'alert-success'?>"><?=pcH($pwNotice)?></div><?php } ?>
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
<?php if ($pwEnabled && $pcCount) { ?>
<div style="margin:12px 4px">
<button type="button" class="btn btn-primary" id="queueAllPolicy">Queue all matching customers</button>
<span role="status" id="queueProgress"></span>
<div id="queueIssues" style="max-height:160px;overflow:auto;color:#902018"></div>
</div>
<script>
(function(){
 var b=document.getElementById('queueAllPolicy'), out=document.getElementById('queueProgress'), issues=document.getElementById('queueIssues');
 function fail(){out.textContent='Stopped. Refresh to check stored requests before retrying.';}
 function post(action,items,next){
   var x=new XMLHttpRequest();
   x.open('POST',location.pathname+location.search);
   x.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
   x.onerror=fail;
   x.onload=function(){
     if(x.status!==200)return fail();
     try{next(JSON.parse(x.responseText));}catch(e){fail();}
   };
   x.send('nonce=<?=$pwNonce?>&pc_bulk='+action+'&items='+encodeURIComponent(JSON.stringify(items)));
 }
 b.onclick=function(){
   b.disabled=true; out.textContent='Checking all pages…'; issues.textContent='';
   post('plan',[],function(plan){
     var items=plan.items, i=0, ok=0, failed=0;
     if(!items.length){out.textContent='All matching customers already have requests.';return;}
     if(!confirm('Process '+items.length+' customers across all pages for <?= $pcQuery===''?'the entire saved list':'the applied search' ?>? This queues test emails (a cron may send them) and changes real Stage 4 records to POLICY UPDATEPENDING. Keep this tab open.')){
       b.disabled=false;out.textContent='Cancelled.';return;
     }
     function run(){
       out.textContent='Processed '+i+'/'+items.length+' | Queued '+ok+' | Already requested '+plan.skip+' | Failed '+failed;
       if(i===items.length){out.textContent+=' — Done. Refresh for updated statuses.';return;}
       var batch=items.slice(i,i+10);
       post('run',batch,function(rows){
         if(!Array.isArray(rows)||rows.length!==batch.length)return fail();
         rows.forEach(function(row){
           if(row===true)ok++;
           else {failed++;var line=document.createElement('div');line.textContent=row;issues.appendChild(line);}
         });
         i+=rows.length;run();
       });
     }
     run();
   });
 };
})();
</script>
<?php } ?>

<p class="pc-muted">Each row shows all saved tickets for one customer. Select a ticket ID to view its history.</p>
<div class="pc-grid"><table class="table table-hover">
<thead><tr><th>SN</th><th>Customer name</th><th>Email</th><th>Phone</th><th class="text-center">Tickets</th><th>All ticket IDs</th><?php if ($pwEnabled) echo '<th>Policy update</th>'; ?></tr></thead>
<tbody>
<?php
if (!$pcRows) echo '<tr><td colspan="7" class="text-center">'.($pcQuery!==''?'No customers match this search.':'No saved tickets yet. Use Save Filtered Data on the eligible ticket page.').'</td></tr>';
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
</td>
<?php if ($pwEnabled) {
    $key=pwCustomerKey($customer);
    $hash=hash('sha256',$key);
    $address=strtolower(trim($customer['customer_email']));
    $emailHash=hash('sha256',$address);
    $qty=php8_count($group['tickets']);
    $state=isset($pwStates[$hash]) ? $pwStates[$hash] : (isset($pwStates[$emailHash]) ? $pwStates[$emailHash] : '');
?>
<td>
<?php if ($state!=='') { ?>
<span class="label <?=$state==='Approved'?'label-success':'label-warning'?>"><?=$state?></span>
<?php } elseif (filter_var($address,FILTER_VALIDATE_EMAIL)) { ?>
<form method="post" style="padding:0;margin:0" onsubmit="if(!confirm('Store one test email and mark Stage 4 POLICY UPDATEPENDING for all <?=$qty?> saved tickets for this customer?'))return false; this.querySelector('button').disabled=true;">
<input type="hidden" name="policy_customer" value="<?=pcH($key)?>">
<input type="hidden" name="policy_count" value="<?=$qty?>">
<input type="hidden" name="policy_sig" value="<?=hash_hmac('sha256',$key.'|'.$qty,$pwNonce)?>">
<button type="submit" class="btn btn-sm btn-primary">Store policy email</button>
</form>
<?php } else { ?>Check email<?php } ?>
</td>
<?php } ?>
</tr>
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
<?php $pcStep='footer'; if ($pcLayout) include_once $pcFiles['footer.php']; else echo '</body></html>'; ?>
