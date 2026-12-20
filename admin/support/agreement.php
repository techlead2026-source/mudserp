<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {

       $get_sno_decode = base64_decode($_GET['customer_id']);

visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/SLA Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 

	if (isset($_POST['submit']))
         {
	$qrytransv="select * from support_sla where user_id = '".$get_sno_decode."' and company_id='".$_SESSION['company_id']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
	  $rowtransv = mysql_num_rows($rstransv);
	  if($rowtransv > 0)
	  {
	  $qryupdate = "update support_sla set sla='".$_POST['editor1']."' where company_id='".$_SESSION['company_id']."' and user_id ='".$_POST['customer_id']."' ";
	  $result = mysql_query($qryupdate, $db) or die(mysql_error($db));
	  }
	  else
	  {
	  $qryupdate = "insert into support_sla (sla,company_id,user_id) values('".$_POST['editor1']."','".$_SESSION['company_id']."','".$_POST['customer_id']."')";
	  $result = mysql_query($qryupdate, $db) or die(mysql_error($db));
	  }
    // print_r($_POST);
	 // echo $qryupdate;
  //  die;
	  if(isset($result))
	  {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/SLA/SLA Saved', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 
        print'<script>alert ("SLA saved successfully");</script>';  
	  }
	  else
	  {
		print'<script>alert ("There is some error, please try again");</script>';
	  }
}
    $qrytransv="select * from support_sla where company_id='".$_SESSION['company_id']."' and user_id = '".$get_sno_decode."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
	  $rowtransv1 = mysql_fetch_array($rstransv);

    $status_approved = $rowtransv1['approve'];


		// $menu_active="sla";


    
   



  $qrytransv="select * from customer where company_id='".$_SESSION['company_id']."' and sno=
  '".$get_sno_decode."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
    $rowtransv1 = mysql_fetch_array($rstransv);


     $customer_id = $rowtransv1['sno'];
    $date_of_issue = $rowtransv1['date_of_issue'];
    $name = $rowtransv1['name'];
    $company = $rowtransv1['company'];
    $address = $rowtransv1['address'];
    $pan = $rowtransv1['pan'];
    $email = $rowtransv1['email'];
    $contact = $rowtransv1['contact'];
    $tid = $rowtransv1['tid'];
    $c_dob = $rowtransv1['c_dob'];
    $types_of_instrument = $rowtransv1['types_of_instrument'];
    $folio_no = $rowtransv1['folio_no'];
    $shares_debentures = $rowtransv1['shares_debentures'];
    $company_agrement = $rowtransv1['company_agrement'];
    $no_of_shares = $rowtransv1['no_of_shares'];
    $rta_name = $rowtransv1['rta_name'];
    $price_of_shares = $rowtransv1['price_of_shares'];
    $value_of_shares = $rowtransv1['value_of_shares'];
    $fixxed_fee = $rowtransv1['fixxed_fee'];
    $client_shall_pay = $rowtransv1['client_shall_pay'];
    $amount_payble_by_client = $rowtransv1['amount_payble_by_client'];
    $on_account_advance = $rowtransv1['on_account_advance'];






		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//==============================================================// 
         
	?>


<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
     
        
        <section class="cus-list">
            <div class="container-fluid">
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
                                <form role="form" method="post" action="agreement.php?customer_id=<?php echo $_GET['customer_id'] ?> ">
                                    <textarea class="ckeditor" name="editor1" id="editor1">


<!DOCTYPE html>
<html>
<head>
  <title></title>
 
 <style >
  
td,th{


  border: 1px solid black;
  text-align: center;
  padding: 17px;
}

table{

  border-collapse: collapse;
}


</style>

</head>
<body>

  <strong><u> Securities Recovery Facilitation Agreement </u> </strong><br><br>

  <label> This <strong> Securities Recovery Facilitation Agreement (“Agreement”) </strong> made on this <span style="background-color: #77F4F1" > __ </span> day of <span style="background-color: #77F4F1" > <?php echo $date_of_issue; ?> </span>  , between:  </label>

    <p> <b> Muds Management Pvt Ltd </b> having its registered office at: <b> A-60, Sanjay Gram, , Opposite Sector 14, Gurgaon 122001, </b> represented through its authorized representative, Ms. Shweta Gupta, duly authorized vide board resolution dated 5th February’2022 (hereinafter referred to as <b> “Consultant” </b> , which expression shall unless repugnant to the context or meaning thereof include its associates, successors, legal representatives and permitted assigns) of the <b> First Part; </b> </p>

    <label> <b> And </b> </label>


    <p>  <span style="background-color: #77F4F1" > Ms. <?php echo $name; ?>, aged <?php echo $c_dob; ?> years…….. wife of/daughter of …………; resident of <?php echo $address; ?>. </span> hereinafter referred to as <b> “Client” </b> (which expression shall unless repugnant to the context  meaning thereof include his/her legal heirs, successors, legal representatives and permitted assigns) of the <b> Second Part. </b> </p>

    <p> 
Consultant and Client shall hereinafter individually referred to as <b> “Party” </b> together as <b> “Parties”</b> , and further details of whom are provided as under: 
 </p> <br> <br>
<table >
 <tr>
<th> Particulars </th>
<th> Detail of Consultant  </th>
<th> Details of the Client </th>
  </tr>
  <tr>
<td> Name of Person/Company Muds Management Private Limited  </td>
<td> Muds Management Private Limited </td>
<td> </td>

   </tr>
   <tr> 
    <td> Authorized Person  </td>
    <td>    <?php echo $name; ?> </td>
    <!-- <td>    Shweta Gupta </td> -->
    <td> </td>

   </tr>

   <tr>

   <td> Correspondence Address   </td>
   <td> <?php echo $address; ?> </td>
   <!-- <td> A-60, Sanjay Gram, Opposite Sector-14, Gurgaon-122001 </td> -->
   <td> </td>
   </tr>

   <tr> 
<td> Registered address as per Identification Document </td>
<td> </td>
<td> </td>

    </tr>

    <tr> 
      <td>

 Identification Document
(Passport/Voter ID/Driving License/Aadhar/ GSTIN)    </td>  
<td> </td>
<td> </td>

    </tr>
    </table> <br> 

    <center>

    <label> <b> And </b> </label>

    </center>
    <p> <b> WHEREAS,</b> the Consultant is interalia engaged in the business of rendering services of facilitating recovery of unclaimed and/or lost securities, investments and entitlements thereon (including shares, bonus shares, mutual funds, debentures, insurance, provident fund, postal savings, in-operative bank accounts, dividend and interests etc.); </p> 

    <p> <b>  AND WHEREAS, </b> Client has identified certain unclaimed/ lost securities, investment and entitlements, (details of which are given more particularly in ‘Schedule A’, forming part of this Agreement and hereinafter referred to as “Unclaimed Assets”);

 </p>

 <p> <b> AND WHEREAS,</b> Client wishes to avail the Consultant’s services of facilitating recovery of Unclaimed Assets;

 </p>

 <p> <b>  AND WHEREAS, </b> upon Client’s request, the Consultant has agreed to render the services of facilitating the recovery of Unclaimed Assets to the Client, on the terms and conditions mentioned herein. 
 </p>

 <p> <b>  AND WHEREAS, </b> in furtherance of the above, the Parties are now entering into this Agreement to stipulate and record such terms and conditions of services of facilitating the recovery of Unclaimed Assets (hereinafter referred to as “Services” and the scope of the same are more particularly provided in Clause 1 herein below). </p>

 <p> <b> NOW, THEREFORE, in consideration of the mutual covenants contained herein, the Parties hereto agree as follows: </b>  </p> 

 <p> <b> 1. Scope of Services: </b> The Consultant shall facilitate the recovery of Unclaimed Assets and render the services as detailed herein below </p>

 <p> a. The Consultant shall prepare the legal documents like affidavits, indemnity bonds, necessary forms and application(s) to the Company and/or concerned authorities as may be required for processing claim of Unclaimed Assets by the Client;  </p>

 <p> b. The Consultant shall act as a legal representative for and on behalf of the Client (as authorized as such by the Client at the beginning of the assignment) from the time of making an application to the Company / concerned authorities till the process of claiming the Unclaimed Assets is finally completed. </p>

 <p> c. To assist the Client in interacting and corresponding with the Company, Registrar & Share Transfer Agent (hereinafter referred to as RTA) and other relevant agencies / entities as may be required for the Services.  </p>

<p> d.  To assist the lawyer(s) in the preparation of all necessary legal documents such as affidavits, indemnity bonds, succession certificates, legal heirship certificate, applying for and obtaining probate of the Will (if any), etc. </p>


<p> e.  To claim Unclaimed Assets and legal entitlements thereon (including dividend, interest, bonus shares, and other payouts in relation to the Unclaimed Assets) on behalf of the Client from the Company, Investor Education and Protection Fund, and other concerned entities and organization. 

 </p>

 <p> f. The Client undertakes and verifies that list all the Unclaimed Assets provided to the Consultant for recovery from the IEPF or wherever and whatsoever, are lien/charge free, and that the Client holds a clean title to the Unclaimed Assets. </p>

 <h5> 2.  Compensation – 
 </h5>

<p> <b> a.  Fee - </b> In consideration of the Services rendered by the Consultant, the Client herein agrees to pay the Consultant a fee, the details and mode and manner of which, are as more particularly stipulated in <b>“Schedule B”</b>, forming part of this Agreement (hereinafter referred to as <b>"Fee"</b>).  </p>

<p> <b> b.  Applicable Taxes - </b> The Fee shall be exclusive of the applicable taxes including GST.  

 </p>

 <p> c. <b> Exclusions – </b> Following shall be charged separately and over and above the Fee: </p>

 <p> (i)  Expenses incurred towards public announcement way of newspaper or through mode of publication and gazette notification expenses if required by the Companies/RTA or under the applicable laws shall be borne by the Client only. In case the same is paid by the Consultant, it shall be reimbursed by the Client upon furnishing of the proof thereof.  </p>

 <p>  (ii)  Expenses incurred in procuring succession certificate, legal heir certificate, probate of the Will, marriage certificate and/or any other legal documentation (including lawyer’s fee and the expenses incurred towards fee paid to third party consultants for the purposes of valuation report as may be required to be filed in court for procuring succession certificate, stamp duty, court fees payable to claim and regularize the Unclaimed Assets or such cost as may in be incurred for the purposes of establishing the claim or rights over the Unclaimed Assets or for the purposes of legal representation before any administrative or judicial forum and/or carrying out the legal or statutory formalities.

 </p>

 <p> (iii)  Government fees, regulatory fees, stamp duty, court fees payable to claim and regularize the Unclaimed Assets.  </p>

 <h5> d.  Consequences of non-payment of Fee – </h5>

 <p> (i)  <b> Interest - </b> The Client agrees to pay the Fee in the mode and manner prescribed in Schedule B. Any delay in payment of the Fee beyond the Payment Period shall be subject to 18% interest per annum, calculated from the expiry of the Payment Period.

 </p>

 <h5> (ii)  Pledge and Assignment of Rights-  </h5>

 <p> <b> Pledge - </b> Notwithstanding anything contained herein, and without prejudice to other rights and remedies including the right to charge interest as mentioned hereinabove, in the event of non-payment of the Fee within the Payment Period, the Unclaimed Assets (in case of shares, debentures and other securities) shall, immediately upon the expiry of the Payment Period, stand pledged to the Consultant, and the Consultant shall be entitled at its sole discretion to deal with such Unclaimed Assets in the manner as it may deem fit, including the right to sell, transfer and dispose of the Unclaimed Assets to any third party in order to realize the amount equal to the outstanding Fee, interest accrued thereon in terms of this Agreement and other amount payable by the Client to the Consultant.  </p>

 <p> For the purposes of creating pledge as aforesaid and ensuring that the Consultant is able to invoke its rights as a pledgee, the Client shall comply with all the requirements and formalities as may be prescribed under the applicable laws including but not limited to D&P Regulations. The Client hereby authorizes and empowers, for the purpose hereinafter mentioned, the Consultant and its authorized signatory name hereinbefore, to complete the transfer of the Unclaimed Assets pledged herein in favour of the Consultant fully and forever without any encumbrance and to enable the Consultant to deal with the Unclaimed Assets in the manner the Consultant deems fit. The Client hereby irrevocably agrees that the Consultant shall be entitled to invoke pledge at its absolute discretion at any point of time without giving prior intimation to the Client (as pledgee's right specified in clause 58 (8) of the SEBI (DEPOSITORIES AND PARTICIPANTS) REGULATIONS 1996 as amended from time to time or by any other provisions of law or by contract) and the Consultant shall be entitled to all rights/privileges as a pledgee provided under the provisions of Indian Contract Act, and that the decision of the Consultant in this respect shall be final and conclusive.  </p> 

 <p> The Client shall not give any instruction to his/her participants, for freezing and /or blocking / closing his / their account with the participants in respect of the Unclaimed Assets pledged with the Consultant and /or take any action which may in any way affect the rights, interests etc. of the Consultant with regard to the Unclaimed Assets pledged in terms of this Agreement or which may affect invocation of pledge and /or disposal of securities and/or restrict, limit or withhold the right of the Consultant in invocation of pledge. The Client shall not apply for any duplicate certificate in respect of the Unclaimed Securities or create any interest therein so long as the obligations of the Client to the Consultant in respect of payment of the Fee and other obligations remain undischarged.  The Consultant shall have the right to advise the companies/organizations concerned not to issue such duplicates. The Client undertakes to cooperate in order to enable the Consultant to invoke the pledge and/or realise and recover the outstanding Fee and other payments in terms hereof. 

If any of the Unclaimed Assets is a debt security convertible into equity, and it would be necessary to take a decision regarding the exercise of the right of conversion, the Consultant may in its discretion take a decision either way and such decision taken by the Consultant shall be binding on the Client.

 </p>

 <p> Upon invocation of the pledge, the Consultant shall have all the rights that are generally available to the holder or owner of such securities/Unclaimed Assets. 

 </p>
 <p> The Client declares that the Consultant shall not be answerable or responsible for any damage or depreciation which any of such Unclaimed Assets may suffer whilst in their possession under this agreement nor shall the Consultant be under any liability whatsoever to make any payment of money or to do any other act or things for the purpose of preventing the loss or depreciation of the Unclaimed Assets that will stand pledged with the Consultant in terms of this Agreement.

 </p>

 <p> <b> Assignment of rights – </b> In case of interest, dividends, pay-outs or other rights being Unclaimed Assets, in the event of non-payment of the Fee within the Payment Period, such Unclaimed Assets shall, immediately upon the expiry of the Payment Period, stand assigned to the Consultant, and the Consultant shall be entitled at its sole discretion to deal with such Unclaimed Assets in the manner as it may deem fit, including the right to realise money/value, claim or transfer, assign and/or  dispose of the Unclaimed Assets to realise the amount equal to the outstanding Fee, interest accrued thereon in terms of this Agreement and other amount payable by the Client to the Consultant. The Client undertakes and agrees to do all such acts and deeds as may be required to give effect to the rights to the Consultant as contemplated in this Clause. The Client agrees and undertakes not conduct in any manner which may frustrate the objects of this Clause or create any impediment upon the Consultant to claim its rights as contemplated herein over such Unclaimed Assets.  


 </p>

<p> (iii) <b> Recovery Action - </b> Notwithstanding anything contained herein, and without prejudice to other rights and remedies including the right to charge interest and/or right to invoke pledge as mentioned hereinabove, the Consultant shall initiate recovery proceedings against the Client before the appropriate judicial or recovery forum to realise the outstanding Fee and other payment accrued in terms of this Agreement in favour of the Consultant against the Client. </p>

<p> Until the Fee and other payments are cleared in full in terms of this Agreement, <b> the Client hereby undertakes not to sell or part with the Unclaimed Assets realized/recovered in terms hereof. </b> 

 </p>

 <h5> 3.  Assignment Duration Clause - </h5>

 <p> The Consultant shall endeavour to complete the assignment within a period of 9 months from the execution of this Agreement; provided however, the Consultant shall not be responsible for any delay that may be caused due to the reasons beyond control of the Consultant (including and without limiting to delay caused at the instance of the Company, regulatory or government departments, third party agencies, professionals involved in the process (like legal counsels, tax consultants, chartered accountants, company secretaries etc.) </p>

 <h5> 4.  Representations, and warranties and acknowledgements of the Client - </h5>

 <p> (i)  Client hereby represents and warrants that all the information and data provided and to be provided by the Client are and shall be true, correct and accurate and nothing material has been and shall be concealed by the Client.  </p>

 <p> (ii) The Client hereby represents and warrants that there is no impediment, restriction or any kind of limitation upon the Client to enter into this Agreement, avail the Services and/or discharge the obligations contemplated herein by the Client </p>

 <p> (iii)  The Client hereby confirms and undertakes to comply with legal formalities/procedures as may be required for the purposes of claiming the Unclaimed Assets and/or availing the Services under this Agreement, including furnishing of sureties, getting the KYCs formalities initiated and completed, furnishing of understandings, declarations and indemnity bonds as may be required by any authority, company, agencies etc.  </p>

 <p> (iv) The Client agrees that all the communication to be done between Client and Company, RTAs  or any other concerned authorities will be routed through Consultant or with prior information and consultation with the Consultant. </p>

 <p> (v)  The Client herein agrees and acknowledges that the Consultant is merely a facilitator getting the Unclaimed Assets of the Client realized or recovered and it shall in no manner be responsible for any dispute that may arise between the Client and the company and/or for any discrepancy, limitation or shortcomings in the realised/recovered Unclaimed Assets or rights of the Client over the realised/recovered Unclaimed Assets 

 </p>

 <p> (vi) The Client warrants and undertakes to inform the Consultant immediately and as and when the Unclaimed Assets are credited to Client's demat account or other relevant account/ depositor or is otherwise realized or recovered by the Client, so as to enable the Consultant to claim the Fee in terms of this Agreement. Without prejudice to the other rights and remedies that the Consultant may have (including the right to claim interest), in case of default in notifying the Consultant immediately regarding the realization/recovery of the Unclaimed Assets as mentioned herein, the Consultant shall be entitled to raise invoice at the highest market rates /NAV prevailing from the date of recovery/realization to the date of actual notification of the realization/recovery of the Unclaimed Assets by the Client. </p>

 <p> (vii)  The Client hereby undertakes that the assignment contemplated herein shall be exclusively handled by the Consultant </p>

 <p> (viii) The Client hereby acknowledges that the Consultant shall not be expected by the Client to undertake means and methods for completing the assignment contemplated herein which are beyond the legal and regulatory framework. 

 </p>

 <p> (ix) The Client acknowledges and undertakes that the entire scheme of the Services have been understood and the duration of completion of Service by the Consultant is not time bound as various intermediaries such as company, RTA, IEPF, government organization etc. shall also be involved. The Client acknowledges that there may be delays in the execution and completion of the Services.

 </p>

<p> (x) The Client undertakes to provide and/or execute the following documents (and such other documents as may be required) so as to enable the Consultant to deliver its services: </p>



<ol>
  <li>  Letter of Authorization – authorizing the Consultant to act on behalf of the Client and/or represent the Client before the Company and other concerned agencies, authorities etc. for the purposes of Services</li>
<li>  Self-Attested Pan Card </li>
<li>  Address Proof; </li>

<li>  Cancelled cheque;</li>
<li>  Client Master Copy of the Shareholder(s) and duly attested by Broker</li>
<li>  Original ownership certificate (like share/debenture certificate) (/FIR Copy (If Lost)</li>
<li>  Signature attestation letter from bank on Bank’s letterhead</li>
<li>  PAN Card and Address proof of two witnesses (Four in case of Surety)</li>
<li>  ITR/Income proof etc. of the Surety/Guarantor required for processing the case. </li>
<li> Succession certificate/legal heir certificate/court decree (In case of Transmission).</li>
</ol>



 <p> 5. <b>   Entire Agreement – </b>

This Agreement constitutes the complete agreement between the Parties and sets forth the entire understanding and agreement of the Parties as to the subject matter of this Agreement and supersedes all prior discussions and negotiations or business dealing, customary practice evolved any previous business between them and the parties shall not be bound by any conditions, definitions, warranties, representations and negotiations whether oral or written or made earlier to execution of this Agreement. This Agreement shall not be subject to change or modification except by the execution of an instrument in writing by the Parties. 
 </p>

<p> <b> 6.  Dispute Resolution - </b>

Any dispute, difference, controversy arising relating to the interpretation of this agreement shall be endeavoured to be settled by mutual agreement of the Parties through negotiation, which shall be requested for by a letter addressed by either one of the Parties to the other. If the parties are unable to resolve the dispute by mutual agreement within thirty (30) days from the date of the letter calling for such negotiation by the parties, then either Party may refer such dispute to arbitration. Such Arbitration shall be conducted by the FICCI Arbitration and Conciliation Tribunal (“FACT”) by a Sole Arbitrator appointed as per the rules of FACT. The arbitration shall be held at New Delhi, India under the provisions of Arbitration and Conciliation Act, 1996. Jurisdiction………….

 </p>

 <p> <b> IN WITNESS WHEREOF, </b> the parties hereto have duly entered and executed this Agreement by their duly authorized representative on the day and date above first above written.  </p>

<h5> Name and Signature of Client <span style="margin-left: 800px;"  >   Name and Signature of Consultant  </h5> 
  <b><center><label> <u>  Schedule A </u> </label> <br> <br>
  <label> List of Unclaimed Assets </label> </center> </b>

  <label> Type of Instrument: <?php echo $types_of_instrument ?>;  </label> <br><br>
  <label> (Shares/Debentures/Units/Bank Accounts/Insurance/ PFs/ Mutual funds)  </label> <br> <br>

  <label> For Shares/Debentures:   </label>
<table> 

  
  <tr>
    
<th> Sr. No. </th>
<th> Folio No.  </th>
<th> Company  </th>
<th>   Name of Registrar & Share Transfer Agents  </th>

   </tr>

   <tr>
    <td> 1</td>
    <td> <?php  echo $folio_no ?> </td>
    <td> <?php echo $company; ?> </td>
    <td> <?php echo $shares_debentures; ?></td>
    </tr>

     <tr>
    <td>2. </td>
    <td> </td>
    <td> </td>
    <td> </td>
    </tr>


 <tr>
    <td>3. </td>
    <td> </td>
    <td> </td>
    <td> </td>
    </tr>


 
</table> <br> <br> <br>


<table>
<tr>
    
<th> Sr. No. </th>
<th> Account No.   </th>
<th> Bank Name & Address  </th>
<th> IFSC Code  </th>

   </tr>

   <tr>
    <td>1. </td>
    <td> </td>
    <td> </td>
    <td> </td>
    </tr>

     <tr>
    <td> 2.</td>
    <td> </td>
    <td> </td>
    <td> </td>
    </tr>


 <tr>
    <td>3. </td>
    <td> </td>
    <td> </td>
    <td> </td>
    </tr>




</table>

<tr>
    
<th> Sr. No. </th>
<th> MF Name .  </th>
<th> Folio No.  </th>
<th> Number of Units </th>

   </tr>

   <tr>
    <td>1. </td>
    <td> </td>
    <td> </td>
    <td> </td>
    </tr>

     <tr>
    <td>2. </td>
    <td> </td>
    <td> </td>
    <td> </td>
    </tr>


 <tr>
    <td>3. </td>
    <td> </td>
    <td> </td>
    <td> </td>
    </tr>


</table>

<h5> For Insurance: </h5>
<label style="background-color: grey;" > [To be inserted] </label>

<h5> For Other Assets: </h5>
<label style="background-color: grey;" > [To be inserted] </label>
<center>
<h5 > Schedule B </h5> 
<h5> Fees

 </h5> </center>

 <h5> Fixed Fee Option: </h5>
 <p> (a)  The Client undertakes to pay a fixed fee of Rs.<?php echo $fixxed_fee; ?>(“Fee”) plus applicable GST and other taxes (“Taxes”). </p>
 <p> (b)  Unless otherwise mutually agreed between the Parties, the Fee shall be payable as under and within the time period as mentioned below (“Payment Period”): </p>
 <p>  (i) 50% of the Fee shall be payable simultaneously with execution of the Agreement along with the Taxes as may be applicable on such 50% payment of the Fee. 

 </p>

 <p> (ii) The balance 50% of the Fee shall be payable within 7 bank working days from the date of credit/transmission of the Unclaimed Assets in the demat/bank/other relevant account or depository of the Client </p>

 <p> (c)  The Fixed Fee shall be exclusive of the GST and other applicable taxes (“Taxes”). The Client shall pay the applicable Taxes over and above the Fixed Fee. The Taxes shall be payable along with, and in proportion to, the payment made by the Client towards the aforesaid Fixed Fee. </p>

 <p> (d)  Notwithstanding anything contained herein, payment of Fee upon recovery/realisation of the Unclaimed Assets in the demat/bank/other relevant account or depository of the Client shall not be kept on hold for non-receipt of the dividend (or other entitlement with respect to the Unclaimed Assets) accrued to the Unclaimed Assets.  

 </p>

 <p> (e)  Notwithstanding anything contained herein, in case of early termination of the Agreement for any reason whatsoever, after progress in the Services by the Consultant, the following shall be the fees payable in such case: </p>

 <p> i. After signing of this Agreement and analyzing the case (such as corporate action, any name change/ merger/ demerger fact checking), initiating discussion with the Company or RTA, or any other related authorities, formulating strategy for the case, or preparing the documentation: 50% of the total fixed Fee;

 </p>

 <p> i. After signing of this Agreement and analyzing the case (such as corporate action, any name change/ merger/ demerger fact checking), initiating discussion with the Company or RTA, or any other related authorities, formulating strategy for the case, or preparing the documentation: 50% of the total fixed Fee;

 </p>

 <p> iii. After initiating the formalities to get the Unclaimed Assets realised/recovered: 90% of the total fixed Fee.

 </p>

<h5> Variable Fee Option: </h5>

<p> 1.       The Client undertakes to pay a variable fee (‘Variable Fee”) as under and within the time period as mentioned below (“Payment Period”):

 </p>

 <h5> (a) In cases of recovery of shares/debenture: </h5>

 <h6> (i) The Client shall pay:

 </h6>
 <p> __ % of the aggregate amount of the closing market value of the shares and/or debentures determined on the date of shares and/or debenture credited in the demat account of the Client. 

The amount payable by the Client shall be, therefore:

__  % of the No. of shares/debentures credited in the demat account of the Client X Market price per share/debenture as on the date of credit of the shares/debentures in the demat account of the client.
  </p>

  <h5> (ii) The Variable Fee mentioned herein shall be payable within 7 bank working days from, and as and when, the date the shares and/or debentures are credited in the demat account of the Client.  </h5>

  <p style="font-style: italic;" > For avoidance of doubt, it is hereby clarified that the Variable Fee shall stand payable as and when the shares and/or debentures are credited in the demat account of the Client, and within a period of 7 bank working days  of such credit, whether or not such credit of the shares/debenture comprises of the entire Unclaimed Assets forming subject matter of this Agreement. As regards the Variable Fee with respect to the balance (i.e. unrecovered) Unclaimed Assets (including shares and/or debentures), the same shall be payable as and when the said balance Unclaimed Assets (including shares and/or debentures) are credited in the demat account or other relevant account of the Client.   

 </p>

 <h5> (b) In cases of recovery of mutual funds: </h5>

 <p> The Client shall pay <?php echo $client_shall_pay; ?>  % of the aggregate Net Asset Value (“NAV”), of the mutual fund units credited in the relevant account or depository of the Client, as on the date of credit of the mutual fund units in the relevant account/depository of the Client or to the Client’s credit. The Variable Fee mentioned herein shall be payable within 7 bank working days from the date the mutual fund units are credited in the relevant account or depository of the Client or to the Client’s credit.  </p>

 <h5> The amount payable by the Client shall be, therefore: </h5>

 <p> 

 <?php echo $amount_payble_by_client; ?>  % of the aggregate Net Asset Value (“NAV”), of the mutual fund units credited in the relevant account or depository of the Client, as on the date of credit of the mutual fund units in the relevant account/depository of the Client or to the Client’s credit
 </p>


 <p> For avoidance of doubt, it is hereby clarified that the Variable Fee shall stand payable as and when the mutual fund units are credited in the relevant account or depository of the Client, and within a period of 7 bank working days of such credit, whether or not such credit of the mutual fund units comprises of the entire Unclaimed Assets forming subject matter of this Agreement. As regards the Variable Fee with respect to the balance (i.e. unrecovered) Unclaimed Assets (including mutual funds), the same shall be payable as and when the said balance Unclaimed Assets (including mutual funds) are credited in the relevant account or depository of the Client. 

 </p>

 <h5> In cases of recovery of other Unclaimed Assets: </h5>

 <p>  The Client shall pay <?php echo $client_shall_pay; ?> % of the aggregate value of the Unclaimed Assets realised, or as the case may be, credited in the relevant bank or other account or depository of the Client. The aggregate value shall be considered as on the date of such realisation, or as the case may be, credit in the relevant bank or other account or depository of the Client.  The Variable Fee mentioned herein shall be payable within 7 bank working days from the date the Unclaimed Assets are realised/received by the Client, or as the case may be, credited in the relevant account or depository of the Client. 
For avoidance of doubt, it is hereby clarified that the Variable Fee shall stand payable as and when the Unclaimed Assets are realised or credited in the relevant bank or other account or depository of the Client, and within a period of 7 bank working days of such realisation or credit, whether or not such realisation or credit of the Unclaimed Assets comprises of the entire Unclaimed Assets forming subject matter of this Agreement. As regards the Variable Fee with respect to the balance (i.e. unrecovered) Unclaimed Assets, the same shall be payable as and when the said balance Unclaimed Assets are realised or credited in the relevant bank or other account or depository of the Client. 
 </p>

 <p> 2. The Client shall be required to pay an on-account advance of Rs. <?php echo $on_account_advance; ?>, simultaneously with execution of this Agreement. The said on-account advance shall be adjusted from the Variable Fee payable in term herein.

 </p>
 <p> 3. The Variable Fee shall be exclusive of the GST and other applicable taxes (“Taxes”). The Client shall pay the applicable Taxes over and above the Variable Fee. The Taxes shall be payable along with, and in proportion to, the payment made by the Client towards the aforesaid Variable Fee. </p>

 <p> 4. Notwithstanding anything contained herein, payment of Fee upon recovery/realisation of the Unclaimed Assets in the demat/bank/other relevant account or depository of the Client shall not be kept on hold for non-receipt of the dividend (or other entitlement with respect to the Unclaimed Assets) accrued to the Unclaimed Assets.   </p>













                                                                              




                                      </textarea>
                                   <br>

                                   <?php  

                                   if ($status_approved == 1) {


                                    ?>


                                    <a id="approved" onclick="change()" class="btn btn-warning">Approved</a>

<!-- 
                                   <input type="hidden" name="customer_id" value="<?php echo $customer_id; ?>">
                  <div  class="form-actions right" >
                <button id="save" type="submit" name="submit" class="btn btn-primary blue no-border-radius">Edit SLA</button>
                              <button id="reset" type="reset" class="btn default no-border-radius">Reset</button> -->

                                     <?php
                                   }else{
                                    ?>


                                   <input type="hidden" name="customer_id" value="<?php echo $get_sno_decode; ?>">
                  <div class="form-actions right" >
                <button type="submit" name="submit" class="btn btn-primary blue no-border-radius">Save SLA</button>
                              <button type="reset" class="btn default no-border-radius">Reset</button>




                                    <?php

                                   }


                                    ?>



                              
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


      alert("Approved with Customer not allow editable ");

      // var approved = $("#approved").hide();
      // var save = $("#save").show();
      // var reset = $("#reset").show();

    }
  </script>