<?php 

include_once "chklogin.php";

$company_id= $_SESSION['company_id'];


    // Get the data from the AJAX request
    $user_id = $_POST['user_id'];
    $rating = $_POST['rating'];
	
	
	 $query = "Select * from traffic_light where user_sno = '$user_id'";
	 $rstrna= mysqli_query($db,$query);
	 
	 if(mysqli_num_rows($rstrna)>0){
		    $query1 = "UPDATE traffic_light SET rating = '$rating' WHERE user_sno = '$user_id'";
		    $rstrna1= mysqli_query($db,$query1);
			
	 }
	 else{
		$query11 = "INSERT INTO `traffic_light` (`id`, `user_sno`, `rating`, `company_id`, `created_at`) VALUES (NULL, '$user_id', '$rating', '$company_id', CURRENT_TIMESTAMP);";
		    $rstrna11= mysqli_query($db,$query11); 
	 }
	 
	
	



?>