<?php
date_default_timezone_set('Asia/Calcutta');
session_start();
ignore_user_abort(true);
include_once('config.php');
//    if ($val==1)
//    {
        header("Content-Type: application/json;charset=utf-8");
        $customer = $_REQUEST['customer'];
        if($customer){
            $table_name='customer_extra_info';
        }else{
            $table_name='add_extra_information';
        }
        $check_priority = $_REQUEST['check_priority'];
    if($check_priority){
        if(($check_priority>0)  && ($check_priority<16)){ 
            $qrytrans="select * from $table_name where col_order='".$check_priority."' and company_id='".$_SESSION['company_id']."'";
            $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db)); 
            $num=  mysql_num_rows($rstrans);

            if ($num==0)
            {
                $json =array('priority'=>'TRUE','priority_msg'=>'Priority is Available');
            }
            else{
                $json =array('priority'=>'FALSE','priority_msg'=>'Priority is Already Taken');
            } 
        }else{
            $json =array('priority'=>'FALSE','priority_msg'=>'Priority is Invalid'); 
        }
//        print_r($json);
    }
 if(!empty($json)){
    echo json_encode($json);     
}else{
     $json =array('priority'=>'FALSE','priority_msg'=>'Invalid code');
    echo json_encode($json); 
}
//    }
?>

