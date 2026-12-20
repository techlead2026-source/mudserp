<?php
include_once('chklogin.php');


  //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
  //---------------------------------------------------------------// 
  /*-------------*/
require_once('../config.php');
$post = $_POST;
$serialized_array = serialize($post);



$json_string = json_encode($_POST);
$file_handle = fopen('tata-ivr.json', 'w');
fwrite($file_handle, $json_string);
fclose($file_handle);
file_put_contents('tata-ivr.txt', file_get_contents('php://input'));


// header('Content-Type: application/json');
// $request = file_get_contents('php://input');
// // $req_dump = print_r( $request, true );
// // $fp = file_put_contents( 'request.log', $req_dump );
// // Updated Answer
// if($json = json_decode(file_get_contents("php://input"), true)){
//    $data = $json;
// }
// $get_data  = json_encode($data);


// $ch = json_decode($get_data);

// $message_get = $ch->data;






// $a  = json_encode($message_get);
// $ch1 = json_decode($a);
// $a  = json_encode($ch1->message);
// $ch2 = json_decode($a);
// $message = $ch2->message;



// $a  = json_encode($message_get);
// $ch1 = json_decode($a);
// $customer  = json_encode($ch1->customer);
// $json_customer = json_decode($customer);
// $p = $json_customer->phone_number;

// $post = $_POST;
// $serialized_array = serialize($post);

// // // $message = json_encode($post);




// // $json_string = json_decode($json_string);


// // $d = "'.$json_string.'";


// // // echo $d;



// // // $ch = json_decode($d);

// // $d = $d->version;

// // $message = $d;
// if($ch->type == "message_received"){



// 	$my_date = date("Y-m-d H:i:s");


// 	$query2="insert into chat_bot (message, type, status,create_message,customer_id) values ('".$message."', '1','','".$my_date."','".$p."')";
// 	$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
// 	if($rstrans2){
// 		echo "Submited";
// 	} else {
// 		echo "Something went wrong!!";
// 	}








// }


 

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