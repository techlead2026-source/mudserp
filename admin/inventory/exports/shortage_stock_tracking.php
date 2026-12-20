<?php
     include_once('../chklogin.php');
     if ($val==1)
     {
         visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

require_once('../../config.php');
$Use_Title = 1;
$now_date = DATE('m-d-Y H:i');
$title = "Shortage Stock Tracking List";

$file_type = "vnd.ms-excel";
$file_ending = "xls";

HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Shortage Stock Tracking .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php

$e_date = date('Y-m-d');
        if (!empty($_GET['search'])) {
             $s_date =$_GET['s_date'];
             $e_date = $_GET['e_date'];

          if(!empty($_GET['w_name'])){
            $ware_s = " and b.warehouse = '".$_GET['w_name']."' ";
          } else {
            $ware_s = "";
          }
            $aaa="date(a.add_date) between '".$s_date."' and '".$e_date."' and a.company='".$_SESSION['company']."' $ware_s";

        }
        else {
            $aaa="a.company='".$_SESSION['company']."'";

        }




$qrytrans="select a.*, b.warehouse from products a, products_trans b where a.sno = b.product_id AND  $aaa AND b.warehouse > 0 AND a.msq >= a.quantity GROUP BY a.sno, b.warehouse order by a.sno desc";
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t".$title."\n";

echo "SNo" ."\t"."Category" ."\t"."Product Name/Grade" ."\t"."Warehouse" ."\t". "MSQ"."\t". "MoQ"."\t"."Balance Stock" ."\n"; 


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


    echo $i."\t".$rowtrans['category']."\t".$rowtrans['product']."\t".$location."\t".$rowtrans['msq']."\t".$rowtrans['moq']."\t".$rowtrans['quantity']."\n";



$i++; 
     
}

?>



<?php
}
?>