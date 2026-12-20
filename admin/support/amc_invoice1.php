<?php
include_once('chklogin.php');
if ($val == 1)
{
$qrypro111="select email,name from customer where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
$rspro111 = mysql_query($qrypro111) or die (mysql_error($db));
$rowpro111 = mysql_fetch_assoc($rspro111);
    $queryck="select * from support_tktdetails where cust_id = '".$rowpro111['email']."' and company_id= '".$_SESSION['company_id']."' ";

    // print_r($queryck);
        $ticket_list = "";
    $rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
   while($row_name = mysql_fetch_assoc($rstrans))
{

    
                 if ($row_name['sub_ticket']) {
    # code...
    if ($row_name['sub_ticket'] == ' A') {

          $tkt_id = $row_name['tkt_id'].$row_name['sub_ticket'];
          // $tkt_id = $row_name['tkt_id'];
    }else{

     $tkt_id = $row_name['sub_ticket'];
     // $tkt_id = $row_name['tkt_id'];
    }
  }else{
     $tkt_id = $row_name['tkt_id'];
  }



        $ticket_list.='<option value="'.$tkt_id.'">'.$tkt_id.'</option>';
}


// $date = date('Y-m-d');


// print_r($date);

// die;



 $customer_id = $_GET['id'];


$contract_start_date = date('Y-m-d');

$contract_expire_date=date('Y-m-d', strtotime('+1 year', strtotime($contract_start_date)) );

$Installments_Start_Date = $contract_start_date;
$Installments_end_Date = $contract_expire_date;
$No_of_Installments = 2;



    //  $qrytrans = "select * from sales $aaa and b_id=0 order by p_date DESC, sno ASC limit $s,15";
    // $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));

 
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Invoice Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

  
     $query = 'Select * from customer where sno = "'.$customer_id.'" ';
    $rstrans = mysql_query($query, $db) or die(mysql_error($db));
    $customer_data =  mysql_fetch_array($rstrans);

     $customer_id  = $customer_data['name'];
     $Rate  = $customer_data['fixxed_fee'];
     $lead_service  = $customer_data['shares1'];
     $Total_AMC_Amount = $customer_data['value_of_shares1']+$customer_data['value_of_shares2']+$customer_data['value_of_shares3']+$customer_data['value_of_shares4']+$customer_data['value_of_shares5'];
     $Installment_Amount = $Total_AMC_Amount / $No_of_Installments;

     // print_r($lead_service);
     // die;

     // $lead_service  = 'Transactional SMS';

     $qryser11="select * from services WHERE service = '".$lead_service."' ";
      $rsser11 = mysql_query($qryser11,$db) or die (mysql_error($db));
     $get_sac = mysql_fetch_assoc($rsser11);
     $sac = $get_sac['sac'];
     $service_category = $get_sac['category'];
     // die;
    // $tax  = $get_sac['gst'];
    $tax  = 18;
    $order_by  = $customer_data['name'];
    $invoice_date  = date("Y-m-d");
    $due_date=Date('Y-m-d', strtotime('+3 days'));
    $Quantity = 1;

    $GST  = $customer_data['gst'];
    $description = $customer_data['folio_no'];

    if($gst == ""){

        $gst = "IGST";

    }elseif ($gst == $_SESSION['tin_no'] ) {
         $gst = "(CGST + SGST)";
    }



    if (isset($_POST['invoicepage']))
    {

        // print_r($_POST);
        // die;
        $p_date = date('Y-m-d', strtotime($_POST['p_date']));

        if (isset($_POST['e_date']))
        {
            $e_date = date('Y-m-d', strtotime($_POST['e_date']));
        }
        else
        {
            $e_date = '';
        }
        $nid = trim($_POST['invoice']);
        $queryck = "select * from invoice where company= '" . $_SESSION['company'] . "' and invoice_no='" . $nid . "' and invoice_to<>'CASH'";
        $rstrans = mysql_query($queryck, $db) or die(mysql_error($db));
        $num = mysql_num_rows($rstrans);


        if ($num == 0)
        {

            $session_id = session_id();
            $qry_maxid = "select max(sno) as maxid from sales";
            $rs_maxid = mysql_query($qry_maxid, $db) or die(mysql_error($db));
            $row_maxid = mysql_fetch_array($rs_maxid);
            $maxid = $row_maxid['maxid'];

            $rowNo = 1;
            $grandTax = 0;
            $grandDiscount = 0;
            //$_POST[] = $_POST['$_POST[0]'] ;//--------------------
            while (isset($_POST["inv_particulars" . "$rowNo"]))
            {
                $rowNo++;
            }
            $rno = $rowNo - 1; //--- Updating row No
            $inv_cGrossTotal = $inv_cVatstax = $inv_cCredit = $inv_cTotal = 0;
            $inv_cnvDiscount = "";
            $before_dis_gst = $_REQUEST['before_dis_gst'];
            $rowdata = "";
            $i = 1; //-- intializing

        //      print_r($rno);

        // die;

            while ($i <= $rno) //-- Condition
            
            { 
            //---S.No.  Particulars Tax Unit Price Quantity  Net Value Tax Amnt Amount(INR)
                $inv_particulars = "inv_particulars" . "$i";
                $inv_hsn = "hsn_number" . "$i";
                $inv_uom = "uom_number" . "$i";
                $inv_tax = "inv_tax" . "$i";
                $inv_rate = "inv_rate" . "$i";
                $inv_quantity = "inv_quantity" . "$i";
                $inv_netvalue = $_POST[$inv_rate] * $_POST[$inv_quantity]; //- Net Value
                $inv_nettax = "inv_nettax" . "$i";
                $inv_discount = "inv_discount" . "$i";
                //        $inv_dis_amt = $_POST[$inv_discount]*$inv_netvalue/100;
                $inv_total = "inv_total" . "$i";
                $inv_description = "inv_description" . "$i";
                $invamount = $inv_netvalue + $_POST[$inv_nettax]; // - Amount value
                //        ----------------
                if ($before_dis_gst == 'Yes')
                {
                    $inv_dis_amt = $_POST[$inv_discount] * $inv_netvalue / 100;
                }
                else
                {
                    $inv_dis_amt = ($inv_netvalue + $_POST[$inv_nettax]) * $_POST[$inv_discount] / 100;
                }
                $inv_cnvDiscount += $inv_dis_amt;


             
                //        ----------------
                /*************************************
                 * BEGIN insert data into sales_pre & sales_pre_tmp
                 *************************************/
                $qry_category = "select category from services where service='" . $_POST[$inv_particulars] . "' and company='" . $_SESSION['company'] . "'";
                $rs_category = mysql_query($qry_category) or die(mysql_error($db));
                $row_category = mysql_fetch_array($rs_category);
                $category = $row_category['category'];

                $qry_category = "select category from products where product='" . $_POST[$inv_particulars] . "' and company='" . $_SESSION['company'] . "'";
                $rs_category = mysql_query($qry_category) or die(mysql_error($db));
                $row_category = mysql_fetch_array($rs_category);
                $category = $row_category['category'];
                $gst_type = $_POST['gst_type'];
                if ($gst_type == 'IGST')
                {
                    $qry_sales_pre = "insert into sales_pre(customer,hsn,uom,s_type,service,category,description,rate,unit,amt,igst,igst_amt,dis_prsnt,dis_amt,maxid,session_id,company_id)values('" . mysql_real_escape_string($_POST['userid']) . "','" . $_POST[$inv_hsn] . "','" . $_POST[$inv_uom] . "','" . $_POST['inv_type'] . "','" . $_POST[$inv_particulars] . "','" . $category . "','" . mysql_real_escape_string($_POST[$inv_description]) . "','" . $_POST[$inv_rate] . "','" . $_POST[$inv_quantity] . "','" . $inv_netvalue . "','" . $_POST[$inv_tax] . "','" . $_POST[$inv_nettax] . "','" . $_POST[$inv_discount] . "','" . $inv_dis_amt . "','" . $maxid . "','" . $session_id . "','" . $_SESSION['company_id'] . "')";
                    $rs_sales_pre = mysql_query($qry_sales_pre, $db) or die(mysql_error($db));
                    $l_sales_id = mysql_insert_id($db);

                    $qry_sales_pre_tmp = "insert into sales_pre_tmp(customer,hsn,uom,s_type,service,category,description,rate,unit,amt,igst,igst_amt,dis_prsnt,dis_amt,maxid,session_id,company_id, sales_id)values('" . mysql_real_escape_string($_POST['userid']) . "','" . $_POST[$inv_hsn] . "','" . $_POST[$inv_uom] . "','" . $_POST['inv_type'] . "','" . $_POST[$inv_particulars] . "','" . $category . "','" . mysql_real_escape_string($_POST[$inv_description]) . "','" . $_POST[$inv_rate] . "','" . $_POST[$inv_quantity] . "','" . $inv_netvalue . "','" . $_POST[$inv_tax] . "','" . $_POST[$inv_nettax] . "','" . $_POST[$inv_discount] . "','" . $inv_dis_amt . "','" . $maxid . "','" . $session_id . "','" . $_SESSION['company_id'] . "', '".$l_sales_id."')";
                    $rs_sales_pre_tmp = mysql_query($qry_sales_pre_tmp, $db) or die(mysql_error($db));

                }
                elseif ($gst_type == 'UTGST')
                {
                    $qry_sales_pre = "insert into sales_pre(customer,hsn,uom,s_type,service,category,description,rate,unit,amt,utgst,utgst_amt,dis_prsnt,dis_amt,maxid,session_id,company_id)values('" . mysql_real_escape_string($_POST['userid']) . "','" . $_POST[$inv_hsn] . "','" . $_POST[$inv_uom] . "','" . $_POST['inv_type'] . "','" . $_POST[$inv_particulars] . "','" . $category . "','" . mysql_real_escape_string($_POST[$inv_description]) . "','" . $_POST[$inv_rate] . "','" . $_POST[$inv_quantity] . "','" . $inv_netvalue . "','" . $_POST[$inv_tax] . "','" . $_POST[$inv_nettax] . "','" . $_POST[$inv_discount] . "','" . $inv_dis_amt . "','" . $maxid . "','" . $session_id . "','" . $_SESSION['company_id'] . "')";
                    $rs_sales_pre = mysql_query($qry_sales_pre, $db) or die(mysql_error($db));
                     $l_sales_id = mysql_insert_id($db);

                    $qry_sales_pre_tmp = "insert into sales_pre_tmp(customer,hsn,uom,s_type,service,category,description,rate,unit,amt,utgst,utgst_amt,dis_prsnt,dis_amt,maxid,session_id,company_id,sales_id)values('" . mysql_real_escape_string($_POST['userid']) . "','" . $_POST[$inv_hsn] . "','" . $_POST[$inv_uom] . "','" . $_POST['inv_type'] . "','" . $_POST[$inv_particulars] . "','" . $category . "','" . mysql_real_escape_string($_POST[$inv_description]) . "','" . $_POST[$inv_rate] . "','" . $_POST[$inv_quantity] . "','" . $inv_netvalue . "','" . $_POST[$inv_tax] . "','" . $_POST[$inv_nettax] . "','" . $_POST[$inv_discount] . "','" . $inv_dis_amt . "','" . $maxid . "','" . $session_id . "','" . $_SESSION['company_id'] . "', '".$l_sales_id."')";
                    $rs_sales_pre_tmp = mysql_query($qry_sales_pre_tmp, $db) or die(mysql_error($db));
                }
                else
                {
                    $sgst = $cgst = $_POST[$inv_tax] / 2;
                    $sgst_amt = $cgst_amt = $_POST[$inv_nettax] / 2;
                    $qry_sales_pre = "insert into sales_pre" . "(customer,hsn,uom,s_type,service,category,description,rate,unit,amt,cgst,cgst_amt,sgst,sgst_amt,dis_prsnt,dis_amt,maxid,session_id,company_id)" . "values('" . mysql_real_escape_string($_POST['userid']) . "','" . $_POST[$inv_hsn] . "','" . $_POST[$inv_uom] . "','" . $_POST['inv_type'] . "','" . $_POST[$inv_particulars] . "','" . $category . "','" . mysql_real_escape_string($_POST[$inv_description]) . "','" . $_POST[$inv_rate] . "','" . $_POST[$inv_quantity] . "','" . $inv_netvalue . "'," . "'" . $cgst . "','" . $cgst_amt . "'," . "'" . $sgst . "','" . $sgst_amt . "'," . "'" . $_POST[$inv_discount] . "','" . $inv_dis_amt . "','" . $maxid . "','" . $session_id . "','" . $_SESSION['company_id'] . "')";
                    $rs_sales_pre = mysql_query($qry_sales_pre, $db) or die(mysql_error($db));
                     $l_sales_id = mysql_insert_id($db);

                    $qry_sales_pre_tmp = "insert into sales_pre_tmp(customer,hsn,uom,s_type,service,category,description,rate,unit,amt,cgst,cgst_amt,sgst,sgst_amt,dis_prsnt,dis_amt,maxid,session_id,company_id, sales_id)" . "values('" . mysql_real_escape_string($_POST['userid']) . "','" . $_POST[$inv_hsn] . "','" . $_POST[$inv_uom] . "','" . $_POST['inv_type'] . "','" . $_POST[$inv_particulars] . "','" . $category . "','" . mysql_real_escape_string($_POST[$inv_description]) . "','" . $_POST[$inv_rate] . "','" . $_POST[$inv_quantity] . "','" . $inv_netvalue . "'," . "'" . $cgst . "','" . $cgst_amt . "'," . "'" . $sgst . "','" . $sgst_amt . "'," . "'" . $_POST[$inv_discount] . "','" . $inv_dis_amt . "','" . $maxid . "','" . $session_id . "','" . $_SESSION['company_id'] . "', '".$l_sales_id."')";
                    $rs_sales_pre_tmp = mysql_query($qry_sales_pre_tmp, $db) or die(mysql_error($db));

                }

                /*************************************
                 * END insert data into sales_pre & sales_pre_tmp
                 *************************************/

                $inv_cGrossTotal += $inv_netvalue;
                $inv_cVatstax += $_POST[$inv_nettax];
                //  $inv_cnvDiscount += ($inv_netvalue * $_POST[$inv_discount])/100 ;
                $inv_cTotal = $inv_cGrossTotal + $inv_cVatstax - $inv_cnvDiscount + $inv_cCredit;
                $amt = $inv_cGrossTotal + $inv_cVatstax - $inv_cnvDiscount;
                $i++;

            }

            //check no of rows for this transaction in sales_pre table
            $qry_num = "select count(*) as num_row,s_type from sales_pre where session_id='" . $session_id . "' and maxid='" . $maxid . "' and customer='" . mysql_real_escape_string($_POST['userid']) . "'";
            $rs_num = mysql_query($qry_num, $db) or die(mysql_error($db));
            $row_num = mysql_fetch_array($rs_num);
            $num_row = $row_num['num_row'];
            $s_type = $row_num['s_type'];
            if ($num_row == 1)
            {
                $qry_details = "select * from sales_pre where session_id='" . $session_id . "' and maxid='" . $maxid . "' and customer='" . mysql_real_escape_string($_POST['userid']) . "'";
                $rs_details = mysql_query($qry_details, $db) or die(mysql_error($db));
                $row_details = mysql_fetch_array($rs_details);

                $s_type = $row_details['s_type'];
                $service = $row_details['service'];
                $rate = $row_details['rate'];
                $unit = $row_details['unit'];
                $tax_prsnt = $row_details['tax_prsnt'];
                $samt = $row_details['tax_amt'];
                $description = $row_details['description'];
                $category = $row_details['category'];
                $inv_dis_pr = $_POST['$inv_discount'];
            }
            elseif ($num_row > 1)
            {
                $service = 'Multiple';
                $rate = 'Multiple';
                $unit = 'Multiple';
                $tax_prsnt = 'Multiple';
                $tax_amt = 'Multiple';
                $description = 'Multiple';
                $category = 'Multiple';
                $inv_dis_pr = 'Multiple';
            }

            if ($num_row != 0)
            {

                // inserting data into sales table
                $query1 = "insert into sales (customer,s_type,gst_type,service,invoice,p_date,due_date,rate,unit,amt,percent,samt,total,od,status,remark,description,inv_dis_pr,inv_dis,company,category,maxid,session_id) " . "values ('" . mysql_real_escape_string($_POST['userid']) . "','" . $s_type . "','" . $gst_type . "','" . $service . "','" . trim($_POST['invoice']) . "','" . $p_date . "','" . $e_date . "' ,'" . $rate . "','" . $unit . "','" . $inv_cGrossTotal . "' ,'" . $tax_prsnt . "','" . $inv_cVatstax . "','" . $amt . "','" . $amt . "',
                'Pending' ,'" . mysql_real_escape_string($_POST['remark']) . "','" . mysql_real_escape_string($description) . "','" . $inv_dis_pr . "','" . $inv_cnvDiscount . "','" . $_SESSION['company'] . "','" . $category . "','" . $maxid . "','" . $session_id . "')";
                $rstrans = mysql_query($query1, $db) or die(mysql_error($db));

                $qrytrans3p = "select max(sno) as sid from sales where company='" . $_SESSION['company'] . "'";
                $result3p = mysql_query($qrytrans3p);
                while ($row3p = mysql_fetch_array($result3p))
                {
                    $sid = $row3p['sid'];
                }

                // Insert Into Ledger Table ===
                $sqlLedger = "INSERT INTO `tbl_ledger`(`ref_ids`, `ref_type`, `name`, `date_sdate`, `mode_invoice`, `ref_no`, `credit`, `debit_payable`, `account_for_remark`, `crdr_cstname`, `company_id`, `company`) 
                VALUES ('".$sid."','Sales','".$sid."','".$p_date."','Invoice','".trim($_POST['invoice'])."','0','".$amt."','" . mysql_real_escape_string($_POST['remark']) . "','" . mysql_real_escape_string($_POST['userid']) . "','" . $_SESSION['company_id'] . "','" . $_SESSION['company'] . "')";
                $sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
                // Insert Into Ledger Table #END ===

                $acc_type_pro = 'Income';
                if ($_POST['inv_type'] == 'Product')
                {
                    $acc_name_pro = 'Sales';
                }
                elseif ($_POST['inv_type'] == 'Service')
                {
                    $acc_name_pro = 'Services';
                }

                $acc_type_dis = 'Expenses';
                $acc_name_dis = 'Discounts';
                if ($gst_type == 'IGST')
                {
                    $acc_type_tax = 'Current Liabilities';
                    $acc_name_tax = 'IGST Payable';
                    $myqry = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('" . $sid . "','" . $inv_cGrossTotal . "','" . $p_date . "','" . $acc_type_pro . "','" . $acc_name_pro . "','" . $_SESSION['company'] . "')";
                    $result = mysql_query($myqry);
                    $myqry1 = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('" . $sid . "','" . $inv_cnvDiscount . "','" . $p_date . "','" . $acc_type_dis . "','" . $acc_name_dis . "','" . $_SESSION['company'] . "')";
                    $result1 = mysql_query($myqry1);
                    $myqry2 = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('" . $sid . "','" . $inv_cVatstax . "','" . $p_date . "','" . $acc_type_tax . "','" . $acc_name_tax . "','" . $_SESSION['company'] . "')";
                    $result2 = mysql_query($myqry2);
                }
                elseif ($gst_type == 'UTGST')
                {
                    $acc_type_tax = 'Current Liabilities';
                    $acc_name_tax = 'UTGST Payable';
                    $myqry = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('" . $sid . "','" . $inv_cGrossTotal . "','" . $p_date . "','" . $acc_type_pro . "','" . $acc_name_pro . "','" . $_SESSION['company'] . "')";
                    $result = mysql_query($myqry);
                    $myqry1 = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('" . $sid . "','" . $inv_cnvDiscount . "','" . $p_date . "','" . $acc_type_dis . "','" . $acc_name_dis . "','" . $_SESSION['company'] . "')";
                    $result1 = mysql_query($myqry1);
                    $myqry2 = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('" . $sid . "','" . $inv_cVatstax . "','" . $p_date . "','" . $acc_type_tax . "','" . $acc_name_tax . "','" . $_SESSION['company'] . "')";
                    $result2 = mysql_query($myqry2);
                }
                else
                {
                    $acc_type_tax = 'Current Liabilities';
                    $acc_name_tax1 = 'SGST Payable';
                    $acc_name_tax = 'CGST Payable';
                    $inv_cGrossTota = $inv_cGrossTotal / 2;
                    $inv_cnvDiscoun = $inv_cnvDiscount / 2;
                    $inv_cVatsta = $inv_cVatstax / 2;

                    $myqry = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('" . $sid . "','" . $inv_cGrossTota . "','" . $p_date . "','" . $acc_type_pro . "','" . $acc_name_pro . "','" . $_SESSION['company'] . "')";
                    $result = mysql_query($myqry);
                    $myqry1 = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('" . $sid . "','" . $inv_cnvDiscoun . "','" . $p_date . "','" . $acc_type_dis . "','" . $acc_name_dis . "','" . $_SESSION['company'] . "')";
                    $result1 = mysql_query($myqry1);
                    $myqry2 = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('" . $sid . "','" . $inv_cVatsta . "','" . $p_date . "','" . $acc_type_tax . "','" . $acc_name_tax . "','" . $_SESSION['company'] . "')";
                    $result2 = mysql_query($myqry2);
                    $myqry = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('" . $sid . "','" . $inv_cGrossTota . "','" . $p_date . "','" . $acc_type_pro . "','" . $acc_name_pro . "','" . $_SESSION['company'] . "')";
                    $result = mysql_query($myqry);
                    $myqry1 = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('" . $sid . "','" . $inv_cnvDiscoun . "','" . $p_date . "','" . $acc_type_dis . "','" . $acc_name_dis . "','" . $_SESSION['company'] . "')";
                    $result1 = mysql_query($myqry1);
                    $myqry2 = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('" . $sid . "','" . $inv_cVatsta . "','" . $p_date . "','" . $acc_type_tax . "','" . $acc_name_tax1 . "','" . $_SESSION['company'] . "')";
                    $result2 = mysql_query($myqry2);
                }
                //inventory calculation if Product
                $qry_details = "select * from sales_pre where session_id='" . $session_id . "' and maxid='" . $maxid . "' and customer='" . mysql_real_escape_string($_POST['userid']) . "'";
                $rs_details = mysql_query($qry_details, $db) or die(mysql_error($db));
                while ($row_details = mysql_fetch_array($rs_details))
                {
                    //        echo $_POST['inv_type'];
                    if ($_POST['inv_type'] == 'Product')
                    {
                        $porduct_id = '';
                        $qryinv = "select * from products where product='" . mysql_real_escape_string($row_details['service']) . "' and category='" . mysql_real_escape_string($row_details['category']) . "' and company='" . $_SESSION['company'] . "'";
                        $rsinv = mysql_query($qryinv) or die(mysql_error($db));
                        while ($rowinv = mysql_fetch_assoc($rsinv))
                        {
                            $porduct_id = $rowinv['sno'];
                            $quantity = $rowinv['quantity'] - $row_details['unit'];
                            $asset = $rowinv['price'] * $quantity;
                            $query = "update products set quantity='" . $quantity . "', asset='" . $asset . "' where product='" . $rowinv['product'] . "' and category='" . mysql_real_escape_string($row_details['category']) . "' and company='" . $_SESSION['company'] . "'";
                            $rstrans = mysql_query($query, $db) or die(mysql_error($db));
                        }
                        //    $query3="INSERT INTO `stock_trans` (`sno`, `product_id`, `product_name`, `product_cr`, `product_dr`, `company`, `company_id`, `add_date`) VALUES (NULL, '".$porduct_id."', '".$row_details['service']."', '', '".$row_details['unit']."', '".$_SESSION['company']."','".$_SESSION['company_id']."', CURRENT_TIMESTAMP);";
                        //    $rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
                        $query_3 = "INSERT INTO `stock_trans` (`sno`,`remarks`, `price`, `cate_name`, `product_id`, `product_name`, `product_cr`, `product_dr`, `company`, `company_id`, `add_date`)" . " VALUES (NULL,'Sales Invoice','" . $row_details['rate'] . "','" . $row_details['category'] . "', '" . $porduct_id . "', '" . $row_details['service'] . "', '', '" . $row_details['unit'] . "', '" . $_SESSION['company'] . "','" . $_SESSION['company_id'] . "', CURRENT_TIMESTAMP);";
                        $rstrans3 = mysql_query($query_3, $db) or die(mysql_error($db));
                        //          ===========================Remove  Code========================
                        //      $qryinv_trns="select * from products_trans where product='".mysql_real_escape_string($row_details['service'])."' and category='".mysql_real_escape_string($row_details['category'])."' and company='".$_SESSION['company']."'";
                        $qryinv_trns = "select * from products_trans where product='" . mysql_real_escape_string($row_details['service']) . "' and category='" . mysql_real_escape_string($row_details['category']) . "' and balance>0 and company='" . $_SESSION['company'] . "'";
                        $rsinv_trns = mysql_query($qryinv_trns) or die(mysql_error($db));
                        $unit = $row_details['unit'];
                        $num_rows = mysql_num_rows($rsinv_trns);
                        if ($num_rows > 0)
                        {
                            while ($rowinv_trns = mysql_fetch_assoc($rsinv_trns))
                            {
                                if ($unit > $rowinv_trns['balance'])
                                {
                                    $unit = $unit - $rowinv_trns['balance'];
                                    $query = "update products_trans set balance=0 where sno='" . $rowinv_trns['sno'] . "'";
                                    //        $query="update products_trans set balance=$unit where sno='".$rowinv_trns['sno']."'";
                                    $rstrans = mysql_query($query, $db) or die(mysql_error($db));
                                }
                                elseif ($unit <= $rowinv_trns['balance'])
                                {
                                    $balance = $rowinv_trns['balance'] - $unit;
                                    $query = "update products_trans set balance='" . $balance . "' where sno='" . $rowinv_trns['sno'] . "'";
                                    $rstrans = mysql_query($query, $db) or die(mysql_error($db));
                                    $unit = 0;
                                }
                            }
                        }
                        else
                        {
                            $qryinv_trns = "select * from products_trans where product='" . mysql_real_escape_string($row_details['service']) . "' and category='" . mysql_real_escape_string($row_details['category']) . "' and company='" . $_SESSION['company'] . "'";
                            $rsinv_trns = mysql_query($qryinv_trns) or die(mysql_error($db));
                            while ($rowinv_trns = mysql_fetch_assoc($rsinv_trns))
                            {
                                $unit = "-" . $unit;
                                $unit = $rowinv_trns['balance'] + $unit;

                                $query = "update products_trans set balance=$unit where sno='" . $rowinv_trns['sno'] . "'";
                                $rstrans = mysql_query($query, $db) or die(mysql_error($db));
                            }
                        }

                    }
                }

                /******************************
                 *BEGIN Invoice table insert
                 ******************************/
                $qrytra1 = "select email,address from customer where name='" . mysql_real_escape_string($_POST['userid']) . "' and company='" . $_SESSION['company'] . "'";
                $rstr1 = mysql_query($qrytra1) or die(mysql_error($db));
                $rst1 = mysql_fetch_array($rstr1);
                $mode = implode(" / ", $_POST['check_list1']);

                $query3 = "insert into invoice (invoice_no,invoice_type,invoice_to,inv_note,s_date,due_date,purchase_no,order_by,company,vehicle_no) values ('" . $nid . "','" . $_POST['inv_type'] . "','" . mysql_real_escape_string($_POST['userid']) . "','" . mysql_real_escape_string($_POST['inv_note']) . "','" . $p_date . "','" . $e_date . "','" . mysql_real_escape_string($_POST['inv_orderno']) . "','" . mysql_real_escape_string($_POST['inv_orderby']) . "','" . $_SESSION['company'] . "','" . mysql_real_escape_string($_POST['vehicle_no']) . "')";
                $rstrans3 = mysql_query($query3, $db) or die(mysql_error($db));

                $query4 = "update invoice set shipped_to='" . $_POST['shipped_to'] . "', amt='" . $inv_cGrossTotal . "',samt='" . $inv_cVatstax . "',credit=0,inv_note='" . mysql_real_escape_string($_POST['inv_note']) . "',total='" . $_POST['grandTotalCal'] . "',inwords='" . $_POST['dddd'] . "',mode='" . $mode . "',e_note='" . mysql_real_escape_string($_POST['e_note']) . "',e_cc='" . $_POST['e_cc'] . "' where `invoice_no`='" . $nid . "' and invoice_to<>'CASH' and company='" . $_SESSION['company'] . "'";
                $rstrans4 = mysql_query($query4, $db) or die(mysql_error($db));

                /******************************
                 *END Invoice table insert
                 ******************************/
            }

            visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Invoice Page/Invoice Added ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
            print '<script>alert ("Invoice Generated successfully");window.location="invoice1.php?p=1";</script>';
        }
        else
        {
            visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Invoice Page/Invoice already Added ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
            print '<script>alert ("This Invoice No already exists");history.back();</script>';
        }
    }
    else
    {

        visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Invoice Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
    }

    $qry_ser = "select * from services where company='" . $_SESSION['company'] . "'";
    $rs_ser = mysql_query($qry_ser) or die(mysql_error($db));
    $ser = '';
    while ($row_ser = mysql_fetch_assoc($rs_ser))
    {
        $ser .= '<option value="' . $row_ser['service'] . '">' . $row_ser['service'] . '</option>';
    }
    $qry_pro = "select * from products where company='" . $_SESSION['company'] . "'";
    $rs_pro = mysql_query($qry_pro) or die(mysql_error($db));
    while ($row_pro = mysql_fetch_assoc($rs_pro))
    {
        $ser .= '<option value="' . $row_pro['product'] . '">' . $row_pro['product'] . '</option>';
    }

    //    $qrytra="select * from customer where company='".$_SESSION['company']."'";
    $qrytra = "select * from customer where company='" . $_SESSION['company'] . "' and name<>'CASH'";
    $rstr = mysql_query($qrytra) or die(mysql_error($db));
    $cus = '';
    $id = '';
    $cus .= '<option value="CASH">CASH</option>';
    while ($rst = mysql_fetch_assoc($rstr))
    {
        $cus .= '<option data-idd="' . $rst['sno'] . '" value="' . $rst['name'] . '">' . $rst['name'] . '</option>';
        $id .= '<option value="' . $rst['sno'] . '">' . $rst['sno'] . '</option>';
    }

    $qry_company = "select * from user where level='admin' and company='" . $_SESSION['company'] . "'";
    $rs_company = mysql_query($qry_company) or die(mysql_error($db));
    $row_company = mysql_fetch_array($rs_company);

    //  ------------------------------Insert Customer Code------------------------------
    if (isset($_POST['new_customer']))
    {
        $queryck = "select * from customer where name= '" . mysql_real_escape_string($_POST['ename']) . "' and company_id='" . $_SESSION['company_id'] . "'";
        $rstrans = $conn->query($queryck);
        $num = $rstrans->num_rows;
        if ($num == 0 && $_POST['ename'] != '' && $_POST['ename'] != ' ')
        {
            $qry_email = "select * from customer where email='" . $_POST['e_email'] . "'";
            $rs_email = $conn->query($qry_email);
            $num_email = $rs_email->num_rows;
            if ($num_email == 0)
            {
                $query1 = "insert into customer (name,userid,contact,email,gst,
            tin,address,pan,company,company_id) 
        values ('" . mysql_real_escape_string($_POST['ename']) . "','" . mysql_real_escape_string($_POST['name']) . "',
                '" . mysql_real_escape_string($_POST['phone']) . "' ,'" . mysql_real_escape_string($_POST['e_email']) . "' ," . "'" . mysql_real_escape_string($_POST['gst_no']) . "' ," . "'" . mysql_real_escape_string($_POST['tin_no']) . "' ," . "'" . mysql_real_escape_string($_POST['address']) . "' ," . "'" . mysql_real_escape_string($_POST['pan_no']) . "','" . $_SESSION['company'] . "','" . $_SESSION['company_id'] . "')";

                $conn->query($query1);
                visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Invoice/Add customers/customers Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
                print '<script>alert ("Customer successfully added");window.location="invoice1.php?id=11855";</script>';
            }
            else
            {
                print '<script>alert ("This email is already exists, use another email");window.location="invoice1.php?p=1";</script>';
            }
        }
        else
        {
            print '<script>alert ("Customer already exists");window.location="invoice1.php?p=1";</script>';
        }
    }
    //  ------------------------------Insert Customer Code------------------------------
    

    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//
    //---------------------------------------------------------------//
    /* ------------- */
    include_once ("head.php"); /* ---------- */
    /* ------------- */
    include_once ("header.php"); /* ---------- */
    /* ------------- */
    include_once ("sidebar.php"); /* ---------- */
    //==============================================================//
    

    
?>
 <style type="text/css">
  .order_list{
    height:32px;
    font-size:12px;
  }
 </style>
 <!--<script src="mainjava.js"></script>-->
  <script type="text/javascript">

   
function cal(id){

                                            var checkBox = document.getElementById("check"+id).checked;
                                                    // if (checkBox == false) {
                                                    //     alert("Please first Select row");
                                                    //     $("#inv_rate"+id).val("");
                                                    //     return false;
                                                    // }


                                                   
                                                   
  // function amountManager(dataPart,rowNo,getText) // Calculating Total 
        var getText = "tax";
        // var getText = "rate";
        var dataPart = 18;
        var rowNo = id;
      { 
           var inv_tax = "#inv_tax"+rowNo;
           var inv_quantity = "#inv_quantity"+rowNo;
           var inv_rate = "#inv_rate"+rowNo;
           var inv_discount = "#inv_discount"+rowNo;
         var inv_total = "#inv_total"+rowNo;
         var inv_nettax = "#inv_nettax"+rowNo;
           var cqnty = 0; var ctax = 0; var crate = 0; var cdiscount = 0; 
         if(getText == "tax")
          {
           cqnty = $(inv_quantity).val();
           ctax = dataPart; // Tax
           crate = $(inv_rate).val();
           cdiscount = $(inv_discount).val();         
          }
          else if(getText == "quantity")
          {
           cqnty = dataPart;  //quantity
           ctax = $(inv_tax).val();
           crate = $(inv_rate).val();
           cdiscount = $(inv_discount).val();
          }
          else if(getText == "discount")
          {
           cqnty = $(inv_quantity).val();
           ctax = $(inv_tax).val();
           crate = $(inv_rate).val();
           cdiscount = dataPart;  //discount
          }
          else if(getText == "rate")
          {
          cqnty =$(inv_quantity).val();
          ctax = $(inv_tax).val();
          crate = dataPart;  // rate
          cdiscount = $(inv_discount).val();
          }
         
           var camount = cqnty * crate;
           <?php if ($before_dis_gst == 'Yes')
            { ?>
                   var discountClaculator = camount*cdiscount/100;  //-- Net discount
                   var taxClaculator = (camount - discountClaculator) * ctax/100;  //-- Net Tax  
                   var totalAmount = (camount -discountClaculator + taxClaculator);
                   <?php
            }
            else
            { ?>
                   var taxClaculator = camount * ctax/100;  //-- Net Tax  
                   var discountClaculator = (camount + taxClaculator)*cdiscount/100;  //-- Net discount
                   var totalAmount = (camount + taxClaculator) - discountClaculator;
                   <?php
            } ?>
                        
                 
                   $(inv_total).val(totalAmount.toFixed(2));
                   $(inv_nettax).val(taxClaculator.toFixed(2));


                                                    var price1 = $("#inv_rate1").val();
                                                    var price2 = $("#inv_rate2").val();
                                                    var price3 = $("#inv_rate3").val();
                                                    var price4 = $("#inv_rate4").val();
                                                    var price5 = $("#inv_rate5").val();
                                                    var price6 = $("#inv_rate6").val();
                                                    var price7 = $("#inv_rate7").val();
                                                    var price8 = $("#inv_rate8").val();
                                                    var price9 = $("#inv_rate9").val();
                                                    var price10 = $("#inv_rate10").val();
                                                    var a = 0;
                                                    var b = 0;
                                                    var c = 0;
                                                    var d = 0;
                                                    var e = 0;
                                                    var f = 0;
                                                    var g = 0;
                                                    var h = 0;
                                                    var i = 0;
                                                    var j = 0;
                                                    if (price1) {
                                                        a = parseInt(price1) + parseFloat($("#inv_nettax1").val());
                                                    }

                                                     if (price2) {
                                                     b = parseInt(price2) + parseFloat($("#inv_nettax2").val());
                                                    }

                                                     if (price3) {
                                                     c = parseInt(price3) + parseFloat($("#inv_nettax3").val());
                                                    }

                                                    if (price4) {
                                                     d = parseInt(price4) + parseFloat($("#inv_nettax4").val());
                                                    }

                                                    if (price5) {
                                                     e = parseInt(price5) + parseFloat($("#inv_nettax5").val());
                                                    }

                                                     if (price6) {
                                                     f = parseInt(price6) + parseFloat($("#inv_nettax6").val());
                                                    }
                                                     if (price7) {
                                                     g = parseInt(price7) + parseFloat($("#inv_nettax7").val());
                                                    }
                                                     if (price8) {
                                                     h = parseInt(price8) + parseFloat($("#inv_nettax8").val());
                                                    }
                                                     if (price9) {
                                                     i = parseInt(price9) + parseFloat($("#inv_nettax9").val());
                                                    }
                                                     if (price10) {
                                                     j = parseInt(price10) + parseFloat($("#inv_nettax10").val());
                                                    }

                                                    var total = a+b+c+d+e+f+g+h+i+j;
                                                    console.log(total);
                                                    $("#grandTotalCal").val(total.toFixed(2));


        
      }};
        
    //-------------- CLOSING FUNCTION FOR TAX AMOUNT CALCULATING  -------------------
      


      //-------------- CLOSING FUNCTION FOR NUMBER INTO WORDS -------------------

      /*-------------------------------------------------------------------------------
      ---------------------------- another way of table creation-----------------------*/
function change_inv_type(sel='')
{
    if(sel==''){
        sel=$(".a_dataaa");
//        alert("blank");
    }
    var gst_type1=document.getElementById("inv_type").value;  
    if(gst_type1 == 'Service')
    {
        document.getElementById("hsn_ty66").innerHTML = 'SAC';
         $.get('invoice_list_data.php', {types:'Service'}, function(result){
//            return result;
            $(sel).html(result);
//            $(sel).append(result);
        });
    }
    else{
        document.getElementById("hsn_ty66").innerHTML ='HSN'; 
        $.get('invoice_list_data.php', {types:'Product'}, function(result){
//            return result; 
            $(sel).html(result);
        });
    }
}


$(document).ready(function () {
   var counter = 0;
 
  
  
  
//---------- NOTICE FOR CLICK #
var jam = 0;
var sam = "etc";
  $("#rule_notice").on("click", function (event) {
     noticeboard(jam);
     jam++;
  });
  
  $("#inv_emailText").on("click", function (event) {
    noticeboard(sam);
  });
    
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#p_date').datepick();
$('#e_date').datepick();

});         //--------- DOC.READY ENDS HERE
//var dar='';
//change_inv_type(dar);
setTimeout(function(){
  var dar='';
change_inv_type(dar);
}, 1000);





function noticeboard(tamper)
{
  if(tamper == 0){
  alert("Be sure to Edit Company Invoice Rule.");
  $("#rule_notice").css('color', 'rgb(39, 24, 24)').css('background-color','rgb(0, 255, 255)');
  }
  else if(tamper == "etc"){
  $("#inv_emailText").css('color', 'maroon');
  } 
  else{ exit(); }
}



function calculateRow(row) {
var price = +row.find('input[name^="inv_rate"]').val();

}

function calculateGrandTotal() {
var grandTotal = 0;
$("table.order-list").find('input[name^="inv_rate"]').each(function () {
    grandTotal += +$(this).val();
}

);
$("#grandtotal").text(grandTotal.toFixed(2));
}
function change_gst_status()
{
    var gst_type=document.getElementById("gst_type").value;  
     document.getElementById("gst_type22").innerHTML = gst_type+' %'; 
     document.getElementById("gst_type221").innerHTML = 'Net '+gst_type; 
//    var status_data = document.getElementById("gst_type").value;
//    alert('test'+gst_type);
} 
  </script>  
  
   <!-------------------------------Start New Customer TAK--------------------------->
      
      <!-------------------------------End New Customer HTML Code TAK--------------------------->
    <!--- BEGIN script for checking invoice no -->
    <script>
      function checkInvoice(str) {
        str      = encodeURIComponent(str);
        existVal = document.getElementById("lastInvNo").innerHTML;
          if (str == "" || str == null) {
              document.getElementById("invoice_check").innerHTML = "<b>Last Invoice: "+existVal+"</b>";
              return;
          } else { 
              if (window.XMLHttpRequest) {
                  // code for IE7+, Firefox, Chrome, Opera, Safari
                  xmlhttp = new XMLHttpRequest();
              } else {
                  // code for IE6, IE5
                  xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
              }
              xmlhttp.onreadystatechange = function() {
                  if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                    document.getElementById("invoice_check").innerHTML = xmlhttp.responseText;
                  }
              }
              xmlhttp.open("GET","invoice_check.php?q="+str,true);
              xmlhttp.send();
          }
      }
    </script>
    <!--- END script for checking invoice no -->
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content 
      <div style="min-height: 903px;" class="content-wrapper">--> 
      <div >
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-pencil"></i>Service Desk</a></li>
            <li class="active">Manage AMC Contracts</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Manage AMC Contracts</h1>
        </section>
 
        <div class="container-fluid">
            <div class="row">
             <div class="col-md-6 " >
                    <div class="portlet box yellow no-border-radius">
                      <div class="portlet-title">
                        <div class="caption">
                        <i class="fa fa-gift"></i>
                       Manage AMC Contracts <span style="margin-left: 10px;"> ( Customer Name:  <?php echo $customer_id; ?> )</span>
                      </div>
                    </div>
                    <div class="portlet-body form" >
                    <form class="horizontal-form" method="post" action="amc-dues2.php?id=<?php echo $_GET['id'] ?>">
                        <div class="form-body">
                          <div class="row">
                            <div class="col-md-3" hidden="" >
                              <div class="form-group">
                                <label class="control-label">Invoice To :</label>
                                <input type="text" name="userid" id="userid" value="<?php echo $customer_id; ?>">
                              </div>
                            </div> 
                             
                                <?php
                                    /** last invoice no */
                                    //                              $invoice="select invoice_no from invoice WHERE company='".$_SESSION['company']."' and invoice_to<>'CASH' order by sno DESC limit 1";
                                    $invoice = "select invoice_no from invoice WHERE company='" . $_SESSION['company'] . "'  order by sno DESC limit 1";
                                    $invoice1 = mysql_query($invoice);
                                    while ($invoice2 = mysql_fetch_array($invoice1))
                                    {
                                        $inv = $invoice2['invoice_no'];
                                    }
                                    $total_inv_cnt = 1;
                                    $qry_inv_cnt = "select * from invoice where company='" . $_SESSION['company'] . "'";
                                    $rs_inv_cnt = mysql_query($qry_inv_cnt, $db) or die(mysql_error($db));
                                    $total_inv_cnt += mysql_num_rows($rs_inv_cnt);
                                ?>
                            <div class="col-md-3" hidden >
                              <div class="form-group">
                                  <label class="control-label"><!--/*Invoice No.*/--><span id="invoice_check"> <?php echo '<b>Last Invoice: ' . $inv . '</b>'; ?></span> </label>
                                  <input name="invoice" id="inv_no" class="form-control no-border-radius" placeholder="Invoice Number" type="text" onkeyup="checkInvoice(this.value)" value=" <?php echo "000" . $total_inv_cnt; ?>" required>
                                
                                <span style="height:1px;width:1px;opacity:0.1;position:absolute;" id="lastInvNo"><?php echo $inv; ?></span>
                              </div>
                            </div>
                            <div class="col-md-3" hidden >
                              <div class="form-group">
                                <label class="control-label">Order By</label>
                                <input name="inv_orderby" class="form-control no-border-radius" placeholder="joh@doe.com" type="text" value="<?php echo $order_by; ?>">
                              </div>
                            </div>  
                            <div class="col-md-2" hidden="" >
                              <div class="form-group">
                                  <input type="" name="before_dis_gst" value="<?php echo $before_dis_gst; ?>" />
                                <label class="control-label">Order No</label>
                                <input name="inv_orderno" id="inv_orderno" class="form-control no-border-radius" placeholder="Order No" type="text">
                              </div>
                            </div>
                          </div>
                          <div class="row">
                           
                            <div class="col-md-3" hidden >
                              <div class="form-group">
                                <label class="control-label">Invoice Date</label>
                                <input class="form-control no-border-radius" id="p_date" name="p_date" autocomplete="off" required type="text" value="<?php echo $invoice_date; ?>">
                              </div>
                            </div> 
                            <div class="col-md-3" hidden >
                              <div class="form-group">
                                <label class="control-label">Due Date</label>
                                <input class="form-control no-border-radius" id="e_date" name="e_date" autocomplete="off" type="text" value="<?php echo $due_date; ?>">
                              </div>
                            </div>
                            <div class="col-md-3" hidden >
                              <div class="form-group">
                                <label class="control-label">Invoice Type:</label>
                                  <input type="text" name="inv_type" id="inv_type" onchange="change_inv_type();" value="Service">
                              </div>
                            </div> 
                              <div class="col-md-3" hidden >
                              <div class="form-group">
                                <label class="control-label">GST Type:</label>
                               

                                  <input type="text" name="gst_type" value="<?php echo $gst; ?>" onchange="change_gst_status();">
                                  </div>
                                </div>
                            
                                 </div> 
                         
                         
                          <div class="row" hidden="" >
                            <div class="col-md-12 col-sm-12 col-xs-12">
                              <!--table starts-->
                              <div class="portlet box yellow" style="border-top:1px solid">
                                <div class="portlet-body" style="display: block;">
                                  <div class="table-scrollable mar-zero">
                                    <table id="addedRows" class="table order-list">
                                      <thead class="portlet-title">
                                        <tr>
                                          <th>S.No.</th>
                                          <th>Particulars</th>
                                          <th>Description</th> 
                                          <th id='hsn_ty66'>HSN</th>
                                          <th>Quantity</th>
                                          <th id='uom_ty66'>UOM</th>
                                          <th>Rate</th>
                                          <th>Dis. %</th>
                                          <th id='gst_type22'>GST %</th>
                                          <th id='gst_type221'>Net GST</th>
                                          <th>Total</th>
                                    <th></th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <tr class="jqte-test">
                                        <td>1</td>
                                       
                                        <td>
                                     
                                         <!--  <input type="text" name="inv_description1" data-id="inv_particulars1" value="<?php echo $description; ?>"> -->

                                        </td>
                                        <td>


                                            <!-- <input class="order_list no-border-radius" type="text" name="hsn_number1" id="hsn_number1" style="width:60px;"  placeholder="" value="<?php echo $sac; ?>" /> -->
                                        </td>
                                        
                                        <!-- <td>
                                          <input class="order_list no-border-radius" type="number" step=".001" onkeyup="amountManager(this.value, 1, 'quantity'),overAllGrand(),test_skill()"  id="inv_quantity1"  min="1" name="inv_quantity1" style="width:70px;" required placeholder="Quantity" value="1" />
                                        </td> -->
                                        <!-- <td>
                                          <input class="order_list no-border-radius" type="text"   id="uom_number1"  name="uom_number1" style="width:70px;"  placeholder="UOM"/>
                                        </td> -->
                                    <!--     <td>
                                          <input class="order_list no-border-radius" type="number" 
                                          onkeyup="amountManager(this.value, 1,'rate'),overAllGrand(),test_skill()"  id="inv_rate1"  min="0" step=".001"  name="inv_rate1" style="width:60px;" required placeholder="Rate"  />
                                        </td> -->
                                       <!--  <td>
                                          <input class="order_list no-border-radius" type="number" step=".001" onkeyup="amountManager(this.value, 1, 'discount'),overAllGrand(),test_skill()"  id="inv_discount1"  min="0" max="100" name="inv_discount1" style="width:45px;"  placeholder="Discount %"/>
                                        </td> -->
                                       <!--  <td>
                                          <input class="order_list no-border-radius" type="number" step=".001" onkeyup="amountManager(this.value, 1, 'tax'),overAllGrand(),test_skill()"  id="inv_tax1" name="inv_tax1" style="width:60px;"  placeholder="Tax %"  value="<?php echo $tax; ?>" />
                                        </td> -->
                                       <!--  <td>
                                          <input class="order_list no-border-radius" type="number" step=".001"  id="inv_nettax1" value="0" min="1" name="inv_nettax1" style="width:90px;" readonly />
                                        </td> -->
                                        <td>
                                          <input class="order_list no-border-radius" type="number" step=".001"  id="inv_total1"  value="0" min="1" name="inv_total1" style="width:90px;" readonly  />
                                        </td>
                                    <td>&nbsp;</td>
                                        </tr>
                                      </tbody>
                                      <tbody>
                                        <tr>
                                          <td  colspan="2">
                                            Total Amount in Words : 
                                          </td>
                                          <td colspan="3">
                                              
                                              <input type="text" style="width:100%;main-height:25px;height:100%; border:0px;font-size:12px;font-style:italic;" name="dddd"  id="dddd" readonly />
                                          </td>
                                          <td  colspan="2">                                           
                                              Total in INR :
                                          </td>
                                          <td colspan="3"> 
                                    <input type="text" style="main-height:25px;height:100%; font-weight:bold; border:0px;font-size:14px;"  name="grandTotalCal"  id="grandTotalCal" readonly />
                                          </td>
                                        </tr>
                                      </tbody>
                                    </table>
                                  </div>
                                </div>
                                </div>
                            </div>
                          </div>
                        </div>
                            <div class="row" >
                              <div class="col-md-6" hidden>
                              <div class="portlet box yellow">
                                <div class="portlet-title">
                                  <div class="caption">
                                    <i class="fa fa-gift"></i>
                                    <!--Invoice Note-->
                                    Enter Shipping Address(If Applicable)
                                  </div>
                                </div>
                                <div class="portlet-body form">
                                  <textarea style='display: none;' name="inv_note" rows="10" style="color:grey;">
                                    <?php print_r($row_company['inv_note']); ?>     
                                  </textarea>
                                  <textarea class="form-control" id="shipped_to" name="shipped_to" rows="10" style="color:grey;"></textarea>
                                </div>
                              </div>
                            </div>
                             
                           
                        



                 
                  
                    
                        <div class=" form">
                        <div class="form-body"> 
                        <div class="table-scrollable">
                            <table class="table table-hover">
                                <tr> 
                                    <th>C Id</th>
                                    <th>Service</th>                                    
                                    <th>No Of Shares</th>                                    
                                    <th>Name Of Script</th>                                   
                                    <th style="width:120px">Sub Company</th>                                   
                                    <!-- <th>Muds Fee</th>    -->                                 
<!--                                     <th>Invoice Amount</th>                                    
 -->                                    <th>Action</th>
                                </tr>
                                <?php
                                $qrytransv1="select * from agreement_variable where cust_id='".$_GET['id']."'  ";

                                $rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
                                                                $i=1;
                                $dist='';
                                $value = 1;
                                $o=0;
                                while($rowdist = mysql_fetch_assoc($rstransv1)){
                                
                                  // print_r($rowdist);
                                  // die;
                                  // $variable = array(1,2,3,4,5,6,7,8,9,10);
                                  //   foreach ($variable as $key => $value){
                                    $inv_particulars  = $rowdist['shares'];
                                    // $price  = 'value_of_shares'.$value;
                                    // $milestone_date  = 'milestone_date'.$value;
                                    // $folio  = 'folio'.$value;
                                    // $name_of_script  = 'name_of_script'.$value;
                                    // $f = $rowdist[$folio];
                                    // $n = $rowdist[$name_of_script];

                                    $description = 'Follio No : '.$rowdist['folio']. '      Company : '.$rowdist['shares'];

                                    $qryser11="select * from services WHERE service = '".$rowdist['service']."' ";
      $rsser11 = mysql_query($qryser11,$db) or die (mysql_error($db));

      // print_r($qryser11);


      // die;
     $get_sac11 = mysql_fetch_assoc($rsser11);
        $get_sac1 = $get_sac11['sac'];

        // $tax  = $get_sac11['gst'];
        $tax  = 18;


                                      $j = (($_REQUEST['p'] - 1) * 15) + $i;
                                      echo "<tr>";

                                          echo" <input type='hidden' name='inv_description$value' data-id='inv_particulars1' value='$description'>";
                                      echo" <input type='hidden' name='inv_particulars$value' data-id='inv_particulars' value='$inv_particulars'>";
										$agreement_variable_id = $rowdist['sno'];

                                        echo "<input type='hidden' name='hsn_number$value'   value='$get_sac1'>";
                                        echo "<input type='hidden' name='inv_tax$value' id='inv_tax$value'  value='$tax'>";
                                        echo "<input type='hidden' name='inv_nettax$value' id='inv_nettax$value'  value=''>";
                                        echo "<input type='hidden' name='inv_total1$value' id='inv_total1$value'  value=''>";
										
										echo "<input type='hidden' name='sub_company$value' id='sub_company$value'  value='".$rowdist['sub_company']."'>";
										
										echo "<input type='hidden' name='agreement_variable_id_$value' id='inv_total1$value'  value='$agreement_variable_id'>"; 

                                        echo "<input class='order_list no-border-radius' type='hidden' step='.001' onkeyup='amountManager(this.value, 1, 'quantity'),overAllGrand(),test_skill()'  id='inv_quantity$value'  min='1' name='inv_quantity$value' style='width:70px;' required placeholder='Quantity' value='1' />";


                                      echo "<td>".$i."</td>";
                                      echo "<td>".mb_substr($rowdist['shares'],0,20)."</td>";   


                                       
                                                                        
                                      echo "<td>".mb_substr($rowdist['no_of_shares'],0,20)."</td>";                                      
                                      echo "<td>".mb_substr($rowdist['name_of_script'],0,20)."</td>";                                      
                                      // echo "<td>".mb_substr($rowdist[$price],0,20)."</td>";   

                                      // echo "<td>"."<input type='number' onkeyup='cal($value)';  name='inv_rate$value'   id='inv_rate$value'    placeholder='Enter Price ' >"."</td>";  

										$company_name = '';

										if (
											isset($rowdist['sub_company']) &&
											$rowdist['sub_company'] != ''
										) {
											$sub_company_id = mysql_real_escape_string(
												$rowdist['sub_company'],
												$db
											);

											$company_id = mysql_real_escape_string(
												$_SESSION['company_id'],
												$db
											);

											$qry_company_invoice_master = "
												SELECT company_name
												FROM company_invoice_master
												WHERE id = '".$sub_company_id."'
												AND company_id = '".$company_id."'
												LIMIT 1
											";

											$rs_company_invoice_master = mysql_query(
												$qry_company_invoice_master,
												$db
											) or die(mysql_error($db));

											if (
												$company_invoice_master = mysql_fetch_assoc(
													$rs_company_invoice_master
												)
											) {
												$company_name = $company_invoice_master['company_name'];
											}
										}
									
									
									

											$sub_company_value = isset($rowdist['sub_company'])
												? $rowdist['sub_company']
												: '';

											$safe_sub_company = htmlspecialchars(
												$sub_company_value,
												ENT_QUOTES,
												'UTF-8'
											);

											$safe_value = htmlspecialchars(
												$value,
												ENT_QUOTES,
												'UTF-8'
											);


											echo "<td>";

											if ($company_name != '') {
												echo "<small style='color:#777;'>"
													. htmlspecialchars(
														$company_name,
														ENT_QUOTES,
														'UTF-8'
													)
													. "</small>";
											} else {
												echo "<small style='color:#999;'>No Sub Company</small>";
											}

											echo "</td>";


											echo "<td>";

											echo "<input
													type='checkbox'
													name='check".$safe_value."'
													id='check".$safe_value."'
													class='agreement-checkbox'
													data-sub-company='".$safe_sub_company."'
													value='".$safe_value."'
												>";

											echo "</td>";

											?>
                    
                                                      <?php
                                                      echo "</tr>"; 
                                                  $i++;
                                                  $value++;
                                                        
                                                  }
                                                
                                                ?>
                                            </table>
                                        </div>
                                        <div class="form-actions">
                          <div class="row">
                            <div class="col-12" style="text-align:right;">
                              <button type="submit" name="invoicepage" class="btn btn-primary blue no-border-radius">Generate  AMC Contracts</button>

                              <?php

                                $qrytrans = "select * from sales where customer =  '".$customer_id."' and b_id=0 and company = '".$_SESSION['company']."' order by p_date DESC";
                                            $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
                                                    $row_cus=mysql_fetch_array($rstrans);


 

                              $invoice_no = base64_encode($row_cus['invoice']);
                                                    $company = base64_encode($_SESSION['company']);

                                                    $print='erp_invoice1.php?nid='.$invoice_no.'&company='.$company;

                                                    if($invoice_no){
                                                               ?>


                                                            <!--   <a href="<?php echo $print; ?>" type="submit" name="invoicepage" class="btn btn-warning  no-border-radius">Latest Invoice</a>
                                                                -->
                                                              <?php

                                                              }else{

                                                                ?>
<!--                                  <a href="#"  type="submit" name="invoicepage" class="btn btn-warning  no-border-radius" >Show Invoice</a>
 -->
                                <?php



                              } ?>


                            </div>

                          </div>
                        </div>
                   

                                            <!-- Pagination code starts-->
                                                
                     </div>
                     </div>
                     </div>
                     </div>
                   

                    </form>
                </div>





          </div>

           <div class="col-md-6 " >
                    <div class="portlet box yellow no-border-radius">
                      <div class="portlet-title">
                        <div class="caption">
                        <i class="fa fa-gift"></i>
                       Proforma Invoice List
                      </div>
                    </div> 
                    <div class="portlet-body form" >
                        <div class=" form">
                        <div class="form-body"> 
                        <div class="table-scrollable">
                            <table class="table table-hover">
                                <tr> 
                                    <th>Contract Id </th>
                                    <th>Service Name</th>                                    
                                    <th>Start Date  </th>                                    
                                    <th>End Date    </th>                                    
                                    <th>Contract Value()    </th>                                    
                                    <th>status</th>
                                    <th>Action</th>
                                </tr>
                                <?php

                                   $qrydist1="select * from customer  where company_id='".$_SESSION['company_id']."' and sno = '".$_GET['id']."' ";

                                $rsdist1 = mysql_query($qrydist1) or die (mysql_error($db));

                                $data = mysql_fetch_assoc($rsdist1);


                                $qrydist1="select * from contract where  distributor = '".$data['name']."' ";
                                $rsdist = mysql_query($qrydist1) or die (mysql_error($db));
                                $dist='';
                                $i=1;
                                $o=0;
                                  // $rowdist = mysql_fetch_assoc($rsdist);
                                while ($rowtrans = mysql_fetch_array($rsdist)) {

                                      $j = (($_REQUEST['p'] - 1) * 15) + $i;
                                                                         echo"<tr><td>".$rowtrans['sno']."</td>";


                                                                        
  


    echo"<td>".$rowtrans['service']."</td>";
  


    echo"<td>".$rowtrans['c_date']."</td>";
  


    echo"<td>".$rowtrans['e_date']."</td>";
  


    echo"<td>".$rowtrans['receivable_amt']."</td>";
    echo"<td>".$rowtrans['status']."</td>";

    ?>
     <td class="text-center">
      <span onclick="displaySubMenu1('<?=$rowtrans['sno'];?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$rowtrans['sno'];?>">
        <li><a href='update_list_contract.php?id=<?=$rowtrans['sno'];?>' class=''> <i  class='fa fa-pencil'></i> Edit Contract</a></li>
       <!--  <li><a href='delete_list_contract.php?id=<?=$rowtrans['sno'];?>' class='' title='Delete'><i  class='fa fa-trash'></i> Delete Contract</a></li>
        <li><a data-toggle='modal' data-backdrop='static' data-keyboard='false' data-target='#viewmodal' href='view_customer.php?id=<?=$rowtrans['sno'];?>&p=1' title='View'><i class='fa fa-eye'></i> View Contract</a> -->

        </li>
        
        
      </ul>
    </td>


    <?php 
  
  
   
        echo "</td></tr>";
                                                    
                                                  $i++;
                                                        
                                                  }
                                                
                                                ?>
                                            </table>
                                        </div>
                                        <div class="form-actions">
                          <div class="row">
                            <div class="col-12" style="text-align:right;">
                             <!--  <button type="submit" name="invoicepage" class="btn btn-primary blue no-border-radius">Generate Proforma Invoice</button> -->

                              <?php

                                $qrytrans = "select * from sales where customer =  '".$customer_id."' and b_id=0 and company = '".$_SESSION['company']."' order by p_date DESC";
                                            $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
                                                    $row_cus=mysql_fetch_array($rstrans);


 

                              $invoice_no = base64_encode($row_cus['invoice']);
                                                    $company = base64_encode($_SESSION['company']);

                                                    $print='erp_invoice1.php?nid='.$invoice_no.'&company='.$company;

                                                    if($invoice_no){
                                                               ?>


                                                            <!--   <a href="<?php echo $print; ?>" type="submit" name="invoicepage" class="btn btn-warning  no-border-radius">Latest Invoice</a>
                                                                -->
                                                              <?php

                                                              }else{

                                                                ?>
                                 <!-- <a href="#"  type="submit" name="invoicepage" class="btn btn-warning  no-border-radius" >Show Invoice</a> -->

                                <?php



                              } ?>


                            </div>

                          </div>
                        </div>
                   

                                            <!-- Pagination code starts-->
                                                
                     </div>
                     </div>
                     </div>
                     </div>
                    </div>
            </div>


       
      </div>

<!-- --------------------- End : Your page Content ---------------------- -->
 <?php include_once ("footer.php"); ?>
    <?php
} //end of check login if condition

?>
<script type="text/javascript">

     function displaySubMenu1(ids){
    var x = document.getElementById("tbl_actn_btn_menu"+ids);
    if (x.style.display === "block") {
      $("#tbl_actn_btn_menu"+ids).slideUp("slow");
    } else {
      $(".tbl_actn_btn_menu").slideUp("slow");
      $("#tbl_actn_btn_menu"+ids).slideDown("slow");
    }
  }
//    -------------------------get HSN
function get_hsn(obj)
{
   var pat = $(obj).val();
   var pat2 = '#hsn_'+$(obj).data('id');
   var pat3 = '#uom_'+$(obj).data('id');
   // alert(pat3+''+pat2);
    $.post('get_hsn.php', {id:pat}, function(result){            
            $(pat2).val(result.hsn);
            $(pat3).val(result.uom);
//            alert(result); 
//             window.location=document.URL;
            
        });
}
function get_order(b)
{
    var pat2 = $(b).find(':selected').attr('data-idd'); //$(b).data('idd');
    var bb =$(b).val();
    $.get('customer_invoice_cnt.php', {customer_name:bb}, function(result){
        $('#inv_orderno').val(result);
    });
    $.get('customer_shipped_to.php', {customer_id:pat2}, function(result){
        $('#shipped_to').val(result);
    });
}  
    
  //-------------- CHANGE AMOUNT MONEY NUMBER INTO WORDS FUNCTION  -----------------------------------------
  var sampleValue =0;


$(document).ready(function () {

  // function test_skill() {
    var junkVal=document.getElementById('grandTotalCal').value;
    junkVal=Math.floor(junkVal);
    var obStr=new String(junkVal);
    numReversed=obStr.split("");
    actnumber=numReversed.reverse();

    if(Number(junkVal) >=0){
        //do nothing
    }
    else{
        alert('wrong Number cannot be converted');
        return false;
    }
    if(Number(junkVal)==0){
        document.getElementById('dddd').innerHTML=obStr+''+'Rupees Zero Only';
        return false;
    }
    if(actnumber.length>9){
        alert('Oops!!!! the Number is too big to covertes');
        return false;
    }

    var iWords=["Zero", " One", " Two", " Three", " Four", " Five", " Six", " Seven", " Eight", " Nine"];
    var ePlace=['Ten', ' Eleven', ' Twelve', ' Thirteen', ' Fourteen', ' Fifteen', ' Sixteen', ' Seventeen', ' Eighteen', ' Nineteen'];
    var tensPlace=['dummy', ' Ten', ' Twenty', ' Thirty', ' Forty', ' Fifty', ' Sixty', ' Seventy', ' Eighty', ' Ninety' ];

    var iWordsLength=numReversed.length;
    var totalWords="";
    var inWords=new Array();
    var finalWord="";
    j=0;
    for(i=0; i<iWordsLength; i++){
        switch(i)
        {
        case 0:
            if(actnumber[i]==0 || actnumber[i+1]==1 ) {
                inWords[j]='';
            }
            else {
                inWords[j]=iWords[actnumber[i]];
            }
            inWords[j]=inWords[j]+' Only';
            break;
        case 1:
            tens_complication();
            break;
        case 2:
            if(actnumber[i]==0) {
                inWords[j]='';
            }
            else if(actnumber[i-1]!=0 && actnumber[i-2]!=0) {
                inWords[j]=iWords[actnumber[i]]+' Hundred and';
            }
            else {
                inWords[j]=iWords[actnumber[i]]+' Hundred';
            }
            break;
        case 3:
            if(actnumber[i]==0 || actnumber[i+1]==1) {
                inWords[j]='';
            }
            else {
                inWords[j]=iWords[actnumber[i]];
            }
            if(actnumber[i+1] != 0 || actnumber[i] > 0){
                inWords[j]=inWords[j]+" Thousand";
            }
            break;
        case 4:
            tens_complication();
            break;
        case 5:
            if(actnumber[i]==0 || actnumber[i+1]==1) {
                inWords[j]='';
            }
            else {
                inWords[j]=iWords[actnumber[i]];
            }
            if(actnumber[i+1] != 0 || actnumber[i] > 0){
                inWords[j]=inWords[j]+" Lakh";
            }
            break;
        case 6:
            tens_complication();
            break;
        case 7:
            if(actnumber[i]==0 || actnumber[i+1]==1 ){
                inWords[j]='';
            }
            else {
                inWords[j]=iWords[actnumber[i]];
            }
            inWords[j]=inWords[j]+" Crore";
            break;
        case 8:
            tens_complication();
            break;
        default:
            break;
        }
        j++;
    }


});


    function tens_complication() {
        if(actnumber[i]==0) {
            inWords[j]='';
        }
        else if(actnumber[i]==1) {
            inWords[j]=ePlace[actnumber[i-1]];
        }
        else {
            inWords[j]=tensPlace[actnumber[i]];
        }
    
    inWords.reverse();
    for(i=0; i<inWords.length; i++) {
        finalWord+=inWords[i];
    }
    document.getElementById('dddd').value=finalWord;

}


$(document).ready(function () {
   
    var rowfinalCounter = 0;
      var rowfinalCounter = $('#addedRows tr').length-2; //--Calculatin exact rows after being added
      var start = 1;
      var allTotal = 0;
      for(start ; start <= rowfinalCounter; start++)
    { 
       allTotal += parseFloat($("#inv_total" + start).val());//parseFloat($("#inv_total" + start).val());
    }
    $("#grandTotalCal").val(allTotal.toFixed(2));

   
   });
 
 //BEGIN fuction for making checkbox requird
 $(function(){

    var requiredCheckboxes = $(':checkbox[required]');

    requiredCheckboxes.change(function(){

        if(requiredCheckboxes.is(':checked')) {
            requiredCheckboxes.removeAttr('required');
        }

        else {
            requiredCheckboxes.attr('required', 'required');
        }
    });

});
//END fuction for making checkbox requird
  </script>
<script>
$(document).on('change', '.agreement-checkbox', function () {

    var selectedSubCompany = $(this).attr('data-sub-company');

    /*
     * When a checkbox is selected, allow only checkboxes
     * belonging to the same sub-company.
     */
    if ($(this).is(':checked')) {

        $('.agreement-checkbox').each(function () {

            var checkboxSubCompany =
                $(this).attr('data-sub-company');

            if (checkboxSubCompany != selectedSubCompany) {
                $(this)
                    .prop('checked', false)
                    .prop('disabled', true);
            } else {
                $(this).prop('disabled', false);
            }
        });

    } else {

        /*
         * Check whether another checkbox is still selected.
         */
        var checkedCheckbox =
            $('.agreement-checkbox:checked').first();

        if (checkedCheckbox.length > 0) {

            var activeSubCompany =
                checkedCheckbox.attr('data-sub-company');

            $('.agreement-checkbox').each(function () {

                var checkboxSubCompany =
                    $(this).attr('data-sub-company');

                $(this).prop(
                    'disabled',
                    checkboxSubCompany != activeSubCompany
                );
            });

        } else {

            /*
             * Nothing is selected, so enable every checkbox.
             */
            $('.agreement-checkbox').prop('disabled', false);
        }
    }
});
</script>