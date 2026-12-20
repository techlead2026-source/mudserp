<!DOCTYPE html>
<?php
include_once('chklogin.php');

if ($val == 1)
{
    /*
    |--------------------------------------------------------------------------
    | GET VALUES
    |--------------------------------------------------------------------------
    */

    $empid = isset($_GET['emp_code']) ? trim($_GET['emp_code']) : '';
    $date  = isset($_GET['s_date']) ? trim($_GET['s_date']) : '';


    /*
    |--------------------------------------------------------------------------
    | DEFAULT VALUES
    |--------------------------------------------------------------------------
    */

    $name       = '';
    $ivr_mobile = '';

    $total_calls          = 0;
    $total_answered_calls = 0;
    $total_missed_calls   = 0;
    $total_duration       = 0;
    $total_talk_time      = '00:00:00';


    /*
    |--------------------------------------------------------------------------
    | GET EMPLOYEE NAME
    |--------------------------------------------------------------------------
    */

    $qry_emp = "
        SELECT name
        FROM employee
        WHERE eid = '".$empid."'
        LIMIT 1
    ";

    $rs_emp = mysqli_query($conn, $qry_emp);

    if ($rs_emp && mysqli_num_rows($rs_emp) > 0)
    {
        $row_emp = mysqli_fetch_assoc($rs_emp);
        $name = $row_emp['name'];
    }


    /*
    |--------------------------------------------------------------------------
    | GET EMPLOYEE IVR MOBILE
    |--------------------------------------------------------------------------
    */

    $qry_user = "
        SELECT ivr_mobile
        FROM user
        WHERE userid = '".$empid."'
        LIMIT 1
    ";

    $rs_user = mysqli_query($conn, $qry_user);

    if ($rs_user && mysqli_num_rows($rs_user) > 0)
    {
        $row_user = mysqli_fetch_assoc($rs_user);

        $ivr_mobile = !empty($row_user['ivr_mobile'])
                    ? trim($row_user['ivr_mobile'])
                    : '';
    }


    /*
    |--------------------------------------------------------------------------
    | GET SUMMARY
    |--------------------------------------------------------------------------
    */

    if (!empty($ivr_mobile))
    {
        $qry_summary = "
            SELECT

                COUNT(*) AS total_calls,

                SUM(
                    CASE
                        WHEN call_status = 'answered'
                        THEN 1
                        ELSE 0
                    END
                ) AS answered_calls,

                SUM(
                    CASE
                        WHEN call_status = 'missed'
                        THEN 1
                        ELSE 0
                    END
                ) AS missed_calls,

                SUM(
                    CASE
                        WHEN call_status = 'answered'
                        THEN duration
                        ELSE 0
                    END
                ) AS total_duration

            FROM tbl_tata_ivr

            WHERE
                (
                    test = '".$ivr_mobile."'
                    OR exective_no = '".$ivr_mobile."'
                )

                AND company_id = '527'

                AND DATE(test_date) = '".$date."'
        ";

        $rs_summary = mysqli_query($conn, $qry_summary);

        if ($rs_summary)
        {
            $row_summary = mysqli_fetch_assoc($rs_summary);

            $total_calls = !empty($row_summary['total_calls'])
                         ? (int)$row_summary['total_calls']
                         : 0;

            $total_answered_calls = !empty($row_summary['answered_calls'])
                                  ? (int)$row_summary['answered_calls']
                                  : 0;

            $total_missed_calls = !empty($row_summary['missed_calls'])
                                ? (int)$row_summary['missed_calls']
                                : 0;

            $total_duration = !empty($row_summary['total_duration'])
                            ? (int)$row_summary['total_duration']
                            : 0;


            /*
            |--------------------------------------------------------------------------
            | TOTAL ANSWERED DURATION -> HH:MM:SS
            |--------------------------------------------------------------------------
            */

            $hours = floor($total_duration / 3600);

            $minutes = floor(
                ($total_duration % 3600) / 60
            );

            $seconds = $total_duration % 60;

            $total_talk_time = sprintf(
                '%02d:%02d:%02d',
                $hours,
                $minutes,
                $seconds
            );
        }
    }

?>

<style>
    .talk-summary {
        margin-bottom: 15px;
    }

    .talk-summary-box {
        display: inline-block;
        min-width: 150px;
        padding: 10px 15px;
        margin-right: 8px;
        margin-bottom: 8px;
        border: 1px solid #ddd;
        background: #f8f8f8;
        border-radius: 4px;
        vertical-align: top;
    }

    .talk-summary-label {
        display: block;
        font-size: 12px;
        color: #666;
        margin-bottom: 3px;
    }

    .talk-summary-value {
        font-size: 17px;
        font-weight: 600;
        color: #333;
    }

    .talk-employee-info {
        margin-bottom: 15px;
        padding: 10px 15px;
        background: #f7f7f7;
        border: 1px solid #ddd;
    }

    .talk-log-table {
        font-size: 13px;
    }

    .talk-log-table th {
        white-space: nowrap;
    }

    .status-answered {
        color: #198754;
        font-weight: 600;
    }

    .status-missed {
        color: #d9534f;
        font-weight: 600;
    }
</style>


<div class="modal-header buk-bg">

    <button type="button"
            class="close"
            data-dismiss="modal"
            aria-label="Close">

        <span aria-hidden="true">&times;</span>

    </button>

    <h4 class="modal-title" id="talkTimeLogsLabel">

        Talk Time Logs -
        <?php echo htmlspecialchars($empid); ?>

    </h4>

</div>


<div class="modal-body">


    <!-- ==========================================================
         EMPLOYEE INFORMATION
    =========================================================== -->

    <div class="talk-employee-info">

        <strong>Employee:</strong>
        <?php echo htmlspecialchars($name); ?>

        &nbsp;&nbsp; | &nbsp;&nbsp;

        <strong>Employee Code:</strong>
        <?php echo htmlspecialchars($empid); ?>

        &nbsp;&nbsp; | &nbsp;&nbsp;

        <strong>IVR Mobile:</strong>
        <?php echo !empty($ivr_mobile) ? htmlspecialchars($ivr_mobile) : '-'; ?>

        &nbsp;&nbsp; | &nbsp;&nbsp;

        <strong>Date:</strong>
        <?php echo htmlspecialchars($date); ?>

    </div>


    <!-- ==========================================================
         SUMMARY
    =========================================================== -->

    <div class="talk-summary">


        <div class="talk-summary-box">

            <span class="talk-summary-label">
                Total Calls
            </span>

            <span class="talk-summary-value">
                <?php echo $total_calls; ?>
            </span>

        </div>


        <div class="talk-summary-box">

            <span class="talk-summary-label">
                Answered Calls
            </span>

            <span class="talk-summary-value">
                <?php echo $total_answered_calls; ?>
            </span>

        </div>


        <div class="talk-summary-box">

            <span class="talk-summary-label">
                Missed Calls
            </span>

            <span class="talk-summary-value">
                <?php echo $total_missed_calls; ?>
            </span>

        </div>


        <div class="talk-summary-box">

            <span class="talk-summary-label">
                Answered Talk Time
            </span>

            <span class="talk-summary-value">
                <?php echo $total_talk_time; ?>
            </span>

        </div>


    </div>


    <!-- ==========================================================
         NO IVR MOBILE
    =========================================================== -->

    <?php if (empty($ivr_mobile)) { ?>

        <div class="alert alert-warning">

            IVR mobile number is not configured for this employee.

        </div>

    <?php } else { ?>


        <!-- ======================================================
             CALL LOG TABLE
        ======================================================= -->

        <div style="overflow-x:auto;">

            <table border="1"
                   class="table table-bordered table-hover talk-log-table">

                <thead>

                    <tr>

                        <th>S.No.</th>

                        <th>Call Date</th>

                        <th>Call Time</th>

                        <th>IVR Number</th>

                        <th>Other Number</th>

                        <th>Direction</th>

                        <th>Status</th>

                        <th>Duration (Sec)</th>

                        <th>Duration</th>

                    </tr>

                </thead>


                <tbody>

                <?php

                /*
                |--------------------------------------------------------------------------
                | GET ALL CALL LOGS
                |--------------------------------------------------------------------------
                */

                $qry_logs = "
                    SELECT *
                    FROM tbl_tata_ivr

                    WHERE
                        (
                            test = '".$ivr_mobile."'
                            OR exective_no = '".$ivr_mobile."'
                        )

                        AND company_id = '527'

                        AND DATE(test_date) = '".$date."'

                    ORDER BY test_date ASC
                ";

                $rs_logs = mysqli_query($conn, $qry_logs);

                $i = 1;


                if ($rs_logs && mysqli_num_rows($rs_logs) > 0)
                {
                    while ($row_log = mysqli_fetch_assoc($rs_logs))
                    {
                        /*
                        |--------------------------------------------------------------------------
                        | Duration
                        |--------------------------------------------------------------------------
                        */

                        $duration = !empty($row_log['duration'])
                                  ? (int)$row_log['duration']
                                  : 0;


                        $d_hours = floor($duration / 3600);

                        $d_minutes = floor(
                            ($duration % 3600) / 60
                        );

                        $d_seconds = $duration % 60;


                        $formatted_duration = sprintf(
                            '%02d:%02d:%02d',
                            $d_hours,
                            $d_minutes,
                            $d_seconds
                        );


                        /*
                        |--------------------------------------------------------------------------
                        | Status CSS
                        |--------------------------------------------------------------------------
                        */

                        $status_class = '';

                        if ($row_log['call_status'] == 'answered')
                        {
                            $status_class = 'status-answered';
                        }
                        else if ($row_log['call_status'] == 'missed')
                        {
                            $status_class = 'status-missed';
                        }


                        /*
                        |--------------------------------------------------------------------------
                        | OTHER NUMBER
                        |--------------------------------------------------------------------------
                        |
                        | Employee ka IVR number test me hai to exective_no show karo.
                        | Employee exective_no me hai to test show karo.
                        |
                        */

                        $other_number = '';

                        if ($row_log['test'] == $ivr_mobile)
                        {
                            $other_number = $row_log['exective_no'];
                        }
                        else
                        {
                            $other_number = $row_log['test'];
                        }

                ?>

                    <tr>

                        <td>
                            <?php echo $i++; ?>
                        </td>


                        <td>
                            <?php
                            echo !empty($row_log['test_date'])
                               ? date('d-m-Y', strtotime($row_log['test_date']))
                               : '-';
                            ?>
                        </td>


                        <td>
                            <?php
                            echo !empty($row_log['test_date'])
                               ? date('h:i:s A', strtotime($row_log['test_date']))
                               : '-';
                            ?>
                        </td>


                        <td>
                            <?php echo htmlspecialchars($ivr_mobile); ?>
                        </td>


                        <td>
                            <?php
                            echo !empty($other_number)
                               ? htmlspecialchars($other_number)
                               : '-';
                            ?>
                        </td>


                        <td>
                            <?php
                            echo !empty($row_log['direction'])
                               ? ucfirst(htmlspecialchars($row_log['direction']))
                               : '-';
                            ?>
                        </td>


                        <td class="<?php echo $status_class; ?>">

                            <?php
                            echo !empty($row_log['call_status'])
                               ? ucfirst(htmlspecialchars($row_log['call_status']))
                               : '-';
                            ?>

                        </td>


                        <td>
                            <?php echo $duration; ?>
                        </td>


                        <td>
                            <?php echo $formatted_duration; ?>
                        </td>

                    </tr>

                <?php

                    }
                }
                else
                {

                ?>

                    <tr>

                        <td colspan="9"
                            style="text-align:center; padding:20px;">

                            No call logs found for this employee on
                            <?php echo htmlspecialchars($date); ?>.

                        </td>

                    </tr>

                <?php
                }

                ?>

                </tbody>

            </table>

        </div>

    <?php } ?>


</div>


<?php
}
?>