<?php

$agent_no = $_GET['agent_no'];
$destination_number = $_GET['destination_number'];


$ch = curl_init(); 
curl_setopt($ch, CURLOPT_URL, 'https://api-smartflo.tatateleservices.com/v1/click_to_call');  
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);  
curl_setopt($ch, CURLOPT_POST, 1);  
curl_setopt($ch, CURLOPT_POSTFIELDS, "\n{\n \"agent_number\": \"$agent_no\",\n \"destination_number\": \"$destination_number\"\n}\n");  
$headers = array();  
$headers[] = 'Accept: application/json';  
$headers[] = 'Authorization: eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOjE2NTA3OCwiaXNzIjoiaHR0cHM6XC9cL2Nsb3VkcGhvbmUudGF0YXRlbGVzZXJ2aWNlcy5jb21cL3Rva2VuXC9nZW5lcmF0ZSIsImlhdCI6MTY0MTM3MzM2MSwiZXhwIjoxOTQxMzczMzYxLCJuYmYiOjE2NDEzNzMzNjEsImp0aSI6IjZlaENXcVBkVXF5QUNqRWQifQ.F2l7yh3LF5NZ5QUnY5QwaOkjFvL-QFZk9TQFiDTdytA';  
$headers[] = 'Content-Type: application/json';  
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);  
$result = curl_exec($ch);  
print_r($result);  
if (curl_errno($ch)) {  echo 'Error:' . curl_error($ch);  } 
curl_close($ch);

?>


<script type="text/javascript">
    alert("Call Originate successfully queued!!!");

    // window.location.assign('<?=$_GET['urls']?>.php?clead=<?=$_GET['clead']?>&L_id=<?=$_GET['clead']?>&p=<?=$_GET['p']?>&lead_company=<?=$_GET['lead_company']?>&product=<?=$_GET['product']?>&status=<?=$_GET['status']?>&source=<?=$_GET['source']?>&s_date=<?=$_GET['s_date']?>&e_date=<?=$_GET['e_date']?>&submit=<?=$_GET['submit']?>&id=<?=$_GET['id']?>');
	
	
	window.history.back();
</script>