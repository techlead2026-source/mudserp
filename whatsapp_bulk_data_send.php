  
<?php require_once __DIR__.'/mysql_compat.php'; /* PHP8 mysql_* compat */
date_default_timezone_set('Asia/Calcutta');
error_reporting(E_ALL);
session_start();
ob_start();
ignore_user_abort(true);
$ht=$_SERVER['HTTP_HOST'];
$iplp = gethostbyname($ht);
$HOST = 'localhost';
$USER = 'gsumer';
$PASS = 'Kp_Sumer@09876';



$db = mysql_connect($HOST, $USER, $PASS) or die (mysql_error($db));
mysql_select_db('mudsborg', $db) or die (mysql_error($db));

$servername = "localhost";

//$username = "birkhera";
//$password = "Kp_G00d@210502";
$username = "gsumer";
$password = "Kp_Sumer@09876";
$dbname = "mudsborg";



// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 
?>
<!DOCTYPE html>
<?php

// echo "string";


// require_once('config.php');
// ignore_user_abort(true);
// set_time_limit(0);






// print_r($_SESSION['company_id']);



      $qrytransv = "select * from tbl_whatsaap_bulk_msg_send_check where status = 0 ";
      $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
 
      while ($rowre = mysql_fetch_assoc($rstransv)) {

          $qry1="update tbl_whatsaap_bulk_msg_send_check set status='1'  where  id='".$rowre['id']."' ";
           $rsqry1 = mysql_query($qry1,$db) or die(mysql_error($db));

           if(!empty($_FILES)){
                            $filename = $_FILES["choosefile"]["name"];
                           $tempname = $_FILES["choosefile"]['tmp_name'];
                           $folder = "image/".$filename;
                           if (move_uploaded_file($tempname, $folder)) {
                                  echo "<h3>  Image uploaded successfully!</h3>";
                            } else {
                                  echo "<h3>  Failed to upload image!</h3>";
                              }
                          }
                          else{
                            $filename = "";
                          }
                                     $get_image = 'https://mudserp.co.in/user/lead/image/'.$filename;


           if (!empty($rowre['message'])) {
             # code...
             $data = array(
          'name' => $rowre['temp_id'],
          'languageCode' => 'en',
          "headerValues" => [
            $get_image
          ],
          'bodyValues' => [
           $rowre['message']
          ]
        );
           }else{
             $data = array(
          'name' => $rowre['temp_id'],
          'languageCode' => 'en',
          "headerValues" => [
            // "http://mudserp.co.in//admin/profile_logo/Final%20Muds%20Logo.jpg"
            $get_image
          ],
        );
           }


        $data = array(
          'countryCode' => '+91',
          // 'phoneNumber' => '9896788759',
          // 'phoneNumber' => '8708114568',
          'phoneNumber' => $rowre['contact'],
          'callbackData' => '',
          'type' => 'Template',
          'template' => $data
        );
        $payload = json_encode($data);
        $ch = curl_init('https://api.interakt.ai/v1/public/message/');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLINFO_HEADER_OUT, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        $header_data = array(
          'Accept: application/json',
          'Authorization: Basic Z0NCQzQ4SU5zTEI2YS02WWVQMHRLTnoyUWVtWGgwWjNwMU9pRDVlUzlDSTo='
        );
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header_data);
        $response = curl_exec($ch);
        $err = curl_error($ch);

        // print_r($payload);
        // print_r($response);
        print_r($rowre['contact']."Mobile no".$response);


        // die;
 

                          $d= array(
                                    "name"=> $rowre['name'],
                                    "email"=> ""
                                );
                                $dat = array(
                                "phoneNumber"=> $rowre['contact'],
                                "countryCode"=>"+91",
                                "traits"=>$d,
                                "tags"=> ["Muds"]
                            );

                          $payload = json_encode($dat);

                          $ch1 = curl_init('https://api.interakt.ai/v1/public/track/users/');
                          curl_setopt($ch1, CURLOPT_RETURNTRANSFER, true);
                          curl_setopt($ch1, CURLINFO_HEADER_OUT, true);
                          curl_setopt($ch1, CURLOPT_POST, true);
                          curl_setopt($ch1, CURLOPT_POSTFIELDS, $payload);
                          $header_data = array(
                            'Accept: application/json',
                            // 'Content-Type: application/x-www-form-urlencoded',
                            'Authorization: Basic Z0NCQzQ4SU5zTEI2YS02WWVQMHRLTnoyUWVtWGgwWjNwMU9pRDVlUzlDSTo='
                          );
                          curl_setopt($ch1, CURLOPT_HTTPHEADER, $header_data);
                          $response = curl_exec($ch1);
                          $err = curl_error($ch1);

                      }
    



 
    





?>
 