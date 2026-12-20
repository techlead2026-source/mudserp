<?php

include_once('../config.php');

header('Content-Type: application/json');

date_default_timezone_set('Asia/Kolkata');

/* =========================================================
   GET REQUEST
========================================================= */

$request = file_get_contents('php://input');

/* Save complete request */
file_put_contents('request.log', $request);

/* Decode JSON */
$data = json_decode($request);

if (!$data) {
    echo json_encode(array(
        'status' => false,
        'message' => 'Invalid JSON request'
    ));
    exit;
}

/* =========================================================
   CHECK MESSAGE TYPE
========================================================= */

if (!isset($data->type) || $data->type != 'message_received') {
    echo json_encode(array(
        'status' => false,
        'message' => 'Invalid message type'
    ));
    exit;
}

/* =========================================================
   CHECK DATA
========================================================= */

if (!isset($data->data)) {
    echo json_encode(array(
        'status' => false,
        'message' => 'Data object not found'
    ));
    exit;
}

/* =========================================================
   CUSTOMER DATA
========================================================= */

$p = '';

if (isset($data->data->customer->phone_number)) {
    $p = $data->data->customer->phone_number;
}

if (empty($p)) {
    echo json_encode(array(
        'status' => false,
        'message' => 'Phone number not found'
    ));
    exit;
}

$contact_10 = substr($p, -10);

/* =========================================================
   MESSAGE DATA
========================================================= */

$message = '';

if (isset($data->data->message->message)) {
    $message = $data->data->message->message;
}

/* =========================================================
   MEDIA
========================================================= */

$media_url = '';

if (
    isset($data->data->message->media_url) &&
    !empty($data->data->message->media_url)
) {
    $media_url = $data->data->message->media_url;
}

/* =========================================================
   OTHER MESSAGE DETAILS
========================================================= */

$message_id = '';

if (isset($data->data->message->id)) {
    $message_id = $data->data->message->id;
}

$message_type = '';

if (isset($data->data->message->message_content_type)) {
    $message_type = $data->data->message->message_content_type;
}

$channel_type = '';

if (isset($data->data->channel_type)) {
    $channel_type = $data->data->channel_type;
}

$my_date = date('Y-m-d H:i:s');


/* =========================================================
   DEBUG LOG
========================================================= */

// Uncomment if you want to check extracted values

/*
file_put_contents(
    'message-debug.log',
    "PHONE: ".$p."\n".
    "CONTACT: ".$contact_10."\n".
    "MESSAGE ID: ".$message_id."\n".
    "MESSAGE TYPE: ".$message_type."\n".
    "MESSAGE: ".$message."\n".
    "MEDIA: ".$media_url."\n".
    "CHANNEL: ".$channel_type."\n".
    "DATE: ".$my_date."\n\n",
    FILE_APPEND
);
*/


/* =========================================================
   YOUR EXISTING CODE STARTS HERE
========================================================= */

if ($data->type == "message_received") {

    $qrytransv = "
        SELECT *
        FROM lead_info
        WHERE contact LIKE '%".mysql_real_escape_string($contact_10, $db)."%'
        AND company = 'Muds Management Private Limited'
        ORDER BY sno DESC
        LIMIT 1
    ";

    $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
    $rowre = mysql_fetch_assoc($rstransv);


    if (empty($rowre)) {

        $category = 'Legal';
        $service = 'Recovery Of Shares';

        if (stripos($message, 'SME IPO') !== false) {
            $category = 'Corporate Laws';
            $service = 'SME IPO';
        }

        if (stripos($message, 'Food License') !== false) {
            $category = 'Corporate Laws';
            $service = 'FSSAI';
        }

        if (stripos($message, 'Posh') !== false) {
            $category = 'Corporate Laws';
            $service = 'POSH';
        }

        if (stripos($message, 'ESOP') !== false) {
            $category = 'Corporate Laws';
            $service = 'ESOP';
        }

        if (stripos($message, 'NGO') !== false) {
            $category = 'Corporate Laws';
            $service = 'NGO Registration';
        }

        if (stripos($message, 'BIS') !== false) {
            $category = 'Corporate Laws';
            $service = 'BIS Registration';
        }

        if (stripos($message, 'ROS B2B') !== false) {
            $category = 'Legal';
            $service = 'Broker ROS';
        }


        /* =====================================================
           ASSIGN EMPLOYEE
        ===================================================== */

        $source = 'Whatsapp';
        $today = date('Y-m-d');

        $service_sql = mysql_real_escape_string($service, $db);
        $source_sql = mysql_real_escape_string($source, $db);
	
	
		$assign_name = '';
		$emp_sno = 0;
		$lead_bal = 0;
		$rem_bal = 0;


		/*
		 * AUTO ASSIGN ONLY BETWEEN 10:30 AM AND 6:30 PM
		 */
		$current_time = date('H:i');

		if ($current_time >= '10:30' && $current_time <= '18:30') {
			$qry_maxid = "
				SELECT 
					a.Balance,
					a.id,
					a.emp_name
				FROM assign_lead_autoo a
				WHERE 
					a.product = '".$service_sql."'
					AND a.Source = '".$source_sql."'
					AND a.company_id = '527'
					AND a.Balance != 0
					AND EXISTS (
						SELECT 1
						FROM attendance att
						WHERE att.empid = a.emp_userid
						AND att.date = '".$today."'
						AND att.company_id = '527'
					)
				ORDER BY a.last_assigned ASC
				LIMIT 1
			";

			$rs_maxid = mysql_query($qry_maxid, $db)
				or die(mysql_error($db));

			$num_2 = mysql_num_rows($rs_maxid);

			$assign_name = '';
			$emp_sno = 0;
			$lead_bal = 0;
			$rem_bal = 0;

			if ($num_2 > 0) {

				$row_maxid = mysql_fetch_array($rs_maxid);

				$assign_name = $row_maxid['emp_name'];
				$lead_bal = $row_maxid['Balance'];
				$emp_sno = $row_maxid['id'];

				$rem_bal = $lead_bal - 1;
			}
		}

        if (empty($assign_name)) {
            $assign_name = 'MUDSEX003';
        }


        /* =====================================================
           INSERT LEAD
        ===================================================== */

        $p_sql = mysql_real_escape_string($p, $db);
        $category_sql = mysql_real_escape_string($category, $db);
        $service_sql = mysql_real_escape_string($service, $db);
        $assign_name_sql = mysql_real_escape_string($assign_name, $db);

        $query2 = "
            INSERT INTO lead_info
            (
                product_ss,
                product_s,
                product,
                company,
                source,
                assign_to,
                lead_adder,
                contact,
                status,
                date,
				assign_date
            )
            VALUES
            (
                'Service',
                '".$category_sql."',
                '".$service_sql."',
                'Muds Management Private Limited',
                'Whatsapp Lead',
                '".$assign_name_sql."',
                'Whatsapp',
                '".$p_sql."',
                'New Lead',
                '".$my_date."',
				NOW()
            )
        ";

        $rstrans2 = mysql_query($query2, $db)
            or die(mysql_error($db));


        /* =====================================================
           UPDATE ASSIGN BALANCE
        ===================================================== */

        if ($emp_sno) {

            $query_6 = "
                UPDATE assign_lead_autoo
                SET
                    Balance = '".$rem_bal."',
                    last_assigned = NOW()
                WHERE id = '".$emp_sno."'
            ";

            $rstrans = mysql_query($query_6, $db)
                or die(mysql_error($db));
        }


    } else {

        /* =====================================================
           EXISTING LEAD
        ===================================================== */

        $status = $rowre['status'];

        if (
            $status != 'Converted' &&
            $status != 'Agreement Prepared' &&
            $status != 'Payment Received' &&
            $status != 'New Lead' &&
            $status != 'In Discussion' &&
            $status != 'Follow Up' &&
            $status != 'Repeat New Lead' &&
            $status != 'Potential' &&
            $status != 'Process Started' &&
            $status != 'Duplicate Lead'
        ) {

            $qry_lead_update = "
                UPDATE lead_info
                SET
                    status = 'Repeat New Lead',
                    last_update = '".date('Y-m-d H:i:s')."',
                    date = '".date('Y-m-d')."'
                WHERE sno = '".$rowre['sno']."'
            ";

            $rstrans = mysql_query($qry_lead_update, $db)
                or die(mysql_error($db));
        }
    }


    /* =====================================================
       INSERT CHAT MESSAGE
    ===================================================== */

    $message_sql = mysql_real_escape_string($message, $db);
    $p_sql = mysql_real_escape_string($p, $db);
    $media_url_sql = mysql_real_escape_string($media_url, $db);

    $query2 = "
        INSERT INTO chat_bot
        (
            message,
            type,
            status,
            create_message,
            customer_id,
            file
        )
        VALUES
        (
            '".$message_sql."',
            '1',
            '0',
            '".$my_date."',
            '".$p_sql."',
            '".$media_url_sql."'
        )
    ";

    $rstrans2 = mysql_query($query2, $db)
        or die(mysql_error($db));


    if ($rstrans2) {

        echo json_encode(array(
            'status' => true,
            'message' => 'Submitted',
            'message_id' => $message_id,
            'phone' => $p
        ));

    } else {

        echo json_encode(array(
            'status' => false,
            'message' => 'Something went wrong'
        ));
    }


    /* Save raw webhook */
    file_put_contents(
        'tassssata-ivr.txt',
        $request
    );
}

?>