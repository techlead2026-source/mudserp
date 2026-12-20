<?php
   include_once('chklogin.php');
     if ($val==1)
     {

$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Customer Details";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Email_history .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php



$company= $_SESSION['company_id'];




    // Set s_date to the first day of the current month if not provided
    if (isset($_GET['s_date']) && !empty($_GET['s_date'])) {
        $s_date = date('Y-m-d', strtotime($_GET['s_date']));
    } else {
        $s_date = date('Y-m-01');
    }

    // Set e_date to the current date if not provided
    if (isset($_GET['e_date']) && !empty($_GET['e_date'])) {
        $e_date = date('Y-m-d', strtotime($_GET['e_date']));
    } else {
        $e_date = date('Y-m-d');
    }

    // Calculate the range of dates
    $start_date = new DateTime($s_date);
    $end_date = new DateTime($e_date);
    $end_date->modify('+1 day'); // Include the end date in the range
    $interval = new DateInterval('P1D');
    $date_range = new DatePeriod($start_date, $interval, $end_date);

    // Get distinct mail types
    $qryMailTypes = "SELECT DISTINCT type FROM mudsborg_email_history.email_history WHERE company_id='$company'";
    $resultMailTypes = mysql_query($qryMailTypes, $db) or die(mysql_error($db));

    if (mysql_num_rows($resultMailTypes) > 0) {
        // Print dynamic header
        echo "Mail Type";
        foreach ($date_range as $date) {
            echo "\t" . $date->format('j F Y');
        }
        echo "\n";

        while ($rowMailType = mysql_fetch_assoc($resultMailTypes)) {
            $mailType = $rowMailType['type'];
            echo "$mailType";

            foreach ($date_range as $date) {
                // Format the current date for the day in the loop
                $currentDate = $date->format('Y-m-d');

                // Query to count emails for the current mail type and date
                $qryCount = "SELECT COUNT(*) AS count FROM mudsborg_email_history.email_history WHERE company_id='$company' AND type='$mailType' AND DATE(date) = '$currentDate'";
                $resultCount = mysql_query($qryCount, $db) or die(mysql_error($db));
                $rowCount = mysql_fetch_array($resultCount);

                // Print the count for the current date
                echo "\t" . $rowCount['count'];
            }

            echo "\n";
        }
    } else {
        echo "No mail types found for the specified company.";
    }
		 
		 
		 






}
