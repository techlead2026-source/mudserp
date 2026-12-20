<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 helpers */
// optimized task update handler
// - caches user data once
// - fetches templates once
// - single transaction for update + inserts
// - reduces repeated queries inside loops
// - single str_replace per template per assignee

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL');

if (!session_id()) session_start();
// require_once 'config.php'; // adjust if necessary (keeps $db, SITE_URL, etc.)

// -----------------------------------------------------------------------------
// Helper: safe implode for IN clause (integers)
function implode_ids_for_in($arr) {
    $ids = array_map('intval', (array)$arr);
    return implode("','", $ids);
}

// Helper: fetch single row
function fetch_one($db, $sql) {
    $res = mysqli_query($db, $sql) or die(mysqli_error($db));
    return mysqli_fetch_assoc($res);
}

// -----------------------------------------------------------------------------
// Preload caches & static resources (one-time queries)

// 1) Load company/user settings once
$company_id = isset($_SESSION['company_id']) ? mysqli_real_escape_string($db, $_SESSION['company_id']) : 0;
$setting_query = "SELECT * FROM user_task WHERE company_id='{$company_id}' LIMIT 1";
$setting_row = fetch_one($db, $setting_query);

// 2) Cache all users for this company (lookup by sno and by email)
$emp_array = [];        // name => sno
$assignee_arr = [];     // email => sno
$user_cache = [];       // sno => row (mobile,name,email,userid)
$qrytra = "SELECT sno, name, email, mobile, userid, company FROM user WHERE company='" . (isset($_SESSION['company']) ? mysqli_real_escape_string($db, $_SESSION['company']) : '') . "' ORDER BY name";
$rstr = mysqli_query($db, $qrytra) or die(mysqli_error($db));
while ($u = mysqli_fetch_assoc($rstr)) {
    $emp_array[$u['name']] = $u['sno'];
    if (!empty($u['email'])) $assignee_arr[$u['email']] = $u['sno'];
    $user_cache[$u['sno']] = $u;
}

// 3) Preload basic task content (if sno present in request)
$sno = isset($_REQUEST['sno']) ? mysqli_real_escape_string($db, $_REQUEST['sno']) : '';
$rowre_get_data = null;
if ($sno !== '') {
    $qry_sel = "SELECT * FROM task_content WHERE sno='$sno' LIMIT 1";
    $rowre_get_data = fetch_one($db, $qry_sel);
}

// 4) Preload templates once (whatsapp + email)
$qry_chk = "SELECT * FROM whatsapp_template WHERE type = 'update_task' AND company_id = '{$company_id}' LIMIT 1";
$row_chk = fetch_one($db, $qry_chk);

$qry_email_temp = "
    SELECT * 
    FROM email_template 
    WHERE (company_id = '{$company_id}' OR company_id = 0) 
      AND type = 'Update task' 
    ORDER BY (company_id = '{$company_id}') DESC, id DESC 
    LIMIT 1
";
$res_email_temp = fetch_one($db, $qry_email_temp);

// -----------------------------------------------------------------------------
// Handle form submit
if (isset($_POST['submit'])) {

    // ---------- Validation (kept identical logic) ----------
    $errors = [];
    if (isset($_POST['task']) && $_POST['task'] == '') {
        $errors[] = "Please enter task headline";
    }
    if (isset($_POST['task_type']) && $_POST['task_type'] == 'Yes') {
        if (isset($_POST['content']) && empty($_POST['content'][0])) {
            $errors[] = "Please enter task details";
        }
    } else {
        if (isset($_POST['content']) && empty($_POST['content'])) {
            $errors[] = "Please enter task details";
        }
    }
    if (!isset($_POST['Assignee'])) {
        $errors[] = "Please select atlease one assignee";
    }
    if (isset($_POST['Assignee']) && empty($_POST['Assignee'])) {
        $errors[] = "Please select atlease one assignee";
    }
    if (isset($_POST['com_date']) && $_POST['com_date'] == '') {
        $errors[] = "Please enter task deadline date";
    }
    if (isset($_POST['status']) && $_POST['status'] == '') {
        $errors[] = "Please select one status";
    }
    if (trim(strip_tags($_POST['comment'] ?? '')) === '') {
        $errors[] = "Please enter comment";
    }

    if (php8_count($errors) > 0) {
        $_SESSION['errors'] = $errors;
        header("Location:" . $_SERVER['PHP_SELF'] . '?sno=' . base64_encode($_REQUEST['sno']));
        exit;
    }

    // ---------- Begin processing (optimized) ----------
    $sno = $_REQUEST['sno']; // keep original value
    // file upload vars
    $target_dir = $_SERVER['DOCUMENT_ROOT'] . "/task_manage/";
    $uploadOk = 1;
    $img_name = date('Y-md:h:s');
    $task_log_c = '';
    $task_log_c1 = '';
    $er = '';  // prepare update part
    $er2 = ''; // prepare log part (task_comment)

    // Determine old values from request (old_* fields used in logging)
    $old_assignee_raw = $_REQUEST['old_assignee'] ?? '';
    $old_assignee_arr = is_array($old_assignee_raw) ? $old_assignee_raw : ( $old_assignee_raw !== '' ? explode(',', $old_assignee_raw) : [] );

    // Build minimal user details for assignees: we'll query all assignees at once
    $assignee_ids = $_REQUEST['Assignee']; // array
    $assignee_id_list_str = implode_ids_for_in($assignee_ids); // safe ints

    // Pre-fetch assignee details in one query
    $assignees_detail_map = [];
    if (!empty($assignee_id_list_str)) {
        $qry12 = "SELECT mobile, name, email, sno FROM user WHERE sno IN ('$assignee_id_list_str')";
        $res_ass = mysqli_query($db, $qry12) or die(mysqli_error($db));
        while ($r = mysqli_fetch_assoc($res_ass)) {
            $assignees_detail_map[$r['sno']] = $r;
        }
    }

    // Also prefetch old assignee names for logging (if changed)
    $old_employee_names_str = '';
    if (!empty($old_assignee_arr)) {
        $old_ids_in = implode_ids_for_in($old_assignee_arr);
        $qry12_old = "SELECT name FROM user WHERE sno IN ('$old_ids_in')";
        $old_get_em_detai = mysqli_query($db, $qry12_old) or die(mysqli_error($db));
        $old_employee_names = [];
        while ($p = mysqli_fetch_assoc($old_get_em_detai)) {
            $old_employee_names[] = $p['name'];
        }
        $old_employee_names_str = implode(", ", $old_employee_names);
    }

    // ---------- Build fields, caching str_replace input values ----------
    $task_headline = trim($_REQUEST['task'] ?? '');
    if ($task_headline !== '') {
        $er .= "task='" . mysqli_real_escape_string($db, $_REQUEST['task']) . "',";
        if (($_REQUEST['old_task'] ?? '') != $_REQUEST['task']) {
            $task_log_c .= " <strong> Task Headline: </strong>" . $_REQUEST['task'];
        }
    }
    if (isset($_REQUEST['task_type'])) {
        $er .= "task_type='" . mysqli_real_escape_string($db, $_REQUEST['task_type']) . "',";
    }
    $task_comments = '';
    if (isset($_REQUEST['comment'])) {
        $er .= "comment='" . mysqli_real_escape_string($db, $_REQUEST['comment']) . "',";
        $task_comments = $_REQUEST['comment'];
    }

    $task_details_email = '';
    if (isset($_REQUEST['content'])) {
        if (($_REQUEST['task_type'] ?? '') == 'Yes') {
            $da = $_REQUEST['content'];
            $st = $_REQUEST['st'] ?? [];
            $custom_data1 = json_encode($st);
            $custom_data = json_encode($da);
            $er .= "check_list_s='" . mysqli_real_escape_string($db, $custom_data1) . "',";
            $er .= "content='" . mysqli_real_escape_string($db, $custom_data) . "',";
            if (isset($_SESSION['old_content']) && isset($_POST['content'])) {
                $is_diff = array_diff($_POST['content'], $_SESSION['old_content']);
                if ($is_diff) {
                    $task_log_c .= "<strong> Task Details: </strong>" . "task details has been changed";
                }
                unset($_SESSION['old_content']);
            }
            $task_details_email = implode(",", $da);
        } else {
            $er .= "content='" . mysqli_real_escape_string($db, $_REQUEST['content']) . "',";
            if (($_REQUEST['content'] ?? '') != ($_REQUEST['old_content'] ?? '')) {
                $task_log_c .= "<strong> Task Details: </strong>" . "task details has been changed";
            }
            $task_details_email = $_REQUEST['content'] ?? '';
        }
    }

    // Status
    $task_status = '';
    if (isset($_REQUEST['status'])) {
        $er .= "status='" . mysqli_real_escape_string($db, $_REQUEST['status']) . "',";
        $current_date = date("Y-m-d H:i:s");
        $er .= "task_update_at='" . $current_date . "',";
        if (($_REQUEST['status'] ?? '') != ($_REQUEST['old_status'] ?? '')) {
            $task_log_c .= "<strong> status change : </strong>" . ($_REQUEST['old_status'] ?? '') . " To " . $_REQUEST['status'] . "<br>";
            if ($_REQUEST['status'] == 'Completed') {
                $current_dates = date("Y-m-d H:i:s");
                $er .= "completed_date='" . $current_dates . "',";
            }
        }
        $task_status = $_REQUEST['status'];
    }

    // Category, customer
    if (isset($_REQUEST['category'])) {
        $er .= "category='" . mysqli_real_escape_string($db, $_REQUEST['category']) . "',";
        if (($_REQUEST['old_category'] ?? '') != $_REQUEST['category']) {
            $task_log_c .= "<strong> Category : </strong>" . ($_REQUEST['old_category'] ?? '') . " <b>To</b> " . $_REQUEST['category'] . "<br>";
        }
    }
    if (isset($_REQUEST['Customer'])) {
        $er .= "cust_id='" . mysqli_real_escape_string($db, $_REQUEST['Customer']) . "',";
    }

    // Assignee list handling
    $assignee_id = '';
    $user_list = '';
    if (isset($_REQUEST['Assignee'])) {
        $assignee_id = implode(",", $_REQUEST['Assignee']);
        $er .= "emp_id='" . mysqli_real_escape_string($db, $assignee_id) . "',";

        if (is_array($_REQUEST['Assignee'])) {
            $names_arr = [];
            foreach ($_REQUEST['Assignee'] as $value) {
                // use cached map first
                $emp_name = array_search($value, $emp_array);
                if ($emp_name === false) {
                    // fallback to user_cache
                    $emp_name = isset($user_cache[$value]) ? $user_cache[$value]['name'] : '';
                }
                $names_arr[] = $emp_name;
            }
            $user_list = rtrim(implode(",", $names_arr), ",");
        }

        // Log assignee change
        if ($assignee_id != ($_REQUEST['old_assignee'] ?? '')) {
            $task_log_c .= "<strong> Assignee Name change : </strong>" . ($old_employee_names_str ?: ($_REQUEST['old_assignee'] ?? '')) . " <b>To</b> " . $user_list . "<br>";
            $task_log_c .= "<strong> New Assignee Name: </strong>" . $user_list . "<br>";
        }
    }

    // Deadline / com_data
    $deadline = '';
    if (isset($_REQUEST['com_date'])) {
        $er .= "com_date='" . mysqli_real_escape_string($db, $_REQUEST['com_date']) . "',";
        if (($_REQUEST['old_com_date'] ?? '') != $_REQUEST['com_date']) {
            $task_log_c .= "<strong> Deadline change : </strong>" . ($_REQUEST['old_com_date'] ?? '') . " To " . $_REQUEST['com_date'];
        }
    }
    if (($_REQUEST['com_data'] ?? '') != '') {
        $er .= "com_data='" . mysqli_real_escape_string($db, date('Y-m-d H:i:s', strtotime($_REQUEST['com_data']))) . "',";
        if (($_REQUEST['com_date'] ?? '') == 'Custom Date') {
            $task_log_c .= "<strong> Date: </strong>" . $_REQUEST['com_data'];
        }
        $deadline = date('Y-m-d H:i:s', strtotime($_REQUEST['com_data']));
    } else {
        $deadline = $_REQUEST['old_com_date'] ?? '';
    }

    // some helper vars
    $ta_h = trim(strip_tags($task_headline));
    $created_by = $_SESSION['user_id'] ?? '';
    $deadline_Date = $deadline;

    // ticket_id and redirect_url
    $ticket_id = '';
    if (isset($_REQUEST['ticket_id']) && $_REQUEST['ticket_id'] != '') {
        $ticket_id = mysqli_real_escape_string($db, $_REQUEST['ticket_id']);
        $task_log_c .= "<strong> Ticket ID: </strong>" . $ticket_id;
    }
    $redirect_url = (isset($_REQUEST['redirect_url']) && $_REQUEST['redirect_url'] != '') ? $_REQUEST['redirect_url'] : "all_task";

    if (!empty($task_log_c)) {
        $task_log_c .= "<strong> Updated By Name: </strong>" . ($_SESSION['user_name'] ?? '');
        $task_log_c1 .= "<strong>Update Task</strong><br>" . $task_log_c;
    }

    // ---------- File handling: check file once ----------
    $task_file = '';
    if (isset($_FILES["task_file"]) && !empty($_FILES["task_file"]["tmp_name"])) {
        $image_info = @getimagesize($_FILES["task_file"]["tmp_name"]);
        if ($image_info !== false) {
            $imageFileType = pathinfo($_FILES["task_file"]["name"], PATHINFO_EXTENSION);
            $upload_file = $target_dir . $img_name . "." . $imageFileType;
            $task_file = $img_name . "." . $imageFileType;
            // size check
            if ($_FILES["task_file"]["size"] > 500000) {
                echo "<script>alert('Sorry, your file is too large.');</script>";
                $uploadOk = 0;
            }
        } else {
            // Not an image but file exists — keep original behavior: treat as upload attempt
            $imageFileType = pathinfo($_FILES["task_file"]["name"], PATHINFO_EXTENSION);
            $upload_file = $target_dir . $img_name . "." . $imageFileType;
            $task_file = $img_name . "." . $imageFileType;
        }
    }

    // ---------- Start Transaction: update, insert comment, insert log ----------
    mysqli_begin_transaction($db);
    try {
        // if file upload valid and present, move and add field to $er
        if (!empty($task_file) && $uploadOk == 1 && isset($_FILES["task_file"]) && !empty($_FILES["task_file"]["tmp_name"])) {
            if (!move_uploaded_file($_FILES["task_file"]["tmp_name"], $upload_file)) {
                // treat upload failure as exception (keeps original feedback)
                throw new Exception("Sorry, there was an error uploading your file.");
            }
            $er .= "task_file='" . mysqli_real_escape_string($db, $task_file) . "',";
        }

        // Build final update query (trim trailing comma)
        $ddadr = rtrim($er, ',');
        $update_sql = "UPDATE `task_content` SET {$ddadr} , company_id='{$company_id}' WHERE company_id='{$company_id}' AND sno='" . mysqli_real_escape_string($db, $sno) . "'";
        mysqli_query($db, $update_sql) or die(mysqli_error($db));

        // Insert comment
        $insert_comment_sql = "INSERT INTO task_comment_details (task_id, comment_user_id, comments, created_at) VALUES ('" .
            mysqli_real_escape_string($db, $sno) . "', '" .
            mysqli_real_escape_string($db, $_SESSION['user_sno']) . "', '" .
            mysqli_real_escape_string($db, $_REQUEST['comment']) . "', NOW())";
        mysqli_query($db, $insert_comment_sql) or die(mysqli_error($db));

        // Insert task_log if required
        if (!empty($task_log_c1)) {
            $er2 .= "task_comment='" . mysqli_real_escape_string($db, $task_log_c1) . "',";
        }
        $ddadr_log = "task_id='" . mysqli_real_escape_string($db, $sno) . "', assignee_id='" . mysqli_real_escape_string($db, $assignee_id) . "', update_by = '" . mysqli_real_escape_string($db, $_SESSION['user_sno']) . "', " . $er2 . "company_id='" . $company_id . "'";
        if (!empty($task_log_c1)) {
            $log_query = "INSERT INTO `task_log` SET $ddadr_log";
            mysqli_query($db, $log_query) or die(mysqli_error($db));
        }

        // Commit DB changes
        mysqli_commit($db);
    } catch (Exception $e) {
        mysqli_rollback($db);
        // preserve behavior: show alert for upload or DB failures
        echo "<script>alert('Error: " . addslashes($e->getMessage()) . "'); window.location='task_list.php?p=1';</script>";
        exit;
    }

    // ---------- After commit: Notifications (WhatsApp & Email) ----------
    // Prepare creator name once
    $getnameu = null;
    if (!empty($created_by)) {
        $qry_uname = "SELECT name FROM user WHERE userid='" . mysqli_real_escape_string($db, $created_by) . "' LIMIT 1";
        $getnameu = fetch_one($db, $qry_uname);
    }

    // For each assignee, send WhatsApp & Email using pre-fetched templates and map
    foreach ($_REQUEST['Assignee'] as $value) {
        $print_deta = $assignees_detail_map[$value] ?? ($user_cache[$value] ?? null);
        if (!$print_deta) continue; // safety

        // Build message replacements only once per assignee
        $replacements = [
            '#assignee_name' => $print_deta['name'] ?? '',
            '#creator_name'  => $getnameu['name'] ?? '',
            '#create_date'   => $rowre_get_data['add_date'] ?? '',
            '#task_id'       => $sno,
            '#task_headline' => $ta_h,
            '#update_by'     => $getnameu['name'] ?? '',
            '#status'        => $task_status ?? '',
            '#deadline'      => $deadline_Date ?? '',
            '#message'       => trim(strip_tags($_REQUEST['comment'] ?? '-'))
        ];

        // WhatsApp
        if ($row_info['task_wttsup'] ?? ($setting_row['task_wttsup'] ?? '') == 'Yes') {
            // use fetched $row_chk
            $messages = $row_chk['content'] ?? '';
            if ($messages !== '') {
                $messages = str_replace(array_keys($replacements), array_values($replacements), $messages);
            }

            $mobile = $print_deta['mobile'] ?? '';
            $template_name = $row_chk['template_name'] ?? '';
            $type = $row_chk['type'] ?? '';

            // original logic: send_whatsapp_msg
            send_whatsapp_msg($mobile, $template_name, $type, $messages);
        }

        // Email: use pre-fetched $res_email_temp
        if (($setting_row["email_alert_sup"] ?? 0) == 1 && ($setting_row["email_alert_user"] ?? 0) == 1) {
            $from_name = $setting_row["sender_email_name"] ?? '';
            $from_email = $setting_row["sender_email"] ?? '';

            $email_messages = $res_email_temp['content'] ?? '';
            // replace placeholders in email template using same mapping
            $email_messages = str_replace(array_keys($replacements), array_values($replacements), $email_messages);

            $subject = $res_email_temp['subject'] ?? ('Task Id-' . $sno . ' # ' . $task_headline);
            $to_email = $print_deta['email'] ?? '';

            // call the existing mail API wrapper
            leadofy_mail_api(
                "YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=",
                $subject,
                $to_email,
                "1",
                $email_messages,
                "#",
                $from_name,
                $from_email
            );
        }
    } // end foreach assignee

    // ---------- Google Tasks integration (kept same) ----------
    // iterate over assignees again for google tasks updates/insert
    $emp_code_arr = $_REQUEST["Assignee"];
	/*
    foreach ($emp_code_arr as $value) {
        $title = $_REQUEST["task"];
        $content = $_REQUEST["content"] ?? '';
        $d = (!empty($_REQUEST["com_data"])) ? $_REQUEST["com_data"] : date("Y-m-d");
        $d = date("Y-m-d", strtotime($d));

        $qrytrans = "SELECT * FROM `tbl_googel_task_id` WHERE user_id = '" . intval($value) . "'";
        $rstr = mysqli_query($db, $qrytrans) or die(mysqli_error($db));
        $rst = mysqli_fetch_assoc($rstr);
        if ($rst) {
            $url = "http://wasms2.leadofy.com/google/update_googel_task.php";
            $postData = [
                "id" => $value,
                "title" => $title,
                "content" => $content,
                "datet" => $d,
                "googel_task_id" => $rst['googel_task_id'],
                "google_task_list_id" => $rst['google_task_list_id']
            ];
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
            $response = curl_exec($ch);
            if (curl_errno($ch)) {
                // keep original behavior (echo cURL error)
                echo "cURL error: " . curl_error($ch);
            }
            curl_close($ch);
            $data = json_decode($response);
        } else {
            $url = "http://wasms2.leadofy.com/google/index.php";
            $postData = [
                "id" => $value,
                "title" => $title,
                "content" => $content,
                "datet" => $d,
            ];
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
            $response = curl_exec($ch);
            if (curl_errno($ch)) {
                echo "cURL error: " . curl_error($ch);
            }
            curl_close($ch);
            $data = json_decode($response);

            $tasklistId = $data->tasklistId ?? null;
            $googel_task_id = $data->task_id ?? null;

            if ($tasklistId) {
                $query = "INSERT INTO tbl_googel_task_id SET google_task_list_id='" . mysqli_real_escape_string($db, $tasklistId) . "',
                          googel_task_id='" . mysqli_real_escape_string($db, $googel_task_id) . "',
                          task_id='" . mysqli_real_escape_string($db, $sno) . "',
                          user_id='" . mysqli_real_escape_string($db, $value) . "',
                          status=0";
                mysqli_query($db, $query) or die(mysqli_error($db));
            }
        }
    }*/ 

    // Finalize: success and redirect preserved
    $_SESSION['success'] = "Task is Updated successfully";
    if (isset($_REQUEST['s_id']) && $_REQUEST['s_id'] != '') {
        header("Location:" . SITE_URL . 'task/' . $redirect_url . '.php?p=1&s_id=' . $_REQUEST['s_id']);
        exit;
    } else if (isset($_REQUEST['u_s_id']) && $_REQUEST['u_s_id'] != '') {
        header("Location:" . SITE_URL . 'task/' . $redirect_url . '.php?p=1&s_id=' . $_REQUEST['u_s_id']);
        exit;
    }
    header("Location:" . SITE_URL . 'task/' . $redirect_url . '.php?p=1');
    exit;
}
?>
