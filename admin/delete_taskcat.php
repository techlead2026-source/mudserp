<?php 
include_once('chklogin.php');

$qrytransv="select * from task_content where category='".$_GET['del']."' and company_id = '".$_SESSION['company_id']."'"; 
    $rstransv = mysqli_query($conn,$qrytransv) or die (mysqli_error($conn));
     if(mysqli_num_rows($rstransv) > 0){
        echo "<script>alert('This category is currently in use and cannot be deleted.');window.location.href='task_category.php'</script>";
    }
	else{
		$qry_dlt= "delete from task_category_normalized where category_name='".$_GET['del']."' and company_id = '".$_SESSION['company_id']."'";
		mysqli_query($conn,$qry_dlt);
		  visited($_SERVER['REMOTE_ADDR'], 'Deleted:Admin/Deleted Task Category  ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

		echo "<script>alert('category deleted successfully');window.location.href='task_category.php'</script>";
	}

?>