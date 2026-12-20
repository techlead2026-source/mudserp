<?php
include_once('../config.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);
$qry = "SELECT sno, userid, password, user_status, company_id, level
        FROM user
        WHERE userid!='' and company_id='527'";

$rs = mysql_query($qry, $db);

while($row = mysql_fetch_assoc($rs))
{
    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => "http://rosapp.mudserp.co.in/admin/muds_user_update.php",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query(array(
		'sno' => $row['sno'],
            'userid'      => $row['userid'],
            'password'    => $row['password'],
            'company_id'  => $row['company_id'],
            'level'       => $row['level'],
            'user_status' => $row['user_status']
        )),
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/x-www-form-urlencoded'
        )
    ));

    $response = curl_exec($curl);
	
	echo "<pre>";
var_dump($response);
echo "</pre>";

    if(curl_errno($curl))
    {
        echo $row['userid']." => CURL ERROR : ".curl_error($curl)."<br>";
    }
    else
    {
        echo $row['userid']." => ".$response."<br>";
    }

    curl_close($curl);
}
?>