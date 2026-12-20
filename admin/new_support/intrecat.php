<!DOCTYPE html>
<?php
include_once('chklogin.php');


$message = $_POST['message'];
$template_id = $_POST['temp_id'];
$type = 'support';
$number = $_POST['number'];

send_whatsapp_msg($number, $template_id, $type, $message);

	echo"<script>window.location.href ='lead_chat_bot.php?id=".$_GET['id']."&person_name=".$_GET['person_name']."'</script>";
	
?>


                       