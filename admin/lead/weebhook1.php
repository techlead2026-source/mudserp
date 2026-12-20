<?php
include_once('chklogin.php');


  //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
  //---------------------------------------------------------------// 
  /*-------------*/


header('Content-Type: application/json');
$request = file_get_contents('php://input');
// $req_dump = print_r( $request, true );
// $fp = file_put_contents( 'request.log', $req_dump );
// Updated Answer
if($json = json_decode(file_get_contents("php://input"), true)){
   $data = $json;
}
$get_data  = json_encode($data);


$ch = json_decode($get_data);

$message_get = $ch->data;






$a  = json_encode($message_get);
$ch1 = json_decode($a);
$a  = json_encode($ch1->message);
$ch2 = json_decode($a);
$message = $ch2->message;
$media_url = $ch2->media_url;



$a  = json_encode($message_get);
$ch1 = json_decode($a);
$customer  = json_encode($ch1->customer);
$json_customer = json_decode($customer);
$p = $json_customer->phone_number;

// $post = $_POST;
// $serialized_array = serialize($post);

// // $message = json_encode($post);


// $json_string = json_encode($_POST);

// // // $s = $json_string;
// // $file_handle = fopen('tassssata-ivr.json', 'w');
// // fwrite($file_handle, $json_string);
// // fclose($file_handle);

// // $json_string = json_decode($json_string);


// $d = "'.$json_string.'";


// // echo $d;

if(!empty($media_url)){
	$media_url = $media_url;
}else{
	$media_url = "";
}

// // $ch = json_decode($d);

// $d = $d->version;

// $message = $d;
if($ch->type == "message_received"){
	
	$my_date = date("Y-m-d H:i:s");

			$qrytransv="select * from lead_info where contact = '".$p."' ";
                $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                $rowre = mysql_fetch_assoc($rstransv);
                if(empty($rowre)){

                	 $qry_maxid="select Balance, id,emp_name,assign_by from assign_lead_autoo  where Source='Whatsapp'  and source='Whatsapp'  and asign_status = '0' and Balance != 0  order by id desc limit 1";
        $rs_maxid=mysql_query($qry_maxid, $db) or die(mysql_error($db));
        $myfile = fopen("newfile.txt", "w") or die("Unable to open file!");

        $num_2=  mysql_num_rows($rs_maxid);
        if ($num_2==0) {
             $query_6="update assign_lead_autoo set asign_status='0' where source='".$_REQUEST['lead_source']."' ";
                $rstrans = mysql_query($query_6, $db) or die (mysql_error($db));
                $qry_maxid="select Balance, id,emp_name,assign_by from assign_lead_autoo where Balance=(SELECT max(Balance) FROM assign_lead_autoo where Source='".$_REQUEST['lead_source']."' ) and source='".$_REQUEST['lead_source']."' and company_id= '".$info['company_id']."' and asign_status = '0' order by id desc limit 1";
        $rs_maxid=mysql_query($qry_maxid, $db) or die(mysql_error($db));
         } 
         $row_maxid=mysql_fetch_array($rs_maxid);
         $lead_bal=$row_maxid['Balance'];
            $emp_sno=$row_maxid['id'];
            $rem_bal =$lead_bal-1;
            $assign_name = $row_maxid['emp_name'];


            if (!empty($assign_name)) {
             $assign_name = $row_maxid['emp_name'];
            }else{
                $assign_name = 'MUDSEX003';
            }
		
		$status = "Recovery Of Shares";
			$category = "Legal";
			
			if (stripos($message, 'SME IPO') !== false) {
				$status = 'SME IPO';
				$category = 'Corporate Laws';
			} 
			
			
		$query2="insert into lead_info (product_ss,product_s,product,company,source,assign_to,lead_adder,contact, status, date) values ('Service','$category','$status','Muds Management Private Limited','Whatsapp Lead','".$assign_name."','Whatsapp','".$p."', 'New Lead','".$my_date."')";
	$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));

	if($emp_sno){
               $query_6="update assign_lead_autoo set Balance='".$rem_bal."',asign_status=1 where id='".$emp_sno."' ";
                $rstrans = mysql_query($query_6, $db) or die (mysql_error($db));  
            }

                }


	$query2="insert into chat_bot (message, type, status,create_message,customer_id,file) values ('".$message."', '1','0','".$my_date."','".$p."','".$media_url."')";
	$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
	if($rstrans2){
		echo "Submited";
	} else {
		echo "Something went wrong!!";
	}


file_put_contents('tassssata-ivr.txt', file_get_contents('php://input'));



}


 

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