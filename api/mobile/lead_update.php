<?php 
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
        $s_date = date('Y-m-d',strtotime($_REQUEST['next_follow_date']));
 
        $qrylead_k="select * from lead_info where  sno='".$_REQUEST['lead_id']."' and company='".$info['company']."'";
        $rslead_k = mysql_query($qrylead_k) or die (mysql_error($db));
        $rowlead_k = mysql_fetch_assoc($rslead_k);
        if($_REQUEST['status'] != $rowlead_k['status']){
            $cnt_log="Lead status has been updated from ". $rowlead_k['status']."  to ".$_REQUEST['status'];
             $qryupdt1="insert into lead_logs_trans (visits,lead_id,user_id,comment,company) values ('".$_REQUEST['status']."','".$_REQUEST['lead_id']."','".$emp_id."','".$cnt_log."','".$info['company']."')";
              $rsupdt1 = mysql_query($qryupdt1) or die (mysql_error($db));  
        }
        if($s_date != $rowlead_k['next_call']){
            $cnt_log1 ="Next follow up date has been updated from ".$rowlead_k['next_call']." to ".$s_date;
             $qryupdt1_k="insert into lead_logs_trans (lead_id,user_id,comment,company) values ('".$_REQUEST['lead_id']."','".$emp_id."','".$cnt_log1."','".$info['company']."')";
            $rsupdt1_k = mysql_query($qryupdt1_k) or die (mysql_error($db));  
        }
        
$query1="update lead_info set lead_company='".mysql_real_escape_string($_REQUEST['lead_company'])."',"
        . " person_name='".mysql_real_escape_string($_REQUEST['person_name'])."', email='".mysql_real_escape_string($_REQUEST['email'])."',"
        . " dealsize='".mysql_real_escape_string($_REQUEST['dealsize'])."',"
        . " product='".mysql_real_escape_string($_REQUEST['sub_product'])."',"
        . " product_s='".mysql_real_escape_string($_REQUEST['product'])."', source='".mysql_real_escape_string($_REQUEST['source'])."',"
        . " status='".mysql_real_escape_string($_REQUEST['status'])."', next_call='".mysql_real_escape_string($s_date)."', date='".mysql_real_escape_string($p_date)."', address='".mysql_real_escape_string($_REQUEST['address'])."' where sno='".$_REQUEST['lead_id']."' and company='".$info['company']."'";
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
      
        echo json_encode(array('title'=>'Lead Update Successfully','msg'=>"valid",'company_id'=>$info['company_id'],'company'=>$info['company']));

    }
  }


 ?>