<!DOCTYPE html>
<!-- Page added by deepak jangir on 30/07/2015 code for importing using csv file -->
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		
if (isset($_POST['upload']))
         {
    
	$filename=$_FILES["file"]["tmp_name"];
	$target_file = basename($_FILES["file"]["name"]);
	$FileType = pathinfo($target_file,PATHINFO_EXTENSION);
	if($FileType != "csv") {
           
    echo"<script>alert('Sorry, only csv files are allowed.');history.back();</script>";
    
}
	elseif($_FILES["file"]["size"] > 0)
    {
            
	$file = fopen($filename, "r");
	$count = 0; 
        $rtr=0;
	while (($emapData = fgetcsv($file, 10000, ",")) !== FALSE)
        {
                $count++;                                     

            if($count>1){
$date = '';
                $qryuser="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
              $rsuser = mysql_query($qryuser) or die (mysql_error($db));
              $rowuser = mysql_fetch_assoc($rsuser);
                    if($emapData[4]=='')
                    {
        		$date1 = date("Y-m-d");
                    }
                    else {
//                        $date = strtotime($emapData[4]);
//        		$date = date("Y-m-d",$date);
                         $date1 = $emapData[4]; 
                    } 
//                     echo "<br>KKR<br>";
                    $date_4 = strtotime($date1);
//                    echo "<br>KKR2<br>";
                    $df1=date("Y-m-d",$date_4);
                      $date_5 = strtotime($df1);
//                     echo "<br>KKR3<br>";
                     if($date_4 == $date_5) {
                         if (preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/",$df1)) {
                            $date2 = strtotime($date1);
                            $date = date("Y-m-d",$date2);
                        } else {
//                            echo "error";
//                            print'<script>alert ("Please Fill Valid Date format");</script>';
                        }
                     }else{
//                         echo "date error";
//                            print'<script>alert ("Please Fill Valid Date format");</script>';
        //                 print'<script>alert ("Please Fill Valid Date format");history.back();</script>';
                     }
                     
                     $dateTime = date('Y-m-d h:i:s');
                    $next_call = date("Y-m-d");
                    if($emapData[5]=='') { }
                    else {
                         $next_date1 = $emapData[5]; 
//                        $next_call = strtotime($emapData[5]);
//                        $next_call = date("Y-m-d",$next_call);
                    }
//                    ------------
                     $next_date_4 = strtotime($next_date1); 
                    $next_df1=date("Y-m-d",$next_date_4);
                      $next_date_5 = strtotime($next_df1);
 
                     if($next_date_4 == $next_date_5) {
                         if (preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/",$next_df1)) {
                            $date2 = strtotime($next_date1);
                            $next_call = date("Y-m-d",$date2);
                        } 
                     }
//                    ------------
                     
                    if($date){
        
        $queryck="select sno from lead_info where company='".$_SESSION['company']."' and (contact= '".mysql_real_escape_string($emapData[2])."' OR email= '".mysql_real_escape_string($emapData[3])."')";
        $rstrans = $conn->query($queryck);
        $num=  $rstrans->num_rows;
        if ($num==0 ){

         $query1="insert into lead_info (lead_company,person_name,lead_adder,assign_to,contact,email,date,next_call,last_update,address,remark,source,company,product_s,product,status,dealsize) 
                values ('".mysql_real_escape_string($emapData[0])."','".mysql_real_escape_string($emapData[1])."','".$rowuser['name']."','".$rowuser['name']."',
                        '".mysql_real_escape_string($emapData[2])."' ,'".mysql_real_escape_string($emapData[3])."','".mysql_real_escape_string($date)."',
                        '".mysql_real_escape_string($next_call)."','".mysql_real_escape_string($dateTime)."','".mysql_real_escape_string($emapData[6])."','".mysql_real_escape_string($emapData[7])."','".mysql_real_escape_string($emapData[8])."','".$_SESSION['company']."','".mysql_real_escape_string($emapData[9])."','".mysql_real_escape_string($emapData[10])."','".mysql_real_escape_string($emapData[11])."','".mysql_real_escape_string($emapData[12])."')";
        $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
        $rtr++;
                    }
                }
            }
        }
// print'<script>alert("successfully added '.$count.' Lead");window.location="lead.php?p=1";</script>';  
 print'<script>alert("'.$rtr.' out of '.$count.' Contacts successfully added. Pls correct Date format of Balance Contacts (If Any).");window.location="lead.php?p=1";</script>';  
	}
	else { print'<script>alert ("Please first select lead details file for upload");history.back();</script>'; }
}

}
?>