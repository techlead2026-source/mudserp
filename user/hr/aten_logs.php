<?php
include_once('chklogin.php');

$empid = $_POST['empid'];
$date  = $_POST['date'];

$qry_emp = "select biometric_employee_code,serial_no_in,serial_no_out,name from employee where eid ='$empid'";
$rs_emp = mysql_query($qry_emp,$db);
$row_emp = mysql_fetch_assoc($rs_emp);
$bio_code = $row_emp['biometric_employee_code'];
$serial_no_in = $rowre_emp['serial_no_in'];
$serial_no_out = $rowre_emp['serial_no_out'];
$name = $rowre_emp['name'];

$qry = "select * from biometric_attendance_logs 
        where employee_code = '$bio_code' 
        and attendance_date = '$date' and serial_no IN ('$serial_no_in','$serial_no_out') ";

$rs = mysql_query($qry,$db);

$i = 1;

while($row = mysql_fetch_assoc($rs)){
?>
<tr>
    <td><?php echo $i++; ?></td>
    <td><?php echo $row['employee_code']; ?></td>
    <td><?php echo $row['employee_name']; ?></td>
    <td><?php echo $row['log_date']; ?></td>
    <td><?php echo $row['attendance_time']; ?></td>
    <td><?php echo $row['device_name']; ?></td>
</tr>
<?php } ?>