<?php
include_once('chklogin.php');
if ($val==1)
     {
    $page_url1 = $page_url_live;
$sno = base64_decode($_REQUEST['sno'], TRUE);
 $company = base64_decode($_REQUEST['company'], TRUE);   
$qry4ddc ="select * from employee where company='".$company."' and sno ='".$sno."' ";	
$rs4ddc = mysql_query($qry4ddc, $db) or die (mysql_error($db));
while ($row_data = mysql_fetch_array($rs4ddc)) {
    $name =$row_data['name'];;
    $fullName= $row_data['full_name'];
    $empCode= $row_data['eid'];
    $dprt = $row_data['department'];
    $designation= $row_data['designation'];
    $location  = $row_data['location'];
    $report_to  = $row_data['report_to'];
    $total_sal  = $row_data['total_sal'];
    $an_total_sal =$total_sal*12;
    $doj 	     = $row_data['join_date'];
}
?>
<body onload="window.print()">
<div style="    background-image: url('<?php echo $page_url1; ?>/hr/images/aaa.jpg');
    width: 918px; height: 1300px;
    margin: auto;">
    <div style="margin-left: 80px;
    margin-right: 80px;
    padding-top: 140px;">
<p class="MsoNormal" style="line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:
Arial;mso-bidi-font-weight:bold">&lt;REF NO: COMPANY/DEPT/MMYY/APPT NO&gt;<o:p></o:p></span></p><p class="MsoNormal" style="line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:
Arial">7<sup>th</sup>September, 2012<o:p></o:p></span></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;line-height:
normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">&lt;Title. Name of
the Employee&gt;<o:p></o:p></span></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;line-height:
normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">&lt;Residential
Address&gt;<o:p></o:p></span></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;line-height:
normal"><b><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:
Arial"><o:p>&nbsp;</o:p></span></b></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;line-height:
normal"><b><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:
Arial">Subject: </span></b><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:
Arial">Letter of Appointment<o:p></o:p></span></p><p class="MsoNormal" style="line-height:normal"><b><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Dear Mr. <o:p></o:p></span></b></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;text-align:
justify;text-justify:inter-ideograph;line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">This has reference
to your application and subsequent interviews you have had with <b>&lt;company name&gt;</b>. We are pleased to appoint you as <b>&lt;Designation&gt;</b>
in its &lt;<b>Name of Function&gt;</b> function based at <b>&lt;Location of
Posting&gt;</b>. Your employment will be governed by the following terms and
conditions:<b><o:p></o:p></b></span></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;line-height:
normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial"><o:p>&nbsp;</o:p></span></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;text-indent:-19.5pt;line-height:normal;
mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-fareast-font-family:Cambria;mso-fareast-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Cambria;
mso-bidi-theme-font:minor-latin">1.<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></b><!--[endif]--><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Monthly Gross
Salary<o:p></o:p></span></i></b></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;text-align:
justify;text-justify:inter-ideograph;line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial"><o:p>&nbsp;</o:p></span></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;text-align:
justify;text-justify:inter-ideograph;line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">You will be paid a
monthly gross salary of <b>Rs.
___________/-(Rupees _____Only)</b> per month.<o:p></o:p></span></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;text-indent:-19.5pt;line-height:normal;
mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-fareast-font-family:Cambria;mso-fareast-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Cambria;
mso-bidi-theme-font:minor-latin">2.<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></b><!--[endif]--><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Working Hours<o:p></o:p></span></i></b></p><p class="MsoNormal" style="line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:
Arial"><o:p>&nbsp;</o:p></span></p><p class="MsoNormal" style="text-align:justify;text-justify:inter-ideograph;
line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">&nbsp;Your working hours will be 10 am to 6:30 pm as
per the current company policy. The company observes a 6 day work week. <o:p></o:p></span></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;text-indent:-19.5pt;line-height:normal;
mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-fareast-font-family:Cambria;mso-fareast-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Cambria;
mso-bidi-theme-font:minor-latin">3.<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></b><!--[endif]--><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Date of
Appointment<o:p></o:p></span></i></b></p><p class="MsoNormal" style="line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:
Arial"><o:p>&nbsp;</o:p></span></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;text-align:
justify;text-justify:inter-ideograph;line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Your date of
appointment as per company records is <b>__________</b>.<o:p></o:p></span></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;text-indent:-19.5pt;line-height:normal;
mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-fareast-font-family:Cambria;mso-fareast-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Cambria;
mso-bidi-theme-font:minor-latin">4.<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></b><!--[endif]--><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Salary Increase<o:p></o:p></span></i></b></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;line-height:normal"><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial"><o:p>&nbsp;</o:p></span></i></b></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;text-align:
justify;text-justify:inter-ideograph;line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Increase in your
salary will be reviewed periodically as per the policy of the Company.&nbsp; Increments in the salary range will be on the
basis of demonstrated results and effectiveness of performance during the
period of review.<o:p></o:p></span></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;text-indent:-19.5pt;line-height:normal;
mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-fareast-font-family:Cambria;mso-fareast-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Cambria;
mso-bidi-theme-font:minor-latin">5.<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></b><!--[endif]--><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Probation Period<o:p></o:p></span></i></b></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;line-height:normal"><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial"><o:p>&nbsp;</o:p></span></i></b></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;text-align:
justify;text-justify:inter-ideograph;line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">You will be on
probation for a period of <b>six months</b>
from the date of your appointment.&nbsp;&nbsp; On
satisfactory completion of the probation period, you will be confirmed in
service.<o:p></o:p></span></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;text-align:
justify;text-justify:inter-ideograph;line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">If not confirmed
after six months, this order will continue to be in operation, and the
probation period will stand extended automatically till further notice.<o:p></o:p></span></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;text-indent:-19.5pt;line-height:normal;
mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-fareast-font-family:Cambria;mso-fareast-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Cambria;
mso-bidi-theme-font:minor-latin">6.<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></b><!--[endif]--><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Leave <o:p></o:p></span></i></b></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;line-height:normal"><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial"><o:p>&nbsp;</o:p></span></i></b></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;text-align:
justify;text-justify:inter-ideograph;line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">You will be
governed by the current Leave Policy of the company for permanent employees<o:p></o:p></span></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;text-indent:-19.5pt;line-height:normal;
mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-fareast-font-family:Cambria;mso-fareast-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Cambria;
mso-bidi-theme-font:minor-latin">7.<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></b><!--[endif]--><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Travel<o:p></o:p></span></i></b></p><p class="MsoNormal" style="margin-left:19.5pt;line-height:normal"><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial"><o:p>&nbsp;</o:p></span></i></b></p><p class="MsoNormal" style="text-align:justify;text-justify:inter-ideograph;
line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Whenever
you are required to undertake travel on Company work, you will be reimbursed
travel expenses as per Company rules.<o:p></o:p></span></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;text-indent:-19.5pt;line-height:normal;
mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-fareast-font-family:Cambria;mso-fareast-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Cambria;
mso-bidi-theme-font:minor-latin">8.<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></b><!--[endif]--><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Responsibilities<o:p></o:p></span></i></b></p><p class="MsoNormal" style="margin-left:19.5pt;line-height:normal"><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial"><o:p>&nbsp;</o:p></span></i></b></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;text-align:
justify;text-justify:inter-ideograph;line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">In view of your
office, you must effectively perform to ensure results.&nbsp; Your performance would be reviewed as per the
Company’s Performance Management System.<o:p></o:p></span></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;text-indent:-19.5pt;line-height:normal;
mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-fareast-font-family:Cambria;mso-fareast-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Cambria;
mso-bidi-theme-font:minor-latin">9.<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></b><!--[endif]--><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Retirement Age<o:p></o:p></span></i></b></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;line-height:normal"><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial"><o:p>&nbsp;</o:p></span></i></b></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;text-align:
justify;text-justify:inter-ideograph;line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">The normal
retirement age for all employees is <b>60
years</b>.</span><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <o:p></o:p></span></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;text-indent:-19.5pt;line-height:normal;
mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-fareast-font-family:Cambria;mso-fareast-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Cambria;
mso-bidi-theme-font:minor-latin">10.<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;">&nbsp; </span></span></b><!--[endif]--><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Notice Period<o:p></o:p></span></i></b></p><p class="MsoNormal" style="margin-left:19.5pt;line-height:normal"><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial"><o:p>&nbsp;</o:p></span></i></b></p><p class="MsoNormal" style="text-align:justify;text-justify:inter-ideograph;
line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">While
on probation, this appointment may be terminated by either side by giving <b>seven days notice</b>, or <b>seven days salary in lieu of notice period</b>.<o:p></o:p></span></p><p class="MsoNormal" style="text-align:justify;text-justify:inter-ideograph;
line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">On
confirmation, this appointment may be terminated by either side by giving <b>one months</b>’ notice or <b>one</b> months’ salary in lieu of notice
period.<b><span style="color:#C0504D"><o:p></o:p></span></b></span></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;text-align:
justify;text-justify:inter-ideograph;line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Should you resign
after confirmation, the Company will have the option to accept your resignation
either with immediate effect, and pay you three months’ salary in lieu of
notice period or accept it effective any day up to the end of the notice period
and pay you salary for the remaining period from the acceptance of resignation
till the end of the notice period.&nbsp; <o:p></o:p></span></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;text-indent:-19.5pt;line-height:normal;
mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-fareast-font-family:Cambria;mso-fareast-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Cambria;
mso-bidi-theme-font:minor-latin">11.<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;">&nbsp; </span></span></b><!--[endif]--><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Transfer<o:p></o:p></span></i></b></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;line-height:normal"><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial"><o:p>&nbsp;</o:p></span></i></b></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;text-align:
justify;text-justify:inter-ideograph;line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">You will be liable
to be transferred to any other department or establishment or branch or
subsidiary of the Company in India or abroad.&nbsp;&nbsp;
In such a case, you will be governed by the terms and conditions of
service as applicable to the new assignment.<o:p></o:p></span></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;text-indent:-19.5pt;line-height:normal;
mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-fareast-font-family:Cambria;mso-fareast-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Cambria;
mso-bidi-theme-font:minor-latin">12.<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;">&nbsp; </span></span></b><!--[endif]--><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Other work<o:p></o:p></span></i></b></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;text-align:
justify;text-justify:inter-ideograph;line-height:normal"><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:
Arial"><o:p>&nbsp;</o:p></span></i></b></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;text-align:
justify;text-justify:inter-ideograph;line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Your position with
the Company calls for whole time employment and you will devote yourself
exclusively to the business of the Company.&nbsp;&nbsp;
You will not take up any other work for remuneration (part time or
otherwise) or work on advisory capacity or be interested directly or indirectly
(except as shareholder or debenture holder) in any other trade or business
during your employment with the Company, without written permission from the
Company.<o:p></o:p></span></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;text-indent:-19.5pt;line-height:normal;
mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-fareast-font-family:Cambria;mso-fareast-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Cambria;
mso-bidi-theme-font:minor-latin">13.<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;">&nbsp; </span></span></b><!--[endif]--><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Conflict of
Interest<o:p></o:p></span></i></b></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;line-height:normal"><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial"><o:p>&nbsp;</o:p></span></i></b></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;text-align:
justify;text-justify:inter-ideograph;line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">You will not seek
full time or part time job or be involved in any way with competitor’s business
activities either directly or indirectly during your employment with the
Company, and for a period of 12 months in the event of cessation of your
employment with the Company.<o:p></o:p></span></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;text-indent:-19.5pt;line-height:normal;
mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-fareast-font-family:Cambria;mso-fareast-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Cambria;
mso-bidi-theme-font:minor-latin">14.<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;">&nbsp; </span></span></b><!--[endif]--><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Confidential
Information<o:p></o:p></span></i></b></p><p class="MsoNormal" style="margin-left:19.5pt;line-height:normal"><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial"><o:p>&nbsp;</o:p></span></i></b></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;text-align:
justify;text-justify:inter-ideograph;line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">You will not, at
any time, without the consent of the Company disclose or divulge or make public
except under legal obligation, any information regarding Company’s affairs of
administration or research carried out, whether the same may be confided to you
or become known to you, in the course of your service or otherwise.<o:p></o:p></span></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;text-indent:-19.5pt;line-height:normal;
mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-fareast-font-family:Cambria;mso-fareast-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Cambria;
mso-bidi-theme-font:minor-latin">15.<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;">&nbsp; </span></span></b><!--[endif]--><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Contract/Bond with
Previous Employers.<o:p></o:p></span></i></b></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;line-height:normal"><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial"><o:p>&nbsp;</o:p></span></i></b></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;text-align:
justify;text-justify:inter-ideograph;line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">It will be your
personal responsibility to discharge all obligations arising out of any
contract or bond with previous employers.<o:p></o:p></span></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;text-indent:-19.5pt;line-height:normal;
mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-fareast-font-family:Cambria;mso-fareast-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Cambria;
mso-bidi-theme-font:minor-latin">16.<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;">&nbsp; </span></span></b><!--[endif]--><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">On termination<o:p></o:p></span></i></b></p><p class="MsoNormal" style="margin-left:19.5pt;line-height:normal"><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial"><o:p>&nbsp;</o:p></span></i></b></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;text-align:
justify;text-justify:inter-ideograph;line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">On termination of
this contract, you will immediately give up to the Company all correspondence,
specifications, formulae, books, documents, market data, cost data, literature,
drawings, effect or records, etc. belonging to the Company or relating to its
business and shall not make or retain any copies of these items.<o:p></o:p></span></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;text-indent:-19.5pt;line-height:normal;
mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-fareast-font-family:Cambria;mso-fareast-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Cambria;
mso-bidi-theme-font:minor-latin">17.<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;">&nbsp; </span></span></b><!--[endif]--><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">General <o:p></o:p></span></i></b></p><p class="MsoNormal" style="margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:19.5pt;margin-bottom:.0001pt;line-height:normal"><b><i><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial"><o:p>&nbsp;</o:p></span></i></b></p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;text-align:
justify;text-justify:inter-ideograph;line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">The above terms
and conditions are based on Company Policy, Procedures and other Rules and
Regulations currently applicable to the Company’s employees and are subject to
amendments and adjustments from time to time.<o:p></o:p></span></p><p class="MsoNormal" style="text-align:justify;text-justify:inter-ideograph;
line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Please
communicate your acceptance of this appointment by signing a copy of this
letter and returning it to us.<o:p></o:p></span></p><p class="MsoNormal" style="text-align:justify;text-justify:inter-ideograph;
line-height:normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">We
welcome you to the <b>&lt;company name&gt;</b>
family and trust we will have a long and mutually rewarding association.<o:p></o:p></span></p><p>

































































































































</p><p class="MsoNormal" style="margin-bottom:0in;margin-bottom:.0001pt;line-height:
normal"><span style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Yours faithfully,<o:p></o:p></span></p>
 </div>
 
</div>
</body>
     <?php } ?>