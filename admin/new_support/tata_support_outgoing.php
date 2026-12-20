<?php

$agent_no = $_GET['agent_no'];
$destination_number = $_GET['destination_number'];
$api = $_GET['api'];


$ch = curl_init(); 
curl_setopt($ch, CURLOPT_URL, 'https://api-smartflo.tatateleservices.com/v1/click_to_call');  
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);  
curl_setopt($ch, CURLOPT_POST, 1);  
curl_setopt($ch, CURLOPT_POSTFIELDS, "\n{\n \"agent_number\": \"$agent_no\",\n \"destination_number\": \"$destination_number\"\n}\n");  
$headers = array();  
$headers[] = "Accept: application/json";  
$headers[] = "Authorization: $api";  
$headers[] = "Content-Type: application/json";  
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);  
$result = curl_exec($ch);  
print_r($result);  
if (curl_errno($ch)) {  echo 'Error:' . curl_error($ch);  } 
curl_close($ch);

?>


<script type="text/javascript">
    alert("Call Originate successfully queued!!!");
    window.location.assign('edit_ticket.php?id=<?=$_GET['id']?>');
</script>