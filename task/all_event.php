<!DOCTYPE html>
<?php


// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

include_once('chklogin.php');
if ($val==1)
{
visited($_SERVER['REMOTE_ADDR'], 'Visited:Task Management/All Events Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);      


   
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");   /*----------*/
    /*-------------*/   include_once("header.php");   /*----------*/
    /*-------------*/   include_once("sidebar.php");  /*----------*/
    //==============================================================// 
	
	$user_id= $_SESSION['user_sno'];
	$events = [];
if ($_SESSION['level'] == 'admin' or $_SESSION['level'] == 'admin_right') {
    $query = "SELECT sno, title, DATE(from_date) AS event_date 
              FROM tbl_events 
              WHERE company_id = '" . $_SESSION['company_id'] . "'";
} else {
    $query = "SELECT sno, title, DATE(from_date) AS event_date 
              FROM tbl_events 
              WHERE company_id = '" . $_SESSION['company_id'] . "' 
              AND FIND_IN_SET('" . $user_id . "', assign_by)";
}

$result = mysqli_query($db, $query);    

while ($row = mysqli_fetch_assoc($result)) {
    $events[] = [
        'title' => 'Event ID ' . $row['sno'] . ': ' . $row['title'],
        'start' => $row['event_date'],
		// 'url' => 'view_task.php?sno=' . base64_encode($row['sno'])
    ];
}
 echo "<script>var events = " . json_encode($events ?: []) . ";</script>";  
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
		
		
    </style>
	
  <link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.10/index.global.min.css" rel="stylesheet">


<div style="min-height: 903px; margin-top:-10px;" class="content-wrapper">
    <section class="content-bar">
        
    </section>

	
	 <section class="content-header">
        <h1>Event Calender</h1>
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
        events: events.length > 0 ? events : [],
		
		 eventClick: function(info) {
            var taskUrl = info.event.url;

            // Open in a new half-screen window
            var screenWidth = window.screen.width;
            var screenHeight = window.screen.height;
            var width = screenWidth / 2; // Half of the screen width
            var height = screenHeight; // Full height
            var left = screenWidth / 2; // Start from the middle

            window.open(taskUrl, 'TaskView', `width=${width},height=${height},top=0,left=${left},resizable=yes,scrollbars=yes`);
            
            info.jsEvent.preventDefault(); 
        }
		 
		
    });

    calendar.render();
});


    </script>
	
	
	<?php
}  
?>