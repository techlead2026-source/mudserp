<?php require_once __DIR__.'/mysql_compat.php'; /* PHP8 helpers */
     include_once('chklogin.php');
     if ($val==1)
     {
require_once('config.php');
$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "";

 
 
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=messagereport .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
   <?PHP
$qry="SELECT * FROM `transections` where sno like '".$_GET['sno']."' and userid='".$_COOKIE['user_id']."'";
//echo $qry;
             $sep = "\t"; //tabbed character
$result=  mysql_query($qry,$db);
$roow= mysql_fetch_array($result);
 $nummb=$roow['nums'];
$pieces = explode(",", $nummb);
echo "\t Sno \t Numbers\t Message  \t Credit \t Date \t Route \n";
for ($i=0; $i<php8_count($pieces); $i++)
{
    $p=$i+1;
    echo "\t ".$p."\t";
 echo $pieces[$i]." \t ".$roow['msg']."\t ".$roow['msgcnt']." \t ".$roow['logtime']." \t ".$roow['route']."  \t \n";

}
    
     }
     ?>
   