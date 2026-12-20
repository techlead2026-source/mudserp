<?php

$agent_no = preg_replace('/\D/', '', $_GET['agent_no']);
$destination_number = preg_replace('/\D/', '', $_GET['destination_number']);

if (strlen($destination_number) > 10 && $destination_number[0] !== '+') {
    $destination_number = '+' . $destination_number;
}

$payload = json_encode([
    "agent_number" => $agent_no,
    "destination_number" => $destination_number
]);

$ch = curl_init(); 
curl_setopt($ch, CURLOPT_URL, 'https://api-smartflo.tatateleservices.com/v1/click_to_call');  
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);  
curl_setopt($ch, CURLOPT_POST, 1);  
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);  

$headers = [
    'Accept: application/json',
    'Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOjE2NTA3OCwiaXNzIjoiaHR0cHM6XC9cL2Nsb3VkcGhvbmUudGF0YXRlbGVzZXJ2aWNlcy5jb21cL3Rva2VuXC9nZW5lcmF0ZSIsImlhdCI6MTY0MTM3MzM2MSwiZXhwIjoxOTQxMzczMzYxLCJuYmYiOjE2NDEzNzMzNjEsImp0aSI6IjZlaENXcVBkVXF5QUNqRWQifQ.F2l7yh3LF5NZ5QUnY5QwaOkjFvL-QFZk9TQFiDTdytA',
    'Content-Type: application/json'
];
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);  

$response = curl_exec($ch);  
curl_close($ch);  

echo "<pre>"; print_r(json_decode($response, true)); echo "</pre>";

?>
