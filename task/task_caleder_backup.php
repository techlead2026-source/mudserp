<!DOCTYPE html>
<?php


// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

include_once('chklogin.php');
if ($val==1)
{
visited($_SERVER['REMOTE_ADDR'], 'Visited:Task Management/Task Calender Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);      


   
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");   /*----------*/
    /*-------------*/   include_once("header.php");   /*----------*/
    /*-------------*/   include_once("sidebar.php");  /*----------*/
    //==============================================================// 
	
	$user_id= $_SESSION['user_sno'];
	$tasks = [];
if ($_SESSION['level'] == 'admin' or $_SESSION['level'] == 'admin_right') {
    $query = "SELECT sno, task, DATE(com_data) AS task_date,status 
              FROM task_content 
              WHERE company_id = '" . $_SESSION['company_id'] . "' 
              ";      
} else {
    $query = "SELECT task, sno, DATE(com_data) AS task_date,status 
              FROM task_content 
              WHERE company_id = '" . $_SESSION['company_id'] . "' 
              AND FIND_IN_SET('" . $user_id . "', emp_id) 
              ";
}

$result = mysqli_query($db, $query);    

while ($row = mysqli_fetch_assoc($result)) {
    $color = ($row['status'] == 'Completed') ? 'green' : '#3788d8';
    
    $tasks[] = [
        'title' => 'Task ' . $row['sno'] . ': ' . $row['task'],
        'start' => $row['task_date'],
        'url'   => 'view_task.php?sno=' . base64_encode($row['sno']),
        'color' => $color
    ];
}

 echo "<script>var tasks = " . json_encode($tasks ?: []) . ";</script>";  
 ?>
 
  <style>
        body {
            font-family: Arial, sans-serif;
        }
        .calendar-header {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            margin: 20px 0;
        }
        #calendar {
            max-width: 1400px;
            margin: 0 auto;
        }
		
		@media screen and (max-width:700px){
			#calendar {
            width: 100%;
            margin: 0 auto;
        }
		}
		
		
    </style>
	
  <link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.10/index.global.min.css" rel="stylesheet">


<div style="min-height: 903px; margin-top:-30px;" class="content-wrapper">
    <section class="content-bar">
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Task Calender</li>
        </ol>
    </section>

	
	 <section class="content-header">
        <h1>Task Calender</h1>
		<a class="btn btn-danger close-buttonnn" href="#" onclick="closeref()" style="margin-top:45px;"><?= BACK_BUTTON?></a>
		
		 <div class="calendar-header" id="currentMonth"></div>

    
    <div id="calendar"></div>

		
		
		</section>

</div>

<link rel="stylesheet" href="<?php echo SITE_URL; ?>css/bootstrap-datetimepicker.min.css" />
<script src="<?php echo SITE_URL; ?>js/moment.min.js"></script>
<script src="<?php echo SITE_URL; ?>js/bootstrap-datetimepicker.min.js"></script>


<?php include_once "footer.php"; ?>


  <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.10/index.global.min.js"></script>
    
    <script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: tasks.length > 0 ? tasks : [],
		
		 eventClick: function(info) {
            var taskUrl = info.event.url;

            // Open in a new half-screen window
            //var screenWidth = window.screen.width;
            var screenWidth = 2200;
            var screenHeight = window.screen.height;
            var width = screenWidth / 2; // Half of the screen width
            var height = screenHeight; // Full height
            var left = screenWidth / 2; // Start from the middle

            window.open(taskUrl, 'TaskView', `width=${width},height=${height},top=0,left=${left},resizable=yes,scrollbars=yes`);
            
            info.jsEvent.preventDefault(); 
        },
		 
		
   dateClick: function(info) {
            var clickedDate = new Date(info.dateStr);
            var today = new Date();
            today.setHours(0,0,0,0); // remove time part

            if (clickedDate >= today) {
                // Change this to your page link
                var pageUrl = "checklist-task1.php?r=task_list"; 

                // Open in a new half-screen window
                var screenWidth = window.screen.width;
                var screenHeight = window.screen.height;
                var width = screenWidth / 2;
                var height = screenHeight;
                var left = screenWidth / 2;

                window.open(pageUrl, 'NewTask', `width=${width},height=${height},top=0,left=${left},resizable=yes,scrollbars=yes`);
            }
        }
    });

    calendar.render();
});


    </script>
	
	
	<?php
}  
?>


<script>
// window.onload = function() {
    // setTimeout(function() {
        // location.reload();
    // }, 30000);
// };        
</script>  
