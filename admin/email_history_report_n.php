<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 mysql_* compat */
include_once('chklogin.php');
if ($val == 1) {
	// Turn on error reporting
error_reporting(E_ALL);

// Display errors on the page (good for development)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

	$db = $GLOBALS['db'];	
    visited($_SERVER['REMOTE_ADDR'], 'Visited Main Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 

    $tday = date("Y-m-d");
    $yday = date("Y-m-d", strtotime("-1 days"));

    // Database connection using PDO (recommended over mysql_query)
    // try {
        // $db = new PDO("mysql:host=localhost;dbname=your_db_name", "username", "password");
        // $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // } catch (PDOException $e) {
        // die("Connection failed: " . $e->getMessage());
    // }

    //-------------------------------------------------------//
    //************** Combined Service Category & UOM List ******************//  
    //-------------------------------------------------------//
    $qry = "SELECT c.name as category_name, u.name as uom_name 
            FROM pr_category c 
            JOIN pr_uom u ON c.company_id = u.company_id 
            WHERE c.company_id = :company_id";
    
    $stmt = $db->prepare($qry);
    $stmt->execute([':company_id' => $_SESSION['company_id']]);

    $cat = '<option value="">Select any category</option>';
    $uom = '<option value="">Select any uom</option>';
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $cat .= '<option value="' . $row['category_name'] . '">' . $row['category_name'] . '</option>';
        $uom .= '<option value="' . $row['uom_name'] . '">' . $row['uom_name'] . '</option>';
    }

    //-------------------------------------------------------//
    //--------- HEAD, HEADER, & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    include_once("head.php");
    include_once("header.php");
    include_once("sidebar.php");
?>
<style>
.new-uom {
    width: 25px;
    height: 25px;
    line-height: 25px;
    text-align: center;
    display: inline-block;
}

.add-new_uom {
    display: none;
}
</style>

<!----------------------- Start: Your Page Content ----------------------->

<div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Email Report</li>
        </ol>
    </section>

    <section class="content-header">
        <h1>Email Report</h1>
        <ul class="nav navbar-nav navbar-right">
            <li>
                <form class="form-inline" method="get" action="email_history_report.php?p=1" style="float:right; padding-right:30px;">
                    <div class="form-group">
                        <select class="form-control" name="month" style="width:260px;">
                            <option va>Select Month</option>
                            <option value="01">January</option>
                            <option value="02">February</option>
                            <option value="03">March</option>
                            <option value="04">April</option>
                            <option value="05">May</option>
                            <option value="06">June</option>
                            <option value="07">July</option>
                            <option value="08">August</option>
                            <option value="09">September</option>
                            <option value="10">October</option>
                            <option value="11">November</option>
                            <option value="12">December</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <button class="btn blue" type="submit" name="c_search">Search</button>
                    </div>
                </form>
            </li>   
        </ul>
    </section>

    <section class="ser-list">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                        <div class="portlet-title">
                            <div class="caption pull-left">
                                <i class="fa fa-cogs"></i>Email Report
                            </div>
                            <div class="tools pull-right">
                                <a title="" href="javascript:;" class="reload">
                                    <i class="fa fa-refresh"></i>
                                </a>
                            </div>
                        </div>
                        <div class="portlet-body" style="display: block;">
                            <div class="table-scrollable">

<?php
$company = $_SESSION['company_id'];
$year = date('Y');

if (!empty($_GET['month'])) {
    $month = $_GET['month'];
    $s_date = date('Y-m-01', strtotime("$year-$month-01"));
    $e_date = date('Y-m-t', strtotime("$year-$month-01"));
} else {
    $s_date = date('Y-m-01');
    $e_date = date('Y-m-d');
}

// Query email history with optimized pagination
$start_date = new DateTime($s_date);
$end_date = new DateTime($e_date);
$end_date->modify('+1 day');
$interval = new DateInterval('P1D');
$date_range = new DatePeriod($start_date, $interval, $end_date);

$qryMailTypes = "SELECT DISTINCT type FROM mudsborg_email_history.email_history WHERE type != 'Demo1' AND type != 'INFORMATION ABOUT HOLIDAY' LIMIT 50";
$stmtMailTypes = $db->prepare($qryMailTypes);
$stmtMailTypes->execute();

if ($stmtMailTypes->rowCount() > 0) {
    echo "<table class='table table-bordered table-hover' style='white-space:nowrap;'><tr><th>Mail Type</th>";
    foreach ($date_range as $date) {
        echo "<th>" . $date->format('j M Y') . "</th>";
    }
    echo "</tr>";

    $totalCounts = [];

    while ($rowMailType = $stmtMailTypes->fetch(PDO::FETCH_ASSOC)) {
        $mailType = $rowMailType['type'];
        echo "<tr><td>$mailType</td>";

        foreach ($date_range as $date) {
            $currentDate = $date->format('Y-m-d');

            $qryCount = "SELECT COUNT(*) AS count FROM mudsborg_email_history.email_history WHERE type = :type AND DATE(date) = :current_date";
            $stmtCount = $db->prepare($qryCount);
            $stmtCount->execute([':type' => $mailType, ':current_date' => $currentDate]);
            $rowCount = $stmtCount->fetch(PDO::FETCH_ASSOC);

            echo "<td>" . $rowCount['count'] . "</td>";

            if (!isset($totalCounts[$currentDate])) {
                $totalCounts[$currentDate] = 0;
            }
            $totalCounts[$currentDate] += $rowCount['count'];
        }
        echo "</tr>";
    }

    // Print total counts
    echo "<tr><td>Total Count</td>";
    foreach ($date_range as $date) {
        $currentDate = $date->format('Y-m-d');
        echo "<td>" . $totalCounts[$currentDate] . "</td>";
    }
    echo "</tr></table>";
} else {
    echo "No mail types found for the specified company.";
}
?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content-header">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-default no-border-radius">
                    <div class="box-header ui-sortable-handle">
                        <h3 class="box-title">User Guidelines:</h3>
                    </div>
                    <div class="box-body">
                        1. Based on nature of business, Enterprise can define either products or services or both.
                        <br>2. Select the defined category & name the Service belonging to the same.
                        <br>3. Brief description & features of Service is needed to generate quote/proposal to share with prospects.
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<script src="js/servicesScript.js"></script>
<?php include_once("footer.php"); } ?>

<script type="text/javascript">
$(document).ready(function() {
    $(".new-cat").click(function() {
        $(".add-new").show();
    });

    $(".new-uom").click(function() {
        $(".add-new_uom").show();
    });

    $('#n_cat').keyup(function() {
        $("select#category > option:first").prop('selected', 'selected');
    });

    $("#category").on('change', function() {
        if ($(this).val() != "") {
            $('#n_cat').val("");
            $(".add-new").hide();
        }
    });

    $('#n_uom').keyup(function() {
        $("select#uom > option:first").prop('selected', 'selected');
    });

    $("#uom").on('change', function() {
        if ($(this).val() != "") {
            $('#n_uom').val("");
            $(".add-new_uom").hide();
        }
    });
});
</script>
