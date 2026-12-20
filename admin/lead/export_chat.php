<?php
     include_once('chklogin.php');
     if ($val==1)
     {
require_once('../config.php');

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
 $qrylead="select a.sno, a.lead_id,a.user_id as emp_id,b.person_name,b.product,u.name,a.date, a.comment, a.company, a.recording_url from lead_logs_trans a join lead_info b on b.sno = a.lead_id INNER JOIN user u on a.user_id = u.userid and a.lead_id='".$_REQUEST['export_chat']."' and a.company='".$_SESSION['company']."' $aaa_c order by a.sno desc";
         
        $rslead = mysqli_query($conn,$qrylead) or die (mysqli_error($conn));
        $chat_logs='';
        while($info = mysqli_fetch_assoc( $rslead )) 	
            {

                $date = date('h:i:sa d-m-Y', strtotime($info['date']));
                $chat_logs .="<b>Lead ID: ".$info['lead_id'].", Tracking ID: ".$info['sno'].", Sales Person: ".display_usernamebyuserid($info['name']).", "
                        . "Customer: ".$info['person_name'].", For: ".$info['product'].", Time: ".$date."</b><br><b>Comment:</b> ".$info['comment'];
                
                // if(!empty($info['recording_url'])){
                    // $chat_logs .="<audio controls style='height: 10px;'>
                            // <source src=". $info['recording_url'] ." type='audio/ogg'>
                            // <source src=". $row['recording_url'] ." type='audio/mpeg'>
                            // <source src=". $row['recording_url'] ." type='audio/wav'>
                            // Your browser does not support the audio element.
                        // </audio>";
                // }  
                $chat_logs .="<br><br>";    
                
            
	
            } 


$Use_Title = 1;
$now_date = DATE('m-d-Y H:i');
$title = "All Chat Logs";

   $file_type = "text/plain";
 $file_ending = "txt";
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=All Chat Logs .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php

echo $_SESSION['company']."\r\n";
echo "\t\t\t".$title."\r\n";
$chat_logs = str_replace("<br>","\r\n",$chat_logs);
$chat_logs = str_replace("<b>","",$chat_logs);
$chat_logs = str_replace("</b>","",$chat_logs);
echo $chat_logs;


?>



<?php
}
?>