<?php require_once __DIR__.'/mysql_compat.php'; /* PHP8 helpers */
if (!defined('MUDS_POLICY_ENTRY')) { http_response_code(404); exit; }
define('PW_PENDING','POLICY UPDATEPENDING');
define('PW_APPROVED','POLICY UPDATE');
define('PW_TYPE','Muds_Revised_Payment_Terms');
define('PW_MAIL','mudsborg_email_history.email_history_test');
define('PW_URL','https://mudserp.co.in/policy_update.php#');
class PolicyProblem extends RuntimeException {}
function pwRandom($n) {
    if (function_exists('random_bytes')) return random_bytes($n);
    $strong=false;
    $v=openssl_random_pseudo_bytes($n,$strong);
    if (!$v || !$strong) throw new PolicyProblem('Secure random source unavailable.');
    return $v;
}
function pwQuote($s) {
    global $conn;
    return "'".mysqli_real_escape_string($conn,(string)$s)."'";
}
function pwQuery($sql) {
    global $conn;
    $rs=mysqli_query($conn,$sql);
    if ($rs===false) {
        $no=mysqli_errno($conn);
        error_log('Policy workflow DB #'.$no.' '.mysqli_error($conn));
        if ($no==1062) throw new PolicyProblem('This customer or email already has a policy request.');
        throw new PolicyProblem('Database error #'.$no.'. Check the PHP log.');
    }
    return $rs;
}
function pwOne($sql) {
    $rs=pwQuery($sql);
    $v=mysqli_fetch_assoc($rs);
    mysqli_free_result($rs);
    return $v;
}
function pwWrite($sql) {
    global $conn;
    pwQuery($sql);
    if (mysqli_warning_count($conn)) {
        $w=pwOne('SHOW WARNINGS');
        error_log('Policy workflow warning: '.$w['Message']);
        throw new PolicyProblem('Database warning #'.$w['Code'].'. No changes saved.');
    }
}
function pwCols($table) {
    static $cache=array();
    if (!isset($cache[$table])) {
        $rs=pwQuery("SHOW COLUMNS FROM $table");
        $cache[$table]=array();
        while ($r=mysqli_fetch_assoc($rs)) $cache[$table][strtolower($r['Field'])]=$r;
    }
    return $cache[$table];
}
function pwBegin($queue) {
    global $conn;
    mysqli_report(MYSQLI_REPORT_OFF);
    if (!mysqli_set_charset($conn,'utf8mb4')) throw new PolicyProblem('UTF-8 connection required.');
    $tables=array('policy_update_requests','policy_filtered_tickets','stage_master_status','stage_status_log');
    $rs=pwQuery("SELECT TABLE_NAME,ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE()
        AND TABLE_NAME IN ('policy_update_requests','policy_filtered_tickets','stage_master_status','stage_status_log')");
    while ($r=mysqli_fetch_assoc($rs)) {
        if (strtoupper($r['ENGINE'])==='INNODB') $tables=array_diff($tables,array($r['TABLE_NAME']));
    }
    if ($queue) {
        $m=pwOne("SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA='mudsborg_email_history' AND TABLE_NAME='email_history_test'");
        if (!$m || strtoupper($m['ENGINE'])!=='INNODB') $tables[]='email_history_test';
    }
    if ($tables) throw new PolicyProblem('Missing table or InnoDB required: '.implode(', ',$tables));
    pwQuery('START TRANSACTION');
}
function pwCustomerKey($r) {
    return (int)$r['customer_id']>0 ? 'id:'.$r['customer_id'] : 'email:'.strtolower(trim($r['customer_email']));
}
function pwToken($name,$secret) {
    $iv=pwRandom(16);
    $cipher=openssl_encrypt($name,'aes-256-cbc',$secret,OPENSSL_RAW_DATA,$iv);
    if ($cipher===false) throw new PolicyProblem('Encryption failed.');
    return rtrim(strtr(base64_encode($iv.$cipher),'+/','-_'),'=');
}
function pwName($token,$secret) {
    // Only called after matching the SHA-256 digest of the entire issued token.
    $raw=base64_decode(strtr($token,'-_','+/'),true);
    if ($raw===false || strlen($raw)<32 || strlen($raw)%16) return false;
    return openssl_decrypt(substr($raw,16),'aes-256-cbc',$secret,OPENSSL_RAW_DATA,substr($raw,0,16));
}
function pwStage($ticket,$new,$actor,$emailHash) {
    $id=pwQuote($ticket);
    $owner=pwOne("SELECT cust_id FROM support_tktdetails WHERE company_id=527 AND tkt_id=$id FOR UPDATE");
    if (!$owner || hash('sha256',strtolower(trim($owner['cust_id'])))!==$emailHash)
        throw new PolicyProblem('Ticket ownership changed. Review ticket '.$ticket.'.');
    $rs=pwQuery("SELECT stage4 FROM stage_master_status WHERE company_id=527 AND cust_id=$id FOR UPDATE");
    if (mysqli_num_rows($rs)>1) throw new PolicyProblem('Multiple stage records for ticket '.$ticket.'.');
    $master=mysqli_fetch_assoc($rs);
    $old=$master ? (string)$master['stage4'] : '';
    if ($new===PW_APPROVED && $old!==PW_PENDING)
        throw new PolicyProblem('Stage 4 changed for ticket '.$ticket.'. Review before proceeding.');
    if ($new===PW_PENDING && in_array(strtoupper(trim($old)),array(PW_APPROVED,PW_PENDING),true))
        throw new PolicyProblem('Policy status already set for ticket '.$ticket.'. Review the existing request.');
    $cols=pwCols('stage_status_log');
    $scope=isset($cols['company_id']) ? ' AND company_id=527' : '';
    $prior=pwOne("SELECT cruent_status,new_del_date FROM stage_status_log WHERE ticket_id=$id AND stage_number=4 $scope ORDER BY id DESC LIMIT 1");
    if (!$master && $prior) $old=(string)$prior['cruent_status'];
    $delivery=$prior && !empty($prior['new_del_date']) ? $prior['new_del_date'] : null;
    $fields=array('stage_number'=>4,'ticket_id'=>$ticket,'last_status'=>trim($old)===''?'NA':$old,
        'cruent_status'=>$new,'created_by'=>$actor,'cruent_updated'=>date('Y-m-d H:i:s'));
    if (isset($cols['company_id'])) $fields['company_id']=527;
    foreach (array('old_del_date','new_del_date') as $f) {
        if ($delivery && $delivery!=='0000-00-00') $fields[$f]=$delivery;
        elseif (isset($cols[$f]) && $cols[$f]['Null']==='NO' && $cols[$f]['Default']===null) $fields[$f]='0000-00-00';
    }
    foreach (array('courier_outward_rta','pod') as $f) if (isset($cols[$f])) $fields[$f]='';
    $sqlNew=pwQuote($new);
    if ($master) pwWrite("UPDATE stage_master_status SET stage4=$sqlNew WHERE company_id=527 AND cust_id=$id");
    else pwWrite("INSERT INTO stage_master_status (company_id,cust_id,stage4) VALUES(527,$id,$sqlNew)");
    pwWrite("INSERT INTO stage_status_log (`".implode('`,`',array_keys($fields))."`) VALUES (".implode(',',array_map('pwQuote',array_values($fields))).")");
    pwWrite("UPDATE policy_filtered_tickets SET stage4=$sqlNew WHERE company_id=527 AND tkt_id=$id");
}
function pwRender($tpl,$name,$tickets,$policyUrl) {
    $groups=$pairs=array();
    foreach ($tickets as $t) {
        $sub=trim($t['sub_ticket']);
        $label=(int)(strtoupper($sub)==='A' ? $t['tkt_id'] : $sub);
        $script=trim((string)$t['name_of_script']);
        if ($script==='') throw new PolicyProblem('Missing script name for ticket '.$label);
        $groups[$label][]=$script;
    }
    $ids=implode(', ',array_keys($groups));
    foreach ($groups as $parent=>$scripts) {
        $pairs[]=(php8_count($groups)>1 ? $parent.' - ' : '').implode(', ',$scripts);
    }
    $plain=array('{{Customer_Name}}'=>$name,'{{Ticket_ID}}'=>$ids,
        '{{Script_Name}}'=>implode(' ; ',$pairs));
    $subject=str_replace(array("\r","\n"),' ',strtr($tpl['subject'],$plain));
    $html=array_map('pwH',$plain);
    $html['{{policy_update_link}}']=$policyUrl;
    $html['{{Approval_Link}}']=$policyUrl;
    $html['{{Approval_URL}}']=$policyUrl;
    $body=strtr($tpl['text'],$html);
    $body=str_ireplace(array('https://YOUR-APPROVAL-LINK-HERE','http://YOUR-APPROVAL-LINK-HERE','YOUR-APPROVAL-LINK-HERE'),$policyUrl,$body);
    if (preg_match('/{{[^{}]+}}/',$subject.' '.$body,$match)) throw new PolicyProblem('Unresolved template field '.$match[0]);
    if (trim($body)==='' || trim($subject)==='') throw new PolicyProblem('Template subject or content is empty.');
    return array($ids,$subject,$body);
}
function pwH($v) { return htmlspecialchars((string)$v,ENT_QUOTES | ENT_SUBSTITUTE,'UTF-8'); }
// Select one current assignee only from this customer's saved tickets.
function pwPolicyCc($ids,$recipient) {
    $payment='payment@muds.co.in';
    if (strcasecmp($payment,$recipient)===0)
        throw new PolicyProblem('The customer address is also the payment CC address. Review the recipient.');
    $list=implode(',',array_map('pwQuote',$ids));
    $rs=pwQuery("SELECT t.tkt_id,TRIM(u.email) AS email
        FROM support_tktdetails t
        INNER JOIN user u ON u.company_id=t.company_id AND u.userid=TRIM(t.assign_to)
        WHERE t.company_id=527 AND t.tkt_id IN ($list)
          AND LOWER(TRIM(t.cust_id))=".pwQuote(strtolower(trim($recipient)))."
          AND UPPER(TRIM(t.assign_to)) NOT IN ('','NOT ASSIGNED')
        ORDER BY t.tkt_id ASC,u.sno ASC");
    while ($row=mysqli_fetch_assoc($rs)) {
        $address=trim((string)$row['email']);
        if (!filter_var($address,FILTER_VALIDATE_EMAIL)) continue;
        if (!strcasecmp($address,$payment) || !strcasecmp($address,$recipient)) continue;
        mysqli_free_result($rs);
        return $payment.','.$address;
    }
    mysqli_free_result($rs);
    throw new PolicyProblem('No valid distinct assignee email found on these tickets. Check the assignee in User Master. No changes saved.');
}
function pwStore($key,$actor,$expected) {
    global $conn;
    if (!preg_match('/^(id:[1-9][0-9]*|email:.+)$/D',$key) || !$actor) throw new PolicyProblem('Select a valid customer.');
    pwBegin(true);
    try {
        $condition=substr($key,0,3)==='id:' ? 'customer_id='.pwQuote(substr($key,3)) :
            '(customer_id IS NULL OR customer_id=0) AND LOWER(TRIM(customer_email))='.pwQuote(substr($key,6));
        $rs=pwQuery("SELECT tkt_id,sub_ticket,script_name AS name_of_script,customer_name,customer_email,customer_id,saved_at
            FROM policy_filtered_tickets WHERE company_id=527 AND $condition ORDER BY tkt_id FOR UPDATE");
        $tickets=$ids=array();
        $name=$email=$recent='';
        while ($row=mysqli_fetch_assoc($rs)) {
            $address=strtolower(trim($row['customer_email']));
            if (!filter_var($address,FILTER_VALIDATE_EMAIL) || ($email!=='' && $address!==$email))
                throw new PolicyProblem('Review missing or inconsistent customer email addresses.');
            $email=$address;
            if ($row['saved_at']>=$recent) { $recent=$row['saved_at']; $name=trim($row['customer_name']); }
            $tickets[]=$row;
            $ids[]=(string)$row['tkt_id'];
        }
        if (!$tickets || !$name || php8_count($ids)!==$expected) throw new PolicyProblem('Customer details or ticket count changed. Refresh the page and review.');
        $ch=hash('sha256',$key);
        $eh=hash('sha256',$email);
        $secret=pwRandom(32);
        $token=pwToken($name,$secret);
        $digest=hash('sha256',$token);
        $keyHex=bin2hex($secret);
        $idJson=pwQuote(json_encode($ids));
        $actorSql=pwQuote($actor);
        pwWrite("INSERT INTO policy_update_requests(company_id,customer_hash,email_hash,token_hash,secret_hex,ticket_ids,created_by,created_at)
          VALUES (527,'$ch','$eh','$digest','$keyHex',$idJson,$actorSql,NOW())");
        $requestId=(int)mysqli_insert_id($conn);
        $mail=PW_MAIL;
        $type=pwQuote(PW_TYPE);
        $to=pwQuote($email);
        if (pwOne("SELECT sno FROM $mail WHERE company_id=527 AND type=$type AND to_email=$to LIMIT 1 FOR UPDATE"))
            throw new PolicyProblem('Existing test email found. No duplicate or stage change. Review the earlier test record.');
        $cols=pwCols('stage_email_template');
        $scope=isset($cols['company_id']) ? ' AND company_id=527' : '';
        $tpl=pwOne("SELECT sender_email,subject,text FROM stage_email_template WHERE template_name=$type $scope ORDER BY sno DESC LIMIT 1");
        if (!$tpl || !filter_var(trim($tpl['sender_email']),FILTER_VALIDATE_EMAIL)) throw new PolicyProblem('Check the policy template and sender email.');
        $link=PW_URL.$token;
        list($labels,$subject,$body)=pwRender($tpl,$name,$tickets,$link);
        if (strpos($body,$link)===false) throw new PolicyProblem('Add {{policy_update_link}} to the approval button in the template.');
        $fields=array('ticket_id'=>$ids[0],'user_id'=>$actor,'date'=>date('Y-m-d'),'type'=>PW_TYPE,
            'status'=>'Queued','company_id'=>527,'from_email'=>trim($tpl['sender_email']),'to_email'=>$email,
            'message'=>$body,'subject'=>$subject,'mail_status'=>0);
        $columns=pwCols($mail);
        $ccField=null;
        foreach (array('cc_email','cc','email_cc','cc_mail','ccemail') as $cc) {
            if (isset($columns[$cc])) { $ccField=$cc; break; }
        }
        if (!$ccField) throw new PolicyProblem('Missing CC column in email_history_test. No changes saved.');
        $fields[$ccField]=pwPolicyCc($ids,$email);
        pwWrite("INSERT INTO $mail (`".implode('`,`',array_keys($fields))."`) VALUES (".implode(',',array_map('pwQuote',array_values($fields))).")");
        $mailId=(int)mysqli_insert_id($conn);
        pwWrite("UPDATE policy_update_requests SET email_history_id=$mailId WHERE id=$requestId AND company_id=527");
        foreach ($ids as $id) pwStage($id,PW_PENDING,'Accounts Team',$eh);
        pwQuery('COMMIT');
        return 'Test email #'.$mailId.' stored. Stage 4 updated for '.php8_count($ids).' tickets. No email sent.';
    } catch (Exception $e) { mysqli_rollback($conn); throw $e; }
}
function pwApprove($token) {
    global $conn;
    if (!is_string($token) || !preg_match('/^[A-Za-z0-9_-]{43,4096}$/D',$token)) return 'invalid';
    $digest=hash('sha256',$token);
    pwBegin(false);
    try {
        $req=pwOne("SELECT id,secret_hex,ticket_ids,customer_hash,email_hash,approved_at FROM policy_update_requests
            WHERE company_id=527 AND token_hash='$digest' FOR UPDATE");
        if (!$req || $req['approved_at']!==null) {
            mysqli_rollback($conn);
            return $req ? 'already' : 'invalid';
        }
        $name=pwName($token,hex2bin($req['secret_hex']));
        $ids=json_decode($req['ticket_ids'],true);
        if (!$name || !is_array($ids) || !$ids) throw new PolicyProblem('Invalid request.');
        foreach ($ids as $id) {
            $ticket=pwQuote($id);
            $r=pwOne("SELECT customer_id,customer_email FROM policy_filtered_tickets WHERE company_id=527 AND tkt_id=$ticket FOR UPDATE");
            if (!$r || hash('sha256',pwCustomerKey($r))!==$req['customer_hash'] ||
                hash('sha256',strtolower(trim($r['customer_email'])))!==$req['email_hash'])
                throw new PolicyProblem('Customer mapping changed.');
            pwStage($id,PW_APPROVED,'Customer',$req['email_hash']);
        }
        pwWrite("UPDATE policy_update_requests SET approved_at=NOW(),secret_hex=NULL
            WHERE company_id=527 AND id=".(int)$req['id']." AND approved_at IS NULL");
        if (mysqli_affected_rows($conn)!==1) throw new PolicyProblem('Request already processed.');
        pwQuery('COMMIT');
        return 'approved';
    } catch (Exception $e) { mysqli_rollback($conn); throw $e; }
}
