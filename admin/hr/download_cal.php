<?php
   include_once('chklogin.php');
     if ($val==1)
     {

$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
    $title = "Leave Calendar Details";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
   $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')
   HEADER("Content-Type: application/$file_type");
   HEADER("Content-Disposition: attachment; filename=Calender Details .$file_ending");
   HEADER("Pragma: no-cache");
   HEADER("Expires: 0");
?>
<?php
//      $qrytrans="select * from `leave` where ".$aaa." order by id limit $s,15";
  $qrytrans="select * from `leave` where company_id='".$_SESSION['company_id']."' order by id";
			  
         $result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
         echo $_SESSION['company']."\n";
     echo "\t\t\t".$title."\n";


  echo "id" ."\t". "FROM DATE" ."\t". "TO DATE" ."\t". "NO. OF DAYS" ."\t". "LEAVE REMARKS" ."\n";
    $i=1; 
      while ($rowtrans = mysql_fetch_array($result1))
{
	                           $startdate=strtotime($rowtrans['s_date']);
							   $enddate=strtotime($rowtrans['e_date']);
							   $no_of_days=($enddate-$startdate)/(60*60*24)+1;
	 echo $i."\t".$rowtrans['s_date']."\t".$rowtrans['e_date']."\t".$no_of_days."\t".$rowtrans['comment']."\n";

    $i++; 
     
   }

   ?>



   <?php
   }
   ?>