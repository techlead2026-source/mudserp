<?php
include_once('chklogin.php');
if ($val==1)
{
	
	
	// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

  
// task_timer_history


  $task_id = $_GET['task_id'];
  $type = $_GET['type'];

  $start_date = date('Y-m-d');
  $end_date = date('Y-m-d');
  $start_time = date('H:i:s');
  $end_time = date('H:i:s');
  $cruent_time = date('H:i:s');


  if ($type == 1) {

 


  //   if ($row_report) {
  //    $qry_tkt =
  //            "Update into task_timer_history SET end_time = '".$end_time."' , end_date = '".$end_date."' where task_id = '".$task_id."' ";
  //        $exe_tkt = $conn->query($qry_tkt);

  //      }else{
     $qry_tkt =
             "insert into task_timer_history (start_date,start_time,task_id,status, user_id, company,company_id) values (
             '".$start_date."','".$start_time."','".$task_id."','1','".$_SESSION['user_id']."','".$_SESSION['company']."',
             '" .
             $_SESSION["company_id"] .
             "')";
         $exe_tkt = $conn->query($qry_tkt);

          // }


        }elseif ($type == 2) {


      $qry_report = "select * from task_timer_history where task_id = '".$task_id."' and status  = '1' ";
    ($rs_report = mysqli_query($conn,$qry_report)) or die(mysqli_error($conn));
    $row_report = mysqli_fetch_assoc($rs_report);


//       $datetime_1 = '2022-04-10 11:15:30'; 
// $datetime_2 = '2022-04-12 13:30:45'; 
 
// $start_datetime = new DateTime($row_report['start_time']); 
// $diff = $start_datetime->diff(new DateTime($cruent_time)); 

//   $total = $diff->h.':'.$diff->i.":".$diff->s;


    if ($row_report) {
$timeInSeconds =   strtotime($cruent_time) - strtotime($row_report['start_time']) ;



// $total = strtotime($total);
    
    echo json_encode($timeInSeconds);

  }




  }elseif ($type == 3) {
    # code...
    $qry_report = "select * from task_timer_history where task_id = '".$task_id."' and status = 1 ";
    ($rs_report = mysqli_query($conn,$qry_report)) or die(mysqli_error($conn));
    $row_report = mysqli_fetch_assoc($rs_report);

    $timeInSeconds =     strtotime($cruent_time) - strtotime($row_report['start_time']) ;


    $qry_tkt =
             "Update  task_timer_history SET end_time = '".$end_time."' , end_date = '".$end_date."' , total_second = '".$timeInSeconds."' , status = '2',stopped_by='".$_SESSION['user_id']."' where sno = '".$row_report['sno']."' ";
         $exe_tkt = $conn->query($qry_tkt);


         echo json_encode($qry_tkt);


  }


}  

?>