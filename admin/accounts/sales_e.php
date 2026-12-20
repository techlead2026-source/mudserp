<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	/* if(isset($_POST)){
	var_dump($_POST);
	die;
	} */
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Edit Invoice', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
$qrycat="select * from pr_category where company='".$_SESSION['company']."' order by name";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
	  while($rowcat = mysql_fetch_assoc($rscat))
      {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
	  }
	 
	 
	 $qrysale="select * from sales where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
      $rssale = mysql_query($qrysale) or die (mysql_error($db));
       $rowsale = mysql_fetch_array($rssale);
	 
	 $gst_type=$rowsale['gst_type'];
		$qryacc_n="select * from account_name order by name";
      $rsacc_n = mysql_query($qryacc_n) or die (mysql_error($db));
      $acc_n='';
	  while($rowacc_n = mysql_fetch_assoc($rsacc_n))
      {
          $acc_n.='<option value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
	  }
	 
	  $qryacc_t="select * from account_type order by name";
      $rsacc_t = mysql_query($qryacc_t) or die (mysql_error($db));
      $acc_t='';
	  while($rowacc_t = mysql_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option title="'.$rowacc_t['tooltip'].'" value="'.$rowacc_t['sno'].'">'.$rowacc_t['name'].'</option>';
	  }
	  
	 
	 $qrypro="select * from products where company='".$_SESSION['company']."' order by product";
      $rspro = mysql_query($qrypro) or die (mysql_error($db));
      $pro='';
	  while($rst = mysql_fetch_assoc($rspro))
      {
          $pro.='<option value="'.$rst['product'].'">'.$rst['product'].'</option>';
	  }
	 
	 
	 $qrytra="select * from services where company='".$_SESSION['company']."' order by service";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $ser='';
	  while($rst = mysql_fetch_assoc($rstr))
      {
          $ser.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
	  }
	  
	  $qrytra="select * from customer where company='".$_SESSION['company']."' order by name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $cus='';
	  $id='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
      }
	  
	  $qrytra="select * from bank where company='".$_SESSION['company']."' order by name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
	  
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';		  
      }
	
      
        //****** Popup box submission code start
	$session_id=$rowsale['session_id'];
	$maxid=$rowsale['maxid'];
	
	 if (isset($_POST['submit_pre']))
         {
             $before_dis_gst =$_REQUEST['before_dis_gst'];
	$amt=$_POST['unit']*$_POST['rate'];
//        $tax_amt=$_POST['unit']*$_POST['rate']*$_POST['tax_prsnt']/100;
//        $dis_amt=$_POST['unit']*$_POST['rate']*$_POST['dis_prsnt']/100;
        if($before_dis_gst == 'Yes'){
             $dis_amt = $amt*$_POST['dis_prsnt']/100;  //-- Net discount
            $tax_amt = ($amt - $dis_amt) * $_POST['tax_prsnt']/100;  //-- Net Tax  
//            $invamount = ($amt -$dis_amt + $tax_amt); 
        }else{
            $tax_amt = $amt * $_POST['tax_prsnt']/100;  //-- Net Tax  
            $dis_amt = ($amt + $tax_amt)*$_POST['dis_prsnt']/100;  //-- Net discount
//            $invamount = ($amt + $tax_amt) - $dis_amt; 
        }
//        ----------------------------------------New Code--------------------------------
        if($gst_type == 'IGST')
        {
            $qry_sales_pre="insert into sales_pre(customer,hsn,uom,s_type,"
                    . "service,category,description,"
                    . "rate,unit,amt,"
                    . "igst,igst_amt,dis_prsnt,dis_amt,maxid,"
                    . "session_id,company_id)"
                    . "values('".$rowsale['customer']."','".$_POST['inv_hsn']."','".$_POST['uom_number']."','".$_POST['s_type']."',"
                    . "'".$_POST['product']."','".$_POST['category']."','".$_POST['description']."',"
                    . "'".$_POST['rate']."','".$_POST['unit']."','".$amt."',"
                    . "'".$_POST['tax_prsnt']."','".$tax_amt."','".$_POST['dis_prsnt']."','".$dis_amt."','".$maxid."',"
                    . "'".$session_id."','".$_SESSION['company_id']."')";
            $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
            
             $qry_maxid="select max(sno) as salid from sales_pre";
            $rs_maxid=mysql_query($qry_maxid, $db) or die(mysql_error($db));
            $row_maxid=mysql_fetch_array($rs_maxid);
            $last_sales_id=$row_maxid['salid'];
            
            $qry_sales_pre_tmp="insert into sales_pre_tmp(customer,hsn,uom,s_type,"
                    . "service,category,description,"
                    . "rate,unit,amt,"
                    . "igst,igst_amt,dis_prsnt,dis_amt,maxid,"
                    . "session_id,company_id,sales_id)"
                    . "values('".$rowsale['customer']."','".$_POST['inv_hsn']."','".$_POST['uom_number']."','".$_POST['s_type']."',"
                    . "'".$_POST['product']."','".$_POST['category']."','".$_POST['description']."',"
                    . "'".$_POST['rate']."','".$_POST['unit']."','".$amt."',"
                    . "'".$_POST['tax_prsnt']."','".$tax_amt."','".$_POST['dis_prsnt']."','".$dis_amt."','".$maxid."',"
                    . "'".$session_id."','".$_SESSION['company_id']."','".$last_sales_id."')";
            $rs_sales_pre_tmp=mysql_query($qry_sales_pre_tmp, $db) or die (mysql_error($db));
    
        }
        elseif($gst_type == 'UTGST')
        {
            $qry_sales_pre="insert into sales_pre(customer,hsn,uom,s_type,"
                    . "service,category,description,"
                    . "rate,unit,amt,"
                    . "utgst,utgst_amt,dis_prsnt,dis_amt,maxid,"
                    . "session_id,company_id,sales_id)"
                    . "values('".$rowsale['customer']."','".$_POST['inv_hsn']."','".$_POST['uom_number']."','".$_POST['s_type']."',"
                    . "'".$_POST['product']."','".$_POST['category']."','".$_POST['description']."',"
                    . "'".$_POST['rate']."','".$_POST['unit']."','".$amt."',"
                    . "'".$_POST['tax_prsnt']."','".$tax_amt."','".$_POST['dis_prsnt']."','".$dis_amt."','".$maxid."',"
                    . "'".$session_id."','".$_SESSION['company_id']."')";
            $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
                  
             $qry_maxid="select max(sno) as salid from sales_pre";
            $rs_maxid=mysql_query($qry_maxid, $db) or die(mysql_error($db));
            $row_maxid=mysql_fetch_array($rs_maxid);
            $last_sales_id=$row_maxid['salid'];
            
            $qry_sales_pre_tmp="insert into sales_pre_tmp(customer,hsn,uom,s_type,"
                    . "service,category,description,"
                    . "rate,unit,amt,"
                    . "utgst,utgst_amt,dis_prsnt,dis_amt,maxid,"
                    . "session_id,company_id)"
                    . "values('".$rowsale['customer']."','".$_POST['inv_hsn']."','".$_POST['uom_number']."','".$_POST['s_type']."',"
                    . "'".$_POST['product']."','".$_POST['category']."','".$_POST['description']."',"
                    . "'".$_POST['rate']."','".$_POST['unit']."','".$amt."',"
                    . "'".$_POST['tax_prsnt']."','".$tax_amt."','".$_POST['dis_prsnt']."','".$dis_amt."','".$maxid."',"
                    . "'".$session_id."','".$_SESSION['company_id']."','".$last_sales_id."')";
            $rs_sales_pre_tmp=mysql_query($qry_sales_pre_tmp, $db) or die (mysql_error($db));
            
         }
        else{
            $sgst =  $cgst = $_POST['tax_prsnt']/2; 
            $sgst_amt =  $cgst_amt = $tax_amt/2;              
             
           $qry_sales_pre="insert into sales_pre(customer,hsn,uom,s_type,"
                    . "service,category,description,"
                    . "rate,unit,amt,"
                    . "cgst,cgst_amt,sgst,sgst_amt,"
                    . "dis_prsnt,dis_amt,maxid,session_id,company_id)"
                    . "values('".$rowsale['customer']."','".$_POST['inv_hsn']."','".$_POST['uom_number']."','".$_POST['s_type']."',"
                    . "'".$_POST['product']."','".$_POST['category']."','".$_POST['description']."',"
                    . "'".$_POST['rate']."','".$_POST['unit']."','".$amt."',"
                    . "'".$cgst."','".$cgst_amt."','".$sgst."','".$sgst_amt."',"
                    . "'".$_POST['dis_prsnt']."','".$dis_amt."','".$maxid."',"
                    . "'".$session_id."','".$_SESSION['company_id']."')";
            $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
                    
             $qry_maxid="select max(sno) as salid from sales_pre";
            $rs_maxid=mysql_query($qry_maxid, $db) or die(mysql_error($db));
            $row_maxid=mysql_fetch_array($rs_maxid);
            $last_sales_id=$row_maxid['salid'];
            
              $qry_sales_pre_tmp="insert into sales_pre_tmp(customer,hsn,uom,s_type,"
                    . "service,category,description,"
                    . "rate,unit,amt,"
                    . "cgst,cgst_amt,sgst,sgst_amt,"
                    . "dis_prsnt,dis_amt,maxid,session_id,company_id,sales_id)"
                    . "values('".$rowsale['customer']."','".$_POST['inv_hsn']."','".$_POST['uom_number']."','".$_POST['s_type']."',"
                    . "'".$_POST['product']."','".$_POST['category']."','".$_POST['description']."',"
                   . "'".$_POST['rate']."','".$_POST['unit']."','".$amt."',"
                    . "'".$cgst."','".$cgst_amt."','".$sgst."','".$sgst_amt."',"
                    . "'".$_POST['dis_prsnt']."','".$dis_amt."','".$maxid."',"
                    . "'".$session_id."','".$_SESSION['company_id']."','".$last_sales_id."')";
             
            $rs_sales_pre_tmp=mysql_query($qry_sales_pre_tmp, $db) or die (mysql_error($db));
    
        }
//        ----------------------------------------New Code--------------------------------
        
        
//	$qry_sales_pre="insert into sales_pre_tmp(customer,s_type,service,category,description,rate,unit,amt,tax_prsnt,tax_amt,dis_prsnt,dis_amt,maxid,session_id,company_id)values('".$rowsale['customer']."','".mysql_real_escape_string($_POST['s_type'])."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['description'])."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['unit'])."','".$amt."','".$_POST['tax_prsnt']."','".$tax_amt."','".$_POST['dis_prsnt']."','".$dis_amt."','".$maxid."','".$session_id."','".mysql_real_escape_string($_SESSION['company_id'])."')";
//	$rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
        
        if($_POST['s_type']=='Product')
        {
            $qry_inv_tmp="insert into sales_inv_tmp(customer,service,category,unit,type,maxid,session_id,company_id)values('".$rowsale['customer']."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['unit'])."','add','".$maxid."','".$session_id."','".mysql_real_escape_string($_SESSION['company_id'])."')";
            $rs_inv_tmp=mysql_query($qry_inv_tmp, $db) or die (mysql_error($db));
        
             $query3="INSERT INTO `stock_trans` (`sno`,`cus_id`,`sales_sno`,`remarks`,`cate_name`, `product_id`, `product_name`, `product_cr`, `product_dr`, `company`, `company_id`, `add_date`) VALUES "
                    . "(NULL,'".$rowsale['customer']."','".$maxid."', 'Edit Sales Invoice','".$_POST['category']."','', '".$_POST['product']."', '', '".$_POST['unit']."', '".$_SESSION['company']."','".$_SESSION['company_id']."', CURRENT_TIMESTAMP);";
            $rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
            
            $qryinv_trns="select * from products_trans where product='".$_POST['product']."' and balance>0 and company='".$_SESSION['company']."' limit 1";
            $rsinv_trns = mysql_query($qryinv_trns) or die (mysql_error($db));
            $num_rows = mysql_num_rows($rsinv_trns);
            if($num_rows>0)
            {
//                while($rowinv_trns = mysql_fetch_assoc($rsinv_trns))
//                {
//                    $balance = $rowinv_trns['balance'] - $_POST['unit'];
//                    $query="update products_trans set balance='".$balance."' where sno='".$rowinv_trns['sno']."'";
//                    $rstrans = mysql_query($query, $db) or die (mysql_error($db)); 
//                }
            }
            else{
                $qryinv_trns="select * from products_trans where product='".$_POST['product']."' and company='".$_SESSION['company']."' limit 1";
                $rsinv_trns = mysql_query($qryinv_trns) or die (mysql_error($db));
                while($rowinv_trns = mysql_fetch_assoc($rsinv_trns))
                { 
                    $unit = $rowinv_trns['balance']-$_POST['unit'];
                    $query="update products_trans set balance=$unit where sno='".$rowinv_trns['sno']."'";
                    $rstrans = mysql_query($query, $db) or die (mysql_error($db));
                }
            }
//            $query4="INSERT INTO `products_trans` (`sno`, `product_id`, `product_name`, `product_cr`, `product_dr`, `company`, `company_id`, `add_date`) VALUES (NULL, '', '".$_POST['product']."', '', '".$_POST['unit']."', '".$_SESSION['company']."','".$_SESSION['company_id']."', CURRENT_TIMESTAMP);";
//            $rstrans4 = mysql_query($query4, $db) or die (mysql_error($db));
                               
        }
        visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Edit Invoice/Added New Service/Product', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 
       
          print'<script>alert ("This Sale edited successfully");window.location="sales_e.php?id='.$_GET['id'].'&p=1"</script>';  
        }
	//****** Popup box submission code end
                
                
        //****** Popup box delete row code start
	if (isset($_POST['dlt_trans'])){

	  $qry_select="select * from sales_pre where sno='".$_POST['dlt_id']."'";
	$rs_select=mysql_query($qry_select, $db) or die (mysql_error($db));
        $row_select=  mysql_fetch_array($rs_select);
	 
        
        if($row_select['s_type']=='Product')
        {
         $qry_inv_tmp="insert into sales_inv_tmp(customer,service,category,unit,type,maxid,session_id,company_id)values('".$rowsale['customer']."','".$row_select['service']."','".$row_select['category']."','".$row_select['unit']."','delete','".$row_select['maxid']."','".$row_select['session_id']."','".mysql_real_escape_string($_SESSION['company_id'])."')";
        $rs_inv_tmp=mysql_query($qry_inv_tmp, $db) or die (mysql_error($db));
	 
        }	//-
//            ----------------New Sales records------------------
//        echo "KKR";
             $qry_old_sale="select * from sales_pre where sno='".$_REQUEST['dlt_id']."' and company_id='".$_SESSION['company_id']."'";
//            $rs_old_sale = mysql_query($qry_old_sale, $db) or die (mysql_error($db));
//            $row_sale = mysql_fetch_array($rs_old_sale);
             $row_sale2 = mysql_query($qry_old_sale,$db) or die (mysql_error($db));
                while($row_sale = mysql_fetch_assoc($row_sale2))
                { 
//                    $unit = $rowinv_trns['balance'];
//                              print_r($row_sale);
                 $dr_service= $row_sale['service'];
                $dr_category= $row_sale['category'];
                $dr_unit = $row_sale['unit']; 
                $query3="INSERT INTO `stock_trans` (`sno`,`cus_id`,`sales_sno`,`remarks`,`cate_name`, `product_id`, `product_name`, `product_cr`, `product_dr`, `company`, `company_id`, `add_date`) VALUES"
                        . " (NULL,'".$rowsale['customer']."','".$maxid."','Delete Sales Invoice','".$dr_category."', '', '".$dr_service."', '$dr_unit', '', '".$_SESSION['company']."','".$_SESSION['company_id']."', CURRENT_TIMESTAMP);";
                $rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
                }
          
                               
//            ----------------New Sales records------------------
//            $qryinv_trns="select * from products_trans where product='".$dr_service."' and balance>0 and company='".$_SESSION['company']."' limit 1";
//            $rsinv_trns = mysql_query($qryinv_trns) or die (mysql_error($db));
//            $num_rows = mysql_num_rows($rsinv_trns);
//            if($num_rows>0)
//            {
////                while($rowinv_trns = mysql_fetch_assoc($rsinv_trns))
////                {
////                    $balance = $rowinv_trns['balance'] + $dr_unit;
////                    $query="update products_trans set balance='".$balance."' where sno='".$rowinv_trns['sno']."'";
////                    $rstrans = mysql_query($query, $db) or die (mysql_error($db)); 
////                }
//            }
//            else{
//                $qryinv_trns="select * from products_trans where product='".$dr_service."' and company='".$_SESSION['company']."'";
//                $rsinv_trns = mysql_query($qryinv_trns) or die (mysql_error($db));
//                while($rowinv_trns = mysql_fetch_assoc($rsinv_trns))
//                { 
//                    $unit = $rowinv_trns['balance']+$dr_unit;
//                    $query="update products_trans set balance=$unit where sno='".$rowinv_trns['sno']."'";
//                    $rstrans = mysql_query($query, $db) or die (mysql_error($db));
//                }
//            }
//            ----------------New Sales records------------------
        $qry_dlt="delete from sales_pre where sno='".$_POST['dlt_id']."'";
	     $rs_dlt=mysql_query($qry_dlt, $db) or die (mysql_error($db));
                  
        $qry_dlt1="delete from sales_pre_tmp where sales_id='".$_POST['dlt_id']."'";
        
	$rs_dlt1=mysql_query($qry_dlt1, $db) or die (mysql_error($db));
        visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Edit Invoice/Delete  Service/Product sno '.$_POST['dlt_id'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 
        }
	//****** Popup box delete row code end
      
	 
	 if (isset($_POST['submit']))
         {
            
      $qrysale="select * from sales where sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
      $rssale = mysql_query($qrysale) or die (mysql_error($db));
       $rowsale = mysql_fetch_array($rssale);
        $s_type = $rowsale['s_type'];
       
             $qry_num="select * from sales_pre_tmp where session_id='".$rowsale['session_id']."' and maxid='".$rowsale['maxid']."' and customer='".$rowsale['customer']."'";
			 $rs_num=mysql_query($qry_num,$db) or die(mysql_error($db));
			 $row_num=  mysql_num_rows($rs_num);
			 //$num_row=$row_num['num_row'];
			
			 //if no of row is zero, give alert for adding transactions
			 if($row_num==0)
			 {
                             visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Edit Invoice/You did not added any Service/Product', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 
				  print'<script>alert ("You did not added any Service/Product");</script>';  
			 }
			 elseif($row_num==1)
			 {
			 $qry_details="select * from sales_pre_tmp where session_id='".$session_id."' and maxid='".$maxid."' and customer='".$rowsale['customer']."'";
			 $rs_details=mysql_query($qry_details,$db) or die(mysql_error($db));
			 $row_details=mysql_fetch_array($rs_details); 
			  
			 $service=$row_details['service'];
			 $rate=$row_details['rate'];
			 $unit=$row_details['unit'];
                         $tax_prsnt=$row_details['tax_prsnt'];
                         $samt=$row_details['tax_amt'];
			 $description=$row_details['description'];
			 $category=$row_details['category'];
                         $inv_dis_pr=$row_details['dis_prsnt'];
			 }
			 elseif($row_num>1)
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
             
             
		if ($row_num!=0)
                {
                    if($_POST['invoice'] != $_POST['old_invoice']){
			
                   //update data in invoice table invoice No
      $invstrans22="update invoice set invoice_no='".$_POST['invoice']."' where invoice_no='".$_POST['old_invoice']."' and invoice_to='".$rowsale['customer']."' and company='".$_SESSION['company']."'";
      $invtrans3 = mysql_query($invstrans22, $db) or die (mysql_error($db));
                    }
	  
		//sales table update		
		$query1="update sales set s_type='".$s_type."',service='".$service."',invoice='".mysql_real_escape_string($_POST['invoice'])."',p_date='".mysql_real_escape_string($_POST['p_date'])."',due_date='".mysql_real_escape_string($_POST['e_date'])."',rate='".$rate."',unit='".$unit."',amt='".mysql_real_escape_string($_POST['amt'])."',percent='".$tax_prsnt."',samt='".mysql_real_escape_string($_POST['samt'])."',total='".mysql_real_escape_string($_POST['price'])."',od='".mysql_real_escape_string($_POST['price'])."',status='Pending',remark='".mysql_real_escape_string($_POST['remark'])."',description='".mysql_real_escape_string($description)."',inv_dis_pr='".$inv_dis_pr."',inv_dis='".mysql_real_escape_string($_POST['inv_dis'])."',category='".$category."' where sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
		$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
        // Update Into Ledger Table ===
        $sqlLedger = "update tbl_ledger set `date_sdate` = '".$_POST['p_date']."', `ref_no`='".mysql_real_escape_string($_POST['invoice'])."', `debit_payable`='".mysql_real_escape_string($_POST['price'])."', `account_for_remark`='".mysql_real_escape_string($_POST['remark'])."' WHERE `ref_ids` = '".$_POST['id']."' AND `ref_type` = 'Sales' AND `company` = '".$_SESSION['company']."'";
        $sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
        
        // Update Into Ledger Table #END ===
			 
      //update data in invoice table
      $invstrans="update invoice set s_date='".$_POST['p_date']."',due_date='".$_POST['e_date']."',amt='".$_POST['amt']."',samt='".$_POST['samt']."',order_by='".$_POST['order_by']."',purchase_no='".$_POST['order_no']."',e_cc='".$_POST['e_cc']."',invoice_type='".$_POST['invoice_type']."',total='".$_POST['price']."',inwords='".$_POST['container']."',vehicle_no='".$_POST['vehicle_no']."',uom_id='".$_POST['uom_id']."', shipped_to = '".$_POST['shipped_to']."' where invoice_no='".$_POST['invoice']."' and invoice_to='".$rowsale['customer']."' and company='".$_SESSION['company']."'";
      $invtrans = mysql_query($invstrans, $db) or die (mysql_error($db));
      //delete data from profit_loss table
      $protransv="delete from profit_loss where sales_id='".$_POST['id']."' and company='".$_SESSION['company']."'";
      $proftransv = mysql_query($protransv, $db) or die (mysql_error($db));
	  
       //insert data into profit_loss table
      $acc_type_pro='Income';
                if($_POST['invoice_type']=='Product')
                {
                $acc_name_pro='Sales';
                }
                elseif($_POST['invoice_type']=='Service')
                {
                $acc_name_pro='Services';
                }
	  
//	$myqry = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('".$_POST['id']."','".mysql_real_escape_string($_POST['amt'])."','".mysql_real_escape_string($_POST['p_date'])."','".$acc_type_pro."','".$acc_name_pro."','".mysql_real_escape_string($_SESSION['company'])."')";
//	$result = mysql_query($myqry);
//			
//                $acc_type_dis='Expenses';
//                $acc_name_dis='Discounts';
//                
//                $acc_type_tax='Current Liabilities';
//                $acc_name_tax=$gst_type;
//                $acc_name_tax='Duties and Taxes Payable';
			
//      $myqry1 = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('".$_POST['id']."','".mysql_real_escape_string($_POST['inv_dis'])."','".mysql_real_escape_string($_POST['p_date'])."','".$acc_type_dis."','".$acc_name_dis."','".mysql_real_escape_string($_SESSION['company'])."')";
//	$result1 = mysql_query($myqry1);
//
//
//			
//	$myqry2 = "INSERT INTO profit_loss(sales_id,amount,date,acc_type,acc_name,company) VALUES('".$_POST['id']."','".mysql_real_escape_string($_POST['samt'])."','".mysql_real_escape_string($_POST['p_date'])."','".$acc_type_tax."','".$acc_name_tax."','".mysql_real_escape_string($_SESSION['company'])."')";
//	$result2 = mysql_query($myqry2);
//	  -------------------------------------New Code-
        $acc_type_dis='Expenses';
        $acc_type_tax='Current Liabilities';
        $acc_name_dis='Discounts';
        $acc_name_tax=$gst_type;
        $sid = $_POST['id'];
        $inv_cGrossTotal=$_POST['amt'];
        $inv_cnvDiscount=$_POST['inv_dis'];
        $inv_cVatstax=$_POST['samt'];
        $p_date= $_POST['p_date']; 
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
//	  -------------------------------------New Code-
      //remove invoice number from other sales of this invoice
      //$saltrans="update sales set invoice='' where invoice='".$_POST['invoice']."' and customer='".$rowsale['customer']."' and company='".$_SESSION['company']."'";
      //$satrans = mysql_query($saltrans, $db) or die (mysql_error($db)); 
        
      //delete old data from sales_pre
//                $qry_pre_dlt="delete from sales_pre where session_id='".$session_id."' and maxid='".$maxid."' and customer='".$rowsale['customer']."'";
//                $exe_qry=mysql_query($qry_pre_dlt,$db) or die(mysql_error($db));
      

       //insert new data into sales_pre
//                $qry_pre_ins="select * from sales_pre_tmp where session_id='".$session_id."' and maxid='".$maxid."' and customer='".$rowsale['customer']."'";
//                $rs_pre_ins=mysql_query($qry_pre_ins,$db) or die(mysql_error($db));
//                while($row_pre_ins=  mysql_fetch_array($rs_pre_ins))
//                {
//                  $qry_sales_pre="insert into sales_pre(customer,s_type,service,category,description,rate,unit,amt,tax_prsnt,tax_amt,maxid,session_id,company_id)values('".$row_pre_ins['customer']."','".$row_pre_ins['s_type']."','".$row_pre_ins['service']."','".$row_pre_ins['category']."','".$row_pre_ins['description']."','".$row_pre_ins['rate']."','".$row_pre_ins['unit']."','".$row_pre_ins['amt']."','".$row_pre_ins['tax_prsnt']."','".$row_pre_ins['tax_amt']."','".$row_pre_ins['maxid']."','".$row_pre_ins['session_id']."','".$row_pre_ins['company_id']."')";
//                  $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
//                }
      
      //inventory management
      $qry_details="select * from sales_inv_tmp where session_id='".$session_id."' and maxid='".$maxid."' and customer='".$rowsale['customer']."'";
      $rs_details=mysql_query($qry_details,$db) or die(mysql_error($db));
      while($row_details=mysql_fetch_array($rs_details))
	{
	if ($row_details['type']=='add')
        { 
    $qryinv="select * from products where product='".$row_details['service']."' and category='".$row_details['category']."' and company='".$_SESSION['company']."'";
			$rsinv = mysql_query($qryinv) or die (mysql_error($db));
			while($rowinv = mysql_fetch_assoc($rsinv))
			{
				$quantity = $rowinv['quantity'] - $row_details['unit'];
				$asset = $rowinv['price'] * $quantity;
				$query="update products set quantity='".$quantity."', asset='".$asset."' where product='".$rowinv['product']."' and category='".mysql_real_escape_string($row_details['category'])."' and company='".$_SESSION['company']."'";
				$rstrans = mysql_query($query, $db) or die (mysql_error($db));		  
			} 
			
			$qryinv_trns="select * from products_trans where product='".$row_details['service']."' and category='".$row_details['category']."' and balance>0 and company='".$_SESSION['company']."'";
			$rsinv_trns = mysql_query($qryinv_trns) or die (mysql_error($db));
			$unit = $row_details['unit'];
			while($rowinv_trns = mysql_fetch_assoc($rsinv_trns))
			{
				if($unit>$rowinv_trns['balance'])
				{
				$unit = $unit-$rowinv_trns['balance'];
				$query="update products_trans set balance=0 where sno='".$rowinv_trns['sno']."'";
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
         elseif ($row_details['type']=='delete')
         {
             	$qryinv="select * from products where product='".$row_details['service']."' and category='".$row_details['category']."' and company='".$_SESSION['company']."'";
			$rsinv = mysql_query($qryinv) or die (mysql_error($db));
			while($rowinv = mysql_fetch_assoc($rsinv))
			{
				$quantity = $rowinv['quantity'] + $row_details['unit'];
				$asset = $rowinv['price'] * $quantity;
				$query="update products set quantity='".$quantity."', asset='".$asset."' where product='".$rowinv['product']."' and category='".$row_details['category']."' and company='".$_SESSION['company']."'";
				$rstrans = mysql_query($query, $db) or die (mysql_error($db));		  
			} 
			
			$qryinv_trns1="select * from products_trans where product='".$row_details['service']."' and category='".$row_details['category']."' and quantity>balance and company='".$_SESSION['company']."'";
			$rsinv_trns1 = mysql_query($qryinv_trns1) or die (mysql_error($db));
			$unit1 = $row_details['unit'];
			while($rowinv_trns1 = mysql_fetch_assoc($rsinv_trns1))
			{
				if($unit1>($rowinv_trns1['quantity']-$rowinv_trns1['balance']))
				{
				$unit1 = $unit1-($rowinv_trns1['quantity']-$rowinv_trns1['balance']);
				$query="update products_trans set balance='".$rowinv_trns1['quantity']."' where sno='".$rowinv_trns1['sno']."'";
				$rstrans = mysql_query($query, $db) or die (mysql_error($db));
				}
				elseif($unit1<=($rowinv_trns1['quantity']-$rowinv_trns1['balance']))
				{
				$balance = $rowinv_trns1['balance'] + $unit1;
				$query="update products_trans set balance='".$balance."' where sno='".$rowinv_trns1['sno']."'";
				$rstrans = mysql_query($query, $db) or die (mysql_error($db));
				$unit1 = 0;
				}
			} 
		 
         }
         }

         //delete data from inventory temp table
         $qry_dlt="delete from sales_inv_tmp where session_id='".$session_id."' and maxid='".$maxid."' and customer='".$rowsale['customer']."'";
      $rs_dlt=mysql_query($qry_dlt,$db) or die(mysql_error($db));
         
if($rstrans)
{
    print'<script>alert ("This Sale edited successfully");window.location="sales.php?p=1"</script>';  
 
}
else
{
    print'<script>alert ("Please try again");</script>';   
}}
        visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Edit Invoice/added  Service/Product', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 
}
        else{
            visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Edit Invoice', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 
        }
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 



 ?>
 
 <script>
function test_skill() {
    var junkVal=document.getElementById('price').value;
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
        document.getElementById('container').innerHTML=obStr+''+'Rupees Zero Only';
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
    }
    inWords.reverse();
    for(i=0; i<inWords.length; i++) {
        finalWord+=inWords[i];
    }
    
    finalWord=document.getElementById('currency').value + finalWord;
    
    document.getElementById('container').value=  finalWord;
}
</script>

<script>
function showCategory(str) {
	str = encodeURIComponent(str);
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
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
                document.getElementById("product").innerHTML = xmlhttp.responseText;
//            document.getElementById("service").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getcategory.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>	
	
<script>
function showUser(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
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
                document.getElementById("acc_n").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>

<script>
function showDis(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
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
                document.getElementById("acc_nd").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>


<script>
function showTax(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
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
                document.getElementById("acc_nt").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>

<script>
function add() {
            var txtFirstNumberValue = document.getElementById('rate').value;
            var txtSecondNumberValue = document.getElementById('unit').value;
            var result = parseFloat(txtFirstNumberValue) * parseFloat(txtSecondNumberValue);
            if (!isNaN(result)) {
                document.getElementById('modal_price').value = result.toFixed(2);
            }
        }
</script>

<script>
function divide() {
        var camount = document.getElementById('modal_price').value;
        var ctax = document.getElementById('tax_prsnt').value;
        var cdiscount = document.getElementById('dis_prsnt').value;
//            var txtFirstNumberValue = document.getElementById('modal_price').value;
//            var txtSecondNumberValue = document.getElementById('tax_prsnt').value;
//            var txtThirdNumberValue = document.getElementById('dis_prsnt').value;
             <?php if($before_dis_gst == 'Yes') {?>
                var discountClaculator = camount*cdiscount/100;  //-- Net discount
                var taxClaculator = (camount - discountClaculator) * ctax/100;  //-- Net Tax  
                var totalAmount = (camount -discountClaculator + taxClaculator);
           <?php } else { ?>
                var taxClaculator = camount * ctax/100;  //-- Net Tax  
                var discountClaculator = (camount + taxClaculator)*cdiscount/100;  //-- Net discount
                var totalAmount = (camount + taxClaculator) - discountClaculator;
           <?php }?>
//            var result = parseFloat(txtFirstNumberValue) + (parseFloat(txtFirstNumberValue) * parseFloat(txtSecondNumberValue)/100) - + (parseFloat(txtFirstNumberValue) * parseFloat(txtThirdNumberValue)/100);
            if (!isNaN(totalAmount)) {
                document.getElementById('modal_tprice').value = totalAmount.toFixed(2);
            }
        }
</script>

<!--	<script>
function multiply() {
            var txtFirstNumberValue = document.getElementById('rate').value;
            var txtSecondNumberValue = document.getElementById('unit').value;
            var result = txtFirstNumberValue * txtSecondNumberValue;
            if (!isNaN(result)) {
                document.getElementById('amt').value = parseInt(result);
				document.getElementById('remark').value = '';
            }
        }
</script>
-->

<script>
function sum() {
            var txtFirstNumberValue = document.getElementById('amt').value;
            var txtSecondNumberValue = document.getElementById('samt').value;
			var txtThirdNumberValue = document.getElementById('inv_dis').value;
            var result = parseFloat(txtFirstNumberValue) + parseFloat(txtSecondNumberValue) -parseFloat(txtThirdNumberValue);
            if (!isNaN(result)) {
                document.getElementById('price').value = result;
            }
        }
</script>

<script>

function subtract() {
            var first = document.getElementById('amt').value;
            var second = document.getElementById('inv_dis_pr').value;
            var result = first * second/100;
            if (!isNaN(result)) {
                document.getElementById('inv_dis').value = result;
            }
        }

</script>
<!--
	<script>
function divide() {
			
			
			if (document.getElementById('samt_type2').checked) {
			samt_type = document.getElementById('samt_type2').value;
			
			}
			else {
			samt_type = document.getElementById('samt_type1').value;
			
			}
			
			
	
            var txtFirstNumberValue = document.getElementById('amt').value;
            var txtSecondNumberValue = document.getElementById('percentage').value;
			var txtThirdNumberValue = document.getElementById('inv_dis').value;
			
			
			if(samt_type=='discounted')
			{
            var result = (txtFirstNumberValue - txtThirdNumberValue) * txtSecondNumberValue/100;
			}
			else
			{
            var result = txtFirstNumberValue * txtSecondNumberValue/100;
			}
			
            if (!isNaN(result)) {
                document.getElementById('samt').value = result;
				
            }
        }
</script>
-->
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            
            <?php
                if($_SESSION['product_type']=='ERP'){
     ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-home"></i>Accounting & Finance</a></li>
            <li><a href="sales.php">Manage Sales Invoices</a></li> 
            <li class="active">Edit Invoice</li><?php
}else{
    ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li class="active">Edit Invoice</li><?php
}
                
                ?>     
              
              
              
              
          </ol>
        </section>
        <section class="content-header">
          <h1>Edit Invoice</h1>
        </section>
        <!-- BEGIN TAB SECTION-->
  <!--      <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  <li>
					<a href="invoice.php">Generate Invoice</a>
				  </li>
				  <li>
					<a href="cash_bill.php">Generate Cash Bill</a>
				  </li>
				  <li class="active">
					<a href="sales.php?p=1">Invoice List</a>
				  </li>
                </ul>
              </div>
            </div>
          </div>
        </section>  -->
        <!--END TAB SECTION-->
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Edit Invoice
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <div class="row">
                            <div class="col-md-12">
                                <form role="form" method="post" action="sales_e.php?id=<?php echo $_GET['id'];?>&p=1">
			    		<div class="form-group col-md-3">
									<label>Select Category</label>
			    						<select name="category" id="category" class="form-control input-sm" onchange="showCategory(this.value)" required><option value="">-- Select Category --</option>
										<?php echo $cat; ?>
										</select>
									
			    					</div>
									
									
									 <div class="form-group col-md-3">
										<div id="product1">
										<label>Select Product/Service</label>
										<select name="product" id="product" onchange="get_hsn(this)" data-id="number1" class="form-control input-sm" required><option value="">-- Select Product/Service --</option></select>
										
										</div>
										
			    					</div>  
                                             
						<div class="form-group col-md-3">
									<label>Product/Service Description</label>
			    						<textarea name="description" id="description" class="form-control input-sm" autocomplete="off" placeholder="Product/Service Description" style="height:30px;" required></textarea>
										<input type="hidden" name="s_type" value="<?php echo $rowsale['s_type']; ?>">
										<input type="hidden" name="userid" value="<?php echo $rowsale['customer']; ?>">
                    <input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>">
				</div>
									
																					
			    					 
									<div class="form-group col-md-3">
									<label>HSN Number </label>
			    						<input type="text"   name="inv_hsn" id="hsn_number1"   class="form-control input-sm" autocomplete="off" placeholder="HSN Number" required>
			    					</div>
                  <div class="form-group col-md-3">
									<label>UOM </label>
			    						<input type="text"   name="uom_number" id="uom_number1"   class="form-control input-sm" autocomplete="off" placeholder="UOM" >
			    					</div>
									
															
                                                                
                  <div class="form-group col-md-3">
									<label>Rate(INR) per unit</label>
			    						<input type="number" step="0.001" name="rate" id="rate" class="form-control input-sm" autocomplete="off" placeholder="Rate(INR) per unit" onkeyup="add();divide();" required>
			    					</div>
									
								
									<div class="form-group col-md-3">
										<label>Total Units</label>
			    						<input type="number" step="0.01" name="unit" id="unit" class="form-control input-sm" autocomplete="off" placeholder="Total Units" onkeyup="add();divide();" required>
			    					</div>
                                            
          <div class="form-group col-md-3">
                  <input type="hidden" name="before_dis_gst" value="<?php echo $before_dis_gst;?>" />
					<label>Amount</label>
            <input type="number" name="modal_price" id="modal_price" class="form-control input-sm" autocomplete="off" placeholder="Price" readonly="true" onkeyup="add();divide();" required>
					</div>
                                
                                            <div class="form-group col-md-3">
										<label><?php echo $rowsale['gst_type']; ?> %</label>
			    						<input type="number" step="0.01" max="100" name="tax_prsnt" id="tax_prsnt" class="form-control input-sm" autocomplete="off" placeholder="GST %" onkeyup="add();divide();" required>
			    					</div>
                                <div class="form-group col-md-3">
					<label>Discount %</label>
              <input type="number" step="0.001" max="100" name="dis_prsnt" id="dis_prsnt" class="form-control input-sm" autocomplete="off" placeholder="Discount" onkeyup="add();divide();" value="0" required>
					</div>
                                
						<div class="form-group col-md-3">
						<label>Total Price</label>
                <input type="number" name="modal_tprice" id="modal_tprice" class="form-control input-sm" autocomplete="off" placeholder="Total Price" onkeyup="add();divide();" readonly="true" required>
  					</div>
															
							
							<div class="row">
                <div class="col-md-12">
                    <div class="form-group col-xs-3 col-md-offset-3">			    			
			    			<input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
							</div>
									
								<div class="form-group col-xs-3">
			    			<!--<input type="submit" name="submit_pre" value="Submit" class="btn btn-primary btn-block">-->
			    			<input type="submit" name="submit_pre" value="Add Product/Service" class="btn btn-primary btn-block">
							</div>
                                                            </div>
							
							</div>
			    		</form>

 <?php               
 
//$qry_pre="select * from sales_pre_tmp where session_id='".$rowsale['session_id']."' and maxid='".$rowsale['maxid']."' and customer='".$rowsale['customer']."'";
$qry_pre="select * from sales_pre where session_id='".$rowsale['session_id']."' and maxid='".$rowsale['maxid']."' and customer='".mysql_real_escape_string($rowsale['customer'])."'";
$rs_pre=mysql_query($qry_pre) or die(mysql_error($db));

/* Fetch UOM  */
$uom = '';
 
 $qry_uom ="select id,name,company,company_id from pr_uom where company_id='".$_SESSION['company_id']."' order by company";
 
   
/*
 * select data from invoice table
 */
$qry_invoice_data="SELECT * FROM invoice WHERE invoice_no='".$rowsale['invoice']."' and invoice_to='".$rowsale['customer']."' and company='".$_SESSION['company']."'";
$rs_invoice_data=  mysql_query($qry_invoice_data);
$row_invoice_data=mysql_fetch_array($rs_invoice_data);
                                							
 $result = mysql_query($qry_uom) or die (mysql_error($db));
 $uom_id = $row_invoice_data['uom_id'];
 
    while($row_uom = mysql_fetch_assoc($result))
    {   
		$selected = '';
		  if($uom_id == $row_uom['id']){
			$selected = 'selected';
		  }
        $uom.='<option value="'.$row_uom['id'].'" '.$selected.'>'.$row_uom['name'].'</option>'; 
	} 
	
	

echo "<table class='box-header' style='width:100%;'><tr style='border-bottom:1px solid grey;'>"
. "<th class='box-tools' style='text-align:left;width:25%'>Product/Service</th>"
        . "<th style='text-align:center;width:10%'>Descrip.</th>"
        . "<th style='text-align:center;width:10%'>HSN</th>"
		. "<th style='text-align:center;width:10%'>Milestone Stage</th>"
        . "<th style='text-align:center;width:10%'>Qty.</th>"
        . "<th style='text-align:center;width:10%'>UOM</th>"
        . "<th style='text-align:center;width:10%'>Rate</th>"
		
        . "<th style='text-align:center;width:15%'>Price</th>";
        if($rowsale['gst_type'] == 'IGST')
        {
         echo "<th style='text-align:center;width:20%'>IGST %</th>";   
        }
        elseif($rowsale['gst_type'] == 'UTGST'){
          echo "<th style='text-align:center;width:20%'>UTGST %</th>";  
        }
        else{
          echo "<th style='text-align:center;width:10%'>SGST %</th>";  
          echo "<th style='text-align:center;width:10%'>CGST %</th>";  
        }
        

        echo "<th style='text-align:center;width:10%'>Disc.%</th>"
        . "<th style='text-align:center;width:10%'>Delete</th>"
        . "</tr>";

while($row_pre=mysql_fetch_array($rs_pre))
{
echo "<form method='post' action='sales_e.php?id=".$_GET['id']."&p=1'><tr style='border-bottom:1px solid grey;'>"
//echo "<form method='post' action='sales_e.php'><tr style='border-bottom:1px solid grey;'>"
    . "<td style='text-align:left;'>".$row_pre['service']."</td>"
    . "<td style='text-align:left;'><span class='btn btn-box-tool' data-toggle='tooltip'  data-widget='chat-pane-toggle' title='".mysql_real_escape_string($row_pre['description'])."'>View</span></td>"
    . "<td style='text-align:left;'>".$row_pre['hsn']."</td>"
	
	?>
	<td>
								<select onchange="milestone_update(this.value,<?php echo $row_pre['sno'] ?>)" id="milestone<?= $value?>" class="form-control">
										<option value="fresh" <?php if($row_pre['milestone_stage']=='fresh'){echo 'selected';}?>>Fresh</option>
										<option value="ISR Forms" <?php if($row_pre['milestone_stage']=='ISR Forms'){echo 'selected';}?>>ISR Forms</option>
										<option value="RTA Confirmation" <?php if($row_pre['RTA Confirmation']=='fresh'){echo 'selected';}?>>RTA Confirmation</option>
										<option value="SRN Filing" <?php if($row_pre['milestone_stage']=='SRN Filing'){echo 'selected';}?>>SRN Filing</option>
										<option value="SRN Approved" <?php if($row_pre['milestone_stage']=='SRN Approved'){echo 'selected';}?>>SRN Approved</option>
										<option value="Within 30 Days" <?php if($row_pre['milestone_stage']=='Within 30 Days'){echo 'selected';}?>>Within 30 Days</option>
										<option value="Within 60 Days" <?php if($row_pre['milestone_stage']=='Within 60 Days'){echo 'selected';}?>>Within 60 Days</option>
										<option value="Within 90 Days" <?php if($row_pre['milestone_stage']=='Within 90 Days'){echo 'selected';}?>>Within 90 Days</option>
										<option value="Within 120 Days" <?php if($row_pre['milestone_stage']=='Within 120 Days'){echo 'selected';}?>>Within 120 Days</option>
										<option value="Within 150 Days" <?php if($row_pre['milestone_stage']=='Within 150 Days'){echo 'selected';}?>>Within 150 Days</option>
										<option value="Within 180 Days" <?php if($row_pre['milestone_stage']=='Within 180 Days'){echo 'selected';}?>>Within 180 Days</option>
										<option value="Final Payment" <?php if($row_pre['milestone_stage']=='Final Payment'){echo 'selected';}?>>Final Payment</option>
										<option value="Legal Heir" <?php if($row_pre['milestone_stage']=='Legal Heir'){echo 'selected';}?>>Legal Heir</option>
										<option value="Stamp Paper" <?php if($row_pre['milestone_stage']=='Stamp Paper'){echo 'selected';}?>>Stamp Paper</option>
										<option value="Gazette" <?php if($row_pre['milestone_stage']=='Gazette'){echo 'selected';}?>>Gazette</option>
										<option value="Sucession" <?php if($row_pre['milestone_stage']=='Sucession'){echo 'selected';}?>>Sucession</option>
									</select>
								</td>
	<?php
       echo "<td style='text-align:center;'>".$row_pre['unit']."</td>"
        . "<td style='text-align:center;'>".$row_pre['uom']."</td>"
        . "<td style='text-align:center;'>".$row_pre['rate']."</td>";
		
	
        echo  "<td style='text-align:center;'>".$row_pre['amt']."</td>";
        if($rowsale['gst_type'] == 'IGST')
        {
          echo "<td style='text-align:center;'>".$row_pre['igst']."</td>";    
        }
        elseif($rowsale['gst_type'] == 'UTGST'){
           echo "<td style='text-align:center;'>".$row_pre['utgst']."</td>";   
        }
        else{
         echo "<td style='text-align:center;'>".$row_pre['sgst']."</td>"; 
         echo "<td style='text-align:center;'>".$row_pre['cgst']."</td>"; 
        }
        
        echo "<td style='text-align:center;'>".$row_pre['dis_prsnt']."</td>"        
        ."<td><input type='hidden' name='userid' value='".mysql_real_escape_string($rowsale['customer'])."'>"
        . "<input type='hidden' name='dlt_id' value=".$row_pre['sno']." />"
        . "<input type='hidden' name='id' value=".$_REQUEST['id'].">"
        . "<input type='submit' name='dlt_trans' value='Delete' />"
        . "</td>"
        . "</tr></form>";
}

?>
</table> 
                            </div>
                        </div>
						<!-- BEGIN FORM-->
                        <form role="form" method="post" action="sales_e.php?id=<?php echo $_GET['id'];?>&p=1" class="horizontal-form">
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Customer Name</label>
                                  <input type="text" name="userid" id="userid" class="form-control" placeholder="Customer Name" readonly="true" value="<?php echo $rowsale['customer']; ?>" required>
                                    <input type="hidden" name="id" id="id" class="form-control"  value="<?php echo $_REQUEST['id']; ?>">
                                </div>
                              </div>
                                 <script>
      function checkInvoice(str) {
        str      = encodeURIComponent(str);
          if (str == "" || str == null) {
              document.getElementById("invoice_check").innerHTML = "";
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
	  
	      function milestone_update(stage_value,id){
   //alert(id);

    $.ajax({
      url:"update_stage_milestone_sales.php",
      data:{"stage_value":stage_value,"id":id}
    });


  }
         </script>
                              <!--/span-->
                              		
                              <script>
      function checkInvoice(str) {
        str      = encodeURIComponent(str);
          if (str == "" || str == null) {
              document.getElementById("invoice_check").innerHTML = "";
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
		 <?php

/*
|----------------------------------------------------------
| Get Last Saved Sub Company
|----------------------------------------------------------
*/

$last_sub_company = '';

$qry_last_sub_company = "
    SELECT sub_company
    FROM proforma_invoice
    WHERE company = '".mysql_real_escape_string($_SESSION['company'])."'
      AND sub_company IS NOT NULL
      AND sub_company != ''
    ORDER BY sno DESC
    LIMIT 1
";

$rs_last_sub_company = mysql_query($qry_last_sub_company, $db)
    or die(mysql_error($db));

if ($row_last_sub_company = mysql_fetch_assoc($rs_last_sub_company)) {
    $last_sub_company = $row_last_sub_company['sub_company'];
}


/*
|----------------------------------------------------------
| Get Sub Companies
|----------------------------------------------------------
*/

$qry_invoice_company = "
    SELECT id, company_id, short_company
    FROM company_invoice_master
    WHERE company_id = '".(int)$_SESSION['company_id']."'
      AND short_company IS NOT NULL
      AND short_company != ''
    ORDER BY short_company ASC
";

$rs_invoice_company = mysqli_query($conn, $qry_invoice_company)
    or die(mysqli_error($conn));

?>

<div class="col-md-3">
    <div class="form-group">

        <label class="control-label">Sub Company:</label>

        <select
            name="sub_company"
            id="sub_company"
            required
            class="form-control no-border-radius"
        >

            <option value="">Select Sub Company</option>

            <?php
            while ($row_invoice_company = mysqli_fetch_assoc($rs_invoice_company)) {

                $selected = '';

                if (
                    (int)$last_sub_company ===
                    (int)$row_invoice_company['id']
                ) {
                    $selected = 'selected';
                }
            ?>

                <option
                    value="<?php echo (int)$row_invoice_company['id']; ?>"
                    <?php echo $selected; ?>
                >
                    <?php echo htmlspecialchars($row_invoice_company['short_company']); ?>
                </option>

            <?php
            }
            ?>

        </select>

    </div>
</div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Invoice No (<span id="invoice_check"></span>)</label>
                                  <input type="text" name="invoice" class="form-control" id="inv_no" onkeyup="checkInvoice(this.value)" value="<?php echo $rowsale['invoice']; ?>"  required>
                                  <input type="hidden" name="old_invoice" value="<?php echo $rowsale['invoice']; ?>">
                                  <input type="hidden" name="order_by" value="<?php echo $row_invoice_data['order_by']; ?>">
                                  <input type="hidden" name="order_no" value="<?php echo $row_invoice_data['purchase_no']; ?>">	
                                   </div>
                                </div>
                                <div class="col-md-3">
                                <div class="form-group">
                                     <label class="control-label">Invoice Date</label>
                                     <input type="text" id="p_date" class="form-control" name="p_date"  value="<?php echo $rowsale['p_date']; ?>"   >
                                  </div>
                                </div>
                                <div class="col-md-3">
                                <div class="form-group">
                                     <label class="control-label">Due Date</label>
                                     <input type="text" id="e_date" class="form-control" name="e_date" value="<?php echo $rowsale['due_date']; ?>" >
                                 <input type="hidden" name="e_cc"   value="<?php echo $row_invoice_data['e_cc']; ?>" >
                                 <input type="hidden" name="invoice_type" value="<?php echo $row_invoice_data['invoice_type']; ?>" >
                                <?php
                                    $qry_amt="select sum(amt) as amt from sales_pre_tmp where session_id='".$rowsale['session_id']."' and maxid='".$rowsale['maxid']."' and customer='".mysql_real_escape_string($rowsale['customer'])."'";

                                    $rs_amt=mysql_query($qry_amt,$db) or die(mysql_error($db));
                                    $row_amt=mysql_fetch_array($rs_amt);
                                    $total_amt=$row_amt['amt'];
                                ?>
                                 
                                </div>
                              </div>
                              <!--/span--> 
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label>Price</label>
                                  <input type="text" name="amt" id="amt" class="form-control" readonly="true" placeholder="Price" value="<?php echo $total_amt; ?>" required>
                                </div>
                              </div>
<?php
 $qry_dis_amt="select sum(dis_amt) as dis_amt from sales_pre_tmp where session_id='".$rowsale['session_id']."' and maxid='".$rowsale['maxid']."' and customer='".mysql_real_escape_string($rowsale['customer'])."'";
 $rs_dis_amt=mysql_query($qry_dis_amt,$db) or die(mysql_error($db));
 $row_dis_amt=mysql_fetch_array($rs_dis_amt);
 $total_dis_amt=$row_dis_amt['dis_amt'];
?>    
							  <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label no-border-radius">Discount Amount</label>
                                  <input type="text" name="inv_dis" id="inv_dis" class="form-control" value="<?php echo $total_dis_amt; ?>" readonly="true" placeholder="Discount Amount" required>
                                </div>
                              </div>
                              <!--/span-->
                           
                            <div class="col-md-3">
                              <div class="form-group">
                                <label><?php echo $gst_type; ?> </label>
                                <?php
                                if($gst_type == 'IGST')
                                {
                                   $qry_tax_amt="select sum(igst_amt) as tax_amt from sales_pre_tmp where session_id='".$rowsale['session_id']."' and maxid='".$rowsale['maxid']."' and customer='".mysql_real_escape_string($rowsale['customer'])."'";  
                                }
                                elseif($gst_type == 'UTGST'){
                                   $qry_tax_amt="select sum(utgst_amt) as tax_amt from sales_pre_tmp where session_id='".$rowsale['session_id']."' and maxid='".$rowsale['maxid']."' and customer='".mysql_real_escape_string($rowsale['customer'])."'";  
                                }
                                else{
                                   $qry_tax_amt="select sum(cgst_amt)+sum(sgst_amt) as tax_amt from sales_pre_tmp where session_id='".$rowsale['session_id']."' and maxid='".$rowsale['maxid']."' and customer='".mysql_real_escape_string($rowsale['customer'])."'";  
                                }
                                   
                                    $rs_tax_amt=mysql_query($qry_tax_amt,$db) or die(mysql_error($db));
                                    $row_tax_amt=mysql_fetch_array($rs_tax_amt);
                                    $total_tax_amt=$row_tax_amt['tax_amt'];
                                   ?>  
							<input type="text" name="samt" id="samt" class="form-control" value="<?php echo $total_tax_amt; ?>" readonly="true" placeholder="GST" required>
                              </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-3">
                              <div class="form-group">
                                <label>Total Price</label>
                    <input type="text" name="price" id="price" class="form-control" readonly="true" value="<?php echo $total_amt+$total_tax_amt-$total_dis_amt; ?>" placeholder="Total Price" required>
			    	<input type='hidden' name='currency' id='currency' value="<?php echo $currency; ?>">
                              </div>
                            </div>
                             
                            <div class="col-md-3">
                              <div class="form-group">
                                <label>Amount in Words:</label>
                                <input type="text" name="container" id="container" class="form-control" readonly="true" required placeholder="Amount in Words">
                              </div>
                            </div> 
                         
							<div class="col-md-3"> 
                              <div class="form-group">
                                <label class="control-label">UOM.</label>
                                 <select class="form-control" name="uom_id" style="width:150px; height:30px"> 
								 <option value="">Select UOM</option><?php echo $uom; ?></select>
                              </div>
                            </div>
							
							<div class="col-md-3"> 
                              <div class="form-group">
                                <label class="control-label">Motor Vehicle Detail.
								<?php echo $row_invoice_data['vehicle_no']; ?>
								</label>
                                <input name="vehicle_no" id="vehicle_no" class="form-control no-border-radius" placeholder="" type="text" maxlength ="100" value ="<?php echo isset($row_invoice_data['vehicle_no'])? $row_invoice_data['vehicle_no']: ''; ?>">
                              </div>
                            </div>
							<div class="col-md-6">
                              <div class="form-group">
                                <label>Remarks:</label>
                                <input type="text" name="remark" class="form-control" value="<?php echo $rowsale['remark']; ?>" >
                              </div>
                            </div>	
                            <div class="col-md-12"></div>	
                            <div class="col-md-6">
                              <div class="form-group">
                                <label>Enter Shipping Address(If Applicable):</label>
                                <textarea class="form-control" name="shipped_to" rows="10" style="color:grey;"><?php echo $row_invoice_data['shipped_to']; ?></textarea>
                              </div>
                            </div>					
							
                            </div>
                            <div class="form-actions right" style="text-align:right;">
                                <!--<button type="submit" name="submit" onmouseover="subtract();sum();" class="btn blue no-border-radius"> Save Changes</button>-->
                                <button type="submit" name="submit" onmouseover="subtract();sum();" class="btn blue no-border-radius"> Update Changes</button>
                                <button type="reset" class="btn default no-border-radius">Reset</button>
                             
                            </div>
                          </div>
                        </form>
                        <!-- END FORM-->
                      </div>
                    </div>
                  </div>
                </div>
                              
            </div>
          </div>
        </section>
        <!--END TAB INFO-->
      </div>
 							
<!-- Modal Ends -->
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
<script>
$('#p_date').datepick({dateFormat: 'yyyy-mm-dd'});
$('#e_date').datepick({dateFormat: 'yyyy-mm-dd'});
$('#p_date').datepick();
$('#e_date').datepick();
</script> 
 <script>
//$(function() {
//$('#e_date').datepick({dateFormat: 'yyyy-mm-dd'});  
//$('#e_date').datepick();  
//});
test_skill();
function get_hsn(obj)
{
   var pat = $(obj).val();
    var pat2 = '#hsn_'+$(obj).data('id');
   var pat3 = '#uom_'+$(obj).data('id');
    $.post('get_hsn.php', {id:pat}, function(result){            
             $(pat2).val(result.hsn);
            $(pat3).val(result.uom);
            
        });
}


</script> 
<?php
} //end of check login if condition
?>