<?php 
include_once('chklogin.php');

$user_id  = $_GET['user_id'];
$user_sno = $_GET['user_sno'];
$month = (int)$_GET['month'];
$year = $_GET['year'];

$delete = "DELETE FROM tbl_incentive_earned 
           WHERE user_id = '".$user_id."'
           AND user_sno = '".$user_sno."'
           AND month = '".$month."'
           AND year = '".$year."'
           AND company_id = '".$_SESSION['company_id']."'";

$result = mysqli_query($conn, $delete) or die(mysqli_error($conn));

if($result){

    visited(
        $_SERVER['REMOTE_ADDR'], 
        'Deleted Incentive Earned', 
        $_SERVER['REQUEST_URI'], 
        $_SERVER['HTTP_REFERER']
    ); 	

  echo '<script>
alert("Incentive Unapproved successfully"); 
window.location.href = "'.$_SERVER['HTTP_REFERER'].'";
</script>';
}
?>