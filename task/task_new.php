<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 helpers */
// Optimized task creation + preloads
// Assumes $db is your mysqli connection and session already started

// Toggle debug timing for queries
define('DEBUG', false); // set to true to log query timings via error_log()

/**
 * Run a query with optional timing (DEBUG).
 * Returns mysqli_result or true/false.
 */
function db_query($db, $sql) {
    if (DEBUG) {
        $t0 = microtime(true);
        $res = mysqli_query($db, $sql);
        $t1 = microtime(true);
        $elapsed = $t1 - $t0;
        error_log("[DB QUERY] " . round($elapsed, 6) . "s | " . $sql);
        return $res;
    } else {
        return mysqli_query($db, $sql);
    }
}

/**
 * Safe get param helper
 */
function gp($key, $default = null) {
    return isset($_REQUEST[$key]) ? $_REQUEST[$key] : $default;
}

/**
 * Sanitize and return single-line string for logging/display.
 */
function safe_str($db, $val) {
    return mysqli_real_escape_string($db, trim($val));
}

// ---------------------------
// Preload: fetch settings & users (single pass)
// ---------------------------
$setting_row = [];
$setting_sql = "SELECT * FROM user_task WHERE company_id = '" . mysqli_real_escape_string($db, $_SESSION['company_id']) . "' LIMIT 1";
$setting_res = db_query($db, $setting_sql);
if ($setting_res) {
    $setting_row = mysqli_fetch_assoc($setting_res);
}

// Build user lists once (only required columns)
$emp_array = [];     // name => sno
$assignee_arr = [];  // email => sno
$user_map_by_sno = []; // sno => ['name'=>..., 'email'=>..., 'mobile'=>...]
$qry_users = "SELECT sno, name, email, mobile, userid FROM user WHERE company = '" . mysqli_real_escape_string($db, $_SESSION['company']) . "' AND user_status = 'Active' ORDER BY name";
$r_users = db_query($db, $qry_users);
if ($r_users) {
    while ($u = mysqli_fetch_assoc($r_users)) {
        $emp_array[$u['name']] = $u['sno'];
        $assignee_arr[$u['email']] = $u['sno'];
        $user_map_by_sno[$u['sno']] = [
            'name'   => $u['name'],
            'email'  => $u['email'],
            'mobile' => $u['mobile'],
            'userid' => $u['userid']
        ];
    }
} 

// Helper: Insert mail queue (if you want to queue instead of immediate send; optional)
function queue_mail($db, $to_email, $subject, $message, $from_name, $from_email, $company_id) {
    $to_email = mysqli_real_escape_string($db, $to_email);
    $subject  = mysqli_real_escape_string($db, $subject);
    $message  = mysqli_real_escape_string($db, $message);
    $from_name = mysqli_real_escape_string($db, $from_name);
    $from_email = mysqli_real_escape_string($db, $from_email);
    $sql = "INSERT INTO mail_queue (to_email, subject, body, from_name, from_email, company_id, created_at) 
            VALUES ('$to_email', '$subject', '$message', '$from_name', '$from_email', '$company_id', NOW())";
    return db_query($db, $sql);
}

// ---------------------------
// Handle POST submit
// ---------------------------
if (isset($_POST['submit'])) {

    $errors = [];

    // Basic sanitized fields (sanitize once)
    $task_raw = gp('task', '');
    $task = trim($task_raw);
    $content_raw = gp('content', '');
    // handle content array or string
    if (is_array($content_raw)) {
        // if content is an array of strings
        $content = implode("", $content_raw);
    } else {
        $content = $content_raw;
    }
    $customer = gp('Customer', '');
    $assignees = gp('Assignee', []); // expected array
    $com_date = gp('com_date', '');
    $com_data = gp('com_data', ''); // custom date
    $category = gp('category', '');
    $task_type = gp('task_type', '');
    $redirect_url = gp('redirect_url', '');
    $ticket_id = gp('ticket_id', '');
    $ticket_user_id = gp('ticket_user_id', '');
    $tid = gp('tid', '');
    $ord_id = gp('ord_id', '');
    $sub_task_flag = gp('sub_task', null);
    $task_sn = gp('task_sn', null);

    // Validation
    if ($task === '') {
        $errors[] = 'Please enter task headline';
    }
    if ($content === '') {
        $errors[] = 'Please enter task details';
    }
    if (empty($assignees) || !is_array($assignees)) {
        $errors[] = 'Please select at least one assignee';
    }
    if ($com_date === '') {
        $errors[] = 'Please enter task deadline date';
    }

    if (php8_count($errors) > 0) {
        $_SESSION['errors'] = $errors;
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    // Prepare values for DB
    $task_headline = safe_str($db, $task);
    $task_type_db = ($task_type !== '') ? safe_str($db, $task_type) : '';
    $category_db = safe_str($db, $category);
    $company_id = mysqli_real_escape_string($db, $_SESSION['company_id']);
    $added_by_sno = mysqli_real_escape_string($db, $_SESSION['user_sno']);
    $added_by_userid = mysqli_real_escape_string($db, $_SESSION['user_id']);
    $added_by_name = safe_str($db, $_SESSION['user_name']);
    $now = date('Y-m-d H:i:s');

    // Clean/prepare content for storage: preserve if content contains <img src="..."> store the src only (as original logic)
    $content_db = '';
    $task_details_email = '';
    if (preg_match('/<img[^>]+src="([^">]+)"/', $content, $m)) {
        // store only image src
        $content_db = mysqli_real_escape_string($db, htmlspecialchars($m[1]));
        $task_details_email = $m[1];
    } else {
        if ($task_type_db === 'Yes' && is_array($content_raw)) {
            $custom_da = $content_raw; // original array
            $content_db = mysqli_real_escape_string($db, json_encode($custom_da));
            $mail_content = "<ul>";
            foreach ($custom_da as $it) {
                $mail_content .= "<li>" . htmlspecialchars($it) . "</li>";
            }
            $mail_content .= "</ul>";
            $task_details_email = $mail_content;
        } else {
            $content_db = mysqli_real_escape_string($db, $content);
            $task_details_email = $content;
        }
    }

    // Determine deadline/com_data value
    $deadline_db = '';
    if (!empty($com_data)) {
        // provided explicit date string -> convert to mysql datetime
        $ts = strtotime($com_data);
        if ($ts !== false) {
            $deadline_db = date('Y-m-d H:i:s', $ts);
        }
    } else {
        // handle Today / ASAP / Ongoing / Custom Date default logic (kept from original)
        if ($com_date === 'Today') {
            $deadline_db = date('Y-m-d 19:00:00');
        } elseif ($com_date === 'ASAP') {
            $deadline_db = date('Y-m-d H:i:s', strtotime('+3 hours'));
        } elseif ($com_date === 'Ongoing') {
            $deadline_db = null;
        } else { 
            // Custom Date selected but com_data empty => default to now
            $deadline_db = date('Y-m-d H:i:s');
        }
    }
	
	

    // Prepare assignee list string and user list names
    $assignee_ids = array_map('intval', $assignees); // sanitize to ints
    $assignee_id_str = implode(',', $assignee_ids);

    $assignee_names = [];
    foreach ($assignee_ids as $aid) {
        if (isset($user_map_by_sno[$aid])) {
            $assignee_names[] = $user_map_by_sno[$aid]['name'];
        } else {
            $assignee_names[] = "UID:$aid";
        }
    }
    $assignee_name_str = implode(',', $assignee_names);

    // Prepare task_log content summary
    $task_log_comment = "<strong>Add New Task</strong><br>";
    $task_log_comment .= "<strong> Task Headline: </strong>" . htmlspecialchars($task);
    $task_log_comment .= "<strong> Task Details: </strong>" . substr(strip_tags($content), 0, 200);
    $task_log_comment .= "<strong> Deadline: </strong>" . ($deadline_db ?: 'N/A');
    $task_log_comment .= "<strong> Category: </strong>" . htmlspecialchars($category);
    $task_log_comment .= "<strong> Add By ID: </strong>" . $added_by_sno;
    $task_log_comment .= "<strong> Add By Name: </strong>" . htmlspecialchars($added_by_name);
    $task_log_comment .= "<strong> Assignee ID: </strong>" . $assignee_id_str;
    $task_log_comment .= "<strong> Assignee Name: </strong>" . htmlspecialchars($assignee_name_str);

    // File upload handling: use finfo to check MIME instead of expensive getimagesize
    $task_file_db = '';
    $file_uploaded = false;
    if (isset($_FILES['task_file']) && !empty($_FILES['task_file']['tmp_name'])) {
        $tmp = $_FILES['task_file']['tmp_name'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $tmp);
        finfo_close($finfo);

        // Allow common image types only (original code expected image)
        $allowed_mimes = ['image/jpeg', 'image/pjpeg', 'image/png', 'image/gif'];
        if (!in_array($mime, $allowed_mimes)) {
            // not an allowed image — keep going but set error
            $errors[] = 'Uploaded file is not a supported image type.';
        } else {
            // Check size limit (500KB per original)
            if ($_FILES['task_file']['size'] > 500000) {
                $errors[] = 'Sorry, your file is too large.';
            } else {
                // move file
                $target_dir = $_SERVER['DOCUMENT_ROOT'] . '/task_manage/';
                // create dir if not exists
                if (!is_dir($target_dir)) {
                    @mkdir($target_dir, 0755, true);
                }
                $ext = pathinfo($_FILES['task_file']['name'], PATHINFO_EXTENSION);
                $img_name = date('Ymd_His') . '_' . bin2hex(random_bytes(4));
                $upload_file = $target_dir . $img_name . '.' . $ext;
                $task_file_db = $img_name . '.' . $ext;
                if (move_uploaded_file($tmp, $upload_file)) {
                    $file_uploaded = true;
                } else {
                    $errors[] = 'Sorry, there was an error uploading your file.';
                }
            }
        }
    }

    // If upload errors or validation errors occurred, stop
    if (php8_count($errors) > 0) {
        $_SESSION['errors'] = $errors;
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    // Final DB insertion: use transaction and mysqli_insert_id()
    mysqli_begin_transaction($db);
    try {
        // Build insert for task_content
        $cust_field = mysqli_real_escape_string($db, $customer);
        $billing_price = 0;
        // get billing price per hour from selected customer (original logic)
        if ($customer) {
            $custq = "SELECT billing_price_per_hour FROM customer WHERE name = '" . mysqli_real_escape_string($db, $customer) . "' LIMIT 1";
            $custres = db_query($db, $custq);
            if ($custres) {
                $custrow = mysqli_fetch_assoc($custres);
                $billing_price = isset($custrow['billing_price_per_hour']) ? $custrow['billing_price_per_hour'] : 0;
            }
        }

        // Build fields string 
        $fields = [];
        $fields[] = "add_by = '$added_by_sno'";
        $fields[] = "status = 'New Open'";
        $fields[] = "com_date = '$com_date'";
        $fields[] = "add_date = '$now'";
        $fields[] = "cust_id = '" . $cust_field . "'";
        $fields[] = "company_id = '" . $company_id . "'";
        $fields[] = "task = '" . $task_headline . "'";
        if ($task_type_db !== '') {
            $fields[] = "task_type = '" . $task_type_db . "'";
        }
        if ($content_db !== '') {
            $fields[] = "content = '" . $content_db . "'";
        }
        if ($category_db !== '') {
            $fields[] = "category = '" . $category_db . "'";
        }
        if ($deadline_db !== null && $deadline_db !== '') {
            $fields[] = "com_data = '" . mysqli_real_escape_string($db, $deadline_db) . "'";
        }
		
        if ($file_uploaded && $task_file_db !== '') {
            $fields[] = "task_file = '" . mysqli_real_escape_string($db, $task_file_db) . "'";
        }
        // emp_id is assignee list (CSV)
        if ($assignee_id_str !== '') {
            $fields[] = "emp_id = '" . mysqli_real_escape_string($db, $assignee_id_str) . "'";
        }
        if ($billing_price !== '') {
            $fields[] = "billing_price_per_hour = '" . mysqli_real_escape_string($db, $billing_price) . "'";
        }

        // If ticket/order/sales/subtask flags set, set task_type_new etc (preserve logic)
        if (!empty($ticket_id) || !empty($ticket_user_id)) {
            $fields[] = "ticket_id = '" . mysqli_real_escape_string($db, ($ticket_id ?: $ticket_user_id)) . "'";
            $fields[] = "task_type_new = 'Service-Task'";
        }
        if (!empty($tid)) {
            $fields[] = "tid = '" . mysqli_real_escape_string($db, $tid) . "'";
            $fields[] = "task_type_new = 'Sales-Task'";
        }
        if (!empty($ord_id)) {
            $fields[] = "order_id = '" . mysqli_real_escape_string($db, $ord_id) . "'";
            $fields[] = "task_type_new = 'Order-Task'";
        }
        if (!empty($sub_task_flag)) {
            $fields[] = "task_type_new = 'Sub-Task'";
        }

        // final query
        $fields_sql = implode(',', $fields);
        $insert_task_sql = "INSERT INTO task_content SET $fields_sql";
        db_query($db, $insert_task_sql); 
        $last_id = mysqli_insert_id($db);

        // Insert sub_task record (custom/date/time jsons) - keep same behavior
        $custom = gp('custom', '');
        $date = gp('date', '');
        $time = gp('time', '');
        $custom_json = $custom ? mysqli_real_escape_string($db, json_encode($custom, true)) : '';
        $date_json = $date ? mysqli_real_escape_string($db, json_encode($date, true)) : '';
        $time_json = $time ? mysqli_real_escape_string($db, json_encode($time, true)) : '';
        $sub_q_parts = [];
        $sub_q_parts[] = "task_id = '$last_id'";
        $sub_q_parts[] = "text = '" . $custom_json . "'";
        $sub_q_parts[] = "date = '" . $date_json . "'";
        $sub_q_parts[] = "time = '" . $time_json . "'";
        $sub_insert_sql = "INSERT INTO sub_task SET " . implode(',', $sub_q_parts);
        db_query($db, $sub_insert_sql);

        // Insert task_log
        $log_field = "task_id='$last_id', assignee_id='" . mysqli_real_escape_string($db, $assignee_id_str) . "', task_comment='" . mysqli_real_escape_string($db, $task_log_comment) . "', company_id = '" . $company_id . "'";
        $log_sql = "INSERT INTO task_log SET $log_field";
        db_query($db, $log_sql);

        // If sub_task requested, insert checklist_tasks
        if (!empty($sub_task_flag)) {
            $task_id_subject = $last_id . "-" . $task_headline;
            $edit_task = isset($task_sn) ? 'Yes' : 'No';
            $chk_sql = "INSERT INTO checklist_tasks (task_id_subject, company_id, user_id, edit_task) VALUES ('" . mysqli_real_escape_string($db, $task_id_subject) . "', '" . $company_id . "', '" . $added_by_sno . "', '" . $edit_task . "')";
            db_query($db, $chk_sql);
        }

        // Commit transaction before notifying (so notifications refer to committed task id)
        mysqli_commit($db);

    } catch (Exception $e) {
        mysqli_rollback($db);
        $_SESSION['errors'] = ['Database error: ' . $e->getMessage()];
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    // ---------------------------
    // Notify assignees: WhatsApp & Email (kept same logic; you may want to queue these)
    // ---------------------------
    // Get setting_row from earlier
    // Prepare creator name etc
    $ta_h = trim(strip_tags($task_headline));
    $created_by = $added_by_userid;
    $deadline_Date = $deadline_db;
    $emp_code = $assignee_ids;

    // Build employee details in single query: use IN
    if (!empty($emp_code)) {
        $emp_code_esc = implode("','", array_map('intval', $emp_code));
        $sql_emp_det = "SELECT mobile, name, email, sno FROM user WHERE sno IN ('$emp_code_esc')";
        $res_emp_det = db_query($db, $sql_emp_det);
        while ($row_emp = mysqli_fetch_assoc($res_emp_det)) {
            $emp_mobile = $row_emp['mobile'];
            $emp_name = $row_emp['name'];
            $emp_email = $row_emp['email'];

            // WhatsApp template
            if (isset($setting_row['task_wttsup']) && $setting_row['task_wttsup'] == 'Yes') {
                // fetch template
                $qry_chk = "SELECT * FROM whatsapp_template WHERE type = 'add_task' AND company_id = '" . $company_id . "' LIMIT 1";
                $rs_chk = db_query($db, $qry_chk);
                $row_chk = $rs_chk ? mysqli_fetch_assoc($rs_chk) : null;

                if ($row_chk) {
                    $messages = trim($row_chk['content']);
                    $template_name = $row_chk['template_name'];
                    $type = $row_chk['type'];

                    // replace placeholders
                    $messages = str_replace('#assignee_name', $emp_name ?? '', $messages);
                    // fetch creator name by userid if needed
                    $creator_name = $_SESSION['user_name'];
                    $messages = str_replace('#creator_name', $creator_name ?? '', $messages);
                    $messages = str_replace('#create_date', date('Y-m-d'), $messages);
                    $messages = str_replace('#task_id', $last_id ?? '', $messages);
                    $messages = str_replace('#task_headline', $ta_h ?? '', $messages);
                    $messages = str_replace('#update_by', $creator_name ?? '', $messages);
                    $messages = str_replace('#status', 'New Open', $messages);
                    $messages = str_replace('#deadline', $deadline_Date ?? '', $messages);
                    $messages = str_replace('#message', '-', $messages);

                    // send (function assumed present)
                    if (!empty($emp_mobile)) {
                        // choose to call send_whatsapp_msg or queue it
                        send_whatsapp_msg($emp_mobile, $template_name, $type, $messages);
                    }
                }
            }

            // Email notifications
            if (isset($setting_row['email_alert_sup']) && $setting_row['email_alert_sup'] == 1 && isset($setting_row['email_alert_user']) && $setting_row['email_alert_user'] == 1) {

                // pick company-specific template with fallback
                $qry_email_temp = "SELECT * FROM email_template WHERE (company_id = '" . $company_id . "' OR company_id = 0) AND type = 'Task Add' ORDER BY (company_id = '" . $company_id . "') DESC, id DESC LIMIT 1";
                $rs_email_temp = db_query($db, $qry_email_temp);
                $res_email_temp = $rs_email_temp ? mysqli_fetch_assoc($rs_email_temp) : null;

                if ($res_email_temp) {
                    $subject = $res_email_temp['subject'];
                    $email_messages = $res_email_temp['content'];

                    // replace small set of placeholders
                    $creator_name = $_SESSION['user_name'];
                    $email_messages = str_replace('#assignee_name', $emp_name, $email_messages);
                    $email_messages = str_replace('#creator_name', $creator_name, $email_messages);
                    $email_messages = str_replace('#task_id', $last_id, $email_messages);
                    $email_messages = str_replace('#task_headline', $ta_h, $email_messages);
                    $email_messages = str_replace('#deadline', $deadline_Date, $email_messages);

                    // Use leadofy_mail_api (kept as original) or queue_mail() depending on preference
                    $from_name = $setting_row['sender_email_name'] ?? '';
                    $from_email = $setting_row['sender_email'] ?? '';
                    // immediate send (existing behavior)
                    leadofy_mail_api("YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=", $subject, $emp_email, "1", $email_messages, "#", $from_name, $from_email);
                    // If you prefer queueing:
                    // queue_mail($db, $emp_email, $subject, $email_messages, $from_name, $from_email, $company_id);
                }
            }

            // Optionally handle Google tasks integration per original code
            // Query google_token per user and call remote google integration if available
            $qry_gt = "SELECT access_token, refresh_token FROM google_token WHERE userid = '" . intval($row_emp['sno']) . "' LIMIT 1";
            $res_gt = db_query($db, $qry_gt);
            if ($res_gt && mysqli_num_rows($res_gt) > 0) {
                $row_gt = mysqli_fetch_assoc($res_gt);
                // Post to google integration endpoint (same as original)
                $url = "http://wasms2.leadofy.com/google/index.php";
                $postData = [
                    'id' => $row_emp['sno'],
                    'title' => $task,
                    'content' => $content,
                    'datet' => (!empty($com_data) ? date('Y-m-d', strtotime($com_data)) : date('Y-m-d'))
                ];
                $ch = curl_init($url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
                $response = curl_exec($ch);
                if (curl_errno($ch)) {
                    error_log('Google Task cURL error: ' . curl_error($ch));
                }
                curl_close($ch);
                $data = @json_decode($response);
                if (!empty($data->tasklistId)) {
                    $tasklistId = mysqli_real_escape_string($db, $data->tasklistId);
                    $googel_task_id = mysqli_real_escape_string($db, $data->task_id ?? '');
                    $sql_gt_ins = "INSERT INTO tbl_googel_task_id (google_task_list_id, googel_task_id, task_id, user_id, status) VALUES ('$tasklistId', '$googel_task_id', '$last_id', '" . intval($row_emp['sno']) . "', 0)";
                    db_query($db, $sql_gt_ins);
                }
            }
        }
    }

    // Success & redirect (preserve earlier redirect precedence logic)
    $_SESSION['success'] = 'Task is added successfully';
    if (!empty($ticket_id) && !empty(gp('ticket_subject', ''))) {
        header('Location: ' . SITE_URL . 'admin/support/ticket_add.php?id=' . $ticket_id);
        exit;
    } elseif (!empty($ticket_user_id) && !empty(gp('ticket_subject', ''))) {
        header('Location: ' . SITE_URL . 'user/support/ticket_add.php?id=' . $ticket_user_id);
        exit;
    } else {
        // handle sub_task redirect fallback and redirect_url
        if (!empty($task_sn)) {
            $redirect_page = 'edit_checklist_task.php?task_id=' . $task_sn;
            header('Location: ' . SITE_URL . 'admin/support/' . $redirect_page);
            exit;
        } elseif (!empty($sub_task_flag)) {
            header('Location: ' . SITE_URL . 'task/checklist-task1.php?p=1');
            exit;
        } elseif (!empty($redirect_url)) {
            header('Location: ' . SITE_URL . 'task/' . $redirect_url . '.php?p=1');
            exit;
        } else {
            header('Location: ' . SITE_URL . 'task/all_task.php?p=1');
            exit;
        }
    }
}
?>
