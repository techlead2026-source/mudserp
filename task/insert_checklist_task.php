<?php
include "chklogin.php";

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sno = isset($_POST['sno']) ? intval($_POST['sno']) : 0;
    $isChecked = isset($_POST['isChecked']) ? intval($_POST['isChecked']) : 0;
	 $edit_task = isset($_POST['edit_task']) ? $_POST['edit_task'] : "No"; 
	
	$qry_chk = "SELECT * FROM checklist_tasks WHERE task_id_subject LIKE '".intval($_POST['sno'])."-%'";
	$rowcount= mysqli_query($db,$qry_chk);
	if(mysqli_num_rows($rowcount)>0){
		 echo "this task already added";
		 exit();
	}

		 $qry_sel= "select * from task_content where sno='".$_POST['sno']."'";
		$rowre_qry= mysqli_query($db,$qry_sel);
		$task_info= mysqli_fetch_assoc($rowre_qry);
		$task_id= $task_info['sno'];
		$task_headline= mysqli_real_escape_string($db,$task_info['task']);
		
		 $task_id_subject = $task_id . "-" . $task_headline;
    
    $sql = "INSERT INTO checklist_tasks (task_id_subject, company_id,edit_task,user_id) VALUES ('$task_id_subject', '".$_SESSION['company_id']."','$edit_task','".$_SESSION['user_sno']."')";

	
	if (mysqli_query($db, $sql)) {
            echo "Checklist task added successfully.";
        } 
    
}
?>
