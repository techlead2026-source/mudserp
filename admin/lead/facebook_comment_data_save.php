<!DOCTYPE html>
<?php
include_once 'chklogin.php';


$lead_id = $_GET['id'];
$comment_id = $_GET['comment_id'];



$delt_query = "delete from lead_fb_comment_chat where lead_id = '".$lead_id."' ";
                            $result = mysql_query($delt_query, $db) or die(mysql_error($db));



$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://graph.facebook.com/v12.0/'.$_GET['comment_id'].'/comments?message=hii&access_token=EAAQ5Qp5y1UQBO5ZBfcUZAS3vGXWIiEhD3UH684SscQQNVATIo1i1So64BxumbYchXi7JgCa1jPrXmCa34ta8CjkiK78ZBAbwkzlSpbfzOcjr1HSZAAJMohDZAnA1pNMkZAAmtueRyFa9fPmDflXmWo0YHvZAlFXUS9dxQA3VqVY2uFDOB4XKKxtGql7rf8pqScc',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_POSTFIELDS => array(),
  CURLOPT_HTTPHEADER => array(
    'Authorization: Bearer EAAQ5Qp5y1UQBO5ZBfcUZAS3vGXWIiEhD3UH684SscQQNVATIo1i1So64BxumbYchXi7JgCa1jPrXmCa34ta8CjkiK78ZBAbwkzlSpbfzOcjr1HSZAAJMohDZAnA1pNMkZAAmtueRyFa9fPmDflXmWo0YHvZAlFXUS9dxQA3VqVY2uFDOB4XKKxtGql7rf8pqScc',
    'Cookie: ps_l=1; ps_n=1; sb=jsunZbvv_TTyfCHuoajqLTCb'
  ),
));

$response = curl_exec($curl);

curl_close($curl);
$result = json_decode($response,true);

// $result =  $result[0];
// print_r($result);
   $data = $result['data'];
// echo $response;
$user_name = "";
 foreach ($data as $key => $value) {
 $side = $value['from']['name'];
                      $message = $value['message'];
                      $cmt_id = $value['id'];
                      $created_time = $value['created_time'];

                      if($side != "Muds Management Private Limited"){

                        $lead_query = "insert into lead_fb_comment_chat set from_name = '".$side."', message_time = '".$created_time."', lead_id = ".$lead_id.",comment_id = '".$cmt_id."' , company_id = '".$_SESSION['company_id']."' , added_by = '".$_SESSION['user_id']."' , date = '".date("Y-m-d")."', time ='".date("H:i:s")."' ,message_from='".$message."' , old_comment_id  ='".$comment_id."'  ";

                      }else{
                        $lead_query = "insert into lead_fb_comment_chat set to_name = '".$side."', message_time = '".$created_time."', lead_id = ".$lead_id.",comment_id = '".$cmt_id."' , company_id = '".$_SESSION['company_id']."' , added_by = '".$_SESSION['user_id']."' , date = '".date("Y-m-d")."', time ='".date("H:i:s")."' ,message_to='".$message."' , old_comment_id  ='".$comment_id."'  ";


                      }

                      print_r($lead_query);
                            $result = mysql_query($lead_query, $db) or die(mysql_error($db));

 }


 print'<script>alert ("Data Save Success !");</script>';
        echo "<script language=javascript>window.location = 'lead_chat_facebook.php?id=".$lead_id."&comment_id=".$_GET['comment_id']." '</script>";  



die;






$lead_query = "Select fb_comment_id from lead_info where sno = '".$lead_id."' ";
$rstransS = mysql_query($lead_query, $db);

$rowtrans = mysql_fetch_array($rstransS);

$comment_id = $rowtrans['fb_comment_id'];




$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://graph.facebook.com/v12.0/'.$comment_id.'/comments',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => 'message='.$message.'&access_token=EAAQ5Qp5y1UQBO5ZBfcUZAS3vGXWIiEhD3UH684SscQQNVATIo1i1So64BxumbYchXi7JgCa1jPrXmCa34ta8CjkiK78ZBAbwkzlSpbfzOcjr1HSZAAJMohDZAnA1pNMkZAAmtueRyFa9fPmDflXmWo0YHvZAlFXUS9dxQA3VqVY2uFDOB4XKKxtGql7rf8pqScc',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/x-www-form-urlencoded',
    'Cookie: ps_l=1; ps_n=1; sb=jsunZbvv_TTyfCHuoajqLTCb'
  ),
));

$response = curl_exec($curl);

curl_close($curl);

// {"id":"889419866532288_1217995466311140"}
 $res = json_decode($response,true);


if($res['error']){

  print'<script>alert ("Something wrong Please try again !");</script>';
        echo "<script language=javascript>window.location = 'lead_chat_facebook.php?id=".$lead_id."&comment_id=".$_GET['comment_id']." '</script>";  
}



// echo $response;
                            $result = $res['id'];
                            
// $lead_query = "insert into lead_fb_comment_chat set lead_id = '".$lead_id.",comment_id = '".$result."',company_id = ".$_SESSION['company_id'].",added_by = ".$_SESSION['user_id']." , date = ".date("Y-m-d").", time =".date("H:i:s")." ,message=".$message." , old_comment_id  =".$fb_comment_id."  ";
// $rstransS = mysql_query($lead_query, $db);



  print'<script>alert ("Reply Success ");</script>';
        echo "<script language=javascript>window.location = 'lead_chat_facebook.php?id=".$lead_id."&comment_id=".$_GET['comment_id']." '</script>";  


die;


$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://graph.facebook.com/v12.0/422974908075161/posts?access_token=EAAQ5Qp5y1UQBO5ZBfcUZAS3vGXWIiEhD3UH684SscQQNVATIo1i1So64BxumbYchXi7JgCa1jPrXmCa34ta8CjkiK78ZBAbwkzlSpbfzOcjr1HSZAAJMohDZAnA1pNMkZAAmtueRyFa9fPmDflXmWo0YHvZAlFXUS9dxQA3VqVY2uFDOB4XKKxtGql7rf8pqScc',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_HTTPHEADER => array(
    'Cookie: ps_l=1; ps_n=1; sb=jsunZbvv_TTyfCHuoajqLTCb'
  ),
));

$response = curl_exec($curl);

curl_close($curl);
$response = json_decode($response);


$res = $response->data[0];


while ($response = $res) {

    $post_id  = $response->id;

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://graph.facebook.com/v12.0/'.$post_id.'/comments?access_token=EAAQ5Qp5y1UQBO5ZBfcUZAS3vGXWIiEhD3UH684SscQQNVATIo1i1So64BxumbYchXi7JgCa1jPrXmCa34ta8CjkiK78ZBAbwkzlSpbfzOcjr1HSZAAJMohDZAnA1pNMkZAAmtueRyFa9fPmDflXmWo0YHvZAlFXUS9dxQA3VqVY2uFDOB4XKKxtGql7rf8pqScc',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_HTTPHEADER => array(
    'Cookie: ps_l=1; ps_n=1; sb=jsunZbvv_TTyfCHuoajqLTCb'
  ),
));

$response = curl_exec($curl);

curl_close($curl);
$response = json_decode($response);
// echo $post_id;
$get_data = $response->data;


foreach ($get_data as $key => $value) {

    $get_comment = $value->message;
    $comment_id = $value->id;

    // print_r($comment_id);

    
    $select_query = "Select sno from lead_info where fb_comment_id = '".$comment_id."' " ;   
    $result = mysql_query($select_query, $db) or die(mysql_error($db));
    $rowre = mysql_fetch_assoc($result);

    if($rowre == '' ){

    $query_insert = "insert into lead_info set remark = '".$get_comment."', fb_comment_id = '".$comment_id."' ,date = '".date('Y-m-d')."', company = '".$_SESSION['company']."' , source = 'Facebook Comment' ";
      $result = mysql_query($query_insert, $db) or die(mysql_error($db));
  }
    // die;
}
// echo $response;

die;

}






?>
