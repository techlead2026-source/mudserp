<!DOCTYPE html>
<?php
include_once "chklogin.php";
if ($val == 1) {

    visited(
        $_SERVER["REMOTE_ADDR"],
        "Visited:Task Management/Dashboard Page ",
        $_SERVER["REQUEST_URI"],
        $_SERVER["HTTP_REFERER"]
    );

    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//
    //---------------------------------------------------------------//
    /*-------------*/ include_once "head.php"; /*----------*/
    /*-------------*/ include_once "header.php"; /*----------*/
    /*-------------*/ include_once "sidebar.php";

    /*----------*/
    //==============================================================//
    ?>

<head>
    <meta charset="UTF-8">
    <title>Full Calendar Example</title>
    <!-- Bootstrap CSS -->
    <!-- FullCalendar CSS -->
    <!-- Your custom styles, if any -->
    <style>
      
    </style>
</head>

<body>


<script>
  document.getElementById('openModalBtn').addEventListener('click', function() {
    openModal('myModal');
});

// document.getElementById('openModalBtn1').addEventListener('click', function() {
//     openModal('myModal1');
// });

function openModal(modalId) {
    document.getElementById("myModal1").style.display = 'block';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

</script>

<style>
  .modal1 {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent background */
    z-index: 999;
}

.modal1-content {
    background-color: #fefefe;
    margin: 15% auto;
    padding: 20px;
    border: 1px solid #888;
    width: 40%;
    margin-top: 60px;
}

.close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close:hover {
    color: black;
}
.modal-backdrop{
    background-color: rgba(0, 0, 0, 0); /* Semi-transparent background */
}
.fc-unthemed td.fc-today {
    background: #ff922e !important;
}
</style>

 <div id="eventModal" class="modal1">
        <div class="modal1-content">
          
            <div class="modal1-header">
                <h5 class="modal1-title" id="eventModalLabel">Task Details</h5>
                <button type="button" onclick="closeModal('eventModal')"  class="close" data-dismiss="modal1" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal1-body" id="eventDetails">
                <!-- Event details will be displayed here -->
                <div class="form-group">
                    <label for="eventTitle">Title</label>
                    <input type="text" class="form-control" id="eventTitle" placeholder="Event Title" required>
                </div>
                <div class="form-group">
                    <label for="eventStart">Start Date and Time</label>
                    <input type="date" class="form-control" id="eventStart" placeholder="Start Date and Time" required>
                </div>
                <div class="form-group">
                    <label for="eventEnd">End Date and Time</label>
                    <input type="date" class="form-control" id="eventEnd" placeholder="End Date and Time" required>
                </div>
            </div>
            <div class="modal1-footer">
                <button type="button" class="btn btn-danger" id="deleteEventBtn">Delete Task</button>
                <button type="button" class="btn btn-primary" id="updateEventBtn">Update Task</button>
            </div>
        </div>
        </div>
    </div>

<div id="addEventModal" class="modal1">
 <div class="modal1-dialog" role="document">
        <div class="modal1-content">
            <div class="modal1-header">
                <h5 class="modal1-title" id="addEventModalLabel">Add Task</h5>
                <button type="button"  onclick="closeModal('addEventModal')" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal1-body">
                <!-- Form for adding events -->
                <form id="addEventForm">
                    <div class="form-group">
                        <label for="eventTitle">Title</label>
                        <input type="text" class="form-control" id="eventTitle" placeholder="Event Title" required>
                    </div>
                    <div class="form-group">
                        <label for="eventStart">Start Date and Time</label>
                        <input type="date" class="form-control" id="eventStart" placeholder="Start Date and Time" required>
                    </div>
                    <div class="form-group">
                        <label for="eventEnd">End Date and Time</label>
                        <input type="date" class="form-control" id="eventEnd" placeholder="End Date and Time" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Task</button>
                </form>
            </div>
        </div>
    </div>

</div>

<div style="min-height: 903px;" class="content-wrapper">
    <br><br>
    <section class="content-bar">
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Manage All Task</li>

    </section>
    <!-- Navigation --> 
<!-- <button type="button" class="btn btn-lg btn-danger" data-toggle="popover" title="Popover title" data-content="And here's some amazing content. It's very engaging. Right?">Click to toggle popover</button> -->
    <div id="loading"></div>        </ol>


<style>
    #loading {
  display: block;
  position: absolute;
  top: 0;
  left: 0;
  z-index: 100;
  width: 100vw;
  height: 150vh;
  background-color: rgba(192, 192, 192, 0.5);
  background-image: url("https://i.stack.imgur.com/MnyxU.gif");
  background-repeat: no-repeat;
  background-position: center;}
</style>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.css">

    <!-- jQuery and Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.0/fullcalendar.min.js"></script>
   <script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.4/js/bootstrap.min.js"></script>
   <link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css" rel="stylesheet">

    <!-- FullCalendar JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.js"></script>

    <!-- Page Content -->
    <div class="container ">

     
<div class="container mt-4">
    <!-- Calendar Container -->
    <div id="calendar"></div>

</div>


<input type="hidden" name="user_id" id="user_id" value="<?php echo $_SESSION['user_sno'] ?>">
<script>
    $(document).ready(function () {
        var user_id = $("#user_id").val();
      $('[data-toggle="popover"]').popover();   
               var calendarEl = document.getElementById('calendar');
            var tooltipEl = document.getElementById('eventTooltip');
            dat()
           function dat(){
            console.log("okkk")
            $.ajax({
            url: 'task_get_ajax.php',
            type: 'GET',
            data: "user_id="+user_id,
            dataType: 'json',
            success: function(events1) {
                 $('#calendar').fullCalendar('removeEvents');
                            $('#calendar').fullCalendar('addEventSource', events1);
                            $('#calendar').fullCalendar('rerenderEvents');
                             $('#loading').hide();
            },
            error: function(xhr, status, error) {
                location.reload();

                // $('#loading').hide();
                console.error('Error fetching events:', error);
            }
        })
        }
        
        var calendar = $('#calendar').fullCalendar({
            header: {
                left: 'prev,next today',
                center: 'title',
                right: 'month,agendaWeek,agendaDay,listWeek'
            },
            navLinks: true,
            editable: true,
            eventLimit: true,
            events: [],
            dayClick: function (date, jsEvent, view) {
                openAddEventModal(date);
            },
            eventClick: function (calEvent, jsEvent, view) {
                openEventDetailsModal(calEvent);
            }
        });
    
        function openAddEventModal(date) {
            $('#addEventModalLabel').text('Add Task');
            $('#addEventModal .modal1-body').html('');
            $('#addEventModal .modal1-body').html('<form id="addEventForm">' +
                '<div class="form-group">' +
                '<label for="addEventTitle">Title</label>' +
                '<input type="text" class="form-control" id="addEventTitle" required placeholder="Task Title">' +
                '</div>' +'<div class="form-group">' +
                '<label for="addEventTitle">Description</label>' +
                '<input type="text" class="form-control" id="Description" required placeholder="Description">' +
                '</div>' +
                '<div class="form-group">' +
                '<label for="addEventStart">Start Date and Time</label>' +
                '<input type="date" class="form-control" id="addEventStart" required placeholder="Start Date and Time">' +
                '</div>' +
               
                '<button type="submit" class="btn btn-primary">Add Task</button>' +
                '</form>');

            // $('#addEventModal').modal('show');
            document.getElementById("addEventModal").style.display = 'block';
        }

        $('#addEventModal').on('submit', '#addEventForm', function (e) {
            e.preventDefault();
            var summary = $('#addEventTitle').val();
            var start = $('#addEventStart').val();
            var end = $('#addEventEnd').val();
            var Description = $('#Description').val();
               $.ajax({
            url: 'add_task_ajax.php',
            type: 'GET',
            data: "summary="+summary+"&start="+start+"&end="+end+"&Description="+Description,
            dataType: 'json',
          });

//                setTimeout(function(){
//    window.location.reload(1);
// }, 3000);



            $('#calendar').fullCalendar('renderEvent', {
                summary: summary,
                start: start,
                end: end,
                allDay: false
            }, true);

            // $('#addEventModal').modal('hide');
            document.getElementById("addEventModal").style.display = 'none';
        });

        function openEventDetailsModal(calEvent) {
            $('#eventModalLabel').text('Task Details');
            $('#eventModal #eventDetails').html('');
            $('#eventModal #eventDetails').html('<div class="form-group">' +
                '<label for="eventTitle">Title</label>' +
                '<input type="text" class="form-control" id="eventTitle" value="' + calEvent.title + '" required>' +
                '</div>' + 
                '<label for="eventTitle">Description</label>' +
                '<input type="text" class="form-control" id="Description" value="' + calEvent.Description + '" required>' +
                '</div> <br>' +
                '<div class="form-group">' +
                '<label for="eventStart">Start Date and Time</label>' +
                '<input type="date" class="form-control" id="eventStart" value="' + calEvent.start.format('YYYY-MM-DD') + '" required>' +
                '</div>' +
                '<div class="form-group">' +
                '<label for="eventEnd">End Date and Time</label>' +
                '<input type="date" class="form-control" id="eventEnd" value="' + (calEvent.end ? calEvent.end.format() : '') + '">' +
                '</div>'
                );

            // $('#eventModal').modal('show');
                document.getElementById("eventModal").style.display = 'block';


            $('#deleteEventBtn').off('click').on('click', function () {
                calendar.fullCalendar('removeEvents', calEvent.id);
                // $('#eventModal').modal('hide');
                // console.log(calEvent.id);
                 $.ajax({
            url: 'task_delete.php',
            type: 'GET',
            data: "event_id="+calEvent.id+"&taskListId="+calEvent.taskListId,
            dataType: 'json',

          })

                                document.getElementById("eventModal").style.display = 'none';

            });

            $('#updateEventBtn').off('click').on('click', function () {
                calEvent.title = $('#eventTitle').val();
                calEvent.start = $('#eventStart').val();
                calEvent.end = $('#eventEnd').val();
                calEvent.Description = $('#Description').val();
                calendar.fullCalendar('updateEvent', calEvent);


                  $.ajax({
            url: 'edit_task_ajax.php',
            type: 'GET',
            data: "summary="+calEvent.title+"&start="+calEvent.start+"&end="+calEvent.end+"&task_id="+calEvent.id+"&taskListId="+calEvent.taskListId+"&Description="+calEvent.Description,
            dataType: 'json',
          });



                // $('#eventModal').modal('hide');
                document.getElementById("eventModal").style.display = 'none';
            });
        }
    });
</script>

     

</body>

</html>
<?php
}
 ?>
