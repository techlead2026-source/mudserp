<?php 
include_once('chklogin.php');

$cruent_date = date('y-m-d');
$cruent_week_day = date('l');
$cruent_time = date('h:i:s');

$only_date = date('d');
if ($cruent_week_day == "Tuesday" and $cruent_time == '10:00:00' ) {

  include_once('email_triger_ros_weekly.php');


}

if ($only_date == '01' or $only_date == '11' or $only_date == '21') {
  
  include_once('email_stage_2_rta_pending_cron_job.php')
  include_once('email_stage_5_rta_pending_cron_job.php')
}

?>