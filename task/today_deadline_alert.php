<?php 
include "chklogin.php";

$three_hours_later = date("Y-m-d H:i:s", strtotime('+3 hours'));
$six_hours_later = date("Y-m-d H:i:s", strtotime('+6 hours'));

$qrytra = "SELECT * FROM task_content 
           WHERE company_id='" . $_SESSION['company_id'] . "' 
           AND (com_data = '$three_hours_later' OR com_data = '$six_hours_later')";
$rstr = mysqli_query($db, $qrytra) or die(mysqli_error($db));

while ($rst = mysqli_fetch_assoc($rstr)) {
    $task_id = $rst['sno'];
    $emp_ids = $rst['emp_id'];
    $emp_code_array = explode(",", $emp_ids); 

   
    foreach ($emp_code_array as $emp_id) {
        $emp_id = trim($emp_id);

       
         $qry12 = "SELECT mobile, name FROM user WHERE sno = '$emp_id'"; 
        $get_em_detail = mysqli_query($db, $qry12) or die(mysqli_error($db));

        while ($all_det = mysqli_fetch_assoc($get_em_detail)) {
            $name = $all_det['name'];
            $mobile_no = $all_det['mobile'];

          
            $qry_chk = "SELECT * FROM whatsapp_template WHERE type = 'today_deadline_task' AND company_id = '" . $_SESSION['company_id'] . "'";
            $rs_chk = mysqli_query($db, $qry_chk) or die(mysqli_error($db));
            $row_chk = mysqli_fetch_assoc($rs_chk);

            if ($row_chk) {
                $type = $row_chk['type'];
                $messages = trim($row_chk['content']);
                $template_name = $row_chk['template_name'];

              
                $messages = str_replace('#assignee_name', $name, $messages);
                $messages = str_replace('#task_ids', $task_id, $messages);

               
                send_whatsapp_msg($mobile_no, $template_name, $type, $messages);
            }
        }
    }
}
?>
