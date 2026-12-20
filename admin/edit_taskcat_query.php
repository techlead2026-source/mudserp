<?php 

require_once('config.php');

        $old_category =mysqli_real_escape_string($conn,trim($_POST['old_category']));
        $task_category =mysqli_real_escape_string($conn,trim($_POST['category_name']));
        $sql= "UPDATE `task_category_normalized` set category_name='$task_category' where id='".$_POST['id']."'";
		$connect = mysqli_query($conn,$sql) or die (mysqli_error($conn));
		
		
		$update_task_content= "update task_content set category='$task_category' where category='$old_category' and company_id='".$_SESSION['company_id']."'";
		mysqli_query($conn,$update_task_content);
  visited($_SERVER['REMOTE_ADDR'], 'Updated:Admin/Updated Task Category  ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

        print'<script>alert ("task category updated successfully");</script>';  
        print'<script>window.location="task_category.php?p=1";</script>';
    
?>