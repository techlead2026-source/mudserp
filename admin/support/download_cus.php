<?php
   include_once('chklogin.php');
     if ($val==1)
     {

$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Script Master Details";                            
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

$file_type = "vnd.ms-excel";
$file_ending = "xls";

//header info for browser: determines file type ('.doc' or '.xls')
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Script Master Details .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php

// $log_data = array();

// $qry_logs = "
// SELECT ssl.ticket_id,
       // ssl.created_by,
       // ssl.cruent_updated
// FROM stage_status_log ssl
// INNER JOIN (
    // SELECT ticket_id, MAX(id) AS max_id
    // FROM stage_status_log
    // GROUP BY ticket_id
// ) x ON ssl.id = x.max_id
// ";

// $rs_logs = mysqli_query($conn, $qry_logs);

// while($row_log = mysqli_fetch_assoc($rs_logs))
// {
    // $log_data[$row_log['ticket_id']] = $row_log;
// }


			$stageLogData = array();

$stageLogData = array();

$qry_stage_log = "
SELECT ticket_id,
       created_by,
       cruent_updated
FROM stage_status_log
WHERE status_type = '0'
ORDER BY id DESC
";

$rs_stage_log = mysqli_query($conn, $qry_stage_log);

while($row_stage_log = mysqli_fetch_assoc($rs_stage_log))
{
    if(!isset($stageLogData[$row_stage_log['ticket_id']]))
    {
        $stageLogData[$row_stage_log['ticket_id']] = $row_stage_log;
    }
}

// echo "<pre>";
// print_r(array_slice($stageLogData,0,5));
// die;




function clean_excel($str){
    $str = trim($str);
    $str = strip_tags($str);
    $str = str_replace(
        array("\r\n","\r","\n","\t"),
        ' ',
        $str
    );
    $str = preg_replace('/[\x00-\x1F\x7F]/u', '', $str);
    $str = preg_replace('/\s+/u', ' ', $str);

    return $str;
}

  if(isset($_GET['search']))
    {
      $aaa="and name like '%".$_GET['userid']."%' and contact like '%".$_GET['mobile']."%'";              
    }
    else 
	  {
        $aaa="";            
    }

    $aaa="where stage_master_status.company_id='".$_SESSION['company_id']."'";
    $qrytrans="select * from stage_master_status join support_tktdetails on support_tktdetails.tkt_id = stage_master_status.cust_id join customer on support_tktdetails.cust_id = customer.email    $aaa  order by id DESC  ";

              // $qrytrans="select * from stage_master_status where ros = 'Recovery Of Shares' or ros = 'ROS DATA' or ros = 'ROS Super HV' or ros = 'ROS HV' or ros = 'ROS-RIL' or ros = 'Broker ROS' and company_id='".$_SESSION['company_id']."' order by id DESC limit 1,100  "; //and name like '%".$_GET['userid']."%' and contact like '%".$_GET['mobile']."%'";


$result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));


// echo "SNo" ."\t". "Ticket ID" ."\t". "Customer Name" ."\t". "Mobile No" ."\t". "Email ID" ."\t SPOC Mobile no\t SPOC Email\t". "Script Name" ."\t". "No Of Shares  \t Stage 1  \t Stage 2 \t Stage 3 \t Stage 4 \t SRN Number  \t SRN Date \t Stage 5  \t Stage 6 \t Stage 7  \t assign \t Date Opened  \t Lead Source \t Creator  "  . "\t Log created by  "  . "\t log updated datetime  "  . "\n";
// $i=1; 
$header = "SNo\tTicket ID\tCustomer Name\t";

if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
    $header .= "Mobile No\tEmail ID\tSPOC Mobile no\tSPOC Email\t";
}

$header .= "Script Name\tNo Of Shares\tStage 1\tStage 2\tStage 3\tStage 4\tSRN Number\tSRN Date\tStage 5\tStage 6\tStage 7\tassign\tDate Opened\tLead Source\tCreator\tLog created by\tlog updated datetime\n";

echo $header;

$i=1;
while ($rowtrans = mysql_fetch_array($result1))
{
                 if ($rowtrans['sub_ticket']) {
    if ($rowtrans['sub_ticket'] == ' A') {
          $tkt_id = $rowtrans['tkt_id'].$rowtrans['sub_ticket'];
    }else{
     $tkt_id = $rowtrans['sub_ticket'];
    }
  }else{
     $tkt_id = $rowtrans['tkt_id'];
  } 


  $rs_name1 = mysqli_query($conn, $qry_name1);
  $row_name1 = mysqli_fetch_array($rs_name1);


  $customer_name = $rowtrans['name'];
  $email = $rowtrans['email'];
  $contact = $rowtrans['contact'];
  $date = date('d-m-Y h:i:sa',strtotime($rowtrans['date']));
  $assign= display_usernamebyuserid($rowtrans['assign_to']);
 

    $get_status = $rowtrans['stage2'];
    $get_status3 = $rowtrans['stage3'];
    $get_status4 = $rowtrans['stage4'];
    $get_status5 = $rowtrans['stage5'];
    $get_status6 = $rowtrans['stage6'];
    $get_status7 = $rowtrans['stage7'];
    $get_status1 = $rowtrans['stage1'];
    $srn_number = $rowtrans['srn_number'];
    $srn_date = $rowtrans['srn_date'];

    
    $data_sho='';
    $data_sho .=$tkt_id."\t";
    $data_sho .=$rowtrans['name']."\t";
    $data_sho .=$rowtrans['contact']."\t";
    $data_sho .=$rowtrans['email']."\t"; 
    $data_sho .=$get_status1."\t"; 
    $data_sho .=$get_status."\t"; 
    $data_sho .=$get_status3."\t"; 
    $data_sho .=$get_status4."\t"; 
    $data_sho .=$srn_number."\t"; 
    $data_sho .=$srn_date."\t"; 
    $data_sho .=$get_status5."\t"; 
    $data_sho .=$get_status6."\t"; 
    $data_sho .=$get_status7."\t"; 


      $qrytra="select * from user where company='".$_SESSION['company']."' and sno = ".$rowtrans['add_by']." order by name";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
    $rst = mysqli_fetch_assoc($rstr);
	
	
	
		$cus1="where email='".$rowtrans['cust_id']."' AND company_id = '".$_SESSION['company_id']."'";

		$qry_name1 = "select * from customer $cus1 ";

		$rs_name1 = mysqli_query($conn, $qry_name1);
		$row_name1 = mysqli_fetch_assoc($rs_name1);

		$spoc_email = $row_name1['spoc_email'];
		$spoc_contact = $row_name1['spoc_contact'];
		
		
		//echo $rowtrans['tkt_id']; die;
		
		// $qry_logs= "select cruent_updated,created_by from stage_status_log where ticket_id='".$rowtrans['tkt_id']."' order by id desc limit 1";
		// $qryrowrelog= mysqli_query($conn,$qry_logs);
		// $rows_log= mysqli_fetch_assoc($qryrowrelog);
		
		$rows_log = isset($stageLogData[$rowtrans['tkt_id']])
            ? $stageLogData[$rowtrans['tkt_id']]
            : array(
                'created_by' => '',
                'cruent_updated' => ''
              );
		
	
	
	// echo $i."\t".
// clean_excel($tkt_id)."\t".
// clean_excel($rowtrans['name'])."\t".
// clean_excel($rowtrans['contact'])."\t".
// clean_excel($rowtrans['email'])."\t".
// clean_excel($spoc_contact)."\t".
// clean_excel($spoc_email)."\t".
// clean_excel($rowtrans['name_of_script'])."\t".
// clean_excel($rowtrans['no_of_shares'])."\t".
// clean_excel($get_status1)."\t".
// clean_excel($get_status)."\t".
// clean_excel($get_status3)."\t".
// clean_excel($get_status4)."\t".
// clean_excel($srn_number)."\t".
// clean_excel($srn_date)."\t".
// clean_excel($get_status5)."\t".
// clean_excel($get_status6)."\t".
// clean_excel($get_status7)."\t".
// clean_excel($assign)."\t".
// clean_excel($date)."\t".
// clean_excel($rowtrans['lead_source'])."\t".
// clean_excel($rst['userid'])."\t".
// clean_excel(display_usernamebyuserid($rows_log['created_by']))."\t".
// clean_excel($rows_log['cruent_updated'])."\n";
   // echo $i."\t".clean_excel($tkt_id)."\t".clean_excel($rowtrans['name'])."\t".clean_excel($rowtrans['contact'])."\t".clean_excel($rowtrans['email'])."\t$spoc_contact\t$spoc_email\t".$rowtrans['name_of_script']."\t".$rowtrans['no_of_shares']."\t".$get_status1."\t".$get_status."\t".$get_status3."\t".$get_status4."\t".$srn_number."\t".$srn_date."\t".$get_status5."\t".$get_status6."\t".$get_status7."\t".$assign."  \t ".$date."\t  ".$rowtrans['lead_source']." \t  ".$rst['userid']." \t  ".$rows_log['created_by']." \t  ".$rows_log['cruent_updated']." \n";
// $data_sho='';
// $i++; 

$rowData = $i."\t".
clean_excel($tkt_id)."\t".
clean_excel($rowtrans['name'])."\t";

if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
    $rowData .= clean_excel($rowtrans['contact'])."\t".
                clean_excel($rowtrans['email'])."\t".
                clean_excel($spoc_contact)."\t".
                clean_excel($spoc_email)."\t";
}

$rowData .=
clean_excel($rowtrans['name_of_script'])."\t".
clean_excel($rowtrans['no_of_shares'])."\t".
clean_excel($get_status1)."\t".
clean_excel($get_status)."\t".
clean_excel($get_status3)."\t".
clean_excel($get_status4)."\t".
clean_excel($srn_number)."\t".
clean_excel($srn_date)."\t".
clean_excel($get_status5)."\t".
clean_excel($get_status6)."\t".
clean_excel($get_status7)."\t".
clean_excel($assign)."\t".
clean_excel($date)."\t".
clean_excel($rowtrans['lead_source'])."\t".
clean_excel($rst['userid'])."\t".
clean_excel(display_usernamebyuserid($rows_log['created_by']))."\t".
clean_excel($rows_log['cruent_updated'])."\n";

echo $rowData;

$data_sho = '';
$i++;



     
}

?>



<?php
}
?>