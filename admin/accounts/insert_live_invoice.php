<?php
include_once('chklogin.php');
if ($val == 1) {
 if (isset($_POST['invoicepage']))
         {




    $sourcePiSql = 'NULL';
    if (array_key_exists('source_pi_id', $_POST)) {
        $sourcePiId = filter_var($_POST['source_pi_id'], FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
        if (!$sourcePiId) {
            exit('Invalid source proforma invoice.');
        }
        $piCompany = mysql_real_escape_string($_SESSION['company'], $db);
        $piCustomer = mysql_real_escape_string($_POST['userid'], $db);
        $customerCondition = "pi.invoice_to = '$piCustomer'";
        if (isset($_POST['child_userid']) && $_POST['child_userid'] !== '') {
            $ticketCustomer = mysql_real_escape_string($_POST['child_userid'], $db);
            $customerCondition = "pi.invoice_to = '$ticketCustomer' AND EXISTS (
                SELECT 1 FROM customer AS child
                JOIN customer AS parent ON parent.sno = child.billing_customer_sno
                    AND parent.company = child.company
                WHERE child.company = pi.company AND child.name = pi.invoice_to
                    AND parent.name = '$piCustomer'
            )";
        }
        $piResult = mysql_query("SELECT pi.sno FROM proforma_invoice AS pi
            WHERE pi.sno = $sourcePiId AND pi.company = '$piCompany'
              AND $customerCondition LIMIT 1", $db) or die(mysql_error($db));
        if (!mysql_num_rows($piResult)) {
            exit('Source proforma invoice does not match the selected company and customer.');
        }
        $sourcePiSql = (string)$sourcePiId;
    }

    $p_date = date('Y-m-d',strtotime($_POST['p_date']));
    
    if(isset($_POST['e_date']))
    {
    $e_date = date('Y-m-d',strtotime($_POST['e_date']));
    }
    else
    {
    $e_date = '';
    }    
$nid=trim($_POST['invoice']);


$child_customer = (!empty($_POST['child_userid'])) ? $_POST['child_userid'] : NULL;


$queryck="select * from invoice where company= '".$_SESSION['company']."' and invoice_no='".$nid."' and invoice_to<>'CASH'";
$rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
$num=  mysql_num_rows($rstrans); 
  if ($num==0){ 
           
            $session_id=session_id();
            $qry_maxid="select max(sno) as maxid from sales";
            $rs_maxid=mysql_query($qry_maxid, $db) or die(mysql_error($db));
            $row_maxid=mysql_fetch_array($rs_maxid);
            $maxid=$row_maxid['maxid'];
  
            
            
$rowNo = 1;
$grandTax = 0;
$grandDiscount = 0;
//$_POST[] = $_POST['$_POST[0]'] ;//--------------------
while(isset($_POST["inv_particulars"."$rowNo"]))
{
  $rowNo++;
}
$rno = $rowNo -1; //--- Updating row No

$inv_cGrossTotal = $inv_cVatstax = $inv_cCredit = $inv_cTotal = 0;
$inv_cnvDiscount = "";
$before_dis_gst =$_REQUEST['before_dis_gst'];
$rowdata = "";
$i = 1;       //-- intializing 
while($i <= $rno) //-- Condition
{                       //---S.No.  Particulars Tax Unit Price Quantity  Net Value Tax Amnt Amount(INR)
  $inv_particulars = "inv_particulars"."$i" ;
  $inv_hsn = "hsn_number"."$i" ;
  $inv_uom = "uom_number"."$i" ;
  $inv_tax = "inv_tax"."$i" ;
  $inv_rate = "inv_rate"."$i" ;
  $inv_quantity = "inv_quantity"."$i" ;
  $inv_netvalue = $_POST[$inv_rate] * $_POST[$inv_quantity]; //- Net Value 
  $inv_nettax = "inv_nettax"."$i" ;
  $inv_for = "inv_for"."$i" ;
  $inv_discount = "inv_discount"."$i" ;
//        $inv_dis_amt = $_POST[$inv_discount]*$inv_netvalue/100;
  $inv_total = "inv_total"."$i";
  $inv_description = "inv_description"."$i" ;
  $invamount = $inv_netvalue + $_POST[$inv_nettax] ;  // - Amount value
  
//        ----------------
        if($before_dis_gst == 'Yes'){
        $inv_dis_amt = $_POST[$inv_discount]*$inv_netvalue/100;
    }else{
        $inv_dis_amt = ($inv_netvalue + $_POST[$inv_nettax])*$_POST[$inv_discount]/100;
    }
    $inv_cnvDiscount += $inv_dis_amt ;
//        ----------------
         /*************************************
         * BEGIN insert data into sales_pre & sales_pre_tmp
         *************************************/
      $qry_category="select category from services where service='".$_POST[$inv_particulars]."' and company='".$_SESSION['company']."'";
      $rs_category = mysql_query($qry_category) or die (mysql_error($db));
      $row_category = mysql_fetch_array($rs_category);
       $category= $row_category['category'];
       
       $qry_category="select category from products where product='".$_POST[$inv_particulars]."' and company='".$_SESSION['company']."'";
      $rs_category = mysql_query($qry_category) or die (mysql_error($db));
      $row_category = mysql_fetch_array($rs_category);
       $category= $row_category['category'];
       $gst_type= $_POST['gst_type'];
        if($gst_type == 'IGST')
        {
              $qry_sales_pre="insert into sales_pre(ticket_id,customer,hsn,uom,s_type,service,category,description,rate,unit,amt,igst,igst_amt,dis_prsnt,dis_amt,maxid,session_id,company_id,child_customer,inv_for,milestone_stage)values('".$_POST['ticket_id'.$i]."','".$_POST['userid']."','".$_POST[$inv_hsn]."','".$_POST[$inv_uom]."','".$_POST['inv_type']."','".$_POST[$inv_particulars]."','".$category."','".mysql_real_escape_string($_POST[$inv_description])."','".$_POST[$inv_rate]."','".$_POST[$inv_quantity]."','".$inv_netvalue."','".$_POST[$inv_tax]."','".$_POST[$inv_nettax]."','".$_POST[$inv_discount]."','".$inv_dis_amt."','".$maxid."','".$session_id."','".$_SESSION['company_id']."','$child_customer','".$_POST[$inv_for]."','".$_POST['milestone_stage'.$i]."')";
            $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
                        
              $qry_sales_pre_tmp="insert into sales_pre_tmp(customer,hsn,uom,s_type,service,category,description,rate,unit,amt,igst,igst_amt,dis_prsnt,dis_amt,maxid,session_id,company_id,child_customer)values('".$_POST['userid']."','".$_POST[$inv_hsn]."','".$_POST[$inv_uom]."','".$_POST['inv_type']."','".$_POST[$inv_particulars]."','".$category."','".mysql_real_escape_string($_POST[$inv_description])."','".$_POST[$inv_rate]."','".$_POST[$inv_quantity]."','".$inv_netvalue."','".$_POST[$inv_tax]."','".$_POST[$inv_nettax]."','".$_POST[$inv_discount]."','".$inv_dis_amt."','".$maxid."','".$session_id."','".$_SESSION['company_id']."','$child_customer')";
            $rs_sales_pre_tmp=mysql_query($qry_sales_pre_tmp, $db) or die (mysql_error($db));
    
        }
        elseif($gst_type == 'UTGST')
        {
            $qry_sales_pre="insert into sales_pre(ticket_id,customer,hsn,uom,s_type,service,category,description,rate,unit,amt,utgst,utgst_amt,dis_prsnt,dis_amt,maxid,session_id,company_id,child_customer,inv_for,milestone_stage)values('".$_POST['ticket_id'.$i]."','".$_POST['userid']."','".$_POST[$inv_hsn]."','".$_POST[$inv_uom]."','".$_POST['inv_type']."','".$_POST[$inv_particulars]."','".$category."','".mysql_real_escape_string($_POST[$inv_description])."','".$_POST[$inv_rate]."','".$_POST[$inv_quantity]."','".$inv_netvalue."','".$_POST[$inv_tax]."','".$_POST[$inv_nettax]."','".$_POST[$inv_discount]."','".$inv_dis_amt."','".$maxid."','".$session_id."','".$_SESSION['company_id']."','$child_customer','".$_POST[$inv_for]."','".$_POST['milestone_stage'.$i]."')";
            $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
                        
            $qry_sales_pre_tmp="insert into sales_pre_tmp(customer,hsn,uom,s_type,service,category,description,rate,unit,amt,utgst,utgst_amt,dis_prsnt,dis_amt,maxid,session_id,company_id,child_customer)values('".$_POST['userid']."','".$_POST[$inv_hsn]."','".$_POST[$inv_uom]."','".$_POST['inv_type']."','".$_POST[$inv_particulars]."','".$category."','".mysql_real_escape_string($_POST[$inv_description])."','".$_POST[$inv_rate]."','".$_POST[$inv_quantity]."','".$inv_netvalue."','".$_POST[$inv_tax]."','".$_POST[$inv_nettax]."','".$_POST[$inv_discount]."','".$inv_dis_amt."','".$maxid."','".$session_id."','".$_SESSION['company_id']."','$child_customer')";
            $rs_sales_pre_tmp=mysql_query($qry_sales_pre_tmp, $db) or die (mysql_error($db));
         }
        else{
            $sgst =  $cgst = $_POST[$inv_tax]/2; 
            $sgst_amt =  $cgst_amt = $_POST[$inv_nettax]/2;  
           $qry_sales_pre="insert into sales_pre"
                    . "(ticket_id,customer,hsn,uom,s_type,service,category,description,rate,unit,amt,cgst,cgst_amt,sgst,sgst_amt,dis_prsnt,dis_amt,maxid,session_id,company_id,child_customer,inv_for,milestone_stage)"
                    . "values('".$_POST['ticket_id'.$i]."','".$_POST['userid']."','".$_POST[$inv_hsn]."','".$_POST[$inv_uom]."','".$_POST['inv_type']."','".$_POST[$inv_particulars]."','".$category."','".mysql_real_escape_string($_POST[$inv_description])."','".$_POST[$inv_rate]."','".$_POST[$inv_quantity]."','".$inv_netvalue."',"
                    . "'".$cgst."','".$cgst_amt."',"
                    . "'".$sgst."','".$sgst_amt."',"
                    . "'".$_POST[$inv_discount]."','".$inv_dis_amt."','".$maxid."','".$session_id."','".$_SESSION['company_id']."','$child_customer','".$_POST[$inv_for]."','".$_POST['milestone_stage'.$i]."')";
            $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
                        
              $qry_sales_pre_tmp="insert into sales_pre_tmp(customer,hsn,uom,s_type,service,category,description,rate,unit,amt,cgst,cgst_amt,sgst,sgst_amt,dis_prsnt,dis_amt,maxid,session_id,company_id,child_customer)"
                    . "values('".$_POST['userid']."','".$_POST[$inv_hsn]."','".$_POST[$inv_uom]."','".$_POST['inv_type']."','".$_POST[$inv_particulars]."','".$category."','".mysql_real_escape_string($_POST[$inv_description])."','".$_POST[$inv_rate]."','".$_POST[$inv_quantity]."','".$inv_netvalue."',"
                    . "'".$cgst."','".$cgst_amt."',"
                    . "'".$sgst."','".$sgst_amt."',"
                    . "'".$_POST[$inv_discount]."','".$inv_dis_amt."','".$maxid."','".$session_id."','".$_SESSION['company_id']."','$child_customer')";
            $rs_sales_pre_tmp=mysql_query($qry_sales_pre_tmp, $db) or die (mysql_error($db));
    
        }
           
        /*************************************
        * END insert data into sales_pre & sales_pre_tmp
        *************************************/     
        
  
  $inv_cGrossTotal += $inv_netvalue;
  $inv_cVatstax    +=  $_POST[$inv_nettax];
//  $inv_cnvDiscount += ($inv_netvalue * $_POST[$inv_discount])/100 ;
  $inv_cTotal     = $inv_cGrossTotal + $inv_cVatstax - $inv_cnvDiscount + $inv_cCredit;
        $amt = $inv_cGrossTotal + $inv_cVatstax - $inv_cnvDiscount;
  $i++;
  

}
            
        //check no of rows for this transaction in sales_pre table
  $qry_num="select count(*) as num_row,s_type from sales_pre where session_id='".$session_id."' and maxid='".$maxid."' and customer='".$_POST['userid']."'";
  $rs_num=mysql_query($qry_num,$db) or die(mysql_error($db));
  $row_num=mysql_fetch_array($rs_num);
  $num_row=$row_num['num_row'];    
    $s_type =   $row_num['s_type'];      
  if($num_row==1)
   {
  $qry_details="select * from sales_pre where session_id='".$session_id."' and maxid='".$maxid."' and customer='".$_POST['userid']."'";
  $rs_details=mysql_query($qry_details,$db) or die(mysql_error($db));
  $row_details=mysql_fetch_array($rs_details); 
       
  $s_type=$row_details['s_type'];
  $service=$row_details['service'];
  $rate=$row_details['rate'];
  $unit=$row_details['unit'];
        $tax_prsnt=$row_details['tax_prsnt'];
        $samt=$row_details['tax_amt'];
  $description=$row_details['description'];
  $category=$row_details['category'];
        $inv_dis_pr=$_POST['$inv_discount'];
  }
  elseif($num_row>1)
  { 
  $service='Multiple';
  $rate='Multiple';
  $unit='Multiple';
        $tax_prsnt='Multiple';
        $tax_amt='Multiple';
  $description='Multiple';
  $category='Multiple';
        $inv_dis_pr='Multiple';
  }
         
        
        if($num_row!=0)
{
   
    // inserting data into sales table
    $query1="insert into sales (customer,s_type,gst_type,service,invoice,p_date,due_date,rate,unit,amt,percent,samt,total,od,status,remark,description,inv_dis_pr,inv_dis,company,category,maxid,session_id,child_customer) "
            . "values ('".mysql_real_escape_string($_POST['userid'])."','".$s_type."','".$gst_type."','".$service."','".trim($_POST['invoice'])."','".$p_date."','".$e_date."' ,'".$rate."','".$unit."','".$inv_cGrossTotal."' ,'".$tax_prsnt."','".$inv_cVatstax."','".$amt."','".$amt."',
    'Pending' ,'".mysql_real_escape_string($_POST['remark'])."','".mysql_real_escape_string($description)."','".$inv_dis_pr."','".$inv_cnvDiscount."','".$_SESSION['company']."','".$category."','".$maxid."','".$session_id."','$child_customer')";
    $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
    
    $qrytrans3p="select max(sno) as sid from sales where company='".$_SESSION['company']."'";
    $result3p=  mysql_query($qrytrans3p); 
    while($row3p = mysql_fetch_array($result3p))
    {
    $sid = $row3p['sid'];
    }
                
                $acc_type_pro='Income';
                if($_POST['inv_type']=='Product')
                {
                $acc_name_pro='Sales';
                }
                elseif($_POST['inv_type']=='Service')
                {
                $acc_name_pro='Services';
                }
                
                $acc_type_dis='Expenses';
                $acc_name_dis='Discounts';
                if($gst_type == 'IGST')
                {
                    $acc_type_tax='Current Liabilities';
                    $acc_name_tax='IGST Payable'; 
                    $myqry = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('".$sid."','".$inv_cGrossTotal."','".$p_date."','".$acc_type_pro."','".$acc_name_pro."','".$_SESSION['company']."')";
                    $result = mysql_query($myqry);
                    $myqry1 = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('".$sid."','".$inv_cnvDiscount."','".$p_date."','".$acc_type_dis."','".$acc_name_dis."','".$_SESSION['company']."')";
                    $result1 = mysql_query($myqry1);
                    $myqry2 = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('".$sid."','".$inv_cVatstax."','".$p_date."','".$acc_type_tax."','".$acc_name_tax."','".$_SESSION['company']."')";
                    $result2 = mysql_query($myqry2);
                }
                elseif($gst_type == 'UTGST'){
                    $acc_type_tax='Current Liabilities';
                    $acc_name_tax='UTGST Payable';  
                    $myqry = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('".$sid."','".$inv_cGrossTotal."','".$p_date."','".$acc_type_pro."','".$acc_name_pro."','".$_SESSION['company']."')";
                    $result = mysql_query($myqry);
                    $myqry1 = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('".$sid."','".$inv_cnvDiscount."','".$p_date."','".$acc_type_dis."','".$acc_name_dis."','".$_SESSION['company']."')";
                    $result1 = mysql_query($myqry1);
                    $myqry2 = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('".$sid."','".$inv_cVatstax."','".$p_date."','".$acc_type_tax."','".$acc_name_tax."','".$_SESSION['company']."')";
                    $result2 = mysql_query($myqry2);
                }
                else{
                    $acc_type_tax='Current Liabilities';
                    $acc_name_tax1='SGST Payable';   
                    $acc_name_tax='CGST Payable';   
                    $inv_cGrossTota = $inv_cGrossTotal/2;
                    $inv_cnvDiscoun = $inv_cnvDiscount/2;
                    $inv_cVatsta = $inv_cVatstax/2;
                    
                    $myqry = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('".$sid."','".$inv_cGrossTota."','".$p_date."','".$acc_type_pro."','".$acc_name_pro."','".$_SESSION['company']."')";
                    $result = mysql_query($myqry);
                    $myqry1 = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('".$sid."','".$inv_cnvDiscoun."','".$p_date."','".$acc_type_dis."','".$acc_name_dis."','".$_SESSION['company']."')";
                    $result1 = mysql_query($myqry1);
                    $myqry2 = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('".$sid."','".$inv_cVatsta."','".$p_date."','".$acc_type_tax."','".$acc_name_tax."','".$_SESSION['company']."')";
                    $result2 = mysql_query($myqry2);
                    $myqry = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('".$sid."','".$inv_cGrossTota."','".$p_date."','".$acc_type_pro."','".$acc_name_pro."','".$_SESSION['company']."')";
                    $result = mysql_query($myqry);
                    $myqry1 = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('".$sid."','".$inv_cnvDiscoun."','".$p_date."','".$acc_type_dis."','".$acc_name_dis."','".$_SESSION['company']."')";
                    $result1 = mysql_query($myqry1);
                    $myqry2 = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('".$sid."','".$inv_cVatsta."','".$p_date."','".$acc_type_tax."','".$acc_name_tax1."','".$_SESSION['company']."')";
                    $result2 = mysql_query($myqry2); 
                }  
    //inventory calculation if Product
    
    $qry_details="select * from sales_pre where session_id='".$session_id."' and maxid='".$maxid."' and customer='".$_POST['userid']."'";
    $rs_details=mysql_query($qry_details,$db) or die(mysql_error($db));
    while($row_details=mysql_fetch_array($rs_details))
    {
//        echo $_POST['inv_type'];
     if ($_POST['inv_type']=='Product')
         {
         $porduct_id='';
      $qryinv="select * from products where product='".mysql_real_escape_string($row_details['service'])."' and category='".mysql_real_escape_string($row_details['category'])."' and company='".$_SESSION['company']."'";
      $rsinv = mysql_query($qryinv) or die (mysql_error($db));
      while($rowinv = mysql_fetch_assoc($rsinv))
      {
        $porduct_id= $rowinv['sno'];
        $quantity = $rowinv['quantity'] - $row_details['unit'];
        $asset = $rowinv['price'] * $quantity;
        $query="update products set quantity='".$quantity."', asset='".$asset."' where product='".$rowinv['product']."' and category='".mysql_real_escape_string($row_details['category'])."' and company='".$_SESSION['company']."'";
        $rstrans = mysql_query($query, $db) or die (mysql_error($db));      
      } 
//    $query3="INSERT INTO `stock_trans` (`sno`, `product_id`, `product_name`, `product_cr`, `product_dr`, `company`, `company_id`, `add_date`) VALUES (NULL, '".$porduct_id."', '".$row_details['service']."', '', '".$row_details['unit']."', '".$_SESSION['company']."','".$_SESSION['company_id']."', CURRENT_TIMESTAMP);";
//    $rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
               $query_3="INSERT INTO `stock_trans` (`sno`,`remarks`, `price`, `cate_name`, `product_id`, `product_name`, `product_cr`, `product_dr`, `company`, `company_id`, `add_date`)"
            . " VALUES (NULL,'Sales Invoice','".$row_details['rate']."','".$row_details['category']."', '".$porduct_id."', '".$row_details['service']."', '', '".$row_details['unit']."', '".$_SESSION['company']."','".$_SESSION['company_id']."', CURRENT_TIMESTAMP);";
    $rstrans3 = mysql_query($query_3, $db) or die (mysql_error($db));
//          ===========================Remove  Code========================                     
//      $qryinv_trns="select * from products_trans where product='".mysql_real_escape_string($row_details['service'])."' and category='".mysql_real_escape_string($row_details['category'])."' and company='".$_SESSION['company']."'";
      $qryinv_trns="select * from products_trans where product='".mysql_real_escape_string($row_details['service'])."' and category='".mysql_real_escape_string($row_details['category'])."' and balance>0 and company='".$_SESSION['company']."'";
      $rsinv_trns = mysql_query($qryinv_trns) or die (mysql_error($db));
      $unit = $row_details['unit'];
    $num_rows = mysql_num_rows($rsinv_trns);
      if($num_rows>0)
      {
      while($rowinv_trns = mysql_fetch_assoc($rsinv_trns))
      {
        if($unit>$rowinv_trns['balance'])
        {
        $unit = $unit-$rowinv_trns['balance'];
        $query="update products_trans set balance=0 where sno='".$rowinv_trns['sno']."'";
//        $query="update products_trans set balance=$unit where sno='".$rowinv_trns['sno']."'";
        $rstrans = mysql_query($query, $db) or die (mysql_error($db));
        }
        elseif($unit<=$rowinv_trns['balance'])
        {
        $balance = $rowinv_trns['balance'] - $unit;
        $query="update products_trans set balance='".$balance."' where sno='".$rowinv_trns['sno']."'";
        $rstrans = mysql_query($query, $db) or die (mysql_error($db));
        $unit = 0;
        }
      } 
      }
      else{
        $qryinv_trns="select * from products_trans where product='".mysql_real_escape_string($row_details['service'])."' and category='".mysql_real_escape_string($row_details['category'])."' and company='".$_SESSION['company']."'";
        $rsinv_trns = mysql_query($qryinv_trns) or die (mysql_error($db));
        while($rowinv_trns = mysql_fetch_assoc($rsinv_trns))
      {
            $unit = "-".$unit;
            $unit = $rowinv_trns['balance']+$unit;
            
        $query="update products_trans set balance=$unit where sno='".$rowinv_trns['sno']."'";
        $rstrans = mysql_query($query, $db) or die (mysql_error($db));
      }
      }
     
     }
    }
         

               /******************************
                *BEGIN Invoice table insert
                ******************************/ 
                $qrytra1="select email,address from customer where name='".$_POST['userid']."' and company='".$_SESSION['company']."'";
      $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
      $rst1 = mysql_fetch_array($rstr1);
                $mode = implode(" / ", $_POST['check_list1']);

  $query3 = "insert into invoice (invoice_no,invoice_type,invoice_to,inv_note,s_date,due_date,purchase_no,order_by,company,vehicle_no,child_invoice_to, sub_company, source_pi_id) values ('".$nid."','".$_POST['inv_type']."','".$_POST['userid']."','".mysql_real_escape_string($_POST['inv_note'])."','".$p_date."','".$e_date."','".$_POST['inv_orderno']."','".trim($_POST['inv_orderby'])."','".$_SESSION['company']."','".$_POST['vehicle_no']."','$child_customer','".$_POST['sub_company']."', $sourcePiSql)"; 
    $rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$query4 = "update invoice set shipped_to='".$_POST['shipped_to']."', amt='".$inv_cGrossTotal."',samt='".$inv_cVatstax."',credit=0,inv_note='".mysql_real_escape_string($_POST['inv_note'])."',total='".$_POST['grandTotalCal']."',inwords='".$_POST['dddd']."',mode='".$mode."',e_note='".mysql_real_escape_string($_POST['e_note'])."',e_cc='".$_POST['e_cc']."' where `invoice_no`='".$nid."' and invoice_to<>'CASH' and company='".$_SESSION['company']."'";
    $rstrans4 = mysql_query($query4, $db) or die (mysql_error($db));
                
                /******************************
                *END Invoice table insert
                ******************************/ 
}
        
        visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Invoice Page/Invoice Added ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);   
             print'<script>alert ("Invoice Generated successfully");window.location="sales.php?p=1";</script>';
         }
         else{
             visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Invoice Page/Invoice already Added ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);   
  print'<script>alert ("This Invoice No already exists");history.back();</script>';  
}
         }
         else{
             echo "error";
//             visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Invoice Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     
   }
}