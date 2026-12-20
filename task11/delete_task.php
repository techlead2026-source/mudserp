<?php
include_once('chklogin.php');
    
    if ($val==1)
    {
        $dir=$_SERVER["DOCUMENT_ROOT"]."/task_manage/";
        $task_sno = base64_decode($_REQUEST['sno']);
        $qrytransv="select * from task_content where sno='$task_sno' and  company_id='".$_SESSION['company_id']."'"; //task_category
        $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
        $rowre = mysql_fetch_assoc($rstransv); 

        if($rowre){
            $task_file =  $rowre['task_file'];
            if($task_file){
               unlink($dir.'/'.$task_file);  
            }
            $inv_task="delete from task_content where sno='".$task_sno."' and company_id='".$_SESSION['company_id']."'"; //task_category
            $inv = mysql_query($inv_task, $db) or die (mysql_error($db));

            $task_log="delete from task_log where task_id='".$task_sno."' and company_id='".$_SESSION['company_id']."'";
            $task_log_re = mysql_query($task_log, $db) or die (mysql_error($db));

            $task_comment="delete from task_comment_details where task_id='".$task_sno."' ";
            $task_comment_re = mysql_query($task_comment, $db) or die (mysql_error($db));

            //$return["json"] = json_encode($return);
            $result['type'] = "success";
            echo json_encode( $result  );
            //echo 'Deleted successfully.';
            /*echo "<script>alert('Task is deleted successfully');"
                    . "window.location='task_list.php?p=1';"
                    . "</script>";*/
        }
        else{
            $result['type'] = "error";
            echo json_encode( $result  );
            /*echo "<script>alert('Some Error Task is Not Deleted');"
                    . "window.location='task_list.php?p=1';"
                    . "</script>";*/
        }
    }