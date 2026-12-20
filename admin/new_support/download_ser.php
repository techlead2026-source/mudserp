<?php
     include_once('chklogin.php');
     if ($val==1)
     {
     visited($_SERVER['REMOTE_ADDR'], 'Downloaded:Help Desk Management/Downloaded Services Pdf', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Service Details";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Services Details .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php
if(isset($_GET['search']))
              {
				 
                  $aaa="and name like '%".$_GET['userid']."%' and source like '%". mysqli_real_escape_string($db, $_GET['source'])."%' and contact like '%".$_GET['mobile']."%'";
                  
              }
              else {
                  $aaa="";
                
              }
			  
$qrytrans="select * from services where company='".$_SESSION['company']."'"; //and name like '%".$_GET['userid']."%' and source like '%". mysqli_real_escape_string($db, $_GET['source'])."%' and contact like '%".$_GET['mobile']."%'";
$result1 = mysqli_query($db, $qrytrans) or die (mysqli_error($db));
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";


echo "SNo" ."\t". "Service Name" ."\t". "Serive Category" ."\t". "Remark" ."\n";
$i=1; 
while ($rowtrans = mysqli_fetch_array($result1))
{
	 echo $i."\t".$rowtrans['service']."\t".$rowtrans['category']."\t".$rowtrans['remark']."\n";

$i++; 
     
}

?>



<?php
}
?>