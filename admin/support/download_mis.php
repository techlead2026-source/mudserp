<?php
   include_once('chklogin.php');
     if ($val==1)
     {

$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "MIS Report";
$file_type = "vnd.ms-excel";
 $file_ending = "xls";


HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=MIS Report .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php





              // Stage 1
echo  "\n". "Stage 1" . "\n";

              $qrytrans="select count(stage1) as c,stage1 from stage_master_status where company_id = '".$_SESSION['company_id']."' group by stage1 "; 
              $result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
while ($rowtrans = mysql_fetch_array($result1)){
              // print_r($rowtrans);

echo $rowtrans['stage1'] ."\t".  $rowtrans['c'] ."\n";



}

              // Stage 2

echo "\n". "Stage 2" . "\n";
 $qrytrans="select count(stage2) as c,stage2 from stage_master_status where company_id = '".$_SESSION['company_id']."' group by stage2 "; 
              $result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
while ($rowtrans = mysql_fetch_array($result1)){
echo $rowtrans['stage2'] ."\t".  $rowtrans['c'] ."\n";
}

echo "\n". "Stage 3" . "\n";
 $qrytrans="select count(stage3) as c,stage3 from stage_master_status where company_id = '".$_SESSION['company_id']."' group by stage3 "; 
              $result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
while ($rowtrans = mysql_fetch_array($result1)){
echo $rowtrans['stage3'] ."\t".  $rowtrans['c'] ."\n";
}



echo "\n". "Stage 4" . "\n";
 $qrytrans="select count(stage4) as c,stage4 from stage_master_status where company_id = '".$_SESSION['company_id']."' group by stage4 "; 
              $result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
while ($rowtrans = mysql_fetch_array($result1)){
echo $rowtrans['stage4'] ."\t".  $rowtrans['c'] ."\n";
}




echo "\n". "Stage 5" . "\n";
 $qrytrans="select count(stage5) as c,stage5 from stage_master_status where company_id = '".$_SESSION['company_id']."' group by stage5 "; 
              $result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
while ($rowtrans = mysql_fetch_array($result1)){
echo $rowtrans['stage5'] ."\t".  $rowtrans['c'] ."\n";
}



echo "\n". "Stage 6" . "\n";
 $qrytrans="select count(stage6) as c,stage6 from stage_master_status where company_id = '".$_SESSION['company_id']."' group by stage6 "; 
              $result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
while ($rowtrans = mysql_fetch_array($result1)){
echo $rowtrans['stage6'] ."\t".  $rowtrans['c'] ."\n";
}



echo "\n". "Stage 7" . "\n";
 $qrytrans="select count(stage7) as c,stage7 from stage_master_status where company_id = '".$_SESSION['company_id']."' group by stage7 "; 
              $result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
while ($rowtrans = mysql_fetch_array($result1)){
echo $rowtrans['stage7'] ."\t".  $rowtrans['c'] ."\n";
}



}

          
?>