<?php
   include_once('chklogin.php');
     if ($val==1)
     {

$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Lead Details";                            
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

$file_type = "vnd.ms-excel";
$file_ending = "xls";

// header info for browser: determines file type ('.doc' or '.xls')
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Lead Details .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");



// die;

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

    $aaa="where stage_master_status.ros = 'Recovery Of Shares' and  stage_master_status.company_id='".$_SESSION['company_id']."'  ";


                                  $qrytransv2 = "SELECT * FROM lead_research_convert   where lead_id = '".$_GET['id']."' and company_id = '".$_SESSION['company_id']."'  ";

              // $qrytrans="select * from stage_master_status where ros = 'Recovery Of Shares' or ros = 'ROS DATA' or ros = 'ROS Super HV' or ros = 'ROS HV' or ros = 'ROS-RIL' or ros = 'Broker ROS' and company_id='".$_SESSION['company_id']."' order by id DESC limit 1,100  "; //and name like '%".$_GET['userid']."%' and contact like '%".$_GET['mobile']."%'";


$result1 = mysql_query($qrytransv2, $db) or die (mysql_error($db));


echo "SNo" ."\t". "Company Name " ."\t". "Investor First Name " ."\t". "Father/Husband First Name " ."\t". "Address" ."\t". "Country" ."\t". "State \t District  \t Pin Code   \t Folio Number   \t DP Id-Client Id-Account Number   \t Number of shares    \t SRN Live Share price  \t Valuation  \t Select IEPF  \t Date of Transfer to IEPF    "  . "\n";
$i=1; 
while ($rowtrans = mysql_fetch_array($result1))
{


                                                          $user_id = $_SESSION['user_id'];
                             

    // if ($user_id == "MMPL" or $user_id == "Borg Team") {
    if ($user_id == "mmpl" or $user_id == 'demo' or $_SESSION['research'] == 'yes' and  $_SESSION['phone_p'] == "yes" ) {
      # code...
        $contact = $row['contact'];
      
        $script_code = $row['script_code'];
    }else{

    $contact = $row['contact'];
    $contact = md5($contact);
    $script_code = $row['script_code'];                      
    $script_code = md5($script_code);

  }
    if ($user_id == "mmpl" or $user_id == 'demo' or $_SESSION['research'] == 'yes' and  $_SESSION['email_p'] == "yes" ) {
              $email = $row['email'];

    }else{
       $email = $row['email'];
    $email = md5($email);
    }

     if ($user_id == "mmpl" or $user_id == 'demo' or $_SESSION['research'] == 'yes' and  $_SESSION['company_p'] == "yes" ) {
              $company_name = $row['company_name'];
    }else{
       $company_name = $row['company_name'];
    $company_name = md5($company_name);
    } 

    if ($user_id == "mmpl" or $user_id == 'demo' or $_SESSION['research'] == 'yes' and  $_SESSION['lead_follio_encript'] == "yes" ) {
           $follio_no = $row['follio_no'];
    }else{
       $follio_no = $row['follio_no'];
    // $follio_no = md5($follio_no);
    }


       $qrytransv21 = "SELECT * FROM script_master_bouns_year where script_namee='".$rowtrans['company_name']."'  ";
    
                                $rstransv21 = mysql_query($qrytransv21, $db) or die(mysql_error($db));
                                $row11 = mysql_fetch_assoc($rstransv21);
                                $valuation_result = $rowtrans['no_of_shares'] * $row11['last_pricee'];


    echo $i."\t".$company_name."\t".$rowtrans['invester_first_name']."\t".$rowtrans['fh_first_name']."\t".$rowtrans['address']."\t".$rowtrans['country']."\t".$rowtrans['state']."\t".$rowtrans['district']."\t".$rowtrans['pin_code']."\t".$follio_no."\t".$rowtrans['account_no']."\t".$rowtrans['no_of_shares']."\t".$row11['last_pricee']."\t".$valuation_result."\t".$rowtrans['ief_type']."\t".$rowtrans['date_of_transfer_ief']."    \n";
$data_sho='';
$i++; 



     
}

?>



<?php
}
?>