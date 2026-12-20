<?php
require_once('../config.php');

$id = $_POST['id'];
$percentage = $_POST['percentage_below'];

$query = "UPDATE team_incentive 
          SET incentive_percentage_below='$percentage' 
          WHERE id='$id'";

if(mysqli_query($conn, $query)){
    echo "success";
} else {
    echo "error";
}
?>