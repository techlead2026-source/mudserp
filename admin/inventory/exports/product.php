<?php
     include_once('../chklogin.php');
     if ($val==1)
     {
         visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

require_once('../../config.php');
$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Products List";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')

HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Products .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php

if (!empty($_GET['search'])) {

    $aaa = " category like '%" . $_GET['category'] . "%' and sub_category like '%" . $_GET['sub_category'] . "%' and product like '%" . $_GET['product'] . "%' AND company='".$_SESSION['company']."'";
  } else {
    $aaa = " company='".$_SESSION['company']."'";
  }



$qrytrans="select * from products where $aaa order by sno DESC";
//echo $qrytrans;
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";


echo "SNo" ."\t"."P-ID" ."\t". "Category" ."\t". "Sub-Category" ."\t". "Product Name/Grade" ."\t". "HSN" ."\t". "MSQ" ."\t". "MOQ" ."\t". "Last Update Date" ."\n";
$i=1; 
while ($rowtrans = mysql_fetch_array($result1))
{

    echo $i."\t".$rowtrans['sno']."\t".$rowtrans['category']."\t".$rowtrans['sub_category']."\t".$rowtrans['product']."\t".$rowtrans['hsn']."\t".$rowtrans['msq']."\t".$rowtrans['moq']."\t".$rowtrans['add_date']."\n";

$i++; 
     
}

?>





<?php
}
?>