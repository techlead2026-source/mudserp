<?php
   include_once('chklogin.php');
     if ($val==1)
     {

$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Customer Details";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Customer Agreement Details .$file_ending");
HEADER("Pragma: no-cache");
// HEADER("Expires: 0");
?>
<?php

$qrytrans="select * from customer where company='".$_SESSION['company']."'"; 
$result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));

echo "Customer ID" ."\t". "Folio No." ."\t". "Service" ."\t". "Name of Script" ."\t". "No of Shares" ."\t". "Price of Shares  \t Value of Shares  \t Muds Fees Option \t Percentage  \t Fixed Fee  \t On Account Advance  \t Mile Stone Date  \t G Suite Link \t Broker Name ";
$i=1;
while ($rowtrans = mysql_fetch_array($result1))
{

    echo $rowtrans['sno']."\t"."\t".""."\t".""."\t".""."\t".""."\t".""."\t".""."\t"."\t".""."\t"." \n";
$i++; 
     
}

?>



<?php
}
?>