<?php 
include_once('chklogin.php');
$user_id  = $_GET['user_id'];
$user_sno = $_GET['user_sno'];
$month = (int)$_GET['month'];
$year = $_GET['year'];
$company = $_SESSION['company'];
$company_id = $_SESSION['company_id'];
$incentive_percent = $_GET['incentive_percent'];

$insert = "INSERT INTO tbl_incentive_earned 
					   (company, company_id, user_sno, user_id, user_name, month, year, incentive_percent,approved_by,approved_at) 
					   VALUES 
					   ('$company', '$company_id', '$user_sno', '$user_id', '$user_id', '$month', '$year', '$incentive_percent','".$_SESSION['user_id']."','".date('Y-m-d H:i:s')."')";
			// die;
			$result = mysqli_query($conn, $insert) or die(mysqli_error($conn));
			if($result){
				visited($_SERVER['REMOTE_ADDR'], 'Added Incentive Earned', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
				echo '<script>
alert("Incentive Added successfully"); 
window.location.href = "'.$_SERVER['HTTP_REFERER'].'";
</script>';
				
			}


?>