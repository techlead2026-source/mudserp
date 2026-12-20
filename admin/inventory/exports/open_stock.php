<?php
     include_once('../chklogin.php');
     if ($val==1)
     {
         visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

require_once('../../config.php');
$Use_Title = 1;
$now_date = DATE('m-d-Y H:i');
$title = "Stock IN List";

$file_type = "vnd.ms-excel";
$file_ending = "xls";

HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Open Stock .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php

if (!empty($_GET['search'])) {

  $s_date =$_REQUEST['s_date'];
  $e_date = $_REQUEST['e_date'];

  if(!empty($_GET['w_name'])){
  $ware_s = " and warehouse = '".$_GET['w_name']."' ";
  } else {
  $ware_s = "";
  }


  $vehcle_nos = $_GET['vehcle_no'];
  $vehcle_nos = str_replace(' ','',$vehcle_nos); 
  $vehcle_nos = preg_replace('/\s+/','',$vehcle_nos);
  $vehcle_nos = strtoupper($vehcle_nos);

    $aaa=" and vendor LIKE '%".$_GET['vendor']."%' {$ware_s} AND category like '%".$_GET['category']."%'  and product like '%".$_GET['product']."%' and ((balance!=0) && (quantity!=0)) and vehcle_no like '%".$vehcle_nos."%' and date(date) between '".$s_date."' and '".$e_date."'";
  
} else {
  $e_date = date('Y-m-d');
  $aaa=" and ((balance!=0) && (quantity!=0))";

}



$qrytrans="select * from products_trans where company='".$_SESSION['company']."' $aaa order by sno DESC";
//echo $qrytrans;
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";

echo "SNo" ."\t"."Invt. ID" ."\t". "Vendor" ."\t". "Product Category" ."\t". "Product Name/Grade" ."\t". "Warehouse" ."\t". "Vehicle No" ."\t". "In Stock" ."\t". "Rate"."\t"."Remark"."\t". "Date" ."\n";
$i=1; 
while ($rowtrans = mysql_fetch_array($result1))
{
  $vendors = "";
  if($rowtrans['vendor'] == 'Opening Balance'){
    $vendors =  "Opening Balance";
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


    echo $i."\t".$rowtrans['sno']."\t".$vendors."\t".$rowtrans['category']."\t".$rowtrans['product']."\t".$location."\t".$rowtrans['vehcle_no']."\t".$rowtrans['quantity']." ".$uoms."\t".$rowtrans['price']."\t".$rowtrans['remarks_o']."\t".$rowtrans['date']."\n";



$i++; 
     
}

?>





<?php
}
?>