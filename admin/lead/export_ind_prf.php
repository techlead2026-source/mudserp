<?php
     include_once('chklogin.php');
     if ($val==1)
     {


        // ===========
        function all_sales_amt1($all_cus,$to_date,$from_date,$db){
          $toal_amt=0;
          $all_cus = implode("','", $all_cus);
          $query = "select sum(amt) as t_salesamt from sales where customer in ('$all_cus') and s_cancel != 'cancel' and ";
          $query .= "(p_date between '".$to_date."' and '".$from_date."') and company='".$_SESSION['company']."'";
          //$cc_ser .= "(date between '".$s_date."' and '".$e_date."')";
          // echo $query;
          $rstrans_3 = mysql_query($query, $db) or die (mysql_error($db));
          while ($row_2 = mysql_fetch_array($rstrans_3)){
            $toal_amt = $row_2['t_salesamt'];
          }
          //$toal_amt=0;
          if($toal_amt){
            return $toal_amt;
          }
          return 0;
        }

        function all_po_amt1($all_cus,$to_date,$from_date,$db){
          $toal_amt=0;
          $all_cus = implode("','", $all_cus);
          $query = "select sum(amt) as t_salesamt from po_sales where customer in ('$all_cus') and ";
          $query .= "(p_date between '".$to_date."' and '".$from_date."') and company='".$_SESSION['company']."'";
          //$cc_ser .= "(date between '".$s_date."' and '".$e_date."')";
          // echo $query;
          $rstrans_3 = mysql_query($query, $db) or die (mysql_error($db));
          while ($row_2 = mysql_fetch_array($rstrans_3)){
            $toal_amt = $row_2['t_salesamt'];
          }
          //$toal_amt=0;
          if($toal_amt){
            return $toal_amt;
          }
          return 0;
        }

        function get_all_cust1($lead_ad,$db){
          $all_cus = array();
          $qrytrans="select * from customer where converter='".$lead_ad."' and company='".$_SESSION['company']."' order by source";
          // echo $qrytrans;
          $rstrans_o = mysql_query($qrytrans, $db) or die (mysql_error($db));
          while ($row_o = mysql_fetch_array($rstrans_o)){
              $all_cus[] = $row_o['name'];
          }
          return $all_cus;
        }


        // =============

        $cc_ser='';
        $month_name=date('m');
        $yesrs=date('Y');
          if(isset($_GET['export'])){
            $month_name =$_GET['month_name']; 
            if(!$month_name){
                $month_name =date('m');
            }
            $yesrs =$_GET['yesrs']; 
            if(!$yesrs){
                $yesrs =date('Y');
            }
            $s_date = $yesrs."-".$month_name."-01";
            $e_date= date("Y-m-t", strtotime($s_date));
//$s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
//$e_date = date('Y-m-d',strtotime($_REQUEST['e_date'])); 
            $cc_emp='';
            $employee =$_GET['employee']; 
            if($employee !=''){
                $cc_ser .= "lead_adder = '".$employee."' and";
                $cc_emp .= "name = '".$employee."' and";
            }
            $cc_ser .= "(date between '".$s_date."' and '".$e_date."')";
          } else{
            $s_date= date('Y-m')."-01";
            $e_date= date('Y-m-d'); 
//$s_date= date('Y-m')."-01";
//$e_date = date('Y-m-d');
            $cc_ser .= "(date between '".$s_date."' and '".$e_date."')";
          }
        $cc_ser2 .= "(converted_date between '".$s_date."' and '".$e_date."')";

$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Target Details";
$title1 = "Lead Converter";
$title2 = "Product/Service";
$title3 = "Product Category";
$title4 = "Lead Source";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=target_Details .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php
function startsWith ($string, $startString) { 
    $len = strlen($startString); 
    return (substr($string, 0, $len) === $startString);
}
echo $_SESSION['company']."\n";
?>


<?php
echo "\t\t\t".$title1."\n";

echo "Lead Converter" ."\t". "Lead Target(Reported)" ."\t". "Lead Reported(Actual)" ."\t". "Lead Target(Converted)" ."\t". "Lead Converted(Actual)" ."\t"."Set Conversion Ratio" ."\t"."Conversion Ratio(Actual)" ."\t"."Achieved Target" ."\t"."PO" ."\t". "Sales Target"."\n";

$sql1 = "SELECT * FROM emp_target where target_type='1' AND company_id = '".$_SESSION['company_id']."'";
if(!empty($_GET['employee'])){
  $sql1 = $sql1 . " and emp_id = '".$_GET['employee']."'";  
}
if(!empty($_GET['month_name'])){ 
  $sql1 = $sql1 . " and month = '".$_GET['month_name']."'";  
} else {
  $sql1 = $sql1 . " and month = '".date('m')."'"; 
}
if(!empty($_GET['years'])){ 
  $sql1 = $sql1 . " and Year = '".$_GET['years']."'";  
} else {
  $sql1 = $sql1 . " and Year = '".date('Y')."'"; 
}
$sqlPS = mysql_query($sql1);
while($row = mysql_fetch_array($sqlPS)){

    $qry_emp="select sno, name, userid,display_username from user where sno='".$row['emp_id']."' and company_id='".$_SESSION['company_id']."' and user_status='Active'";
    $rs_emp = mysql_query($qry_emp,$db);
    $row_emp=mysql_fetch_array($rs_emp);
    $userName = $row_emp['display_username']."-(".$row_emp['userid'].")";
    $sevce = $row_emp['name'];
    $sevce_id = $row_emp['userid'];

    $qry_emp="select count(sno) as sno from lead_info where lead_adder = '".$sevce."'  and $cc_ser and company='".$_SESSION['company']."'";
    $rs_emp = mysql_query($qry_emp,$db);
    $row_emp=mysql_fetch_array($rs_emp);
    $conv_act = $row_emp['sno'];

    $qry_emp="select count(sno) as status from lead_info where status='Converted' and lead_adder = '".$sevce."'  and $cc_ser2 and company='".$_SESSION['company']."'";
    $rs_emp = mysql_query($qry_emp,$db);
    $row_emp=mysql_fetch_array($rs_emp);
    $satusCount = $row_emp['status'];
    
    $total_sales1=0;
    $all_cus1 = get_all_cust1($sevce_id,$db);
    if($all_cus1){
      $total_sales1 = all_sales_amt1($all_cus1,$s_date,$e_date,$db); 
    }
    $toal_amt = $total_sales1;

    $total_po1=0;
    $all_cus1 = get_all_cust1($sevce_id,$db);
    if($all_cus1){
      $total_po1 = all_po_amt1($all_cus1,$s_date,$e_date,$db); 
    }
    $toal_po = $total_po1;
    
   echo $userName."\t".$row['l_trg_report']."\t".$conv_act."\t".$row['l_trg_convert']."\t".$satusCount."\t".$row['s_conv_ratio']."%\t".round(($satusCount/$conv_act)*100)."%\t".$toal_amt."\t".$toal_po."\t".$row['target_amt']."\n";
     
}

?>


<?php
echo "\n\n";
echo "\t\t\t".$title2."\n";

echo "Product/Service" ."\t". "Lead Target(Reported)" ."\t". "Lead Reported(Actual)" ."\t". "Lead Target(Converted)" ."\t". "Lead Converted(Actual)" ."\t"."Set Conversion Ratio" ."\t"."Conversion Ratio(Actual)" ."\t"."Achieved Target" ."\t"."PO(INR)" ."\t". "Sales Target"."\n";

$sql1 = "SELECT * FROM emp_target where target_type='2' AND company_id = '".$_SESSION['company_id']."'";
if(!empty($_GET['employee'])){
  if(startsWith($_GET['employee'],"P")){
    $emp_list = substr($_GET['employee'], 2);
  } else if( startsWith($_GET['employee'], 'S') ){
    $emp_list = substr($_GET['employee'], 2);
  }
  $sql1 = $sql1 . " and emp_id = '".$_GET['employee']."'";  
}
if(!empty($_GET['month_name'])){ 
  $sql1 = $sql1 . " and month = '".$_GET['month_name']."'";  
} else {
  $sql1 = $sql1 . " and month = '".date('m')."'"; 
}
if(!empty($_GET['years'])){ 
  $sql1 = $sql1 . " and Year = '".$_GET['years']."'";  
} else {
  $sql1 = $sql1 . " and Year = '".date('Y')."'"; 
}
$sqlPS = mysql_query($sql1);
while($row = mysql_fetch_array($sqlPS)){


if($row['emp_type'] == 's'){
    $qry_emp="select sno, service from services  where sno='".$row['emp_id']."' and company='".$_SESSION['company']."'";
    $rs_emp = mysql_query($qry_emp,$db);
    $row_emp=mysql_fetch_array($rs_emp);
    $userName = $row_emp['service']." (S)";
    $sevce = $row_emp['service'];
} else {
    $qry_emp="select sno, product from products  where sno='".$row['emp_id']."' and company='".$_SESSION['company']."'";
    $rs_emp = mysql_query($qry_emp,$db);
    $row_emp=mysql_fetch_array($rs_emp);
    $userName = $row_emp['product']." (P)";
    $sevceP = $row_emp['product'];
}
if($row['emp_type'] == 's'){
    $qry_emp="select count(sno) as sno from lead_info where product_s = '".$sevce."'  and $cc_ser and company='".$_SESSION['company']."'";
    $rs_emp = mysql_query($qry_emp,$db);
    $row_emp=mysql_fetch_array($rs_emp);
    $conv_act = $row_emp['sno'];
} else {
    $qry_emp="select count(sno) as sno from lead_info  where product = '".$sevceP."'  and $cc_ser and company='".$_SESSION['company']."'";
    $rs_emp = mysql_query($qry_emp,$db);
    $row_emp=mysql_fetch_array($rs_emp);
    $conv_act = $row_emp['sno'];
}

if($row['emp_type'] == 's'){
    $qry_emp="select count(sno) as status from lead_info where status='Converted' and product_s = '".$sevce."'  and $cc_ser2 and company='".$_SESSION['company']."'";
    $rs_emp = mysql_query($qry_emp,$db);
    $row_emp=mysql_fetch_array($rs_emp);
    $satusCount = $row_emp['status'];
} else {
    $qry_emp="select count(sno) as status from lead_info where status='Converted' and product = '".$sevceP."'  and $cc_ser2 and company='".$_SESSION['company']."'";
    $rs_emp = mysql_query($qry_emp,$db);
    $row_emp=mysql_fetch_array($rs_emp);
    $satusCount = $row_emp['status'];
}

if($row['emp_type'] == 's'){
  $s_type = 'Service';
  $sevce_s_p = $sevce;
} else {
  $s_type = 'Product';
  $sevce_s_p = $sevceP;
}
$query = "select sum(amt) as t_salesamt from sales where service = '".$sevce_s_p."' and s_type = '".$s_type."' and ";
 $query = $query . " (p_date between '".$s_date."' and '".$e_date."') and company='".$_SESSION['company']."'";
$rstrans_3 = mysql_query($query, $db) or die (mysql_error($db));
while ($row_2 = mysql_fetch_array($rstrans_3))
{
  $toal_amt = $row_2['t_salesamt'];
  if( $toal_amt ){
    $toal_amt = $toal_amt;
  } else{
    $toal_amt = 0;
  }
}

 $query = "select sum(amt) as t_salesamt from po_sales where service = '".$sevce_s_p."' and  ";
 $query = $query . " (p_date between '".$s_date."' and '".$e_date."') and company='".$_SESSION['company']."' $curDateMonth1";
$rstrans_3 = mysql_query($query, $db) or die (mysql_error($db));
while ($row_2 = mysql_fetch_array($rstrans_3))
{
  $toal_po = $row_2['t_salesamt'];
  if( $toal_po ){
    $toal_po = $toal_po;
  } else{
    $toal_po = 0;
  }
}
    
   echo $userName."\t".$row['l_trg_report']."\t".$conv_act."\t".$row['l_trg_convert']."\t".$satusCount."\t".$row['s_conv_ratio']."%\t".round(($satusCount/$conv_act)*100)."%\t".$toal_amt."\t".$toal_po."\t".$row['target_amt']."\n";
     
}

?>



<?php
echo "\n\n";
echo "\t\t\t".$title3."\n";

echo "Product Category" ."\t". "Lead Target(Reported)" ."\t". "Lead Reported(Actual)" ."\t". "Lead Target(Converted)" ."\t". "Lead Converted(Actual)" ."\t"."Set Conversion Ratio" ."\t"."Conversion Ratio(Actual)" ."\t"."Achieved Target" ."\t"."PO(INR)" ."\t". "Sales Target"."\n";

$sql1 = "SELECT * FROM emp_target where target_type='3' AND company_id = '".$_SESSION['company_id']."'";
if(!empty($_GET['employee'])){
  if(startsWith($_GET['employee'],"P")){
    $emp_list = substr($_GET['employee'], 2);
  } else if( startsWith($_GET['employee'], 'S') ){
    $emp_list = substr($_GET['employee'], 2);
  }
  $sql1 = $sql1 . " and emp_id = '".$_GET['employee']."'";  
}
if(!empty($_GET['month_name'])){ 
  $sql1 = $sql1 . " and month = '".$_GET['month_name']."'";  
} else {
  $sql1 = $sql1 . " and month = '".date('m')."'"; 
}
if(!empty($_GET['years'])){ 
  $sql1 = $sql1 . " and Year = '".$_GET['years']."'";  
} else {
  $sql1 = $sql1 . " and Year = '".date('Y')."'"; 
}
$sqlPS = mysql_query($sql1);
while($row = mysql_fetch_array($sqlPS)){


if($row['emp_type'] == 's'){
  $cat_table = 'services';
} else {
  $cat_table = 'products';
}
$qry_emp="select sno, category from `".$cat_table."` where sno='".$row['emp_id']."' and company='".$_SESSION['company']."'";
$rs_emp = mysql_query($qry_emp,$db);
$row_emp=mysql_fetch_array($rs_emp);
$prod_cat = $row_emp['category'];
                    
$qry_emp="select count(sno) as sno from lead_info  where product_s = '".$prod_cat."'  and $cc_ser and company='".$_SESSION['company']."'";
$rs_emp = mysql_query($qry_emp,$db);
$row_emp=mysql_fetch_array($rs_emp);
$conv_act = $row_emp['sno'];

$qry_emp="select count(sno) as status from lead_info where product_s = '".$prod_cat."'  and status='Converted' and $cc_ser2 and company='".$_SESSION['company']."'";
$rs_emp = mysql_query($qry_emp,$db);
$row_emp=mysql_fetch_array($rs_emp);
$satusCount = $row_emp['status'];

$query = "select sum(amt) as t_salesamt from sales where category = '".$prod_cat."' and ";
 $query = $query . " (p_date between '".$s_date."' and '".$e_date."') and company='".$_SESSION['company']."'";
$rstrans_3 = mysql_query($query, $db) or die (mysql_error($db));
while ($row_2 = mysql_fetch_array($rstrans_3))
{
  $toal_amt = $row_2['t_salesamt'];
  if( $toal_amt ){
    $toal_amt = $toal_amt;
  } else{
    $toal_amt = 0;
  }
}

// Tot PO
$query = "select sum(amt) as t_salesamt from po_sales where category = '".$prod_cat."' and ";
 $query = $query . " (p_date between '".$s_date."' and '".$e_date."') and company='".$_SESSION['company']."' $curDateMonth1 ";
$rstrans_3 = mysql_query($query, $db) or die (mysql_error($db));
while ($row_2 = mysql_fetch_array($rstrans_3))
{
  $toal_po2 = $row_2['t_salesamt'];
  if( $toal_po2 ){
    echo $toal_po2;
  } else{
    echo 0;
  }
}


   echo $prod_cat."\t".$row['l_trg_report']."\t".$conv_act."\t".$row['l_trg_convert']."\t".$satusCount."\t".$row['s_conv_ratio']."%\t".round(($satusCount/$conv_act)*100)."%\t".$toal_amt."\t".$toal_po2."\t".$row['target_amt']."\n";
     
}

?>

<?php
echo "\n\n";
echo "\t\t\t".$title4."\n";

echo "Product Category" ."\t". "Lead Target(Reported)" ."\t". "Lead Reported(Actual)" ."\t". "Lead Target(Converted)" ."\t". "Lead Converted(Actual)" ."\t"."Set Conversion Ratio" ."\t"."Conversion Ratio(Actual)" ."\t"."Achieved Target" ."\t"."PO(INR)" ."\t". "Sales Target"."\n";

$sql1 = "SELECT * FROM emp_target where target_type='4' AND company_id = '".$_SESSION['company_id']."'";
if(!empty($_GET['employee'])){
  $sql1 = $sql1 . " and lead = '".$_GET['employee']."'";  
}
if(!empty($_GET['month_name'])){ 
  $sql1 = $sql1 . " and month = '".$_GET['month_name']."'";  
} else {
  $sql1 = $sql1 . " and month = '".date('m')."'"; 
}
if(!empty($_GET['years'])){ 
  $sql1 = $sql1 . " and Year = '".$_GET['years']."'";  
} else {
  $sql1 = $sql1 . " and Year = '".date('Y')."'"; 
}
$sqlPS = mysql_query($sql1);
while($row = mysql_fetch_array($sqlPS)){


$qry_emp="select count(sno) as sno from lead_info  where source = '".$row['lead']."'  and $cc_ser and company='".$_SESSION['company']."'";
$rs_emp = mysql_query($qry_emp,$db);
$row_emp=mysql_fetch_array($rs_emp);
$conv_act = $row_emp['sno'];
                    
$qry_emp="select count(sno) as status from lead_info where status='Converted' and source = '".$row['lead']."' and $cc_ser2 and company='".$_SESSION['company']."'";
$rs_emp = mysql_query($qry_emp,$db);
$row_emp=mysql_fetch_array($rs_emp);
$satusCount = $row_emp['status'];

$rowotht = 0;
   $cusoth = "select name from customer where source='".$row['lead']."' and company='".$_SESSION['company']."'";
  $custoth = mysql_query($cusoth, $db) or die (mysql_error($db));
  
  while ($custmoth = mysql_fetch_array($custoth))
  {
     $qryoth="select sum(amt) as total from sales where customer='".$custmoth['name']."'";
     $qryoth = $qryoth . " and ( p_date between '".$s_date."' and '".$e_date."') and company='".$_SESSION['company']."'";
      $rstoth = mysql_query($qryoth, $db) or die (mysql_error($db));
      $rowoth = mysql_fetch_assoc($rstoth);
    $rowotht += $rowoth['total'];
    
  }

// Tot PO

$rowotht1 = 0;
   $cusoth = "select name from customer where source='".$row['lead']."' and company='".$_SESSION['company']."'";
  $custoth = mysql_query($cusoth, $db) or die (mysql_error($db));
  
  while ($custmoth = mysql_fetch_array($custoth))
  {
     $qryoth="select sum(amt) as total from po_sales where customer='".$custmoth['name']."'  ";
     $qryoth = $qryoth . " and ( p_date between '".$s_date."' and '".$e_date."') and company='".$_SESSION['company']."' $curDateMonth1";
      $rstoth1 = mysql_query($qryoth, $db) or die (mysql_error($db));
      $rowoth = mysql_fetch_assoc($rstoth1);
    $rowotht1 += $rowoth['total'];
    
  }



    
   echo $row['lead']."\t".$row['l_trg_report']."\t".$conv_act."\t".$row['l_trg_convert']."\t".$satusCount."\t".$row['s_conv_ratio']."%\t".round(($satusCount/$conv_act)*100)."%\t".$rowotht."\t".$rowotht1."\t".$row['target_amt']."\n";
     
}

?>


<?php
}
?>