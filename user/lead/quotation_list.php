
<!DOCTYPE html>
<?php
include_once('chklogin.php');

if ($val == 1)
{
    visited(
        $_SERVER['REMOTE_ADDR'],
        'Visited:View Quotation Page',
        $_SERVER['REQUEST_URI'],
        $_SERVER['HTTP_REFERER']
    );

    /*********************************
     * BEGIN Company wise leadId
     *********************************/
    $qry_clead_id = "SELECT * FROM lead_info
                     WHERE company='" . mysql_real_escape_string($_SESSION['company']) . "'
                     ORDER BY sno";

    $rs_clead_id = mysql_query($qry_clead_id);
    $ci = 1;
    $clead = '';
    $clead_id = array();

    while ($row_clead_id = mysql_fetch_array($rs_clead_id))
    {
        $sn = $row_clead_id['sno'];

        $clead_id[$sn] = $ci;

        $clead .= '<option value="' . $row_clead_id['sno'] . '">' . $ci . '</option>';

        $ci++;
    }
    /*********************************
     * END Company wise leadId
     *********************************/


    /*********************************
     * BEGIN Current User
     *********************************/
	$userid = get_s_user($db);
    $userid[] = $rsuser['name'];
	
	$userid = "'".implode("','",$userid)."'";

    /*********************************
     * BEGIN Company Dropdown
     *********************************/
    // $qrytra = "SELECT DISTINCT lead_company
               // FROM lead_info
               // WHERE lead_company<>''
               // AND company='" . mysql_real_escape_string($_SESSION['company']) . "'
               // ORDER BY lead_company";

    // $rstr = mysql_query($qrytra) or die(mysql_error($db));

    // $company = '';

    // while ($rst = mysql_fetch_assoc($rstr))
    // {
        // $company .= '<option value="' .
                    // htmlspecialchars($rst['lead_company']) .
                    // '">' .
                    // htmlspecialchars($rst['lead_company']) .
                    // '</option>';
    // }
    /*********************************
     * END Company Dropdown
     *********************************/


    /*********************************
     * BEGIN Product Dropdown
     *********************************/
    $qrytra = "SELECT DISTINCT product
               FROM lead_info
               WHERE company='" . mysql_real_escape_string($_SESSION['company']) . "'
               AND product<>''
               ORDER BY product";

    $rstr = mysql_query($qrytra) or die(mysql_error($db));

    $product = '';

    while ($rst = mysql_fetch_assoc($rstr))
    {
        $product .= '<option value="' .
                    htmlspecialchars($rst['product']) .
                    '">' .
                    htmlspecialchars($rst['product']) .
                    '</option>';
    }
    /*********************************
     * END Product Dropdown
     *********************************/


    /*********************************
     * BEGIN Search Variables
     *********************************/

    $lead_sno = '';
    $keyword = '';
    $lead_company_filter = '';
    $person_name_filter = '';

    if (isset($_GET['lead_sno']))
    {
        $lead_sno = trim($_GET['lead_sno']);
    }

    if (isset($_GET['keyword']))
    {
        $keyword = trim($_GET['keyword']);
    }

    if (isset($_GET['lead_company']))
    {
        $lead_company_filter = trim($_GET['lead_company']);
    }

    if (isset($_GET['person_name']))
    {
        $person_name_filter = trim($_GET['person_name']);
    }

    /*********************************
     * END Search Variables
     *********************************/


    /*********************************
     * BEGIN Main WHERE Condition
     *********************************/

    $company_safe = mysql_real_escape_string($_SESSION['company']);

    /*
     * Base condition
     */
    $aaa = "lead_quotepro.company='" . $company_safe . "'
        AND lead_quotepro.lead_id=lead_info.sno
        AND lead_quotepro.q_adder IN (" . $userid . ")";


    /*
     * Lead S.No.
     *
     * Exact match
     */
    if ($lead_sno != '')
    {
        $lead_sno_safe = mysql_real_escape_string($lead_sno);

        $aaa .= " AND lead_info.sno='" . $lead_sno_safe . "'";
    }


    /*
     * Keyword Search
     *
     * Searches:
     * lead_info.person_name
     * lead_info.contact
     * lead_info.email
     * lead_info.sno
     */
    if ($keyword != '')
    {
        $keyword_safe = mysql_real_escape_string($keyword);

        $aaa .= " AND (
                    lead_info.person_name LIKE '%" . $keyword_safe . "%'
                    OR lead_info.contact LIKE '%" . $keyword_safe . "%'
                    OR lead_info.email LIKE '%" . $keyword_safe . "%'
                    OR lead_info.sno LIKE '%" . $keyword_safe . "%'
                  )";
    }


    /*
     * Company Name
     */
    if ($lead_company_filter != '')
    {
        $lead_company_safe = mysql_real_escape_string($lead_company_filter);

        $aaa .= " AND lead_info.lead_company LIKE '%" . $lead_company_safe . "%'";
    }


    /*
     * Contact Person
     */
    if ($person_name_filter != '')
    {
        $person_name_safe = mysql_real_escape_string($person_name_filter);

        $aaa .= " AND lead_info.person_name LIKE '%" . $person_name_safe . "%'";
    }

    /*********************************
     * END Main WHERE Condition
     *********************************/


    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//
    include_once("head.php");
    include_once("header.php");
    include_once("sidebar.php");
    //==============================================================//

?>

<!----------------------- Start : Your page Content ----------------------->

<div style="min-height: 903px;" class="content-wrapper">

    <section class="content-bar">

        <ol class="breadcrumb">

            <?php
            if ($_SESSION['product_type'] == 'ERP')
            {
            ?>

                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>Dashboard
                    </a>
                </li>

                <li>
                    <a href="generate_quote.php">
                        Generate Quote
                    </a>
                </li>

                <li class="active">
                    Manage Quotation
                </li>

            <?php
            }
            else
            {
            ?>

                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>Dashboard
                    </a>
                </li>

                <li class="active">
                    Manage Quotation
                </li>

            <?php
            }
            ?>

        </ol>

    </section>


    <section class="content-header">

        <h1>Manage Quotation</h1>

        <ul class="nav navbar-nav navbar-right">

            <?php
            if ($_SESSION['product_type'] == 'ERP')
            {
            ?>

                <li class="cus-btn">
                    <a href="generate_quote.php">
                        <i class="fa fa-plus"></i>
                    </a>
                </li>

            <?php
            }
            else
            {
            ?>

                <li class="cus-btn">
                    <a href="<?php echo $page_link; ?>/lead/generate_quote.php">
                        <i class="fa fa-plus"></i>
                    </a>
                </li>

            <?php
            }
            ?>

        </ul>

    </section>


    <!-- BEGIN TAB INFO -->

    <section class="tab-info">

        <div class="container-fluid">

            <div class="row">

                <div class="col-md-12 col-sm-12 col-xs-12">

                    <!-- BEGIN SEARCH FORM -->

                    <form class="mart15" method="get" action="quotation_list.php">

                        <input type="hidden" name="p" value="1">

                        <!-- Lead S.No -->
                        <div class="col-md-2 no-padding">

                            <div class="form-group">

                                <input
                                    type="text"
                                    name="lead_sno"
                                    id="lead_sno"
                                    class="form-control"
                                    placeholder="Tid"
                                    value="<?php
                                    echo htmlspecialchars($lead_sno);
                                    ?>"
                                >

                            </div>

                        </div>


                        <!-- Keyword -->
                        <div class="col-md-3 no-padd-rht">

                            <div class="form-group">

                                <input
                                    type="text"
                                    name="keyword"
                                    id="keyword"
                                    class="form-control"
                                    placeholder="Name / Contact / Email / TID"
                                    value="<?php
                                    echo htmlspecialchars($keyword);
                                    ?>"
                                >

                            </div>

                        </div>


                        <!-- Company Name -->
						<!-- 
                        <div class="col-md-2 no-padd-rht">

                            <div class="form-group">

                                <select
                                    name="lead_company"
                                    id="lead_company"
                                    class="form-control"
                                >

                                    <option value="">
                                        Company Name
                                    </option>

                                    <?php// echo $company; ?>

                                </select>

                            </div>

                        </div> -->


                        <!-- Contact Person -->
                        <div class="col-md-2 no-padd-rht">

                            <div class="form-group">

                                <input
                                    type="text"
                                    name="person_name"
                                    id="person_name"
                                    class="form-control"
                                    placeholder="Contact Person"
                                    value="<?php
                                    echo htmlspecialchars($person_name_filter);
                                    ?>"
                                >

                            </div>

                        </div>


                        <!-- Search Button -->
                        <div class="col-md-2 no-padd-rht">

                            <div class="form-group">

                                <input
                                    type="submit"
                                    name="submit"
                                    value="Search"
                                    class="btn blue"
                                >

                                <a
                                    href="quotation_list.php?p=1"
                                    class="btn btn-default"
                                >
                                    Reset
                                </a>

                            </div>

                        </div>

                    </form>

                    <!-- END SEARCH FORM -->

                </div>


<?php

/*********************************
 * BEGIN Total Records
 *********************************/

$qrytrans_count = "
    SELECT lead_quotepro.sno
    FROM lead_quotepro, lead_info
    WHERE " . $aaa . "
";

$result_count = mysql_query($qrytrans_count, $db)
                or die(mysql_error($db));

$a = mysql_num_rows($result_count);

/*********************************
 * END Total Records
 *********************************/


/*********************************
 * BEGIN Pagination
 *********************************/

$per_page = 15;

if ($a > 0)
{
    $max = ceil($a / $per_page);
}
else
{
    $max = 1;
}


if (isset($_GET['p']))
{
    $p = intval($_GET['p']);

    if ($p < 1)
    {
        $p = 1;
    }
}
else
{
    $p = 1;
}


if ($p > $max)
{
    $p = $max;
}


$s = ($p - 1) * $per_page;


/*********************************
 * END Pagination
 *********************************/


/*********************************
 * BEGIN Main Quotation Query
 *********************************/

$qrytrans = "
    SELECT
        lead_quotepro.sno AS sno,
        lead_quotepro.lead_id AS lead_id,
        lead_quotepro.q_adder AS q_adder,
        lead_quotepro.q_no AS q_no,
        lead_quotepro.q_type AS q_type,
        lead_quotepro.category AS category,

        lead_info.lead_company AS lead_company,
        lead_info.person_name AS person_name,
        lead_info.contact AS contact,
        lead_info.email AS email,
        lead_info.sno AS tid

    FROM lead_quotepro, lead_info

    WHERE " . $aaa . "

    ORDER BY lead_quotepro.sno DESC

    LIMIT " . $s . "," . $per_page;

$rstrans = mysql_query($qrytrans, $db)
           or die(mysql_error($db));

/*********************************
 * END Main Quotation Query
 *********************************/

?>


                <div class="col-md-12 col-sm-12 col-xs-12">

                    <!-- BEGIN SAMPLE TABLE PORTLET -->

                    <div class="portlet box yellow">

                        <div class="portlet-title">

                            <div class="caption pull-left">

                                <i class="fa fa-cogs"></i>
                                Manage Quotation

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


                        <div class="portlet-body">

                            <div
                                class="table-scrollable"
                                style="overflow-x:scroll;"
                            >

                                <table
                                    class="table table-hover"
                                    id="lead_info"
                                >

                                    <thead>

                                        <tr>

                                            <th>Sno</th>

                                            <th>Quote Id</th>
                                            <th>Quote No</th>

                                            <th>Quote Type</th>

                                            <th>L-ID</th>

                                            <th>T-ID</th>

                                            <th>Quote By</th>

                                            <th>Company Name</th>

                                            <th>Contact person</th>

                                            <th>Category</th>

                                            <th colspan="4">
                                                ACTION
                                            </th>

                                        </tr>

                                    </thead>


                                    <tbody>

<?php

$i = $s + 1;


/*********************************
 * BEGIN Quotation Loop
 *********************************/

while ($rowtrans = mysql_fetch_array($rstrans))
{

    /*
     * Determine quotation type
     */

    if ($rowtrans['q_type'] == 'service')
    {
        $page = "quotation_ser_print.php?id=" . $rowtrans['sno'];
        $editpage = "quotation_ser_edit.php?id=" . $rowtrans['sno'];
        $q_type = '(Service Quote)';
    }
    elseif ($rowtrans['q_type'] == 'product')
    {
        $page = "quotation_pro_print.php?id=" . $rowtrans['sno'];
        $editpage = "quotation_pro_edit.php?id=" . $rowtrans['sno'];
        $q_type = 'Type-1';
    }
    elseif ($rowtrans['q_type'] == 'custom')
    {
        $page = "quotation_cus_print.php?id=" . $rowtrans['sno'];
        $editpage = "quotation_cus_edit.php?id=" . $rowtrans['sno'];
        $q_type = 'Custom';
    }
    elseif ($rowtrans['q_type'] == 'template')
    {
        $page = "quotation_temp_print.php?id=" . $rowtrans['sno'];
        $editpage = "quotation_temp_edit.php?id=" . $rowtrans['sno'];
        $q_type = 'Template';
    }
    else
    {
        $page = "#";
        $editpage = "#";
        $q_type = $rowtrans['q_type'];
    }


    $cno = $rowtrans['lead_id'];

    /*
     * Company-wise Lead ID
     */
    if (isset($clead_id[$cno]))
    {
        $display_lead_id = $clead_id[$cno];
    }
    else
    {
        $display_lead_id = $cno;
    }


    /*
     * Output row
     */

    echo '<tr>';

    echo '<td>' . $i . '</td>';
    echo '<td>' . $rowtrans['sno'] . '</td>';

    echo '<td>' .
         htmlspecialchars($rowtrans['q_no']) .
         '</td>';

    echo '<td>' .
         htmlspecialchars($q_type) .
         '</td>';

    echo '<td>' .
         htmlspecialchars($display_lead_id) .
         '</td>';

    echo '<td>' .
         htmlspecialchars($rowtrans['lead_id']) .
         '</td>';

    echo '<td>' .
         htmlspecialchars($rowtrans['q_adder']) .
         '</td>';

    echo '<td>' .
         htmlspecialchars(mb_substr($rowtrans['lead_company'], 0, 25)) .
         '</td>';

    echo '<td>' .
         htmlspecialchars($rowtrans['person_name']) .
         '</td>';

    echo '<td>' .
         htmlspecialchars(mb_substr($rowtrans['category'], 0, 15)) .
         '</td>';


    /*
     * Print + Edit
     */

    echo '<td style="width:125px">';

    echo '<a
            style="margin-right:5px;"
            href="' . $page . '"
            title="Print"
            target="_blank"
            class="btn btn-default btn-xs"
          >
            <span class="fa fa-print"></span>
          </a>';


    echo '<a
            style="margin-right:5px;"
            href="' . $editpage . '"
            class="btn btn-default btn-xs"
            title="Edit"
          >
            <span class="fa fa-pencil"></span>
          </a>';


    /*
     * Delete
     */

    echo '<button
            title="Delete"
            id="delbtn' . $rowtrans['sno'] . '"
            onclick="delbtn(' .
                $rowtrans['sno'] .
                ',\'delbtn' .
                $rowtrans['sno'] .
                '\')"
            type="button"
            class="btn btn-default btn-xs"
          >
            <i class="fa fa-trash"></i>
          </button>';


    /*
     * Create Agreement
     */

    if ($rowtrans['q_type'] == 'service')
    {

        echo '
            <a
                style="margin-left:5px;"
                href="quotation_create_agreement.php?quotation_id=' .
                $rowtrans['sno'] .
                '"
                class="btn btn-success btn-xs"
                title="Generate Agreement"
                onclick="return confirm(\'Generate agreement from this quotation?\');"
            >
                <i class="fa fa-file-text-o"></i>
            </a>
        ';

    }


    echo '</td>';

    echo '</tr>';

    $i++;
}

/*********************************
 * END Quotation Loop
 *********************************/

?>

                                    </tbody>

                                </table>

                            </div>


                            <!-- BEGIN PAGINATION INFO -->

                            <div class="row">

                                <div class="col-md-5 col-sm-12">

                                    <div
                                        aria-live="polite"
                                        role="status"
                                        id="sample_1_info"
                                        class="dataTables_info"
                                    >

<?php

if ($a > 0)
{
    $start = $s + 1;

    $end = $s + $per_page;

    if ($end > $a)
    {
        $end = $a;
    }

    echo "Showing " .
         $start .
         " to " .
         $end .
         " of " .
         $a .
         " entries";
}
else
{
    echo "Showing 0 to 0 of 0 entries";
}

?>

                                    </div>

                                </div>


                                <div class="col-md-7 col-sm-12">

                                    <div
                                        id="sample_1_paginate"
                                        class="dataTables_paginate paging_bootstrap_full_number"
                                    >

                                        <ul
                                            style="visibility: visible;"
                                            class="pagination"
                                        >

<?php

/*
 * Build pagination query
 *
 * This keeps all filters while changing page.
 */

$query_params = array();

if ($lead_sno != '')
{
    $query_params['lead_sno'] = $lead_sno;
}

if ($keyword != '')
{
    $query_params['keyword'] = $keyword;
}

if ($lead_company_filter != '')
{
    $query_params['lead_company'] = $lead_company_filter;
}

if ($person_name_filter != '')
{
    $query_params['person_name'] = $person_name_filter;
}

$query_params['submit'] = 'Search';


/*
 * First Page
 */

$query_params['p'] = 1;

$first_url = 'quotation_list.php?' .
             http_build_query($query_params);

echo '
<li class="prev">
    <a href="' . $first_url . '" title="First">
        <i class="fa fa-angle-double-left"></i>
    </a>
</li>';


/*
 * Previous Page
 */

if ($p > 1)
{
    $query_params['p'] = $p - 1;

    $prev_url = 'quotation_list.php?' .
                http_build_query($query_params);

    echo '
    <li class="prev">
        <a href="' . $prev_url . '" title="Prev">
            <i class="fa fa-angle-left"></i>
        </a>
    </li>';
}


/*
 * Page Numbers
 */

$start_page = $p - 4;

if ($start_page < 1)
{
    $start_page = 1;
}


$end_page = $p + 4;

if ($end_page > $max)
{
    $end_page = $max;
}


for ($page_no = $start_page; $page_no <= $end_page; $page_no++)
{

    $query_params['p'] = $page_no;

    $page_url = 'quotation_list.php?' .
                http_build_query($query_params);

    if ($page_no == $p)
    {
        $active = 'active';
    }
    else
    {
        $active = '';
    }

    echo '
    <li class="' . $active . '">
        <a href="' . $page_url . '">
            ' . $page_no . '
        </a>
    </li>';
}


/*
 * Next Page
 */

if ($p < $max)
{
    $query_params['p'] = $p + 1;

    $next_url = 'quotation_list.php?' .
                http_build_query($query_params);

    echo '
    <li class="next">
        <a href="' . $next_url . '" title="Next">
            <i class="fa fa-angle-right"></i>
        </a>
    </li>';
}


/*
 * Last Page
 */

$query_params['p'] = $max;

$last_url = 'quotation_list.php?' .
            http_build_query($query_params);

echo '
<li class="next">
    <a href="' . $last_url . '" title="Last">
        <i class="fa fa-angle-double-right"></i>
    </a>
</li>';

?>

                                        </ul>

                                    </div>

                                </div>

                            </div>

                            <!-- END PAGINATION INFO -->

                        </div>

                    </div>

                    <!-- END SAMPLE TABLE PORTLET -->

                </div>

            </div>


            <!-- Important Note about page -->

            <div class="row">

                <div class="col-md-12">

                    <div class="box box-default no-border-radius">

                        <div
                            style="cursor: move;"
                            class="box-header ui-sortable-handle"
                        >

                            <h3 class="box-title">
                                User Guidelines:
                            </h3>

                        </div>


                        <div class="box-body">

                            1. MUDS facilitates you to generate quotation
                            for reported lead.

                            <br>

                            2. All Quotations prepared by any team members
                            would be listed here &amp; can be downloaded any
                            time any where when required.

                        </div>

                    </div>

                </div>

            </div>

            <!-- /Important Note about page -->

        </section>

        <!-- END TAB INFO -->

    </div>

<!-- End : Your page Content -->


<?php include_once("footer.php"); ?>


<script src="js/quotation.js"></script>
<!------------quotation_list Page Script ------------>


<?php
}
?>
```
