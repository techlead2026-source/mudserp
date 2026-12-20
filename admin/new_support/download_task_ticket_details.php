<?php
   include_once('chklogin.php');
     if ($val==1)
     {
		 // ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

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
HEADER("Content-Disposition: attachment; filename=Task_Ticket .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php


$s_date = date('Y-m-d', strtotime($_GET['s_date']));

    if (isset($_GET['e_date'])) {
        $e_date = date('Y-m-d', strtotime($_GET['e_date']));
    } else {
        $e_date = date('Y-m-d');
    }

    $task_query = '';
    
        $task_search = '';
        if($_GET['creator_name'] && $_GET['creator_name']!=''){
            $task_search="and task_content.add_by='".$_GET['creator_name']."' and task_content.ticket_id IS NOT NULL";
        }
        if($_GET['assignee_name'] && $_GET['assignee_name']!=''){
            $task_search="and FIND_IN_SET('".$_GET['assignee_name']."',task_content.emp_id) and task_content.ticket_id IS NOT NULL";
        }
        if($_GET['status_name'] && $_GET['status_name']!=''){
            $task_search="and task_content.status='".$_GET['status_name']."' and task_content.ticket_id IS NOT NULL";
        }

        $search_deadline = $_GET['deadline'];
        if(isset($search_deadline) && $search_deadline!="" && !is_null($search_deadline)){
            //$task_search="and task_content.com_date='".$_GET['deadline']."' and ticket_id IS NOT NULL";
            //$search_deadline = $_GET['deadline'];
            if($search_deadline=='Ongoing' || $search_deadline=='ASAP' || $search_deadline=='Today'){
                $task_search="and task_content.com_date='".$_GET['deadline']."' and task_content.ticket_id IS NOT NULL";
            }else{
                //$query .= "and ( com_data BETWEEN '".$_REQUEST['start_date']."%' AND '".$_REQUEST['end_date']."%' )";
                $task_search="and ( com_data BETWEEN '".$_REQUEST['start_date']."%' AND '".$_REQUEST['end_date']."%' ) AND task_content.ticket_id IS NOT NULL";
            }
        }
        
        if($task_search!=''){
            $task_query = 'LEFT JOIN task_content ON task_content.ticket_id = support_tktdetails.tkt_id';
        }
	

        $aaa = "where date between '" . $s_date . "' and '" . $e_date . "' and tkt_id like '%" . $_GET['ticket_id'] . "%' and support_tktdetails.status like '" . $_GET['status'] . "%' and assign_to like '%" . $_GET['userid'] . "%' and support_tktdetails.cust_id like '%" . $_GET['customers'] . "%' and support_tktdetails.company_id='" . $_SESSION['company_id'] . "' and support_tktdetails.category like '%" . $_GET['category'] . "%' $task_search";
		
		
        


	

 function get_user_id($user_e_to,$col_n,$db){
                                                $qrytrans="select * from customer where MD5(email)='".MD5($user_e_to)."' and company='".$_SESSION['company']."'";
                                                $rstrans_o = mysqli_query($db,$qrytrans) or die (mysqli_error($db));
                                                while ($row_o = mysqli_fetch_array($rstrans_o))
                                                {
                                                   $emp_id= $row_o[$col_n];
                                                }
                                                return $emp_id;
                                            }


 $qrytrans = "SELECT support_tktdetails.*,tc.sno 
    FROM 
        support_tktdetails 
     Left JOIN 
        task_content as tc 
    ON 
        support_tktdetails.tkt_id = tc.ticket_id $task_query $aaa order by tkt_id DESC"; 

$result1 = mysqli_query($db,$qrytrans) or die (mysqli_error($db));



echo "SNo" ."\t". "Ticket ID"."\t". "Task ID"."\t". "Priority" ."\t". "Date & Time" ."\t". "Subject" ."\t". "Status" ."\t". "Department" ."\t". "Assigned to" ."\t". "Contact Person" ."\t". "Company Name" ."\t". "Service" ."\t $col_det" ."\n";
$i=1; 
while ($rowtrans = mysqli_fetch_array($result1))
{
	
		$add_date = formatDateByCompany($rowtrans['date']);
		$hasTime = (date('H:i:s', strtotime($rowtrans['date'])) !== '00:00:00');
if ($hasTime && !preg_match('/\d{1,2}:\d{2}/', $add_date)) {
    $add_date .= ' ' . date('H:i:s', strtotime($rowtrans['date']));
}

	$c_m_id =$rowtrans['cust_id'];
    $comp_name =  get_user_id($c_m_id,'name',$db);
    $c_name =  get_user_id($c_m_id,'userid',$db);
			
    
    echo $i."\t".$rowtrans['tkt_id']."\t".$rowtrans['sno']."\t".display_priority_name($rowtrans['level'])."\t".$add_date."\t".$rowtrans['subject']."\t".$rowtrans['status']."\t".display_department_name($rowtrans['department'])."\t".display_usernamebyuserid($rowtrans['assign_to'])."\t".$c_name."\t".$comp_name."\t".$rowtrans['service']."\t"."$data_sho \n";
$data_sho='';
$i++; 
     
}



?>



<?php
}
?>