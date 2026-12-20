<?php
include_once('chklogin.php');
if ($val==1)
{



$event_id = $_GET['event_id'];

function index(){


$id = $_SESSION['user_sno'];
$event_id = $_GET['event_id'];
$taskListId = $_GET['taskListId'];
// $id = 7;

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'http://wasms2.leadofy.com/google/task_delete_google.php?id='.$id.'&event_id='.$event_id.'&taskListId='.$taskListId.'',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_HTTPHEADER => array(
    'Cookie: PHPSESSID=j5pbmcrm3cel8hmrga78qdak0r'
  ),
));

$data = curl_exec($curl);

curl_close($curl);

echo $data;


}

$x = index();
// print_r($response);
if (!empty($x)) {
  # code...
}else{
  index();
}








             
  ?>
<?php
}  
?>