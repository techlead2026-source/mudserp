<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
require_once __DIR__.'/chklogin.php';
if (empty($val) || $val != 1 || !isset($_SESSION['company_id']) || (int)$_SESSION['company_id'] !== 527) exit('Company 527 login required.');
mysqli_report(MYSQLI_REPORT_OFF);
if (!mysqli_set_charset($conn,'utf8mb4')) exit('UTF-8 connection required.');
header('Cache-Control: no-store');
function ptH($value) { return htmlspecialchars((string)$value,ENT_QUOTES | ENT_SUBSTITUTE,'UTF-8'); }
function ptQ($sql) {
    global $conn;
    $res = mysqli_query($conn,$sql);
    if ($res === false) {
        error_log('Policy test: '.mysqli_error($conn));
        throw new Exception('Database error #'.mysqli_errno($conn).'. Check the PHP error log.');
    }
    return $res;
}
function ptQuote($v) {
    global $conn;
    return "'".mysqli_real_escape_string($conn,$v)."'";
}
function ptFields($table) {
    $rs=ptQ("SHOW COLUMNS FROM ".$table);
    $cols=array();
    while ($r=mysqli_fetch_assoc($rs)) $cols[strtolower($r['Field'])]=$r;
    return $cols;
}
function ptRender($tpl,$name,$tickets) {
    $groups=$pairs=array();
    foreach ($tickets as $t) {
        $sub=trim($t['sub_ticket']);
        $label=(int)(strtoupper($sub)==='A' ? $t['tkt_id'] : $sub);
        $script=trim((string)$t['name_of_script']);
        if ($script==='') throw new Exception('Missing script name for ticket '.$label);
        $groups[$label][]=$script;
    }
    $ids=implode(', ',array_keys($groups));
    foreach ($groups as $parent=>$scripts) {
        $pairs[]=(php8_count($groups)>1 ? $parent.' - ' : '').implode(', ',$scripts);
    }
    $plain=array('{{Customer_Name}}'=>$name,'{{Ticket_ID}}'=>$ids,
        '{{Script_Name}}'=>implode(' ; ',$pairs));
    $subject=str_replace(array("\r","\n"),' ',strtr($tpl['subject'],$plain));
    $html=array_map('ptH',$plain);
    $policyUrl='https://mudserp.co.in/policy_update.php';
    $html['{{policy_update_link}}']=$policyUrl;
    $html['{{Approval_Link}}']=$policyUrl;
    $html['{{Approval_URL}}']=$policyUrl;
    $body=strtr($tpl['text'],$html);
    $body=str_ireplace(array('https://YOUR-APPROVAL-LINK-HERE','http://YOUR-APPROVAL-LINK-HERE','YOUR-APPROVAL-LINK-HERE'),$policyUrl,$body);
    if (preg_match('/{{[^{}]+}}/',$subject.' '.$body,$match)) throw new Exception('Unresolved template field '.$match[0]);
    if (trim($body)==='' || trim($subject)==='') throw new Exception('Template subject or content is empty.');
    return array($ids,$subject,$body);
}
function ptPreview($email) {
    $upCid=527;
    $quoted=ptQuote($email);
    $rs=ptQ("SELECT name,email FROM customer WHERE company_id=527 AND email=$quoted LIMIT 2");
    if (mysqli_num_rows($rs)!==1) throw new Exception('Enter an email matching exactly one customer in company 527.');
    $customer=mysqli_fetch_assoc($rs);
    $name=trim($customer['name']);
    $email=trim($customer['email']);
    if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL)) throw new Exception('Customer name or email is invalid.');
    $aaa="WHERE company_id=527 AND cust_id=".ptQuote($email);
$aaa .= " AND (CASE
    WHEN UPPER(TRIM(support_tktdetails.sub_ticket)) = 'A'
        THEN support_tktdetails.tkt_id
    ELSE CAST(SUBSTRING_INDEX(TRIM(support_tktdetails.sub_ticket), ' ', 1) AS UNSIGNED)
END) BETWEEN 1 AND 11999
AND UPPER(TRIM(COALESCE(support_tktdetails.service,''))) NOT IN ('POSH','CL OTHERS')
AND (support_tktdetails.cust_id IS NULL OR support_tktdetails.cust_id NOT IN (
    SELECT dc.email FROM customer dc
    WHERE dc.company_id=$upCid AND dc.email IS NOT NULL AND TRIM(dc.email)<>''
      AND UPPER(TRIM(dc.name)) REGEXP '^DEEP[[:space:]]+CHAND$'
))
AND UPPER(TRIM(COALESCE(support_tktdetails.assign_to,''))) NOT IN
    ('MUDSEX010','MUDSEX021','SHREYA DIXIT')
AND (support_tktdetails.assign_to IS NULL OR TRIM(support_tktdetails.assign_to) NOT IN (
    SELECT ru.userid FROM user ru WHERE ru.company_id=$upCid AND ru.userid IS NOT NULL
      AND (UPPER(TRIM(ru.name)) = 'SHREYA DIXIT'
           OR UPPER(TRIM(ru.display_username)) = 'SHREYA DIXIT')
))
AND support_tktdetails.tkt_id NOT IN (
    SELECT rs.cust_id FROM stage_master_status rs
    WHERE rs.company_id=$upCid AND rs.cust_id IS NOT NULL
      AND (UPPER(TRIM(rs.stage1)) IN ('ORIGINAL TICKET','ORIGNAL TICKET')
           OR UPPER(TRIM(rs.stage7)) IN (
               'REFUND','FULL PAYMENT RECEIVED','NIL HOLDING','CLOSED',
               'CREDITED','PAYMENT RECEIVED','RECV IN DISCUSSION','NILL HOLDING',
               'SET-OFF NOTARY EXP.','PRO. AMT RECEIVED'
           )
           OR UPPER(TRIM(rs.stage7)) REGEXP '^RECV[[:space:]]+IN[[:space:]]+DISCUSSION$')
) ";
    $rs=ptQ("SELECT tkt_id,sub_ticket,name_of_script FROM support_tktdetails $aaa ORDER BY tkt_id");
    $tickets=array();
    while ($t=mysqli_fetch_assoc($rs)) $tickets[]=$t;
    if (!$tickets) throw new Exception('This customer has no eligible tickets.');
    $cols=ptFields('stage_email_template');
    $scope=isset($cols['company_id']) ? ' AND company_id=527' : '';
    $tplResult=ptQ("SELECT sno,sender_email,subject,text FROM stage_email_template
        WHERE template_name='Muds_Revised_Payment_Terms' $scope ORDER BY sno DESC LIMIT 1");
    $tpl=mysqli_fetch_assoc($tplResult);
    if (!$tpl) throw new Exception('Muds_Revised_Payment_Terms template not found.');
    $sender=trim($tpl['sender_email']);
    if (!filter_var($sender,FILTER_VALIDATE_EMAIL)) throw new Exception('Set a valid sender_email in the template.');
    list($labels,$subject,$body)=ptRender($tpl,$name,$tickets);
    return array('email'=>$email,'name'=>$name,'sender'=>$sender,'subject'=>$subject,'body'=>$body,
        'ticket_id'=>$tickets[0]['tkt_id'],'labels'=>$labels,'count'=>php8_count($tickets),'template'=>$tpl['sno']);
}
function ptSave($p) {
    global $conn;
    $table='mudsborg_email_history.email_history_test';
    $fields=ptFields($table);
    $type='Muds_Revised_Payment_Terms';
    $lock='policy527_'.sha1(strtolower($p['email']));
    $got=mysqli_fetch_row(ptQ("SELECT GET_LOCK('$lock',2)"));
    if ((int)$got[0]!==1) throw new Exception('Another preview save is running. Retry shortly.');
    try {
        $exists=ptQ("SELECT sno FROM $table WHERE company_id=527 AND type=".ptQuote($type)." AND to_email=".ptQuote($p['email'])." LIMIT 1");
        if (mysqli_num_rows($exists)) {
            $old=mysqli_fetch_row($exists);
            $result='Already stored in email_history_test. Record #'.$old[0].'. No duplicate created.';
        } else {
            $user=isset($_SESSION['user_id']) ? (string)$_SESSION['user_id'] : 'Policy Test';
            $date=date('Y-m-d');
            $ticket=(string)$p['ticket_id'];
            $extra=$blank='';
            foreach (array('cc_email','cc','email_cc','cc_mail','ccemail') as $k) {
                if (isset($fields[$k])) { $extra=',`'.$k.'`'; $blank=",''"; break; }
            }
            // No pending mail_status=0 record is created by this preview.
            $sql="INSERT INTO $table (ticket_id,user_id,date,type,status,company_id,from_email,to_email,message,subject,mail_status$extra)
                  VALUES (?,?,?,?,'Test',527,?,?,?,?,2$blank)";
            $stmt=mysqli_prepare($conn,$sql);
            if (!$stmt) throw new Exception('Prepare failed #'.mysqli_errno($conn).' '.mysqli_error($conn));
            if (!mysqli_stmt_bind_param($stmt,'ssssssss',$ticket,$user,$date,$type,$p['sender'],$p['email'],$p['body'],$p['subject']))
                throw new Exception('Unable to bind email fields.');
            ptQ("SET SESSION sql_mode=CONCAT_WS(',',NULLIF(@@SESSION.sql_mode,''),'STRICT_ALL_TABLES')");
            if (!mysqli_stmt_execute($stmt)) throw new Exception('Insert failed #'.mysqli_stmt_errno($stmt).' '.mysqli_stmt_error($stmt));
            $id=mysqli_stmt_insert_id($stmt);
            mysqli_stmt_close($stmt);
            $result='Saved one test record #'.$id.' in email_history_test. No email sent.';
        }
    } catch (Exception $ex) {
        mysqli_query($conn,"SELECT RELEASE_LOCK('$lock')");
        throw $ex;
    }
    mysqli_query($conn,"SELECT RELEASE_LOCK('$lock')");
    return $result;
}
if (empty($_SESSION['pt527_token'])) {
    $strong=false;
    $bytes=openssl_random_pseudo_bytes(32,$strong);
    if (!$bytes || !$strong) exit('Secure token unavailable.');
    $_SESSION['pt527_token']=bin2hex($bytes);
}
$token=$_SESSION['pt527_token'];
$email=isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
$preview=null;
$error=$notice='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    try {
        if (!isset($_POST['token']) || $_POST['token']!==$token) throw new Exception('Reload this page and preview again.');
        if (!filter_var($email,FILTER_VALIDATE_EMAIL)) throw new Exception('Enter one valid customer email.');
        $preview=ptPreview($email);
        $signature=hash_hmac('sha256',serialize($preview),$token);
        if (isset($_POST['save'])) {
            if (!isset($_POST['signature']) || $_POST['signature']!==$signature) throw new Exception('Details changed. Review the new preview before saving.');
            $notice=ptSave($preview);
        }
    } catch (Exception $ex) { $error=$ex->getMessage(); }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Revised payment terms | Test email</title>
<style>body{background:#eff4f8;color:#183653;font:15px/1.5 Arial,sans-serif;margin:0}main{max-width:880px;margin:32px auto;padding:0 16px}section{background:white;border:1px solid #d6e1ea;border-radius:10px;padding:22px;margin:14px 0;overflow-wrap:anywhere}small{color:#067463;font-weight:bold;letter-spacing:1px}h1{margin:6px 0 12px;font-size:25px}button,input{padding:12px;border:1px solid #c2d0dd;border-radius:5px;font-size:15px}input{width:min(95%,420px);margin:6px 0}button{cursor:pointer;background:#135781;color:white;border-color:transparent}iframe{width:100%;height:570px;border:1px solid #ddd;}aside{padding:12px;background:#ddf6ec}.error{background:#ffe8e4;color:#882b24}button:disabled{opacity:.55}</style></head>
<body><main><section><small>COMPANY 527 &nbsp; / &nbsp; TEST ONLY</small>
<h1>Revised payment terms</h1>
<p>Preview one customer’s eligible tickets. Saving creates one test record. No email or stage update is triggered by this page.</p>
<form method="post"><input type="hidden" name="token" value="<?=ptH($token)?>">
<label>Customer email<br><input type="email" name="email" required value="<?=ptH($email)?>"></label>
<button>Preview email</button></form></section>
<?php if ($error) { ?><aside class="error"><?=ptH($error)?></aside><?php } ?>
<?php if ($notice) { ?><aside><?=ptH($notice)?></aside><?php } ?>
<?php if ($preview) { ?>
<section><small>TEMPLATE #<?=ptH($preview['template'])?> · <?=ptH($preview['count'])?> ELIGIBLE TICKET(S)</small>
<h2><?=ptH($preview['name'])?></h2><p>From &nbsp; <?=ptH($preview['sender'])?><br>To &nbsp; <?=ptH($preview['email'])?></p>
<p>Tickets &nbsp; <?=ptH($preview['labels'])?></p><strong><?=ptH($preview['subject'])?></strong>
<p>The public link shows a message only. No approval is recorded. External images may be hidden.</p>
<iframe title="Test email" sandbox="" srcdoc="<?=ptH('<meta http-equiv="Content-Security-Policy" content="default-src \'none\'; style-src \'unsafe-inline\'; img-src data:">'.$preview['body'])?>"></iframe>
<?php if (!$notice) { ?><form method="post" onsubmit="this.querySelector('button').disabled=true">
<input type="hidden" name="token" value="<?=ptH($token)?>"><input type="hidden" name="signature" value="<?=ptH($signature)?>">
<input type="hidden" name="email" value="<?=ptH($preview['email'])?>">
<button type="submit" name="save_button">Save one test record</button><input type="hidden" name="save" value="1"></form><?php } ?>
</section><?php } ?></main></body></html>
