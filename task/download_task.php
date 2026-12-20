<?php
   include_once('chklogin.php');
     if ($val==1)
     {

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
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
HEADER("Content-Disposition: attachment; filename=Task List .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php

$emp_array = [];  

$qrytra = "SELECT * FROM user WHERE company='" . $_SESSION['company'] . "' ORDER BY name";
$rstr = mysqli_query($conn, $qrytra) or die(mysqli_error($conn));

while ($rst = mysqli_fetch_assoc($rstr)) {
    $rst1 = $rst['name'];
    $rst2 = $rst['sno'];
    $emp_array[$rst1] = $rst2;
}

	
	 $search_user_id=$_REQUEST['search_user_id'];
            $search_creator_id=$_REQUEST['search_creator_id'];
            $search_category_id=$_REQUEST['search_category_id'];
            $search_status_id=$_REQUEST['search_status_id'];
            $search_deadline=$_REQUEST['search_deadline'];
            $customers = $_REQUEST["customers"];
			
			if (isset($search_creator_id) && $search_creator_id!="" && !is_null($search_creator_id))  
            {  
                $query .= "and add_by = '".$_REQUEST['search_creator_id']."' ";   
            }
            if (isset($search_category_id) && $search_category_id!="" && !is_null($search_category_id))  
            {  
                $query .= "and category like '%".$_REQUEST['search_category_id']."%' ";
            }
			if (isset($customers)) {
            $query .=
                "and cust_id like '%" . $_REQUEST["customers"] . "%' ";
        }
		
            if (isset($search_status_id))  
            {  
                $query .= "and status like '%".$_REQUEST['search_status_id']."%' ";
            }
            if (isset($search_deadline) && $search_deadline!="" && !is_null($search_deadline))  
            {  
                if($search_deadline=='Ongoing' || $search_deadline=='ASAP' || $search_deadline=='Today'){
                    $query .= "and com_date like '%".$_REQUEST['search_deadline']."%' ";
                }else{
                    //$query .= "and com_date like '%Custom Date%' and com_data like '%".$_REQUEST['search_deadline']."%' ";
                    //$query .= "and ( com_data BETWEEN '".$_REQUEST['start_date']."' AND '".$_REQUEST['end_date']."' )";
                    $query .= "and ( com_data BETWEEN '".date("Y-m-d 00:00:00", strtotime($_REQUEST['start_date']))."%' AND '".date("Y-m-d 23:59:00", strtotime($_REQUEST['end_date']))."%' )";
                }
            } 
			
			if ($search_user_id) {
                      $query.=" and FIND_IN_SET('".$search_user_id."',emp_id)";
                      # code...
                  } 
				  

	$company_id= $_SESSION['company_id'];
	 
	if(!empty($_REQUEST['keywords'])) {
    $agg="where (sno like '%".$_REQUEST['keywords']."%' or task like '%".$_REQUEST['keywords']."%' or status like '%". $_REQUEST['keywords']."%' or content like '%".$_REQUEST['keywords']."%') and company_id='$company_id'";
}
else{
    $agg="where company_id= '$company_id'"; 
}


$qrytrans="select * from task_content $agg $query order by sno desc"; 

$result1 = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));





echo "SNo" ."\t". "Task ID"."\t". "Task Headline" ."\t". "Customer" ."\t". "Category" ."\t". "Creator" ."\t". "Assignee" ."\t". "Create Date" ."\t". "Deadline" ."\t". "Status" ."\t $col_det" ."\n";
$i=1; 
while ($rowtrans = mysqli_fetch_array($result1))
{
	
	$user_list = '';
                                        $task_sno = base64_encode($rowtrans['sno']);
                                        $da_c =$rowtrans['com_date'];
                                        if($rowtrans['com_date'] =='Custom Date'){
                                            $da_c =$rowtrans['com_data'];
                                        }
                                        $j = (($_REQUEST['p'] - 1) * 15) + $i;
                                        $emp_name1 =$rowtrans['emp_id'];                           
                                        $emp_name_1 =$rowtrans['add_by'];                           
                                        $emp_name_ =array_search($emp_name_1,$emp_array);
                                        $emp_name =array_search($emp_name1,$emp_array);
                                        $a_down_link='&nbsp;&nbsp;&nbsp;';
                                        $user_id_arr = explode(",", $emp_name1);
										
										
                                      $display_names = [];

if (!empty($emp_name1)) {
    $user_id_arr = explode(",", $emp_name1);

    foreach ($user_id_arr as $user_id) {
        $name = get_display_username_by_id(trim($user_id));
        if (!empty($name)) {
            $display_names[] = $name;
        }
    }
}
$display_name = implode(", ", $display_names);  

										
										
    
    echo $i."\t".$rowtrans['sno']."\t".mysqli_real_escape_string($conn,$rowtrans['task'])."\t".mysqli_real_escape_string($conn,$rowtrans['cust_id'])."\t".mysqli_real_escape_string($conn,$rowtrans['category'])."\t".display_usernamebyname($emp_name)."\t".$display_name."\t".$rowtrans['add_date']."\t".$rowtrans['com_data']."\t".mysqli_real_escape_string($conn,$rowtrans['status'])."\t"."$data_sho \n";
$data_sho='';
$i++; 
     
}

?>



<?php
}
?>