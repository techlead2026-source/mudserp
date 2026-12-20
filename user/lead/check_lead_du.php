<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 mysql_* compat */
include_once('chklogin.php');     
//date_default_timezone_set('Asia/Calcutta');
//session_start();
//ignore_user_abort(true);
//$ht=$_SERVER['HTTP_HOST'];
//$iplp = gethostbyname($ht);
//$HOST = 'localhost';
//$USER = 'goodpickborg';
//$PASS = '***REDACTED***';
//$db = mysql_connect($HOST, $USER, $PASS) or die (mysql_error($db));
//mysql_select_db('goodpickborg', $db) or die (mysql_error($db));

header("Content-Type: application/json;charset=utf-8");   
$comp_name = $_REQUEST['comp_name'];
$mobile = $_REQUEST['mobile'];
$email = $_REQUEST['email'];
$mobile = substr($mobile, -10);
if($comp_name){
     $qrytrans="select * from lead_info where lead_company='".$comp_name."' and company='".$_SESSION['company']."'";
    $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db)); 
    $num=  mysql_num_rows($rstrans);
    if ($num==0)
    {
        $json =array('company'=>'TRUE','comp_msg'=>'Company Name is Available');
    }
    else{
        $json =array('company'=>'FALSE','comp_msg'=>'Company Name is Already Taken');
    } 
}
if($mobile){
    $qrytrans="select * from lead_info where contact like '%".$mobile."%' and company='".$_SESSION['company']."'";
    $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db)); 
    $num=  mysql_num_rows($rstrans);
    if ($num==0)
    {
        $json =array('mob'=>'TRUE','mob_msg'=>'Mobile Number is Available');
    }
    else{
        $json =array('mob'=>'FALSE','mob_msg'=>'Mobile Number is Already Registered');
    }
}
 
if($email){
    $qrytrans="select * from lead_info where email='".$email."' and company='".$_SESSION['company']."'";
    $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db)); 
    $num=  mysql_num_rows($rstrans);
    if ($num==0)
    {
          $json =array('email'=>'TRUE','email_msg'=>'Email ID is Available');
    }
    else{
        $json =array('email'=>'FALSE','email_msg'=>'Email ID is Already Registered');
    }
}
//print_r($json);
if(!empty($json)){
    echo json_encode($json);     
}else{
     $json =array('email'=>'FALSE','email_msg'=>'Invalid code');
    echo json_encode($json); 
}

