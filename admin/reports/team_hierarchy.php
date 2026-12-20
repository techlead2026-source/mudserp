<?php
include_once('chklogin.php');


$user_sno = $_GET['user_sno'];
$month    = $_GET['month'];
$year     = $_GET['year'];





function showHierarchy($manager_sno, $month, $year, $conn, $level = 1)
{
$qry = "
SELECT
    tm.*,
    u.sno,
    u.userid,
    u.display_username
FROM team_management tm
LEFT JOIN user u
    ON u.userid = tm.userid
WHERE tm.reporting_manager = '$manager_sno'
AND tm.month = '$month'
AND tm.year = '$year'
ORDER BY tm.reporting_level DESC
";
	
	// echo "<pre>";
// echo $qry;
// echo "</pre>";

$rs = mysqli_query($conn,$qry);

//echo "Rows : ".mysqli_num_rows($rs)."<br>";

    $rs = mysqli_query($conn, $qry);

    while($row = mysqli_fetch_assoc($rs))
    {

        if($level == 1)
        {
            $bg = '#dbeafe';
            $badge = '<span class="label label-primary">Direct Report</span>';
            $icon = '🔵';
        }
        elseif($level == 2)
        {
            $bg = '#dcfce7';
            $badge = '<span class="label label-success">Indirect Report</span>';
            $icon = '🟢';
        }
        elseif($level == 3)
        {
            $bg = '#fef3c7';
            $badge = '<span class="label label-warning">Indirect Report</span>';
            $icon = '🟠';
        }
        else
        {
            $bg = '#fee2e2';
            $badge = '<span class="label label-danger">Deep Hierarchy</span>';
            $icon = '🔴';
        }
        ?>

        <tr style="background:<?php echo $bg;?>;">

            <td>

                <?php

                echo str_repeat(
                    '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;',
                    $level
                );

                echo $icon . ' ';
                echo $row['display_username'];

                ?>

            </td>

            <td>
                <?php echo $row['userid']; ?>
            </td>

            <td>
                L<?php echo $row['user_level']; ?>
            </td>

            <td>
                L<?php echo $row['reporting_level']; ?>
            </td>

            <td>
                <?php echo $badge; ?>
            </td>

        </tr>

        <?php

        showHierarchy(
            $row['sno'],
            $month,
            $year,
            $conn,
            $level + 1
        );
    }
}

$qry_root = "
SELECT *
FROM user
WHERE sno='$user_sno'
";

$rs_root = mysqli_query($conn,$qry_root);
$row_root = mysqli_fetch_assoc($rs_root);
?>

<!DOCTYPE html>
<html>
<head>

<title>Team Hierarchy</title>

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

<style>

.hierarchy-box{
    background:#ffffff;
    padding:20px;
    border-radius:10px;
    box-shadow:0px 0px 10px rgba(0,0,0,.1);
}

.root-card{
    background:#4f46e5;
    color:#fff;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
}

.legend-box{
    background:#f8fafc;
    border:1px solid #ddd;
    padding:15px;
    margin-bottom:15px;
    border-radius:10px;
}

.table>tbody>tr>td{
    vertical-align:middle !important;
}

</style>

</head>

<body>

<div class="container-fluid">

    <div class="row">

        <div class="col-md-12">

            <h2>
                Team Hierarchy View
            </h2>

            <div class="root-card">

                <h3 style="margin:0;">
                    👑 <?php echo $row_root['display_username']; ?>
                </h3>

                <br>

                <b>User ID :</b>
                <?php echo $row_root['userid']; ?>

            </div>

            <div class="legend-box">

                <b>Legend :</b>

                <br><br>

                🔵 Direct Report

                <br>

                🟢 Level 2

                <br>

                🟠 Level 3

                <br>

                🔴 Deep Hierarchy

            </div>

            <div class="hierarchy-box">

                <table class="table table-bordered table-hover">

                    <thead>

                    <tr style="background:#1e3a8a;color:#fff;">

                        <th width="40%">
                            Employee Name
                        </th>

                        <th>
                            User ID
                        </th>

                        <th>
                            User Level
                        </th>

                        <th>
                            Reporting Level
                        </th>

                        <th>
                            Relation
                        </th>

                    </tr>

                    </thead>

                    <tbody>

                    <tr style="background:#ede9fe;font-weight:bold;">

                        <td>
                            👑 <?php echo $row_root['display_username']; ?>
                            (ROOT)
                        </td>

                        <td>
                            <?php echo $row_root['userid']; ?>
                        </td>

                        <td>
                            L<?php echo $row_root['user_level']; ?>
                        </td>

                        <td>
                            -
                        </td>

                        <td>
                            <span class="label label-info">
                                Root User
                            </span>
                        </td>

                    </tr>

                    <?php

                    showHierarchy(
                        $user_sno,
                        $month,
                        $year,
                        $conn,
                        1
                    );

                    ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>