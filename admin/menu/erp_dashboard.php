<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
	visited($_SERVER['REMOTE_ADDR'], 'Visited Main Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
		
	$tday=date("Y-m-d");
	$yday=date("Y-m-d",strtotime("-1 days"));


//Toal Lead Query----->
   $qry_leadconverted="select * from lead_info where status='Converted' and company='".$_SESSION['company']."'";
   $rs_leadconverted=mysql_query ($qry_leadconverted);
   $converted=mysql_num_rows ($rs_leadconverted); 
   
//Total Cutsomer Query---->

    $qry_cust="select * from customer where company='".$_SESSION['company']."'";
    $rs_cust=mysql_query ($qry_cust);
    $totalcust=mysql_num_rows ($rs_cust);
 
   
//Total Support Ticket Query---->
 
    $qry_support = "select * from support_tktdetails where company_id='".$_SESSION['company_id']."'";
    $rs_support = mysql_query ($qry_support);
    $totoltkt = mysql_num_rows ($rs_support);

     
//     ----------Start Total Receivable Payment------------------------------
//     $total_receivable_payment
    $cr_yr = date('Y');
//    $cr_yr= $cr_yr-2;
    $nxt_yr =$cr_yr+1;
    $st_fin_yr= $cr_yr."-04-01";
    $end_fin_yr= $nxt_yr."-03-31"; 
    $betwe = "p_date BETWEEN '".$st_fin_yr."' and '".$end_fin_yr."'";
         $qrytotal_receivable="select sum(total) as total_amt, sum(paid)+sum(tds) as rec_amt from sales where  company='".$_SESSION['company']."'";
//         $qrytotal_receivable="select sum(total) as total_amt, sum(paid)+sum(tds) as rec_amt from sales where  company='".$_SESSION['company']."' and ".$betwe;
//        echo $qrytotal_receivable="select sum(total) as total_amt, sum(paid)-sum(tds) as rec_amt from sales where p_date='".$st_fin_yr."' and month(p_date)='".$end_fin_yr."' and company='".$_SESSION['company']."'";
        $total_receivable = mysql_query($qrytotal_receivable, $db) or die (mysql_error($db));
        $result_rec= mysql_fetch_assoc($total_receivable);
//        echo $result_rec['total_amt'];
//        echo $result_rec['rec_amt'];
        $total_receivable_payment= $result_rec['total_amt'] - $result_rec['rec_amt'];
//     ----------End Total Receivable Payment------------------------------ 
//     ----------Start Sales Reports------------------------------
     if(isset($_POST['submit']))
	{
	 $yr = $_POST['e_year'];
	 $pyr = $_POST['s_year'];
	}
	else
	{
            $yr1 = date("Y");
            $month = date("m");

            if($month <= 3)
            {
                $pyr = $yr1 -1;
                $yr = $pyr+1;
            }
           elseif($month > 3)
           {
            $pyr = $yr1;
            $yr = $pyr +1;
           }
	} 
        //for bar gragh
        $graph_data = array();
        $yr_new =$yr;
  $yr_old =$yr_new-1;
	for($mo_num = 1;$mo_num<=12; $mo_num++)
        {
            if(($mo_num>=1)&&($mo_num<=3))
            {
              $yr_2o2 =$yr_new;  
            }
            else{
               $yr_2o2 =$yr_old;  
            }
            $qryjans="select sum(total) as jans, sum(paid) as jans1 from sales where year(p_date)='".$yr_2o2."' and month(p_date)='".$mo_num."' and company='".$_SESSION['company']."'";
            $rstjans = mysql_query($qryjans, $db) or die (mysql_error($db));
            $rowjans = mysql_fetch_assoc($rstjans);
//            echo "<br>";
//                 $qryjanp="select sum(total) as janp, sum(paid) as janp1 from purchase where year(p_date)='".$yr."' and month(p_date)='".$mo_num."' and company='".$_SESSION['company']."'";
//            $rstjanp = mysql_query($qryjanp, $db) or die (mysql_error($db));
//            $rowjanp = mysql_fetch_assoc($rstjanp);
//
//                 $qryjane="select sum(total) as jane from emp_expenses where year(date)='".$yr."' and month(date)='".$mo_num."' and company='".$_SESSION['company']."'";
//            $rstjane = mysql_query($qryjane, $db) or die (mysql_error($db));
//            $rowjane = mysql_fetch_assoc($rstjane);
//
//                 $qryjansl="select sum(payment) as jansl from salary where year(date)='".$yr."' and month(date)='".$mo_num."' and company='".$_SESSION['company']."'";
//            $rstjansl = mysql_query($qryjansl, $db) or die (mysql_error($db));
//            $rowjansl = mysql_fetch_assoc($rstjansl);
//
//                $qryjanb="select sum(payment) as janb, sum(paid) as janbr from borrowing where year(date)='".$yr."' and month(date)='".$mo_num."' and company='".$_SESSION['company']."'";
//          
//                $rstjanb = mysql_query($qryjanb, $db) or die (mysql_error($db));
//            $rowjanb = mysql_fetch_assoc($rstjanb);
//                $janpr2 = $rowjans['jans'] - $rowjanp['janp'] - $rowjane['jane'] - $rowjansl['jansl'];
                $janpr2 = $rowjans['jans'] ;
              $graph_data[] = $janpr2; 
        } 
	 
//     ---------End Sales Reports------------------------------
//     ---------Start Leads Reports------------------------------
        
    if(isset($_POST['submit1']))
	{
	$yer = $_POST['year1'];		 
	}
	else
	{
	$yer = date("Y");
	} 
	// for($mo_num1 = 1;$mo_num1<=12; $mo_num1++)
 //        {
            
 //             $qryleads="select count(sno) as total_leads from lead_info where year(date)='".$yer."' and month(date)='".$mo_num1."' and company='".$_SESSION['company']."'";
 //            $qryleadscon="select count(sno) as converted_leads from lead_info where `status` =  'Converted' and year(date)='".$yer."' and month(date)='".$mo_num1."' and company='".$_SESSION['company']."'";
 //            $rstleads= mysql_query($qryleads, $db) or die (mysql_error($db));
 //            $rowleads = mysql_fetch_assoc($rstleads); 
 //                $leads2 = $rowleads['total_leads'] ;
 //              $total_leads[] = $leads2; 
 //            $rsleadscon= mysql_query($qryleadscon, $db) or die (mysql_error($db));
 //            $rowconleads = mysql_fetch_assoc($rsleadscon); 
 //                $con_leads = $rowconleads['converted_leads'] ;
 //              $converted_leads[] = $con_leads; 
 //        } 
//     ---------End Leads Reports------------------------------
//     ---------Start Customer Performance Report------------------------------
        
 //    if(isset($_POST['submit2']))
	// {
	// $yer2 = $_POST['year2'];		 
	// }
	// else
	// {
	// $yer2 = date("Y");
	// } 
//          $sa_query = "SELECT DISTINCT (customer) FROM  `sales` where year(p_date)='".$yer2."' and company='".$_SESSION['company']."'";
//         $r_sales = mysql_query($sa_query, $db) or die (mysql_error($db));
//         while ($row_customer = mysql_fetch_array($r_sales)) {
//            $customer[] = $row_customer['customer'];
//         }
//         foreach($customer as $customer_name)
//         {
//             $customer_sales_query = "SELECT sum(total) as total_sales FROM  `sales` where year(p_date)='".$yer2."' and customer='".mysql_real_escape_string($customer_name)."' and company='".$_SESSION['company']."'";            
//            $c_sales= mysql_query($customer_sales_query, $db) or die (mysql_error($db));
//             $customer_sales = mysql_fetch_assoc($c_sales); 
//             $total_sales[] = $customer_sales['total_sales'] ;
//         }
         
// //        print_r($customer);
// //        print_r($total_sales);
//          $ab = max($total_sales); 
//	 
//     ---------End Customer Performance Report------------------------------
//     ---------Start Ticket Performance Report------------------------------
        
    if(isset($_POST['submit3']))
	{
	$yer3 = $_POST['year3'];		 
	}
	else
	{
	$yer3 = date("Y");
	} 
           $tkt_query = "SELECT DISTINCT (status) FROM  `support_tktdetails` where year(date)='".$yer3."' and company_id='".$_SESSION['company_id']."'";
        $tkt_status1= mysql_query($tkt_query, $db) or die (mysql_error($db));
        while ($row_tkt = mysql_fetch_array($tkt_status1)) {
           $tkt_status[] = $row_tkt['status'];
        }
        foreach($tkt_status as $tkt)
        {
           $tkt_status_query = "SELECT count(tkt_id) as total_tkt FROM  `support_tktdetails` where year(date)='".$yer3."' and status='$tkt' and company_id='".$_SESSION['company_id']."'";            
           $tkt_cnt= mysql_query($tkt_status_query, $db) or die (mysql_error($db));
            $tkt_cnt_val = mysql_fetch_assoc($tkt_cnt); 
            $total_tkt[] = $tkt_cnt_val['total_tkt'] ;
        }
         
//        print_r($tkt_status);
//        print_r($total_tkt); 
//	 
//     ---------End Ticket Performance Report------------------------------
   /*                                                                                 
	
	//accounts queries
	  $qrysales_t = "select sum(total) as total, sum(od) as od from sales where p_date ='".$tday."' and company='".$_SESSION['company']."'";
      $rssales_t = mysql_query($qrysales_t) or die (mysql_error($db));
      $rowsales_t = mysql_fetch_assoc($rssales_t);
	  
	  $qrysales_y = "select sum(total) as total, sum(od) as od from sales where p_date ='".$yday."' and company='".$_SESSION['company']."'";
      $rssales_y = mysql_query($qrysales_y) or die (mysql_error($db));
      $rowsales_y = mysql_fetch_assoc($rssales_y);
	 	 
		 
	  $qrybank_t = "select sum(credit) as credit, sum(debit) as debit from bank_trans where date ='".$tday."' and company='".$_SESSION['company']."'";
      $rsbank_t = mysql_query($qrybank_t) or die (mysql_error($db));
      $rowbank_t = mysql_fetch_assoc($rsbank_t);
	  
	  $qrybank_y = "select sum(credit) as credit, sum(debit) as debit from bank_trans where date ='".$yday."' and company='".$_SESSION['company']."'";
      $rsbank_y = mysql_query($qrybank_y) or die (mysql_error($db));
      $rowbank_y = mysql_fetch_assoc($rsbank_y);
	  
	  
	  $qrysalary_t = "select sum(nsc) as salary from salary where date ='".$tday."' and company='".$_SESSION['company']."'";
      $rssalary_t = mysql_query($qrysalary_t) or die (mysql_error($db));
      $rowsalary_t = mysql_fetch_assoc($rssalary_t);
	  
	  $qrysalary_y = "select sum(nsc) as salary from salary where date ='".$yday."' and company='".$_SESSION['company']."'";
      $rssalary_y = mysql_query($qrysalary_y) or die (mysql_error($db));
      $rowsalary_y = mysql_fetch_assoc($rssalary_y);
	  
	  
	  $qryexpense_t = "select sum(total) as expense from emp_expenses where date ='".$tday."' and company='".$_SESSION['company']."'";
      $rsexpense_t = mysql_query($qryexpense_t) or die (mysql_error($db));
      $rowexpense_t = mysql_fetch_assoc($rsexpense_t);
	  
	  $qryexpense_y = "select sum(total) as expense from emp_expenses where date ='".$yday."' and company='".$_SESSION['company']."'";
      $rsexpense_y = mysql_query($qryexpense_y) or die (mysql_error($db));
      $rowexpense_y = mysql_fetch_assoc($rsexpense_y);
	  
	  
	//lead queries


	  $qrynew_lt = "select * from lead_info where date ='".$tday."' and company='".$_SESSION['company']."'";
      $rsnew_lt = mysql_query($qrynew_lt) or die (mysql_error($db));
      $rownew_lt = mysql_num_rows($rsnew_lt);

       
	  $qrynew_ly = "select * from lead_info where date ='".$yday."' and company='".$_SESSION['company']."'";
      $rsnew_ly = mysql_query($qrynew_ly) or die (mysql_error($db));
      $rownew_ly = mysql_num_rows($rsnew_ly);
	 	 
		 
	  $qryfollow_lt = "select * from lead_info where next_call ='".$tday."' and company='".$_SESSION['company']."'";
      $rsfollow_lt = mysql_query($qryfollow_lt) or die (mysql_error($db));
      $rowfollow_lt = mysql_num_rows($rsfollow_lt);
	  
	  $qryfollow_ly = "select * from lead_info where next_call ='".$yday."' and company='".$_SESSION['company']."'";
      $rsfollow_ly = mysql_query($qryfollow_ly) or die (mysql_error($db));
      $rowfollow_ly = mysql_num_rows($rsfollow_ly);
	  
	  
	  $qrycnvrt_lt = "select * from lead_info where status='Converted' and date ='".$tday."' and company='".$_SESSION['company']."'";
      $rscnvrt_lt = mysql_query($qrycnvrt_lt) or die (mysql_error($db));
      $rowcnvrt_lt = mysql_num_rows($rscnvrt_lt);
	  
	  $qrycnvrt_ly = "select * from lead_info where status='Converted' and date ='".$yday."' and company='".$_SESSION['company']."'";
      $rscnvrt_ly = mysql_query($qrycnvrt_ly) or die (mysql_error($db));
      $rowcnvrt_ly = mysql_num_rows($rscnvrt_ly);
	  
	  
	  $qryquot_lt = "select * from lead_info where status='Quotation Sent' and date ='".$tday."' and company='".$_SESSION['company']."'";
      $rsquot_lt = mysql_query($qryquot_lt) or die (mysql_error($db));
      $rowquot_lt = mysql_num_rows($rsquot_lt);
	  
	  $qryquot_ly = "select * from lead_info where status='Quotation Sent' and date ='".$yday."' and company='".$_SESSION['company']."'";
      $rsquot_ly = mysql_query($qryquot_ly) or die (mysql_error($db));
      $rowquot_ly = mysql_num_rows($rsquot_ly);
	  
	  
	  $qrynint_lt = "select * from lead_info where status='Not Interested' and date ='".$tday."' and company='".$_SESSION['company']."'";
      $rsnint_lt = mysql_query($qrynint_lt) or die (mysql_error($db));
      $rownint_lt = mysql_num_rows($rsnint_lt);
	  
	  $qrynint_ly = "select * from lead_info where status='Not Interested' and date ='".$yday."' and company='".$_SESSION['company']."'";
      $rsnint_ly = mysql_query($qrynint_ly) or die (mysql_error($db));
      $rownint_ly = mysql_num_rows($rsnint_ly);
	  
	  
	  $qrylost_lt = "select * from lead_info where status='Lost Leads' and date ='".$tday."' and company='".$_SESSION['company']."'";
      $rslost_lt = mysql_query($qrylost_lt) or die (mysql_error($db));
      $rowlost_lt = mysql_num_rows($rslost_lt);
	  
	  $qrylost_ly = "select * from lead_info where status='Lost Leads' and date ='".$yday."' and company='".$_SESSION['company']."'";
      $rslost_ly = mysql_query($qrylost_ly) or die (mysql_error($db));
      $rowlost_ly = mysql_num_rows($rslost_ly);
      
      
      
      //support queries  
	  $qrynew_st = "select * from support_tktdetails where date(date) ='".$tday."' and company_id='".$_SESSION['company_id']."'";
      $rsnew_st = mysql_query($qrynew_st) or die (mysql_error($db));
      $rownew_st = mysql_num_rows($rsnew_st);
	  
	  $qrynew_sy = "select * from support_tktdetails where date(date) ='".$yday."' and company_id='".$_SESSION['company_id']."'";
      $rsnew_sy = mysql_query($qrynew_sy) or die (mysql_error($db));
      $rownew_sy = mysql_num_rows($rsnew_sy);
	 	 
	  $qrypndng_st = "select * from support_tktdetails where date(date) ='".$tday."' and (status<>'Rejected' and status<>'Resolved' and status<>'Closed') and company_id='".$_SESSION['company_id']."'";
      $rspndng_st = mysql_query($qrypndng_st) or die (mysql_error($db));
      $rowpndng_st = mysql_num_rows($rspndng_st);
	  
	  $qrypndng_sy = "select * from support_tktdetails where date(date) ='".$yday."' and (status<>'Rejected' and status<>'Resolved' and status<>'Closed') and company_id='".$_SESSION['company_id']."'";
      $rspndng_sy = mysql_query($qrypndng_sy) or die (mysql_error($db));
      $rowpndng_sy = mysql_num_rows($rspndng_sy);
      
      $qryclose_st = "select * from support_tktdetails where date(date) ='".$tday."' and (status='Closed') and company_id='".$_SESSION['company_id']."'";
      $rsclose_st = mysql_query($qryclose_st) or die (mysql_error($db));
      $rowclose_st = mysql_num_rows($rsclose_st);
	  
	  $qryclose_sy = "select * from support_tktdetails where date(date) ='".$yday."' and (status='Closed') and company_id='".$_SESSION['company_id']."'";
      $rsclose_sy = mysql_query($qryclose_sy) or die (mysql_error($db));
      $rowclose_sy = mysql_num_rows($rsclose_sy);
	 
      $qrylow_st = "select * from support_tktdetails where date(date) ='".$tday."' and (level='Low') and company_id='".$_SESSION['company_id']."'";
      $rslow_st = mysql_query($qrylow_st) or die (mysql_error($db));
      $rowlow_st = mysql_num_rows($rslow_st);
	  
	  $qrylow_sy = "select * from support_tktdetails where date(date) ='".$yday."' and (level='Low') and company_id='".$_SESSION['company_id']."'";
      $rslow_sy = mysql_query($qrylow_sy) or die (mysql_error($db));
      $rowlow_sy = mysql_num_rows($rslow_sy);
      
      $qrylow_st = "select * from support_tktdetails where date(date) ='".$tday."' and (level='Low') and company_id='".$_SESSION['company_id']."'";
      $rslow_st = mysql_query($qrylow_st) or die (mysql_error($db));
      $rowlow_st = mysql_num_rows($rslow_st);
	  
	  $qrylow_sy = "select * from support_tktdetails where date(date) ='".$yday."' and (level='Low') and company_id='".$_SESSION['company_id']."'";
      $rslow_sy = mysql_query($qrylow_sy) or die (mysql_error($db));
      $rowlow_sy = mysql_num_rows($rslow_sy);
      
      $qrymedium_st = "select * from support_tktdetails where date(date) ='".$tday."' and (level='Medium') and company_id='".$_SESSION['company_id']."'";
      $rsmedium_st = mysql_query($qrymedium_st) or die (mysql_error($db));
      $rowmedium_st = mysql_num_rows($rsmedium_st);
	  
	  $qrymedium_sy = "select * from support_tktdetails where date(date) ='".$yday."' and (level='Medium') and company_id='".$_SESSION['company_id']."'";
      $rsmedium_sy = mysql_query($qrymedium_sy) or die (mysql_error($db));
      $rowmedium_sy = mysql_num_rows($rsmedium_sy);
      
      $qryhigh_st = "select * from support_tktdetails where date(date) ='".$tday."' and (level='High') and company_id='".$_SESSION['company_id']."'";
      $rshigh_st = mysql_query($qryhigh_st) or die (mysql_error($db));
      $rowhigh_st = mysql_num_rows($rshigh_st);
	  
	  $qryhigh_sy = "select * from support_tktdetails where date(date) ='".$yday."' and (level='High') and company_id='".$_SESSION['company_id']."'";
      $rshigh_sy = mysql_query($qryhigh_sy) or die (mysql_error($db));
      $rowhigh_sy = mysql_num_rows($rshigh_sy);
           
     */ 






      
	//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
	//---------------------------------------------------------------// 
	/*-------------*/   include_once("head.php");		/*----------*/
	/*-------------*/   include_once("header.php"); 	/*----------*/
	/*-------------*/   include_once("sidebar.php"); 	/*----------*/
	//==============================================================// 
 ?>
<!----------------------- Start : Your page Popup----------------------->
<!-- /Important Note about page -->

<!-- Model for profile update notification -->
<div class="modal fade" style="padding-top:200px;" id="profile_alert" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
<div class="modal-dialog modal-md" role="document">
<div class="modal-content">
<div class="modal-header buk-bg">
<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
<h4 class="modal-title" id="myModalLabel">Hey, Your profile is not updated, please update it.</h4>
</div>

</div>
</div>
</div>
<!-- /Model for profile update notification -->

<!-- Model for quotation update notification -->
<!--<div class="modal fade" style="padding-top:200px;" id="quote_alert" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
<div class="modal-dialog modal-md" role="document">
<div class="modal-content">
<div class="modal-header buk-bg">
<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
<h4 class="modal-title" id="myModalLabel">Hey, Your settings are not updated, please update it.</h4>
</div>

</div>
</div>
</div>-->
<!-- /Model for quotation update notification -->

<!-- Model for category update notification -->
<div class="modal fade" style="padding-top:200px;" id="category_alert" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
<div class="modal-dialog modal-md" role="document">
<div class="modal-content">
<div class="modal-header buk-bg">
<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
<h4 class="modal-title" id="myModalLabel">Hey, You didn't add Categories, please add Categories.</h4>
</div>

</div>
</div>
</div>
<!-- /Model for category update notification -->

<!-- Model for product update notification -->
<div class="modal fade" style="padding-top:200px;" id="product_alert" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
<div class="modal-dialog modal-md" role="document">
<div class="modal-content">
<div class="modal-header buk-bg">
<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
<h4 class="modal-title" id="myModalLabel">Hey, You didn't add Products/Services, please add Products/Services.</h4>
</div>

</div>
</div>
</div>
<!-- /Model for product update notification -->
<?php 
/***********************************
*Start coding for alert pop-up
************************************/
$qry_profile="SELECT * FROM user WHERE (designation='' or dob='' or email='' or mobile='' or inv_cnt='' or inv_mail='' or tax_no='' or pan_no='' or tin='' or type='' or address='') and company_id='".$_SESSION['company_id']."' and userid='".$_SESSION['user_id']."'";
//echo $qry_profile;
$rs_profile=mysql_query($qry_profile);
if($num=mysql_num_rows($rs_profile))
{
//echo $num;
$n=1;
}
else{
$qry_quotation="select * from user where level='admin' and quo_note='' and company_id='".$_SESSION['company_id']."'";
$rs_quotation=mysql_query($qry_quotation);
if($num=mysql_num_rows($rs_quotation))
{
$n=2;
}
else{
$qry_category="select * from pr_category where company_id='".$_SESSION['company_id']."' and name<>'Test Category'";
$rs_category=mysql_query($qry_category);
if(!$num=mysql_num_rows($rs_category))
{
$n=3;
}
else{
$qry_product="select * from products where company_id='".$_SESSION['company_id']."' and product<>'Test Product'";
$rs_product=mysql_query($qry_product);
$num_product=mysql_num_rows($rs_product);

  $qry_service="select * from services where company_id='".$_SESSION['company_id']."' and service<>'Test Service'";
$rs_service=mysql_query($qry_service);
$num_service=mysql_num_rows($rs_service);
$num=$num_product+$num_service;
if($num<=0)
{
$n=4;
}
}
}
}



//echo $n."ggrr";
switch($n){
case 1:
 {
	echo "<a style='display:none;' id='conditions' data-toggle='modal' data-keyboard='false' data-target='#profile_alert'></a>";
 }
 break;
//case 2:
// {
//	echo "<a style='display:none;' id='conditions' data-toggle='modal' data-keyboard='false' data-target='#quote_alert'></a>";
// }
// break;
case 3:
 {
	echo "<a style='display:none;' id='conditions' data-toggle='modal' data-keyboard='false' data-target='#category_alert'></a>";
 }
 break;
case 4:
 {
	echo "<a style='display:none;' id='conditions' data-toggle='modal' data-keyboard='false' data-target='#product_alert'></a>";
 }
 break; 
}

/***********************************
*Stop coding for alert pop-up
************************************/
?>
<!----------------------- End : Your page Popup----------------------->
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Admin Dashboard</li>
          </ol>
          
        </section>
        <section class="content-header">
          <h1>Admin Dashboard <small>Reports & Statistics</small></h1>
        </section>
        <!--BEGIN DASHBOARD ROW-->
        <div class="container-fluid">
          <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat blue-madison">
                <div class="visual">
                  <i class="fa fa-building-o"></i>
                </div>
                <div class="details">
                  <div class="number">
                         
                  <?php echo $totalcust; ?>      <!-- Total Customers -->
                
                  </div>
                  <div class="desc">
                     Total no of Customers
                  </div>
                </div>
                <a class="more" href="customers.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat red-intense">
                <div class="visual">
                  <i class="fa fa-usd"></i>
                </div>
                <div class="details">
                  <div class="number">
                     <?php echo round($total_receivable_payment,2); ?>
                  </div>
                  <div class="desc">
                     Total Receivable Payment
                  </div>
                </div>
                <a class="more" href="accounts/report_recommended_debtor.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat green-haze">
                <div class="visual">
                  <i class="fa fa-line-chart"></i>
                </div>
                <div class="details">
                  <div class="number">
                   <?php echo $converted; ?>      <!-- converted leads count -->
                  </div>
                  <div class="desc">
                     Total Leads Converted
                  </div>
                </div>
                <a class="more" href="lead/report_converted.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat purple-plum">
                <div class="visual">
                  <i class="fa fa-database"></i>
                </div>
                <div class="details">
                  <div class="number">
                   <?php echo $totoltkt; ?>  <!-----  Total Support Ticket --->
                                                     
                  </div>
                  <div class="desc">
                    Total Tickets Opened
                  </div>
                </div>
                <a class="more" href="support/list_ticket.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>

                </a>
              </div>          
            
             </div>  
  
          </div>
        <!-------------------------Start Sales Performance Report---------------------------------------------------->
        <div class="row"> 
            <div class="col-md-12"> 
                <div class="box box-success">
                   <div class="box-header with-border">
                       <form role="form" method="post" action="index.php?p=1">
                           <div class="form-group col-xs-2 col-sm-2 col-md-2">
                               <select name="s_year" id="s_year" class="form-control" onchange="sum();" placeholder="Select Year">
                                   <option>Select Year</option>
                                    <?php
                                   $c_yr =date('Y');
                                   $last_da = $c_yr-6;
                                   for($ik=$last_da;$ik<=$c_yr;$ik++)
                                   {
                                       if($ik == $pyr){
                                            echo "<option selected='' value='$ik'>$ik</option>"; 
                                       }else{ 
                                            echo "<option value='$ik'>$ik</option>"; 
                                       }

                                   }
                                   ?>
                               </select>
                           </div> 
                           <div class="form-group col-xs-2 col-sm-2 col-md-2">
                               <input type="text" name="e_year" id="e_year" class="form-control" readonly="true" value="<?php echo $yr;?>" placeholder="Select Year">
                           </div>									

                           <div class="form-group col-xs-2 col-sm-2 col-md-2">
                               <input type="submit" name="submit" value="Submit" class="btn btn-block btn-primary">
                           </div>
                        </form> 

                      <div class="box-tools pull-right">
                          <span class="text-blue"><strong>Sales Performance Report</strong></span>
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                        </button>
                        <!--<button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>-->
                      </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
                      <div class="row">
                        <div class="col-md-12">
                          <div class="pad">
                            <!-- Map will be created here -->
                            <div id="columnchart_material1" style="height: 325px;"></div>
                          </div>
                        </div> 
                      </div>
                      <!-- /.row -->
                    </div>
                    <!-- /.box-body -->
                </div>
            </div>
         </div>
       <!-------------------------End Sales Performance Report---------------------------------------------------->
        <!-------------------------Start Leads Repoted Vs. Converted Report ---------------------------------------------------->
       <!--  <div class="row"> 
            <div class="col-md-12"> 
                <div class="box box-success">
                   <div class="box-header with-border">
                       <form role="form" method="post" action="index.php?p=1">
                           <div class="form-group col-xs-2 col-sm-2 col-md-2">
                               <select name="year1" id="s_year" class="form-control"  placeholder="Select Year">
                                   <option>Select Year</option>
                                    <?php
                                   $c_yr =date('Y');
                                   $last_da = $c_yr-6;
                                   for($ik=$last_da;$ik<=$c_yr;$ik++)
                                   {
                                       if($ik == $yer){
                                            echo "<option selected='' value='$ik'>$ik</option>"; 
                                       }else{ 
                                            echo "<option value='$ik'>$ik</option>"; 
                                       }

                                   }
                                   ?>
                               </select>
                           </div>  									

                           <div class="form-group col-xs-2 col-sm-2 col-md-2">
                               <input type="submit" name="submit1" value="Submit" class="btn btn-block btn-primary">
                           </div>
                        </form> 

                      <div class="box-tools pull-right">
                          <span class="text-blue"><strong>Leads Repoted Vs. Converted Report</strong></span>
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                        </button>
                      </div>
                    </div>
                    <div class="box-body no-padding">
                      <div class="row">
                        <div class="col-md-12">
                          <div class="pad">
                            <div id="leads_charts" style="height: 325px;"></div>
                          </div>
                        </div> 
                      </div>
                    </div>
                </div>
            </div>
         </div>
      
 -->
       <!-------------------------End Leads Repoted Vs. Converted Report ---------------------------------------------------->
        <!-------------------------Start Customer Performance Report ---------------------------------------------------->
       	
<!-- 
        <div class="row"> 
            <div class="col-md-12"> 
                <div class="box box-success">
                   <div class="box-header with-border">
                       <form role="form" method="post" action="index.php?p=1"> 
                           <div class="form-group col-xs-2 col-sm-2 col-md-2">
                               <select name="year2" class="form-control"  placeholder="Select Year">
                                   <option>Select Year</option>
                                    <?php
                                   $c_yr =date('Y');
                                   $last_da = $c_yr-6;
                                   for($ik=$last_da;$ik<=$c_yr;$ik++)
                                   {
                                       if($ik == $yer2){
                                            echo "<option selected='' value='$ik'>$ik</option>"; 
                                       }else{ 
                                            echo "<option value='$ik'>$ik</option>"; 
                                       }

                                   }
                                   ?>
                               </select>
                           </div>  									

                           <div class="form-group col-xs-2 col-sm-2 col-md-2">
                               <input type="submit" name="submit2" value="Submit" class="btn btn-block btn-primary">
                           </div>
                        </form> 

                      <div class="box-tools pull-right">
                          <span class="text-blue"><strong>Customer Performance Report</strong></span>
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                        </button>
                      </div>
                    </div>
                    <div class="box-body no-padding">
                      <div class="row">
                        <div class="col-md-12">
                          <div class="pad">

                            <div id="customer_performance" style="height: 325px;"></div>
                          </div>
                        </div> 
                      </div>
                    </div>
                </div>
            </div>
         </div>
   
 -->
       <!-------------------------End Customer Performance Report ---------------------------------------------------->
        <!-------------------------Start Ticktes Performance Report ---------------------------------------------------->
        <div class="row"> 
            <div class="col-md-12"> 
                <div class="box box-success">
                   <div class="box-header with-border">
                       <form role="form" method="post" action="index.php?p=1"> 
                           <div class="form-group col-xs-2 col-sm-2 col-md-2">
                               <select name="year3" class="form-control"  placeholder="Select Year">
                                   <option>Select Year</option>
                                    <?php
                                   $c_yr =date('Y');
                                   $last_da = $c_yr-6;
                                   for($ik=$last_da;$ik<=$c_yr;$ik++)
                                   {
                                       if($ik == $yer3){
                                            echo "<option selected='' value='$ik'>$ik</option>"; 
                                       }else{ 
                                            echo "<option value='$ik'>$ik</option>"; 
                                       }

                                   }
                                   ?>
                               </select>
                           </div>  									

                           <div class="form-group col-xs-2 col-sm-2 col-md-2">
                               <input type="submit" name="submit3" value="Submit" class="btn btn-block btn-primary">
                           </div>
                        </form> 

                      <div class="box-tools pull-right">
                          <span class="text-blue"><strong>Desk Performance Report</strong></span>
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                        </button>
                      </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
                      <div class="row">
                        <div class="col-md-12">
                          <div class="pad">
                            <!-- Map will be created here -->
                            <div id="desk_performance" style="height: 325px;"></div>
                          </div>
                        </div> 
                      </div>
                      <!-- /.row -->
                    </div>
                    <!-- /.box-body -->
                </div>
            </div>
         </div>


         <button class="btn btn-info"> <a style="color: white;" href="customer_performance_report.php">Show Another Report        	</a>
 </button>



       <!-------------------------End Ticktes Performance Report ---------------------------------------------------->
        </div>
        <!--end DASHBOARD ROW-->
      </div>
       	   
    <script type="text/javascript" src="https://www.google.com/jsapi"></script> 
    <!--------------------------Start Customer Performance  Report-------------------------------->
    <script type="text/javascript">
      google.load("visualization", "1.1", {packages:["corechart"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {
                <?php 
                $amt_avg = round($ab/6,2); 
                 $amt1=0;
                 $am_i =0;
                   for($amt_sal1 = 1;$amt_sal1<=6; $amt_sal1++)
                    {
                      $amt1 = $am_i*$amt_avg;
                       $amt2 =$amt_avg + ($am_i*$amt_avg);
                        $s_count=0; 
                       foreach($total_sales as $to_val)
                       {                        
                            if(($to_val>$amt1)&&($to_val<=$amt2))
                            {
                              ++$s_count;  
                            }
                       }
                       
                        ?>
                            var data11_<?php echo $amt_sal1 ?>=<?php echo $s_count ?>+0;  
                        <?php
                        $am_i++;
                    }
                ?> 
		   
		 var data1 = google.visualization.arrayToDataTable([
          ['Amount', 'Customer Performance'],
          
          <?php 
           
          $amt=0;
          for($amt_sal = 1;$amt_sal<=6; $amt_sal++)
          {
              $amt +=$amt_avg; 
             if($amt_sal !== 6)
             {
               echo "['".$amt."', data11_".$amt_sal."],";   
             }
             else{
               echo "['".$amt."', data11_".$amt_sal."]";   
             }
          }
          ?>          
        ]);

        var options1 = {
          chart: {
            title: 'Sales Report of <?php echo $yr; ?> Year',
            subtitle: '',
          }
        };

        var chart1 = new google.visualization.ColumnChart(document.getElementById('customer_performance'));

        chart1.draw(data1, options1);
      }
    </script>
     <!--------------------------End Customer Performance Report-------------------------------->
    <!--------------------------Start Sales Report-------------------------------->
    <script type="text/javascript">
      google.load("visualization", "1.1", {packages:["corechart"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {
                <?php 
                    foreach($graph_data as $mon_name) {
                        ++$i; ?>
                            var data_<?php echo $i ?>=<?php echo $mon_name ?>+0;  
                        <?php
                    }
                ?> 
		   
		 var data1 = google.visualization.arrayToDataTable([
          ['Months', 'Sales Report'],
          ['Apr', data_4],
          ['May', data_5],
          ['Jun', data_6],
          ['Jul', data_7],
          ['Aug', data_8],
          ['Sep', data_9],
          ['Oct', data_10],
          ['Nov', data_11],
          ['Dec', data_12],
          ['Jan', data_1],
          ['Feb', data_2],
          ['Mar', data_3]
        ]);

        var options1 = {
          chart: {
            title: 'Sales Report of <?php echo $pyr; ?> - <?php echo $yr; ?> Year',
            subtitle: '',
          }
        };

        var chart1 = new google.visualization.ColumnChart(document.getElementById('columnchart_material1'));

        chart1.draw(data1, options1);
      }
    </script>
     <!--------------------------End Sales Report-------------------------------->
    <script>
        function sum() {
            var txtFirstNumberValue = document.getElementById('s_year').value;
            
            var result = parseFloat(txtFirstNumberValue) + 1;
            if (!isNaN(result)) {
                document.getElementById('e_year').value = result;
            }
        }
    </script>
<!----------------Start Leads Charts--------------------->
    <!--------------------------Start Desk Report-------------------------------->
    <script type="text/javascript">
      google.load("visualization", "1.1", {packages:["corechart"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {
                <?php 
                 $tk_s_coun1 = php8_count($tkt_status);
                 if($tk_s_coun1<1)
                 {
//                     echo "kksd";
                    $tkt_status =  array('Reopen','Vendor Pending','Open','Customer Pending','Assigned');
                    $tk_s_count = php8_count($tkt_status);
                    $total_tkt  = array('0','0','0','0','0','0');
//                    print_r($tkt_status);
                 }
                 else{
                    $tk_s_count = $tk_s_coun1; 
                 }
                 $ti=0;
                    for($tki=1;$tki<=$tk_s_count;$tki++) {
                         ?>
                            var tkt_data_<?php echo $tki ?>=<?php echo $total_tkt[$ti] ?>+0;  
                        <?php   $ti++;
                    }
                ?> 
		   
		 var data1 = google.visualization.arrayToDataTable([
          ['Status', 'Desk Report'],
          <?php 
          $tk_ii=0;
           $tk_s_count;
          foreach($tkt_status as $tk_st)
          { 
               ++$tk_ii; 
          if($tk_ii != $tk_s_count)
          {             
              echo "['".$tk_st."', tkt_data_".$tk_ii."],"; 
          }
          else{
              echo "['".$tk_st."', tkt_data_".$tk_ii."]"; 
          }
            
          }
          ?> 
        ]);

        var options1 = {
          chart: {
            title: 'Desk Report of <?php echo $yer3; ?> Year',
            subtitle: '',
          }
        };

        var chart1 = new google.visualization.ColumnChart(document.getElementById('desk_performance'));

        chart1.draw(data1, options1);
      }
    </script>
     <!--------------------------End Sales Report-------------------------------->
    <script>
        function sum() {
            var txtFirstNumberValue = document.getElementById('s_year').value;
            
            var result = parseFloat(txtFirstNumberValue) + 1;
            if (!isNaN(result)) {
                document.getElementById('e_year').value = result;
            }
        }
    </script>
<!----------------Start Desk Charts--------------------->
<script type="text/javascript">
      google.load("visualization", "1.1", {packages:["bar"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {
		  <?php 
                  $k=0;
                  $ik=0;
                    foreach($total_leads as $lead_data) {
                        ++$ik; ?>
                        var total_lead_<?php echo $ik ?>=<?php echo $lead_data ?>+0;var data_con_<?php echo $ik ?>=<?php echo $converted_leads[$k] ?>+0;
                        <?php
                        $k++;
                    }
                ?> 
		  
		    
        var data = google.visualization.arrayToDataTable([
          ['Months', 'Total Leads', 'Converted Leads'],
          ['April', total_lead_4, data_con_4],
          ['May', total_lead_5, data_con_5],
          ['June', total_lead_6, data_con_6],
          ['July', total_lead_7, data_con_7],
          ['August', total_lead_8, data_con_8],
          ['Sept.', total_lead_9, data_con_9],
          ['Oct.', total_lead_10, data_con_10],
          ['Nov.', total_lead_11, data_con_11],
          ['Dec.', total_lead_12, data_con_12],
          ['Jan', total_lead_1, data_con_1],
          ['Feb.', total_lead_2, data_con_2],
          ['March', total_lead_3, data_con_3]
        ]);

        var options = {
          chart: {
            title: 'Leads, Converted Leads of <?php echo $yer; ?> Year',
            
            subtitle: '',
          }
        };

        var chart = new google.visualization.ColumnChart(document.getElementById('leads_charts'));

        chart.draw(data, options);
      }
    </script>
    <!--------------------------End Leads Charts-------------------------------->

<!----------------------- End : Your page Content ----------------------->
	 <?php include_once("footer.php");
	 
	?>
    <script>document.getElementById('conditions').click();</script> 