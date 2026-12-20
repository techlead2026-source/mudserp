<?php

include_once('chklogin.php');

if ($val == 1)
{
    visited(
        $_SERVER['REMOTE_ADDR'],
        'Visited Main Dashboard Page',
        $_SERVER['REQUEST_URI'],
        $_SERVER['HTTP_REFERER']
    );

    $tday = date("Y-m-d");
    $yday = date("Y-m-d", strtotime("-1 days"));


    //-------------------------------------------------------//
    //************** Service Category List ******************//
    //-------------------------------------------------------//

    $qrycat = "
        SELECT *
        FROM pr_category
        WHERE company_id = '".$_SESSION['company_id']."'
    ";

    $rscat = mysql_query($qrycat) or die(mysql_error($db));

    $cat = '<option value="">Select any category</option>';

    while ($rowcat = mysql_fetch_assoc($rscat))
    {
        $cat .= '<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
    }

    //===========================Close===============================//


    //-------------------------------------------------------//
    //************** Service UOM List ************************//
    //-------------------------------------------------------//

    $qryuom = "
        SELECT *
        FROM pr_uom
        WHERE company_id = '".$_SESSION['company_id']."'
    ";

    $rsuom = mysql_query($qryuom) or die(mysql_error($db));

    $uom = '<option value="">Select any uom</option>';

    while ($rowuom = mysql_fetch_assoc($rsuom))
    {
        $uom .= '<option value="'.$rowuom['name'].'">'.$rowuom['name'].'</option>';
    }

    //===========================Close===============================//


    //---------------------------------------------------------------//
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//
    //---------------------------------------------------------------//

    include_once("head.php");
    include_once("header.php");
    include_once("sidebar.php");

    //============================Close===============================//


    /*
    |--------------------------------------------------------------------------
    | Filters
    |--------------------------------------------------------------------------
    */

    $stage = isset($_GET['stage']) && $_GET['stage'] != ''
        ? $_GET['stage']
        : 'stage5';

    $status = isset($_GET['status']) && $_GET['status'] != ''
        ? $_GET['status']
        : 'VR PENDING';

    $y = isset($_GET['year']) && $_GET['year'] != ''
        ? (int)$_GET['year']
        : (int)date('Y');


    /*
    |--------------------------------------------------------------------------
    | Validate Stage
    |--------------------------------------------------------------------------
    */

    $allowedStages = array(
        'stage1',
        'stage2',
        'stage3',
        'stage4',
        'stage5',
        'stage6',
        'stage7'
    );

    if (!in_array($stage, $allowedStages))
    {
        $stage = 'stage5';
    }


    /*
    |--------------------------------------------------------------------------
    | Escape / Prepare Values
    |--------------------------------------------------------------------------
    */

    $status_esc = mysql_real_escape_string($status);

    $company_id = (int)$_SESSION['company_id'];

    $start_date = $y.'-01-01';

    $end_date = ($y + 1).'-01-01';

?>

<!----------------------- Start : Your page Content ----------------------->

<div style="min-height: 903px;" class="content-wrapper">

    <section class="content-bar">

        <ol class="breadcrumb">

            <li>
                <a href="index.php">
                    <i class="fa fa-home"></i>
                    Dashboard
                </a>
            </li>

            <li class="active">
                VR PENDING Report
            </li>

        </ol>

    </section>


    <!--CONTENT HEADER BEGINS-->

    <section class="content-header">

        <h1>
              VR PENDING in Stage 5 SRN Date wise Report
        </h1>

        <ul class="nav navbar-nav navbar-right">

            <li>

                <form
                    class="form-inline"
                    method="get"
                    action=""
                    style="float:right; padding-right:30px;"
                >

                    <div class="form-group">


                        <!-- Status -->

                        <select
                            class="form-control select2"
                            name="status"
                            style="width:260px;"
                        >

                            <option value="">
                                Select Stage
                            </option>

                            <option
                                value="VR PENDING"
                                <?php echo ($status == 'VR PENDING') ? 'selected' : ''; ?>
                            >
                                VR PENDING
                            </option>

                        </select>


                        <!-- Stage -->

                        <select
                            class="form-control select2"
                            name="stage"
                            style="width:260px;"
                        >

                            <option value="">
                                Select Stage number
                            </option>

                            <option
                                value="stage5"
                                <?php echo ($stage == 'stage5') ? 'selected' : ''; ?>
                            >
                                Stage 5
                            </option>

                        </select>


                        <!-- Year -->

                        <select
                            class="form-control select2"
                            name="year"
                            style="width:260px;"
                        >

                            <option value="">
                                Select year
                            </option>

                            <?php

                            $currentYear = date('Y');

                            for ($year = $currentYear; $year >= 2015; $year--)
                            {
                                $selected = ($year == $y)
                                    ? 'selected'
                                    : '';

                            ?>

                                <option
                                    value="<?php echo $year; ?>"
                                    <?php echo $selected; ?>
                                >
                                    <?php echo $year; ?>
                                </option>

                            <?php
                            }
                            ?>

                        </select>


                        <input
                            type="hidden"
                            name="p"
                            value="1"
                        >

                    </div>


                    <div class="form-group">

                        <button
                            class="btn blue"
                            type="submit"
                            name="c_search"
                        >
                            Search
                        </button>

                    </div>

                </form>

            </li>

        </ul>

    </section>

    <!--CONTENT HEADER ENDS-->


    <!--BEGINS SERVICES LISTS-->

    <section class="ser-list">

        <div class="container-fluid">

            <div class="row">

                <div class="col-md-12 col-sm-12 col-xs-12">


                    <!--BEGIN SAMPLE TABLE PORTLET-->

                    <div class="portlet box yellow">


                        <div class="portlet-title">

                            <div class="caption pull-left">

                                <i class="fa fa-cogs"></i>

                                VR PENDING Report

                            </div>


                            <div class="tools pull-right">

                                <a
                                    title=""
                                    data-original-title=""
                                    href="javascript:;"
                                    class="reload"
                                >

                                    <i class="fa fa-refresh"></i>

                                </a>

                            </div>

                        </div>


                        <div
                            class="portlet-body"
                            style="display:block;"
                        >


                            <div class="table-scrollable">


                                <div class="col-md-12">


                                    <table
                                        class="table table-bordered table-hover"
                                        style="white-space:nowrap;"
                                    >


                                        <thead>

                                            <tr>

                                                <th>
                                                    SRN Number 
                                                </th>
                                                <th>
                                                    Original Ticket id
                                                </th>
                                                <th>
                                                    Sub Ticket
                                                </th>

                                                <th>
                                                    Jan (<?php echo $y; ?>)
                                                </th>

                                                <th>
                                                    Feb (<?php echo $y; ?>)
                                                </th>

                                                <th>
                                                    Mar (<?php echo $y; ?>)
                                                </th>

                                                <th>
                                                    Apr (<?php echo $y; ?>)
                                                </th>

                                                <th>
                                                    May (<?php echo $y; ?>)
                                                </th>

                                                <th>
                                                    Jun (<?php echo $y; ?>)
                                                </th>

                                                <th>
                                                    Jul (<?php echo $y; ?>)
                                                </th>

                                                <th>
                                                    Aug (<?php echo $y; ?>)
                                                </th>

                                                <th>
                                                    Sep (<?php echo $y; ?>)
                                                </th>

                                                <th>
                                                    Oct (<?php echo $y; ?>)
                                                </th>

                                                <th>
                                                    Nov (<?php echo $y; ?>)
                                                </th>

                                                <th>
                                                    Dec (<?php echo $y; ?>)
                                                </th>

                                            </tr>

                                        </thead>


                                        <tbody class="bg-same">


<?php

/*
|--------------------------------------------------------------------------
| SINGLE QUERY
|--------------------------------------------------------------------------
|
| One row per srn_number
| Month wise counts calculated using conditional aggregation.
|
*/

 $qrytrans = "
    SELECT
        srn_number,sub_ticket,cust_id,

        SUM(
            CASE
                WHEN MONTH(STR_TO_DATE(srn_date, '%d-%m-%Y')) = 1
                THEN 1 ELSE 0
            END
        ) AS jan,

        SUM(
            CASE
                WHEN MONTH(STR_TO_DATE(srn_date, '%d-%m-%Y')) = 2
                THEN 1 ELSE 0
            END
        ) AS feb,

        SUM(
            CASE
                WHEN MONTH(STR_TO_DATE(srn_date, '%d-%m-%Y')) = 3
                THEN 1 ELSE 0
            END
        ) AS mar,

        SUM(
            CASE
                WHEN MONTH(STR_TO_DATE(srn_date, '%d-%m-%Y')) = 4
                THEN 1 ELSE 0
            END
        ) AS apr,

        SUM(
            CASE
                WHEN MONTH(STR_TO_DATE(srn_date, '%d-%m-%Y')) = 5
                THEN 1 ELSE 0
            END
        ) AS may,

        SUM(
            CASE
                WHEN MONTH(STR_TO_DATE(srn_date, '%d-%m-%Y')) = 6
                THEN 1 ELSE 0
            END
        ) AS jun,

        SUM(
            CASE
                WHEN MONTH(STR_TO_DATE(srn_date, '%d-%m-%Y')) = 7
                THEN 1 ELSE 0
            END
        ) AS jul,

        SUM(
            CASE
                WHEN MONTH(STR_TO_DATE(srn_date, '%d-%m-%Y')) = 8
                THEN 1 ELSE 0
            END
        ) AS aug,

        SUM(
            CASE
                WHEN MONTH(STR_TO_DATE(srn_date, '%d-%m-%Y')) = 9
                THEN 1 ELSE 0
            END
        ) AS sep,

        SUM(
            CASE
                WHEN MONTH(STR_TO_DATE(srn_date, '%d-%m-%Y')) = 10
                THEN 1 ELSE 0
            END
        ) AS oct,

        SUM(
            CASE
                WHEN MONTH(STR_TO_DATE(srn_date, '%d-%m-%Y')) = 11
                THEN 1 ELSE 0
            END
        ) AS nov,

        SUM(
            CASE
                WHEN MONTH(STR_TO_DATE(srn_date, '%d-%m-%Y')) = 12
                THEN 1 ELSE 0
            END
        ) AS `dec`,

        COUNT(*) AS total_count

    FROM stage_master_status

    WHERE company_id = '".$company_id."'
      AND ".$stage." = '".$status_esc."'
      AND srn_number IS NOT NULL
      AND srn_number != ''
      AND srn_date IS NOT NULL
      AND srn_date != ''

      AND YEAR(
          STR_TO_DATE(srn_date, '%d-%m-%Y')
      ) = '".$y."'

    GROUP BY srn_number

    ORDER BY srn_number ASC
";



$result1 = mysql_query($qrytrans, $db)
    or die(mysql_error($db));


/*
|--------------------------------------------------------------------------
| Initialize Totals
|--------------------------------------------------------------------------
*/

$total_jan = 0;
$total_feb = 0;
$total_mar = 0;
$total_apr = 0;
$total_may = 0;
$total_jun = 0;
$total_jul = 0;
$total_aug = 0;
$total_sep = 0;
$total_oct = 0;
$total_nov = 0;
$total_dec = 0;


/*
|--------------------------------------------------------------------------
| Display SRN Rows
|--------------------------------------------------------------------------
*/

while ($rowtrans = mysql_fetch_assoc($result1))
{

    $srn_number = $rowtrans['srn_number'];
    $sub_ticket = $rowtrans['sub_ticket'];
    $cust_id = $rowtrans['cust_id'];
	if($sub_ticket == ' A'){
		$sub_ticket = $rowtrans['cust_id'].$rowtrans['sub_ticket'];
	}
	

    echo '<tr>';


    /*
    | SRN / Company Name
    */

    echo '<td>';

    echo htmlspecialchars(
        substr(
            $srn_number,
            0,
            35
        )
    );
	

    echo '</td>';
	
    echo '<td>';
	echo $cust_id;
    echo '</td>';
	
    echo '<td>';
	echo $sub_ticket;
    echo '</td>';


    /*
    | Month Counts
    */

    echo '<td>'.(int)$rowtrans['jan'].'</td>';

    echo '<td>'.(int)$rowtrans['feb'].'</td>';

    echo '<td>'.(int)$rowtrans['mar'].'</td>';

    echo '<td>'.(int)$rowtrans['apr'].'</td>';

    echo '<td>'.(int)$rowtrans['may'].'</td>';

    echo '<td>'.(int)$rowtrans['jun'].'</td>';

    echo '<td>'.(int)$rowtrans['jul'].'</td>';

    echo '<td>'.(int)$rowtrans['aug'].'</td>';

    echo '<td>'.(int)$rowtrans['sep'].'</td>';

    echo '<td>'.(int)$rowtrans['oct'].'</td>';

    echo '<td>'.(int)$rowtrans['nov'].'</td>';

    echo '<td>'.(int)$rowtrans['dec'].'</td>';


    echo '</tr>';


    /*
    |--------------------------------------------------------------------------
    | Add Month Totals
    |--------------------------------------------------------------------------
    */

    $total_jan += (int)$rowtrans['jan'];

    $total_feb += (int)$rowtrans['feb'];

    $total_mar += (int)$rowtrans['mar'];

    $total_apr += (int)$rowtrans['apr'];

    $total_may += (int)$rowtrans['may'];

    $total_jun += (int)$rowtrans['jun'];

    $total_jul += (int)$rowtrans['jul'];

    $total_aug += (int)$rowtrans['aug'];

    $total_sep += (int)$rowtrans['sep'];

    $total_oct += (int)$rowtrans['oct'];

    $total_nov += (int)$rowtrans['nov'];

    $total_dec += (int)$rowtrans['dec'];
}


/*
|--------------------------------------------------------------------------
| Total Row
|--------------------------------------------------------------------------
*/

echo '<tr style="font-weight:bold;background:#f5f5f5;">';

echo '<td colspan="3">';
echo '<b>Total Count</b>';
echo '</td>';

echo '<td><b>'.$total_jan.'</b></td>';

echo '<td><b>'.$total_feb.'</b></td>';

echo '<td><b>'.$total_mar.'</b></td>';

echo '<td><b>'.$total_apr.'</b></td>';

echo '<td><b>'.$total_may.'</b></td>';

echo '<td><b>'.$total_jun.'</b></td>';

echo '<td><b>'.$total_jul.'</b></td>';

echo '<td><b>'.$total_aug.'</b></td>';

echo '<td><b>'.$total_sep.'</b></td>';

echo '<td><b>'.$total_oct.'</b></td>';

echo '<td><b>'.$total_nov.'</b></td>';

echo '<td><b>'.$total_dec.'</b></td>';

echo '</tr>';

?>


                                        </tbody>

                                    </table>


                                </div>


                            </div>


                            <?php

                            /*
                            |--------------------------------------------------------------------------
                            | Existing Pagination Section
                            |--------------------------------------------------------------------------
                            |
                            | Kept safe because this report itself is now generated in one query.
                            | Only display pagination if old pagination variables exist.
                            |
                            */

                            if (
                                isset($s) &&
                                isset($a) &&
                                isset($max) &&
                                $max > 1
                            )
                            {

                            ?>

                                <div class="row">


                                    <div class="col-md-5 col-sm-6">

                                        <div
                                            aria-live="polite"
                                            role="status"
                                            id="sample_1_info"
                                            class="dataTables_info"
                                        >

                                            <?php

                                            $start = $s + 1;

                                            if ($a > $start + 15)
                                            {
                                                $end = $start + 14;
                                            }
                                            else
                                            {
                                                $end = $a;
                                            }

                                            echo "Showing ".$start." to ".$end." of ".$a." entries";

                                            ?>

                                        </div>

                                    </div>


                                    <div class="col-md-7 col-sm-6">


                                        <div
                                            id="sample_1_paginate"
                                            class="dataTables_paginate paging_bootstrap_full_number"
                                        >


                                            <ul
                                                style="visibility:visible;"
                                                class="pagination"
                                            >

<?php

$current_page = isset($_REQUEST['p'])
    ? (int)$_REQUEST['p']
    : 1;


$change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];


$pag = 'p='.$current_page;


$lop = $current_page - 1;

$pop = $current_page + 1;


$amla = 'p='.$lop;

$amlp = 'p='.$pop;


$frt = 'p=1';

$lst = 'p='.$max;


/*
| First Page
*/

echo "<li class='prev'>";

echo "<a href='".str_replace($pag, $frt, $change)."' title='First'>";

echo "<i class='fa fa-angle-double-left'></i>";

echo "</a>";

echo "</li>";


/*
| Previous
*/

if ($current_page > 1)
{

    echo "<li class='prev'>";

    echo "<a href='".str_replace($pag, $amla, $change)."' title='Prev'>";

    echo "<i class='fa fa-angle-left'></i>";

    echo "</a>";

    echo "</li>";
}


/*
| Page Numbers
*/

for ($i = 1; $i <= $max; $i++)
{

    if (
        $i >= ($current_page - 4) &&
        $i <= ($current_page + 4)
    )
    {

        $aml = 'p='.$i;


        if ($i == $current_page)
        {
            $active = 'active';
        }
        else
        {
            $active = '';
        }


        echo "<li class='".$active."'>";

        echo "<a href='".str_replace($pag, $aml, $change)."'>";

        echo $i;

        echo "</a>";

        echo "</li>";
    }
}


/*
| Next
*/

if ($current_page < $max)
{

    echo "<li class='next'>";

    echo "<a href='".str_replace($pag, $amlp, $change)."' title='Next'>";

    echo "<i class='fa fa-angle-right'></i>";

    echo "</a>";

    echo "</li>";
}


/*
| Last
*/

echo "<li class='next'>";

echo "<a href='".str_replace($pag, $lst, $change)."' title='Last'>";

echo "<i class='fa fa-angle-double-right'></i>";

echo "</a>";

echo "</li>";

?>

                                            </ul>


                                        </div>


                                    </div>


                                </div>

                            <?php
                            }
                            ?>


                        </div>


                    </div>

                    <!--END SAMPLE TABLE PORTLET-->


                </div>

            </div>

        </div>

    </section>

    <!--ENDS SERVICES LISTS-->


</div>

<!----------------------- End : Your page Content ----------------------->


<?php

include_once("footer.php");

}

?>