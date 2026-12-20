<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Module Settings</title>

<?php
include_once('chklogin.php');
if ($val==1){
	visited($_SERVER['REMOTE_ADDR'], 'Visited:Task Management/Module Setting Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

    include_once("head.php");
    include_once("header.php");
    include_once("sidebar.php");
?>
<style>
  body {
  background: #f8f9fa;
  font-family: Arial, sans-serif;
  margin: 0;
  padding: 0;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 30px 15px;
}

.row {
  display: flex;
  flex-wrap: wrap;
  margin: -10px; /* gutter fix */
  margin-left:2%;
  margin-right:2%;
}

.col {
  flex: 0 0 33.33%;   /* default → 3 per row */
  max-width: 33.33%;
  padding: 10px;
  display: flex;
}

.module-box {
  border: 1px solid #ddd;
  border-radius: 12px;
  padding: 20px;
  background: #fff;
  display: flex;
  flex-direction: column;
  height: 100%;
  box-shadow: 0 2px 6px rgba(0,0,0,0.08);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.module-box:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 16px rgba(0,0,0,0.12);
}

.module-box h4 {
  font-weight: 700;
  margin-bottom: 15px;
  color: #333;
  font-size: 18px;
}

.module-box p {
  text-align: justify;
  font-size: 14px;
  color: #555;
  margin-bottom: 12px;
}

.module-box ul {
  padding-left: 18px;
  font-size: 14px;
  color: #444;
  margin-bottom: 15px;
}

.module-box li {
  margin-bottom: 6px;
}

.btn {
  display: inline-block;
  padding: 8px 14px;
  background: #007bff;
  color: #fff;
  text-decoration: none;
  border-radius: 8px;
  text-align: center;
  font-size: 14px;
  transition: background 0.2s ease;
  margin-top: auto;
}

.btn:hover {
  background: #0056b3;
  color:white;
}
.content-header h1{
	margin-top:50px;
	margin-left:20px;
}

/* 📱 Responsive breakpoints */
@media screen and (max-width: 991px) {
  .col {
    flex: 0 0 50%;   /* tablet → 2 per row */
    max-width: 50%;
  }
  .content-header h1{
	margin-top:70px;
	margin-left:10px;
}
}

@media screen and (max-width: 767px) {
  .col {
    flex: 0 0 100%;   /* mobile → 1 per row */
    max-width: 100%;
  }
  .content-header h1{
	margin-top:100px !important;
	margin-left:10px !important;
}
}

.toggle-link {
  color: #0073e6;
  font-weight: 500;
  cursor: pointer;
  display: inline-block;
  margin-top: -5px;
  margin-bottom:5px;
  transition: color 0.3s ease;
}

.toggle-link:hover {
  color: #005bb5;
  text-decoration: underline;
}
</style>
</head>
<body>

    <div style="min-height: 903px;" class="content-wrapper">
        
        <section class="content-header">
          <h1 style="">Module Settings</h1>
		  <a class="btn btn-danger close-buttonnnss" href="#" onclick="closeref()"><?= BACK_BUTTON?></a>
        </section> 
		<div class="responsive" style="padding-top:20px;padding-bottom:20px;">
 <div class="row justify-content-start">
    <!-- Module Alert Setting -->
    <div class="col">
      <div class="module-box">
        <h4>Task Alert Setting</h4>
        <p> The Task Alert Setting feature in BORGERP allows organizations to configure automated alerts for task-related activities. This functionality ensures timely notifications, better tracking, and improved productivity across teams.
</p>
			<ul style="display:none;" id="firstsec">
    <li><b>Automated Alerts –</b> Receive real-time notifications for new tasks, updates, and deadlines.
</li>
    <li><b>Custom Alert Preferences –</b> Define alert rules based on task type, priority, or assigned user.
</li>
    <li><b>Multi-Channel Notifications –</b> Alerts can be sent via WhatsApp, email, and SMS.
</li>
    <li><b>Deadline Management –</b> Stay informed about approaching due dates and overdue tasks.
</li>
    <li><b>Team Collaboration –</b> Keep all stakeholders updated on task progress.
</li>
    <li><b>Improved Productivity –</b> Ensure timely follow-ups and reduce missed deadlines.
</li>
</ul>

<span id="firstspan" class="toggle-link">Show More</span>

				<a href="javascript:void(0);" class="btn" onclick="openCustomWindow('<?= ADMIN_URL?>/task_settings.php?p=1')">Click To Setup</a>
     
      </div>
    </div>
	
	
	<div class="col">
      <div class="module-box">
        <h4>Configure Outgoing WhatsApp Templates for Triggered Event</h4>
       <p>The Outgoing WhatsApp Message Template feature in BORGERP enables organizations to design and manage predefined message templates for task-related communications. This ensures consistent, professional, and timely updates to team members and stakeholders.</p>
				<ul style="display:none;" id="secondsec">
    <li><b>Customizable Templates –</b> Create task-specific WhatsApp templates for assignments, updates, and reminders.</li>
    <li><b>Consistency in Communication –</b> Standardize task-related messaging across the organization.</li>
    <li><b>Real-Time Notifications –</b> Instantly inform team members about new tasks, status changes, or deadlines.</li>
    <li><b>Personalized Messaging –</b> Use placeholders to dynamically insert task details like task name, assignee, and due date.</li>
    <li><b>Enhanced Collaboration –</b> Improve transparency and coordination by keeping all stakeholders aligned.</li>
    <li><b>Efficiency Boost –</b> Save time by automating repetitive task notifications.</li>
</ul>
<span id="secondspan" class="toggle-link">Show More</span>
				<a href="javascript:void(0);" class="btn" onclick="openCustomWindow('<?= ADMIN_URL?>/whatsapp_notifications/task_notify.php?p=1')">Click To Configure</a>
     
      </div>
    </div>



	<div class="col">
      <div class="module-box">
        <h4>Configure Outgoing Email Templates for Triggered Event</h4>
       <p>The Outgoing Email Message Template feature in BORGERP enables organizations to create and manage standardized email templates for task-related communication. This ensures clear, consistent, and professional updates for teams and stakeholders.
</p>
				<ul style="display:none;" id="thirdsec">
    <li><b>Customizable Templates –</b> Design task-specific email templates for assignments, updates, reminders, and completions.</li>
    <li><b>Dynamic Placeholders –</b> Automatically insert details such as task name, assignee, due date, and priority into emails.</li>
    <li><b>Consistency in Communication –</b> Standardize messaging across departments for task notifications.</li>
    <li><b>Real-Time Notifications –</b> Ensure stakeholders are promptly informed about task progress and changes.</li>
    <li><b>Improved Collaboration –</b> Keep teams aligned by sharing timely task updates.</li>
    <li><b>Time Efficiency –</b> Save effort by automating repetitive communication workflows.</li>
</ul>

<span id="thirdspan" class="toggle-link">Show More</span>
				<a href="javascript:void(0);" class="btn" onclick="openCustomWindow('<?= ADMIN_URL?>/email_notifications/task_notify.php?p=1')">Click To Configure</a>
     
      </div>
    </div>
	
	
	
		<div class="col">
      <div class="module-box">
        <h4>Default Template Master For Outgoing Whatsapp</h4>
       <p>The Default Outgoing WhatsApp Template Master feature in BORGERP allows organizations to create, manage, and standardize WhatsApp templates for task-related and client communication. This ensures consistent messaging, improved engagement, and automated alerts throughout the task management lifecycle.

</p>
				<ul style="display:none;" id="fourthsec">
    <li><b>Centralized Template Management –</b> Maintain all WhatsApp templates in a single master module.</li>
    <li><b>Customizable Templates –</b> Design messages for scenarios such as new client greetings, follow-ups, reminders, and task updates.</li>
    <li><b>Dynamic Placeholders –</b> Insert details like client name, task title, deadline, or status automatically.</li>
    <li><b>Consistency in Messaging –</b> Ensure professional and uniform communication across all teams.</li>
    <li><b>Automation Ready –</b> Integrate with BORGERP workflows to send messages automatically on defined triggers.</li>
    <li><b>Improved Collaboration –</b> Keep clients and team members informed with real-time task updates.</li>
    <li><b>Boosted Efficiency –</b> Save time by reducing manual communication and standardizing notifications.</li>
</ul>
<span id="fourthspan" class="toggle-link">Show More</span>


				<a href="javascript:void(0);" class="btn" onclick="openCustomWindow('<?= ADMIN_URL?>/task_wttsup_master/templates.php?p=1')">View WhatsApp Templates</a>
     
      </div>
    </div>
	
	
	
			<div class="col">
      <div class="module-box">
        <h4>Task Category Master </h4>
       <p>The Task Category Master feature in BORGERP allows organizations to define and manage categories for tasks, ensuring structured task organization and streamlined project execution. By categorizing tasks effectively, teams can prioritize work, track progress, and improve collaboration.


</p>
				<ul style="display:none;" id="fifthsec">
    <li><b>Centralized Task Categories –</b> Create and manage all task categories from one module.</li>
    <li><b>Customizable Categories –</b> Define categories based on departments, project stages, or task types.</li>
    <li><b>Improved Task Organization –</b> Ensure clarity and structure in task allocation and tracking.</li>
    <li><b>Prioritization Support –</b> Categorize tasks to highlight critical versus routine activities.</li>
    <li><b>Enhanced Visibility –</b> Gain better insights into workload distribution and project status.</li>
    <li><b>Collaboration Efficiency –</b> Align teams by grouping tasks under clear, predefined categories.</li>
    <li><b>Automation Ready –</b> Integrate categories with alerts, templates, and workflows for smooth task management.</li>
</ul>


<span id="fifthspan" class="toggle-link">Show More</span>

				<a href="javascript:void(0);" class="btn" onclick="openCustomWindow('<?= ADMIN_URL?>/task_category.php?p=1')">Manage Categories</a>
     
      </div>
    </div>
	
	
	
				<div class="col">
      <div class="module-box">
        <h4>Task Color Code & Status Master</h4>
<p>
Borg Desk Workplace provides a flexible Task Status & Color Coding system that allows you to 
easily define and update task statuses along with their respective colors. 
This helps users instantly identify whether a task is urgent, in progress, delayed, or completed 
at a glance. The system is fully customizable, simple to manage, and adapts as your workflow evolves.
</p>

	   
				<!--<ul style="display:none;" id="sixthsec">
    <li><b>Centralized Task Status –</b> Create and manage all task status from one module.</li>   
    <li><b>Customizable Status –</b> Define status based on departments, project stages, or task types.</li>
    <li><b>Improved Task Organization –</b> Ensure clarity and structure in task allocation and tracking.</li>
    <li><b>Prioritization Support –</b> Categorize tasks to highlight critical versus routine activities.</li>
    <li><b>Enhanced Visibility –</b> Gain better insights into workload distribution and project status.</li>
    <li><b>Collaboration Efficiency –</b> Align teams by grouping tasks under clear, predefined categories.</li>
    <li><b>Automation Ready –</b> Integrate categories with alerts, templates, and workflows for smooth task management.</li>
</ul>-->


<!--<span id="sixthspan" class="toggle-link">Show More</span>-->

				<a href="javascript:void(0);" class="btn" onclick="openCustomWindow('<?= ADMIN_URL?>/task_status_master.php?p=1')">Manage Status</a>
     
      </div>
    </div>
	

  </div>
  </div>
  </div>
</div>

<script>
$(function() {
$('#c_dob').datepick({dateFormat: 'dd-mm-yyyy'});
$('#c_dom').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#c_dob').datepick();
	$('#c_dom').datepick();
});
</script>

<script>

let openedTabs = {}; 
function openCustomWindow(url) {
    // Set custom width and height
    var width = 1140;  // Example width
    var height = 800; // Example height

if (openedTabs[url] && !openedTabs[url].closed) {
        openedTabs[url].focus(); 
    } else {
        openedTabs[url] = window.open(url, '_blank', 'width=' + width + ',height=' + height + ',left=0,top=0');
    }
    
}
</script>

<script>
$('#firstspan').click(function(){
    $('#firstsec').slideToggle();
    let text = $(this).text().trim();
    $(this).text(text === "Show More" ? "Show Less" : "Show More");
});

$('#secondspan').click(function(){
    $('#secondsec').slideToggle();
    let text = $(this).text().trim();
    $(this).text(text === "Show More" ? "Show Less" : "Show More");
});

$('#thirdspan').click(function(){
    $('#thirdsec').slideToggle();
    let text = $(this).text().trim();
    $(this).text(text === "Show More" ? "Show Less" : "Show More");
});

$('#fourthspan').click(function(){
    $('#fourthsec').slideToggle();
    let text = $(this).text().trim();
    $(this).text(text === "Show More" ? "Show Less" : "Show More");
});

$('#fifthspan').click(function(){
    $('#fifthsec').slideToggle();
    let text = $(this).text().trim();
    $(this).text(text === "Show More" ? "Show Less" : "Show More");
});
$('#sixthspan').click(function(){
    $('#sixthsec').slideToggle();
    let text = $(this).text().trim();
    $(this).text(text === "Show More" ? "Show Less" : "Show More");
});
</script>

<!----------------------- End : Your page Content ----------------------->
<?php include_once("footer.php");
	}
?>
</body>
</html>
