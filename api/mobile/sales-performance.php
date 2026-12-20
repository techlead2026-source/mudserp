<?php
require_once('../../config.php');
 header("Content-Type: application/json;charset=utf-8"); 
$company=$_REQUEST['company'];
$emp_id=$_REQUEST['emp_id'];
 $qryuser_34_q="select * from user where userid='".$emp_id."' and company='".$company."'";
$qryuser_34 = mysql_query($qryuser_34_q) or die (mysql_error($db));
$check4 = mysql_num_rows($qryuser_34);
if($check4 == 1){
    $qryuser_33_q="select * from user where level='admin' and userid='".$emp_id."' and company='".$company."'";
$qryuser_33 = mysql_query($qryuser_33_q) or die (mysql_error($db));
$check3 = mysql_num_rows($qryuser_33);
if ($check3 == 1) {
     $emp_d ='';
}else{
    $qryuser="select name from user where userid='".$emp_id."' and company='".$company."'";
      $rsuser1 = mysql_query($qryuser) or die (mysql_error($db));
      $rsuser = mysql_fetch_assoc($rsuser1);
	  $comp_id =  $rsuser['company_id'];
	  $userid = "'".$rsuser['name']."'";
	  $qryuser="select name from user where manager='".$rsuser['name']."' and company='".$company."'";
      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
      while($rowuser = mysql_fetch_array($rsuser))
	  {
	  $i=1;
	  $userid .= ','."'".$rowuser['name']."'";
	  if($i=1)
	  {
	  $manager2 = "'".$rowuser['name']."'";
	  }
	  else{
	  $manager2 .= ','."'".$rowuser['name']."'";
	  }
	  $i++;
	  }
        $rowuser_no = mysql_num_rows($rsuser);
	if(isset($manager2))
	  {
	  $qryuser1="select name from user where manager IN (".$manager2.") and company='".$company."'";
	  $rsuser1 = mysql_query($qryuser1) or die (mysql_error($db));
      while($rowuser1 = mysql_fetch_array($rsuser1))
	  {
	  $userid .= ','."'".$rowuser1['name']."'";
	  }
        }
 
    
     $emp_d ="assign_to IN (".$userid.") and";
}
$month_name =$_REQUEST['month_name']; 
if(!$month_name){
    $month_name =date('m');
}
$yesrs =$_REQUEST['years']; 
if(!$yesrs){
    $yesrs =date('Y');
}
$s_date = $yesrs."-".$month_name."-01";
//$e_date= date("Y-m-t", strtotime($s_date));
$e_date= date("Y-m-d");
    $a_sql ="SELECT * FROM lead_info WHERE  $emp_d   company='".mysql_real_escape_string($company)."' and (date(last_update) between '".$s_date."' and '".$e_date."')  group by lead_adder";
$check = mysql_query($a_sql)or die(mysql_error());
$check2 = mysql_num_rows($check);
if ($check2 == 0) {
    echo json_encode(array('title'=>'Invalid Authentication','msg'=>"invalid",'company_id'=>'','company'=>''));
}
else{	
     function all_sales_amt($all_cus,$company,$to_date,$from_date,$db)
    {
         $toal_amt=0;
          $all_cus = implode("','", $all_cus);
           $query = "select sum(total) as t_salesamt from sales where customer in ('$all_cus') and ";
          $query .= "(p_date between '".$to_date."' and '".$from_date."') and company='".$company."'";
//                                $cc_ser .= "(date between '".$s_date."' and '".$e_date."')";
//          echo $query;
        $rstrans_3 = mysql_query($query, $db) or die (mysql_error($db));
        while ($row_2 = mysql_fetch_array($rstrans_3))
        {
            $toal_amt = $row_2['t_salesamt'];
        }
//                                $toal_amt=0;
        if($toal_amt){
            return $toal_amt;
        }
        return 0;
    }
    function get_all_cust($lead_ad,$company,$db){
        $all_cus = array();
          $qrytrans="select * from customer where converter='".$lead_ad."' and company='".$company."' order by source";
        $rstrans_o = mysql_query($qrytrans, $db) or die (mysql_error($db));
        while ($row_o = mysql_fetch_array($rstrans_o))
        {
           $all_cus[] = $row_o['name'];
        }
        return $all_cus;
    }
    while($info = mysql_fetch_array( $check )) 	
    {
//        $lead_adder = $info['lead_adder']; 
        $assign_to = $info['assign_to']; 
        $a_sql_e ="SELECT * FROM lead_info WHERE company='".mysql_real_escape_string($company)."' and assign_to='".$assign_to."'  and (date(last_update) between '".$s_date."' and '".$e_date."') ";
        $check_e = mysql_query($a_sql_e)or die(mysql_error());
        $check2_e = mysql_num_rows($check_e);
        $a_sql_e1 ="SELECT * FROM lead_info WHERE status='Converted' and company='".mysql_real_escape_string($company)."' and assign_to='".$assign_to."'  and (date(last_update) between '".$s_date."' and '".$e_date."') ";
        $check_e1 = mysql_query($a_sql_e1)or die(mysql_error());
        $check2_e1 = mysql_num_rows($check_e1);
        
          $qryuser1="select * from user where name='".$lead_adder."' and company='".$company."'";
        $rsuser1 = mysql_query($qryuser1) or die (mysql_error($db));
        while($rowuser1 = mysql_fetch_array($rsuser1))
        {
            $userid = $rowuser1['sno'];
        }
        $target_data="Target Not Set";
          $query = "select * from emp_target where emp_id ='$userid' and month='$month_name' and Year='$yesrs' and company_id='".$comp_id."'";
        $rstrans_3 = mysql_query($query, $db) or die (mysql_error($db));
         $check2_e2 = mysql_num_rows($rstrans_3);
         if($check2_e2>0){
             while ($row_2 = mysql_fetch_array($rstrans_3))
                {
                    $target_data = $row_2['target_amt'];
                } 
         }
       $total_sales=0;
        $all_cus = get_all_cust($info['assign_to'],$company,$db);
        if($all_cus){
            $total_sales = all_sales_amt($all_cus,$company,$s_date,$e_date,$db); 

        }
        $data_d[] =array('Lead Converter'=>$assign_to,'Total Lead'=>$check2_e,'Converted Lead'=>$check2_e1,'Amount'=>$total_sales,'Sales Target'=>$target_data);
    } 
    echo json_encode($data_d);
}

}else{
    echo json_encode(array('title'=>'Invalid Authentication','msg'=>"invalid",'company_id'=>'','company'=>''));
}
 