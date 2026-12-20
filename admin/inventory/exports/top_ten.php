<?php
     include_once('../chklogin.php');
     if ($val==1)
     {
         visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

require_once('../../config.php');
$Use_Title = 1;
$now_date = DATE('m-d-Y H:i');
$title = "Top 10 Products List";

$file_type = "vnd.ms-excel";
$file_ending = "xls";

HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Top Ten .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php


$e_date = date('Y-m-d');
        if (!empty($_GET['search'])) {

          if(!empty($_GET['w_name'])){
            $ware_s = "  warehouse = '".$_GET['w_name']."' and ";
          } else {
            $ware_s = "";
          }
             $s_date =$_GET['s_date'];
             $e_date = $_GET['e_date'];
            $aaa=" $ware_s date(add_date) between '".$s_date."' and '".$e_date."' and company='".$_SESSION['company']."'";

        }
        else {

            $aaa=" company='".$_SESSION['company']."'";

        }



$qrytrans="select sum(product_dr) as total_sales,product_name, warehouse from stock_trans where $aaa  GROUP BY product_name, warehouse order by total_sales desc LIMIT 0, 10";
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t".$title."\n";

echo "SNo" ."\t"."Product Name/Grade" ."\t". "Warehouse"."\t"."Quantity" ."\n";


$i=1; 
while ($rowtrans = mysql_fetch_array($result1))
{
  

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


    echo $i."\t".$rowtrans['product_name']."\t".$location."\t".$rowtrans['total_sales']."\n";



$i++; 
     
}

?>




<?php
}
?>