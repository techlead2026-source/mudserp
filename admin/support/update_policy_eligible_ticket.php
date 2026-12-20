<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
$upCsv = isset($_GET['download']) && $_GET['download']==='csv';
if ($upCsv) { ob_start(); ini_set('display_errors','0'); }
include_once('chklogin.php');

  if ($val==1 && !empty($_SESSION['company_id']))
    {
		
				
// Request-local lookups. Only the displayed page's ticket keys are loaded.
function upKey($v) { return strtolower(rtrim((string)$v)); }
function upLabel($r) {
    if (!$r['sub_ticket']) return $r['tkt_id'];
    return $r['sub_ticket'] === ' A' ? $r['tkt_id'].$r['sub_ticket'] : $r['sub_ticket'];
}
function upQuery($sql) {
    global $conn;
    $res = mysqli_query($conn, $sql);
    if (!$res) {
        if (!empty($GLOBALS['upCsv'])) throw new Exception(mysqli_error($conn));
        error_log('Policy ticket report: '.mysqli_error($conn));
        die('Could not load the ticket report. Check the server log.');
    }
    return $res;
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
    $filter = !empty($_GET['stage7']) ? mysqli_real_escape_string($conn,$_GET['stage7']) : '';
    $match = $filter === '' ? '1' : "(stage_number=7 AND cruent_status='$filter')";
    $logs = upQuery("SELECT id,ticket_id,cruent_updated,stage_number,cruent_status,$match AS selected_event,
        (stage_number=7 AND cruent_status IN ('LOC RECEIVED','CREDITED')) AS final_event
        FROM stage_status_log WHERE ticket_id IN ($ids)");
    while ($log = mysqli_fetch_assoc($logs)) {
        $k = upKey($log['ticket_id']);
        if (!isset($data['latest'][$k]) || $log['id'] > $data['latest'][$k]['id']) $data['latest'][$k] = $log;
        if ($log['selected_event'] && (!isset($data['selected'][$k]) || $log['id'] > $data['selected'][$k]['id'])) $data['selected'][$k] = $log;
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
    // Reuse the loaded adjustments for stage totals.
    foreach ($data['adjust'] as $k=>$group) {
        foreach ($group as $entry) {
            $stage = upKey($entry['milestone_stage']);
            if (!isset($data['settled'][$k][$stage])) $data['settled'][$k][$stage] = 0;
            $data['settled'][$k][$stage] += (float)$entry['settlement_amount'];
        }
    }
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
$upCid = (int)$_SESSION['company_id'];

function upOption($value,$label,$key) {
    $selected = isset($_GET[$key]) && (string)$_GET[$key] === (string)$value ? ' selected' : '';
    return '<option value="'.htmlspecialchars($value,ENT_QUOTES,'UTF-8').'"'.$selected.'>'.htmlspecialchars($label,ENT_QUOTES,'UTF-8').'</option>';
}
function upH($v) { return htmlspecialchars((string)$v,ENT_QUOTES | ENT_SUBSTITUTE,'UTF-8'); }
function upParam($key,$default='') {
    return isset($_GET[$key]) && is_string($_GET[$key]) ? $_GET[$key] : $default;
}
function upBatch($upPageIds) {
    global $conn;
    if (!$upPageIds) return array();
  $qrytrans = "SELECT tkt_id,sub_ticket,script_id,cust_id,date,prev_follow_up_date,next_follow_up_date,department,category,service,subject,status,country_name,state_name,level,name_of_script,no_of_shares,add_by,assign_to FROM support_tktdetails WHERE company_id=".(int)$_SESSION['company_id'].
      " AND tkt_id IN (".upList($upPageIds).") ORDER BY tkt_id DESC";	

// echo $qrytrans;
$rstrans = upQuery($qrytrans);
$upPage = array();
while ($item = mysqli_fetch_assoc($rstrans)) $upPage[] = $item;
mysqli_free_result($rstrans);
    return $upPage;
}
function upReportRow($row,&$up) {
    global $upCreators,$upUsers;
	$timeline = date('M Y', strtotime($row['date']));
	$prev_follow_up_date_timeline = date('M Y', strtotime($row['prev_follow_up_date']));
	
	

$follow_date = strtotime($row['prev_follow_up_date']);
$today = strtotime(date('Y-m-d'));

$diff_days = floor(($today - $follow_date) / (60 * 60 * 24));

if($diff_days <= 15){
    $days_count =  "Within 15 Days";
}
elseif($diff_days <= 30){
   $days_count = "Within 30 Days";
}
elseif($diff_days <= 45){
   $days_count = "Within 45 Days";
}
elseif($diff_days <= 60){
   $days_count = "Within 60 Days";
}
else{
    $days_count = "Older Than 60 Days";
}


	
	$created_date = new DateTime($row['date']);
$current_date = new DateTime();

$diff = $created_date->diff($current_date);

$ticket_created_date =  $diff->y . " Years";
	
    $ticket_id = $row['tkt_id'];
    $row_log = upValue($up['latest'],$ticket_id,array('cruent_updated'=>''));
    $log_datetime = $row_log['cruent_updated'];
    $row_casetype = upFirst($up['cases'],$row['script_id'],array('case_type_n'=>''));
    $case_type = $row_casetype['case_type_n'];
    $row_master_status = upFirst($up['stage'],$ticket_id,array_fill_keys(array('stage1','stage2','stage3','stage4','stage5','stage6','stage7','no_of_shares_as_per_rta'),''));
    $milestones123 = array();
    foreach (upRows($up['milestones'],$row['script_id']) as $milestone_data) {

    $milestones123[] = [
        'milestone_date1' => $milestone_data['milestone_date'],
        'milestone_stage1' => $milestone_data['milestone_stage'],
        'milestone_amount1' => $milestone_data['milestone_amount'],
    ];
}

// Reset the milestones array for each agreement_id
$reg_exp = [];
$total_regexp = 0;
foreach (upRows($up['reg'],$row['script_id']) as $reg_expenses) {
	$total_regexp += $reg_expenses['expense_amount'];
    $reg_exp[] = [
        'document_type1' => $reg_expenses['document_type'],
        'prepared_by1' => $reg_expenses['prepared_by'],
        'expense_amount' => $reg_expenses['expense_amount']
    ];
}
	
	//endcasetype
	
	$ticket_id = $row['tkt_id'];


  $row_name = upFirst($up['customers'],$row['cust_id'],array('name'=>'','userid'=>''));

 $tkt_id1 = $row['tkt_id'];

  $customer_name = $row_name['name'];
  $contact_person = $row_name['userid'];

  $department = $row['department'];
  $category = $row['category'];
  $service = $row['service'];
  $subject = $row['subject'];
  $status = $row['status'];
  $country_name = $row['country_name'];
  $state_name = $row['state_name'];
  $next_follow_up_date = $row['next_follow_up_date'];
  
  $level = $row['level'];
  $date = date('d-m-Y h:i:sa',strtotime($row['date']));
 
    $tkt_id = upLabel($row);
    $settlement_amount_tkt = upAmount($up['settled'],$tkt_id,'Final Payment');
    $settlement_data = array();
    foreach (upRows($up['adjust'],$tkt_id) as $row2) {

	$settlement_data[] = $row2['milestone_stage']." | ".$row2['settlement_amount'] ;
};

$invoice_blance = 0;
 $total_gst = 0;
    foreach (upRows($up['sales'],$tkt_id) as $rowpro11)


{
	
       // $invoice_blance += ($rowpro11['amt']+$rowpro11['cgst_amt']+$rowpro11['sgst_amt']+$rowpro11['igst_amt'])-$rowpro11['dis_amt'];
       $invoice_blance += ($rowpro11['amt']-$rowpro11['dis_amt']);
	   $total_gst += ($rowpro11['cgst_amt']+$rowpro11['sgst_amt']+$rowpro11['igst_amt']);
} 


  

    $bank_trans_blance = upValue($up['bank'],$tkt_id);
    $row_stage = upValue($up['selected'],$ticket_id,array('stage_number'=>'','cruent_status'=>''));
    $row_stage_log = upValue($up['history'],$ticket_id,array());
    $suffix = strtoupper(preg_replace('/[0-9\s]+/', '', trim($tkt_id)));
    $amcKey = upKey($customer_name).'|'.$suffix;
    $amc_value = isset($up['amc'][$amcKey]) ? (float)$up['amc'][$amcKey] : 0;
        $row11 = upFirst($up['prices'],$row['name_of_script'],array('last_pricee'=>null));


		$valuation_result = (float)$row['no_of_shares'] * (float)$row11['last_pricee'];
		
		
		
        $row111 = $row_master_status;


		$valuation_result_rta = (int)$row11['last_pricee'] * (int)$row111['no_of_shares_as_per_rta'];
		$amc_per = $valuation_result != 0 ? $amc_value*100/$valuation_result : 0;
				$milestone_amt_due = 0;
				$milestone_not_due = 0;
				$total_milestone = 0;
				$milestone_received = 0;
				$milestone_not_received = 0;
				$original_date = $row['date']; // e.g. "2025-08-13"
				$after_30days = date('Y-m-d', strtotime($original_date . ' +30 days'));
				$after_60days = date('Y-m-d', strtotime($original_date . ' +60 days'));
				$after_90days = date('Y-m-d', strtotime($original_date . ' +90 days'));
				$after_120days = date('Y-m-d', strtotime($original_date . ' +120 days'));
				$after_150days = date('Y-m-d', strtotime($original_date . ' +150 days'));
				$after_180days = date('Y-m-d', strtotime($original_date . ' +180 days'));
				
				$isr_due = $rta_due = $srn_filing_due = $srn_approved_due = $after_30days_due = $after_60days_due = $after_90days_due = $after_120days_due = $after_150days_due = $after_180days_due = 0;
				
				$isr_received = $rta_received = $srn_filing_received = $srn_approved_received = $after_30days_received = $after_60days_received = $after_90days_received = $after_120days_received = $after_150days_received = $after_180days_received = $total_settlement = 0;
				
				$dates = [
					'30' => $after_30days,
					'60' => $after_60days,
					'90' => $after_90days,
					'120' => $after_120days,
					'150' => $after_150days,
					'180' => $after_180days
				];

				foreach ($milestones123 as $milestone) {



					$stage = $milestone['milestone_stage1'];
					$amount = $milestone['milestone_amount1'];

					$total_milestone += $amount;

					// Settlement
                    $settlement = upAmount($up['settled'],$tkt_id,$stage);
					$total_settlement += $settlement;
					$amount -= $settlement;

					// Received
                    $received = upAmount($up['received'],$tkt_id,$stage);
					$milestone_received += $received;

					// Stage log (only if needed)

					// Due / Not Due
					if ($received < $amount) {
						if (isDue($stage, $row_stage_log, $dates)) {
							$milestone_amt_due += $amount;
						} else {
							$milestone_not_due += $amount;
						}
					}
    }
            $totalExpense = upValue($up['expense'],$tkt_id) + upValue($up['purchase'],$tkt_id);
		$legal_heir_amt_due = $stamp_paper_amt_due = $gazette_amt_due = $sucession_amt_due = $total_regexp_due = 0;
		$legal_heir_amt_rec = $stamp_paper_amt_rec = $gazette_amt_rec = $sucession_amt_rec = 0;
		
        foreach (upRows($up['sales'],$tkt_id) as $row_reg_exp) {
            if (!$row_reg_exp['is_reg']) continue;


			if (!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Legal Heir') !== false) {
				$legal_heir_amt_due += $row_reg_exp['amt'];
			}elseif(!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Stamp Paper') !== false){
				$stamp_paper_amt_due += $row_reg_exp['amt'];
			}elseif(!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Sucession') !== false){
				$sucession_amt_due += $row_reg_exp['amt'];
			}elseif(!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Gazette') !== false){
				$gazette_amt_due += $row_reg_exp['amt'];
			}
		}
		$total_regexp_due = $legal_heir_amt_due + $stamp_paper_amt_due + $gazette_amt_due + $sucession_amt_due;
		
		// $tkt_id = $tkt_id;
		$company = $_SESSION['company'];
 
        if ($tkt_id != '') {
            foreach (upRows($up['credits'],$tkt_id) as $row_expense_credit) {

				if($row_expense_credit['milestone_stage'] == 'Legal Heir'){
					$legal_heir_amt_rec += $row_expense_credit['credit'];
				}elseif($row_expense_credit['milestone_stage'] == 'Stamp Paper'){
					$stamp_paper_amt_rec += $row_expense_credit['credit'];
				}elseif($row_expense_credit['milestone_stage'] == 'Sucession'){
					$sucession_amt_rec += $row_expense_credit['credit'];
				}elseif($row_expense_credit['milestone_stage'] == 'Gazette'){
					$gazette_amt_rec += $row_expense_credit['credit'];
				}
					
			}
		}
	$total_regexp_due = $total_regexp_due - ($legal_heir_amt_rec - $stamp_paper_amt_rec - $gazette_amt_rec - $sucession_amt_rec); 
        $refund = upValue($up['refund'],$tkt_id);
    $transfers=array();
            $set_amt_script = 0;
            foreach (upRows($up['incoming'],$tkt_id) as $row_ms1) {

				$set_amt_script += $row_ms1['settlement_amount'];
				$transfers[]='From '.$row_ms1['sub_ticket'].': '.$row_ms1['settlement_amount'];
			}
			
            $to_set_amt_script = 0;
            foreach (upRows($up['adjust'],$tkt_id) as $row_ms2) {
                if ($row_ms2['execution'] != '1' || trim($row_ms2['to_settlement_sub_tkt_id']) === '') continue;

				$to_set_amt_script += $row_ms2['settlement_amount'];
				$transfers[]='To '.$row_ms2['to_settlement_sub_tkt_id'].': '.$row_ms2['settlement_amount'];
			}

    $md=$ms=$ma=$re=array();
    foreach ($milestones123 as $m) {
        $md[]=$m['milestone_date1']; $ms[]=$m['milestone_stage1']; $ma[]=$m['milestone_amount1'];
    }
    foreach ($reg_exp as $e) $re[]=implode(' | ', $e);
    $final=upValue($up['final'],$ticket_id) ? round($amc_value-$bank_trans_blance-$settlement_amount_tkt,2) : '';
    return array(
        $tkt_id,$customer_name,$row['name_of_script'],$row['no_of_shares'],$row111['no_of_shares_as_per_rta'],
        $row11['last_pricee'],number_format($valuation_result,2,'.',''),$valuation_result_rta,number_format($amc_per,2,'.',''),
        $amc_value+$total_regexp,round($invoice_blance,2),round($bank_trans_blance,2),
        $department,$category,$service,$subject,$status,$level,$row_stage['stage_number']=='7'?$row_stage['cruent_status']:'',
        $country_name,$state_name,$date,$log_datetime,upValue($upCreators,$row['add_by'],''),
        upValue($upUsers,$row['assign_to'],'').'('.$row['assign_to'].')',$row['prev_follow_up_date'],$row['next_follow_up_date'],$case_type,
        $md,$ms,$ma,$settlement_data,$re,round($totalExpense,2),
        $legal_heir_amt_due,$legal_heir_amt_rec,$stamp_paper_amt_due,$stamp_paper_amt_rec,$gazette_amt_due,$gazette_amt_rec,
        $sucession_amt_due,$sucession_amt_rec,$total_regexp_due,$total_milestone,$total_settlement,$milestone_amt_due,
        $milestone_not_due,round($milestone_received,2),max(0,round($milestone_amt_due-$milestone_received,2)),round($refund,2),
        $transfers,round($amc_value-$bank_trans_blance-$refund,2),$final,round($bank_trans_blance+$set_amt_script-$to_set_amt_script,2),
        $row_master_status['stage1'],$row_master_status['stage2'],$row_master_status['stage3'],$row_master_status['stage4'],
        $row_master_status['stage5'],$row_master_status['stage6'],$row_master_status['stage7'],$timeline,$ticket_created_date,
        $prev_follow_up_date_timeline,$days_count
    );
}
function upCsvLine($handle,$fields) {
    $out=array();
    foreach ($fields as $field) {
        $v=is_array($field) ? implode(' ; ',$field) : (string)$field;
        $v=str_replace(array("\r\n","\r","\n","\0"),array(' ',' ',' ',''),$v);
        if (!is_numeric($v) && preg_match('/^[\x00-\x20]*[=+@-]/',$v)) $v="'".$v;
        $out[]='"'.str_replace('"','""',$v).'"';
    }
    $line=implode(',',$out)."\r\n";
    if (fwrite($handle,$line)!==strlen($line)) throw new Exception('Could not write CSV.');
}
if(isset($_GET['tkt_id'])){
    $tkt_id = $_GET['tkt_id'];
} else {
    $tkt_id='';
}

if(isset($_GET['userid'])){
    $userid = $_GET['userid'];
} else {
    $userid='';
}

if(isset($_GET['service'])){
    $service = $_GET['service'];
} else {
    $service='';
}

if(isset($_GET['s_date'])){
    $s_date = date('Y-m-d',strtotime($_GET['s_date']));
} else {
    $s_date='';
}

if(isset($_GET['e_date'])){
    $e_date = date('Y-m-d',strtotime($_GET['e_date']));
} else {
    $dateto=date('Y-m-d');
    $e_date = date('Y-m-d');
}


if(isset($_GET['l_date'])){
    $l_date = date('Y-m-d',strtotime($_GET['l_date']));
} else {
    $l_date='';
}

if(isset($_GET['le_date'])){
    $le_date = date('Y-m-d',strtotime($_GET['le_date']));
} else {
    $le_date = date('Y-m-d');
}
    
function upFilter($key) {
    global $conn;
    return isset($_GET[$key]) && is_string($_GET[$key]) ? mysqli_real_escape_string($conn,$_GET[$key]) : '';
}
$aaa = "WHERE company_id=$upCid";
$keyword = upFilter('keyword');
if (isset($_GET['search'])) {
    if ($s_date && $s_date!='1970-01-01') {
        if (!$e_date || $e_date=='1970-01-01') $e_date=date('Y-m-d');
        $aaa.=" AND date >= '$s_date' AND date < DATE_ADD('$e_date',INTERVAL 1 DAY)";
    }
    if ($l_date && $l_date!='1970-01-01') {
        if (!$le_date || $le_date=='1970-01-01') $le_date=date('Y-m-d');
        $aaa.=" AND tkt_id IN (SELECT ticket_id FROM stage_status_log
            WHERE cruent_updated >= '$l_date' AND cruent_updated < DATE_ADD('$le_date',INTERVAL 1 DAY))";
    }
    if (upFilter('status')!=='') $aaa.=" AND status='".upFilter('status')."'";
    if (!empty($_GET['stage7'])) {
        $status=upFilter('stage7');
        $aaa.=" AND tkt_id IN (SELECT ticket_id FROM stage_status_log WHERE stage_number='7' AND cruent_status='$status')";
    } elseif (!empty($_GET['level'])) $aaa.=" AND level='".upFilter('level')."'";
    if ($keyword!=='') $aaa.=" AND (tkt_id LIKE '%$keyword%' OR sub_ticket LIKE '%$keyword%' OR service LIKE '%$keyword%' OR subject LIKE '%$keyword%')";
    foreach (array('service'=>'service','userid'=>'cust_id','assign_to'=>'assign_to','add_by'=>'add_by') as $param=>$column) {
        $value=upFilter($param);
        if ($value==='') continue;
        if ($param==='add_by' && $value==='blank') { $aaa.=" AND (add_by IS NULL OR add_by='' OR add_by='0')"; continue; }
        if ($param==='assign_to' && $value==='Not Assigned') { $aaa.=" AND (assign_to IS NULL OR assign_to='' OR assign_to='Not Assigned')"; continue; }
        $aaa.=" AND $column LIKE '%$value%'";
    }
} elseif (isset($_GET['c_search'])) {
    $aaa.=" AND (tkt_id LIKE '%$keyword%' OR service LIKE '%$keyword%' OR subject LIKE '%$keyword%' OR name LIKE '%$keyword%')";
}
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
 //print_r($ids_str);
$upCreators = $upUsers = array();
      $assign_to_cust="";
	  $added_by = "";
      $assgn="select sno,name,userid,display_username from user where company_id=$upCid order by name";
      $assgn1=upQuery($assgn);
      while($assgn2 = mysqli_fetch_assoc($assgn1))
      {
          $display = $assgn2['display_username'] != '' ? $assgn2['display_username'] : $assgn2['name'];
          $upUsers[upKey($assgn2['userid'])] = $display;
          $upCreators[upKey($assgn2['sno'])] = $display;
          $assign_to_cust.=upOption($assgn2['userid'],$display.'('.$assgn2['userid'].')','assign_to');
		  
          $added_by.=upOption($assgn2['sno'],$assgn2['display_username'].'('.$assgn2['userid'].')','add_by');
      }

$upIdSql="SELECT tkt_id FROM support_tktdetails $aaa ORDER BY tkt_id DESC";
// Only store the live listing's matching IDs, never IDs or SQL supplied by the browser.
function upStoreQuery($sql) {
    global $conn;
    $res=mysqli_query($conn,$sql);
    if ($res===false) {
        error_log('Policy filtered save: '.mysqli_error($conn));
        throw new Exception('Database error #'.mysqli_errno($conn).'. Check the PHP error log.');
    }
    return $res;
}
function upSaveFiltered($matches,$cid) {
    global $conn;
    $count=mysqli_num_rows($matches);
    if (!$count) return 'No matching tickets. Nothing saved.';
    $engineResult=upStoreQuery("SELECT ENGINE FROM information_schema.TABLES
        WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='policy_filtered_tickets'");
    $engine=mysqli_fetch_row($engineResult);
    if (!$engine) throw new Exception('Import policy_filtered_tickets.sql first.');
    if (strtoupper($engine[0])!=='INNODB') throw new Exception('The reporting table must use InnoDB.');
    $phone='NULL';
    $fields=upStoreQuery("SHOW COLUMNS FROM customer");
    while ($field=mysqli_fetch_assoc($fields)) {
        if ($field['Field']==='contact_clean') $phone='c.contact_clean';
    }
    mysqli_free_result($fields);
    $columns=array('company_id','tkt_id','parent_ticket_no','sub_ticket','customer_id','customer_name',
        'customer_email','customer_phone','script_name','service','assign_to','ticket_status',
        'stage1','stage2','stage3','stage4','stage5','stage6','stage7','saved_at');
    $changes=array();
    foreach (array_slice($columns,2) as $key) $changes[]="`$key`=VALUES(`$key`)";
    $insert="INSERT INTO policy_filtered_tickets (`".implode('`,`',$columns)."`) VALUES ";
    $suffix=" ON DUPLICATE KEY UPDATE ".implode(',',$changes);
    mysqli_data_seek($matches,0);
    $saved=0;
    $timeResult=upStoreQuery("SELECT NOW()");
    $stamp=mysqli_fetch_row($timeResult);
    upStoreQuery("START TRANSACTION");
    try {
        while ($saved<$count) {
            $ids=array();
            while (php8_count($ids)<200 && ($id=mysqli_fetch_row($matches))) $ids[]=$id[0];
            if (!$ids) throw new Exception('Unable to read the next batch.');
            $list=upList($ids);
            $rs=upStoreQuery("SELECT t.tkt_id,t.sub_ticket,t.cust_id,t.name_of_script,t.service,t.assign_to,t.status,
                c.sno AS customer_id,c.name AS customer_name,$phone AS customer_phone,
                st.stage1,st.stage2,st.stage3,st.stage4,st.stage5,st.stage6,st.stage7
                FROM support_tktdetails t
                LEFT JOIN customer c ON c.company_id=t.company_id AND c.email=t.cust_id AND TRIM(t.cust_id)<>''
                LEFT JOIN stage_master_status st ON st.company_id=t.company_id AND st.cust_id=t.tkt_id
                WHERE t.company_id=$cid AND t.tkt_id IN ($list)
                ORDER BY t.tkt_id,c.sno");
            $values=array();
            while ($record=mysqli_fetch_assoc($rs)) {
                $ticket=$record['tkt_id'];
                if (isset($values[$ticket])) continue;
                $sub=trim((string)$record['sub_ticket']);
                $parent=strtoupper($sub)==='A' ? (int)$ticket : (int)$sub;
                $row=array($cid,$ticket,$parent,$record['sub_ticket'],$record['customer_id'],$record['customer_name'],
                    $record['cust_id'],$record['customer_phone'],$record['name_of_script'],$record['service'],
                    $record['assign_to'],$record['status']);
                for ($n=1;$n<=7;$n++) $row[]=$record['stage'.$n];
                $row[]=$stamp[0];
                $parts=array();
                foreach ($row as $v) $parts[]=$v===null ? 'NULL' : "'".mysqli_real_escape_string($conn,(string)$v)."'";
                $values[$ticket]='('.implode(',',$parts).')';
            }
            mysqli_free_result($rs);
            if (php8_count($values)!==php8_count($ids)) throw new Exception('Ticket list changed. Refresh and retry.');
            upStoreQuery($insert.implode(',',$values).$suffix);
            if (mysqli_warning_count($conn)) {
                $warnings=upStoreQuery("SHOW WARNINGS");
                while ($warning=mysqli_fetch_assoc($warnings)) {
                    if ($warning['Code']==1287 && stripos($warning['Message'],'VALUES')!==false) continue;
                    error_log('Policy save warning: '.$warning['Message']);
                    throw new Exception('Database warning #'.$warning['Code'].'. Check the PHP error log.');
                }
                mysqli_free_result($warnings);
            }
            $saved+=php8_count($values);
        }
        upStoreQuery('COMMIT');
    } catch (Exception $ex) {
        mysqli_rollback($conn);
        throw $ex;
    }
    return $saved.' matching tickets saved or refreshed in policy_filtered_tickets.';
}
$upSaveNotice='';
$upSaveFailed=false;
$upSaveToken='';
if (!$upCsv && function_exists('openssl_random_pseudo_bytes')) {
    if (empty($_SESSION['up_save_nonce'])) {
        $strong=false;
        $random=openssl_random_pseudo_bytes(32,$strong);
        if ($random!==false && $strong) $_SESSION['up_save_nonce']=bin2hex($random);
    }
    if (!empty($_SESSION['up_save_nonce']))
        $upSaveToken=hash_hmac('sha256',$upIdSql,$_SESSION['up_save_nonce']);
}
$upHeaders=array(
    'TicketID',
    'Customer Name',
    'Script Name',
    'No of Shares as per Agreement',
    'No of Shares as per RTA',
    'Share Price',
    'Valuation as per Agreement',
    'Valuation as per RTA',
    'AMC %',
    'AMC Contract',
    'Bill Amt',
    'Rcvd Amt',
    'Department',
    'Category',
    'Service',
    'Subject',
    'Status',
    'Priority',
    'Stage 7',
    'Country',
    'State',
    'Date Opened',
    'Last Log Updated',
    'Creator',
    'Assignee',
    'Previous Followup Date',
    'Next Followup Date',
    'Case Type',
    'Milestone Date',
    'Milestone Stage',
    'Milestone Amt.',
    'Milestone Settlement',
    'Regulatory Exp',
    'Expenses',
    'Legal Heir by Muds-Amount Due',
    'Legal Heir by Muds-Amount Received',
    'Stamp Paper By Muds-Due',
    'Stamp Paper By Muds-Received',
    'Gazette by Muds-Due',
    'Gazette by Muds -Received',
    'Sucession by Muds -Due',
    'Sucession By Muds -Received',
    'Regulatory Total Receivable',
    'Total Milestone Amt.',
    'Total Milestone Settlement',
    'Milestone Due',
    'Milestone not due',
    'Milestone Received',
    'Milestone Balance Amount',
    'Refund',
    'Settlement From Another Script',
    'Total Balance Receivable',
    'Final Payment Dues',
    'Payment Received Till Date',
    'Stage1',
    'Stage2',
    'Stage3',
    'Stage4',
    'Stage5',
    'Stage6',
    'Stage7',
    'Timeline from the date of opened',
    'Ticket Created Date',
    'Previous Follow Up Date',
    'Previous Follow Date'
);
if ($upCsv) {
    ob_end_clean();
    session_write_close();
    @set_time_limit(0);
    try {
        $file=fopen('php://temp/maxmemory:4194304','w+b');
        if (!$file) throw new Exception('Cannot create export.');
        fwrite($file,"\xEF\xBB\xBF");
        upCsvLine($file,$upHeaders);
        $matches=upQuery($upIdSql);
        $count=mysqli_num_rows($matches);
        $written=0;
        while ($written<$count) {
            $ids=array();
            while (php8_count($ids)<100 && ($id=mysqli_fetch_row($matches))) $ids[]=$id[0];
            $rows=upBatch($ids);
            if (!$ids || php8_count($rows)!==php8_count($ids)) throw new Exception('Ticket list changed during export.');
            $up=upPreload($rows);
            foreach ($rows as $row) {
                $cells=upReportRow($row,$up);
                if (php8_count($cells)!==php8_count($upHeaders)) throw new Exception('Report column mismatch.');
                upCsvLine($file,$cells);
                $written++;
            }
            unset($up,$rows);
        }
        mysqli_free_result($matches);
        rewind($file);
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="Policy_Tickets_'.date('Ymd_His').'.csv"');
        header('Cache-Control: private, no-store');
        fpassthru($file);
        fclose($file);
    } catch (Exception $ex) {
        error_log('Policy CSV: '.$ex->getMessage());
        http_response_code(500);
        echo 'Unable to complete export. Please retry or check the PHP error log.';
    }
    exit;
}
$upParams=array_intersect_key($_GET,array_flip(array('search','c_search','keyword','userid','service','assign_to','add_by','status','level','stage7','s_date','e_date','l_date','le_date')));
$upParams['download']='csv';
$upUrl='?'.upH(http_build_query($upParams));
echo '<!DOCTYPE html>';
      visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/List All Tickets Page', $_SERVER['REQUEST_URI'], (isset($_SERVER['HTTP_REFERER'])?$_SERVER['HTTP_REFERER']:''));                    

// Short-lived option lists only. Live ticket rows and balances never enter the session.
$upCid = (int)$_SESSION['company_id'];
$upCo = mysqli_real_escape_string($conn,$_SESSION['company']);
$upScope = $upCid.'|'.(isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '');
$upCacheKey = 'policy_live_options_v2';
if (isset($_SESSION[$upCacheKey]) && $_SESSION[$upCacheKey]['scope'] === $upScope
    && $_SESSION[$upCacheKey]['until'] > time()) {
    $upOptions = $_SESSION[$upCacheKey];
} else {
    $upOptions = array('scope'=>$upScope,'until'=>time()+120);
    $queries = array(
        'products'=>"SELECT product FROM products WHERE company='$upCo' ORDER BY product",
        'services'=>"SELECT service FROM services WHERE company='$upCo' ORDER BY service",
        'statuses'=>"SELECT DISTINCT status FROM support_tktdetails WHERE company_id=$upCid",
        'stages'=>"SELECT DISTINCT cruent_status FROM stage_status_log WHERE stage_number='7' AND cruent_status<>''"
    );
    foreach ($queries as $key=>$sql) {
        $res = upQuery($sql);
        $upOptions[$key] = array();
        while ($opt = mysqli_fetch_row($res)) $upOptions[$key][] = $opt[0];
        mysqli_free_result($res);
    }
    $_SESSION[$upCacheKey] = $upOptions;
}
$pro=$status_ticket=$stage7='';
foreach (array_merge($upOptions['products'],$upOptions['services']) as $v) $pro.=upOption($v,$v,'service');
foreach ($upOptions['statuses'] as $v) $status_ticket.=upOption($v,$v,'status');
foreach ($upOptions['stages'] as $v) $stage7.=upOption($v,$v,'stage7');

		$menu_active="list_ticket";
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//==============================================================// 
		
	?>

<script>
    /*
window.onload = function() {

        //Get a reference to the link on the page
        // with an id of "mylink"
        var a = document.getElementById("mylink");
        a.onclick = myFunction();

        function myFunction() {

            var x;
            if (confirm("Are you sure to Delete") == true) {
                window.location = 'dltc_cus.php';
            } else {
                window.location = 'index.php?p=1';

            }

        }
}
*/
</script>

<script>
function showUser(str) {
  str = encodeURIComponent(str);
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("assign_to").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#l_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#le_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#e_date').datepick();
	$('#l_date').datepick();
	$('#le_date').datepick();
});
</script>

<!----------------------- Start : Your page Content ----------------------->
<!--- Its start from sider.php ---->
      <!-- Content Wrapper. Contains page content -->
      
        
        <section class="content-header col-md-12">
<?php



?>
          
           
           
          
        </section>

        <!----- Pagination Start ---->

        <?php 
      if(!empty($_GET['r_page'])){
            $r_page = min(100,max(1, (int)$_GET['r_page']));
        } else {
            $r_page = "15";
        }
		
        // One eligibility scan supplies both the total and ordered page keys.
        $upMatches = upQuery($upIdSql);
        $a = mysqli_num_rows($upMatches);
        $upPageIds = array();
        $upOffset = (max(1, isset($_GET['p']) ? (int)$_GET['p'] : 1) - 1) * $r_page;
        if ($upOffset < $a) {
            mysqli_data_seek($upMatches, $upOffset);
            while (php8_count($upPageIds) < $r_page && ($upId = mysqli_fetch_row($upMatches))) {
                $upPageIds[] = $upId[0];
            }
        }
        if (isset($_POST['save_filtered'])) {
            try {
                if ($upSaveToken==='' || !isset($_POST['save_token']) || $_POST['save_token']!==$upSaveToken)
                    throw new Exception('Filters or session changed. Reload the listing and try again.');
                if (!isset($_POST['match_count']) || (int)$_POST['match_count']!==$a)
                    throw new Exception('Ticket count changed. Review the updated count and save again.');
                @set_time_limit(0);
                $upSaveNotice=upSaveFiltered($upMatches,$upCid);
            } catch (Exception $ex) {
                $upSaveFailed=true;
                $upSaveNotice=$ex->getMessage();
            }
        }
        mysqli_free_result($upMatches);

        $max=max(1,(int)ceil($a/$r_page));
        $p=max(1,isset($_GET['p'])?(int)$_GET['p']:1);
        function upPageLink($n) {
            $params=$_GET;
            $params['p']=$n;
            return '?'.htmlspecialchars(http_build_query($params),ENT_QUOTES,'UTF-8');
        }
        ?>

        <?php if ($upSaveNotice!=='') { ?>
        <div class="col-md-12"><div role="status" class="alert <?=$upSaveFailed?'alert-danger':'alert-success'?>"><?=upH($upSaveNotice)?></div></div>
        <?php } ?>
        <div class="col-md-12 pagination_new">
          <div class="col-md-6">
            <div class="col-md-3">
              <a href="<?=upPageLink(1)?>"><i class="fa fa-fast-backward" aria-hidden="true"></i></a> &nbsp;&nbsp;&nbsp;&nbsp;
              <?php if($p > 1){ ?>
              <a href="<?=upPageLink($p-1);?>"><i class="fa fa-step-backward" aria-hidden="true"></i></a>
              <?php } ?>                 
            </div>
            <div class="col-md-6 text-center">
              Page <?=$p;?> of <?=$max;?> (Total Tickets: <?=$a;?>)
            </div>
            <div class="col-md-3 text-right">
                <?php if ($p<$max) {  ?>
                    <a href="<?=upPageLink($p+1);?>"><i class="fa fa-step-forward" aria-hidden="true"></i></a>
                <?php } ?>
                &nbsp;&nbsp;&nbsp;&nbsp;
                <a href="<?=upPageLink($max);?>"><i class="fa fa-fast-forward" aria-hidden="true"></i></a>
            </div>
          </div>
          <div class="col-md-7 text-right">
          <form method="post" style="display:inline-block" onsubmit="this.querySelector('button').disabled=true;this.querySelector('button').textContent='Saving…';">
              <input type="hidden" name="save_filtered" value="1">
              <input type="hidden" name="save_token" value="<?=upH($upSaveToken)?>">
              <input type="hidden" name="match_count" value="<?=(int)$a?>">
              <button type="submit" class="btn btn-primary btn-sm" title="Save all matching tickets across every page" <?=(!$a || !$upSaveToken)?'disabled':''?>><i class="fa fa-save"></i> Save Filtered Data (<?=(int)$a?>)</button>
          </form>
          <a class="btn btn-success btn-sm" href="<?=$upUrl?>"><i class="fa fa-download"></i> Download CSV</a>
          <button onclick="displaySubMenu()" class="btn btn-primary btn-sm pull-right actn_btn"><i class="fa fa-plus"></i> Action</button>
          <ul class="list-unstyled actn_btn_menu" id="actn_btn_menu">
            <li><a href="#" onclick="openTicket()"> <span class="fa fa-plus"></span> Add New Ticket</a></li>
            <li> 
            <a href="<?=$upUrl?>"><i class="fa fa-download"></i> Download CSV</a>
            </li>
          </ul>
          </div>
        </div>
        <!--- Pagination #END --->
        <?php
        if(isset($_POST['search_field_update'])){
            if(!empty($_POST['menu'])){
                $menu = implode(",",$_POST['menu']);
            } else {
                $menu = "";
            }
            $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'ticket'";
            $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
            if( mysqli_num_rows($searchList) > 0){
                $qry_tkt = "UPDATE `tbl_search_fields` SET `search_field`='".$menu."' WHERE page_name = 'ticket' AND company_id = '".$_SESSION['company_id']."'";
                $exe_tkt=$conn->query($qry_tkt);
            } else {
                $qry_tkt = "insert into tbl_search_fields (search_field, page_name, company_id) values ('".$menu."','ticket', '".$_SESSION['company_id']."')";
                $exe_tkt=$conn->query($qry_tkt);
            }
            
            ?>
            <script type="text/javascript">
                alert ("Search Fields Updated Successfully");
                window.location.assign('update_policy_eligible_ticket.php?p=1'); 
            </script>
            <?php
        }
        $searchFiels="";
        $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'ticket'";
        $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
        while($searchListR = mysqli_fetch_assoc($searchList)){
            $searchFiels = $searchListR['search_field'];
        }
        $searchFiels = explode(",",$searchFiels); 
        ?>

        <div class="col-md-12">
          <section class="search">
          
            <form method="get" action="update_policy_eligible_ticket.php?p=1" name="seach-box" id="search-box">
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keyword" value="<?=upH(upParam('keyword'))?>" class="form-control" placeholder="Keywords">
                </div>
              </div>
             <!--  <?php if( in_array('1', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                   <input type="text" name="tkt_id" class="form-control" placeholder="Ticket ID">
                </div>
              </div>
              <?php } ?> -->
              
              <?php if( in_array('2', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
                  <select name="userid" class="form-control js-example-diacritics select2">
                    <option value="">Select Customer Name</option><?php
                    $upCustomers=upQuery("SELECT email,name FROM customer WHERE company='$upCo' AND email<>'' ORDER BY name");
                    while ($opt=mysqli_fetch_row($upCustomers)) echo upOption($opt[0],$opt[1],'userid');
                    mysqli_free_result($upCustomers);
                    ?>
                  </select>
                </div> 
              </div>
              <?php } ?>
              
              <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="service" id="service" class="form-control select2" placeholder="Bank Details">
                    <option value="">Select Product / Service</option><?php echo $pro ?>
                  </select>
                </div>
              </div>
              <?php } ?>
              
              <?php if( in_array('4', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
                  <select name="assign_to" class="select2 form-control js-example-diacritics">
                    <option value="">Select Assign Name</option>
                    <?=upOption('Not Assigned','Not Assigned','assign_to')?>
                    <?php echo $assign_to_cust ?> 
                  </select>
                </div> 
              </div>
              <?php } ?>
			  
			   <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
                  <select name="add_by" class="form-control js-example-diacritics select2">
                    <option value="">Select Creator Name</option>
                    <?=upOption('blank','None','add_by')?>
                    <?php echo $added_by ?>
                  </select>
                </div> 
              </div>
              
              <?php if( in_array('5', $searchFiels)){ ?>
                <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <select class="form-control js-example-diacritics" placeholder="Select Status" name="status" >
                    <option value="">Select Status</option>
                    <?php echo $status_ticket; ?>
                      </select>
                </div>
              </div>
              <?php } ?>
			  
			   <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage7" id="stage7" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 7</option><?php echo $stage7; ?>
                  </select>
                </div>
              </div>
              
              <?php if( in_array('6', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="s_date" value="<?=upH(upParam('s_date'))?>" id="s_date" class="form-control" placeholder="Select Start Date" autocomplete="off">
                </div>
              </div>
              <?php } ?>
              
              <?php if( in_array('7', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="e_date" id="e_date" class="form-control" value="<?=upH(upParam('e_date',date('d-m-Y')))?>" placeholder="Select End Date">
                </div>
              </div>
              <?php } ?>
			  
			   <?php if( in_array('8', $searchFiels)){ ?>
			  <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="l_date" value="<?=upH(upParam('l_date'))?>" id="l_date" class="form-control" placeholder="Select Log Start Date" autocomplete="off">
                </div>
              </div>
			   <?php } ?>
			  
			   <?php if( in_array('9', $searchFiels)){ ?>
			   <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <input type="text" name="le_date" id="le_date" class="form-control" value="<?=upH(upParam('le_date',date('d-m-Y')))?>" placeholder="Select End Date">
                </div>
              </div>
			   <?php } ?>
			  
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <select class="form-control select2" name="r_page">
                    <option value="15"> 15 Records Per Page</option>
                    <option value="30"> 30 Records Per Page</option>
                    <option value="50"> 50 Records Per Page</option>
                  </select>
                </div>
              </div>
              
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <input type="submit" name="search" value="Filter" class="btn blue">
                </form>
				
                <form method="post" action="" class="display-inline">
                  <div class="search_icon">
                    <span class="fa fa-info-circle fa-2x" onclick="searchDiv()"></span>
                    <div class="search_icon_div" id="search_icon_div">
                    <ul class="list-unstyled">
                      <li> <label> <input type="checkbox" name="menu[]" value="1" <?php if( in_array('1', $searchFiels)){ echo "checked"; }?>> Ticket ID</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="2" <?php if( in_array('2', $searchFiels)){ echo "checked"; }?>> Customer Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="3" <?php if( in_array('3', $searchFiels)){ echo "checked"; }?>> Product/Service</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="4" <?php if( in_array('4', $searchFiels)){ echo "checked"; }?>> Assignee Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="5" <?php if( in_array('5', $searchFiels)){ echo "checked"; }?>> Status</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="6" <?php if( in_array('6', $searchFiels)){ echo "checked"; }?>> Start Date</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="7" <?php if( in_array('7', $searchFiels)){ echo "checked"; }?>> End Date</label></li>
					  
					   <li> <label> <input type="checkbox" name="menu[]" value="8" <?php if( in_array('8', $searchFiels)){ echo "checked"; }?>> Log Start Date</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="9" <?php if( in_array('9', $searchFiels)){ echo "checked"; }?>> Log End Date</label></li>
					  
                      <li>  <input type="submit" name="search_field_update" value="Update" class="btn btn-primary btn-xs"> </li>
                    </ul>
                    </div>
                  </div>
                </form>
                </div>
              </div>

              
          </section>
        </div>

      
    
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Revenue Dues</h4>
                    </div>
                    
                    <?php
					
					
                    $total_records = $a;

                    ?>
                    
                  </div>
                  
<!--start code for delete records ajax-->                            

<script>
  function next_follow_up_date(next_follow_up_date,id){

    console.log(id)
     $.ajax({
        type: "GET",
        url: "next_follow_up_date_update.php",
        data: {id:id,next_follow_up_date:next_follow_up_date},
        success: function(){   
          alert("Successfully Update ");
          // location.reload();

    }

  })
  }
</script>

<script type="text/javascript">

$(function() {
$(".delbutton").click(function(){
var element = $(this);
var del_id = element.attr("id");
console.log(del_id);
var info = 'id=' + del_id;
if(confirm("Are you sure you want to delete this Record?")){
    $.ajax({
        type: "GET",
        url: "support_ticket_delete.php",
        data: info,
        success: function(){   
          // alert("Successfully Delete ");
          location.reload();

    }

});
    $(this).parents(".record").animate({ backgroundColor: "#fbc7c7" }, "fast")
    .animate({ opacity: "hide" }, "slow");

    $(element).closest('tr').remove();
}

return false;
});
});

</script> 
<!--end code for delete records ajax-->

                            
                          <div class="box-body">
                                <div class="table-scrollable" >
                                    <table class="table table-hover" style="font-size:12px">
                                      <thead>                                                         
                                        <tr>
                                          <th width="1">TicketID   </th>
                                        
                                          <th>Customer Name</th>
                                          <th>Script Name</th>
                                          <th>No of Shares as per Agreement</th>
                                          <th>No of Shares as per RTA</th>
                                          <th>Share Price</th>
                                          <th>Valuation as per Agreement</th>
                                          <th>Valuation as per RTA</th>
                                          <th>AMC %</th>
										  <th>AMC Contract</th>
                                          <th>Bill Amt</th>
                                          <th>Rcvd Amt</th>	
                                          <th>Department</th>
                                          <th>Category</th>
                                          <th>Service</th>
                                          <th>Subject</th>
                                          <th>Status</th>
                                          <th>Priority</th>
                                          <th>Stage 7</th>
                                          <th>Country</th>
                                          <th>State</th>
                                          <th>Date Opened</th>
                                          <th>Last Log Updated</th>
                                          <th>Creator</th>
                                          <th>Assignee</th>
                                          <th>Previous Followup Date</th>
                                          <th>Next Followup Date</th>
                                          <th>Case Type</th>
                                          <th style="min-width: 140px;">Milestone Date</th>
                                          <th style="min-width: 180px;">Milestone Stage</th>
                                          <th style="min-width: 130px;">Milestone Amt.</th> 
                                          <th style="min-width: 130px;">Milestone Settlement</th> 
                                          <th style="min-width: 230px;">Regulatory Exp</th> 
										  
                                          <th>Expenses</th> 
                                          <th>Legal Heir by Muds-Amount Due</th> 
                                          <th>Legal Heir by Muds-Amount Received</th> 
                                          <th>Stamp Paper By Muds-Due</th> 
                                          <th>Stamp Paper By Muds-Received</th> 
                                          <th>Gazette by Muds-Due</th> 
                                          <th>Gazette by Muds -Received</th> 
                                          <th>Sucession by Muds -Due</th> 
                                          <th>Sucession By Muds -Received</th> 
                                          <th>Regulatory Total Receivable</th>
										  
                                          <th>Total Milestone Amt.</th> 
                                          <th>Total Milestone Settlement</th> 
                                          <th>Milestone Due</th> 
                                          <th>Milestone not due</th> 
                                          <th>Milestone Received</th>
                                          <th>Milestone Balance Amount</th>
                                          <th>Refund</th>
                                          <th>Settlement From Another Script</th>
                                          <th>Total Balance Receivable</th>
                                          <th>Final Payment Dues</th>
                                          <th>Payment Received Till Date</th>
										  <th>Stage1</th>
										  <th>Stage2</th>
										  <th>Stage3</th>
										  <th>Stage4</th>
										  <th>Stage5</th>
										  <th>Stage6</th>
										  <th>Stage7</th>
										  <th>Timeline from the date of opened</th>
										  <th>Ticket Created Date</th>
										  <th>Previous Follow Up Date</th>
										  <th>Previous Follow Date</th>
                                          <th width="1">Action</th>
                                       </tr>
                                    </thead>
                                <tbody>
<?php 



$upPage=upBatch($upPageIds);
$up=upPreload($upPage);
foreach ($upPage as $row) {
    $tkt_id1=(int)$row['tkt_id'];
    echo '<tr>';
    foreach (upReportRow($row,$up) as $col=>$cell) {
        if (is_array($cell)) {
            echo '<td><ul>';
            foreach ($cell as $item) echo '<li>'.upH($item).'</li>';
            echo '</ul></td>';
        } elseif ($col===2) echo '<td><input class="wd100" type="text" value="'.upH($cell).'"></td>';
        elseif ($col===1 || $col===15) echo '<td title="'.upH($cell).'">'.upH(mb_substr((string)$cell,0,$col===1?17:25)).'</td>';
        elseif ($col===16 || $col===17) echo '<td><span class="active">'.upH($cell).'</span></td>';
        else echo '<td'.($col===0?' class="text-center"':'').'>'.upH($cell).'</td>';
    }
?>
    <td class="text-center">
      <span onclick="displaySubMenu1('<?=$tkt_id1;?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$tkt_id1;?>">
        <li><a href='edit_ticket.php?id=<?=$tkt_id1;?>' class=''> <i class='fa fa-eye'></i> View Ticket History</a></li>
        <li><a  href='#' id='<?=$tkt_id1;?>' title='Click To Delete' class='delbutton' title='Delete'> <i class='fa fa-trash'></i> Delete Ticket</a></li>
      </ul>
    </td>
  </tr>

<?php
}

?>

                       
                           <tbody>
                        </table>
                    </div>

                    
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 
<?php

}
	 ?>


<script type="text/javascript">
  function displaySubMenu(){
    var x = document.getElementById("actn_btn_menu");
    if (x.style.display === "block") {
      $("#actn_btn_menu").slideUp("slow");
    } else {
      $("#actn_btn_menu").slideDown("slow");
    }
  }

  function displaySubMenu1(ids){
    var x = document.getElementById("tbl_actn_btn_menu"+ids);
    if (x.style.display === "block") {
      $("#tbl_actn_btn_menu"+ids).slideUp("slow");
    } else {
      $(".tbl_actn_btn_menu").slideUp("slow");
      $("#tbl_actn_btn_menu"+ids).slideDown("slow");
    }
  }

  function searchDiv(){
    var x = document.getElementById("search_icon_div");
    if (x.style.display === "block") {
      $("#search_icon_div").slideUp("slow");
    } else {
      $("#search_icon_div").slideDown("slow");
    }
  }

  
</script>
