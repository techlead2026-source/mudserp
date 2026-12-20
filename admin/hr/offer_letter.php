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

<p class="MsoNormal" style="margin-bottom: 0.0001pt; text-align: justify; line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><span lang="EN-US" style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Calibri">&lt;REF NO:
<?php echo $company;?>/<?php echo $dprt;?>/MMYY/OFFER NO&gt;<o:p></o:p></span></p><p class="MsoNormal" style="margin-bottom: 12pt; text-align: justify; line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><span lang="EN-US" style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Calibri">DD MM YYYY<o:p></o:p></span></p><p class="NoSpacing1"><b><span lang="EN-US" style="font-size:11.0pt;font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Candidate
<?php echo $fullName;?><o:p></o:p></span></b></p><p class="NoSpacing1"><b><span lang="EN-US" style="font-size:11.0pt;font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:
minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Arial">Address<o:p></o:p></span></b></p><p class="NoSpacing1"><span lang="EN-US" style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:
Calibri">Sub:&nbsp; Job offer</span><b><span lang="EN-US" style="font-size:11.0pt;
font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:
minor-latin;mso-bidi-font-family:Arial"><o:p></o:p></span></b></p><p class="MsoNormal" style="margin: 18pt 0cm; text-align: justify; line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><span lang="EN-US" style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:
Calibri">Dear Mr/Ms&lt;Candidate Last Name&gt;<o:p></o:p></span></p><p class="MsoNormal" style="margin: 18pt 0cm; text-align: justify; line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><span lang="EN-US" style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:
Calibri">We are pleased to offer you the position of <b><?php echo $designation;?></b>
in our <b>&lt; Name of Function&gt;</b> based at<b> <?php echo $location;?>.</b><o:p></o:p></span></p><p class="MsoNormal" style="text-align: justify; line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><span lang="EN-US" style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:
Calibri">Your immediate supervisor will be<b> <?php echo $report_to;?>.
</b>We trust that your knowledge, skills and experience will be among our most
valuable assets.<o:p></o:p></span></p><p class="MsoNormal" style="text-align: justify; line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><span lang="EN-US" style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:
Calibri">As discussed and agreed with you, you will be eligible to receive the following
beginning on your joining date:<o:p></o:p></span></p><p class="MsoListParagraphCxSpFirst" style="text-align: justify; text-indent: -18pt; line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><!--[if !supportLists]--><span lang="EN-US" style="font-family:Symbol;mso-fareast-font-family:Symbol;mso-bidi-font-family:
Symbol">·<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><!--[endif]--><b><span lang="EN-US" style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:
Calibri">Salary:</span></b><span lang="EN-US" style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:
Calibri">&nbsp;Annual gross starting salary of <b>Rs. <?php echo $an_total_sal;?></b>,
subject to tax and other statutory deductions<o:p></o:p></span></p><p class="MsoListParagraphCxSpMiddle" style="margin-bottom: 0.0001pt; text-align: justify; text-indent: -18pt; line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><!--[if !supportLists]--><span lang="EN-US" style="font-family:Symbol;mso-fareast-font-family:Symbol;mso-bidi-font-family:
Symbol">·<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><!--[endif]--><b><span lang="EN-US" style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:
Calibri">Sales Incentive:</span></b><span lang="EN-US" style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:
Calibri"> As per the prevailing company scheme <b>&lt; Only Applicable for Sales personnel&gt;</b><o:p></o:p></span></p><p class="MsoListParagraphCxSpLast" style="margin-bottom: 0.0001pt; text-align: justify; text-indent: -18pt; line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><!--[if !supportLists]--><span lang="EN-US" style="font-family:Symbol;mso-fareast-font-family:Symbol;mso-bidi-font-family:
Symbol">·<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><!--[endif]--><span lang="EN-US" style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:
Calibri">Business Travel allowance and reimbursements as per company policy.<o:p></o:p></span></p><p class="MsoNormal" style="text-align: justify; line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><span lang="EN-US" style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:
Calibri">&nbsp;</span></p><p class="MsoNormal" style="text-align: justify; line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><span class="apple-style-span"><span lang="EN-US" style="font-family: Cambria, serif; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;">This
offer letter is valid till <b><?php echo $doj;?></b>.</span></span><span class="apple-converted-space"><span lang="EN-US" style="font-family: Cambria, serif; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;">&nbsp; Please send a signed copy of this letter
indicating your acceptance to join and resignation acceptance letter from your
current employer to our HR.</span><span lang="EN-US"><o:p></o:p></span></span></p><p class="MsoNormal" style="text-align: justify; line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><span class="apple-converted-space"><span lang="EN-US" style="font-family: Cambria, serif; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;">Your
Appointment Letter will be issued on the date of joining.</span></span><span lang="EN-US" style="font-family: Cambria, serif; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;">
The joining formalities and induction will be carried out in our <b> <?php echo $location;?> office</b>. </span><span lang="EN-US" style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin"><o:p></o:p></span></p><p class="MsoNormal" style="text-align: justify; line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><span class="apple-style-span"><span lang="EN-US" style="font-family: Cambria, serif; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;">Please
submit the following documents to HR at the time of your joining:&nbsp; (1) photocopies of your degree certificates,
(2) certifications, if any, (3) experience/ relieving letters (4) two color
passport-size photos, (5) latest salary slip from your previous organization
and (6) proof of address.</span><span lang="EN-US"><o:p></o:p></span></span></p><p class="MsoNormal" style="text-align: justify; line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><span lang="EN-US" style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:
Calibri">We look forward to welcome you aboard. <o:p></o:p></span></p><p class="MsoNormal" style="text-align: justify; line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><span lang="EN-US" style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;
mso-ascii-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:
Calibri">Sincerely, <o:p></o:p></span></p><p class="MsoNormal" style="line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><span lang="EN-US" style="font-family:&quot;Cambria&quot;,&quot;serif&quot;;mso-ascii-theme-font:minor-latin;
mso-hansi-theme-font:minor-latin;mso-bidi-font-family:Calibri">For <b><?php echo $company;?></b><br>
<br>
<!--[if !supportLineBreakNewLine]--><br>
<!--[endif]--></span><span class="apple-style-span"><span lang="EN-US"><o:p></o:p></span></span></p><p>
    




















</p><p class="MsoNormal" style="line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><span class="apple-style-span"><b><span lang="EN-US" style="font-family: Cambria, serif; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;">&lt;Designation&gt;<o:p></o:p></span></b></span></p>
 </div>


</div>
</body>
     <?php } ?>