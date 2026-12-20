<?php

include_once('chklogin.php');
    if ($val==1){
		 
		$get_sno_decode = $_GET['customer_id'];
		$agreementIds = $_GET['ids'];
		$company_id = $_SESSION['company_id']; 

		visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/SLA Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                                 

		if (isset($_POST['submit'])){
			$date = date("Y-m-d h:i:sa");
			$qrytransv="select * from support_sla where user_id = '".$get_sno_decode."' and company_id='$company_id'";
			$rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
			$rowtransv = mysql_num_rows($rstransv);
		 

			$qryupdate = "insert into support_sla (created_date,approve_by,sla,company_id,user_id,service) values('".$date."','".$_SESSION['user']."','".$_POST['editor1']."','$company_id','".$_POST['customer_id']."','".$_POST['service']."')";
			$result = mysql_query($qryupdate, $db) or die(mysql_error($db));
		  
		  
			//fetch customer details

			$qry_cust = "select * from customer where sno = '".$_POST['customer_id']."'";
			$rs_cust = mysqli_query($conn,$qry_cust);
			$row_cust = mysqli_fetch_assoc($rs_cust);
			$email = $row_cust['email'];
			$contact = $row_cust['contact'];
			
			//lead information
			$qry_lead = "select * from lead_info where email = '$email' and contact = '$contact' AND status NOT IN ('Repeat New Lead','Duplicate Lead')";
			$rs_lead = mysqli_query($conn,$qry_lead);
			$row_lead = mysqli_fetch_assoc($rs_lead);
			$lead_sno = $row_lead['sno'];
			$status = $row_lead['status'];
			
			$qry_update = "update lead_info set status = 'Agreement Prepared' where sno ='$lead_sno'";
			mysqli_query($conn,$qry_update);
			
			/* CHECK IF AGREEMENT PREPARED LOG ALREADY EXISTS */
			$qry_check = "SELECT sno FROM lead_logs_trans WHERE lead_id = '".$lead_sno."' AND visits = 'Agreement Prepared' LIMIT 1";

			$rs_check = mysqli_query($conn, $qry_check);

			if(mysqli_num_rows($rs_check) == 0){

				$cnt_log = "Lead status has been updated from ".$status." to Agreement Prepared";

				$qryupdt1 = "INSERT INTO lead_logs_trans (visits, lead_id, user_id, comment, company) VALUES (
						'Agreement Prepared',
						'".$lead_sno."',
						'".$_SESSION['user_id']."',
						'".$cnt_log."',
						'".$_SESSION['company']."'
					)";

				mysqli_query($conn, $qryupdt1);
			}
		  
	   
			if(isset($result)){
				visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Agreement Saved', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                                
				print'<script>alert ("Agreement Generated successfully");window.location.href = "agreement_list.php";</script>';  
				
			}else{
				print'<script>alert ("There is some error, please try again");window.location.href = "agreement_variable_list.php?customer_id='.$_POST['customer_id'].'";</script>';
			}
		}
		
		
		$scriptIds = explode(',', $agreementIds);
		foreach ($scriptIds as $id) {

			$id = intval($id);

			$query = mysql_query("SELECT * FROM agreement_variable WHERE sno='$id'");
			$row = mysql_fetch_assoc($query);
			$service = $row['shares'];
			$agreement_ref_no = $row['sno'];
			break;
			
		}
	
	
	
	$sub_company_id = 0;
$sub_company_name = '';
$sub_company_logo = '';
$sub_company_full_name = '';

$scriptIds = explode(',', $agreementIds);

foreach ($scriptIds as $id) {

    $id = intval($id);

    $query = mysql_query("
        SELECT *
        FROM agreement_variable
        WHERE sno = '$id'
    ", $db);

    $row = mysql_fetch_assoc($query);
		
    if (!$row) {
        continue;
    }

    $service = $row['shares'];
    $agreement_ref_no = $row['sno'];
    $sub_company_id = intval($row['sub_company']);

    break;
}


/*
|----------------------------------------------------------
| Get Sub Company Details
|----------------------------------------------------------
*/

if ($sub_company_id > 0) {

    $qry_sub_company = "
        SELECT
            short_company,
            logo,
			company_name
        FROM company_invoice_master
        WHERE id = '$sub_company_id'
        AND company_id = '$company_id'
		AND status = 1
        LIMIT 1
    ";

    $rs_sub_company = mysqli_query($conn, $qry_sub_company)
        or die(mysqli_error($conn));

    if (mysqli_num_rows($rs_sub_company) > 0) {

        $row_sub_company = mysqli_fetch_assoc($rs_sub_company);

        $sub_company_name = isset($row_sub_company['short_company'])
            ? $row_sub_company['short_company']
            : '';

        /*
        |------------------------------------------------------
        | Complete Sub Company Logo URL
        |------------------------------------------------------
        */

        if (!empty($row_sub_company['logo'])) {

            $sub_company_logo =
                '/storage/sub_company_logo/' .
                $row_sub_company['logo'];

        }
		 if (!empty($row_sub_company['company_name'])) {

            $sub_company_full_name = $row_sub_company['company_name'];

        }
	}
}

	
/*
|--------------------------------------------------------------------------
| Quotation Details For Agreement
|--------------------------------------------------------------------------
*/

$quotation_detail = '';

$esop_package = '';


$quotation_ids = array();


/*
|--------------------------------------------------------------------------
| Selected Agreement IDs se Quotation IDs nikalo
|--------------------------------------------------------------------------
*/

if (!empty($agreementIds))
{
    $agreement_id_array = explode(',', $agreementIds);

    $safe_agreement_ids = array();

    foreach ($agreement_id_array as $agreement_id)
    {
        $agreement_id = intval($agreement_id);

        if ($agreement_id > 0)
        {
            $safe_agreement_ids[] = $agreement_id;
        }
    }


    if (!empty($safe_agreement_ids))
    {
        $agreement_id_string = implode(',', $safe_agreement_ids);


        $qry_quotation_ids = "
            SELECT DISTINCT quotation_id
            FROM agreement_variable
            WHERE sno IN (".$agreement_id_string.")
            AND quotation_id IS NOT NULL
            AND quotation_id != ''
            AND quotation_id != '0'
        ";


        $rs_quotation_ids = mysql_query(
            $qry_quotation_ids,
            $db
        ) or die(mysql_error($db));


        while ($row_quotation_id = mysql_fetch_assoc($rs_quotation_ids))
        {
            $quotation_id = intval(
                $row_quotation_id['quotation_id']
            );


            if (
                $quotation_id > 0 &&
                !in_array($quotation_id, $quotation_ids)
            )
            {
                $quotation_ids[] = $quotation_id;
            }
        }
    }
}



/*
|--------------------------------------------------------------------------
| Quotation Details Fetch
|--------------------------------------------------------------------------
*/

$quote_number = '';
$quote_date   = '';

if (!empty($quotation_ids)) {

    $first_quotation_id = (int) $quotation_ids[0];

    $qry_quote_header = "
        SELECT q_no, cre_date
        FROM lead_quotepro
        WHERE sno = '".$first_quotation_id."'
        LIMIT 1
    ";

    $rs_quote_header = mysql_query(
        $qry_quote_header,
        $db
    ) or die(mysql_error($db));

    if (mysql_num_rows($rs_quote_header) > 0) {

        $row_quote_header = mysql_fetch_assoc(
            $rs_quote_header
        );

        $quote_number = $row_quote_header['q_no'];

        if (
            !empty($row_quote_header['cre_date']) &&
            $row_quote_header['cre_date'] != '0000-00-00'
        ) {
            $quote_date = date(
                'd-m-Y',
                strtotime($row_quote_header['cre_date'])
            );
        }
    }
}

if (!empty($quotation_ids))
	

{
    $quotation_id_string = implode(',', $quotation_ids);


    $qry_quotation = "
        SELECT
            lq.sno AS quotation_id,
            lq.q_no,

            lqt.sno AS quotation_trans_id,
            lqt.product,
            lqt.description,
            lqt.price,
            lqt.tax_prst,
            lqt.amount,

            lqt.service_id,
            lqt.quotation_category_id,
            lqt.quotation_service_id,

            qsc.id AS category_id,
            qsc.category_name,
            qsc.sort_order AS category_sort_order,

            qsm.id AS quotation_master_id,
            qsm.service_name,
            qsm.description AS master_description,
            qsm.timeline,
            qsm.service_type,
            qsm.sort_order AS service_sort_order

        FROM lead_quotepro AS lq

        INNER JOIN lead_quotepro_trans AS lqt
            ON lqt.q_id = lq.sno

        LEFT JOIN quotation_service_category AS qsc
            ON qsc.id = lqt.quotation_category_id

        LEFT JOIN quotation_service_master AS qsm
            ON qsm.id = lqt.quotation_service_id

        WHERE lq.sno IN (".$quotation_id_string.")

        ORDER BY
            qsc.sort_order ASC,
            qsc.id ASC,
            qsm.sort_order ASC,
            qsm.id ASC,
            lqt.sno ASC
    ";


    $rs_quotation = mysql_query(
        $qry_quotation,
        $db
    ) or die(mysql_error($db));


    /*
    |--------------------------------------------------------------------------
    | Category Wise Group
    |--------------------------------------------------------------------------
    */

    $quotation_categories = array();


    while ($row_quotation = mysql_fetch_assoc($rs_quotation))
    {
        $category_id = intval(
            $row_quotation['category_id']
        );


        $category_name = trim(
            $row_quotation['category_name']
        );


        if ($category_name == '')
        {
            $category_name = 'SERVICES';

            $category_id = 0;
        }


        /*
         * Category ID key use kar rahe hain
         */

        $category_key = $category_id;


        if (!isset($quotation_categories[$category_key]))
        {
            $quotation_categories[$category_key] = array(
                'category_name' => $category_name,
                'rows' => array()
            );
        }


        $quotation_categories[$category_key]['rows'][] =
            $row_quotation;
    }



    /*
    |--------------------------------------------------------------------------
    | Build Category Wise HTML
    |--------------------------------------------------------------------------
    */

    foreach ($quotation_categories as $category)
    {
        $category_name =
            $category['category_name'];


        /*
         * Outer table starts
         */

        $quotation_detail .= '

        <table
            cellpadding="0"
            cellspacing="0"
            style="
                width:100%;
                border-collapse:collapse;
                margin-bottom:35px;
                font-family:Arial, sans-serif;
                font-size:13px;
            "
        >

            <tr>
                <td
                    colspan="4"
                    style="
                        border:1px solid #666;
                        padding:16px 25px;
                        font-size:18px;
                        font-weight:bold;
                        color:#dd9400;
                        text-align:left;
                    "
                >
                    '.strtoupper(
                        htmlspecialchars(
                            $category_name,
                            ENT_QUOTES
                        )
                    ).'
                </td>
            </tr>


            <tr>

                <th
                    style="
                        width:50%;
                        border:1px solid #666;
                        padding:12px 5px;
                        color:#a52a2a;
                        text-align:left;
                        vertical-align:middle;
                        font-weight:bold;
                    "
                >
                    Registration / Licence
                </th>


                <th
                    style="
                        width:25%;
                        border:1px solid #666;
                        padding:12px 5px;
                        color:#a52a2a;
                        text-align:left;
                        vertical-align:middle;
                        font-weight:bold;
                    "
                >
                    Our Fee
                    <br>
                    (Incl. Prof. Charges)
                </th>


                <th
                    style="
                        width:13%;
                        border:1px solid #666;
                        padding:12px 5px;
                        color:#a52a2a;
                        text-align:left;
                        vertical-align:middle;
                        font-weight:bold;
                    "
                >
                    Timeline
                </th>


                <th
                    style="
                        width:12%;
                        border:1px solid #666;
                        padding:12px 5px;
                        color:#a52a2a;
                        text-align:left;
                        vertical-align:middle;
                        font-weight:bold;
                    "
                >
                    Type
                </th>

            </tr>

        ';



        /*
        |--------------------------------------------------------------------------
        | Category Services
        |--------------------------------------------------------------------------
        */

        foreach ($category['rows'] as $service_row)
        {
            /*
             * Service Name
             */

            $service_name = trim(
                $service_row['service_name']
            );


            if ($service_name == '')
            {
                $service_name =
                    $service_row['product'];
            }


            /*
             * Quotation ke time edited description ko priority
             */

            $description = trim(
                $service_row['description']
            );


            if ($description == '')
            {
                $description = trim(
                    $service_row['master_description']
                );
            }


            /*
             * Actual quoted price
             */

            $price = floatval(
                $service_row['price']
            );


            $timeline = trim(
                $service_row['timeline']
            );


            $service_type = trim(
                $service_row['service_type']
            );


            /*
             * Price formatting
             */

            if ($price == intval($price))
            {
                $formatted_price =
                    '₹'.number_format(
                        $price,
                        0
                    );
            }
            else
            {
                $formatted_price =
                    '₹'.number_format(
                        $price,
                        2
                    );
            }


            /*
             * Service + Description
             */

            $service_content = '

                <div style="
                    font-weight:bold;
                    margin-bottom:12px;
                ">
                    '.htmlspecialchars(
                        $service_name,
                        ENT_QUOTES
                    ).'
                </div>

            ';


            if ($description != '')
            {
                $service_content .= '

                    <div style="
                        line-height:1.6;
                        font-weight:normal;
                    ">
                        '.nl2br(
                            htmlspecialchars(
                                $description,
                                ENT_QUOTES
                            )
                        ).'
                    </div>

                ';
            }



            /*
             * Row
             */

            $quotation_detail .= '

                <tr>


                    <td
                        style="
                            width:50%;
                            border:1px solid #666;
                            padding:14px 5px;
                            vertical-align:top;
                            line-height:1.5;
                        "
                    >
                        '.$service_content.'
                    </td>


                    <td
                        style="
                            width:25%;
                            border:1px solid #666;
                            padding:14px 5px;
                            vertical-align:middle;
                            font-weight:bold;
                        "
                    >

                        <span style="
                            background-color:#f0c42d;
                            padding:1px 3px;
                            font-weight:bold;
                        ">
                            '.$formatted_price.'
                        </span>

                    </td>


                    <td
                        style="
                            width:13%;
                            border:1px solid #666;
                            padding:14px 5px;
                            vertical-align:middle;
                            font-weight:bold;
                            line-height:1.5;
                        "
                    >
                        '.htmlspecialchars(
                            $timeline,
                            ENT_QUOTES
                        ).'
                    </td>


                    <td
                        style="
                            width:12%;
                            border:1px solid #666;
                            padding:14px 5px;
                            vertical-align:middle;
                            font-weight:bold;
                            color:#d99000;
                            line-height:1.5;
                        "
                    >
                        '.htmlspecialchars(
                            $service_type,
                            ENT_QUOTES
                        ).'
                    </td>


                </tr>

            ';
        }


        /*
         * Close category table
         */

        $quotation_detail .= '

        </table>

        ';
    }
}




/*
|--------------------------------------------------------------------------
| Company Registration Table
|--------------------------------------------------------------------------
*/

$company_registration_table = '';
$company_registration_rows = '';
$company_registration_total = 0;

if (!empty($quotation_ids)) {

    $quotation_id_string = implode(',', $quotation_ids);

    $qry_company_registration = "
        SELECT
            lq.sno AS quotation_id,
            lqt.sno AS quotation_trans_id,
            lqt.product,
            lqt.description,
            lqt.price,
            lqt.amount,
            lqt.quotation_category_id,

            qsc.category_name,

            qsm.service_name,
            qsm.service_type

        FROM lead_quotepro AS lq

        INNER JOIN lead_quotepro_trans AS lqt
            ON lqt.q_id = lq.sno

        LEFT JOIN quotation_service_category AS qsc
            ON qsc.id = lqt.quotation_category_id

        LEFT JOIN quotation_service_master AS qsm
            ON qsm.id = lqt.quotation_service_id

        WHERE lq.sno IN (".$quotation_id_string.")

        ORDER BY
            qsc.sort_order ASC,
            qsc.id ASC,
            qsm.sort_order ASC,
            qsm.id ASC,
            lqt.sno ASC
    ";

    $rs_company_registration = mysql_query(
        $qry_company_registration,
        $db
    ) or die(mysql_error($db));


    while ($row_company_registration = mysql_fetch_assoc(
        $rs_company_registration
    )) {

        /*
         * If you want only a particular category,
         * uncomment this condition after checking
         * your actual category name.
         */
        /*
        $category_name = strtolower(
            trim($row_company_registration['category_name'])
        );

        if (
            strpos($category_name, 'company') === false &&
            strpos($category_name, 'registration') === false &&
            strpos($category_name, 'llp') === false
        ) {
            continue;
        }
        */


        $service_name = trim(
            $row_company_registration['service_name']
        );

        if ($service_name == '') {
            $service_name = trim(
                $row_company_registration['product']
            );
        }

        if ($service_name == '') {
            $service_name = 'Service';
        }

        $quantity = 1;

        $fee_type = trim(
            $row_company_registration['service_type']
        );

        if ($fee_type == '') {
            $fee_type = 'Fixed';
        }

        $amount = floatval(
            $row_company_registration['amount']
        );

        if ($amount <= 0) {
            $amount = floatval(
                $row_company_registration['price']
            );
        }

        $company_registration_total += $amount;

        $company_registration_rows .= '
            <tr>
                <td style="
                    width:40%;
                    border:1px solid #555555;
                    padding:8px;
                    vertical-align:middle;
                    text-align:left;
                ">
                    '.htmlspecialchars(
                        $service_name,
                        ENT_QUOTES
                    ).'
                </td>

                <td style="
                    width:15%;
                    border:1px solid #555555;
                    padding:8px;
                    vertical-align:middle;
                    text-align:left;
                ">
                    '.$quantity.'
                </td>

                <td style="
                    width:20%;
                    border:1px solid #555555;
                    padding:8px;
                    vertical-align:middle;
                    text-align:left;
                ">
                    '.htmlspecialchars(
                        $fee_type,
                        ENT_QUOTES
                    ).'
                </td>

                <td style="
                    width:25%;
                    border:1px solid #555555;
                    padding:8px;
                    vertical-align:middle;
                    text-align:left;
                ">
                    ₹'.number_format($amount, 2).'
                </td>
            </tr>
        ';
    }


    if ($company_registration_rows != '') {

        $company_registration_table = '
            <table cellpadding="0" cellspacing="0" style="
                width:100%;
                border-collapse:collapse;
                font-family:Georgia, Times New Roman, serif;
                font-size:13px;
                margin:8px 0 15px 0;
            ">
                <thead>
                    <tr>
                        <th style="
                            width:40%;
                            background-color:#ffffff;
                            color:#ffffff !important;
                            border:1px solid #4d0a14;
                            padding:8px;
                            text-align:left;
                        ">Service</th>

                        <th style="
                            width:15%;
                            background-color:#ffffff;
                            color:#ffffff !important;
                            border:1px solid #4d0a14;
                            padding:8px;
                            text-align:left;
                        ">Qty</th>

                        <th style="
                            width:20%;
                            background-color:#ffffff;
                            color:#ffffff !important;
                            border:1px solid #4d0a14;
                            padding:8px;
                            text-align:left;
                        ">Fee Type</th>

                        <th style="
                            width:25%;
                            background-color:#ffffff;
                            color:#ffffff !important;
                            border:1px solid #4d0a14;
                            padding:8px;
                            text-align:left;
                        ">Amount (INR)</th>
                    </tr>
                </thead>

                <tbody>
                    '.$company_registration_rows.'

                    <tr>
                        <td colspan="3" style="
                            border:1px solid #555555;
                            padding:8px;
                            background-color:#ffffff;
                            font-weight:bold;
                            text-align:left;
                        ">
                            Grand Total
                        </td>

                        <td style="
                            border:1px solid #555555;
                            padding:8px;
                            background-color:#ffffff;
                            font-weight:bold;
                            text-align:left;
                        ">
                            ₹'.number_format(
                                $company_registration_total,
                                2
                            ).'
                        </td>
                    </tr>
                </tbody>
            </table>
        ';
    }
}


/*
|--------------------------------------------------------------------------
| ESOP Package Details
|--------------------------------------------------------------------------
*/

$esop_package = '';

if (!empty($quotation_ids))
{
    $quotation_id_string = implode(',', $quotation_ids);

    $qry_esop_package = "
        SELECT
            lqt.sno,
            lqt.product,
            lqt.description,
            lqt.price,
            qsm.setup_fee,
            lqt.tax_prst,
            lqt.amount,

            qsc.category_name,

            qsm.service_name,
            qsm.description AS master_description,
            qsm.timeline,
            qsm.service_type

        FROM lead_quotepro_trans AS lqt

        LEFT JOIN quotation_service_category AS qsc
            ON qsc.id = lqt.quotation_category_id

        LEFT JOIN quotation_service_master AS qsm
            ON qsm.id = lqt.quotation_service_id

        WHERE lqt.q_id IN (".$quotation_id_string.")

        ORDER BY
            qsc.sort_order ASC,
            qsm.sort_order ASC,
            lqt.sno ASC
    ";

    $rs_esop_package = mysql_query(
        $qry_esop_package,
        $db
    ) or die(mysql_error($db));


    if (mysql_num_rows($rs_esop_package) > 0)
    {
        $esop_package .= '
        <table
            cellpadding="0"
            cellspacing="0"
            style="
                width:100%;
                border-collapse:collapse;
                font-family:Arial, sans-serif;
                font-size:13px;
            "
        >

            <tr>
                <th style="
                    border:1px solid #666;
                    padding:10px;
                    text-align:left;
                ">
                    Package / Service
                </th>

                <th style="
                    border:1px solid #666;
                    padding:10px;
                    text-align:left;
                ">
                    Description
                </th>

                <th style="
                    border:1px solid #666;
                    padding:10px;
                    text-align:left;
                ">
                    Professional Fee
                </th>

                <th style="
                    border:1px solid #666;
                    padding:10px;
                    text-align:left;
                ">
                    Setup Fee
                </th>

                <th style="
                    border:1px solid #666;
                    padding:10px;
                    text-align:left;
                ">
                    Timeline
                </th>

                <th style="
                    border:1px solid #666;
                    padding:10px;
                    text-align:left;
                ">
                    Type
                </th>
            </tr>
        ';


        while ($row_package = mysql_fetch_assoc($rs_esop_package))
        {
            /*
            |--------------------------------------------------------------------------
            | Service Name
            |--------------------------------------------------------------------------
            */

            $package_service_name = trim(
                $row_package['service_name']
            );

            if ($package_service_name == '')
            {
                $package_service_name = trim(
                    $row_package['product']
                );
            }


            /*
            |--------------------------------------------------------------------------
            | Description
            |--------------------------------------------------------------------------
            */

            $package_description = trim(
                $row_package['description']
            );

            if ($package_description == '')
            {
                $package_description = trim(
                    $row_package['master_description']
                );
            }


            /*
            |--------------------------------------------------------------------------
            | Fees
            |--------------------------------------------------------------------------
            */

            $package_price = floatval(
                $row_package['price']
            );

            $package_setup_fee = floatval(
                $row_package['setup_fee']
            );


            $formatted_package_price =
                '₹'.number_format(
                    $package_price,
                    2
                );


            $formatted_setup_fee =
                '₹'.number_format(
                    $package_setup_fee,
                    2
                );


            /*
            |--------------------------------------------------------------------------
            | Row
            |--------------------------------------------------------------------------
            */

            $esop_package .= '

                <tr>

                    <td style="
                        border:1px solid #666;
                        padding:10px;
                        vertical-align:top;
                        font-weight:bold;
                    ">
                        '.htmlspecialchars(
                            $package_service_name,
                            ENT_QUOTES
                        ).'
                    </td>


                    <td style="
                        border:1px solid #666;
                        padding:10px;
                        vertical-align:top;
                        line-height:1.5;
                    ">
                        '.nl2br(
                            htmlspecialchars(
                                $package_description,
                                ENT_QUOTES
                            )
                        ).'
                    </td>


                    <td style="
                        border:1px solid #666;
                        padding:10px;
                        vertical-align:middle;
                        font-weight:bold;
                    ">
                        '.$formatted_package_price.'
                    </td>


                    <td style="
                        border:1px solid #666;
                        padding:10px;
                        vertical-align:middle;
                        font-weight:bold;
                    ">
                        '.$formatted_setup_fee.'
                    </td>


                    <td style="
                        border:1px solid #666;
                        padding:10px;
                        vertical-align:middle;
                    ">
                        '.htmlspecialchars(
                            $row_package['timeline'],
                            ENT_QUOTES
                        ).'
                    </td>


                    <td style="
                        border:1px solid #666;
                        padding:10px;
                        vertical-align:middle;
                    ">
                        '.htmlspecialchars(
                            $row_package['service_type'],
                            ENT_QUOTES
                        ).'
                    </td>

                </tr>
            ';
        }


        $esop_package .= '

        </table>

        ';
    }
}

	
	$query1 = "select * from agreement_template where company_id = '$company_id' and service = '$service'";
	$result = mysql_query($query1, $db) or die (mysql_error($db));
	$row1 = mysql_fetch_array($result);
	$agreement_template = $row1['content'];

	$status_approved = $rowtransv1['approve'];


	$qrytransv="select * from customer where company_id='$company_id' and sno = '".$get_sno_decode."'";
	$rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
    $rowtransv1 = mysql_fetch_array($rstransv);



    $gst = $rowtransv1['pan'];
    $customer_id = $rowtransv1['sno'];
    $date_of_issue = $rowtransv1['date_of_issue'];
    $name = $rowtransv1['userid'];
    $company1 = $rowtransv1['name'];
    $address = $rowtransv1['address'];
    $pan = $rowtransv1['pan'];
    $email = $rowtransv1['email'];
    $contact = $rowtransv1['contact'];
    $tid = $rowtransv1['tid'];
    $c_dob = $rowtransv1['c_dob'];
    $types_of_instrument = $rowtransv1['types_of_instrument'];
    $folio1 = $rowtransv1['folio1'];
    $folio2 = $rowtransv1['folio2'];
    $folio3 = $rowtransv1['folio3'];
    $folio4 = $rowtransv1['folio4'];
    $folio5 = $rowtransv1['folio5'];
    $folio6 = $rowtransv1['folio6'];
    $folio7 = $rowtransv1['folio7'];
    $folio8 = $rowtransv1['folio8'];
    $folio9 = $rowtransv1['folio9'];
    $folio10 = $rowtransv1['folio10'];
    $name_of_script1 = $rowtransv1['name_of_script1'];
    $name_of_script2 = $rowtransv1['name_of_script2'];
    $name_of_script3 = $rowtransv1['name_of_script3'];
    $name_of_script4 = $rowtransv1['name_of_script4'];
    $name_of_script5 = $rowtransv1['name_of_script5'];
    $name_of_script6 = $rowtransv1['name_of_script6'];
    $name_of_script7 = $rowtransv1['name_of_script7'];
    $name_of_script8 = $rowtransv1['name_of_script8'];
    $name_of_script9 = $rowtransv1['name_of_script9'];
    $name_of_script10 = $rowtransv1['name_of_script10'];
    $company_agrement = $rowtransv1['company_agrement'];
    $no_of_shares = $rowtransv1['no_of_shares'];
    $rta_name = $rowtransv1['rta_name'];
    $price_of_shares = $rowtransv1['price_of_shares'];
    $value_of_shares = $rowtransv1['value_of_shares'];
    $fixxed_fee = $rowtransv1['fixxed_fee'];
    $client_shall_pay = $rowtransv1['client_shall_pay'];
    $amount_payble_by_client = $rowtransv1['amount_payble_by_client'];
    $on_account_advance = $rowtransv1['on_account_advance'];

    $no_of_shares1  = $rowtransv1['no_of_shares1'];
    $no_of_shares2  = $rowtransv1['no_of_shares2'];
    $no_of_shares3  = $rowtransv1['no_of_shares3'];
    $no_of_shares4  = $rowtransv1['no_of_shares4'];
    $no_of_shares5  = $rowtransv1['no_of_shares5'];
    $no_of_shares6  = $rowtransv1['no_of_shares6'];
    $no_of_shares7  = $rowtransv1['no_of_shares7'];
    $no_of_shares8  = $rowtransv1['no_of_shares8'];
    $no_of_shares9  = $rowtransv1['no_of_shares9'];
    $no_of_shares10  = $rowtransv1['no_of_shares10'];
    $price_of_shares1  = $rowtransv1['price_of_shares1'];
    $price_of_shares2  = $rowtransv1['price_of_shares2'];
    $price_of_shares3  = $rowtransv1['price_of_shares3'];
    $price_of_shares4  = $rowtransv1['price_of_shares4'];
    $price_of_shares5  = $rowtransv1['price_of_shares5'];
    $price_of_shares6  = $rowtransv1['price_of_shares6'];
    $price_of_shares7  = $rowtransv1['price_of_shares7'];
    $price_of_shares8  = $rowtransv1['price_of_shares8'];
    $price_of_shares9  = $rowtransv1['price_of_shares9'];
    $price_of_shares10  = $rowtransv1['price_of_shares10'];
    $value_of_shares1  = $rowtransv1['value_of_shares1'];
    $value_of_shares2  = $rowtransv1['value_of_shares2'];
    $value_of_shares3  = $rowtransv1['value_of_shares3'];
    $value_of_shares4  = $rowtransv1['value_of_shares4'];
    $value_of_shares5  = $rowtransv1['value_of_shares5'];
    $value_of_shares6  = $rowtransv1['value_of_shares6'];
    $value_of_shares7  = $rowtransv1['value_of_shares7'];
    $value_of_shares8  = $rowtransv1['value_of_shares8'];
    $value_of_shares9  = $rowtransv1['value_of_shares9'];
    $value_of_shares10  = $rowtransv1['value_of_shares10'];
    $muds_fee_option1  = $rowtransv1['muds_fee_option1'];
    $muds_fee_option2  = $rowtransv1['muds_fee_option2'];
    $muds_fee_option3  = $rowtransv1['muds_fee_option3'];
    $muds_fee_option4  = $rowtransv1['muds_fee_option4'];
    $muds_fee_option5  = $rowtransv1['muds_fee_option5'];
    $muds_fee_option6  = $rowtransv1['muds_fee_option5'];
    $muds_fee_option7  = $rowtransv1['muds_fee_option5'];
    $muds_fee_option8  = $rowtransv1['muds_fee_option5'];
    $muds_fee_option9  = $rowtransv1['muds_fee_option5'];
    $muds_fee_option10  = $rowtransv1['muds_fee_option5'];
    $percentage1  = $rowtransv1['percentage1'];
    $percentage2  = $rowtransv1['percentage2'];
    $percentage3  = $rowtransv1['percentage3'];
    $percentage4  = $rowtransv1['percentage4'];
    $percentage5  = $rowtransv1['percentage5'];
    $percentage6  = $rowtransv1['percentage6'];
    $percentage7  = $rowtransv1['percentage7'];
    $percentage8  = $rowtransv1['percentage8'];
    $percentage9  = $rowtransv1['percentage9'];
    $percentage10  = $rowtransv1['percentage10'];
    $fixed_fee1  = $rowtransv1['fixed_fee1'];
    $fixed_fee2  = $rowtransv1['fixed_fee2'];
    $fixed_fee3  = $rowtransv1['fixed_fee3'];
    $fixed_fee4  = $rowtransv1['fixed_fee4'];
    $fixed_fee5  = $rowtransv1['fixed_fee5'];
    $fixed_fee6  = $rowtransv1['fixed_fee6'];
    $fixed_fee7  = $rowtransv1['fixed_fee7'];
    $fixed_fee8  = $rowtransv1['fixed_fee8'];
    $fixed_fee9  = $rowtransv1['fixed_fee9'];
    $fixed_fee10  = $rowtransv1['fixed_fee10'];
    $on_account1  = $rowtransv1['on_account1'];
    $on_account2  = $rowtransv1['on_account2'];
    $on_account3  = $rowtransv1['on_account3'];
    $on_account4  = $rowtransv1['on_account4'];
    $on_account5  = $rowtransv1['on_account5'];
    $on_account6  = $rowtransv1['on_account6'];
    $on_account7  = $rowtransv1['on_account7'];
    $on_account8  = $rowtransv1['on_account8'];
    $on_account9  = $rowtransv1['on_account9'];
    $on_account10  = $rowtransv1['on_account10'];



    $stShareholder1  = $rowtransv1['1stShareholder1'];
    $stShareholder2  = $rowtransv1['1stShareholder2'];
    $stShareholder3  = $rowtransv1['1stShareholder3'];
    $stShareholder4  = $rowtransv1['1stShareholder4'];
    $stShareholder5  = $rowtransv1['1stShareholder5'];
    $stShareholder6  = $rowtransv1['1stShareholder6'];
    $stShareholder7  = $rowtransv1['1stShareholder7'];
    $stShareholder8  = $rowtransv1['1stShareholder8'];
    $stShareholder9  = $rowtransv1['1stShareholder9'];
    $stShareholder10  = $rowtransv1['1stShareholder10'];
    $JT2ndholder1  = $rowtransv1['JT2ndholder1'];
    $JT2ndholder2  = $rowtransv1['JT2ndholder2'];
    $JT2ndholder3  = $rowtransv1['JT2ndholder3'];
    $JT2ndholder4  = $rowtransv1['JT2ndholder4'];
    $JT2ndholder5  = $rowtransv1['JT2ndholder5'];
    $JT2ndholder6  = $rowtransv1['JT2ndholder6'];
    $JT2ndholder7  = $rowtransv1['JT2ndholder7'];
    $JT2ndholder8  = $rowtransv1['JT2ndholder8'];
    $JT2ndholder9  = $rowtransv1['JT2ndholder9'];
    $JT2ndholder10  = $rowtransv1['JT2ndholder10'];
    $JT3ndholder1  = $rowtransv1['JT3ndholder1'];
    $JT3ndholder2  = $rowtransv1['JT3ndholder2'];
    $JT3ndholder3  = $rowtransv1['JT3ndholder3'];
    $JT3ndholder4  = $rowtransv1['JT3ndholder4'];
    $JT3ndholder5  = $rowtransv1['JT3ndholder5'];
    $JT3ndholder6  = $rowtransv1['JT3ndholder6'];
    $JT3ndholder7  = $rowtransv1['JT3ndholder7'];
    $JT3ndholder8  = $rowtransv1['JT3ndholder8'];
    $JT3ndholder9  = $rowtransv1['JT3ndholder9'];
    $JT3ndholder10  = $rowtransv1['JT3ndholder10'];
    $CertificatesAvailable1  = $rowtransv1['CertificatesAvailable1'];
    $CertificatesAvailable2  = $rowtransv1['CertificatesAvailable2'];
    $CertificatesAvailable3  = $rowtransv1['CertificatesAvailable3'];
    $CertificatesAvailable4  = $rowtransv1['CertificatesAvailable4'];
    $CertificatesAvailable5  = $rowtransv1['CertificatesAvailable5'];
    $CertificatesAvailable6  = $rowtransv1['CertificatesAvailable6'];
    $CertificatesAvailable7  = $rowtransv1['CertificatesAvailable7'];
    $CertificatesAvailable8  = $rowtransv1['CertificatesAvailable8'];
    $CertificatesAvailable9  = $rowtransv1['CertificatesAvailable9'];
    $CertificatesAvailable10  = $rowtransv1['CertificatesAvailable10'];
    $Case_of_original1  = $rowtransv1['Case_of_original1'];
    $Case_of_original2  = $rowtransv1['Case_of_original2'];
    $Case_of_original3  = $rowtransv1['Case_of_original3'];
    $Case_of_original4  = $rowtransv1['Case_of_original4'];
    $Case_of_original5  = $rowtransv1['Case_of_original5'];
    $Case_of_original6  = $rowtransv1['Case_of_original6'];
    $Case_of_original7  = $rowtransv1['Case_of_original7'];
    $Case_of_original8  = $rowtransv1['Case_of_original8'];
    $Case_of_original9  = $rowtransv1['Case_of_original9'];
    $Case_of_original10  = $rowtransv1['Case_of_original10'];
    $case_of_name_change1  = $rowtransv1['case_of_name_change1'];
    $case_of_name_change2  = $rowtransv1['case_of_name_change2'];
    $case_of_name_change3  = $rowtransv1['case_of_name_change3'];
    $case_of_name_change4  = $rowtransv1['case_of_name_change4'];
    $case_of_name_change5  = $rowtransv1['case_of_name_change5'];
    $case_of_name_change6  = $rowtransv1['case_of_name_change6'];
    $case_of_name_change7  = $rowtransv1['case_of_name_change7'];
    $case_of_name_change8  = $rowtransv1['case_of_name_change8'];
    $case_of_name_change9  = $rowtransv1['case_of_name_change9'];
    $case_of_name_change10  = $rowtransv1['case_of_name_change10'];
    $Address_Change1  = $rowtransv1['Address_Change1'];
    $Address_Change2  = $rowtransv1['Address_Change2'];
    $Address_Change3  = $rowtransv1['Address_Change3'];
    $Address_Change4  = $rowtransv1['Address_Change4'];
    $Address_Change5  = $rowtransv1['Address_Change5'];
    $Address_Change6  = $rowtransv1['Address_Change6'];
    $Address_Change7  = $rowtransv1['Address_Change7'];
    $Address_Change8  = $rowtransv1['Address_Change8'];
    $Address_Change9  = $rowtransv1['Address_Change9'];
    $Address_Change10  = $rowtransv1['Address_Change10'];
    $CorporateAction1  = $rowtransv1['CorporateAction1'];
    $CorporateAction2  = $rowtransv1['CorporateAction2'];
    $CorporateAction3  = $rowtransv1['CorporateAction3'];
    $CorporateAction4  = $rowtransv1['CorporateAction4'];
    $CorporateAction5  = $rowtransv1['CorporateAction5'];
    $CorporateAction6  = $rowtransv1['CorporateAction6'];
    $CorporateAction7  = $rowtransv1['CorporateAction7'];
    $CorporateAction8  = $rowtransv1['CorporateAction8'];
    $CorporateAction9  = $rowtransv1['CorporateAction9'];
    $CorporateAction10  = $rowtransv1['CorporateAction10'];
    $Case_History1  = $rowtransv1['Case_History1'];
    $Case_History2  = $rowtransv1['Case_History2'];
    $Case_History3  = $rowtransv1['Case_History3'];
    $Case_History4  = $rowtransv1['Case_History4'];
    $Case_History5  = $rowtransv1['Case_History5'];
    $Case_History6  = $rowtransv1['Case_History6'];
    $Case_History7  = $rowtransv1['Case_History7'];
    $Case_History8  = $rowtransv1['Case_History8'];
    $Case_History9  = $rowtransv1['Case_History9'];
    $Case_History10  = $rowtransv1['Case_History10'];
    $Drive_Link1  = $rowtransv1['Drive_Link1'];
    $Drive_Link2  = $rowtransv1['Drive_Link2'];
    $Drive_Link3  = $rowtransv1['Drive_Link3'];
    $Drive_Link4  = $rowtransv1['Drive_Link4'];
    $Drive_Link5  = $rowtransv1['Drive_Link5'];
    $Drive_Link6  = $rowtransv1['Drive_Link6'];
    $Drive_Link7  = $rowtransv1['Drive_Link7'];
    $Drive_Link8  = $rowtransv1['Drive_Link8'];
    $Drive_Link9  = $rowtransv1['Drive_Link9'];
    $Drive_Link10  = $rowtransv1['Drive_Link10'];
    $RTA_Name1  = $rowtransv1['RTA_Name1'];
    $RTA_Name2  = $rowtransv1['RTA_Name2'];
    $RTA_Name3  = $rowtransv1['RTA_Name3'];
    $RTA_Name4  = $rowtransv1['RTA_Name4'];
    $RTA_Name5  = $rowtransv1['RTA_Name5'];
    $RTA_Name6  = $rowtransv1['RTA_Name6'];
    $RTA_Name7  = $rowtransv1['RTA_Name7'];
    $RTA_Name8  = $rowtransv1['RTA_Name8'];
    $RTA_Name9  = $rowtransv1['RTA_Name9'];
    $RTA_Name10  = $rowtransv1['RTA_Name10'];
   
    


        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
        //---------------------------------------------------------------// 
        /*-------------*/   include_once("head.php");       /*----------*/
        /*-------------*/   include_once("header.php");     /*----------*/
        /*-------------*/   include_once("sidebar.php");   /*----------*/
        //==============================================================// 
         
    ?>


<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
     
        
        <section class="cus-list">
            <div class="content-wrapper">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                     <!--BEGIN SAMPLE TABLE PORTLET-->
                        <!--<div class="portlet box yellow">

                            <div class="portlet-title">
                                <div class="caption pull-left">
                                  <i class="fa fa-cogs"></i>Compose/Edit SLA
                                </div>
                            </div>

                            <div class="portlet-body" style="display: block;">
-->
                <div class="box box-primary mar-t-20">
                  <div class="box-header">
                    <div class="caption">
                      <h4 class="box-title">Compose/Agreement </h4>
                    </div>
                    
                  </div>

                  <?php
                  $demo  ="demo";

                   ?>
                    <div class="box-body">
                                <form style="width: 100%;"  role="form" method="post" action="agreement_new.php?customer_id=<?php echo $_GET['customer_id'] ?> ">

						<input type="hidden" value="<?php echo $customer_id ?>" name="customer_id">
						<input type="hidden" value="<?php echo $service ?>" name="service">
						<?php 

						$qrytransv_customer="select userid from customer where sno ='".$_GET['customer_id']."'";
						$rstransv_customer = mysql_query($qrytransv_customer, $db) or die (mysql_error($db));
						$rowtransv_cus = mysql_fetch_array($rstransv_customer);

						$userid= $rowtransv_cus['userid'];

						?>


                                     <textarea class="ckeditor" name="editor1" id="editor1" >






                                      <?php
          
$qrytransv1="select * from agreement_variable where cust_id='".$_GET['customer_id']."'  ";  
$tablefollio .= '<table style="border: 2px solid blue; width:100%; background-color: #A6CBFF; text-align: left; border-collapse: collapse; "><tr><th style="width:20%; text-align: left;" >Folio No</th><th style="width:50%; text-align: left;">Company</th><th style="width:30%; text-align: left;">Number of Shares</th></tr>';
$rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
    while($rowtransv11 = mysql_fetch_assoc($rstransv1)){

  $tablefollio .=  '<table style="border: 2px solid black; width:100%; border-collapse: collapse; "> <tr> <td style="width:20%;text-align: left" >'.$rowtransv11['folio'].'</td><td style="width:50%;text-align: left" >'.$rowtransv11['name_of_script'].'</td><td style="width:30%;text-align: left">'.$rowtransv11['no_of_shares'].'</td></tr></table>';

 }









$qrytransv1="select * from agreement_variable where cust_id='".$_GET['customer_id']."'  ";
$table1 .= '<table style="border: 2px solid blue; width:100%; background-color: #A6CBFF; text-align: left; border-collapse: collapse; "><tr>
<th style="width:10%; text-align: left;" >Folio No</th>
<th style="width:20%; text-align: left;">Name oF Shares</th>
<th style="width:10%; text-align: left;">No of Shares</th>
<th style="width:10%; text-align: left;">Price of Shares</th>
<th style="width:10%; text-align: left;">Value of Shares</th>
<th style="width:10%; text-align: left;">Variable Fee option</th>
<th style="width:10%; text-align: left;">Fixed Fee option</th>
<th style="width:10%; text-align: left;">On Account Advance</th>
<th style="width:10%; text-align: left;">Broker</th></tr>';
$rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
    while($rowtransv11 = mysql_fetch_assoc($rstransv1)){

  $table1 .=  '<table style="border: 2px solid black; width:100%; border-collapse: collapse; "> <tr> 
  <td style="width:10%; text-align: left;" >'.$rowtransv11['folio'].'</td>
  <td style="width:20%;text-align: left;">'.$rowtransv11['name_of_script'].'</td>
  <td style="width:10%;text-align: left;">'.$rowtransv11['no_of_shares'].'</td>
  <td style="width:10%;text-align: left;">'.$rowtransv11['price_of_shares'].'</td>
  <td style="width:10%;text-align: left;">'.$rowtransv11['value_of_shares'].'</td>
  <td style="width:10%;text-align: left;">'.$rowtransv11['muds_fee_option'].'</td>
  <td style="width:10%;text-align: left;">'.$rowtransv11['fixed_fee'].'</td>
  <td style="width:10%;text-align: left;">'.$rowtransv11['on_account'].'</td>
  <td style="width:10%;text-align: left;">'.$rowtransv11['broker'].'</td></tr></table>'; 

 }




//  print_r($x);
// die; 

$qrytransv1="select * from agreement_variable where cust_id='".$_GET['customer_id']."'  ";
$table2 .= '<table style="border: 2px solid blue; width:100%; background-color: #A6CBFF; text-align: left; border-collapse: collapse; "><tr>
<th style="width:10%; text-align: left;" >Case Type</th>
<th style="width:8%; text-align: left;" >1st Shareholder</th>
<th style="width:8%; text-align: left;">JT. 2nd holder</th>
<th style="width:8%; text-align: left;">JT. 3rd holder</th>
<th style="width:8%; text-align: left;">Original Share Certificates Available or Not</th>
<th style="width:8%; text-align: left;">Case of original entitlement/ succession</th>
<th style="width:8%; text-align: left;">Any case of name change/not</th>
<th style="width:8%; text-align: left;">Address Change/not</th>
<th style="width:8%; text-align: left;">Corporate Action involved/not</th>
<th style="width:6%; text-align: left;">Case History information if Any</th>
<th style="width:6%; text-align: left;">Drive Link</th>
<th style="width:14%; text-align: left;">RTA Name</th></tr>';
$rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
    while($rowtransv11 = mysql_fetch_assoc($rstransv1)){

        $table2 .=  '<table style="border: 2px solid black; width:100%; border-collapse: collapse; "> <tr> 
		<td style="width:10%;text-align: left" >'.$rowtransv11['case_type_n'].'</td>
		<td style="width:8%;text-align: left" >'.$rowtransv11['1stShareholder'].'</td>
		<td style="width:8%;text-align: left">'.$rowtransv11['JT2ndholder'].'</td>
		<td style="width:8%;text-align: left">'.$rowtransv11['JT3ndholder'].'</td>
		<td style="width:8%;text-align: left">'.$rowtransv11['CertificatesAvailable'].'</td>
		<td style="width:8%;text-align: left">'.$rowtransv11['Case_of_original'].'</td>
		<td style="width:8%;text-align: left">'.$rowtransv11['case_of_name_change'].'</td>
		<td style="width:8%;text-align: left">'.$rowtransv11['Address_Change'].'</td>
		<td style="width:8%;text-align: left">'.$rowtransv11['CorporateAction'].'</td>
		<td style="width:6%;text-align: left">'.$rowtransv11['Case_History'].'</td>
		<td style="width:6%;text-align: left">'.$rowtransv11['Drive_Link'].'</td>
		<td style="width:14%;text-align: left">'.$rowtransv11['RTA_Name'].'</td></tr></table>';
    }
	
	
	$cust_id = $_GET['customer_id'];
	 $qrytransv_milestone="select * from stage_milestone where cust_id='$cust_id' and company_id = '$company_id' ORDER BY agreement_id"; 
$table3 .= '<table style="border: 2px solid blue; width:100%; background-color: #A6CBFF; text-align: left; border-collapse: collapse; "><tr>
<th style="width:10%; text-align: left;" >Folio No.</th>
<th style="width:20%; text-align: left;" >Name of shares</th>
<th style="width:25%; text-align: left;" >No of shares</th>
<th style="width:15%; text-align: left;" >Milestone Date</th>
<th style="width:15%; text-align: left;" >Milestone Stage</th>
<th style="width:15%; text-align: left;">Milestone Amount</th>

</tr>';
$rstransv_milestone = mysql_query($qrytransv_milestone, $db) or die (mysql_error($db));
    while($rowtransv_milestone = mysql_fetch_assoc($rstransv_milestone)){
		$agreement_id= $rowtransv_milestone['agreement_id'];
		
		$qry_agree_det= "select * from agreement_variable where sno='$agreement_id'";
		$row_agree= mysql_query($qry_agree_det, $db);
		$rowre_agree= mysql_fetch_assoc($row_agree);
		
		       
        $table3 .=  '<table style="border: 2px solid black; width:100%; border-collapse: collapse; "> <tr> 
		<td style="width:10%;text-align: left" >'.$rowre_agree['folio'].'</td>
		<td style="width:20%;text-align: left" >'.$rowre_agree['name_of_script'].'</td>
		<td style="width:25%;text-align: left" >'.$rowre_agree['no_of_shares'].'</td>
		<td style="width:15%;text-align: left" >'.$rowtransv_milestone['milestone_date'].'</td>
		<td style="width:15%;text-align: left" >'.$rowtransv_milestone['milestone_stage'].'</td>
		<td style="width:15%;text-align: left">'.$rowtransv_milestone['milestone_amount'].'</td>
		</tr></table>';   
    }



	$table4 = '
				<table style="border: 2px solid blue; width:100%; background-color: #A6CBFF; text-align: left; border-collapse: collapse; ">
					<thead>
					<tr style="background-color: #A6CBFF;!important">
						<th style="width:10%; text-align: left;" >Customer Name</th>
						<th style="width:10%; text-align: left;" >Document Type</th>
						<th style="width:10%; text-align: left;" >Required</th>
						<th style="width:10%; text-align: left;" >Prepared By</th>
						<th style="width:10%; text-align: left;" >Expense (₹)</th>
					</tr>	</thead></table>';  
	$table4 .= '<table style="border: 2px solid ; width:100%; text-align: left; border-collapse: collapse; ">
					<tbody>';
	$qry_regulatory_expenses="select * from regulatory_expenses where cust_id='$cust_id' and company_id = '$company_id' ORDER BY id ASC";
	$rs_regulatory_expenses = mysqli_query($conn, $qry_regulatory_expenses) or die (mysqli_error($conn));
	while($regulatory_expenses = mysqli_fetch_assoc($rs_regulatory_expenses)){
		
		
		$table4 .= '<tr>
					<td style="width:10%; text-align: left;" >'.$company1.'</td>
					<td style="width:10%; text-align: left;" >'.$regulatory_expenses['document_type'].'</td>
					<td style="width:10%; text-align: left;" >'.$regulatory_expenses['document_mandatory'].'</td>
					<td style="width:10%; text-align: left;" >'.$regulatory_expenses['prepared_by'].'</td>
					<td style="width:10%; text-align: left;" >'.$regulatory_expenses['expense_amount'].'</td>
					</tr>';
	}
	$table4 .= '</tbody></table>'; 
   
   




$cruent_date = date('d-m-Y');
	$vars = array(
	'{$tablefollio}'=>$tablefollio,
	'{$quotation_detail}' => $quotation_detail,
    '{$quote_number}' => $quote_number,
    '{$quote_date}'   => $quote_date,
	'{$company_registration_table}' => $company_registration_table,
	'{$esop_package}'      => $esop_package,
	'{$table2}'=>$table2,
	'{$table1}'=>$table1,
	'{$table3}'=>$table3,
	'{$table4}'=>$table4,
	'{$sub_company}' => $sub_company_name,
   '{$sub_company_logo}' =>	$sub_company_logo,
   '{$sub_company_full_name}' => $sub_company_full_name,
  '{$name}'       => $name,
  '{$agreement_ref_no}'       => $agreement_ref_no,
  '{$date_of_issue}'        => $date_of_issue,
  '{$company}' => $company1,
  '{$address}' => $address,
  '{$pan}' => $pan,
  '{$email}' => $email,
  '{$contact}' => $contact,
  '{$tid}' => $tid,
  '{$c_dob}' => $c_dob,
  '{$types_of_instrument}' => $types_of_instrument,
  '{$folio1}' => $folio1,
  '{$folio2}' => $folio2,
  '{$folio3}' => $folio3,
  '{$folio4}' => $folio4,
  '{$folio5}' => $folio5,
  '{$folio6}' => $folio6,
  '{$folio7}' => $folio7,
  '{$folio8}' => $folio8,
  '{$folio9}' => $folio9,
  '{$folio10}' => $folio10,
  '{$name_of_script1}' => $name_of_script1,
  '{$name_of_script2}' => $name_of_script2,
  '{$name_of_script3}' => $name_of_script3,
  '{$name_of_script4}' => $name_of_script4,
  '{$name_of_script5}' => $name_of_script5,
  '{$name_of_script6}' => $name_of_script6,
  '{$name_of_script7}' => $name_of_script7,
  '{$name_of_script8}' => $name_of_script8,
  '{$name_of_script9}' => $name_of_script9,
  '{$name_of_script10}' => $name_of_script10,
  '{$name_of_shares1}' => $name_of_script1,
  '{$name_of_shares2}' => $name_of_script2,
  '{$name_of_shares3}' => $name_of_script3,
  '{$name_of_shares4}' => $name_of_script4,
  '{$name_of_shares5}' => $name_of_script5,
  '{$name_of_shares6}' => $name_of_script6,
  '{$name_of_shares7}' => $name_of_script7,
  '{$name_of_shares8}' => $name_of_script8,
  '{$name_of_shares9}' => $name_of_script9,
  '{$name_of_shares10}' => $name_of_script10,


  '{$company_agrement}' => $company_agrement,
  '{$rta_name}' => $rta_name,
  '{$price_of_shares}' => $price_of_shares,
  '{$value_of_shares}' => $value_of_shares,
  '{$fixed_fee}' => $fixxed_fee,
  '{$client_shall_pay}' => $on_account1+$on_account2+$on_account3+$on_account4+$on_account5,
  '{$amount_payble_by_client}' => $amount_payble_by_client,
  '{$on_account_advance}' => $on_account_advance,


  '{$no_of_shares1}'  => $no_of_shares1,
    '{$no_of_shares2}'  => $no_of_shares2,
    '{$no_of_shares3}'  => $no_of_shares3,
    '{$no_of_shares4}'  => $no_of_shares4,
    '{$no_of_shares5}'  => $no_of_shares5,
    '{$no_of_shares6}'  => $no_of_shares6,
    '{$no_of_shares7}'  => $no_of_shares7,
    '{$no_of_shares8}'  => $no_of_shares8,
    '{$no_of_shares9}'  => $no_of_shares9,
    '{$no_of_shares10}'  => $no_of_shares10,
    '{$price_of_shares1}'  => $price_of_shares1,
    '{$price_of_shares2}'  => $price_of_shares2,
    '{$price_of_shares3}'  => $price_of_shares3,
    '{$price_of_shares4}'  => $price_of_shares4,
    '{$price_of_shares5}'  => $price_of_shares5,
    '{$price_of_shares6}'  => $price_of_shares6,
    '{$price_of_shares7}'  => $price_of_shares7,
    '{$price_of_shares8}'  => $price_of_shares8,
    '{$price_of_shares9}'  => $price_of_shares9,
    '{$price_of_shares10}'  => $price_of_shares10,
    '{$value_of_shares1}'  => $value_of_shares1,
    '{$value_of_shares2}'  => $value_of_shares2,
    '{$value_of_shares3}'  => $value_of_shares3,
    '{$value_of_shares4}'  => $value_of_shares4,
    '{$value_of_shares5}'  => $value_of_shares5,
    '{$value_of_shares6}'  => $value_of_shares6,
    '{$value_of_shares7}'  => $value_of_shares7,
    '{$value_of_shares8}'  => $value_of_shares8,
    '{$value_of_shares9}'  => $value_of_shares9,
    '{$value_of_shares10}'  => $value_of_shares10,
    '{$muds_fee_option1}'  => $muds_fee_option1,
    '{$muds_fee_option2}' => $muds_fee_option2,
    '{$muds_fee_option3}'  => $muds_fee_option3,
    '{$muds_fee_option4}'  => $muds_fee_option4,
    '{$muds_fee_option5}'  => $muds_fee_option5,
    '{$muds_fee_option6}'  => $muds_fee_option6,
    '{$muds_fee_option7}'  => $muds_fee_option7,
    '{$muds_fee_option8}'  => $muds_fee_option8,
    '{$muds_fee_option9}'  => $muds_fee_option9,
    '{$muds_fee_option10}'  => $muds_fee_option10,
    '{$percentage1}'  => $percentage1,
    '{$percentage2}'  => $percentage2,
    '{$percentage3}'  => $percentage3,
    '{$percentage4}'  => $percentage4,
    '{$percentage5}'  => $percentage5,
    '{$percentage6}'  => $percentage6,
    '{$percentage7}'  => $percentage7,
    '{$percentage8}'  => $percentage8,
    '{$percentage9}'  => $percentage9,
    '{$percentage10}'  => $percentage10,
    '{$fixed_fee1}'  => $fixed_fee1,
    '{$fixed_fee2}'  => $fixed_fee2,
    '{$fixed_fee3}'  => $fixed_fee3,
    '{$fixed_fee4}'  => $fixed_fee4,
    '{$fixed_fee5}'  => $fixed_fee5,
    '{$fixed_fee6}'  => $fixed_fee6,
    '{$fixed_fee7}'  => $fixed_fee7,
    '{$fixed_fee8}'  => $fixed_fee8,
    '{$fixed_fee9}'  => $fixed_fee9,
    '{$fixed_fee10}'  => $fixed_fee10,
    '{$on_account1}'  => $on_account1,
    '{$on_account2}' => $on_account2,
    '{$on_account3}'  => $on_account3,
    '{$on_account4}'  => $on_account4,
    '{$on_account5}'  => $on_account5,
    '{$on_account6}'  => $on_account6,
    '{$on_account7}'  => $on_account7,
    '{$on_account8}'  => $on_account8,
    '{$on_account9}'  => $on_account9,
    '{$on_account10}'  => $on_account10,


    '{$stShareholder1}' => $stShareholder1,
    '{$stShareholder2}' => $stShareholder2,
    '{$stShareholder3}' => $stShareholder3,
    '{$stShareholder4}' => $stShareholder4,
    '{$stShareholder5}' => $stShareholder5,
    '{$stShareholder6}' => $stShareholder6,
    '{$stShareholder7}' => $stShareholder7,
    '{$stShareholder8}' => $stShareholder8,
    '{$stShareholder9}' => $stShareholder9,
    '{$stShareholder10}' => $stShareholder10,
    '{$JT2ndholder1}' => $JT2ndholder1,
    '{$JT2ndholder2}' => $JT2ndholder2,
    '{$JT2ndholder3}' => $JT2ndholder3,
    '{$JT2ndholder4}' => $JT2ndholder4,
    '{$JT2ndholder5}' => $JT2ndholder5,
    '{$JT2ndholder6}' => $JT2ndholder6,
    '{$JT2ndholder7}' => $JT2ndholder7,
    '{$JT2ndholder8}' => $JT2ndholder8,
    '{$JT2ndholder9}' => $JT2ndholder9,
    '{$JT2ndholder10}' => $JT2ndholder10,
    '{$JT3ndholder1}' => $JT3ndholder1,
    '{$JT3ndholder2}' => $JT3ndholder2,
    '{$JT3ndholder3}' => $JT3ndholder3,
    '{$JT3ndholder4}' => $JT3ndholder4,
    '{$JT3ndholder5}' => $JT3ndholder5,
    '{$JT3ndholder6}' => $JT3ndholder6,
    '{$JT3ndholder7}' => $JT3ndholder7,
    '{$JT3ndholder8}' => $JT3ndholder8,
    '{$JT3ndholder9}' => $JT3ndholder9,
    '{$JT3ndholder10}' => $JT3ndholder10,
    '{$CertificatesAvailable1}' => $CertificatesAvailable1,
    '{$CertificatesAvailable2}' => $CertificatesAvailable2,
    '{$CertificatesAvailable3}' => $CertificatesAvailable3,
    '{$CertificatesAvailable4}' => $CertificatesAvailable4,
    '{$CertificatesAvailable5}' => $CertificatesAvailable5,
    '{$CertificatesAvailable6}' => $CertificatesAvailable6,
    '{$CertificatesAvailable7}' => $CertificatesAvailable7,
    '{$CertificatesAvailable8}' => $CertificatesAvailable8,
    '{$CertificatesAvailable9}' => $CertificatesAvailable9,
    '{$CertificatesAvailable10}' => $CertificatesAvailable10,
    '{$Case_of_original1}' => $Case_of_original1,
    '{$Case_of_original2}' => $Case_of_original2,
    '{$Case_of_original3}' => $Case_of_original3,
    '{$Case_of_original4}' => $Case_of_original4,
    '{$Case_of_original5}' => $Case_of_original5,
    '{$Case_of_original6}' => $Case_of_original6,
    '{$Case_of_original7}' => $Case_of_original7,
    '{$Case_of_original8}' => $Case_of_original8,
    '{$Case_of_original9}' => $Case_of_original9,
    '{$Case_of_original10}' => $Case_of_original10,
    '{$case_of_name_change1}' => $case_of_name_change1,
    '{$case_of_name_change2}' => $case_of_name_change2,
    '{$case_of_name_change3}' => $case_of_name_change3,
    '{$case_of_name_change4}' => $case_of_name_change4,
    '{$case_of_name_change5}' => $case_of_name_change5,
    '{$case_of_name_change6}' => $case_of_name_change6,
    '{$case_of_name_change7}' => $case_of_name_change7,
    '{$case_of_name_change8}' => $case_of_name_change8,
    '{$case_of_name_change9}' => $case_of_name_change9,
    '{$case_of_name_change10}' => $case_of_name_change10,
    '{$Address_Change1}' => $Address_Change1,
    '{$Address_Change2}' => $Address_Change2,
    '{$Address_Change3}' => $Address_Change3,
    '{$Address_Change4}' => $Address_Change4,
    '{$Address_Change5}' => $Address_Change5,
    '{$Address_Change6}' => $Address_Change6,
    '{$Address_Change7}' => $Address_Change7,
    '{$Address_Change8}' => $Address_Change8,
    '{$Address_Change9}' => $Address_Change9,
    '{$Address_Change10}' => $Address_Change10,
    '{$CorporateAction1}' => $CorporateAction1,
    '{$CorporateAction2}' => $CorporateAction2,
    '{$CorporateAction3}' => $CorporateAction3,
    '{$CorporateAction4}' => $CorporateAction4,
    '{$CorporateAction5}' => $CorporateAction5,
    '{$CorporateAction6}' => $CorporateAction6,
    '{$CorporateAction7}' => $CorporateAction7,
    '{$CorporateAction8}' => $CorporateAction8,
    '{$CorporateAction9}' => $CorporateAction9,
    '{$CorporateAction10}' => $CorporateAction10,
    '{$Case_History1}' => $Case_History1,
    '{$Case_History2}' => $Case_History2,
    '{$Case_History3}' => $Case_History3,
    '{$Case_History4}' => $Case_History4,
    '{$Case_History5}' => $Case_History5,
    '{$Case_History6}' => $Case_History6,
    '{$Case_History7}' => $Case_History7,
    '{$Case_History8}' => $Case_History8,
    '{$Case_History9}' => $Case_History9,
    '{$Case_History10}' => $Case_History10,
    '{$Drive_Link1}' => $Drive_Link1,
    '{$Drive_Link2}' => $Drive_Link2,
    '{$Drive_Link3}' => $Drive_Link3,
    '{$Drive_Link4}' => $Drive_Link4,
    '{$Drive_Link5}' => $Drive_Link5,
    '{$Drive_Link6}' => $Drive_Link6,
    '{$Drive_Link7}' => $Drive_Link7,
    '{$Drive_Link8}' => $Drive_Link8,
    '{$Drive_Link9}' => $Drive_Link9,
    '{$Drive_Link10}' => $Drive_Link10,
    '{$RTA_Name1}' => $RTA_Name1,
    '{$RTA_Name2}' => $RTA_Name2,
    '{$RTA_Name3}' => $RTA_Name3,
    '{$RTA_Name4}' => $RTA_Name4,
    '{$RTA_Name5}' => $RTA_Name5,
    '{$RTA_Name6}' => $RTA_Name6,
    '{$RTA_Name7}' => $RTA_Name7,
    '{$RTA_Name8}' => $RTA_Name8,
    '{$RTA_Name9}' => $RTA_Name9,
    '{$RTA_Name10}' => $RTA_Name10,
    '{$gst}' => $gst,
    '{$cruent_date}' => $cruent_date,


    '{$fixed_fee_total}' => $fixed_fee1+$fixed_fee2+$fixed_fee3+$fixed_fee4+$fixed_fee5+$fixed_fee5+$fixed_fee6+$fixed_fee7+$fixed_fee8+$fixed_fee9+$fixed_fee10,

);


 // print_r($vars);


 // die;

 



                                  echo strtr($agreement_template,$vars);



                                      // echo $rowtransv1['sla'];
                                       ?>

                                      </textarea>
                                   <br>



                                   <input type="hidden" name="customer_id" value="<?php echo $get_sno_decode; ?>">
                                   <center>

									<div class="form-actions " >
										<button type="submit" name="submit" class="btn btn-primary blue no-border-radius">Generate Agreement</button>
										<button type="reset" class="btn default no-border-radius">Reset</button>
									</div>

									</div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
      </div>
<!-- End : Your page Content -->
<script src="//cdn.ckeditor.com/4.5.7/full/ckeditor.js"></script>
<?php include_once("footer.php"); ?>


<?php
}

     ?>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

  <script>


    $(document).ready(function(){
var save = $("#save").hide();
var save = $("#reset").hide();
    });
    
    function change(){


      alert("Not editable , Agreement already Approved !! ");

      // var approved = $("#approved").hide();
      // var save = $("#save").show();
      // var reset = $("#reset").show();

    }
  </script>