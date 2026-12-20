

<!DOCTYPE html>
<?php

include_once('chklogin.php');
ignore_user_abort(true);

print_r($_SESSION);

  //visited($_SERVER['REMOTE_ADDR'], 'Visited:Send email Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
  
      $qrytransv = "select * from tbl_whatsaap_bulk_msg_send_check where id = 40850  LIMIT 0, 100";
      $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
      while ($rowre = mysql_fetch_assoc($rstransv)) {

        


          $qry1="update tbl_whatsaap_bulk_msg_send_check set status='1'  where  id='".$rowre['id']."' ";
           $rsqry1 = mysql_query($qry1,$db) or die(mysql_error($db));


          // $qrytransvv = "select * from lead_info where sno = '" . $rowre['lead_info_id'] . "' and company_id = '".$rowre['company_id']."' ";
          $qrytransvv = "select * from lead_info where sno = '" . $rowre['lead_info_id'] . "'";
      $rstransvv = mysql_query($qrytransvv, $db) or die(mysql_error($db));
      $get_user = mysql_fetch_assoc($rstransvv);


     


        $data = array(
          'name' => $rowre['temp_id'],
          'languageCode' => 'en',
          "headerValues" => [
            // "http://mudserp.co.in//admin/profile_logo/Final%20Muds%20Logo.jpg"
			$rowre['file']
          ], 
          'bodyValues' => [
           $rowre['message']
          ]
        );
        $data = array(
          'countryCode' => '+91',
          // 'phoneNumber' => '8708114568',
          'phoneNumber' => $get_user['contact'],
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
 

                          $d= array(
                                    "name"=> $rowre['person_name'],
                                    "email"=> ""
                                );
                                $dat = array(
                                "phoneNumber"=> $rowre['contact'],
                                "countryCode"=>"+91",
                                "traits"=>$d,
                                "tags"=> ["Muds"]
                            );

                          $payload = json_encode($dat);

                          $ch = curl_init('https://api.interakt.ai/v1/public/track/users/');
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
							print_r($response);
							print_r($err);
							die;
                      }
    



 
    





?>
 