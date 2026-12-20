<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */

include_once('chklogin.php');

if ($val == 1)
{
    /*
    |--------------------------------------------------------------------------
    | Create Agreement Variable From Quotation
    |--------------------------------------------------------------------------
    |
    | Flow:
    | 1. Get quotation + lead
    | 2. Find matching customer
    | 3. Get quotation main service(s)
    | 4. Create/reuse agreement_variable row(s)
    | 5. Open agreement_new.php?customer_id=...&ids=...
    |--------------------------------------------------------------------------
    */

    $quotation_id = isset($_GET['quotation_id'])
        ? (int)$_GET['quotation_id']
        : 0;


    if ($quotation_id <= 0)
    {
        print '
            <script>
                alert("Invalid quotation.");
                window.location.href = "quotation_list.php?p=1";
            </script>
        ';

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | Quotation + Lead Details
    |--------------------------------------------------------------------------
    */

    $qry_quote = "
        SELECT
            lq.sno AS quotation_id,
            lq.q_no,
            lq.lead_id,
            lq.q_type,
            lq.company,
            lq.sub_company,

            li.email,
            li.contact,
            li.lead_company,
            li.person_name

        FROM lead_quotepro AS lq

        INNER JOIN lead_info AS li
            ON li.sno = lq.lead_id

        WHERE lq.sno = '".$quotation_id."'
        AND lq.company = '".mysqli_real_escape_string($conn, $_SESSION['company'])."'

        LIMIT 1
    ";


    $rs_quote = mysqli_query($conn, $qry_quote)
        or die(mysqli_error($conn));


    if (mysqli_num_rows($rs_quote) == 0)
    {
        print '
            <script>
                alert("Quotation not found.");
                window.location.href = "quotation_list.php?p=1";
            </script>
        ';

        exit;
    }


    $row_quote = mysqli_fetch_assoc($rs_quote);


    if ($row_quote['q_type'] != 'service')
    {
        print '
            <script>
                alert("Agreement can currently be created only from Service quotation.");
                window.location.href = "quotation_list.php?p=1";
            </script>
        ';

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | Find Customer From Lead
    |--------------------------------------------------------------------------
    |
    | Your existing agreement-variable flow maps Customer -> Lead using
    | contact + email. Yahan reverse mapping kar rahe hain.
    |--------------------------------------------------------------------------
    */

    $lead_email = trim($row_quote['email']);
    $lead_contact = trim($row_quote['contact']);

    $customer_id = 0;


    /*
     * First priority: email + contact exact match
     */

    if ($lead_email != '' && $lead_contact != '')
    {
        $qry_customer = "
            SELECT sno
            FROM customer
            WHERE company = '".mysqli_real_escape_string($conn, $_SESSION['company'])."'
            AND TRIM(email) = '".mysqli_real_escape_string($conn, $lead_email)."'
            AND TRIM(contact) = '".mysqli_real_escape_string($conn, $lead_contact)."'
            ORDER BY sno DESC
            LIMIT 1
        ";


        $rs_customer = mysqli_query($conn, $qry_customer)
            or die(mysqli_error($conn));


        if ($row_customer = mysqli_fetch_assoc($rs_customer))
        {
            $customer_id = (int)$row_customer['sno'];
        }
    }


    /*
     * Second priority: email
     */

    if ($customer_id <= 0 && $lead_email != '')
    {
        $qry_customer = "
            SELECT sno
            FROM customer
            WHERE company = '".mysqli_real_escape_string($conn, $_SESSION['company'])."'
            AND TRIM(email) = '".mysqli_real_escape_string($conn, $lead_email)."'
            ORDER BY sno DESC
            LIMIT 1
        ";


        $rs_customer = mysqli_query($conn, $qry_customer)
            or die(mysqli_error($conn));


        if ($row_customer = mysqli_fetch_assoc($rs_customer))
        {
            $customer_id = (int)$row_customer['sno'];
        }
    }


    /*
     * Third priority: contact
     */

    if ($customer_id <= 0 && $lead_contact != '')
    {
        $qry_customer = "
            SELECT sno
            FROM customer
            WHERE company = '".mysqli_real_escape_string($conn, $_SESSION['company'])."'
            AND TRIM(contact) = '".mysqli_real_escape_string($conn, $lead_contact)."'
            ORDER BY sno DESC
            LIMIT 1
        ";


        $rs_customer = mysqli_query($conn, $qry_customer)
            or die(mysqli_error($conn));


        if ($row_customer = mysqli_fetch_assoc($rs_customer))
        {
            $customer_id = (int)$row_customer['sno'];
        }
    }


    if ($customer_id <= 0)
    {
        print '
            <script>
                alert("Customer not found for this quotation lead. Please create/convert the customer first.");
                window.location.href = "quotation_list.php?p=1";
            </script>
        ';

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | Selected Quotation Total
    |--------------------------------------------------------------------------
    |
    | fixed_fee = SUM(price * quantity) of all rows of selected quotation.
    |--------------------------------------------------------------------------
    */

    $qry_quote_total = "
        SELECT
            COALESCE(
                SUM(
                    COALESCE(price, 0) * COALESCE(quantity, 0)
                ),
                0
            ) AS quotation_total
        FROM lead_quotepro_trans
        WHERE q_id = '".$quotation_id."'
        AND company = '".mysqli_real_escape_string($conn, $_SESSION['company'])."'
    ";


    $rs_quote_total = mysqli_query($conn, $qry_quote_total)
        or die(mysqli_error($conn));


    $row_quote_total = mysqli_fetch_assoc($rs_quote_total);

    $quotation_total = isset($row_quote_total['quotation_total'])
        ? (float)$row_quote_total['quotation_total']
        : 0;


    /*
    |--------------------------------------------------------------------------
    | Quotation Main Services
    |--------------------------------------------------------------------------
    |
    | One agreement_variable per DISTINCT main service.
    | quotation_id is stored so agreement_new.php can show quotation details.
    |--------------------------------------------------------------------------
    */

    $qry_services = "
        SELECT DISTINCT
            lqt.service_id,
            s.service

        FROM lead_quotepro_trans AS lqt

        LEFT JOIN services AS s
            ON s.sno = lqt.service_id

        WHERE lqt.q_id = '".$quotation_id."'
        AND lqt.company = '".mysqli_real_escape_string($conn, $_SESSION['company'])."'
        AND lqt.service_id IS NOT NULL
        AND lqt.service_id != ''
        AND lqt.service_id != '0'

        ORDER BY lqt.sno ASC
    ";


    $rs_services = mysqli_query($conn, $qry_services)
        or die(mysqli_error($conn));


    $agreement_ids = array();
    $service_names = array();


    while ($row_service = mysqli_fetch_assoc($rs_services))
    {
        $service_name = trim($row_service['service']);
        $sub_company = trim($row_quote['sub_company']);

        if ($service_name == '')
        {
            continue;
        }


        $service_names[] = $service_name;


        /*
        |--------------------------------------------------------------------------
        | Duplicate Prevention
        |--------------------------------------------------------------------------
        |
        | Same quotation + customer + service already converted ho chuka ho
        | to existing agreement_variable reuse hoga.
        |--------------------------------------------------------------------------
        */

        $qry_existing = "
            SELECT sno
            FROM agreement_variable
            WHERE cust_id = '".$customer_id."'
            AND quotation_id = '".$quotation_id."'
            AND shares = '".mysqli_real_escape_string($conn, $service_name)."'
            ORDER BY sno ASC
            LIMIT 1
        ";


        $rs_existing = mysqli_query($conn, $qry_existing)
            or die(mysqli_error($conn));


        // if ($row_existing = mysqli_fetch_assoc($rs_existing)){
        // if (1 != 1){
            // $existing_agreement_id = (int)$row_existing['sno'];

            // $qry_update_existing = "
                // UPDATE agreement_variable
                // SET fixed_fee = '".$quotation_total."',
                    // muds_fee_option = '1'
                // WHERE sno = '".$existing_agreement_id."'
                // LIMIT 1
            // ";


            // mysqli_query($conn, $qry_update_existing)
                // or die(mysqli_error($conn));


            // $agreement_ids[] = $existing_agreement_id;

            // continue;
        // }


        /*
        |--------------------------------------------------------------------------
        | Create Agreement Variable
        |--------------------------------------------------------------------------
        |
        | Quotation itself contains category/service/description/fee details.
        | agreement_variable ka main purpose yahan:
        | - customer linkage
        | - service/template selection through shares
        | - quotation linkage through quotation_id
        |--------------------------------------------------------------------------
        */

        $qry_insert = "
            INSERT INTO agreement_variable
            (
                cust_id,
                shares,
                quotation_id,
                created_by,
                sub_company,
                fixed_fee,
                muds_fee_option,
                created_at
            )
            VALUES
            (
                '".$customer_id."',
                '".mysqli_real_escape_string($conn, $service_name)."',
                '".$quotation_id."',
                '".mysqli_real_escape_string($conn, $_SESSION['user_id'])."',
                '".mysqli_real_escape_string($conn, $sub_company)."',
                '".$quotation_total."',
                '1',
                NOW()
            )
        ";


        mysqli_query($conn, $qry_insert)
            or die(mysqli_error($conn));


        $agreement_ids[] = mysqli_insert_id($conn);
    }


    /*
    |--------------------------------------------------------------------------
    | Fallback For Old Quotation Rows
    |--------------------------------------------------------------------------
    |
    | Agar old quotation me service_id blank hai, quotation category/header
    | ko blindly agreement service nahi maan rahe.
    |--------------------------------------------------------------------------
    */

    if (empty($agreement_ids))
    {
        print '
            <script>
                alert("No main Service ID found in this quotation. Please edit this quotation once and select Service, Quotation Category and Quotation Service.");
                window.location.href = "quotation_ser_edit.php?id='.$quotation_id.'";
            </script>
        ';

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | Important Existing Agreement Rule
    |--------------------------------------------------------------------------
    |
    | agreement_new.php first selected agreement_variable ke shares se
    | agreement template choose karta hai.
    |
    | Therefore, if quotation contains different main services, directly
    | opening one agreement with all IDs can select the wrong template.
    |--------------------------------------------------------------------------
    */

    $unique_services = array_unique($service_names);

    if (php8_count($unique_services) > 1)
    {
        /*
         * Records create ho chuke hain.
         * User ko agreement-variable list par bhejte hain jahan same-service
         * rows ka existing selection restriction already available hai.
         */

        $redirect_url =
            'agreement_variable_list.php?customer_id='.
            $customer_id;


        print '
            <script>
                alert("Agreement variables created. This quotation contains multiple main services, so please select one service group for agreement generation.");
                window.location.href = "'.$redirect_url.'";
            </script>
        ';

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | Open Agreement
    |--------------------------------------------------------------------------
    */

    $agreement_id_string = implode(',', $agreement_ids);

// echo SITE_URL_live."/admin/support/";
// die;
    $redirect_url =
        SITE_URL_live.'/admin/support/agreement_new.php?customer_id='.
        $customer_id.
        '&ids='.
        urlencode($agreement_id_string);


    header('Location: '.$redirect_url);

    exit;
}

?>
