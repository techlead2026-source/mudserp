<?php
include_once('chklogin.php');
if ($val==1)
{


	// $qrytra="select * from tbl_events where added_by='".$_SESSION['user_id']."' ";
 //           	$result = $conn->query($qrytra);
 //           	$data = [];
 //         	 while($row = $result->fetch_assoc()) 
 //        { 
 //            $t = [];
 //            $t['title'] = $row['title'];
 //            $t['start'] = $row['from_date'];
 //            $t['end'] = $row['to_date'];
 //            $data[] = $t;
 //        } 

 //        echo json_encode($data);
              



$id = $_SESSION['user_sno'];
$summary = $_GET['summary'];
$start = $_GET['start'];
$endd = $_GET['end'];
$event_id = $_GET['event_id'];
      // Get api through 
function index($id,$summary,$start,$endd,$event_id){


                        $value = $_SESSION['user_sno'];
                        $curl = curl_init();
                        curl_setopt_array($curl, array(
                          CURLOPT_URL => 'http://wasms2.leadofy.com/google/edit_events.php',
                          CURLOPT_RETURNTRANSFER => true,
                          CURLOPT_ENCODING => '',
                          CURLOPT_MAXREDIRS => 10,
                          CURLOPT_TIMEOUT => 0,
                          CURLOPT_FOLLOWLOCATION => true,
                          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                          CURLOPT_CUSTOMREQUEST => 'POST',
                          CURLOPT_POSTFIELDS => array( 
                                                    "id" => $id,
                                                    "event_id" => $event_id,
                                                   "summary" =>$summary,
                            "start" =>$start,
                            "end" =>$endd,
                            "description" => '',
                                                ),
                          CURLOPT_HTTPHEADER => array(
                            'Cookie: PHPSESSID=9ioj12ehstdd0gd2qohpepno7r'
                          ),
                        ));

                     
$data = curl_exec($curl);

curl_close($curl);

echo $data;


}

$x = index($id,$summary,$start,$endd,$event_id);
// print_r($response);
if (!empty($x)) {
  # code...
}else{
  index($id,$summary,$start,$endd,$event_id);
}


                          // print_r($response);


             
  ?>
<?php
}  
?>