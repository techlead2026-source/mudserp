<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 helpers */
date_default_timezone_set('Asia/Calcutta');
include_once('../config.php');

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

if (isset($db)) {
    mysql_set_charset('utf8mb4', $db);
}
if (isset($conn)) {
    mysqli_set_charset($conn, 'utf8mb4');
}

$script_start = microtime(true);
$stage_times = array();
$parallel_limit = 10;

function facebookLeadLog($message)
{
    // Logging is intentionally disabled to avoid slowing down the cron.
}

function facebookBuildCurlHandle($url, $timeout)
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);
    return $ch;
}

/* Fetch independent URLs concurrently in small batches. */
function facebookFetchMany($requests, $parallel_limit, $timeout)
{
    $all_results = array();
    $request_chunks = array_chunk($requests, $parallel_limit, true);

    foreach ($request_chunks as $chunk) {
        $multi_handle = curl_multi_init();
        $handles = array();

        foreach ($chunk as $key => $url) {
            $ch = facebookBuildCurlHandle($url, $timeout);
            $handles[$key] = $ch;
            curl_multi_add_handle($multi_handle, $ch);
        }

        $running = null;
        do {
            do {
                $multi_status = curl_multi_exec($multi_handle, $running);
            } while ($multi_status == CURLM_CALL_MULTI_PERFORM);

            if ($running && $multi_status == CURLM_OK) {
                $selected = curl_multi_select($multi_handle, 1.0);
                if ($selected == -1) {
                    usleep(100000);
                }
            }
        } while ($running && $multi_status == CURLM_OK);

        foreach ($handles as $key => $ch) {
            $raw = curl_multi_getcontent($ch);
            $error = curl_error($ch);
            $error_number = curl_errno($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $decoded = json_decode($raw);

            $all_results[$key] = array(
                'status' => ($error_number || $raw === false) ? 'error' : 'success',
                'message' => $error_number ? $error : 'ok',
                'http_code' => $http_code,
                'data' => $decoded,
                'raw' => $raw
            );

            if ($error_number || $http_code < 200 || $http_code >= 300) {
                error_log('Facebook API Error: ' . $chunk[$key] . ' | ' . $error . ' | HTTP ' . $http_code);
            }

            curl_multi_remove_handle($multi_handle, $ch);
            curl_close($ch);
        }
        curl_multi_close($multi_handle);
    }

    return $all_results;
}

/* Run CRM requests concurrently after all new leads have been prepared. */
function facebookSendCrmRequests($requests, $parallel_limit)
{
    $all_results = array();
    $request_chunks = array_chunk($requests, $parallel_limit, true);

    foreach ($request_chunks as $chunk) {
        $multi_handle = curl_multi_init();
        $handles = array();

        foreach ($chunk as $key => $request) {
            $ch = facebookBuildCurlHandle($request['url'], 60);
            curl_setopt($ch, CURLOPT_HEADER, 0);
            $handles[$key] = $ch;
            curl_multi_add_handle($multi_handle, $ch);
        }

        $running = null;
        do {
            do {
                $multi_status = curl_multi_exec($multi_handle, $running);
            } while ($multi_status == CURLM_CALL_MULTI_PERFORM);

            if ($running && $multi_status == CURLM_OK) {
                $selected = curl_multi_select($multi_handle, 1.0);
                if ($selected == -1) {
                    usleep(100000);
                }
            }
        } while ($running && $multi_status == CURLM_OK);

        foreach ($handles as $key => $ch) {
            $response = curl_multi_getcontent($ch);
            $error = curl_error($ch);
            $error_number = curl_errno($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            $all_results[$key] = array(
                'response' => $response,
                'error' => $error_number ? $error : '',
                'http_code' => $http_code
            );

            if ($error_number || $http_code < 200 || $http_code >= 300) {
                error_log(
                    'CRM Facebook Lead API Error | Lead ID: ' .
                    $chunk[$key]['facebook_lead_id'] .
                    ' | ' . $error .
                    ' | HTTP ' . $http_code
                );
            }

            curl_multi_remove_handle($multi_handle, $ch);
            curl_close($ch);
        }
        curl_multi_close($multi_handle);
    }

    return $all_results;
}

/* Load already saved Facebook IDs in batches instead of one query per lead. */
function facebookGetExistingLeadIds($facebook_lead_ids)
{
    global $db;

    $existing_ids = array();
    $facebook_lead_ids = array_values(array_unique($facebook_lead_ids));
    $id_chunks = array_chunk($facebook_lead_ids, 500);

    foreach ($id_chunks as $id_chunk) {
        $escaped_ids = array();
        foreach ($id_chunk as $facebook_lead_id) {
            $escaped_ids[] = "'" . mysql_real_escape_string($facebook_lead_id, $db) . "'";
        }

        if (empty($escaped_ids)) {
            continue;
        }
		$id_list = implode(',', $escaped_ids);

		$query = "
			SELECT facebook_lead_id
			FROM lead_info
			WHERE facebook_lead_id IN ($id_list)

			UNION ALL

			SELECT facebook_lead_id
			FROM lead_info_pre
			WHERE facebook_lead_id IN ($id_list)
		";

		$result = mysql_query($query, $db);

        if (!$result) {
            error_log('Facebook duplicate lookup failed: ' . mysql_error($db));
            continue;
        }

        while ($row = mysql_fetch_assoc($result)) {
            $existing_ids[(string)$row['facebook_lead_id']] = true;
        }
    }

    return $existing_ids;
}

/* Build the same leadAdd.php request parameters used by the existing script. */
function buildLeadCrmUrl($data, $form_id)
{
    $forms = array(
        '1730225091389460' => array('product' => 'Company Registration', 'category' => 'Corporate Laws'),
        '4132699873682866' => array('product' => 'Company Registration', 'category' => 'Corporate Laws'),
        '1095474599623071' => array('product' => 'Recovery Of Shares', 'category' => 'Legal'),
        '1072837358923865' => array('product' => 'ROS UAE', 'category' => 'Legal'),
        '1639489984519851' => array('product' => 'ROS US', 'category' => 'Legal'),
        '1129014336547007' => array('product' => 'SME IPO', 'category' => 'Corporate Laws'),
        '1718192546601055' => array('product' => 'SME IPO', 'category' => 'Corporate Laws')
    );

    $product_s = isset($forms[$form_id]) ? $forms[$form_id]['category'] : '';
    $product = isset($forms[$form_id]) ? $forms[$form_id]['product'] : '';
    $remark = '';

    if (isset($data['remark']) && $data['remark'] != '') {
        $remark .= $data['remark'];
    }
    if (isset($data['job_title']) && $data['job_title'] != '') {
        $remark .= ' Job Title: ' . $data['job_title'] . ' | ';
    }
    if (isset($data['lead_company']) && $data['lead_company'] != '') {
        $remark .= ' Company: ' . $data['lead_company'] . ' | ';
    }

    $params = array(
        'userid' => 'MUDSEX003',
        'apikey' => 'muds7656134mmpl',
        'company_name' => 'Muds Management Private Limited',
        'person_name' => isset($data['name']) ? $data['name'] : '',
        'email' => isset($data['email']) ? $data['email'] : '',
        'mobile' => isset($data['mobile']) ? $data['mobile'] : '',
        'product_s' => $product_s,
        'product' => $product,
        'remark' => $remark,
        'lead_source' => 'Facebook 2',
        'auto_assign_distributor' => 'false',
        'campaign_id' => isset($data['campaign_id']) ? $data['campaign_id'] : '',
        'campaign_name' => isset($data['campaign_name']) ? $data['campaign_name'] : '',
        'facebook_lead_id' => isset($data['facebook_lead_id']) ? $data['facebook_lead_id'] : '',
        'ad_id' => isset($data['ad_id']) ? $data['ad_id'] : '',
        'adgroup_id' => isset($data['adgroup_id']) ? $data['adgroup_id'] : '',
        'page_id' => isset($data['page_id']) ? $data['page_id'] : '',
        'form_name' => isset($data['form_name']) ? $data['form_name'] : '',
        'adset_name' => isset($data['adset_name']) ? $data['adset_name'] : '',
        'city' => isset($data['city']) ? $data['city'] : '',
        'state' => isset($data['state']) ? $data['state'] : '',
        'address' => '',
        'form_id' => $form_id,
        'lead_status' => 'New Lead'
    );

    $exclude_fields = array(
        'name', 'email', 'mobile', 'remark', 'job_title', 'lead_company',
        'campaign_id', 'campaign_name', 'facebook_lead_id', 'ad_id',
        'adgroup_id', 'page_id', 'form_name', 'adset_name', 'city',
        'form_id', 'state'
    );

    foreach ($data as $key => $value) {
        if (!in_array($key, $exclude_fields) && $value != '') {
            $params[$key] = $value;
        }
    }

    return 'https://mudserp.co.in/api/leadAdd.php?' . http_build_query($params);
}

/* Fetch active accounts. The unused user lookup from the old file is removed. */
$accounts_query = "
    SELECT user_id, company_id, page_id, page_acces_token
    FROM facebook_account_details
    WHERE status = '1'
      AND page_acces_token != ''
      AND page_id != ''
    ORDER BY sno DESC
";
$accounts_result = mysql_query($accounts_query, $db);

if (!$accounts_result) {
    die('Facebook account query failed: ' . mysql_error($db));
}

$accounts = array();
$form_requests = array();
$form_request_info = array();
$mapping_by_company = array();
$account_index = 0;

while ($account = mysql_fetch_assoc($accounts_result)) {
    $account_index++;
    $account['request_key'] = 'account_' . $account_index;
    $accounts[] = $account;

    $form_requests[$account['request_key']] =
        'https://graph.facebook.com/v26.0/' . $account['page_id'] .
        '/leadgen_forms?access_token=' . urlencode($account['page_acces_token']);
    $form_request_info[$account['request_key']] = $account;

    $company_key = (string)$account['company_id'];
    if (!isset($mapping_by_company[$company_key])) {
        $mapping_by_company[$company_key] = array();
        if (function_exists('selectData')) {
            $rows = selectData('facebook_field_mapping', array('company_id' => $account['company_id']));
            if (is_array($rows)) {
                foreach ($rows as $mapping_row) {
                    $field_name = strtolower(trim($mapping_row['fb_field_name']));
                    $mapping_by_company[$company_key][$field_name] = $mapping_row['custom_field_name'];
                }
            }
        }
    }
}

/* Fetch all accounts' form lists concurrently. */
$stage_start = microtime(true);
$form_results = facebookFetchMany($form_requests, $parallel_limit, 60);
$stage_times['Facebook form-list requests'] = microtime(true) - $stage_start;

$lead_requests = array();
$lead_request_info = array();
$form_index = 0;

foreach ($form_results as $request_key => $form_response) {
    $account = $form_request_info[$request_key];
    if ($form_response['status'] != 'success' || empty($form_response['data']->data)) {
        continue;
    }

    foreach ($form_response['data']->data as $form) {
        if (empty($form->id)) {
            continue;
        }
        $form_index++;
        $lead_key = 'form_' . $form_index;
        $lead_requests[$lead_key] =
            'https://graph.facebook.com/v26.0/' . $form->id .
            '/leads?fields=id,created_time,ad_id,ad_name,adset_id,adset_name,campaign_id,campaign_name,field_data' .
            '&access_token=' . urlencode($account['page_acces_token']);
        $lead_request_info[$lead_key] = array(
            'form_id' => $form->id,
            'form_name' => isset($form->name) ? $form->name : '',
            'page_id' => $account['page_id'],
            'company_id' => $account['company_id']
        );
    }
}

/* Fetch all forms' lead lists concurrently. */
$stage_start = microtime(true);
$lead_results = facebookFetchMany($lead_requests, $parallel_limit, 60);
$stage_times['Facebook lead-list requests'] = microtime(true) - $stage_start;

$lead_records = array();
$facebook_ids = array();
$current_date = date('Y-m-d');
$yesterday_date = date('Y-m-d', strtotime('-1 day'));

foreach ($lead_results as $request_key => $lead_response) {
    if ($lead_response['status'] != 'success' || empty($lead_response['data']->data)) {
        continue;
    }

    $context = $lead_request_info[$request_key];
    foreach ($lead_response['data']->data as $lead) {
        if (empty($lead->id)) {
            continue;
        } 
		echo "<pre>";
		print_r($lead);

        // Process leads created today or yesterday, matching the requested date range.
        $created_time = isset($lead->created_time) ? $lead->created_time : '';
        $new_date = date('Y-m-d', strtotime($created_time));

        if ($new_date != $current_date && $new_date != $yesterday_date) {
            continue;
        }

        $facebook_id = (string)$lead->id;
        $facebook_ids[] = $facebook_id;
        $lead_records[] = array(
            'lead' => $lead,
            'facebook_lead_id' => $facebook_id,
            'context' => $context
        );
    }
}

/* One batched duplicate check rather than one SELECT for every lead. */
$stage_start = microtime(true);
$existing_ids = facebookGetExistingLeadIds($facebook_ids);
$stage_times['Database duplicate checks'] = microtime(true) - $stage_start;

$crm_requests = array();
$queued_ids = array();

foreach ($lead_records as $record) {
    $lead = $record['lead'];
    $facebook_lead_id = $record['facebook_lead_id'];
    $context = $record['context'];

    if (isset($existing_ids[$facebook_lead_id]) || isset($queued_ids[$facebook_lead_id])) {
        continue;
    }
    $queued_ids[$facebook_lead_id] = true;

    $all_data = isset($lead->field_data) ? $lead->field_data : array();
    $company_key = (string)$context['company_id'];
    $mapping = isset($mapping_by_company[$company_key]) ? $mapping_by_company[$company_key] : array();
    $extra_fields = array();

    $sender_name = '';
    $sender_email = '';
    $sender_mobile = '';
    $remark = '';
    $city = '';
    $state = '';
    $lead_company = '';
    $job_title = '';

    foreach ($all_data as $field) {
        $field_name = strtolower($field->name);
        $field_value = '';
        if (!empty($field->values) && isset($field->values[0])) {
            $field_value = $field->values[0];
        }

        switch ($field_name) {
            case 'full_name':
            case 'name':
                $sender_name = $field_value;
                break;
            case 'email':
                $sender_email = $field_value;
                break;
            case 'phone':
            case 'phone_number':
                $sender_mobile = $field_value;
                break;
            case 'job_title':
                $job_title = $field_value;
                break;
            case 'city':
                $city = $field_value;
                break;
            case 'state':
                $state = $field_value;
                break;
            case 'tell_us_your_requirement':
                $remark .= 'Requirement ' . $field_value . ' | ';
                break;
            case 'your_company_size':
                $remark .= 'Company size ' . $field_value . ' | ';
                break;
            case 'company_name':
                $lead_company = $field_value;
                break;
            case 'what_is_your_age_?':
                $remark .= 'Age ' . $field_value . ' | ';
                break;
            default:
                if (isset($mapping[$field_name])) {
                    $extra_fields[$mapping[$field_name]] = $field_value;
                } else {
                    $remark .= ucfirst(str_replace('_', ' ', $field_name)) . ': ' . $field_value . ' | ';
                }
                break;
        }
    }

    $lead_push_data = array(
        'name' => $sender_name,
        'email' => $sender_email,
        'mobile' => $sender_mobile,
        'remark' => $remark,
        'city' => $city,
        'state' => $state,
        'lead_company' => $lead_company,
        'job_title' => $job_title,
        'campaign_id' => isset($lead->campaign_id) ? $lead->campaign_id : '',
        'campaign_name' => isset($lead->campaign_name) ? $lead->campaign_name : '',
        'facebook_lead_id' => $facebook_lead_id,
        'ad_id' => isset($lead->ad_id) ? $lead->ad_id : '',
        'adgroup_id' => isset($lead->adset_id) ? $lead->adset_id : '',
        'page_id' => $context['page_id'],
        'form_name' => $context['form_name'],
        'adset_name' => isset($lead->adset_name) ? $lead->adset_name : ''
    );

    foreach ($extra_fields as $extra_key => $extra_value) {
        $lead_push_data[$extra_key] = $extra_value;
    }

    $crm_requests[] = array(
        'url' => buildLeadCrmUrl($lead_push_data, $context['form_id']),
        'facebook_lead_id' => $facebook_lead_id
    );
}

/* Push new leads in parallel batches. */
$stage_start = microtime(true);
$crm_results = facebookSendCrmRequests($crm_requests, $parallel_limit);
$stage_times['CRM lead pushes'] = microtime(true) - $stage_start;

$total_seconds = microtime(true) - $script_start;

header('Content-Type: text/plain; charset=utf-8');
echo "Facebook Lead Capture Completed\n";
echo "Accounts checked: " . php8_count($accounts) . "\n";
echo "Forms checked: " . php8_count($lead_requests) . "\n";
echo "Facebook leads fetched: " . php8_count($lead_records) . "\n";
echo "New leads sent to CRM: " . php8_count($crm_requests) . "\n";
echo "CRM responses received: " . php8_count($crm_results) . "\n\n";

foreach ($stage_times as $stage_name => $seconds) {
    echo $stage_name . ': ' . number_format($seconds, 3) . " seconds\n";
}
echo 'Total execution time: ' . number_format($total_seconds, 3) . " seconds\n";

error_log(
    'Facebook Lead Capture Timing | Total: ' . number_format($total_seconds, 3) .
    ' sec | Forms API: ' . number_format($stage_times['Facebook form-list requests'], 3) .
    ' sec | Leads API: ' . number_format($stage_times['Facebook lead-list requests'], 3) .
    ' sec | Duplicate DB: ' . number_format($stage_times['Database duplicate checks'], 3) .
    ' sec | CRM push: ' . number_format($stage_times['CRM lead pushes'], 3) .
    ' sec | New leads: ' . php8_count($crm_requests)
);
?>
