<?php



$post = $_POST;
$serialized_array = serialize($post);


$json_string = json_encode($_POST);
$file_handle = fopen('tata-ivr.json', 'w');
fwrite($file_handle, $json_string);
fclose($file_handle);
file_put_contents('tata-ivr.txt', file_get_contents('php://input'));






 

// $secret = 'ad729fff-948c-4bea-bfca-950040d3bdc8';// your secret key

 
// $log_time = date('Y-m-d h:i:sa');
// $log_msg = $_POST;
  
// wh_log($log_msg);
 
// function wh_log($log_msg)
// {
//     $log_filename = "log";
//     if (!file_exists($log_filename)) 
//     {
//         // create directory/folder uploads.
//         mkdir($log_filename, 0777, true);
//     }
//     $log_file_data = $log_filename.'/og_' . '.log';
//     file_put_contents($log_file_data, $log_msg . "\n", FILE_APPEND);
// }
 

// if (isset($_POST)) {


//     print_r($_POST);

//      $payload = file_get_contents('php://input');

//      $headers = getallheaders();


//     //  echo "okkk";

//      if (array_key_exists('Interakt-Signature', $headers)) {

//         $signature = $headers['Interakt-Signature'];

//         $result = hash_is_valid($secret, $payload, $signature);


//         echo "okjkkk";

//         // if $result is true  

//         // Hash is valid Api call is coming from interak

 

//       }

//    header('HTTP/1.1 200 OK');

// }

// function compute_hash($secret, $payload)

// {  

//    $prefix = 'sha256=';

//    $hexHash = hash_hmac('sha256', $payload, utf8_encode($secret));

//    return $prefix.$hexHash;

// }

// function hash_is_valid($secret, $payload, $verify)

// {

//    $computed_hash = compute_hash($secret, $payload);

//    return hash_equals($verify,$computed_hash);

// }

?>