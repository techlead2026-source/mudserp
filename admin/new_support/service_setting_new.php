<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Module Settings</title>

<?php
include_once('chklogin.php');
if ($val==1){
	visited($_SERVER['REMOTE_ADDR'], 'Visited:Help Desk Management/Module Setting Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

    include_once("head.php");
    include_once("header.php");
    include_once("sidebar1.php");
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
	margin-top:30px;
	margin-left:20px;
}

/* 📱 Responsive breakpoints */
@media screen and (max-width: 991px) {
  .col {
    flex: 0 0 50%;   /* tablet → 2 per row */
    max-width: 50%;
  }
  .content-header h1{
	margin-top:30px;
	margin-left:10px;
}
}

@media screen and (max-width: 767px) {
  .col {
    flex: 0 0 100%;   /* mobile → 1 per row */
    max-width: 100%;
  }
  .content-header h1{
	margin-top:0px !important;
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
   <!-- Content Wrapper. Contains page content -->
     
     <div style="min-height: 903px;" class=""> 
        
        <section class="content-header">
          <h1 style="">Module Settings</h1>
		  <a class="btn btn-danger close-buttonnn" href="#" onclick="closeref()"><?= BACK_BUTTON?></a>
        </section> 
		
          <div class="responsive" style="padding-top:20px;padding-bottom:20px;">
 <div class="row justify-content-start">
    <!-- Module Alert Setting -->
    <div class="col">
      <div class="module-box">
					<h4>Service Desk Setting</h4>  
			
				<p>Streamline your ticket management with smart alert settings:</p>
				<ul style="display:none;" id="firstsec">
    <li><b>Automated Ticket Alerts –</b> Receive instant notifications for new tickets, status updates, and resolutions.</li>
    <li><b>Multi-Channel Notifications –</b> Get alerts via WhatsApp, Email, and SMS for better visibility and faster response.</li>
    <li><b>Customizable Preferences –</b> Configure alert types and frequency based on user roles and business needs.</li>
    <li><b>Daily Ticket Updates –</b> Stay informed with consolidated daily reports for better tracking.</li>
    <li><b>Timely Follow-Ups –</b> Ensure prompt action on pending tickets to avoid service delays.</li>
    <li><b>Improved Service Productivity –</b> Enhance team efficiency by reducing missed updates and manual tracking.</li>
</ul>
<span id="firstspan" class="toggle-link">Show More</span>

				<a href="javascript:void(0);" class="btn btn-success" onclick="openCustomWindow('<?= ADMIN_URL?>/service_settings.php?p=1')">Click To Setup</a>
				</div>
				</div>
				
				
				
				    <div class="col">
      <div class="module-box">
					<h4>Enable E-Ticketing</h4>  
				 <p>Enter the email on which you want to receive customer emails for auto-ticket generation.</p> 
				<ul id="lastsec" style="display:none;"> 
				<li>Any email sent by a customer to this address will automatically be converted into a ticket.</li> 
				<li>The ticket will include the customer email, subject, message details, and attachments.</li> 
				<li>The ticket will immediately appear in your dashboard — no manual entry needed.</li> 
				</ul> 
		<span id="lastspan" class="toggle-link">Show More</span>
				<a href="javascript:void(0);" class="btn btn-success" onclick="openCustomWindow('<?= ADMIN_URL?>/support/e_ticket.php?p=1')">Click To Setup</a>
				</div>
				</div>
        
			
			<div class="col">
      <div class="module-box">
					<h4>Configure Outgoing WhatsApp Templates for Triggered Event</h4>
				<p>Enhance customer service communication with predefined WhatsApp templates:</p>
				<ul style="display:none;" id="secondsec">
    <li><b>Predefined Message Templates –</b> Create and manage standardized WhatsApp messages for ticket-related updates.</li>
    <li><b>Event-Based Messaging –</b> Send automated messages for ticket creation, status changes, resolutions, and follow-ups.</li>
    <li><b>Personalization Options –</b> Customize templates with customer-specific details such as ticket number, issue type, or status.</li>
    <li><b>Compliance Ready –</b> Use templates approved under WhatsApp Business guidelines for smooth delivery.
</li>
	<li><b>Improved Service Productivity –</b> Reduce manual drafting and deliver timely updates to customers, improving satisfaction.</li>
</ul>
<span id="secondspan" class="toggle-link">Show More</span>

				<a href="javascript:void(0);" class="btn btn-success" onclick="openCustomWindow('<?= ADMIN_URL?>/whatsapp_notifications/service_notify.php?p=1')">Click To Configure</a>
				</div>
            </div>
			
			 <div class="col">
      <div class="module-box">
					<h4>Configure Outgoing Email Templates for Triggered Event</h4>

				<p> Optimize your ticketing process with automated email templates:</p>
							<ul style="display:none;" id="thirdsec">
    <li><b>Predefined Email Templates –</b> Create and manage standardized emails for ticket-related communication.</li>
    <li><b>Event-Based Messaging –</b> Send automated emails for new ticket creation, follow-up reminders, and ticket closure notifications.</li>
    <li><b>Personalization Options –</b> Customize emails with customer-specific details such as ticket number, issue description, or status.</li>
    <li><b>Consistent Communication –</b> Maintain uniform branding and tone across all service emails.</li>
    <li><b>Time Efficiency –</b> Reduce manual drafting and ensure timely updates to customers.</li>
    <li><b>Enhanced Service Productivity –</b> Improve response times and streamline ticket management for better service outcomes.</li>
</ul>
<span id="thirdspan" class="toggle-link">Show More</span>
				<a href="javascript:void(0);" class="btn btn-success" onclick="openCustomWindow('<?= ADMIN_URL?>/email_notifications/service_notify.php?p=1')">Click To Configure</a> 
				</div>
            </div>
			
			
			
		
		 <div class="col">
      <div class="module-box">
					<h4>Custom Ticket Form</h4>
          
				<p>Capture precise customer information with tailored ticket forms:</p>
							<ul style="display:none;" id="fourthsec">
    <li><b>Customizable Form Fields –</b> Design fields to collect relevant information based on your service requirements.</li>
    <li><b>Aligned with Service Goals –</b> Ensure the form captures data that supports efficient ticket resolution and workflow.</li>
    <li><b>Structured Data Entry –</b> Maintain consistency and accuracy in customer submissions.</li>
    <li><b>Improved Ticket Management –</b> Enable support teams to prioritize and address issues effectively.</li>
    <li><b>Enhanced Customer Experience –</b> Simplify the ticket submission process for clients, making it user-friendly.</li>
    <li><b>Scalable for Growth –</b> Adapt the form as service processes evolve or new requirements emerge.</li>
</ul>
<span id="fourthspan" class="toggle-link">Show More</span>

				<a href="javascript:void(0);" class="btn btn-success" onclick="openCustomWindow('<?= ADMIN_URL?>/add_ticket_information.php')">Click To Configure</a>
				</div>
            </div>
			
			 <div class="col">
      <div class="module-box">
					<h4>Ticket Form Fields Permission</h4>
				
				<p> Manage access and protect sensitive information with field-level    permissions in ticket forms:</p>
				<ul style="display:none;" id="fifthsec">
    <li><b>Field-Level Control –</b> Assign view or edit access for each field in the ticket form.</li>
    <li><b>Role-Based Permissions –</b> Configure access based on user roles to ensure appropriate data handling.</li>
    <li><b>Data Security –</b> Protect sensitive ticket information by restricting access to authorized users.</li>
    <li><b>Customizable Settings –</b> Tailor permissions to align with your service workflow and organizational needs.</li>
    <li><b>Enhanced Accountability –</b> Ensure users interact only with relevant fields, reducing errors and unauthorized changes.</li>
    <li><b>Streamlined Operations –</b> Improve efficiency by providing clarity on who can access or modify specific ticket information.</li>
</ul>

<span id="fifthspan" class="toggle-link">Show More</span>

				<a href="javascript:void(0);" class="btn btn-success" onclick="openCustomWindow('<?= ADMIN_URL?>/support/ticket_users.php?p=1')">Click To Set Permission</a>
				</div>
            </div>
			
			 <div class="col">
      <div class="module-box">
					<h4>Ticket Reply Templates</h4>
	
			<p>Enhance customer support efficiency with predefined ticket reply templates:</p>
			<ul style="display:none;" id="sixthsec">
    <li><b>Standardized Reply Templates –</b> Create and manage ready-to-use responses for common ticket queries.</li>
    <li><b>Quick Response Time –</b> Enable support agents to reply instantly without drafting messages repeatedly.</li>
    <li><b>Personalization Options –</b> Customize templates with ticket-specific details such as ticket number, issue type, or client name.</li>
    <li><b>Consistency in Communication –</b> Maintain a uniform tone and professional style across all support replies.</li>
    <li><b>Multi-Purpose Usage –</b> Use templates for acknowledgments, updates, resolutions, and follow-ups.</li>
    <li><b>Improved Customer Satisfaction –</b> Deliver timely, accurate, and professional responses to enhance the service experience.</li>
</ul>

<span id="sixthspan" class="toggle-link">Show More</span>

				<a href="javascript:void(0);" class="btn btn-success" onclick="openCustomWindow('<?= ADMIN_URL?>/support/template.php?p=1')">Manage Ticket Templates</a>
				</div>
            </div>
			
			 <div class="col">
      <div class="module-box">
					<h4>Chat Reply Templates</h4>
		
			<p>Enhance real-time customer support with predefined chat reply templates:</p>
			<ul style="display:none;" id="seventhsec">
    <li><b>Standardized Chat Templates –</b> Create and manage ready-to-use responses for common chat queries.</li>
    <li><b>Quick Response Capability –</b> Enable support agents to reply instantly without drafting messages manually.</li>
    <li><b>Personalization Options –</b> Customize templates with ticket-specific or client-specific details for a tailored response.</li>
    <li><b>Consistency in Communication –</b> Maintain a professional and uniform tone across all chat interactions.</li>
    <li><b>Multi-Purpose Usage –</b> Use templates for greetings, updates, follow-ups, and resolution notifications.</li>
    <li><b>Improved Customer Satisfaction –</b> Deliver timely, accurate, and professional responses that enhance the support experience.</li>
</ul>

<span id="seventhspan" class="toggle-link">Show More</span>

				<a href="javascript:void(0);" class="btn btn-success" onclick="openCustomWindow('<?= ADMIN_URL?>/support/chat_template.php?p=1')">Manage Chat Templates</a>
				</div>
            </div>
			
			
					<div class="col">
      <div class="module-box">
        <h4>Default Template Master For Outgoing Whatsapp</h4>
       <p>The Default Outgoing WhatsApp Template Master feature in ERP allows organizations to create, manage, and standardize WhatsApp templates for task-related and client communication. This ensures consistent messaging, improved engagement, and automated alerts throughout the task management lifecycle.

</p>
				<ul style="display:none;" id="eighthsec">
    <li><b>Centralized Template Management –</b> Maintain all WhatsApp templates in a single master module.</li>
    <li><b>Customizable Templates –</b> Design messages for scenarios such as new client greetings, follow-ups, reminders, and task updates.</li>
    <li><b>Dynamic Placeholders –</b> Insert details like client name, task title, deadline, or status automatically.</li>
    <li><b>Consistency in Messaging –</b> Ensure professional and uniform communication across all teams.</li>
    <li><b>Automation Ready –</b> Integrate with ERP workflows to send messages automatically on defined triggers.</li>
    <li><b>Improved Collaboration –</b> Keep clients and team members informed with real-time task updates.</li>
    <li><b>Boosted Efficiency –</b> Save time by reducing manual communication and standardizing notifications.</li>
</ul>
<span id="eighthspan" class="toggle-link">Show More</span>


				<a href="javascript:void(0);" class="btn" onclick="openCustomWindow('<?= ADMIN_URL?>/support_wttsup_master/templates.php?p=1')">View WhatsApp Templates</a>
     
      </div>
    </div>
	
	
	

<div class="col">
    <div class="module-box">
        <h4>Priority Master</h4>

        <p>Create and manage ticket priorities to define the importance and handling order of support tickets:</p>

        <ul style="display:none;" id="prioritysec">
            <li>
                <b>Priority Configuration –</b>
                Create priorities such as Very Low, Low, Medium, High, and Very High according to business requirements.
            </li>

            <li>
                <b>Priority Display Name –</b>
                Configure display names for priorities to make them clear and easy to identify in the ticket module.
            </li>

            <li>
                <b>Priority Weight Management –</b>
                Assign numerical weights to priorities for ranking, scoring, and priority-based calculations.
            </li>

            <li>
                <b>Centralized Priority Management –</b>
                Maintain all ticket priorities in one place for consistent use across support processes.
            </li>

            <li>
                <b>Edit Priority Details –</b>
                Update priority display names and weights whenever business requirements change.
            </li>

            <li>
                <b>Ticket Prioritization –</b>
                Use configured priorities to identify critical tickets and support effective ticket handling.
            </li>
        </ul>

        <span id="priorityspan" class="toggle-link">Show More</span>

        <a href="javascript:void(0);"
           class="btn btn-success"
           onclick="openCustomWindow('<?= ADMIN_URL ?>/support/priority_master.php?p=1')">
            Manage Priority
        </a>
    </div>
</div>


<div class="col">
    <div class="module-box">
        <h4>Ticket Color Code & Status Master</h4>

       <p>
Our Product provides a flexible Ticket Status & Color Coding system that allows you to 
easily define and update ticket statuses along with their respective colors. 
This helps users instantly identify whether a ticket is urgent, in progress, delayed, or closed 
at a glance. The system is fully customizable, simple to manage, and adapts as your workflow evolves.
</p>
        

        <a href="javascript:void(0);"
           class="btn btn-success"
           onclick="openCustomWindow('<?= ADMIN_URL ?>/support/ticket_status_master.php?p=1')">
            Manage Status
        </a>
    </div>
</div>


	
	
<div class="col">
    <div class="module-box">
        <h4>SLA Title Master</h4>

        <p>Create and manage SLA titles for different support processes and service requirements:</p>

        <ul style="display:none;" id="tenthsec">
            <li>
                <b>Create SLA Titles –</b>
                Add SLA titles according to different support processes, departments, or service requirements.
            </li>

            <li>
                <b>Centralized SLA Management –</b>
                Maintain all SLA titles from one centralized master.
            </li>

            <li>
                <b>Unique SLA Identification –</b>
                Use clear and unique titles to easily identify each SLA configuration.
            </li>

            <li>
                <b>Multiple Matrix Mapping –</b>
                Use a single SLA title to create and manage multiple priority-based SLA matrix rules.
            </li>

            <li>
                <b>Status Management –</b>
                Activate or deactivate SLA titles based on current business requirements.
            </li>

            <li>
                <b>Easy Maintenance –</b>
                Edit existing SLA titles whenever support processes or service policies change.
            </li>
        </ul>

        <span id="tenthspan" class="toggle-link">Show More</span>

        <a href="javascript:void(0);"
           class="btn btn-success"
           onclick="openCustomWindow('<?= ADMIN_URL ?>/support/sla_title_master.php?p=1')">
            Manage SLA Titles
        </a>
    </div>
</div>
	
	
<div class="col">
    <div class="module-box">
        <h4>SLA Matrix</h4>

        <p>Create and manage SLA rules for different priorities, response times, actions, resolutions, and escalations:</p>

        <ul style="display:none;" id="ninthsec">
            <li>
                <b>SLA Title Management –</b>
                Create SLA titles based on different support processes or service requirements.
            </li>

            <li>
                <b>Multiple Matrix Rules –</b>
                Add multiple SLA matrix rules under the same SLA title.
            </li>

            <li>
                <b>Priority-Based SLA –</b>
                Define separate SLA conditions for Low, Medium, High, or Critical priority tickets.
            </li>

            <li>
                <b>Response Timeline –</b>
                Set the maximum time allowed for the first response to a ticket.
            </li>

            <li>
                <b>Action Timeline –</b>
                Specify the time within which the required action must be initiated.
            </li>

            <li>
                <b>Resolution Timeline –</b>
                Define the expected time limit for resolving the ticket.
            </li>

            <li>
                <b>Escalation Rules –</b>
                Configure escalation conditions when the defined response, action, or resolution timeline is exceeded.
            </li>

            <li>
                <b>Practical Examples –</b>
                Add examples to clearly explain when each SLA matrix rule should be applied.
            </li>
        </ul>

        <span id="ninthspan" class="toggle-link">Show More</span>

        <a href="javascript:void(0);"
           class="btn btn-success"
           onclick="openCustomWindow('<?= ADMIN_URL ?>/support/sla_matrix.php?p=1')">
            Manage SLA Matrix
        </a>
    </div>
</div>
	
	
	
		</div>
		
		
		
	
			
	
		
		
		</section>
     </div>
    
	</section>

</div>           
</div>           
                                 
             




                          
                    <!--add user contact form starts here-->
      
        <!--ends section here---->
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
    var width = 1140; 
    var height = 800; 

    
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

$('#seventhspan').click(function(){
    $('#seventhsec').slideToggle();
    let text = $(this).text().trim();
    $(this).text(text === "Show More" ? "Show Less" : "Show More");
});

$('#eighthspan').click(function(){
    $('#eighthsec').slideToggle();
    let text = $(this).text().trim();
    $(this).text(text === "Show More" ? "Show Less" : "Show More");
});

$('#ninthspan').click(function(){
    $('#ninthsec').slideToggle();
    let text = $(this).text().trim();
    $(this).text(text === "Show More" ? "Show Less" : "Show More");
});

$('#tenthspan').click(function(){
    $('#tenthsec').slideToggle();
    let text = $(this).text().trim();
    $(this).text(text === "Show More" ? "Show Less" : "Show More");
});

$('#eleventhspan').click(function(){
    $('#eleventhsec').slideToggle();
    let text = $(this).text().trim();
    $(this).text(text === "Show More" ? "Show Less" : "Show More");
});

$('#lastspan').click(function(){
    $('#lastsec').slideToggle();
    let text = $(this).text().trim();
    $(this).text(text === "Show More" ? "Show Less" : "Show More");
});


$('#priorityspan').click(function(){
    $('#prioritysec').slideToggle();
    let text = $(this).text().trim();
    $(this).text(text === "Show More" ? "Show Less" : "Show More");
});


</script>


<!----------------------- End : Your page Content ----------------------->
<?php include_once("footer.php");
	}
?>
