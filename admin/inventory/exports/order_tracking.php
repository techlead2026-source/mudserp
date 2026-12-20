<?php
     include_once('../chklogin.php');
     if ($val==1)
     {
         visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

require_once('../../config.php');
$Use_Title = 1;
$now_date = DATE('m-d-Y H:i');
$title = "Order Tracking List";

$file_type = "vnd.ms-excel";
$file_ending = "xls";

HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Order Tracking .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php





$e_date = date('Y-m-d');
        if (!empty($_GET['search'])) {

             $s_date =$_GET['s_date'];
             $e_date = $_GET['e_date'];

          if(!empty($_GET['w_name'])){
            $ware_s = "  warehouse = '".$_GET['w_name']."' and ";
          } else {
            $ware_s = "";
          }

            $aaa="$ware_s date between '".$s_date."' and '".$e_date."' and company='".$_SESSION['company']."'";

        }
        else {

            $aaa=" company='".$_SESSION['company']."'";

        }



$qrytrans="select sum(quantity) as total_quantity, product, category, warehouse from track_order where $aaa  GROUP BY product, warehouse";
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t".$title."\n";

echo "SNo" ."\t"."Product Name/Grade" ."\t". "Category"."\t". "Warehouse"."\t"."Quantity" ."\n";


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


    echo $i."\t".$rowtrans['product']."\t".$rowtrans['category']."\t".$location."\t".$rowtrans['total_quantity']."\n";



$i++; 
     
}

?>



<?php
}
?>