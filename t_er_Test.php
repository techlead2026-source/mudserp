<?php 
include 'config.php';;
 

$abc_style_td="style='border-top: 1px solid #ddd;'"; 
$message = $partner_url." Accounts Details for ".$company." on Dated:".$date."<br/><br/>"; 
$message .= '<table class="tr" width="100%">' 
        . '<tr><td '.$abc_style_td.'>Sales/Service Billing </td><td '.$abc_style_td.'>Rs.'.number_format($sales,2).'</td></tr>' 
        . '<tr><td '.$abc_style_td.'>Purchase Billing </td><td '.$abc_style_td.'>Rs.'.number_format($purchase,2).'</td></tr>' 
        . '<tr><td '.$abc_style_td.'>General Expenses </td><td '.$abc_style_td.'>Rs.'.number_format($expenses,2).'</td></tr>' 
        . '<tr><td '.$abc_style_td.'>Employees Salary Credited </td><td '.$abc_style_td.'>Rs.'.number_format($salary,2).'</td></tr>'  
        . '<tr><td '.$abc_style_td.' colspan="2"></td></tr>' 
        . '</table>'; 
$message .="<b><br>Happy Business Day<br><br>
Regards<br>
Team - Borg Suite </b>";
$message2 = '<p style="line-height: 23px;
    font-size: 17px;"> 
Dear Customer,<br>

This is with Reference to our Sale/Service transactions, We are here to request for the payment due against your order/s placed with us.
<br>
Over Draft Payment Details:
<br>
Overdraft Balance: Rs. $rowsales[od]
<br>
Due Date:  Immediate.
<br>
Kindly Clear your dues by due Date.
<br>
Hope You Understand the same!!!!
<br>
Note:   If already Paid, Please ignore this mail alert.
<br>
<br>
Thanks
<br>
Sincerely,
<br>
$row_customer[company]
<br><br>
The alert has been sent to the registered e-mail ID against your aforementioned account. In case you wish to register an alternate e-mail ID or any Correction in the registration details, Please intimate to sales/support Manager.
</p>';
$comp_name="Adisoftronics";
//$message = str_replace("#mail_data", $message2, $a_temp_message); 

$message = str_replace("#mail_data", $message2, $a_temp_message1); 
$message = str_replace("#Company_name", $comp_name, $message); 


echo $message;
?>