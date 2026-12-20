<?php
date_default_timezone_set('Asia/Calcutta');
session_start();
ignore_user_abort(true);
include_once('config.php');
//    if ($val==1)
//    {
        header("Content-Type: application/json;charset=utf-8");
        
        $check_priority = $_REQUEST['username'];
    if($check_priority){
        $qrytrans="select * from user where userid='".$check_priority."'";
        $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db)); 
        $num=  mysql_num_rows($rstrans);

        if ($num==0)
        {
            $json =array('priority'=>'TRUE','priority_msg'=>'User ID is Available');
        }
        else{
            $json =array('priority'=>'FALSE','priority_msg'=>'User ID is Already Taken');
        } 
    }
 if(!empty($json)){
    echo json_encode($json);     
}else{
     $json =array('priority'=>'FALSE','priority_msg'=>'Invalid code');
    echo json_encode($json); 
}
//    }
?>

