<!DOCTYPE html>
<?php
include_once('chklogin.php');
// echo "string"; die;

if ($val == 1) {
	
	// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

visited($_SERVER['REMOTE_ADDR'], 'Visited:Task Management/Task calendar Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
include_once("head.php");
include_once("header.php");
include_once("sidebar.php");

$qry_fixed_color= "select * from fixed_status_color";
	$rowre_color = mysqli_query($conn,$qry_fixed_color);
	$rows_color = mysqli_fetch_assoc($rowre_color);
	$new_open = $rows_color['new_open'];
	$in_progress = $rows_color['in_progress'];
	$completed = $rows_color['completed'];
	
$fixed_status_colors = [
    "New Open" => $new_open,      // Blue
    "In Progress" => $in_progress,   // Orange
    "Completed" => $completed      // Green
];

  

/* =====================================================
   2️⃣ GET COMPANY ID
===================================================== */
$company_id = $_SESSION['company_id'];

/* =====================================================
   3️⃣ MERGE CUSTOM STATUS COLORS WITH FIXED ONES
===================================================== */
$status_color_array = $fixed_status_colors;

$q = mysql_query(
    "SELECT status_color FROM custom_task_status WHERE company_id='$company_id'"
);

if ($q && mysql_num_rows($q) > 0) {
    $row = mysql_fetch_assoc($q);

    if (!empty($row['status_color'])) {
        $custom_colors = explode(',', $row['status_color']);

        foreach ($custom_colors as $item) {
            list($name, $color) = array_map('trim', explode(':', $item));
            $status_color_array[$name] = $color;
        }
    }
}

/* =====================================================
   4️⃣ CONTRAST TEXT COLOR FUNCTION (OPTIONAL)
===================================================== */
function getTextColor($bgColor) {
    if (empty($bgColor)) return 'black';

    if (strpos($bgColor, '#') === 0 && strlen($bgColor) === 7) {
        $r = hexdec(substr($bgColor, 1, 2));
        $g = hexdec(substr($bgColor, 3, 2));
        $b = hexdec(substr($bgColor, 5, 2));
        $brightness = ($r * 299 + $g * 587 + $b * 114) / 1000;
        return ($brightness < 128) ? 'white' : 'black';
    }
    return 'black';
}

$user_id = $_SESSION['user_sno'];
$tasks = [];

if (logged_userdata('level') == 'admin' || logged_userdata('level') == 'admin_right') {
    // $query = "SELECT sno, task, DATE(com_data) AS task_date, status,last_deadline 
              // FROM task_content 
              // WHERE company_id = '" . $_SESSION['company_id'] . "' and (add_by='" . $user_id . "' OR FIND_IN_SET('" . $user_id . "', emp_id))";
			  
			  $query = "SELECT sno, task, DATE(com_data) AS task_date, status,last_deadline 
              FROM task_content 
              WHERE company_id = '" . $_SESSION['company_id'] . "'";
} else {
     $query = "SELECT sno, task, DATE(com_data) AS task_date, status,last_deadline
              FROM task_content 
              WHERE company_id = '" . $_SESSION['company_id'] . "' 
              and (add_by='" . $user_id . "' OR FIND_IN_SET('" . $user_id . "', emp_id))";  
}                       

$result = mysqli_query($conn,$query);

while ($row = mysqli_fetch_assoc($result)) {
	
	$status = trim($row['status']);
    $color  = '#3788d8';
	$textColor = 'black';
	
if ($status === 'Completed') {
        if (!empty($row['last_deadline'])) {
            $color = '#2E7D32';
        } else {
            $color = $fixed_status_colors['Completed'];
        }
    }
    elseif (!empty($row['last_deadline'])) {
        $color = '#FF6347'; // reddish
    }
    elseif (isset($fixed_status_colors[$status])) {
        $color = $fixed_status_colors[$status];
    }
    elseif (isset($status_color_array[$status])) {
        $color = $status_color_array[$status];
    }
	
	$textColor = getTextColor($color);

    $tasks[] = [
        'title' => 'Task ' . $row['sno'] . ': ' . $row['task'],
        'start' => $row['task_date'],
        'url'   => 'view_task.php?sno=' . base64_encode($row['sno']),
        'color' => $color,
		'textColor' => $textColor
    ];
}

echo "<script>var tasks = " . json_encode($tasks) . ";</script>";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
?>

<style>


     
body {
    font-family: Arial, sans-serif;
}

#calendar {
    max-width: 1400px;
    margin: 0 auto;
	
}

/* Highlight today darker */
.fc-day-today {
    background-color: #e4e9f2 !important;
    color: #000 !important;
}

/* Custom month title */
#myCustomMonth {
    text-align: center;
    margin: 10px 0;
    font-size: 22px;
    font-weight: bold;
}

/* EVENT TEXT WRAP FIX */
.fc-event-title {
    white-space: normal !important;
    overflow-wrap: break-word !important;
    word-wrap: break-word !important;
    font-size: 12px;
}

@media(max-width: 700px) {

	
	.fc th,td {
    text-align: center;
	width:150px;
	
}

    /* Full calendar container scroll */
    #calendar {
        overflow-x: auto !important;
          overflow-y: visible !important;
        white-space: nowrap !important;
    }

    /* Month grid width large so events fit in one line */
    .fc-daygrid-body {
        min-width: 1100px !important; /* You can make 1200/1300 also */
    }

    /* Every date column wider */
    .fc-col-header-cell,
    .fc-daygrid-day {
        min-width: 220px !important;   /* Increase for wider columns */
        max-width: 220px !important;
    }

    /* Event text small + limit words */
    .fc-event-title {
        font-size: 10px !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        max-width: 220px !important;
        display: block !important;
    }

    /* Event box compact */
    .fc-event {
        padding: 2px 4px !important;
        border-radius: 4px !important;
    }

    /* Date cells height */
    .fc-daygrid-day-frame {
        padding: 2px !important;
        min-height: 60px !important;
    }

#myCustomMonth{
	margin-top:100px;
}
}

#calendarWrapper {
    overflow-x: auto;
	overflow-y: visible !important;     
    width: 100%;
}

.fc-daygrid-body {
    display: block !important; /* block banaye scroll work karne ke liye */
    width: max-content !important; /* total table width content ke hisaab se */
}

.fc-daygrid-day-number{
	left:-14px !important;
}    



</style>

<link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.10/index.global.min.css" rel="stylesheet">

<div style="min-height: 903px; margin-top:2px;" class="content-wrapper">
    <section class="content-bar">
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Task Calendar</li>
        </ol>
    </section>

    <section class="content-header">
            
        <a class="btn btn-danger close-buttonnn" href="#" onclick="closeref()"><?= BACK_BUTTON ?></a>

        <!-- FIXED MONTH HEADING -->
        <h2 id="myCustomMonth" style=""></h2>
<div id="calendarWrapper" style="overflow-x:auto; width: 100%;">
        <div id="calendar" style="min-width:1200px;"></div>
		</div>
    </section>
</div>

<?php include_once "footer.php"; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.10/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',

        headerToolbar: {
            left: 'prev,next today',
            
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },

        events: tasks,

        eventClick: function(info) {
            info.jsEvent.preventDefault();

            var taskUrl = info.event.url;
            var screenWidth = window.screen.width;
            var width = screenWidth / 2;
            var height = window.screen.height;
            var left = screenWidth / 2;

            window.open(taskUrl, 'TaskView', `width=${width},height=${height},top=0,left=${left},resizable=yes,scrollbars=yes`);
        },

        dateClick: function(info) {
            var clickedDate = new Date(info.dateStr);
            var today = new Date();
            today.setHours(0,0,0,0);

            if (clickedDate >= today) {
                var pageUrl = "checklist-task1.php?r=task_list";
                var screenWidth = 2200;
                var width = screenWidth / 2;
                var height = window.screen.height;
                var left = screenWidth / 2;

                window.open(pageUrl, 'NewTask', `width=${width},height=${height},top=0,left=${left},resizable=yes,scrollbars=yes`);
            }
        }
    });

    calendar.render();

    // Set custom month title
    document.getElementById("myCustomMonth").innerText = calendar.view.title;

    calendar.on('datesSet', function() {
        document.getElementById("myCustomMonth").innerText = calendar.view.title;
    });

});



</script>

<?php } ?>
