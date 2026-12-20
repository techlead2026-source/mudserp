<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);     


include 'chklogin.php';
    
    if ($val==1)
    {
        $dir=$_SERVER["DOCUMENT_ROOT"]."/task_manage/";
        $task_sno = base64_decode($_REQUEST['sno']);
        $qrytransv="select * from task_content where sno='$task_sno' and  company_id='".$_SESSION['company_id']."'"; //task_category
        $rstransv = mysqli_query($conn,$qrytransv) or die (mysqli_error($conn));
        $rowre = mysqli_fetch_assoc($rstransv); 

        if($rowre){
            $task_file =  $rowre['task_file'];
            if($task_file){
               unlink($dir.'/'.$task_file);  
            }

                    $qrytrans =
                        "Select * from `tbl_googel_task_id` where task_id = '" .
                        $task_sno .
                        "'  ";
                    ($rstr = mysqli_query($conn,$qrytrans)) or
                        die(mysqli_error($conn));
                    while ($rst = mysqli_fetch_assoc($rstr)) {


                        $url = "http://wasms2.leadofy.com/google/delet_googel_task.php";
                        $postData = [
                            "id" => $rst['user_id'],
                            "googel_task_id" => $rst['googel_task_id'],
                            "google_task_list_id" => $rst['google_task_list_id']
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

                        $inv_task="delete from tbl_googel_task_id where sno='".$rst['sno']."' "; // tbl_googel_task_id
                        $inv = mysqli_query($conn,$inv_task) or die (mysqli_error($conn));

                    }

             $inv_task="delete from task_content where sno='".$task_sno."' and company_id='".$_SESSION['company_id']."'";  //task_category
            $inv = mysqli_query($conn,$inv_task) or die (mysqli_error($conn));

            $task_log="delete from task_log where task_id='".$task_sno."' and company_id='".$_SESSION['company_id']."'";
            $task_log_re = mysqli_query($conn,$task_log) or die (mysqli_error($conn));

             $task_comment="delete from task_comment_details where task_id='".$task_sno."' ";
            $task_comment_re = mysqli_query($conn,$task_comment) or die (mysqli_error($conn));

            //$return["json"] = json_encode($return);
            $result['type'] = "success";
            // echo json_encode( $result  );
            //echo 'Deleted successfully.';
			
			visited(
    $_SERVER['REMOTE_ADDR'],
    'Deleted:Task Management/Deleted Task',
    $_SERVER['REQUEST_URI'],
    $_SERVER['HTTP_REFERER']
);

$redirect_url = !empty($_SERVER['HTTP_REFERER'])
    ? $_SERVER['HTTP_REFERER']
    : 'all_task.php?p=1';

echo "<script>
        alert('Task is deleted successfully');
        window.location = '$redirect_url';
      </script>";

        }
        else{
            $result['type'] = "error";
            echo json_encode( $result  );
            /*echo "<script>alert('Some Error Task is Not Deleted');"
                    . "window.location='task_list.php?p=1';"
                    . "</script>";*/
        }
    }