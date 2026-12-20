<?php
     include_once('chklogin.php');
     if ($val==1)
     {

$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Target Details";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=target_Details .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php
//if(isset($_GET['search']))
//              {
//				 
//                  $aaa="and name like '%".$_GET['userid']."%' and source like '%". mysql_real_escape_string($_GET['source'])."%' and contact like '%".$_GET['mobile']."%'";
//                  
//              }
//              else {
//                  $aaa="";
//                
//              }
	function get_emp_name($user_id,$db){
            $qry_emp="select name from user  where sno='".$user_id."' and company='".$_SESSION['company']."'";
                    $rs_emp = mysql_query($qry_emp,$db);
                    $row_emp=mysql_fetch_array($rs_emp);
                    $emp_name=$row_emp['name'];
                    return $emp_name;
        }		  
$qrytrans="select * from emp_target where company_id='".$_SESSION['company_id']."'"; //and name like '%".$_GET['userid']."%' and source like '%". mysql_real_escape_string($_GET['source'])."%' and contact like '%".$_GET['mobile']."%'";
$result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";



echo "SNo" ."\t". "Target" ."\t". "Target For" ."\t". "Month" ."\t". "Year" ."\t"."Target" ."\t"."Lead Target(Reported)" ."\t"."Lead Target(Converted)" ."\t". "Set Conversion(Ratio)"."\n";
$i=1; 
while ($rowtrans = mysql_fetch_array($result1))
{

    if($rowtrans['target_type'] == '2'){
        $target = "Product/Service";
    } else if($rowtrans['target_type'] == '3'){
        $target = "Product Category";
    } else if($rowtrans['target_type'] == '4'){
        $target = "Lead Source";
    } else {
        $target = "Sales Person";
    }

    if($rowtrans['target_type'] == '2'){
      if($rowtrans['emp_type'] == 's'){
          $qry_emp="select sno, service from services  where sno='".$rowtrans['emp_id']."' and company='".$_SESSION['company']."'";
          $rs_emp = mysql_query($qry_emp,$db);
          $row_emp=mysql_fetch_array($rs_emp);
          $emp_name = $row_emp['service'];
      } else {
          $qry_emp="select sno, product from products  where sno='".$rowtrans['emp_id']."' and company='".$_SESSION['company']."'";
          $rs_emp = mysql_query($qry_emp,$db);
          $row_emp=mysql_fetch_array($rs_emp);
          $emp_name = $row_emp['product'];
      }
    } else if($rowtrans['target_type'] == '3'){
      if($rowtrans['emp_type'] == 's'){
          $qry_emp="select category from services  where sno='".$rowtrans['emp_id']."' and company='".$_SESSION['company']."'";
          $rs_emp = mysql_query($qry_emp,$db);
          $row_emp=mysql_fetch_array($rs_emp);
          $emp_name = $row_emp['category'];
      } else {
          $qry_emp="select category from products  where sno='".$rowtrans['emp_id']."' and company='".$_SESSION['company']."'";
          $rs_emp = mysql_query($qry_emp,$db);
          $row_emp=mysql_fetch_array($rs_emp);
          $emp_name = $row_emp['category'];
      }
    } else if($rowtrans['target_type'] == '4'){
        $emp_name = $rowtrans['lead'];
    } else {
      $emp_name = get_emp_name($rowtrans['emp_id'],$db);
    }

    
	 echo $i."\t".$target."\t".$emp_name."\t".date('F', mktime(0, 0, 0, $rowtrans['month'], 10))."\t".$rowtrans['Year']."\t".$rowtrans['target_amt']."\t".$rowtrans['l_trg_report']."\t".$rowtrans['l_trg_convert']."\t".$rowtrans['s_conv_ratio']."%\n";

$i++; 
     
}

?>


<?php
}
?>