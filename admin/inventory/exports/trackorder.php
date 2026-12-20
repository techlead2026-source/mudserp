<?php
     include_once('../chklogin.php');
     if ($val==1)
     {
         visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

require_once('../../config.php');
$Use_Title = 1;
$now_date = DATE('m-d-Y H:i');
$title = "Track Order List";

$file_type = "vnd.ms-excel";
$file_ending = "xls";

HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Track Order .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php
$aav= "";
if($_REQUEST['od_status'] != ''){
    $aav= " status = '".$_REQUEST['od_status']."' and "; 
}

if (!empty($_GET['search'])) {

  if(!empty($_REQUEST['s_date'])){
    $s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
  } else {
    $s_date = date('2000-m-d');
  }
  $e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));

  if(!empty($_GET['w_name'])){
    $ware_s = " and warehouse = '".$_GET['w_name']."' ";
  } else {
    $ware_s = "";
  }

  $aaa = " order_id like '%".$_GET['order']."%' and distributor like '%".$_GET['Distributor']."%' and product like '%".$_GET['product_name']."%' and status like '%".  mysql_real_escape_string($_GET['status'])."%' and company='".$_SESSION['company']."' and date(date) between '".$s_date."' and '".$e_date."' $ware_s";

} else {
    $e_date = date('Y-m-d');
    $aaa=" company='".$_SESSION['company']."'";

}



$qrytrans="select * from track_order where $aav $aaa order by sno desc";
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";

echo "SNo" ."\t"."Order Id" ."\t". "Distributor/Customers". "\t". "Product Name/Grade" ."\t". "Warehouse" ."\t". "Quantity" ."\t". "Price" ."\t"."Amount" ."\t". "Date" ."\t"."status" ."\n";

$i=1; 
while ($rowtrans = mysql_fetch_array($result1))
{
  $vendors = "";
  if(substr($rowtrans['distributor'], 0, 2) == '2-'){
  $qryD="select name from customer where sno='".substr($rowtrans['distributor'], 2)."'";
  $rsD = mysql_query($qryD) or die (mysql_error($db));
  while($rowD = mysql_fetch_assoc($rsD)){
      $vendors = $rowD['name'];
  }
} else {
  $qryD="select enterprise_name from distributors where id='".substr($rowtrans['distributor'], 2)."'";
  $rsD = mysql_query($qryD) or die (mysql_error($db));
    while($rowD = mysql_fetch_assoc($rsD)){
    $vendors = $rowD['enterprise_name'];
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


    echo $i."\t".$rowtrans['order_id']."\t".$vendors."\t".$rowtrans['product']."\t".$location."\t".$rowtrans['quantity']." ".$uoms."\t".$rowtrans['price']."\t".$rowtrans['balance']."\t".$rowtrans['date']."\t".$rowtrans['status']."\n";



$i++; 
     
}

?>


<?php
}
?>