<?php
include_once('../config.php');  
ob_start();
?>

<body style="margin:0;padding:0;background:#f4f4f4;font-family:Arial, Helvetica, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f4;padding:20px 0;">
<tr>
<td align="center">

<table width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-collapse:collapse;">
    <tr>
        <td style="padding:15px;text-align:left;">
            <img src="https://mudserp.co.in/admin/profile_logo/Final%20Muds%20Logo.jpg" alt="Muds Logo" style="max-height:50px;width:auto;display:block;">
        </td>
        <td style="padding:15px;text-align:right;font-weight:bold;">
            Muds Management Private Limited
        </td>
    </tr>
    <tr>
        <td colspan="2" style="height:4px;background:#f36f21;"></td>
    </tr>
    <tr>
        <td colspan="2" style="padding:20px;">
            Hello Team,<br><br>
            Please find below the <strong>sales summary for today (<?php echo date('Y-m-d'); ?>)</strong>
        </td>
    </tr>
    <tr>
        <td colspan="2" style="padding:0 20px 20px;">
            <table width="100%" cellpadding="8" cellspacing="0" border="1" style="border-collapse:collapse;">
                <tr>
                    <th align="left">Sales</th>
                    <th align="right">Today</th>
                </tr>

<?php   
$gross_total = 0;
$qry = "
SELECT 
    SUBSTRING_INDEX(invoice,'/',1) AS company_code,
    SUM(amt) AS total_amt
FROM sales
WHERE company = 'Muds Management Private Limited'
AND p_date = '".date('Y-m-d')."'
AND b_id = 0
AND invoice LIKE '%/%/%'
AND invoice NOT REGEXP '^[0-9]+'
AND invoice NOT LIKE 'PI%'
GROUP BY company_code
";

$rs = mysql_query($qry, $db);

while($row = mysql_fetch_assoc($rs)){
    $gross_total += $row['total_amt'];
?>
<tr>
    <td><?php echo $row['company_code']; ?></td>
    <td align="right"><?php echo number_format($row['total_amt'],2); ?></td>
</tr>
<?php } ?>

<tr>
    <td><strong>Gross Total</strong></td>
    <td align="right"><strong><?php echo number_format($gross_total,2); ?></strong></td>
</tr>

<?php
$qry_cre_today = "
SELECT SUM(amt) AS total_amt
FROM credit_not
WHERE company = 'Muds Management Private Limited'
AND DATE(p_date) = '".date('Y-m-d')."'
AND b_id = 0
";

$rs_cre_today = mysql_query($qry_cre_today, $db);
$rowre_credit = mysql_fetch_assoc($rs_cre_today);

$today_credit = (!empty($rowre_credit['total_amt'])) ? $rowre_credit['total_amt'] : 0;
$todayNetSale = $gross_total - $today_credit;
?>

<tr>
    <td><strong>Credit Note</strong></td>
    <td align="right"><strong><?php echo number_format($today_credit,2); ?></strong></td>
</tr>

<tr>
    <td><strong>Net Sale</strong></td>
    <td align="right"><strong><?php echo number_format($todayNetSale,2); ?></strong></td>
</tr>

            </table>
        </td>
    </tr>
    <tr>
        <td colspan="2" style="background:#1f3556;color:#fff;padding:15px;text-align:center;font-size:12px;">
            © <?php echo date('Y'); ?> Muds Management Private Limited
        </td>
    </tr>

</table>

</td>
</tr>
</table>

</body> 

<?php
$email_body = ob_get_clean();
$subject = "sales summary for today ".date('Y-m-d'); 
leadofy_mail_api( 
"ODc1MTYwMjhmNzRmODQ3MTA3ZTViNTVkZTRjOGI5OTE=", 
$subject, 
'shweta@muds.co.in,manish@muds.co.in',    
"1", 
$email_body, 
"#", 
'Muds', 
'customercare@muds.co.in' );
?>
