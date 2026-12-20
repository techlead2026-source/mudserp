<?php 
//$key = md5(microtime().rand());
//echo $key;

/********************************
* Start function for sending sms
********************************/
function sendsms_api($number,$msg)
{
global $sms_api;
$api=$sms_api;//set your api here
//echo $api."<br>";
//$domain="smsby2.in";//set your domain here
global $userid;
$username=$userid;//set your username here
//echo $username."<br>";
global $pswd;
$password=$pswd;//set your password here
//echo $password."<br>";
//$route="T";//set your route here
global $senderid;
$sender=$senderid;//set your sender id here
//echo $sender."<br>";

$number = urlencode($number);
//echo $number."<br>";
$msg = urlencode($msg);
//echo $msg."<br>";

$api = str_replace("[@username]",$username,$api);
//echo $api."<br>";
$api = str_replace("[@password]",$password,$api);
//echo $api."<br>";
$api = str_replace("[@sender]",$sender,$api);
//echo $api."<br>";
$api = str_replace("[@number]",$number,$api);
//echo $api."<br>";
$api = str_replace("[@msg]",$msg,$api);

  $url=$api;
$aa=file_get_contents($url);
}
/********************************
* Stop function for sending sms
********************************/
require_once('../../config.php');
 header("Content-Type: application/json;charset=utf-8"); 
 // Connects to your Database 
 
$userid=$_REQUEST['userid'];
$emp_id=$_REQUEST['emp_id'];
$apikey=$_REQUEST['apikey'];
$date = date('Y-m-d');

$check = mysql_query("SELECT * FROM user WHERE userid='".mysql_real_escape_string($userid)."' and apikey='".mysql_real_escape_string($apikey)."' limit 0,1")or die(mysql_error());
$check2 = mysql_num_rows($check);
if ($check2 == 0) {
 echo json_encode(array('title'=>'Invalid Authentication','msg'=>"invalid",'company_id'=>'','company'=>''));
}
else{
    while($info = mysql_fetch_array( $check )) 	
    {
        $qrytypep="select * from products where category='".$_REQUEST['product']."' and company='".$info['company']."'";
//        echo $qrytypep="select * from products where product='".$_REQUEST['product']."' and company='".$info['company']."'";
        $rstypep = mysql_query($qrytypep) or die (mysql_error($db));
        $rowtypep = mysql_num_rows($rstypep);

//        echo $qrytypes="select * from services where service='".$_REQUEST['product']."' and company='".$info['company']."'";
         $qrytypes="select * from services where category='".$_REQUEST['product']."' and company='".$info['company']."'";
        $rstypes = mysql_query($qrytypes) or die (mysql_error($db));
        $rowtypes = mysql_num_rows($rstypes);
        if($rowtypep != 0)
        {
            $type='Product';
        }
        elseif($rowtypes != 0)
        {
            $type='Service';
        }
        $qryuser="select * from user where userid='".$emp_id."' and company='".$info['company']."'";
      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
      $rowuser = mysql_fetch_assoc($rsuser);
        $mobile=$_REQUEST['mobile'];
        $mobile = substr($mobile, -10);
//        echo $_REQUEST['reporting_date']."KKR";
        $p_date = date('Y-m-d',strtotime($_REQUEST['reporting_date']));
        $s_date='';
        if($_REQUEST['next_follow_date']){
            $s_date = date('Y-m-d',strtotime($_REQUEST['next_follow_date'])); 
        }else{
            $s_date = date('Y-m-d'); 
        }
        $last_update =date('Y-m-d H:i:s');
       
 $query1="insert into lead_info (lead_company,person_name,lead_adder,assign_to,contact,email,date,product,product_s,product_ss,source,status,next_call,address,company,last_update) 
	values ('".mysql_real_escape_string($_REQUEST['lead_company'])."','".mysql_real_escape_string($_REQUEST['person_name'])."','".$rowuser['name']."','".$rowuser['name']."',
		'".mysql_real_escape_string($mobile)."' ,'".mysql_real_escape_string($_REQUEST['email'])."','".mysql_real_escape_string($p_date)."','".mysql_real_escape_string($_REQUEST['product'])."','".mysql_real_escape_string($_REQUEST['sub_product'])."','".mysql_real_escape_string($type)."',
		'".mysql_real_escape_string($_REQUEST['source'])."' ,'".mysql_real_escape_string($_REQUEST['status'])."','".mysql_real_escape_string($s_date)."','".mysql_real_escape_string($_REQUEST['address'])."','".$info['company']."','".$last_update."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
     if($_REQUEST['status']=='Converted')
{
	$queryck="select * from customer where name= '".mysql_real_escape_string($_REQUEST['lead_company'])."' and company='".$info['company']."'";
$rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
 $num=  mysql_num_rows($rstrans);
//echo $_POST['lead_company']."pks1";
//echo $_POST['lead_company']."pks";
        if ($num==0 && $_REQUEST['lead_company']!='' && $_REQUEST['lead_company']!=' ')
        {	 

            $qry_email="select * from customer where email='".$_REQUEST['email']."'";
           $rs_email=mysql_query($qry_email, $db);
             $num_email=mysql_num_rows($rs_email);
           if($num_email==0)
           {   
               $query1="insert into customer (name,userid,adder,converter,contact,email,address,source,company,company_id) 
                   values ('".mysql_real_escape_string($_REQUEST['lead_company'])."','".mysql_real_escape_string($_REQUEST['person_name'])."','".$emp_id."','".$emp_id."',
                           '".mysql_real_escape_string($mobile)."' ,'".mysql_real_escape_string($_REQUEST['email'])."','".mysql_real_escape_string($_REQUEST['address'])."','".mysql_real_escape_string($_REQUEST['source'])."','".$info['company']."','".$info['company_id']."')";
           $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
           }
        }   
    }
      
        echo json_encode(array('title'=>'Lead Add Successfully','msg'=>"valid",'company_id'=>$info['company_id'],'company'=>$info['company']));

    }
  }


 ?>