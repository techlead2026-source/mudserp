<?php

include_once('chklogin.php');

if ($val == 1)
{
    /*
    |--------------------------------------------------------------------------
    | Helper Functions
    |--------------------------------------------------------------------------
    */

    function quote_escape($value)
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    function quote_value($array, $key, $default)
    {
        return isset($array[$key]) ? $array[$key] : $default;
    }


    /*
    |--------------------------------------------------------------------------
    | Request Values
    |--------------------------------------------------------------------------
    |
    | URL example:
    | quotation_template_print.php?id=125&template_id=3
    |
    */

    $quotation_id = isset($_GET['id'])
        ? mysql_real_escape_string($_GET['id'])
        : '';

    $template_id = '29';

    if ($quotation_id == '')
    {
        die('Quotation ID is required.');
    }


    /*
    |--------------------------------------------------------------------------
    | Quotation Header
    |--------------------------------------------------------------------------
    */

    $qry_quote = "
        SELECT *
        FROM lead_quotepro
        WHERE sno = '".$quotation_id."'
        AND company = '".mysql_real_escape_string($_SESSION['company'])."'
        LIMIT 1
    ";

    $rs_quote = mysql_query($qry_quote, $db)
        or die(mysql_error($db));

    $quotation = mysql_fetch_assoc($rs_quote);

    if (!$quotation)
    {
        die('Quotation not found.');
    }


    /*
    |--------------------------------------------------------------------------
    | Lead Details
    |--------------------------------------------------------------------------
    */

    $qry_lead = "
        SELECT *
        FROM lead_info
        WHERE sno = '".mysql_real_escape_string($quotation['lead_id'])."'
        AND company = '".mysql_real_escape_string($_SESSION['company'])."'
        LIMIT 1
    ";

    $rs_lead = mysql_query($qry_lead, $db)
        or die(mysql_error($db));

    $lead = mysql_fetch_assoc($rs_lead);

    if (!$lead)
    {
        $lead = array();
    }


    /*
    |--------------------------------------------------------------------------
    | Company/Admin Details
    |--------------------------------------------------------------------------
    */

    $qry_admin = "
        SELECT *
        FROM user
        WHERE level = 'admin'
        AND company = '".mysql_real_escape_string($_SESSION['company'])."'
        LIMIT 1
    ";

    $rs_admin = mysql_query($qry_admin, $db)
        or die(mysql_error($db));

    $admin = mysql_fetch_assoc($rs_admin);

    if (!$admin)
    {
        $admin = array();
    }


    /*
    |--------------------------------------------------------------------------
    | Load CKEditor Template
    |--------------------------------------------------------------------------
    |
    | Current master table:
    | quotation_template.content = CKEditor HTML
    |
    | If template_id is blank, latest active company template is used.
    | Remove "AND status = 'Active'" if your table has no status column.
    |
    */

    $template_where = "";

    if ($template_id != '')
    {
        $template_where = "
            AND id = '".$template_id."'
        ";
    }

    $qry_template = "
        SELECT
            id,
            heading,
            content
        FROM tbl_quot_temp
        WHERE company_id = '".mysql_real_escape_string($_SESSION['company_id'])."'
        ".$template_where."
        ORDER BY id DESC
        LIMIT 1
    ";

    $rs_template = mysql_query($qry_template, $db)
        or die(mysql_error($db));

    $template = mysql_fetch_assoc($rs_template);

    if (!$template || trim($template['content']) == '')
    {
        die('Quotation template not found.');
    }

    $template_html = $template['content'];


    /*
    |--------------------------------------------------------------------------
    | Build Dynamic Quotation Item Rows
    |--------------------------------------------------------------------------
    */

    $quotation_items_html = '';
    $grand_total = 0;

    $qry_items = "
        SELECT *
        FROM lead_quotepro_trans
        WHERE q_id = '".$quotation_id."'
        AND company = '".mysql_real_escape_string($_SESSION['company'])."'
        ORDER BY sno ASC
    ";

    $rs_items = mysql_query($qry_items, $db)
        or die(mysql_error($db));

    while ($item = mysql_fetch_assoc($rs_items))
    {
        $price = (float)quote_value($item, 'price', 0);

        $quantity = (float)quote_value($item, 'quantity', 1);

        if ($quantity <= 0)
        {
            $quantity = 1;
        }

        $tax_percent = (float)quote_value($item, 'tax_prst', 0);
        $subtotal = $price * $quantity;
        $gst_amount = ($subtotal * $tax_percent) / 100;
        $amount = $subtotal + $gst_amount;

        $grand_total += $amount;

        $quotation_items_html .= '
            <tr>
                <td style="
                    width:38%;
                    padding:12px 14px;
                    border-bottom:1px solid #F0E9E3;
                    background:#FBF3E9;
                    color:#3D2226;
                    vertical-align:top;
                ">
                    <b style="color:#5C0A14;font-size:12.3px;">'.
                        quote_escape(quote_value($item, 'product', '')).
                    '</b>

                    <span style="
                        display:block;
                        margin-top:2px;
                        color:#8A7578;
                        font-size:10.5px;
                        line-height:1.45;
                    ">'.
                        nl2br(
                            quote_escape(
                                quote_value($item, 'description', '')
                            )
                        ).
                    '</span>
                </td>

                <td style="
                    padding:12px 14px;
                    border-bottom:1px solid #F0E9E3;
                    background:#FBF3E9;
                    color:#5C0A14;
                    text-align:center;
                    vertical-align:top;
                    white-space:nowrap;
                ">
                    '.quote_escape($currency).number_format($price, 2).'
                </td>

                <td style="
                    padding:12px 14px;
                    border-bottom:1px solid #F0E9E3;
                    background:#FBF3E9;
                    color:#5C0A14;
                    text-align:center;
                    vertical-align:top;
                    white-space:nowrap;
                ">
                    '.number_format($quantity, 2).'
                </td>

                <td style="
                    padding:12px 14px;
                    border-bottom:1px solid #F0E9E3;
                    background:#FBF3E9;
                    color:#5C0A14;
                    text-align:center;
                    vertical-align:top;
                    white-space:nowrap;
                ">
                    '.number_format($tax_percent, 2).'%
                    <br>
                    <small>
                        '.quote_escape($currency).number_format($gst_amount, 2).'
                    </small>
                </td>

                <td style="
                    padding:12px 14px;
                    border-bottom:1px solid #F0E9E3;
                    background:#F3E4C8;
                    color:#5C0A14;
                    font-weight:bold;
                    text-align:right;
                    vertical-align:top;
                    white-space:nowrap;
                ">
                    '.quote_escape($currency).number_format($amount, 2).'
                </td>
            </tr>
        ';
    }


    /*
    |--------------------------------------------------------------------------
    | Variable Values
    |--------------------------------------------------------------------------
    */

    $client_name = trim(quote_value($lead, 'person_name', ''));

    if ($client_name == '')
    {
        $client_name = quote_value($lead, 'lead_company', '');
    }

    $quotation_date = date('d/m/Y');

    if (
        isset($quotation['created_at'])
        && trim($quotation['created_at']) != ''
        && strtotime($quotation['created_at']) !== false
    )
    {
        $quotation_date = date(
            'd/m/Y',
            strtotime($quotation['created_at'])
        );
    }

    /*
     * If these values exist under different database columns,
     * change only the right-side values below.
     */
	
	$payment_qr = SITE_URL."/storage/payment_qr.png";
	if($sub_company_qr != ''){
		$payment_qr = SITE_URL."/storage/".$sub_company_qr;
	}
	
    $payment_gateway = quote_value($admin, 'payment_gateway', 'UPI Payment');
    $payment_qr_path = quote_value($admin, 'payment_qr', $payment_qr);
    $account_number = quote_value($admin, 'account_number', '50200047205450');
    $bank_name = quote_value($admin, 'bank_name', 'HDFC BANK');
    $bank_branch = quote_value($admin, 'bank_branch', 'GURGAON SEC 14 BRANCH');
    $ifsc_code = quote_value($admin, 'ifsc_code', 'HDFC0000090');
    $bank_detail = quote_value($admin, 'bank_detail', $bank_detail);
    $micr_code = quote_value($admin, 'micr_code', '');
    $company_website = quote_value($admin, 'website', 'www.muds.co.in');
    // $company_phone = quote_value($admin, 'mobile', '9599653306');
    // $company_email = quote_value($admin, 'email', 'info@muds.co.in');
	
    $company_phone = '9599653306';
    $company_email = 'info@muds.co.in';
    $footer_tagline = quote_value(
        $admin,
        'footer_tagline',
        'M-EOS — Muds Employee Operating System'
    );

    $payment_qr_html = '';

    if (trim($payment_qr_path) != '')
    {
        $payment_qr_html = '
            <img
                src="'.quote_escape($payment_qr_path).'"
                alt="Payment QR Code"
                style="max-width:150px; max-height:150px;"
            >
        ';
    }


    /*
    |--------------------------------------------------------------------------
    | Replace Approved Template Variables
    |--------------------------------------------------------------------------
    |
    | Raw HTML variables:
    | {{quotation_items}}, {{terms_conditions}}, {{payment_qr}}
    |
    | All remaining text variables are escaped before replacement.
    |
    */
	
	$company_name = $_SESSION['company'];
	if($quotation['sub_company'] != ''){
		
		$qry_company_invoice_master = "
			SELECT *
			FROM company_invoice_master
			WHERE id = '".$quotation['sub_company']."'
			AND company_id = '".mysql_real_escape_string($_SESSION['company_id'])."'
			LIMIT 1
		";

		$rs_company_invoice_master = mysql_query($qry_company_invoice_master, $db)
			or die(mysql_error($db));

		$company_invoice_master = mysql_fetch_assoc($rs_company_invoice_master);
		$company_name = $company_invoice_master['company_name'];
		$sub_company_qr = $company_invoice_master['payment_qr'];
		$bank_detail = $company_invoice_master['bank_details'];
	} 
	

    $variables = array(
        '{{company_name}}'       => quote_escape($company_name),
        '{{quotation_number}}'   => quote_escape($quotation['q_no']),
        '{{quotation_date}}'     => quote_escape($quotation_date),
        '{{client_name}}'        => quote_escape($client_name),
        '{{client_company}}'     => quote_escape(
            quote_value($lead, 'lead_company', '')
        ),
        '{{entity_type}}'        => quote_escape(
            quote_value($lead, 'product_s', '')
        ),
        '{{category}}'           => quote_escape(
            quote_value($quotation, 'category', '')
        ),
        '{{quotation_items}}'    => $quotation_items_html,
        '{{currency}}'           => quote_escape($currency),
        '{{grand_total}}'        => number_format($grand_total, 2),
        '{{terms_conditions}}'   => quote_value($quotation, 'q_note', ''),
        '{{payment_gateway}}'    => quote_escape($payment_gateway),
        '{{payment_qr}}'         => $payment_qr_html,
        '{{account_number}}'     => quote_escape($account_number),
        '{{bank_name}}'          => quote_escape($bank_name),
        '{{bank_branch}}'        => quote_escape($bank_branch),
        '{{ifsc_code}}'          => quote_escape($ifsc_code),
        '{{bank_detail}}'        => quote_escape($bank_detail),
        '{{micr_code}}'          => quote_escape($micr_code),
        '{{company_website}}'    => quote_escape($company_website),
        '{{company_phone}}'      => quote_escape($company_phone),
        '{{company_email}}'      => quote_escape($company_email),
        '{{footer_tagline}}'     => quote_escape($footer_tagline),
        '{{current_year}}'       => date('Y')
    );

    $final_html = str_replace(
        array_keys($variables),
        array_values($variables),
        $template_html
    );


    /*
    |--------------------------------------------------------------------------
    | Print Action
    |--------------------------------------------------------------------------
    */

    echo $final_html;

    echo '
        <div class="template-print-actions">
            <button type="button" onclick="window.print();">
                Print Quotation
            </button>
        </div>

        <style>
            .template-print-actions {
                width: 794px;
                margin: 15px auto 30px;
                text-align: center;
            }

            .template-print-actions button {
                padding: 10px 18px;
                border: 0;
                border-radius: 4px;
                background: #5C0A14;
                color: #FFFFFF;
                cursor: pointer;
                font-weight: bold;
            }

            @media print {
                .template-print-actions {
                    display: none !important;
                }
            }
        </style>
    ';
}

?>
