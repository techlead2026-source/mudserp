<?php
//echo "string"; die;
include_once "../config.php";

if (date('j') != 8) {
    exit("This script can only be executed on the 8th day of the month.");
}

$query = "UPDATE user
          SET reset_pwd = '1'
          WHERE company_id = '527'
          AND userid NOT IN (
              'borgcst1',
              'Borg Team',
              'Manish Gupta',
              'K P SINGH',
              'MMPL',
              'Dummy User',
              'techteam2',
              'cstuser',
              'borgcst'
          )";

if(mysqli_query($conn, $query)){
    echo "Reset password status updated successfully.";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>