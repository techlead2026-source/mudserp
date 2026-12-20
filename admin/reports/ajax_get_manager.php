<?php
include_once('chklogin.php');

$level = $_GET['q'];
$month = (int)$_GET['month'];
$year  = (int)$_GET['year'];
$selected = $_GET['selected'];

$options = '<option value="">Select Reporting Manager</option>';


if($level == '7')
{
    $qry = "
    SELECT sno, userid, display_username
    FROM user
    WHERE company_id='".$_SESSION['company_id']."'
    AND LOWER(user_status)='active'
    AND LOWER(level)='admin'
    ORDER BY display_username
    ";

    $rs = mysqli_query($conn,$qry);

    while($row = mysqli_fetch_assoc($rs))
    {
      
       $sel = ($row['sno'] == $selected) ? 'selected="selected"' : '';

        $options .= '<option value="'.$row['sno'].'" '.$sel.'>'
                  .$row['display_username']
                  .' ('.$row['userid'].')'
                  .'</option>';
    }
}
else
{
   $qry_team = "
SELECT
    tm.user_sno,
    u.userid,
    u.display_username
FROM team_management tm
INNER JOIN user u
    ON u.sno = tm.user_sno
WHERE tm.user_level='$level'
AND tm.month='$month'
AND tm.year='$year'
";

    $rs_team = mysqli_query($conn,$qry_team);

   while($row_team = mysqli_fetch_assoc($rs_team))
{
 $sel = ($row_team['user_sno'] == $selected) ? 'selected="selected"' : '';

        $options .= '<option value="'.$row_team['user_sno'].'" '.$sel.'>'
                  .$row_team['display_username']
                  .' ('.$row_team['userid'].')'
                  .'</option>';
}
}

echo $options;
?>