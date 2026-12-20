<?php 
include 'chklogin.php';

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

$qry_task = "SELECT * FROM task_content WHERE task_type_new='Recurring-Task'";
$rowre_task = mysqli_query($db, $qry_task);

while($row = mysqli_fetch_assoc($rowre_task)) {

    $task_id = $row['sno'];
    $reccuring_type = $row['recurring_type'];

    if($reccuring_type == 'daily') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            recurring_date         = NULL,
            repeat_interval        = 1,
            repeat_unit            = NULL,
            repeat_count           = NULL,
            repeat_end_type        = NULL,
            repeat_end_on          = NULL,
            repeat_month           = NULL,
            repeat_weekly_days     = NULL
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'daily'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
	    if($reccuring_type == 'weekly') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_date         = NULL,
            repeat_interval        = 1,
            repeat_unit            = NULL,
            repeat_count           = NULL,
            repeat_end_type        = NULL,
            repeat_end_on          = NULL,
            repeat_month           = NULL,
            repeat_weekly_days     = NULL
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'weekly'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }

    
		    if($reccuring_type == 'custom' && $row['repeat_unit']=='day' && $row['repeat_end_type']=='never') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            recurring_end        	= NULL,
            repeat_weekly_days     = NULL
            repeat_month           = NULL,
            repeat_end_on          = NULL,
			repeat_count           = NULL
			         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
			    if($reccuring_type == 'custom' && $row['repeat_unit']=='day' && $row['repeat_end_type']=='on') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            recurring_end        	= NULL,
            repeat_weekly_days     = NULL
            repeat_month           = NULL,
			repeat_count           = NULL
			         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
	if($reccuring_type == 'custom' && $row['repeat_unit']=='day' && $row['repeat_end_type']=='after') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            recurring_end        	= NULL,
            repeat_weekly_days     = NULL
            repeat_month           = NULL,
			 repeat_end_on          = NULL         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
	
	//week 
	
	
	if($reccuring_type == 'custom' && $row['repeat_unit']=='week' && $row['repeat_end_type']=='never') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            recurring_end        	= NULL,
            repeat_month           = NULL,
            repeat_end_on          = NULL,
			repeat_count           = NULL
			         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
			    if($reccuring_type == 'custom' && $row['repeat_unit']=='week' && $row['repeat_end_type']=='on') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            recurring_end        	= NULL,
            repeat_month           = NULL,
			repeat_count           = NULL
			         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
	if($reccuring_type == 'custom' && $row['repeat_unit']=='week' && $row['repeat_end_type']=='after') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            recurring_end        	= NULL,
            repeat_month           = NULL,
			 repeat_end_on          = NULL         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
	
	//month 
	
	
	if($reccuring_type == 'custom' && $row['repeat_unit']=='month' && $row['repeat_end_type']=='never') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            repeat_weekly_days         = NULL,
            recurring_end        	= NULL,
            repeat_end_on          = NULL,
			repeat_count           = NULL
			         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
			    if($reccuring_type == 'custom' && $row['repeat_unit']=='month' && $row['repeat_end_type']=='on') {

        $qry_update = "
        UPDATE task_content 
        SET 
		
            recurring_days         = NULL,
            recurring_end        	= NULL,
			repeat_weekly_days         = NULL,
			repeat_count           = NULL
			         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
	if($reccuring_type == 'custom' && $row['repeat_unit']=='month' && $row['repeat_end_type']=='after') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            recurring_end        	= NULL,
			repeat_weekly_days         = NULL,  
			 repeat_end_on          = NULL         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
	
	//year
	
	

	
	if($reccuring_type == 'custom' && $row['repeat_unit']=='year' && $row['repeat_end_type']=='never') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            repeat_weekly_days         = NULL,
			repeat_month           = NULL,
            recurring_end        	= NULL,
            repeat_end_on          = NULL,
			repeat_count           = NULL
			         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
			    if($reccuring_type == 'custom' && $row['repeat_unit']=='month' && $row['repeat_end_type']=='on') {

        $qry_update = "
        UPDATE task_content 
        SET 
		
            recurring_days         = NULL,
            recurring_end        	= NULL,
			repeat_weekly_days         = NULL,
			repeat_month           = NULL,
			repeat_count           = NULL
			         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
	if($reccuring_type == 'custom' && $row['repeat_unit']=='month' && $row['repeat_end_type']=='after') {

        $qry_update = "
        UPDATE task_content 
        SET 
            recurring_days         = NULL,
            recurring_end        	= NULL,
			repeat_weekly_days         = NULL, 
			repeat_month           = NULL,			
			 repeat_end_on          = NULL         
        WHERE  
            sno = '$task_id'
            AND recurring_type = 'custom'
            AND task_type_new = 'Recurring-Task'
        ";

        mysqli_query($db, $qry_update);
    }
	
	
}

?>
