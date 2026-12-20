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
HEADER("Content-Disposition: attachment; filename=Customer Details .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php
if(isset($_GET['search']))
    {
				 
        $aaa="and name like '%".$_GET['userid']."%' and contact like '%".$_GET['mobile']."%'";
                  
    }
    else 
	{
        $aaa="";
                
    }
			  
			  $qrytrans="select * from customer where company='".$_SESSION['company']."'"; //and name like '%".$_GET['userid']."%' and contact like '%".$_GET['mobile']."%'";
$result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";


// echo "SNo" ."\t". "Company Name" ."\t". "Contact Person" ."\t". "Mobile" ."\t". "Email" ."\t". "Address" ."\n";
echo "SNo" ."\t". "Company Name" ."\t". "Contact Person"  ."\t". "Address" ."\n";
$i=1; 
while ($rowtrans = mysql_fetch_array($result1))
{
	 // echo $i."\t".$rowtrans['name']."\t".$rowtrans['userid']."\t".$rowtrans['contact']."\t".$rowtrans['email']."\t".$rowtrans['address']."\n";


		$address = str_replace(array("\r", "\n"), ' ', $rowtrans['address']);
		
		
		echo $i."\t".$rowtrans['name']."\t".$rowtrans['userid']."\t".$address."\n";

$i++; 
     
}

?>



<?php
}
?>