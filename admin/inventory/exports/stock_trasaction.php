<?php
     include_once('../chklogin.php');
     if ($val==1)
     {
         visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

require_once('../../config.php');
$Use_Title = 1;
$now_date = DATE('m-d-Y H:i');
$title = "Stock Trasaction List";

$file_type = "vnd.ms-excel";
$file_ending = "xls";

HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Stock Trasaction .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php

if (!empty($_GET['search'])) {
  $s_date =$_REQUEST['s_date'];
  $e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));

  if(!empty($_GET['w_name'])){
    $ware_s = " warehouse = '".$_GET['w_name']."' and ";
  } else {
    $ware_s = "";
  }

  $vehcle_nos = $_GET['vehcle_no'];
  $vehcle_nos = str_replace(' ','',$vehcle_nos); 
  $vehcle_nos = preg_replace('/\s+/','',$vehcle_nos);
  $vehcle_nos = strtoupper($vehcle_nos);

  $aaa=" $ware_s order_id LIKE '%".$_GET['order']."%' and product_name like '%".$_REQUEST['product']."%' and company='".$_SESSION['company']."' AND (customer_id like '%".$_GET['customer']."%' OR vendor like '%".$_GET['customer']."%') AND vehcle_no like '%".$vehcle_nos."%' and date(add_date) between '".$s_date."' and '".$e_date."'";

} else {
  $e_date = date('Y-m-d');
  $aaa=" company='".$_SESSION['company']."'";
}



$qrytrans="select * from stock_trans where $aaa  order by add_date desc";
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";

echo "SNo" ."\t"."Vendor/Supplier/Customer" ."\t". "Product Name/Grade". "\t". "Warehouse" ."\t". "Vehicle No" ."\t". "Date" ."\t". "Rate" ."\t"."In Stock" ."\t". "Locked Stock" ."\t". "Out Stock"."\t". "Trans Type" ."\n";

$i=1; 
while ($rowtrans = mysql_fetch_array($result1))
{
  $vendors = "";
  if($rowtrans['remarks'] == 'Add Open Stock') {
    
    if($rowtrans['vendor'] == 'Opening Balance'){
      $vendors = "Opening Balance";
    } else {
      $vend="";
      $qryware = "select name from vendor where sno='" . $rowtrans['vendor'] . "'";
      $rsware = mysql_query($qryware) or die(mysql_error($db));
      $wareh = '';
      while ($rowware = mysql_fetch_assoc($rsware)) {
        $vend="y";
        $vendors = $rowware['name'];
      }
      if($vend==""){
        $vendors = "-";
      }
    }
  } else {

    if($rowtrans['customer_id'] == 'CASH'){
      $vendors = "CASH";
    } else {
      if(substr($rowtrans['customer_id'], 0, 2) == '2-'){
        $qryD="select name from customer where sno='".substr($rowdist['customer_id'], 2)."'";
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

  if($rowtrans['remarks'] == 'Out Stock'){
    $remarks =  "OS-".$rowtrans['order_id'];
  } else if($rowtrans['remarks'] == 'Locked Stock'){
    $remarks =  "LS-".$rowtrans['order_id'];
  } else {
    $remarks = $rowtrans['remarks'];
  }


    echo $i."\t".$vendors."\t".$rowtrans['product_name']."\t".$location."\t".$rowtrans['vehcle_no']."\t".$rowtrans['add_date']."\t".$rowtrans['price']."\t".$rowtrans['product_cr']." ".$uoms."\t".$rowtrans['lock_stock']." ".$uoms."\t".$rowtrans['product_dr']." ".$uoms."\t".$remarks."\n";



$i++; 
     
}

?>




<?php
}
?>