<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

  visited($_SERVER['REMOTE_ADDR'], 'Visited:Send email Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

  if (isset($_POST['submit'])) {
    $from_name = $_SESSION['company'];
    $from_mail = $_POST['f_email'];
    $subject = $_POST['subject'];
    $message = $_POST['editor1'];

    // print_r($_POST);
    // die;

    if ($_POST['customer'] != '') {
      $total_len = 0;
      $qrytransv = "select * from customer where contact like '" . $_POST['customer'] . "' and contact !='' and company_id='" . $_SESSION['company_id'] . "'";

      $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
      while ($rowre = mysql_fetch_assoc($rstransv)) {

        if ($_REQUEST['temp_id'] == "") {
          header("Location: select_whatsaap_template.php");
        }

        $data = array(
          'name' => $_REQUEST['temp_id'],
          'languageCode' => 'en',
          "headerValues" => [
            "http://mudserp.co.in//admin/profile_logo/Final%20Muds%20Logo.jpg"
          ],
          'bodyValues' => [
            $_POST['editor1']
          ]
        );
        $data = array(
          'countryCode' => '+91',
          // 'phoneNumber' => '8708114568',
          'phoneNumber' => $rowre['contact'],

          'callbackData' => 'Saurav',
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
          // 'Content-Type: application/x-www-form-urlencoded',
          'Authorization: Basic Z0NCQzQ4SU5zTEI2YS02WWVQMHRLTnoyUWVtWGgwWjNwMU9pRDVlUzlDSTo='
        );
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header_data);
        $response = curl_exec($ch);
        $err = curl_error($ch);
        $json = json_decode($response, TRUE);
        if ($json['result'] == "") {
          echo '<script>alert("Please Valid Template ")</script>';
        }
      }
    } else {

      if (isset($_POST['count'])) {
                                                if ($_POST['count'] < 1) {
                                                    $p = 1;
                                                } else {
                                                    $p = $_POST['count'];
                                                }
                                            } else {
                                                $p = 1;
                                            }

                                            if ($p >= $max) {
                                                if ($p == 1) {
                                                    $q = $r = 1;
                                                } else {
                                                    $q = $p - 1;
                                                    $r = $p;
                                                }
                                            } elseif ($p == "1") {
                                                $q = $p;
                                                $r = $p;
                                            } else {
                                                $q = $p - 1;
                                                $r = $p;
                                            }

                                            $s = ($p - 1) * 100;
                                            $t = ($r * 100);

      $qrytransv = "select * from lead_info where status like '" . $_POST['status'] . "' or product like '" . $_POST['product'] . "' or assign_to like '" . $_POST['assign_to'] . "'  and company='" . $_SESSION['company'] . "' limit $s,  50 ";
      $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
      while ($rowre = mysql_fetch_assoc($rstransv)) {
                          $data_user= array(
                                    "name"=> $rowre['person_name'],
                                    "email"=> ""
                                );
                                $data_user_array = array(
                                "phoneNumber"=> $rowre['contact'],
                                "countryCode"=>"+91",
                                "traits"=>$data_user,
                                "tags"=> ["Muds"]
                            );
                          $payload = json_encode($data_user_array);
                          $ch = curl_init('https://api.interakt.ai/v1/public/track/users/');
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
        $data = array(
          'name' => $_REQUEST['temp_id'],
          'languageCode' => 'en',
          "headerValues" => [
            "http://mudserp.co.in//admin/profile_logo/Final%20Muds%20Logo.jpg"
          ],
          'bodyValues' => [
            // $_POST['editor1']
            $rowre['person_name']
          ]
        );
        $dataa = array(
          'countryCode' => '+91',
          'phoneNumber' => '8708114568',
          // 'phoneNumber' => $rowre['contact'],
          'callbackData' => '',
          'type' => 'Template',
          'template' => $data
        );
        $payload = json_encode($dataa);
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
        if ($err) {
          echo "cURL Error #:" . $err;
        } else {
          $array = explode(' ',$response);
              if($array[1] == "false,"){
                echo '<script>alert("Please Valid Template ")</script>';
                $_SESSION['message'] = 'succes';
                  header("Location: select_whatsaap_template.php");
              }

        }
      }

    }


    visited($_SERVER['REMOTE_ADDR'], 'Email Sent', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

  }


}
 
    




  //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
  //---------------------------------------------------------------// 
  /*-------------*/
  include_once("head.php");    /*----------*/
  /*-------------*/
  include_once("header.php");   /*----------*/
  /*-------------*/
  include_once("sidebar.php");   /*----------*/
  //==============================================================// 

?>
