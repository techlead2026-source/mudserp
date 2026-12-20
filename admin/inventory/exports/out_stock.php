<?php
     include_once('../chklogin.php');
     if ($val==1)
     {
         visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

require_once('../../config.php');
$Use_Title = 1;
$now_date = DATE('m-d-Y H:i');
$title = "Out Stock List";

$file_type = "vnd.ms-excel";
$file_ending = "xls";

HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Out Stock .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php

if (!empty($_GET['search'])) {
  $s_date =$_GET['s_date'];
  $e_date = $_GET['e_date'];

  if(!empty($_GET['w_name'])){
    $ware_s = " and warehouse = '".$_GET['w_name']."' ";
  } else {
    $ware_s = "";
  }

  $vehcle_nos = $_GET['vehcle_no'];
  $vehcle_nos = str_replace(' ','',$vehcle_nos); 
  $vehcle_nos = preg_replace('/\s+/','',$vehcle_nos);
  $vehcle_nos = strtoupper($vehcle_nos);


  $aaa=" and order_id LIKE '%".$_GET['order']."%' {$ware_s} AND cate_name like '%".$_GET['category']."%' and product_name like '%".$_GET['product']."%' AND customer_id LIKE '%".$_GET['customer']."%' and remarks = 'Out Stock' and vehcle_no like '%".$vehcle_nos."%' and date(date) between '".$s_date."' and '".$e_date."'";
    
    
} else {
  $s_date="";
  $e_date = date('Y-m-d');
  $aaa=" and remarks = 'Out Stock'";
  
}



$qrytrans="select * from stock_trans where company='".$_SESSION['company']."' $aaa order by sno DESC";
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";

echo "SNo" ."\t"."Invt. ID" ."\t". "Order ID". "\t". "Distributor/Customer" ."\t". "Product Category" ."\t". "Product Name/Grade" ."\t". "Warehouse" ."\t"."Vehicle No." ."\t". "Out Stock" ."\t". "Rate"."\t"."Remark"."\t". "Date" ."\n";

$i=1; 
while ($rowtrans = mysql_fetch_array($result1))
{
  $vendors = "";
  if($rowtrans['customer_id'] == 'CASH'){
    $vendors = "CASH";
  } else {
    if(substr($rowtrans['customer_id'], 0, 2) == '2-'){
      $qryD="select name from customer where sno='".substr($rowtrans['customer_id'], 2)."'";
      $rsD = mysql_query($qryD) or die (mysql_error($db));
        while($rowD = mysql_fetch_assoc($rsD)){
        $vendors = $rowD['name'];
      }
    } else {
      $qryD="select enterprise_name from distributors where id='".substr($rowtrans['customer_id'], 2)."'";
      $rsD = mysql_query($qryD) or die (mysql_error($db));
        while($rowD = mysql_fetch_assoc($rsD)){
        $vendors = $rowD['enterprise_name'];
      }
    }
  }

  $loc="";
  $location = "";
  $qryware = "select w_location from warehouse_location where id='" . $rowtrans['warehouse'] . "'";
  $rsware = mysql_query($qryware) or die(mysql_error($db));
  while ($rowware = mysql_fetch_assoc($rsware)) {
    $loc="y";
    $location =  $rowware['w_location'];
  }
  if($loc==""){
    $location = "-";
  }

  $uoms = "";
  $qryware = "select uom from products where sno='" . $rowtrans['product_id'] . "'";
  $rsware = mysql_query($qryware) or die(mysql_error($db));
  while ($rowware = mysql_fetch_assoc($rsware)) {
    $uoms = $rowware['uom'];
  }


    echo $i."\t".$rowtrans['sno']."\t".$rowtrans['order_id']."\t".$vendors."\t".$rowtrans['cate_name']."\t".$rowtrans['product_name']."\t".$location."\t".$rowtrans['vehcle_no']."\t".$rowtrans['product_dr']." ".$uoms."\t".$rowtrans['price']."\t".$rowtrans['remarks_o']."\t".date('Y-m-d',strtotime($rowtrans['date']))."\n";



$i++; 
     
}

?>

<?php
}
?>