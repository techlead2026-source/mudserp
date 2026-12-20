
<?php require_once __DIR__.'/mysql_compat.php'; /* PHP8 mysql_* compat */
//include_once('chklogin.php');    
 header('Access-Control-Allow-Origin: *'); 
 header('Access-Control-Allow-Origin: http://goodpickborg.com/');

$origin = $_SERVER['HTTP_ORIGIN'];
$allowed_domains = [
    'http://goodpickborg.com',
    'http://www.goodpickborg.com',
    'https://www.goodpickborg.com', 
    'https://goodpickborg.com', 
];

if (in_array($origin, $allowed_domains)) {
    header('Access-Control-Allow-Origin: ' . $origin);
}

?>

<?php 
date_default_timezone_set('Asia/Calcutta');
session_start();
ignore_user_abort(true);
$ht=$_SERVER['HTTP_HOST'];
$iplp = gethostbyname($ht);
$HOST = 'localhost';
$USER = 'gsumer';
$PASS = 'Kp_Sumer@09876';
$db = mysql_connect($HOST, $USER, $PASS) or die (mysql_error($db));
mysql_select_db('mudsborg', $db) or die (mysql_error($db));

header("Content-Type: application/json;charset=utf-8");   
$comp_name = $_REQUEST['comp_name'];
$mobile = $_REQUEST['mobile'];
$email = $_REQUEST['email'];
$userid = $_REQUEST['userid'];
if($comp_name){
     $qrytrans="select * from user where company='".$comp_name."'";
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
    $qrytrans="select * from user where mobile='".$mobile."'";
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
if($userid){
    $qrytrans="select * from user where userid='".$userid."'";
    $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db)); 
    $num=  mysql_num_rows($rstrans);
    if ($num==0)
    {
         $json =array('userid'=>'TRUE','userid_msg'=>'UserID is Available');
    }
    else{
        $json =array('userid'=>'FALSE','userid_msg'=>'User ID is Already Taken');
    }
}
if($email){
    $qrytrans="select * from user where email='".$email."'";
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

