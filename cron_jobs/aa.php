<?php 
include_once('../config.php');
// mysqli_set_charset($conn, 'utf8mb4'); 
// $date = date("Y-m-d", strtotime("-1 days"));


  ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);     
  
 // echo "string"; die;
  $qry_companies = "SELECT DISTINCT company_id 
                  FROM mudsborg_chat.chat_bot_queue 
                  ";

$rs_companies = mysqli_query($conn, $qry_companies);  

while ($row_company = mysqli_fetch_assoc($rs_companies)) {                     

    $company_id = $row_company['company_id'];

    /* ======================================
       STEP 1: LOCK records (processing = 1)
       ====================================== */
   $update = "
UPDATE mudsborg_chat.chat_bot_queue
SET processing = 1
WHERE company_id = '$company_id'
AND processing = 0
ORDER BY id
LIMIT 10";

mysqli_query($conn, $update) or die(mysqli_error($conn));

    /* ======================================
       STEP 2: FETCH ONLY locked records
       ====================================== */
     $qry_chatbot_queue = "
        SELECT * 
        FROM mudsborg_chat.chat_bot_queue
        WHERE company_id = '$company_id'
          AND processing = 1
        ORDER BY id
        LIMIT 10
    ";   

    $rs_chatbot_queue = mysqli_query($conn, $qry_chatbot_queue);

    while ($rowre_queue = mysqli_fetch_assoc($rs_chatbot_queue)) {
		
		

        $message       = $rowre_queue['message'];
        $type          = mysqli_real_escape_string($conn, $rowre_queue['chat_type']);
        $customer_id   = $rowre_queue['customer_id'];
        $template_name = mysqli_real_escape_string($conn, $rowre_queue['user_name']);
        $company_id    = mysqli_real_escape_string($conn, $rowre_queue['company_id']);
		
		//echo "hello"; die;
		
$message = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $message);
$message = str_replace(["\r\n", "\r", "\n"], "\n", $message);
		
		
		// echo "<pre>";
// print_r($message);
// die;

        // ✅ SEND WHATSAPP
        send_whatsapp_msg_stored(
            $customer_id,
            $template_name,
            $type,
            $message,
            $company_id
        );

        // ✅ DELETE after send
        $queue_id = $rowre_queue['id'];
        mysqli_query(
            $conn,
            "DELETE FROM mudsborg_chat.chat_bot_queue 
             WHERE id = '$queue_id'"
        );
    }
}



  die;


$qrytrans = "
    SELECT *
    FROM proforma_sales
    WHERE p_date = '2026-07-06'
    AND company = 'Muds Management Private Limited'
";

$rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));

while($rowtrans = mysql_fetch_assoc($rstrans))
{
    // Delete Invoice
    $invstrans = "
        DELETE FROM proforma_invoice
        WHERE invoice_no='".$rowtrans['invoice']."'
        AND invoice_to='".$rowtrans['customer']."'
        AND company='Muds Management Private Limited'
    ";
    mysql_query($invstrans, $db) or die(mysql_error($db));

    // Delete only cron_type = 1 records from proforma_pre
    $qry_salespre = "
        DELETE FROM proforma_pre
        WHERE session_id='".$rowtrans['session_id']."'
        AND maxid='".$rowtrans['maxid']."'
        AND customer='".$rowtrans['customer']."'
        AND company_id='527'
        AND cron_type='1'
    ";
    mysql_query($qry_salespre, $db) or die(mysql_error($db));

    // Delete Sales Record
    $qryDeleteSales = "
        DELETE FROM proforma_sales
        WHERE sno='".$rowtrans['sno']."'
        AND company='Muds Management Private Limited'
    ";
    mysql_query($qryDeleteSales, $db) or die(mysql_error($db));
}

// echo "<script>alert('Today's data deleted successfully');</script>";
// echo "<script>window.location='proforma_sales.php?p=1';</script>";
?>
	 

