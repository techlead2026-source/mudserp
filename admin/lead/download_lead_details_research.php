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


	function getUserIP() {
		if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
			return $_SERVER['HTTP_CLIENT_IP'];
		} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
			return $_SERVER['HTTP_X_FORWARDED_FOR'];  // If behind proxy
		} else {
			return $_SERVER['REMOTE_ADDR'];
		}
	}

	$ip = getUserIP();

  if(isset($_GET['search']))
    {
      $aaa="and name like '%".$_GET['userid']."%' and contact like '%".$_GET['mobile']."%'";              
    }
    else 
    {
        $aaa="";            
    }

    $aaa="where stage_master_status.ros = 'Recovery Of Shares' and  stage_master_status.company_id='".$_SESSION['company_id']."'  ";


                                  // $qrytransv2 = "SELECT * FROM lead_research_convert   where lead_id = '".$_GET['id']."' and company_id = '".$_SESSION['company_id']."'  ";
$idd = trim($_GET['id'],'"');;

sleep(2);

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => "http://rosapp.mudserp.co.in/user/research/reserch_convert_lead_data.php?id=".$idd."&company_id=527&ip_add=".$ip."",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_HTTPHEADER => array(
    'Cookie: PHPSESSID=qcpnlp4t77bgp00p53v5o5rs1e'
  ),
));

$response = curl_exec($curl);

curl_close($curl);

$response = json_decode($response,true);
              // $qrytrans="select * from stage_master_status where ros = 'Recovery Of Shares' or ros = 'ROS DATA' or ros = 'ROS Super HV' or ros = 'ROS HV' or ros = 'ROS-RIL' or ros = 'Broker ROS' and company_id='".$_SESSION['company_id']."' order by id DESC limit 1,100  "; //and name like '%".$_GET['userid']."%' and contact like '%".$_GET['mobile']."%'";


// $result1 = mysql_query($qrytransv2, $db) or die (mysql_error($db));


echo "SNo" ."\t". "Company Name " ."\t". "Investor First Name " ."\t". "Second Shareholder Name " ."\t". "Third Shareholder Name " ."\t". "Father/Husband First Name " ."\t". "Address" ."\t". "Country" ."\t". "State \t District  \t Pin Code   \t Folio Number   \t DP Id-Client Id-Account Number   \t Number of shares    \t SRN Live Share price  \t Valuation  \t Select IEPF  \t Date of Transfer to IEPF    "  . "\n";
$i=1; 
// while ($rowtrans = mysql_fetch_array($result1))
                                    foreach ($response as $rowtrans) {

                                      $rowtrans = json_decode($rowtrans,true);





    $qrytransv21 = "SELECT * FROM script_master_bouns_year where script_namee='".$rowtrans['company_name']."'  ";
    
                                $rstransv21 = mysql_query($qrytransv21, $db) or die(mysql_error($db));
                                $row11 = mysql_fetch_assoc($rstransv21);
                                $valuation_result = $rowtrans['no_of_shares'] * $row11['last_pricee'];




                                                          $user_id = $_SESSION['user_id'];
                             

    // if ($user_id == "MMPL" or $user_id == "Borg Team") {
    if ($user_id == "MMPL" or $user_id == 'demo' or $_SESSION['research'] == 'yes' and  $_SESSION['phone_p'] == "yes" ) {
      # code...
        $contact = $rowtrans['contact'];
      
        $script_code = $rowtrans['script_code'];
    }else{

    $contact = $rowtrans['contact'];
    $contact = md5($contact);
    $script_code = $rowtrans['script_code'];                      
    $script_code = md5($script_code);

  }
    if ($user_id == "MMPL" or $user_id == 'demo' or $_SESSION['research'] == 'yes' and  $_SESSION['email_p'] == "yes" ) {
              $email = $rowtrans['email'];

    }else{
       $email = $rowtrans['email'];
    $email = md5($email);
    }




     // if ($user_id == "MMPL" or $user_id == 'demo' or $_SESSION['research'] == 'yes' and  $_SESSION['company_p'] == "yes" ) {
              // $company_name = $rowtrans['company_name'];
    // }else{
       // $company_name = $rowtrans['company_name'];
    // $company_name = md5($company_name);
    // } 
	//===================company name encode======================//
	if ($_SESSION['research'] == 'yes' and  $_SESSION['company_p'] == "yes" ) {
              $company_name = $rowtrans['company_name'];
    }else{
		$company_name = $rowtrans['company_name'];
		$company_name = md5($company_name);
    } 
	
	if ($user_id == "mmpl" or $user_id == "MMPL" or $user_id == 'Borg Team') {
       $company_name = $rowtrans['company_name'];
    }
	//===================company name encode======================//

    if ($user_id == "MMPL" or $user_id == 'demo' or $_SESSION['research'] == 'yes' and  $_SESSION['lead_follio_encript'] == "yes" ) {
           $follio_no = $rowtrans['follio_no'];
    }else{
       $follio_no = $rowtrans['follio_no'];
    // $follio_no = md5($follio_no);
    }


     

    echo $i."\t".$company_name."\t".mysql_real_escape_string($rowtrans['invester_first_name'])."\t".mysql_real_escape_string($rowtrans['first_shareholder_name'])."\t".mysql_real_escape_string($rowtrans['second_shareholder_name'])."\t".mysql_real_escape_string($rowtrans['fh_first_name'])."\t".mysql_real_escape_string($rowtrans['address'])."\t".mysql_real_escape_string($rowtrans['country'])."\t".mysql_real_escape_string($rowtrans['state'])."\t".$rowtrans['district']."\t".$rowtrans['pin_code']."\t".$follio_no."\t".$rowtrans['account_no']."\t".$rowtrans['no_of_shares']."\t".$row11['last_pricee']."\t".$valuation_result."\t".$rowtrans['ief_type']."\t".$rowtrans['date_of_transfer_ief']."    \n";



$data_sho='';
$i++; 



     
}

?>



<?php
}
?>