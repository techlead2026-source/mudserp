<!DOCTYPE html>
<!-- Page added by deepak jangir on 30/07/2015 code for importing using csv file -->
<?php
include_once('chklogin.php');
     if ($val==1){

        $email_duplicate = "0";
        $phone_no_duplicate = "0";
        $company_duplicate = "0";
        $qrytransv="select phone_no_duplicate, email_duplicate, company_duplicate from sales_setup where company_id='".$_SESSION['company_id']."'";
        $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
        $rowre = mysql_fetch_assoc($rstransv); 
        if($rowre){ 
            $phone_no_duplicate = $rowre['phone_no_duplicate'];
            $email_duplicate = $rowre['email_duplicate'];
            $company_duplicate = $rowre['company_duplicate'];
        }
		
if (isset($_POST['upload'])){
    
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
    if($email_duplicate == '2'){
        $numEmail = "0";
        $blankEmail = "0";
    } else {
        $queryck="select sno from lead_info where company='".$_SESSION['company']."' and email= '".mysql_real_escape_string($emapData[3])."'";
        $rstrans = $conn->query($queryck);
        $numEmail =  $rstrans->num_rows;
        $blankEmail = "0";
        if($emapData[3] ==' ' && $emapData[3] ==''){
            $blankEmail = "1";
        }
    }
    if($phone_no_duplicate == '2'){
        $numPhone = "0";
        $blankPhone = "0";
    } else {
        $queryck="select sno from lead_info where company='".$_SESSION['company']."' and contact= '".mysql_real_escape_string($emapData[2])."' ";
        $rstrans = $conn->query($queryck);
        $numPhone =  $rstrans->num_rows;
        $blankPhone = "0";
        if($emapData[2] ==' ' && $emapData[2] ==''){
            $blankPhone = "1";
        }
    }

    if($company_duplicate == '2'){
        $numCompany = "0";
        $blankCompany = "0";
    } else {
        $queryck="select sno from lead_info where company='".$_SESSION['company']."' and contact= '".mysql_real_escape_string($emapData[2])."' ";
        $rstrans = $conn->query($queryck);
        $numCompany =  $rstrans->num_rows;
        $blankCompany = "0";
        if($emapData[0] ==' ' && $emapData[0] ==''){
            $blankCompany = "1";
        }
    }

    /*
    echo $numEmail . "Num Email";
    echo "<br>";
    echo $numPhone . "Num Phone";
    echo "<br>";
    echo $numCompany . "Num Company";
    echo "<br>";
    echo $blankEmail . "Blank Email";
    echo "<br>";
    echo $blankPhone . "Blank Phone";
    echo "<br>";
    echo $blankCompany . "Blank Company";
    echo "<br>";
    echo $company_duplicate . "Company Dulicate";

    die();
    */
    
    if ($numPhone==0 && $numEmail==0 && $blankEmail == 0 && $blankPhone == 0){

        $query1="insert into lead_info (lead_company,person_name,lead_adder,assign_to,contact,email,date,next_call,last_update,address,remark,source,company,product_s,product,status,dealsize) 
                values ('".mysql_real_escape_string($emapData[0])."','".mysql_real_escape_string($emapData[1])."','".$rowuser['name']."','".$rowuser['name']."',
                        '".mysql_real_escape_string($emapData[2])."' ,'".mysql_real_escape_string($emapData[3])."','".mysql_real_escape_string($date)."',
                        '".mysql_real_escape_string($next_call)."','".mysql_real_escape_string($dateTime)."','".mysql_real_escape_string($emapData[6])."','".mysql_real_escape_string($emapData[7])."','".mysql_real_escape_string($emapData[8])."','".$_SESSION['company']."','".mysql_real_escape_string($emapData[9])."','".mysql_real_escape_string($emapData[10])."','".mysql_real_escape_string($emapData[11])."','".mysql_real_escape_string($emapData[12])."')";  echo "<br><br>";
        $rstrans = mysql_query($query1, $db) or die (mysql_error($db));

        $rtr++;
    }
        
                    }
                }
        }
        $count1 = $count-1;
 print'<script>alert("'.$rtr.' out of '.$count1.' Leads successfully added.");window.location="lead.php?p=1";</script>';  
 //print'<script>alert("'.$rtr.' out of '.$count.' Contacts successfully added. Pls correct Date format of Balance Contacts (If Any).");window.location="lead.php?p=1";</script>';  
	}
	else { print'<script>alert ("Please first select lead details file for upload");history.back();</script>'; }
}

}
?>