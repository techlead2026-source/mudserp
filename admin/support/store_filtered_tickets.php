<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
require_once __DIR__.'/chklogin.php';
if (empty($val) || $val != 1 || empty($_SESSION['company_id']) || empty($_SESSION['company'])) exit('Login required.');
// Request-local lookups. Only the displayed page's ticket keys are loaded.
function upKey($v) { return strtolower(rtrim((string)$v)); }
function upLabel($r) {
    if (!$r['sub_ticket']) return $r['tkt_id'];
    return $r['sub_ticket'] === ' A' ? $r['tkt_id'].$r['sub_ticket'] : $r['sub_ticket'];
}
$policyContext = 'Initialize';
$policyStep = 'Start';
function upQuery($sql) {
    global $conn, $policyStep;
    $policyStep = strtoupper(strtok(ltrim($sql),' '));
    if (preg_match('/\b(?:FROM|INTO|UPDATE|TABLE IF NOT EXISTS)\s+([a-z0-9_.]+)/i',$sql,$m)) {
        $policyStep .= ' '.$m[1];
    }
    $res = mysqli_query($conn,$sql);
    if ($res === false) throw new Exception(mysqli_error($conn),mysqli_errno($conn));
    return $res;
}
function policyFailure($ex) {
    global $policyContext,$policyStep;
    $reason = $ex->getMessage();
    $code = (int)$ex->getCode();
    error_log('Policy sync | '.$policyContext.' | '.$policyStep.' | '.$code.' | '.$reason);
    // Avoid including source values, SQL fragments or credentials on screen.
    if ($code) {
        $reason = preg_replace('/\s+near .*/is',' (see server log)',$reason);
        $reason = preg_replace('/(value:|entry |for user |string value:).*/i','$1 [redacted]',$reason);
    }
    return "Sync failed. ".$policyContext." | ".$policyStep." | ".($code ? 'MySQL #'.$code.' ' : '').substr($reason,0,340);
}
function policyDecimal($v,$key,$id) {
    if ($v === null) return null;
    if (is_float($v)) {
        if (!is_finite($v)) throw new Exception("Invalid $key for ticket $id");
        return number_format($v,8,'.','');
    }
    $v = trim((string)$v);
    if ($v === '') return null;
    if (preg_match('/^[+-]?[0-9]{1,3}(?:,[0-9]{3})+(?:[.][0-9]+)?$/D',$v)
        || preg_match('/^[+-]?[0-9]{1,2}(?:,[0-9]{2})+,[0-9]{3}(?:[.][0-9]+)?$/D',$v))
        $v = str_replace(',','',$v);
    if (!is_numeric($v)) throw new Exception("Non-numeric $key for ticket $id");
    if (stripos($v,'e') !== false) return policyDecimal((float)$v,$key,$id);
    // Round long fractional strings without converting large integer parts to float.
    if (preg_match('/^([+-]?)([0-9]*)[.]([0-9]{8})([0-9])/',$v,$m)) {
        $digits = '0'.$m[2].$m[3];
        if ((int)$m[4] >= 5) {
            for ($i=strlen($digits)-1;$i>=0;$i--) {
                if ($digits[$i] !== '9') { $digits[$i]=(string)((int)$digits[$i]+1); break; }
                $digits[$i]='0';
            }
        }
        $v = $m[1].substr($digits,0,-8).'.'.substr($digits,-8);
    }
    return $v;
}
function upList($values) {
    global $conn;
    $parts = array();
    foreach (array_unique($values) as $v) $parts[] = "'".mysqli_real_escape_string($conn,(string)$v)."'";
    return $parts ? implode(',', $parts) : 'NULL';
}
function upGroup($sql, $field) {
    $result = upQuery($sql);
    $groups = array();
    while ($item = mysqli_fetch_assoc($result)) $groups[upKey($item[$field])][] = $item;
    mysqli_free_result($result);
    return $groups;
}
function upRows(&$items, $id) {
    $key = upKey($id);
    return isset($items[$key]) ? $items[$key] : array();
}
function upFirst(&$items, $id, $default = array()) {
    $key = upKey($id);
    return isset($items[$key][0]) ? $items[$key][0] : $default;
}
function upValue(&$items, $id, $default = 0) {
    $key = upKey($id);
    return isset($items[$key]) ? $items[$key] : $default;
}
function upAmount(&$items, $id, $stage) {
    $id = upKey($id);
    $stage = upKey($stage);
    return isset($items[$id][$stage]) ? $items[$id][$stage] : 0;
}
function upPreload($pageRows) {
    global $conn;
    $data = array();
    if (!$pageRows) return $data;
    $tickets = $labels = $scripts = $emails = $names = array();
    foreach ($pageRows as $item) {
        $tickets[] = $item['tkt_id'];
        $labels[] = upLabel($item);
        $scripts[] = $item['script_id'];
        $emails[] = $item['cust_id'];
        $names[] = $item['name_of_script'];
    }
    $ids = upList($tickets);
    $refs = upList($labels);
    $agreements = upList($scripts);
    $cid = (int)$_SESSION['company_id'];
    $company = mysqli_real_escape_string($conn, $_SESSION['company']);
    $data['customers'] = upGroup("SELECT email,name,userid FROM customer WHERE company_id=$cid AND email IN (".upList($emails).")", 'email');
    $data['prices'] = upGroup("SELECT script_namee,last_pricee FROM script_master_bouns_year WHERE script_namee IN (".upList($names).")",'script_namee');
    $data['stage'] = upGroup("SELECT cust_id,stage1,stage2,stage3,stage4,stage5,stage6,stage7,no_of_shares_as_per_rta FROM stage_master_status WHERE company_id=$cid AND cust_id IN ($ids)",'cust_id');
    $data['cases'] = upGroup("SELECT sno,case_type_n FROM agreement_variable WHERE sno IN ($agreements)",'sno');
    $data['milestones'] = upGroup("SELECT agreement_id,milestone_date,milestone_stage,milestone_amount FROM stage_milestone WHERE agreement_id IN ($agreements)",'agreement_id');
    $data['reg'] = upGroup("SELECT agreement_id,expense_amount,document_type,prepared_by FROM regulatory_expenses WHERE company_id=$cid AND agreement_id IN ($agreements)",'agreement_id');

    // Keep the latest log distinct from the latest selected Stage 7 event.
    $filter = '';
    $match = $filter === '' ? '1' : "(stage_number=7 AND cruent_status='$filter')";
    $logs = upQuery("SELECT ticket_id,cruent_updated,stage_number,cruent_status,$match AS selected_event,
        (stage_number=7 AND cruent_status IN ('LOC RECEIVED','CREDITED')) AS final_event
        FROM stage_status_log WHERE ticket_id IN ($ids) ORDER BY id DESC");
    while ($log = mysqli_fetch_assoc($logs)) {
        $k = upKey($log['ticket_id']);
        if (!isset($data['latest'][$k])) $data['latest'][$k] = $log;
        if ($log['selected_event'] && !isset($data['selected'][$k])) $data['selected'][$k] = $log;
        if ($log['final_event']) $data['final'][$k] = true;
        if ($log['stage_number']==2 || $log['stage_number']==3)
            $data['history'][$k][$log['stage_number'].'|'.$log['cruent_status']] = $log;
    }
    mysqli_free_result($logs);

    $distributors = array();
    $data['amc'] = array();
    foreach ($data['customers'] as $rows) $distributors[] = $rows[0]['name'];
    $contracts = upQuery("SELECT distributor,sub_contract,receivable_amt FROM contract
        WHERE company='$company' AND distributor IN (".upList($distributors).") ORDER BY sno DESC");
    while ($contract = mysqli_fetch_assoc($contracts)) {
        if (!preg_match('/^[0-9[:space:]]*([A-Z]+)[0-9[:space:]]*$/i',$contract['sub_contract'],$m)) continue;
        $k = upKey($contract['distributor']).'|'.strtoupper($m[1]);
        if (!array_key_exists($k, $data['amc'])) $data['amc'][$k] = $contract['receivable_amt'];
    }
    mysqli_free_result($contracts);

    $data['sales'] = upGroup("SELECT ticket_id,amt,dis_amt,cgst_amt,sgst_amt,igst_amt,description,
        (service='Regulatory expenses') AS is_reg FROM sales_pre WHERE company_id=$cid AND ticket_id IN ($refs)",'ticket_id');
    $data['adjust'] = upGroup("SELECT sub_ticket,milestone_stage,settlement_amount,execution,to_settlement_sub_tkt_id
        FROM milestone_adjustment WHERE company_id=$cid AND admin_approval=1 AND sub_ticket IN ($refs)",'sub_ticket');
    $data['incoming'] = upGroup("SELECT to_settlement_sub_tkt_id,sub_ticket,settlement_amount FROM milestone_adjustment
        WHERE company_id=$cid AND admin_approval=1 AND execution=1 AND to_settlement_sub_tkt_id IN ($refs)",'to_settlement_sub_tkt_id');
    $settled = upQuery("SELECT sub_ticket,milestone_stage,SUM(settlement_amount) AS amount FROM milestone_adjustment
        WHERE company_id=$cid AND admin_approval=1 AND sub_ticket IN ($refs) GROUP BY sub_ticket,milestone_stage");
    while ($entry = mysqli_fetch_assoc($settled))
        $data['settled'][upKey($entry['sub_ticket'])][upKey($entry['milestone_stage'])] = $entry['amount'];
    mysqli_free_result($settled);
    foreach (array('bank_trans_with_ticket','bank_trans_with_ticket_split') as $table) {
        $rs = upQuery("SELECT ticket_id,credit,invoice_id,milestone_stage FROM $table WHERE company='$company' AND ticket_id IN ($refs)");
        while ($payment = mysqli_fetch_assoc($rs)) {
            $k = upKey($payment['ticket_id']);
            $stage = upKey($payment['milestone_stage']);
            $amount = strpos($payment['invoice_id'],'MMPL') !== false ? $payment['credit']/1.18 : $payment['credit'];
            if (!isset($data['bank'][$k])) $data['bank'][$k] = 0;
            $data['bank'][$k] += $amount;
            if (!isset($data['received'][$k][$stage])) $data['received'][$k][$stage] = 0;
            $data['received'][$k][$stage] += $amount;
            if ($table === 'bank_trans_with_ticket') $data['credits'][$k][] = $payment;
        }
        mysqli_free_result($rs);
    }
    $totals = array(
        'expense'=>"SELECT ticket_id,SUM(total) AS amount FROM emp_expenses WHERE company='$company' AND expenses_type!='Fixed Assets' AND b_id=0",
        'purchase'=>"SELECT ticket_id,SUM(amt) AS amount FROM purchase_pre WHERE company_id=$cid",
        'refund'=>"SELECT ticket_id,SUM(amt) AS amount FROM credit_not_pre1 WHERE company_id=$cid"
    );
    foreach ($totals as $bucket=>$sql) {
        $rs = upQuery($sql." AND ticket_id IN ($refs) GROUP BY ticket_id");
        while ($entry = mysqli_fetch_assoc($rs)) $data[$bucket][upKey($entry['ticket_id'])] = $entry['amount'];
        mysqli_free_result($rs);
    }
    return $data;
}
function isDue($stage, $row_stage_log, $dates)
{
    switch ($stage) {

        case 'ISR Forms':
            foreach ($row_stage_log as $log) {
                if (
                    $log['stage_number'] == 2 &&
                    in_array($log['cruent_status'], [
                        'CUSTOMER PENDING',
                        'CP (7 Days)',
                        'CP (15 Days)',
                        'CP (30 Days)',
                        'CP (60 Days)'
                    ])
                ) {
                    return true;
                }
            }
            return false;

        case 'RTA Confirmation':
            foreach ($row_stage_log as $log) {
                if (
                    $log['stage_number'] == 2 &&
                    $log['cruent_status'] == 'DONE'
                ) {
                    return true;
                }
            }
            return false;

        case 'SRN Filing':
            foreach ($row_stage_log as $log) {
                if (
                    $log['stage_number'] == 2 &&
                    $log['cruent_status'] == 'VR PENDING'
                ) {
                    return true;
                }
            }
            return false;

        case 'SRN Approved':
            foreach ($row_stage_log as $log) {
                if (
                    $log['stage_number'] == 3 &&
                    $log['cruent_status'] == 'DONE'
                ) {
                    return true;
                }
            }
            return false;

        case 'Within 30 Days':
            return date('Y-m-d') > $dates['30'];

        case 'Within 60 Days':
            return date('Y-m-d') > $dates['60'];

        case 'Within 90 Days':
            return date('Y-m-d') > $dates['90'];

        case 'Within 120 Days':
            return date('Y-m-d') > $dates['120'];

        case 'Within 150 Days':
            return date('Y-m-d') > $dates['150'];

        case 'Within 180 Days':
            return date('Y-m-d') > $dates['180'];

        default:
            return false;
    }
}



function policyJson($items) {
    $json = json_encode($items, JSON_UNESCAPED_UNICODE);
    if ($json === false) throw new Exception('Could not encode ticket details.');
    return $json;
}
function policyRow($r, &$d, &$users, &$creators, $run, $now) {
    $id = $r['tkt_id'];
    $ref = upLabel($r);
    $sid = $r['script_id'];
    $parent = strtoupper(trim($r['sub_ticket'])) === 'A' ? (int)$id : (int)trim($r['sub_ticket']);
    $customer = upFirst($d['customers'],$r['cust_id'],array('name'=>''));
    $name = $customer['name'];
    $stage = upFirst($d['stage'],$id);
    $last = upValue($d['latest'],$id,array());
    $case = upFirst($d['cases'],$sid,array('case_type_n'=>''));
    $priceRow = upFirst($d['prices'],$r['name_of_script'],array('last_pricee'=>null));
    $price = policyDecimal($priceRow['last_pricee'],'share_price',$id);
    $r['no_of_shares'] = policyDecimal($r['no_of_shares'],'shares_agreement',$id);
    $rta = isset($stage['no_of_shares_as_per_rta']) ? $stage['no_of_shares_as_per_rta'] : null;
    $rta = policyDecimal($rta,'shares_rta',$id);
    $valuation = (float)$r['no_of_shares'] * (float)$price;
    $suffix = strtoupper(preg_replace('/[0-9\s]+/', '', trim($ref)));
    $amcKey = upKey($name).'|'.$suffix;
    $amc = isset($d['amc'][$amcKey]) ? (float)$d['amc'][$amcKey] : 0;
    $reg = upRows($d['reg'],$sid);
    $regTotal = 0;
    foreach ($reg as $e) $regTotal += $e['expense_amount'];
    $bill = $gst = 0;
    $categories = array('Legal Heir'=>'legal_heir','Stamp Paper'=>'stamp_paper','Sucession'=>'succession','Gazette'=>'gazette');
    $due = $paid = array_fill_keys(array_values($categories),0);
    foreach (upRows($d['sales'],$ref) as $sale) {
        $bill += $sale['amt'] - $sale['dis_amt'];
        $gst += $sale['cgst_amt'] + $sale['sgst_amt'] + $sale['igst_amt'];
        if (!$sale['is_reg']) continue;
        foreach ($categories as $text=>$key) {
            if (stripos((string)$sale['description'],$text)!==false) {
                $due[$key] += $sale['amt'];
                break;
            }
        }
    }
    foreach (upRows($d['credits'],$ref) as $credit) {
        $type = $credit['milestone_stage'];
        if (isset($categories[$type])) $paid[$categories[$type]] += $credit['credit'];
    }
    // Preserve the report's original regulatory receivable formula.
    $regBalance = array_sum($due) - ($paid['legal_heir'] - $paid['stamp_paper'] - $paid['gazette'] - $paid['succession']);
    $received = upValue($d['bank'],$ref);
    $refund = upValue($d['refund'],$ref);
    $incoming = upRows($d['incoming'],$ref);
    $adjustments = upRows($d['adjust'],$ref);
    $from = $to = 0;
    foreach ($incoming as $a) $from += $a['settlement_amount'];
    foreach ($adjustments as $a) {
        if ($a['execution']==1 && trim($a['to_settlement_sub_tkt_id'])!=='') $to += $a['settlement_amount'];
    }
    $finalSettlement = upAmount($d['settled'],$ref,'Final Payment');
    $history = upValue($d['history'],$id,array());
    $dates = array();
    foreach (array(30,60,90,120,150,180) as $days) $dates[$days] = date('Y-m-d',strtotime($r['date'].' +'.$days.' days'));
    $ms = upRows($d['milestones'],$sid);
    $total = $settled = $msPaid = $msDue = $notDue = 0;
    foreach ($ms as $n=>$m) {
        $key = $m['milestone_stage'];
        $s = upAmount($d['settled'],$ref,$key);
        $p = upAmount($d['received'],$ref,$key);
        $total += $m['milestone_amount'];
        $settled += $s;
        $msPaid += $p;
        $remaining = $m['milestone_amount'] - $s;
        $ms[$n]['settled'] = $s;
        $ms[$n]['received'] = $p;
        if ($p < $remaining) {
            if (isDue($key,$history,$dates)) $msDue += $remaining;
            else $notDue += $remaining;
        }
    }
    $prev = strtotime($r['prev_follow_up_date']);
    $opened = strtotime($r['date']);
    $age = $opened ? date_diff(date_create($r['date']),date_create($now))->y : null;
    $days = $prev ? floor((strtotime(date('Y-m-d'))-$prev)/86400) : null;
    $bucket = $prev ? 'Older Than 60 Days' : null;
    foreach (array(15,30,45,60) as $limit) {
        if ($prev && $days <= $limit) { $bucket = 'Within '.$limit.' Days'; break; }
    }
    $out = array(
        'company_id'=>(int)$_SESSION['company_id'], 'tkt_id'=>$id, 'parent_ticket_no'=>$parent,
        'sub_ticket'=>$r['sub_ticket'], 'ticket_label'=>$ref, 'customer_id'=>$r['cust_id'], 'customer_name'=>$name,
        'script_id'=>$sid, 'script_name'=>$r['name_of_script'], 'shares_agreement'=>$r['no_of_shares'],
        'shares_rta'=>$rta, 'share_price'=>$price, 'valuation_agreement'=>round($valuation,2),
        'valuation_rta'=>(int)$price*(int)$rta, 'amc_percent'=>$valuation ? round($amc*100/$valuation,2) : null,
        'amc_value'=>$amc, 'amc_contract'=>$amc+$regTotal, 'bill_amount'=>round($bill,2), 'gst_amount'=>$gst,
        'received_amount'=>round($received,2), 'department'=>$r['department'], 'category'=>$r['category'],
        'service'=>$r['service'], 'subject'=>$r['subject'], 'ticket_status'=>$r['status'], 'priority'=>$r['level'],
        'last_stage7'=>isset($last['stage_number']) && $last['stage_number']==7 ? $last['cruent_status'] : '',
        'country'=>$r['country_name'], 'state'=>$r['state_name'], 'opened_at'=>$r['date'],
        'last_log_updated'=>isset($last['cruent_updated']) ? $last['cruent_updated'] : null,
        'creator_id'=>$r['add_by'], 'creator_name'=>upValue($creators,$r['add_by'],''),
        'assign_to'=>$r['assign_to'], 'assignee_name'=>upValue($users,$r['assign_to'],''),
        'prev_follow_up_date'=>$r['prev_follow_up_date'], 'next_follow_up_date'=>$r['next_follow_up_date'],
        'case_type'=>$case['case_type_n'], 'milestones_json'=>policyJson($ms),
        'settlements_json'=>policyJson($adjustments), 'incoming_json'=>policyJson($incoming),
        'regulatory_expenses_json'=>policyJson($reg), 'regulatory_expenses'=>$regTotal,
        'expenses'=>round(upValue($d['expense'],$ref)+upValue($d['purchase'],$ref),2),
        'regulatory_receivable'=>$regBalance, 'total_milestone'=>$total, 'total_settlement'=>$settled,
        'milestone_due'=>$msDue, 'milestone_not_due'=>$notDue, 'milestone_received'=>round($msPaid,2),
        'milestone_balance'=>max(0,round($msDue-$msPaid,2)), 'refund'=>round($refund,2),
        'settlement_from'=>$from, 'settlement_to'=>$to, 'final_settlement'=>$finalSettlement,
        'balance_receivable'=>round($amc-$received-$refund,2),
        'final_payment_due'=>upValue($d['final'],$id) ? round($amc-$received-$finalSettlement,2) : null,
        'payment_received_till_date'=>round($received+$from-$to,2),
        'opened_month'=>$opened ? date('M Y',$opened) : null, 'ticket_age_years'=>$age,
        'previous_follow_month'=>$prev ? date('M Y',$prev) : null, 'follow_bucket'=>$bucket,
        'is_active'=>1, 'sync_token'=>$run, 'synced_at'=>$now
    );
    foreach ($categories as $key) {
        $out[$key.'_due'] = $due[$key];
        $out[$key.'_received'] = $paid[$key];
    }
    for ($i=1; $i<=7; $i++) $out['stage'.$i] = isset($stage['stage'.$i]) ? $stage['stage'.$i] : null;
    return $out;
}
function policyWrite($batch, $decimalKeys) {
    global $conn;
    if (!$batch) return;
    $columns = array_keys($batch[0]);
    $updates = array();
    foreach (array_slice($columns,2) as $column) $updates[] = "`$column`=VALUES(`$column`)";
    $values = array();
    foreach ($batch as $record) {
        $parts = array();
        foreach ($columns as $key) {
            $v = $record[$key];
            if (isset($decimalKeys[$key])) {
                $v = policyDecimal($v,$key,$record['tkt_id']);
            }
            $parts[] = $v === null ? 'NULL' : "'".mysqli_real_escape_string($conn,(string)$v)."'";
        }
        $values[] = '('.implode(',', $parts).')';
    }
    upQuery("INSERT INTO policy_eligible_tickets (`".implode('`,`',$columns)."`) VALUES ".implode(',',$values).
        " ON DUPLICATE KEY UPDATE ".implode(',', $updates));
    if (mysqli_warning_count($conn)) {
        $warnings = mysqli_query($conn,'SHOW WARNINGS');
        if (!$warnings) throw new Exception('Could not read insert warnings.');
        while ($warning = mysqli_fetch_assoc($warnings)) {
            // VALUES() deprecation only. Never ignore truncation or data loss.
            if ((int)$warning['Code']===1287 && stripos($warning['Message'],'VALUES')!==false) continue;
            $reason = $warning['Message'];
            if (preg_match('/at row ([0-9]+)/i',$reason,$m) && isset($batch[$m[1]-1]))
                $reason = 'Ticket '.$batch[$m[1]-1]['tkt_id'].' - '.$reason;
            throw new Exception($reason,(int)$warning['Code']);
        }
        mysqli_free_result($warnings);
    }
}
function policySync($cid) {
    global $conn,$policyContext,$policyStep;
    $policyContext = 'Company '.$cid.' / lock';
    $lock = 'policy_eligible_tickets_'.$cid;
    $locked = mysqli_fetch_row(upQuery("SELECT GET_LOCK('$lock',0)"));
    if ((int)$locked[0] !== 1) return 'Another sync is running. Please check again later.';
    try {
        $policyContext = 'Check reporting table';
        $table = mysqli_fetch_assoc(upQuery("SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='policy_eligible_tickets'"));
        if (!$table) {
            upQuery("CREATE TABLE IF NOT EXISTS policy_eligible_tickets (
  `company_id` INT UNSIGNED NOT NULL,
  `tkt_id` BIGINT UNSIGNED NOT NULL,
  `parent_ticket_no` INT UNSIGNED NOT NULL,
  `sub_ticket` TEXT,
  `ticket_label` VARCHAR(100),
  `customer_id` TEXT,
  `customer_name` TEXT,
  `script_id` TEXT,
  `script_name` TEXT,
  `shares_agreement` DECIMAL(28,8),
  `shares_rta` DECIMAL(28,8),
  `share_price` DECIMAL(28,8),
  `valuation_agreement` DECIMAL(28,8),
  `valuation_rta` DECIMAL(28,8),
  `amc_percent` DECIMAL(28,8),
  `amc_value` DECIMAL(28,8),
  `amc_contract` DECIMAL(28,8),
  `bill_amount` DECIMAL(28,8),
  `gst_amount` DECIMAL(28,8),
  `received_amount` DECIMAL(28,8),
  `department` TEXT,
  `category` TEXT,
  `service` TEXT,
  `subject` TEXT,
  `ticket_status` TEXT,
  `priority` TEXT,
  `last_stage7` TEXT,
  `country` TEXT,
  `state` TEXT,
  `opened_at` TEXT,
  `last_log_updated` TEXT,
  `creator_id` TEXT,
  `creator_name` TEXT,
  `assign_to` TEXT,
  `assignee_name` TEXT,
  `prev_follow_up_date` TEXT,
  `next_follow_up_date` TEXT,
  `case_type` TEXT,
  `milestones_json` LONGTEXT,
  `settlements_json` LONGTEXT,
  `incoming_json` LONGTEXT,
  `regulatory_expenses_json` LONGTEXT,
  `regulatory_expenses` DECIMAL(28,8),
  `expenses` DECIMAL(28,8),
  `regulatory_receivable` DECIMAL(28,8),
  `total_milestone` DECIMAL(28,8),
  `total_settlement` DECIMAL(28,8),
  `milestone_due` DECIMAL(28,8),
  `milestone_not_due` DECIMAL(28,8),
  `milestone_received` DECIMAL(28,8),
  `milestone_balance` DECIMAL(28,8),
  `refund` DECIMAL(28,8),
  `settlement_from` DECIMAL(28,8),
  `settlement_to` DECIMAL(28,8),
  `final_settlement` DECIMAL(28,8),
  `balance_receivable` DECIMAL(28,8),
  `final_payment_due` DECIMAL(28,8),
  `payment_received_till_date` DECIMAL(28,8),
  `opened_month` TEXT,
  `ticket_age_years` INT,
  `previous_follow_month` TEXT,
  `follow_bucket` TEXT,
  `is_active` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `sync_token` CHAR(36) NOT NULL,
  `synced_at` DATETIME NOT NULL,
  `legal_heir_due` DECIMAL(28,8),
  `legal_heir_received` DECIMAL(28,8),
  `stamp_paper_due` DECIMAL(28,8),
  `stamp_paper_received` DECIMAL(28,8),
  `succession_due` DECIMAL(28,8),
  `succession_received` DECIMAL(28,8),
  `gazette_due` DECIMAL(28,8),
  `gazette_received` DECIMAL(28,8),
  `stage1` TEXT,
  `stage2` TEXT,
  `stage3` TEXT,
  `stage4` TEXT,
  `stage5` TEXT,
  `stage6` TEXT,
  `stage7` TEXT,
  PRIMARY KEY (company_id,tkt_id),
  KEY active_tickets (company_id,is_active,tkt_id),
  KEY by_parent (company_id,parent_ticket_no),
  KEY sync_check (company_id,sync_token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        } elseif (strtoupper($table['ENGINE']) !== 'INNODB') {
            throw new Exception('The snapshot table must use InnoDB.');
        }
        upQuery("SET TRANSACTION ISOLATION LEVEL REPEATABLE READ");
        upQuery("START TRANSACTION WITH CONSISTENT SNAPSHOT");
        $runRow = mysqli_fetch_row(upQuery("SELECT UUID(),NOW()"));
        $run = $runRow[0];
        $now = $runRow[1];
        $policyContext = "Load eligible tickets";
        $aaa = "WHERE company_id=$cid";
        $aaa .= " AND (CASE
    WHEN UPPER(TRIM(support_tktdetails.sub_ticket)) = 'A'
        THEN support_tktdetails.tkt_id
    ELSE CAST(SUBSTRING_INDEX(TRIM(support_tktdetails.sub_ticket), ' ', 1) AS UNSIGNED)
END) BETWEEN 1 AND 11999
AND UPPER(TRIM(COALESCE(support_tktdetails.assign_to,''))) NOT IN
    ('MUDSEX010','MUDSEX021','SHREYA DIXIT')
AND NOT EXISTS (
    SELECT 1 FROM user ru
    WHERE ru.company_id = support_tktdetails.company_id
      AND ru.userid = TRIM(support_tktdetails.assign_to)
      AND (UPPER(TRIM(ru.name)) = 'SHREYA DIXIT'
           OR UPPER(TRIM(ru.display_username)) = 'SHREYA DIXIT')
)
AND NOT EXISTS (
    SELECT 1 FROM stage_master_status rs
    WHERE rs.company_id = support_tktdetails.company_id
      AND rs.cust_id = support_tktdetails.tkt_id
      AND (UPPER(TRIM(rs.stage1)) IN ('ORIGINAL TICKET','ORIGNAL TICKET')
           OR UPPER(TRIM(rs.stage7)) IN ('REFUND','FULL PAYMENT RECEIVED','NIL HOLDING','CLOSED'))
) ";

        $rs = upQuery("SELECT tkt_id FROM support_tktdetails $aaa ORDER BY tkt_id");
        $ids = array();
        while ($item = mysqli_fetch_row($rs)) $ids[] = $item[0];
        mysqli_free_result($rs);
        $users = $creators = array();
        $rs = upQuery("SELECT sno,userid,display_username,name FROM user WHERE company_id=$cid");
        while ($u = mysqli_fetch_assoc($rs)) {
            $name = $u['display_username'] != '' ? $u['display_username'] : $u['name'];
            $users[upKey($u['userid'])] = $creators[upKey($u['sno'])] = $name;
        }
        mysqli_free_result($rs);
        $decimalKeys = array_fill_keys(explode(' ','shares_agreement shares_rta share_price valuation_agreement valuation_rta amc_percent amc_value amc_contract bill_amount gst_amount received_amount regulatory_expenses expenses regulatory_receivable total_milestone total_settlement milestone_due milestone_not_due milestone_received milestone_balance refund settlement_from settlement_to final_settlement balance_receivable final_payment_due payment_received_till_date legal_heir_due legal_heir_received stamp_paper_due stamp_paper_received succession_due succession_received gazette_due gazette_received'), true);
        $chunks = array_chunk($ids,50);
        foreach ($chunks as $index=>$chunk) {
            $batchLabel = 'Batch '.($index+1).'/'.php8_count($chunks).' (IDs '.$chunk[0].' to '.end($chunk).')';
            $policyContext = $batchLabel;
            $rs = upQuery("SELECT tkt_id,sub_ticket,cust_id,script_id,name_of_script,no_of_shares,
                department,category,service,subject,status,level,country_name,state_name,date,
                add_by,assign_to,prev_follow_up_date,next_follow_up_date
                FROM support_tktdetails WHERE company_id=$cid AND tkt_id IN (".upList($chunk).")");
            $rows = array();
            while ($row = mysqli_fetch_assoc($rs)) $rows[] = $row;
            mysqli_free_result($rs);
            if (php8_count($rows) !== php8_count($chunk)) throw new Exception('Ticket batch changed during refresh.');
            $data = upPreload($rows);
            $batch = array();
            $policyStep = 'Calculate ticket';
            foreach ($rows as $row) {
                $policyContext = $batchLabel.' / ticket '.$row['tkt_id'];
                $batch[] = policyRow($row,$data,$users,$creators,$run,$now);
            }
            $policyContext = $batchLabel;
            $policyStep = 'Prepare insert';
            policyWrite($batch,$decimalKeys);
            unset($data,$batch);
        }
        $policyContext = "Verify and finalize";
        $check = mysqli_fetch_row(upQuery("SELECT COUNT(*) FROM policy_eligible_tickets WHERE company_id=$cid AND sync_token='$run'"));
        if ((int)$check[0] !== php8_count($ids)) throw new Exception('Snapshot count mismatch.');
        upQuery("UPDATE policy_eligible_tickets SET is_active=0 WHERE company_id=$cid AND is_active=1 AND sync_token<>'$run'");
        $inactive = mysqli_affected_rows($conn);
        upQuery('COMMIT');
        $message = php8_count($ids).' eligible tickets saved. '.$inactive.' older records marked inactive.';
    } catch (Exception $ex) {
        $message = policyFailure($ex);
        if (!@mysqli_rollback($conn)) $message .= ' Check transaction status in MySQL.';
    }
    @mysqli_query($conn,"SELECT RELEASE_LOCK('$lock')");
    return $message;
}

$cid = (int)$_SESSION['company_id'];
if (empty($_SESSION['policy_sync_csrf'])) {
    $strong = false;
    $bytes = openssl_random_pseudo_bytes(32,$strong);
    if (!$bytes || !$strong) exit('Unable to initialize secure token.');
    $_SESSION['policy_sync_csrf'] = bin2hex($bytes);
}
$token = $_SESSION['policy_sync_csrf'];
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['token'],$_POST['company_id']) || $_POST['token'] !== $token || (int)$_POST['company_id'] !== $cid) exit('Please reload this page.');
    session_write_close();
    @set_time_limit(0);
    ignore_user_abort(true);
    if (!mysqli_set_charset($conn,'utf8mb4')) exit('UTF-8 connection required.');
    mysqli_report(MYSQLI_REPORT_OFF);
    try {
        $message = policySync($cid);
    } catch (Exception $ex) {
        $message = policyFailure($ex);
    }
}
?>
<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Policy update | Save eligible tickets</title>
<style>body{font:16px/1.55 Arial,sans-serif;background:#f0f4f7;color:#203449;margin:7vh auto;padding:18px;max-width:680px}main{padding:32px;background:white;border-top:4px solid #187597;border-radius:7px}h1{font-size:25px}small{color:#136480}button{background:#126486;color:white;padding:13px 20px;border:none;border-radius:5px;font-size:16px;cursor:pointer}button:disabled{opacity:.65}output{display:block;margin:18px 0;font-weight:bold}</style>
<main><small>POLICY UPDATE &nbsp; / &nbsp; COMPANY <?php echo $cid; ?></small>
<h1>Save eligible tickets</h1>
<p><?php echo htmlspecialchars($_SESSION['company'],ENT_QUOTES,'UTF-8'); ?></p>
<p>Refresh all eligible tickets with parent numbers from 1 to 11,999 across every page. Existing rows are updated. Tickets that no longer qualify are marked inactive.</p>
<p>This only updates the reporting table. Ticket stages and emails are unaffected.</p>
<output><?php echo htmlspecialchars($message,ENT_QUOTES | ENT_SUBSTITUTE,'UTF-8'); ?></output>
<form method="post" onsubmit="this.querySelector('button').disabled=true;this.querySelector('button').textContent='Saving tickets…';">
<input type="hidden" name="token" value="<?php echo $token; ?>"><input type="hidden" name="company_id" value="<?php echo $cid; ?>">
<button type="submit">Save / refresh all tickets</button></form></main></html>
