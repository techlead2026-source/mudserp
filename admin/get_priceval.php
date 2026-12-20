<?php
include("config.php"); // DB connection

$script_name = $_POST['script_name'];

 $qry = "SELECT last_pricee FROM script_master_bouns_year WHERE script_namee = '$script_name' LIMIT 1";
$res = mysqli_query($conn, $qry);

if($row = mysqli_fetch_assoc($res)){
    echo $row['last_pricee'];
}else{
    echo '';
}
?>