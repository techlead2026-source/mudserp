<?php
if (isset($_POST['submit'])){



    echo "<script>alert('Task Going to Add');</script>";


     $target_dir = $_SERVER['DOCUMENT_ROOT']."/task_manage/";
    $target_file = $target_dir . basename($_FILES["task_file"]["name"]);	
    $uploadOk = 1;
      $img_name = date('Y-md:h:s');
    $imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
    $upload_file = $target_dir . $img_name . "." . $imageFileType;	
    $task_file = $img_name . "." . $imageFileType;	
    // Check if image file is a actual image or fake image
    if(isset($_FILES["task_file"]["tmp_name"])){
        $check = getimagesize($_FILES["task_file"]["tmp_name"]);
    }
    if($_REQUEST['Task']){
        $er.="task='".mysql_real_escape_string($_REQUEST['Task'])."',";
    } 
    if($_REQUEST['content']){
        $er.="content='".mysql_real_escape_string($_REQUEST['content'])."',";
    } 
    if($_REQUEST['com_date']){
        $er.="com_date='".mysql_real_escape_string($_REQUEST['com_date'])."',";
    } 
    if($_REQUEST['com_data']){
        $er.="com_data='".mysql_real_escape_string($_REQUEST['com_data'])."',";
    } 
    if($_REQUEST['category']){
        $er.="category='".mysql_real_escape_string($_REQUEST['category'])."',";
    } 
    if($_REQUEST['Assignee']){
        $er.="emp_id='".mysql_real_escape_string($_REQUEST['Assignee'])."',";
    } 
    if($check !== false) {
        $uploadOk = 1;
        if ($_FILES["task_file"]["size"] > 500000) {
            echo "<script>alert('Sorry, your file is too large.');</script>";
            $uploadOk = 0;
        }else{
            if (move_uploaded_file($_FILES["task_file"]["tmp_name"], $upload_file)) {  
                $er.="task_file='".$task_file."',";
                 $ddadr="add_by='".$_SESSION['user_sno']."', $er" 
                        . "company_id='".$_SESSION['company_id']."'";
                $query1 = "INSERT INTO `task_content` SET $ddadr "; 
                $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
                echo "<script>alert('Task is added successfully 2');"
                    . "window.location='https://app.goodpickborg.com/task/all_task.php?p=1';"
                    . "</script>";
            }else {
                echo "<script>alert('Sorry, there was an error uploading your file.');</script>";
            } 


        }	
    }else {
            $ddadr="add_by='".$_SESSION['user_sno']."', $er" 
                        . "company_id='".$_SESSION['company_id']."'";
            $query1 = "INSERT INTO `task_content` SET $ddadr "; 
            $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
            echo "<script>alert('Task is added successfully 1');"
                . "window.location='https://app.goodpickborg.com/task/all_task.php?p=1';"
                . "</script>";
    }
}