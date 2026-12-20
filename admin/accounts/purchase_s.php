<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
$qryacc_t="select * from account_type";
      $rsacc_t = mysql_query($qryacc_t) or die (mysql_error($db));
      $acc_t='';
	  while($rowacc_t = mysql_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option value="'.$rowacc_t['sno'].'">'.$rowacc_t['name'].'</option>';
	  }
		 
		  $ar_in = array("14,15");
    $qryacc_n="select * from account_name WHERE type in('14','15')";
      $rsacc_n = mysql_query($qryacc_n,$db) or die (mysql_error($db));
      $acc_n='';
        while($rowacc_n = mysql_fetch_assoc($rsacc_n))
        {
        $acc_n.='<option title="'.$rowacc_n['tooltip'].'" value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
      }	
	  
	  
	  
		 $qrycat="select * from pr_category where company='".$_SESSION['company']."' order by name";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
	  while($rowcat = mysql_fetch_assoc($rscat))
      {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
	  }
	  
	  $qrypurchase="select * from purchase where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
      $rspurchase = mysql_query($qrypurchase) or die (mysql_error($db));
       $rowpurchase = mysql_fetch_array($rspurchase);
		 
		$qrypro="select * from products where company='".$_SESSION['company']."'";
      $rspro = mysql_query($qrypro) or die (mysql_error($db));
      $pro='';
	  while($rst = mysql_fetch_assoc($rspro))
      {
          $pro.='<option value="'.$rst['product'].'">'.$rst['product'].'</option>';
	  }
		 
		 
	$qrytra="select * from services where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $ser='';
	  while($rst = mysql_fetch_assoc($rstr))
      {
          $ser.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
	  }
	  
	  $qrytra="select * from vendor where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $ven='';
	  $id='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $ven.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
      }
	  
	  $qrytra="select * from bank where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
	  
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';		  
      }
      
      //****** Popup box submission code start
	$session_id=$rowpurchase['session_id'];
	$maxid=$rowpurchase['maxid'];
	$gst_type = $rowpurchase['gst_type'];
	 if (isset($_POST['submit_pre']))
         {
             $pur_id =$_REQUEST['id'];
            $amt=$_POST['unit']*$_POST['rate'];
            $tax_amt=$_POST['unit']*$_POST['rate']*$_POST['tax_prsnt']/100;
			
			$description = mysql_real_escape_string($_POST['description']);
                        
              if($gst_type == 'IGST')
                {
                    $qry_sales_pre="insert into purchase_pre(vendor,s_type,service,category,rate,unit,amt,igst,igst_amt,maxid,session_id,company_id,ticket_id,customer,description,acc_n)values('".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['s_type'])."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['unit'])."','".$amt."','".$_POST['tax_prsnt']."','".$tax_amt."','".$maxid."','".$session_id."','".mysql_real_escape_string($_SESSION['company_id'])."','".$_POST['ticket_id']."','".mysql_real_escape_string($_POST['customer'])."','$description','".$_POST['acc_n']."')";
                    $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));

                    $qry_sales_pre_tmp="insert into purchase_pre_tmp(vendor,s_type,service,category,rate,unit,amt,igst,igst_amt,maxid,session_id,company_id,acc_n)values('".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['s_type'])."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['unit'])."','".$amt."','".$_POST['tax_prsnt']."','".$tax_amt."','".$maxid."','".$session_id."','".mysql_real_escape_string($_SESSION['company_id'])."','".$_POST['acc_n']."')";
                    $rs_sales_pre_tmp=mysql_query($qry_sales_pre_tmp, $db) or die (mysql_error($db));
                }
                elseif($gst_type == 'UTGST'){
                    $qry_sales_pre="insert into purchase_pre(vendor,s_type,service,category,rate,unit,amt,utgst,utgst_amt,maxid,session_id,company_id,ticket_id,customer,description,acc_n)values('".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['s_type'])."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['unit'])."','".$amt."','".$_POST['tax_prsnt']."','".$tax_amt."','".$maxid."','".$session_id."','".mysql_real_escape_string($_SESSION['company_id'])."','".$_POST['ticket_id']."','".mysql_real_escape_string($_POST['customer'])."','$description','".$_POST['acc_n']."')";
                    $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));

                    $qry_sales_pre_tmp="insert into purchase_pre_tmp(vendor,s_type,service,category,rate,unit,amt,utgst,utgst_amt,maxid,session_id,company_id,acc_n)values('".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['s_type'])."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['unit'])."','".$amt."','".$_POST['tax_prsnt']."','".$tax_amt."','".$maxid."','".$session_id."','".mysql_real_escape_string($_SESSION['company_id'])."','".$_POST['acc_n']."')";
                    $rs_sales_pre_tmp=mysql_query($qry_sales_pre_tmp, $db) or die (mysql_error($db));
                }
                else{
//                            $amt=$_POST['unit']*$_POST['rate'];
//                            $amt=$amt/2;
                    $tax_amt=$tax_amt/2; 
                    $tax_prsnt = $_POST['tax_prsnt']/2;
                    $qry_sales_pre="insert into purchase_pre(vendor,s_type,service,category,rate,unit,amt,cgst,cgst_amt,sgst,sgst_amt,maxid,session_id,company_id,ticket_id,customer,description,acc_n)values('".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['s_type'])."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['unit'])."','".$amt."','".$tax_prsnt."','".$tax_amt."','".$tax_prsnt."','".$tax_amt."','".$maxid."','".$session_id."','".mysql_real_escape_string($_SESSION['company_id'])."','".$_POST['ticket_id']."','".mysql_real_escape_string($_POST['customer'])."','$description','".$_POST['acc_n']."')";
                    $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
                    $qry_sales_pre_tmp="insert into purchase_pre_tmp(vendor,s_type,service,category,rate,unit,amt,cgst,cgst_amt,sgst,sgst_amt,maxid,session_id,company_id,acc_n)values('".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['s_type'])."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['unit'])."','".$amt."','".$tax_prsnt."','".$tax_amt."','".$tax_prsnt."','".$tax_amt."','".$maxid."','".$session_id."','".mysql_real_escape_string($_SESSION['company_id'])."','".$_POST['acc_n']."')";
                    $rs_sales_pre_tmp=mysql_query($qry_sales_pre_tmp, $db) or die (mysql_error($db));                    
                }           
//			$qry_sales_pre_tmp="insert into purchase_pre_tmp(vendor,s_type,service,category,rate,unit,amt,tax_prsnt,tax_amt,maxid,session_id,company_id)values('".$rowpurchase['vendor']."','".mysql_real_escape_string($_POST['s_type'])."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['unit'])."','".$amt."','".$_POST['tax_prsnt']."','".$tax_amt."','".$maxid."','".$session_id."','".mysql_real_escape_string($_SESSION['company_id'])."')";
//			$rs_sales_pre_tmp=mysql_query($qry_sales_pre_tmp, $db) or die (mysql_error($db));
                        
                        if($_POST['s_type']=='Product')
                            {
                            $qry_inv_tmp="insert into purchase_inv_tmp(vendor,service,category,rate,unit,amt,type,maxid,session_id,company_id)values('".$rowpurchase['vendor']."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".$_POST['rate']."','".mysql_real_escape_string($_POST['unit'])."','".$amt."','add','".$maxid."','".$session_id."','".mysql_real_escape_string($_SESSION['company_id'])."')";
                                $rs_inv_tmp=mysql_query($qry_inv_tmp, $db) or die (mysql_error($db));
                            }
                            
                visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Edit Purchase Bill/purchase Added successfully'.$_POST['dlt_id'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 
		
                  print'<script>alert ("Add Product in Purchase Bill");window.location="purchase_s.php?id='.$pur_id.'&p=1";</script>';
            }
	//****** Popup box submission code end
	
        //****** Popup box delete row code start
        if (isset($_POST['dlt_trans']))
         {
            $qry_select="select * from purchase_pre where sno='".$_POST['dlt_id']."'";
            $rs_select=mysql_query($qry_select, $db) or die (mysql_error($db));
            $row_select=  mysql_fetch_array($rs_select);
            if($row_select['s_type']=='Product')
            {
            $qry_inv_tmp="insert into purchase_inv_tmp(vendor,service,category,rate,unit,amt,type,maxid,session_id,company_id)values('".$rowpurchase['vendor']."','".$row_select['service']."','".$row_select['category']."','".$row_select['rate']."','".$row_select['unit']."','".$row_select['amt']."','delete','".$row_select['maxid']."','".$row_select['session_id']."','".mysql_real_escape_string($_SESSION['company_id'])."')";
            $rs_inv_tmp=mysql_query($qry_inv_tmp, $db) or die (mysql_error($db));

            }
	$qry_dlt="delete from purchase_pre where sno='".$_POST['dlt_id']."'";
	$rs_dlt=mysql_query($qry_dlt, $db) or die (mysql_error($db));
          visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Edit Purchase Bill/purchase Delete successfully'.$_POST['dlt_id'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
        }
//	if (isset($_POST['dlt_trans']))
//         {
//	$qry_select="select * from purchase_pre_tmp where sno='".$_POST['dlt_id']."'";
//	$rs_select=mysql_query($qry_select, $db) or die (mysql_error($db));
//        $row_select=  mysql_fetch_array($rs_select);
//        
//        	
//            
//        $qry_dlt="delete from purchase_pre_tmp where sno='".$_POST['dlt_id']."'";
//	$rs_dlt=mysql_query($qry_dlt, $db) or die (mysql_error($db));
//	}
	//****** Popup box delete row code end
                
	// main form submit 
        if (isset($_POST['submit']))
         {
            $p_date = date('Y-m-d',strtotime($_POST['p_date']));
            $qry_num="select count(*) as num_row from purchase_pre where session_id='".$rowpurchase['session_id']."' and maxid='".$rowpurchase['maxid']."' and vendor='".$rowpurchase['vendor']."'";
//            $qry_num="select count(*) as num_row from purchase_pre_tmp where session_id='".$rowpurchase['session_id']."' and maxid='".$rowpurchase['maxid']."' and vendor='".$rowpurchase['vendor']."'";
			 $rs_num=mysql_query($qry_num,$db) or die(mysql_error($db));
			 $row_num=mysql_fetch_array($rs_num);
			 $num_row=$row_num['num_row'];
			 
			 //if no of row is zero, give alert for adding transactions
			 if($num_row==0)
			 {
				  print'<script>alert ("You did not added any Service/Product");</script>';  
			 }
			 elseif($num_row==1)
			 {
			 $qry_details="select * from purchase_pre where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$rowpurchase['vendor']."'";
//			 $qry_details="select * from purchase_pre_tmp where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$rowpurchase['vendor']."'";
			 $rs_details=mysql_query($qry_details,$db) or die(mysql_error($db));
			 $row_details=mysql_fetch_array($rs_details); 
			 
			 $s_type=$row_details['s_type'];
			 $service=$row_details['service'];
			 $rate=$row_details['rate'];
			 $unit=$row_details['unit'];
                         $tax_prsnt=$row_details['tax_prsnt'];
                         $samt=$row_details['tax_amt'];
			 $category=$row_details['category'];
			 }
			 elseif($num_row>1)
			 {
				$s_type='Multiple';
				$service='Multiple';
				$rate='Multiple';
				$unit='Multiple';
                                $tax_prsnt='Multiple';
                                $tax_amt='Multiple';
				$category='Multiple';
			 } 
            
	if ($num_row!=0)
         {
//purchase table update		
$query1="update purchase set s_type='".$s_type."',service='".$service."',"
//        . "p_date='".mysql_real_escape_string($_POST['p_date'])."',"
        . "rate='".$rate."',unit='".$unit."',amt='".mysql_real_escape_string($_POST['amt'])."',"
        . "discount='".mysql_real_escape_string($_POST['inv_dis'])."',percent='".$tax_prsnt."',"
        . "samt='".mysql_real_escape_string($_POST['samt'])."',total='".mysql_real_escape_string($_POST['price'])."',od='".mysql_real_escape_string($_POST['price'])."',status='Pending',remark='".mysql_real_escape_string($_POST['remark'])."',category='".$category."' where sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

// Update Into Ledger --------
$sqlLedger = "update tbl_ledger set 
`name`='".$s_type."', 
`date_sdate`='".$p_date."', 
`ref_no`='".mysql_real_escape_string($_POST['invoice'])."', 
`credit`='".mysql_real_escape_string($_POST['price'])."', 
`account_for_remark`='" . mysql_real_escape_string($_POST['remark']) . "' 
WHERE ref_ids='".$_POST['id']."' and ref_type = 'Purchase' and company='".$_SESSION['company']."'";
$sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
// Update Into Ledger #END ----


//delete data from profit_loss table
$protransv="delete from profit_loss where purchase_id='".$_POST['id']."' and company='".$_SESSION['company']."'";
$proftransv = mysql_query($protransv, $db) or die (mysql_error($db));

 //insert data into profit_loss table
//$qry5p="select * from account_type where sno='".$_POST['acc_t']."'";
//$rs5p = mysql_query($qry5p, $db) or die (mysql_error($db));
//$row5p = mysql_fetch_assoc($rs5p);
//	  
//$myqry = "INSERT INTO profit_loss(purchase_id,amount,date,acc_type,acc_name,company) VALUES('".$_POST['id']."','".mysql_real_escape_string($_POST['amt'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5p['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."')";
//$result = mysql_query($myqry);
//	=======================Purchase=========================		
  $myqry = "INSERT INTO profit_loss(purchase_id,amount,date,acc_type,acc_name,company) "
              . "VALUES('".$_POST['id']."','".mysql_real_escape_string($_POST['amt'])."',"
              . "'".mysql_real_escape_string($p_date)."',"
              . "'Purchase','','".mysql_real_escape_string($_SESSION['company'])."')";
	$result = mysql_query($myqry);
        
//$qry5d="select * from account_type where sno='".$_POST['acc_td']."'";
//$rs5d = mysql_query($qry5d, $db) or die (mysql_error($db));
//$row5d = mysql_fetch_assoc($rs5d);
//			
//$myqry1 = "INSERT INTO profit_loss(purchase_id,amount,date,acc_type,acc_name,company) VALUES('".$_POST['id']."','".mysql_real_escape_string($_POST['inv_dis'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5d['name'])."','".mysql_real_escape_string($_POST['acc_nd'])."','".mysql_real_escape_string($_SESSION['company'])."')";
//$result1 = mysql_query($myqry1);
//-------------------------------------Current Assets-------------------------
       $sid =$_POST['id'];
       $t_amt = $_POST['amt'];
$ac_type= "Current Assets";
        if($gst_type == 'IGST')
        {
            $acc_nt1 = "IGST Receivable";
            $t_amt = mysql_real_escape_string($_POST['samt']); 
           $myqry2 = "INSERT INTO profit_loss(purchase_id,amount,date,acc_type,acc_name,company)"
                . " VALUES('".$sid."','".$t_amt."',"
                . "'".mysql_real_escape_string($p_date)."','".$ac_type."',"
                . "'".$acc_nt1."','".mysql_real_escape_string($_SESSION['company'])."')";
	$result2 = mysql_query($myqry2);			
				 
        }
        elseif($gst_type=='UTGST')
        { 
            $acc_nt1 = "UTGST Receivable";
            $t_amt = mysql_real_escape_string($_POST['samt']); 
            $myqry2 = "INSERT INTO profit_loss(purchase_id,amount,date,acc_type,acc_name,company) VALUES"
                . "('".$sid."','".$t_amt."','".mysql_real_escape_string($p_date)."',"
                . "'".$ac_type."','".$acc_nt1."','".mysql_real_escape_string($_SESSION['company'])."')";
	$result2 = mysql_query($myqry2);  
        }
        else{
            $acc_nt = "CGST Receivable";
            $acc_nt1 = "SGST Receivable";
            $s_amt = mysql_real_escape_string($_POST['samt']);
            $t_amt = $s_amt/2;
            	 $myqry2 = "INSERT INTO profit_loss(purchase_id,amount,date,acc_type,acc_name,company)"
                . " VALUES('".$sid."','".$t_amt."',"
                . "'".mysql_real_escape_string($p_date)."','".$ac_type."',"
                . "'".$acc_nt."','".mysql_real_escape_string($_SESSION['company'])."')";
	$result2 = mysql_query($myqry2);			
	  $myqry3 = "INSERT INTO profit_loss(purchase_id,amount,date,acc_type,acc_name,company) VALUES"
                . "('".$sid."','".$t_amt."','".mysql_real_escape_string($p_date)."',"
                . "'".$ac_type."','".$acc_nt1."','".mysql_real_escape_string($_SESSION['company'])."')";
	$result3 = mysql_query($myqry3);	
        }
//$qry5t="select * from account_type where sno='".$_POST['acc_tt']."'";
//$rs5t = mysql_query($qry5t, $db) or die (mysql_error($db));
//$row5t = mysql_fetch_assoc($rs5t);
//			
//$myqry2 = "INSERT INTO profit_loss(purchase_id,amount,date,acc_type,acc_name,company) VALUES('".$_POST['id']."','".mysql_real_escape_string($_POST['samt'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($row5t['name'])."','".mysql_real_escape_string($_POST['acc_nt'])."','".mysql_real_escape_string($_SESSION['company'])."')";
//$result2 = mysql_query($myqry2);
		
//delete old data from purchase_pre
//$qry_pre_dlt="delete from purchase_pre where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$rowpurchase['vendor']."'";
//$exe_qry=mysql_query($qry_pre_dlt,$db) or die(mysql_error($db));
      
//insert new data into purchase_pre
//---------------Today Comments-------------
//$qry_pre_ins="select * from purchase_pre_tmp where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$rowpurchase['vendor']."'";
//$rs_pre_ins=mysql_query($qry_pre_ins,$db) or die(mysql_error($db));
//while($row_pre_ins=  mysql_fetch_array($rs_pre_ins))
//{
//$qry_purchase_pre="insert into purchase_pre(vendor,s_type,service,category,rate,unit,amt,tax_prsnt,tax_amt,maxid,session_id,company_id)values('".$row_pre_ins['vendor']."','".$row_pre_ins['s_type']."','".$row_pre_ins['service']."','".$row_pre_ins['category']."','".$row_pre_ins['rate']."','".$row_pre_ins['unit']."','".$row_pre_ins['amt']."','".$row_pre_ins['tax_prsnt']."','".$row_pre_ins['tax_amt']."','".$row_pre_ins['maxid']."','".$row_pre_ins['session_id']."','".$row_pre_ins['company_id']."')";
//$rs_purchase_pre=mysql_query($qry_purchase_pre, $db) or die (mysql_error($db));
//}		 


//inventory management
$qry_details="select * from purchase_inv_tmp where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$rowpurchase['vendor']."'";
$rs_details=mysql_query($qry_details,$db) or die(mysql_error($db));
while($row_details=mysql_fetch_array($rs_details))
{
if ($row_details['type']=='add')
{ 
 $qryinv="select * from products where product='".$row_details['service']."' and category='".$row_details['category']."' and company='".$_SESSION['company']."'";
			$rsinv = mysql_query($qryinv) or die (mysql_error($db));
			while($rowinv = mysql_fetch_assoc($rsinv))
			{
				$quantity = $rowinv['quantity'] + $row_details['unit'];
				$asset = $row_details['rate'] * $quantity;
				$query="update products set quantity='".$quantity."',price='".$row_details['rate']."', asset='".$asset."' where product='".$rowinv['product']."' and category='".$row_details['category']."' and company='".$_SESSION['company']."'";
				$rstran = mysql_query($query, $db) or die (mysql_error($db));		  
				
				if($rowinv['quantity']<0)
				{
					$balance = $row_details['unit'] + $rowinv['quantity'];
				}
				else {
					$balance = $row_details['unit'];
				}
				if($balance<0)
				{
						$balance = 0;
				}
				
				$query2="insert into products_trans (product_id,purchase_id,product,quantity,balance,price,asset,category,date, remark,company) "
                                        . "values ('".mysql_real_escape_string($rowinv['sno'])."','".$_REQUEST['id']."','".mysql_real_escape_string($rowinv['product'])."','".mysql_real_escape_string($row_details['unit'])."','".$balance."','".mysql_real_escape_string($row_details['rate'])."','".mysql_real_escape_string($row_details['amt'])."','".mysql_real_escape_string($row_details['category'])."','".mysql_real_escape_string($_POST['p_date'])."','".mysql_real_escape_string($_POST['remark'])."','".$_SESSION['company']."')";
			$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
                         //                        -----------Insert into Stock Trans Table---------------------
                         $query3="INSERT INTO `stock_trans` (`sno`,`remarks`,`price`, `cate_name`, `product_id`, `product_name`, `product_cr`, `product_dr`, `company`, `company_id`, `add_date`)"
                                . "VALUES (NULL,'Edit Purchase','".$row_details['rate']."','".$rowinv['category']."', '".$rowinv['sno']."', '".$rowinv['product']."','".$row_details['unit']."', '',  '".$_SESSION['company']."','".$_SESSION['company_id']."', CURRENT_TIMESTAMP);";
    $rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
//                        --------------------------------
			}
         }
         elseif ($row_details['type']=='delete')
         {
        $qryinv_trns1="select * from products_trans where purchase_id='".$_REQUEST['id']."' and product='".$row_details['service']."' and category='".$row_details['category']."' and quantity='".$row_details['unit']."' and price='".$row_details['rate']."'";
	$rsinv_trns1 = mysql_query($qryinv_trns1) or die (mysql_error($db));
	while($rowinv_trns1 = mysql_fetch_assoc($rsinv_trns1))
	{
            $query="update products set quantity=quantity-".$rowinv_trns1['quantity']." where product='".$rowinv_trns1['product']."' and category='".$rowinv_trns1['category']."' and company='".$_SESSION['company']."'";
            $rstrans = mysql_query($query, $db) or die (mysql_error($db));               
              //                        -----------Insert into Stock Trans Table---------------------
                          $query3="INSERT INTO `stock_trans` (`sno`,`remarks`,`price`, `cate_name`, `product_id`, `product_name`, `product_cr`, `product_dr`, `company`, `company_id`, `add_date`)"
                                . "VALUES (NULL,'Delete Purchase','".$rowinv_trns1['price']."','".$rowinv_trns1['category']."', '".$rowinv_trns1['product_id']."', '".$rowinv_trns1['product']."','', '".$rowinv_trns1['quantity']."',  '".$_SESSION['company']."','".$_SESSION['company_id']."', CURRENT_TIMESTAMP);";
    $rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
//                        --------------------------------                
        }
        
        $protransv="delete from products_trans where purchase_id='".$_REQUEST['id']."' and product='".$row_details['service']."' and category='".$row_details['category']."' and quantity='".$row_details['unit']."' and price='".$row_details['rate']."'";
        $proftransv = mysql_query($protransv, $db) or die (mysql_error($db));
		 
         }
         }

        //delete data from inventory temp table
        $qry_dlt="delete from purchase_inv_tmp where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$rowpurchase['vendor']."'";
        $rs_dlt=mysql_query($qry_dlt,$db) or die(mysql_error($db));

        if($rstrans)
        {
             visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Edit Purchase Bill/purchase edited successfully', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
            print'<script>alert ("This purchase edited successfully");window.location="purchase.php?p=1"</script>';   
        }
        else
        {
            visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Edit Purchase Bill/Please try again', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 
            print'<script>alert ("Please try again");</script>';   
        }

}

}
else{
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Edit Purchase Bill', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

}
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 



 ?>
 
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
				document.getElementById("service").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getcategory.php?q="+str,true);
        xmlhttp.send();
    }
}
function change_inv_type(sel='')
{
    if(sel==''){
        sel=$("#category");
    }
    var gst_type1=document.getElementById("s_type").value;  
    if(gst_type1 == 'Service')
    {
//        document.getElementById("hsn_ty66").innerHTML = 'SAC';
         $.get('get_product_cat.php', {types:'Service'}, function(result){
            $(sel).html(result);
        });
    }
    else{
//        document.getElementById("hsn_ty66").innerHTML ='HSN'; 
        $.get('get_product_cat.php', {types:'Product'}, function(result){
            $(sel).html(result);
        });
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
	
<link href="http://netdna.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">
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
            var txtFirstNumberValue = document.getElementById('modal_price').value;
            var txtSecondNumberValue = document.getElementById('tax_prsnt').value;
            var result = parseFloat(txtFirstNumberValue) + (parseFloat(txtFirstNumberValue) * parseFloat(txtSecondNumberValue)/100);
            if (!isNaN(result)) {
                document.getElementById('modal_tprice').value = result.toFixed(2);
            }
        }
</script>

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
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
            <li><a href="index.php"><i class="fa fa-home"></i>Account Manager</a></li>
            <li><a href="purchase.php">Manage Purchase Bills</a></li>
            <li class="active">Edit Purchase Bill</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Edit Purchase Bill</h1>
       </section>
        <!-- BEGIN TAB SECTION-->
   <!--      <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                 <li class="">
                      <a href="purchase_add.php">Purchase Bill</a>
                  </li>
                  <li class="active">
                      <a href="purchase.php?p=1">Manage Purchase Logs</a>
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
                          <i class="fa fa-gift"></i>Edit Purchase Bill
                        </div>
                      </div>
                      <div class="portlet-body form">
                      
						<!-- BEGIN FORM-->
                        <div class="form-body">
                            <div class="col-md-12">
    <form role="form" method="post" action="purchase_s.php?id=<?php echo $_GET['id'];?>&p=1">
			    			<div class="form-group col-md-3">
                                                    <label>Vendor Name</label> 
                                                    <input type="text" id=""  value="<?php echo $rowpurchase['vendor']; ?>" class="form-control" readonly="true">
                                                </div>
			    			<div class="form-group col-md-3">
                                                    <label>Invoice No</label> 
                                                    <input type="text"  value="<?php echo $rowpurchase['invoice']; ?>" class="form-control" readonly="true">
                                                </div>
			    			<div class="form-group col-md-3">
                                                    <label>Invoice Date</label> 
                                                    <input type="text"  value="<?php echo $rowpurchase['p_date']; ?>" class="form-control" readonly="true">
                                                </div>
			    			<div class="form-group col-md-3">
                                                    <label>GST Type</label> 
                                                    <input type="text"  value="<?php echo $gst_type ?>" class="form-control" readonly="true">
                                                </div>
												
												
												<div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Select Customer</label>
								<select name="customer" id="selected_cus" readonly class="form-control input-sm" onchange="get_order(this.value)">
								<option selected disabled>--Select Customer</option>
								<?php
								
			    $qrytra="select * from customer where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      while($rst = mysql_fetch_assoc($rstr))
      {
		  ?>
         <option value="<?php echo $rst['name']?>" <?php if($rowpurchase['customer'] == $rst['name']){echo 'selected';}?>><?php echo $rst['name']?></option>
		  <?php
      
      }
	  ?>
	  </select>
	  </div>
	  </div>
												
													<div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Select Ticket</label>
                                <select name="ticket_id" id="ticket_no" class="form-control input-sm">
                                </select>
                              </div>
                            </div>
							
							 <div class="col-md-3">
                                <div class="form-group">
                                 
                                  <label class="control-label">Select Account Name</label>
                                  <select name="acc_n" class="form-control input-sm" placeholder="Select Account Name" required>
                                      <option value="">-- Select Account Name --</option>
                                          <?php echo $acc_n ?>
                                  </select>
                                </div>
                              </div>
							
							<script>
function get_order()
{
    var pat2 = document.getElementById("selected_cus").value;

    if(pat2 !== '') {   // value hai tabhi call ho
        $.get('bank_trans_ticket_get.php', { customer_id: pat2 }, function(result){
            var data = JSON.parse(result);

            console.log(data['ticket']);

            $('#ticket_no').html(data['ticket']);
            $('#amc_no').html(data['amc']);
            $('#invoice_no').html(data['invoice']);
            $('#milestone').html(data['milestone']);
        });
    }
}

// 🔹 page refresh / load hote hi call
$(document).ready(function () {
    get_order();
});
</script>


									<div class="form-group col-md-3">
										<label>Purchase Type</label>
                                                                                <input type="hidden" name="invoice1" value="<?php echo $rowpurchase['invoice'];?>">
                                                                            <input type="hidden" name="p_date1" value="<?php echo $rowpurchase['p_date'];?>">
									<input type="hidden" name="userid" value="<?php echo $rowpurchase['vendor']; ?>">
									<input type="hidden" name="gst_type" value="<?php echo $rowpurchase['gst_type']; ?>">
                                                                                <select name="s_type" id="s_type" onchange="change_inv_type();" class="form-control input-sm" required><option value="">-- Select Purchase Type --</option>
										<option value="Product">Product</option>
										<option value="Service">Service</option>
									</select>
			    					</div>
								<div class="form-group col-md-3">
									<label>Select Category</label>
			    						<select name="category" id="category" class="form-control input-sm" onchange="showCategory(this.value)" required><option value="">-- Select Category --</option>
										<?php // echo $cat; ?>
										</select>
									
			    					</div>
								
								 <div class="form-group col-md-3">
										<div id="product1">
										<label>Select Product/Service</label>
										<select name="product" id="product" class="form-control input-sm" required><option value="">-- Select Product/Service --</option></select>
										
										</div>
										
			    					</div> 
									
									
							  
							  
								 <div class="form-group col-md-3">
										<div id="product1">
										<label>Description</label>
										 <textarea class="form-control" type="text" id="inv_description1" name="description" required placeholder="Write Description" style="height:30px"/><?php echo $po_row1['description'];?></textarea>
										</div>
										
			    					</div> 
        
									<div class="form-group col-md-3">
										<label>Total Units</label>
			    						<input type="number" step="0.01" name="unit" id="unit" class="form-control input-sm" autocomplete="off" placeholder="Total Units" onkeyup="add();divide();" required>
			    					</div>
									<div class="form-group col-md-3">
									<label>Rate(<?php echo $currency; ?>) per unit</label>
			    						<input type="number" step="0.0001" name="rate" id="rate" class="form-control input-sm" autocomplete="off" placeholder="Rate(INR) per unit" onkeyup="add();divide();" required>
			    					</div>
									
								
									
                                            <div class="form-group col-md-3">
										<label>Price</label>
                                     <input type="number" name="modal_price" id="modal_price" class="form-control input-sm" autocomplete="off" placeholder="Price" readonly="true" onkeyup="add();divide();" required>
			    					</div>
                                            <div class="form-group col-md-3">
										<label><?php if($gst_type!='') {echo $gst_type." %"; }else { echo "GST %";}?> </label>
			    						<input type="number" step="0.001" max="100" name="tax_prsnt" id="tax_prsnt" class="form-control input-sm" autocomplete="off" placeholder="%" onkeyup="add();divide();" required>
			    					</div>
									
							<div class="form-group col-md-3">
										<label>Total Price</label>
                                 <input type="number" name="modal_tprice" id="modal_tprice" class="form-control input-sm" autocomplete="off" placeholder="Total Price" onkeyup="add();divide();" readonly="true" required>
			    					</div>
							<div class="row">
							<div class="form-group col-xs-12 text-right">		    			
			    			
                                                <input type="submit" name="submit_pre" value="Add Product" class="btn blue no-border-radius">
                                                <input type="reset" name="reset" value="Reset" class="btn blue no-border-radius">
							</div>
									
								 
							</div>
			    		</form>
</div>	
<div class="col-md-12">
    <table style="width: 100%;">
     <?php               
 $total=0;
  $qry_pre="select * from purchase_pre where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$rowpurchase['vendor']."'";
//  $qry_pre="select * from purchase_pre where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$_POST['userid']."'";
$rs_pre=mysql_query($qry_pre) or die(mysql_error($db));
if($gst_type == 'IGST')
{
//    echo "Testtest";
  echo "<tr style='border-bottom:1px solid grey;'><th style='text-align:left;width:22%'>Product/Service</th>"
  
  ?>
  
  <th style='text-align:left;width:5%'>Ticket ID</th>
  <th style='text-align:left;width:20%'>Account Name</th>
  
  <?php
    echo "<th style='text-align:center;width:13%'>Description</th>
	<th style='text-align:center;width:13%'>Rate</th><th style='text-align:center;width:13%'>Unit</th>"
    . "<th style='text-align:center;width:18%'>Price</th><th style='text-align:center;width:10%'>IGST %</th>"
    . "<th style='text-align:center;width:14%'>IGST</th><th style='text-align:center;width:10%'>Delete</th></tr>";
   while($row_pre=mysql_fetch_array($rs_pre))
    { 
        $total +=$row_pre['amt'];
        $igst_amt +=$row_pre['igst_amt'];
        ?><form method='post' action='purchase_s.php?id=<?php echo $_GET['id'];?>&p=1'><?php
       
        echo "<tr style='border-bottom:1px solid grey;'><td style='text-align:left;'>".$row_pre['service']."</td>"
		. "<td style='text-align:center;'>".$row_pre['ticket_id']."</td>"
                . "<td style='text-align:center;'>".$row_pre['acc_n']."</td>"
                . "<td style='text-align:center;'>".$row_pre['description']."</td>"
                . "<td style='text-align:center;'>".$row_pre['rate']."</td>"
                . "<td style='text-align:center;'>".$row_pre['unit']."</td>"
                . "<td style='text-align:center;'>".$row_pre['amt']."</td>"
                . "<td style='text-align:center;'>".$row_pre['igst']."</td>"
                . "<td style='text-align:center;'>".$row_pre['igst_amt']."</td>" 
                . "<td>";
         ?>
         <input type="hidden" name="invoice1" value="<?php echo $rowpurchase['invoice'];?>">
        <input type="hidden" name="p_date1" value="<?php echo $rowpurchase['p_date'];?>">
        <input type="hidden" name="userid" value="<?php echo $rowpurchase['vendor']; ?>">
        <input type="hidden" name="gst_type" value="<?php echo $rowpurchase['gst_type']; ?>"> 
        <?php
                echo "<input type='hidden' name='dlt_id' value=".$row_pre['sno']." /><input type='submit' name='dlt_trans' value='Delete' /></td>"
                . "</tr></form>";
   }
    echo "<tr><td colspan='3'>Total</td><td style='text-align:center;'>".$total."</td><td>&nbsp;</td>"
        . "<td style='text-align:center;'>".$igst_amt."</td>" 
        . "<td>&nbsp;</td>" 
        . "</tr>";
       $net_pay = $igst_amt+$total;
       echo "<tr><td colspan='6' stye='text-align:right'><b>Total Amount After Tax</b></td>"
               . "<td style='text-align:center;'>".$net_pay."</td>" 
               . "</tr>";
  
}
elseif($gst_type == 'UTGST'){
    echo "<tr style='border-bottom:1px solid grey;'><th style='text-align:left;width:22%'>Product/Service</th>"
	 ?>
  
<th style='text-align:left;width:5%'>Ticket ID</th>
<th style='text-align:left;width:20%'>Account Name</th>
  
  <?php
    echo "<th style='text-align:center;width:13%'>Description</th><th style='text-align:center;width:13%'>Rate</th><th style='text-align:center;width:13%'>Unit</th>"
    . "<th style='text-align:center;width:18%'>Price</th><th style='text-align:center;width:10%'>UTGST %</th>"
    . "<th style='text-align:center;width:14%'>UTGST</th><th style='text-align:center;width:10%'>Delete</th></tr>";
    while($row_pre=mysql_fetch_array($rs_pre))
    { 
         $total +=$row_pre['amt'];
          $utgst_amt +=$row_pre['utgst_amt'];
       ?><form method='post' action='purchase_s.php?id=<?php echo $_GET['id'];?>&p=1'><?php
       echo "<tr style='border-bottom:1px solid grey;'><td style='text-align:left;'>".$row_pre['service']."</td>"
	   . "<td style='text-align:center;'>".$row_pre['ticket_id']."</td>"
	    . "<td style='text-align:center;'>".$row_pre['acc_n']."</td>"
                . "<td style='text-align:center;'>".$row_pre['description']."</td>"
                . "<td style='text-align:center;'>".$row_pre['rate']."</td>"
                . "<td style='text-align:center;'>".$row_pre['unit']."</td>"
                . "<td style='text-align:center;'>".$row_pre['amt']."</td>"
                . "<td style='text-align:center;'>".$row_pre['utgst']."</td>"
                . "<td style='text-align:center;'>".$row_pre['utgst_amt']."</td>" 
                 . "<td>";
         ?>
        <input type="hidden" name="invoice1" value="<?php echo $rowpurchase['invoice'];?>">
        <input type="hidden" name="p_date1" value="<?php echo $rowpurchase['p_date'];?>">
        <input type="hidden" name="userid" value="<?php echo $rowpurchase['vendor']; ?>">
        <input type="hidden" name="gst_type" value="<?php echo $rowpurchase['gst_type']; ?>"> 
        <?php
                echo ""
                        . "<input type='hidden' name='dlt_id' value=".$row_pre['sno']." />"
                        . "<input type='submit' name='dlt_trans' value='Delete' /></td>"
                . "</tr></form>";
    }
     echo "<tr><td colspan='3'>Total</td><td style='text-align:center;'>".$total."</td><td>&nbsp;</td>"
               . "<td style='text-align:center;'>".$utgst_amt."</td>"
               . "<td>&nbsp;</td>" 
               . "</tr>";
      $net_pay = $utgst_amt+$total;
       echo "<tr><td colspan='6' style='text-align:right;'><b>Total Amount After Tax</b></td>"
               . "<td style='text-align:center;'>".$net_pay."</td>" 
               . "</tr>";
}
else{    
 echo "<tr style='border-bottom:1px solid grey;'><th style='text-align:left;width:20%'>Product/Service</th>"
 
  ?>
  <th style='text-align:left;width:5%'>Ticket ID</th>
  <th style='text-align:left;width:20%'>Account Name</th>
  <?php
  
    echo "<th style='text-align:center;width:10%'>Description</th><th style='text-align:center;width:10%'>Rate</th><th style='text-align:center;width:10%'>Unit</th>"
    . "<th style='text-align:center;width:10%'>Price</th><th style='text-align:center;width:10%'>CGST %</th>"
    . "<th style='text-align:center;width:10%'>CGST</th><th style='text-align:center;width:10%'>SGST %</th>"
    . "<th style='text-align:center;width:10%'>SGST</th>"
    . "<th style='text-align:center;width:10%'>Delete</th></tr>";   
        while($row_pre=mysql_fetch_array($rs_pre))
       { 
            $total +=$row_pre['amt'];
            $cgst_amt +=$row_pre['cgst_amt'];
            $sgst_amt +=$row_pre['sgst_amt'];
           ?><form method='post' action='purchase_s.php?id=<?php echo $_GET['id'];?>&p=1'><?php
           echo"<tr style='border-bottom:1px solid grey;'><td style='text-align:left;'>".$row_pre['service']."</td>"
		   . "<td style='text-align:center;'>".$row_pre['ticket_id']."</td>"
		    . "<td style='text-align:center;'>".$row_pre['acc_n']."</td>"
                   . "<td style='text-align:center;'>".$row_pre['description']."</td>"
                   . "<td style='text-align:center;'>".$row_pre['rate']."</td>"
                   . "<td style='text-align:center;'>".$row_pre['unit']."</td>"
                   . "<td style='text-align:center;'>".$row_pre['amt']."</td>"
                   . "<td style='text-align:center;'>".$row_pre['cgst']."</td>"
                   . "<td style='text-align:center;'>".$row_pre['cgst_amt']."</td>"
                   . "<td style='text-align:center;'>".$row_pre['sgst']."</td>"
                   . "<td style='text-align:center;'>".$row_pre['sgst_amt']."</td>"
                    . "<td>";
         ?>
          <input type="hidden" name="invoice1" value="<?php echo $rowpurchase['invoice'];?>">
        <input type="hidden" name="p_date1" value="<?php echo $rowpurchase['p_date'];?>">
        <input type="hidden" name="userid" value="<?php echo $rowpurchase['vendor']; ?>">
        <input type="hidden" name="gst_type" value="<?php echo $rowpurchase['gst_type']; ?>"> 
        <?php
                echo "<input type='hidden' name='dlt_id' value=".$row_pre['sno']." /><input type='submit' name='dlt_trans' value='Delete' /></td>"
                . "</tr></form>";
       }
       echo "<tr><td colspan='3'>Total</td><td style='text-align:center;'>".$total."</td><td>&nbsp;</td>"
               . "<td style='text-align:center;'>".$cgst_amt."</td>"
               . "<td>&nbsp;</td>"
               . "<td style='text-align:center;'>".$sgst_amt."</td>"
               . "<td>&nbsp;</td>" 
               . "</tr>";
       $net_pay = $sgst_amt+$cgst_amt+$total;
       echo "<tr><td colspan='8' style='text-align:right;'><b>Total Amount After Tax</b></td>"
               . "<td style='text-align:center;'>".$net_pay."</td>" 
               . "</tr>";
}



?>
</table>   
</div>
                              <form role="form" method="post" action="purchase_s.php?id=<?php echo $_GET['id'];?>&p=1" class="horizontal-form">
                          
                             
                        <div class="row">
                            <div class="col-md-12">
                              <div class="form-group">
                                  <label>&nbsp;</label>
                                  <div class="col-md-6">
                              <div class="form-group">
                                <label>Remarks:</label>
                                <input type="text" name="remark" class="form-control" value="<?php echo $rowpurchase['remark']; ?>" >
                              </div>
                            </div>
                              </div>
                            </div>
                            </div>
                            <div class="form-actions">
                                <div style="    text-align: right;">
                                    <?php
                                        $qry_amt="select sum(amt) as amt from purchase_pre where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$rowpurchase['vendor']."'";
                                        $rs_amt=mysql_query($qry_amt,$db) or die(mysql_error($db));
                                        $row_amt=mysql_fetch_array($rs_amt);
                                        $total_amt=$row_amt['amt'];
                                       ?>
                            <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>">
                                <input type="hidden" name="amt" value="<?php echo $total_amt; ?>">
                                <?php
                                    if($gst_type =='IGST')
                                    {
                                      $qry_tax_amt="select sum(igst_amt) as tax_amt from purchase_pre where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$rowpurchase['vendor']."'";
                                    }
                                    elseif($gst_type=='UTGST')
                                    {
                                      $qry_tax_amt="select sum(utgst_amt) as tax_amt from purchase_pre where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$rowpurchase['vendor']."'";
                                    }
                                    else{
                                        $qry_tax_amt="select sum(cgst_amt)+sum(sgst_amt) as tax_amt from purchase_pre where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$rowpurchase['vendor']."'";
                                    }

                                     $rs_tax_amt=mysql_query($qry_tax_amt,$db) or die(mysql_error($db));
                                     $row_tax_amt=mysql_fetch_array($rs_tax_amt);
                                     $total_tax_amt=$row_tax_amt['tax_amt'];
                                    ?>
                                <input type="hidden" name="samt" value="<?php echo $total_tax_amt; ?>">
                                <input type="hidden" name="price" value="<?php echo $total_tax_amt+$total_amt; ?>">
                                <!--<input type="hidden" name="remark" value="">-->
                                <input type="hidden" name="gst_type" value="<?php echo $gst_type; ?>">
                                <input type="hidden" name="userid" value="<?php echo $rowpurchase['vendor']; ?>">
                                <input type="hidden" name="invoice" value="<?php echo $_POST['invoice1'];?>">
                                <input type="hidden" name="p_date" value="<?php echo $_POST['p_date1'];?>">
							 <button type="submit" name="submit" class="btn blue no-border-radius">Update Purchase</button>
                                <button type="reset" class="btn default no-border-radius">Reset</button>
                                </div>
                                
                             
                            </div>
                             </form>
                          </div>
                       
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
test_skill();
</script> 
<?php
} //end of check login if condition
?>