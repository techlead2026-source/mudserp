<?php 
include_once('../config.php');

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

$today = date('Y-m-d');

$qry = "SELECT u.name,u.display_username, u.userid, e.name, e.status,u.user_status
        FROM user u
        INNER JOIN employee e ON u.userid = e.eid
        WHERE u.company = 'Muds Management Private Limited'
        AND e.company = 'Muds Management Private Limited'
        AND (e.status = 'Resigned' OR e.status = 'Terminated')
        AND u.user_status = 'active'
        AND e.reg_date < '$today'";

$rs = mysql_query($qry) or die(mysql_error());
?>


<table border="1" cellpadding="10" cellspacing="0" width="100%">
    
    <tr>
        <th>S.No</th>
        <th>Display Username</th>
        <th>User ID</th>
        <th>Employee Name</th>
        <th>User Status</th>
        <th>Status</th>
    </tr>

<?php

$i = 1;
$updated_count = 0;


while($row = mysql_fetch_assoc($rs)){
	
	 $qry1 = "UPDATE user 
             SET user_status='inactive'
             WHERE company='Muds Management Private Limited'
             AND userid='".$row['userid']."'
             AND user_status='active'";

    echo $qry1."<br>";

    // $update_rs = mysql_query($qry1) or die(mysql_error());

    // Count updated rows
    if(mysql_affected_rows() > 0){
        $updated_count++;
    }

?>

    <tr>
        <td><?php echo $i++; ?></td>
        <td><?php echo $row['display_username']; ?></td>
        <td><?php echo $row['userid']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['user_status']; ?></td>
        <td><?php echo $row['status']; ?></td>
    </tr>

<?php } ?>

</table>

<h3>Total Users Updated: <?php echo $updated_count; ?></h3>