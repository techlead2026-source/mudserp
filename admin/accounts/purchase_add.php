<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/ Purchase Bill Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
	
             $ar_in = array("14,15");
    $qryacc_n="select * from account_name WHERE type in('14','15')";
      $rsacc_n = mysql_query($qryacc_n,$db) or die (mysql_error($db));
      $acc_n='';
        while($rowacc_n = mysql_fetch_assoc($rsacc_n))
        {
        $acc_n.='<option title="'.$rowacc_n['tooltip'].'" value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
      }	
	  
         if(!isset($_POST['userid']))
		{
		$_POST['userid']='';
		}
        
//*****add new vendor form modal starts
//*****Added on 10-Oct-2015 by Deepak Jangir
if (isset($_POST['submit_venAdd']))
         {
$queryck="select * from vendor where userid= '".mysql_real_escape_string($_POST['userid1'])."' and company='".$_SESSION['company']."'";
$rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
$num=  mysql_num_rows($rstrans);

if ($num==0 && $_POST['userid1']!='' && $_POST['userid1']!=' ')
{
$query1="insert into vendor (name,userid,contact,email,company,company_id) 
	values ('".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['userid1'])."',
		'".mysql_real_escape_string($_POST['contact'])."' ,'".mysql_real_escape_string($_POST['email'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
print'<script>alert ("Vendor added successfully.");</script>';  
}
else
{
print'<script>alert ("this Vendor is already exists");</script>';   
}
}
//*****add new vendor form modal ends
//---------------------Start Insert Vender Code----------------------
 if (isset($_POST['new_vendor']))
                {
                $queryck="select * from vendor where name= '".mysql_real_escape_string($_POST['ename'])."' and company_id='".$_SESSION['company_id']."'";
                $rstrans = $conn->query($queryck);
                $num=  $rstrans->num_rows;

                if ($num==0 && $_POST['ename']!='' && $_POST['ename']!=' ')
                {	 

                         $qry_email="select * from vendor where email='".$_POST['e_email']."'";
                        $rs_email=$conn->query($qry_email);
                         $num_email=$rs_email->num_rows;
                        if($num_email==0)
                        {

                          $query1="insert into vendor (name,userid,contact,email,gst,
                            tin,pan,company,company_id) 
                        values ('".mysql_real_escape_string($_POST['ename'])."','".mysql_real_escape_string($_POST['name'])."',
                                '".mysql_real_escape_string($_POST['phone'])."' ,'".mysql_real_escape_string($_POST['e_email'])."' ,"
                            . "'".mysql_real_escape_string($_POST['gst_no'])."' ,'".mysql_real_escape_string($_POST['tin_no'])."' ,"
                                . "'".mysql_real_escape_string($_POST['pan_no'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";

                                        $conn->query($query1);
                                visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Customers/Add Vendor/Vendor Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
//                                print "Vendor successfully added"; 
                                print'<script>alert ("Vendor successfully added");window.location="purchase_add.php?p=1";</script>';  
                        }
                        else
                        {                               
                            print'<script>alert ("This email is already exists, use another email");window.location="purchase_add.php?p=1";</script>';  
//                            print "This email is already exists, use another email.";  
                        }	
                }
                else
                {
//                        print "Vendor already exists"; 
                        print'<script>alert ("Vendor already exists");window.location="purchase_add.php";</script>'; 
                }    
                }
//---------------------End Insert Vender Code----------------------
      $gst_type =$_POST['gst_type'];               
      $invoice1 =$_POST['invoice1'];               
      $p_date1 =$_POST['p_date1'];               
                
      $qryacc_t="select * from account_type";
      $rsacc_t = mysql_query($qryacc_t) or die (mysql_error($db));
      $acc_t='';
	  while($rowacc_t = mysql_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option value="'.$rowacc_t['sno'].'">'.$rowacc_t['name'].'</option>';
	  }
		 
		 
//	  $qrycat="select * from pr_category where company='".$_SESSION['company']."'";
//      $rscat = mysql_query($qrycat) or die (mysql_error($db));
//      $cat='';
//	  while($rowcat = mysql_fetch_assoc($rscat))
//      {
//          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
//	  }
		 
		$qrypro="select distinct product from products where company='".$_SESSION['company']."' order by product";
      $rspro = mysql_query($qrypro) or die (mysql_error($db));
      $pro='';
	  while($rst = mysql_fetch_assoc($rspro))
      {
          $pro.='<option value="'.$rst['product'].'">'.$rst['product'].'</option>';
	  }
		 
		 
	$qrytra="select distinct service from services where company='".$_SESSION['company']."' order by service";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $ser='';
	  while($rst = mysql_fetch_assoc($rstr))
      {
          $ser.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
	  }
	  

// ===== vendor here--

    $qrytra="select * from employee where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $ven='';
    $ecode='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $ven.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
      $ecode.='<option value="'.$rst['eid'].'">'.$rst['eid'].'</option>';
      }
    

    

    /*
    $qrytra="select * from vendor where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      while($rst = mysql_fetch_assoc($rstr))
      {
          $employee.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
      
      }
  */


	  $qrytra="select * from vendor where company='".$_SESSION['company']."' order by name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
	  $id='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $ven.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
      }

// ===== vendor #end


	  $qrytra="select * from bank where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
	  
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';		  
      }
	
      
     //****** Popup box submission code start
	$session_id=session_id();
	$qry_maxid="select max(sno) as maxid from purchase";
	$rs_maxid=mysql_query($qry_maxid, $db) or die(mysql_error($db));
	$row_maxid=mysql_fetch_array($rs_maxid);
	$maxid=$row_maxid['maxid'];
//	echo $_POST['gst_type'];
	 if (isset($_POST['submit_pre']))
         {
			$description=$_POST['description'];
			$amt=$_POST['unit']*$_POST['rate'];
                        $tax_amt=$_POST['unit']*$_POST['rate']*$_POST['tax_prsnt']/100; 
                      
                        if($gst_type == 'IGST')
                        {
                            $qry_sales_pre="insert into purchase_pre(description,vendor,s_type,service,category,rate,unit,amt,igst,igst_amt,maxid,session_id,company_id,ticket_id,customer,acc_n)values('".$description."','".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['s_type'])."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['unit'])."','".$amt."','".$_POST['tax_prsnt']."','".$tax_amt."','".$maxid."','".$session_id."','".mysql_real_escape_string($_SESSION['company_id'])."','".mysql_real_escape_string($_POST['ticket_id'])."','".mysql_real_escape_string($_POST['customer'])."','".$_POST['acc_n']."')";
                            $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));

                            $qry_sales_pre_tmp="insert into purchase_pre_tmp(description,vendor,s_type,service,category,rate,unit,amt,igst,igst_amt,maxid,session_id,company_id,acc_n)values('".$description."','".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['s_type'])."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['unit'])."','".$amt."','".$_POST['tax_prsnt']."','".$tax_amt."','".$maxid."','".$session_id."','".mysql_real_escape_string($_SESSION['company_id'])."','".$_POST['acc_n']."')";
                            $rs_sales_pre_tmp=mysql_query($qry_sales_pre_tmp, $db) or die (mysql_error($db));
                        }
                        elseif($gst_type == 'UTGST'){
                            $qry_sales_pre="insert into purchase_pre(description,vendor,s_type,service,category,rate,unit,amt,utgst,utgst_amt,maxid,session_id,company_id,ticket_id,customer,acc_n)values('".$description."','".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['s_type'])."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['unit'])."','".$amt."','".$_POST['tax_prsnt']."','".$tax_amt."','".$maxid."','".$session_id."','".mysql_real_escape_string($_SESSION['company_id'])."','".mysql_real_escape_string($_POST['ticket_id'])."','".mysql_real_escape_string($_POST['customer'])."','".$_POST['acc_n']."')";
                            $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));

                            $qry_sales_pre_tmp="insert into purchase_pre_tmp(description,vendor,s_type,service,category,rate,unit,amt,utgst,utgst_amt,maxid,session_id,company_id,acc_n)values('".$description."','".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['s_type'])."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['unit'])."','".$amt."','".$_POST['tax_prsnt']."','".$tax_amt."','".$maxid."','".$session_id."','".mysql_real_escape_string($_SESSION['company_id'])."','".$_POST['acc_n']."')";
                            $rs_sales_pre_tmp=mysql_query($qry_sales_pre_tmp, $db) or die (mysql_error($db));
                        }
                        else{
//                            $amt=$_POST['unit']*$_POST['rate'];
//                            $amt=$amt/2;
                            $tax_amt=$tax_amt/2; 
                            $tax_prsnt = $_POST['tax_prsnt']/2;
                            $qry_sales_pre="insert into purchase_pre(description,vendor,s_type,service,category,rate,unit,amt,cgst,cgst_amt,sgst,sgst_amt,maxid,session_id,company_id,ticket_id,customer,acc_n)values('".$description."','".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['s_type'])."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['unit'])."','".$amt."','".$tax_prsnt."','".$tax_amt."','".$tax_prsnt."','".$tax_amt."','".$maxid."','".$session_id."','".mysql_real_escape_string($_SESSION['company_id'])."','".mysql_real_escape_string($_POST['ticket_id'])."','".mysql_real_escape_string($_POST['customer'])."','".$_POST['acc_n']."')";
                            $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
                            $qry_sales_pre_tmp="insert into purchase_pre_tmp(description,vendor,s_type,service,category,rate,unit,amt,cgst,cgst_amt,sgst,sgst_amt,maxid,session_id,company_id,acc_n)values('".$description."','".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['s_type'])."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['unit'])."','".$amt."','".$tax_prsnt."','".$tax_amt."','".$tax_prsnt."','".$tax_amt."','".$maxid."','".$session_id."','".mysql_real_escape_string($_SESSION['company_id'])."','".$_POST['acc_n']."')";
                            $rs_sales_pre_tmp=mysql_query($qry_sales_pre_tmp, $db) or die (mysql_error($db));
                            
//                            $qry_sales_pre="insert into purchase_pre(vendor,s_type,service,category,rate,unit,amt,sgst,sgst_amt,maxid,session_id,company_id)values('".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['s_type'])."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['unit'])."','".$amt."','".$tax_prsnt."','".$tax_amt."','".$maxid."','".$session_id."','".mysql_real_escape_string($_SESSION['company_id'])."')";
//                            $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
//                            $qry_sales_pre_tmp="insert into purchase_pre_tmp(vendor,s_type,service,category,rate,unit,amt,sgst,sgst_amt,maxid,session_id,company_id)values('".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['s_type'])."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['rate'])."','".mysql_real_escape_string($_POST['unit'])."','".$amt."','".$tax_prsnt."','".$tax_amt."','".$maxid."','".$session_id."','".mysql_real_escape_string($_SESSION['company_id'])."')";
//                            $rs_sales_pre_tmp=mysql_query($qry_sales_pre_tmp, $db) or die (mysql_error($db));
                        }  
//                        print'<script>window.location="purchase_add.php?p=1";</script>';  
		}
	//****** Popup box submission code end
       
                
       //****** Popup box delete row code start
	if (isset($_POST['dlt_trans']))
         {
	$qry_dlt="delete from purchase_pre where sno='".$_POST['dlt_id']."'";
	$rs_dlt=mysql_query($qry_dlt, $db) or die (mysql_error($db));
		}
	//****** Popup box delete row code end
                
                
        if (isset($_POST['submit']))
         {
		$p_date = date('Y-m-d',strtotime($_POST['p_date']));
		
		           
            //check no of rows for this transaction in purchase_pre table
			$qry_num="select count(*) as num_row from purchase_pre where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$_POST['userid']."'";
			 $rs_num=mysql_query($qry_num,$db) or die(mysql_error($db));
			 $row_num=mysql_fetch_array($rs_num);
			 $num_row=$row_num['num_row'];
			 
			 //if no of row is zero, give alert for adding transactions
			 if($num_row==0)
			 {
				  print'<script>alert ("You did not added any Service/Product");';
//                             . 'window.location="purchase_add.php?p=1";</script>';  
			 }
			 elseif($num_row==1)
			 {
			 $qry_details="select * from purchase_pre where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$_POST['userid']."'";
			 $rs_details=mysql_query($qry_details,$db) or die(mysql_error($db));
			 $row_details=mysql_fetch_array($rs_details); 
			 
			 $s_type=$row_details['s_type'];
			 $customer=$row_details['customer'];
			 $service=$row_details['service'];
			 $rate=$row_details['rate'];
			 $unit=$row_details['unit'];
                         $tax_prsnt=$row_details['tax_prsnt'];
                         $samt=$row_details['tax_amt'];
			 $category=$row_details['category'];
			 }
			 elseif($num_row>1)
			 {
				 $customer=$row_details['customer'];
				$s_type='Multiple';
				$service='Multiple';
				$rate='Multiple';
				$unit='Multiple';
                                $tax_prsnt='Multiple';
                                $tax_amt='Multiple';
				$category='Multiple';
			 }
            
           if($num_row!=0)
		 {
 $query1="insert into purchase (vendor,s_type,gst_type,service,invoice,p_date,rate,unit,amt,discount,percent,samt,total,od,status,remark,company,category,maxid,session_id,customer) 
	values ('".mysql_real_escape_string($_POST['userid'])."','".$s_type."','".$_POST['gst_type']."','".$service."','".mysql_real_escape_string($_POST['invoice'])."',
		'".mysql_real_escape_string($p_date)."','".$rate."','".$unit."','".mysql_real_escape_string($_POST['amt'])."','".mysql_real_escape_string($_POST['inv_dis'])."','".$tax_prsnt."','".mysql_real_escape_string($_POST['samt'])."','".mysql_real_escape_string($_POST['price'])."','".mysql_real_escape_string($_POST['price'])."',
		'Pending' ,'".mysql_real_escape_string($_POST['remark'])."','".mysql_real_escape_string($_SESSION['company'])."','".$category."','".$maxid."','".$session_id."','".mysql_real_escape_string($customer)."')";
		$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
			 
$qrytrans3p="select max(sno) as sid from purchase where company='".$_SESSION['company']."'";
$result3p=  mysql_query($qrytrans3p);	
while($row3p = mysql_fetch_array($result3p)){
  $sid = $row3p['sid'];
}

// Insert Into Ledger --------
$sqlLedger = "INSERT INTO `tbl_ledger`(`ref_ids`, `ref_type`, `name`, `date_sdate`, `mode_invoice`, `ref_no`, `credit`, `debit_payable`, `account_for_remark`, `crdr_cstname`, `company_id`, `company`,`customer`) 
VALUES ('".$sid."','Purchase','".$s_type."','".$p_date."','Purchase','".mysql_real_escape_string($_POST['invoice'])."', '".mysql_real_escape_string($_POST['price'])."', '0', '" . mysql_real_escape_string($_POST['remark']) . "','" . mysql_real_escape_string($_POST['userid']) . "','" . $_SESSION['company_id'] . "','" . $_SESSION['company'] . "','".mysql_real_escape_string($customer)."')";
$sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
// Insert Into Ledger #END ----


  $myqry = "INSERT INTO profit_loss(purchase_id,amount,date,acc_type,acc_name,company) "
              . "VALUES('".$sid."','".mysql_real_escape_string($_POST['amt'])."',"
              . "'".mysql_real_escape_string($p_date)."',"
              . "'Purchase','','".mysql_real_escape_string($_SESSION['company'])."')";
	$result = mysql_query($myqry);
//$qry5p="select * from account_type where sno='".$_POST['acc_t']."'";
//      $rs5p = mysql_query($qry5p, $db) or die (mysql_error($db));
//      $row5p = mysql_fetch_assoc($rs5p);
//	
//      $myqry = "INSERT INTO profit_loss(purchase_id,amount,date,acc_type,acc_name,company) VALUES('".$sid."','".mysql_real_escape_string($_POST['amt'])."','".mysql_real_escape_string($p_date)."','".mysql_real_escape_string($row5p['name'])."','".mysql_real_escape_string($_POST['acc_n'])."','".mysql_real_escape_string($_SESSION['company'])."')";
//	$result = mysql_query($myqry);
			
//$qry5d="select * from account_type where sno='".$_POST['acc_td']."'";
//      $rs5d = mysql_query($qry5d, $db) or die (mysql_error($db));
//      $row5d = mysql_fetch_assoc($rs5d);
//			
//	$myqry1 = "INSERT INTO profit_loss(purchase_id,amount,date,acc_type,acc_name,company) VALUES('".$sid."','".mysql_real_escape_string($_POST['inv_dis'])."','".mysql_real_escape_string($p_date)."','".mysql_real_escape_string($row5d['name'])."','".mysql_real_escape_string($_POST['acc_nd'])."','".mysql_real_escape_string($_SESSION['company'])."')";
//	$result1 = mysql_query($myqry1);

//$qry5t="select * from account_type where sno='".$_POST['acc_tt']."'";
//      $rs5t = mysql_query($qry5t, $db) or die (mysql_error($db));
//      $row5t = mysql_fetch_assoc($rs5t);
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
	
		
			
	
        //inventory calculation if Product
        
        $qry_details="select * from purchase_pre where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$_POST['userid']."'";
		$rs_details=mysql_query($qry_details,$db) or die(mysql_error($db));
		while($row_details=mysql_fetch_array($rs_details))
		{
		 if ($row_details['s_type']=='Product')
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
                                         . "values ('".mysql_real_escape_string($rowinv['sno'])."','".$sid."','".mysql_real_escape_string($rowinv['product'])."','".mysql_real_escape_string($row_details['unit'])."','".$balance."','".mysql_real_escape_string($row_details['rate'])."','".mysql_real_escape_string($row_details['amt'])."','".mysql_real_escape_string($row_details['category'])."','".mysql_real_escape_string($p_date)."','".mysql_real_escape_string($_POST['remark'])."','".$_SESSION['company']."')";
			$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
                        //                        -----------Insert into Stock Trans Table---------------------
                         $query3="INSERT INTO `stock_trans` (`sno`,`remarks`,`price`, `cate_name`, `product_id`, `product_name`, `product_cr`, `product_dr`, `company`, `company_id`, `add_date`)"
                                . "VALUES (NULL,'Purchase','".$row_details['rate']."','".$row_details['category']."', '".$rowinv['sno']."', '".$rowinv['product']."','".$row_details['unit']."', '',  '".$_SESSION['company']."','".$_SESSION['company_id']."', CURRENT_TIMESTAMP);";
    $rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
//                        --------------------------------
			} 
                        
                        }
                    }
		 }


if($rstrans)
{
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Purchase Bill/Purchase Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

    print'<script>alert ("This Purchase added successfully");window.location="purchase.php?p=1";</script>';  
 
}
else
{
    print'<script>
        alert ("Please try again");
</script>';   
}}

		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 



 ?>
<!----------------------- Start : Your page Content ----------------------->
<script>
$(function() {
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#p_date').datepick();
});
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
//				document.getElementById("service").innerHTML = xmlhttp.responseText;
            }
        }
//        xmlhttp.open("GET","get_product_cat.php?type="+cat_type+"q="+str,true);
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
function change_gst_status()
{
    var gst_type=document.getElementById("gst_type").value;  
     document.getElementById("gst_type22").innerHTML = gst_type+' %'; 
     document.getElementById("gst_type221").innerHTML = 'Net '+gst_type; 
//    var status_data = document.getElementById("gst_type").value;
//    alert('test'+gst_type);
}
</script>


      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="index.php"><i class="fa fa-pencil"></i>Accounting & Finance</a></li>
                <li><a href="purchase.php">Manage Purchase Bills</a></li>
                <li class="active">Add Purchase Bill</li>
         </ol>
        </section>
        <section class="content-header">
          <h1>Add Purchase Bill</h1>
        </section>
        <!-- BEGIN TAB SECTION-->
     <!---   <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                   <li class="active">
                      <a href="purchase_add.php">Add Purchase Bill</a>
                  </li>
                  <li class="">
                      <a href="purchase.php?p=1">Manage Purchase Bills</a>
                  </li>
                            
                </ul>
              </div>
            </div>
          </div>
        </section> -->
        <!--END TAB SECTION-->
        <!---------------------------------------Start Add New Vendor--------------------------->
        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
 <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header cus-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                      <h4 class="modal-title" id="myModalLabel">Register New Vendor </h4>
                    </div>
                    <div class="modal-body mart15">
                       <form class="form-horizontal" action="purchase_add.php" method="post"><!----------- STARTS : ADD VENDOR FORM ----------->
                        <div class="form-body">
                          <div class="form-group">
                                <div class="col-md-6">
                                  <label class="col-md-12 text-left">Vendor Enterprise Name</label>
                                    <div class="col-md-12">
                                      <div class="input-group padr20">
                                        <span class="input-group-addon input-circle-left">
                                          <i class="fa fa-building"></i>
                                        </span>
                                          <input  type="text" class="form-control input-circle-right" name="ename" placeholder="Vendor Enterprise Name" required>
                                        <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 25px; top: 5px;" id="span_name"></span><!---Alredy exists  ! -->
                                      </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="col-md-12 text-left">Contact Person Name</label>
                                    <div class="col-md-12">
                                      <div class="input-group padr20">
                                        <span class="input-group-addon input-circle-left">
                                        <i class="fa fa-user"></i>
                                        </span>
                                        <input class="form-control input-circle-right" name="name" type="text" placeholder="Contact Person Name" required>
                                                                        <span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_userid"></span>
                                      </div>
                                    </div>
                                </div>
                            
                          </div>
                          <div class="form-group">
                              <div class="col-md-6">
                                   <label class="col-md-12 text-left">Mobile No</label>
                                    <div class="col-md-12">
                                      <div class="input-group padr20">
                                        <span class="input-group-addon input-circle-left">
                                        <i class="fa fa-mobile"></i>
                                        </span>
                                        <input class="form-control input-circle-right" name="phone" type="number" pattern="{0-9}" placeholder="Enter Mobile No.." min="7000000000" max="9999999999" required>
                                      </div>
                                    </div>
                              </div>
                              <div class="col-md-6">                                   
                                    <label class="col-md-12 text-left">Email Address</label>
                                    <div class="col-md-12">
                                      <div class="input-group padr20">
                                        <span class="input-group-addon input-circle-left">
                                        <i class="fa fa-envelope"></i>
                                        </span>
                                          <input class="form-control input-circle-right" name="e_email" type="email" placeholder="Enter Email Address.." required>
                                        <span style="display:none;font-weight:bold; position:absolute;color: white;border-radius:12px;position: absolute;font-size: 12px;background-color:grey;z-index: 17;  right: 25px; top: 5px;padding:4px;" id="span_email"></span>
                                      </div>
                                    </div>
                              </div>
                          </div>
                          <div class="form-group">
                              <div class="col-md-6">
                                   <label class="col-md-12 text-left">GSTIN No</label>
                                    <div class="col-md-12">
                                      <div class="input-group padr20">
                                        <span class="input-group-addon input-circle-left">
                                        <i class="fa fa-shield"></i>
                                        </span>
                                          <input class="form-control input-circle-right" type="text" name="gst_no" placeholder="GSTIN No" required>
                                      </div>
                                    </div>
                              </div>
                              <div class="col-md-6">
                                   <label class="col-md-12 text-left">PAN No</label>
                                    <div class="col-md-12">
                                      <div class="input-group padr20">
                                        <span class="input-group-addon input-circle-left">
                                        <i class="fa fa-shield"></i>
                                        </span>
                                          <input class="form-control input-circle-right" type="text" name="pan_no" placeholder="PAN No" required>
                                      </div>
                                    </div>
                              </div>
                              
                          </div>
                        <div class="form-group">
                            <div class="col-md-6">
                                <label class="col-md-12 text-left">State Code</label>
                                 <div class="col-md-12">
                                   <div class="input-group padr20">
                                     <span class="input-group-addon input-circle-left">
                                     <i class="fa fa-shield"></i>
                                     </span>
                                    <input class="form-control input-circle-right" type="text" name="tin_no" placeholder="State Code" required>
                                   </div>
                                 </div>
                           </div>
                        </div>
                          <div class="form-group mart30">
                            <div class="form-action">
                              <div class="col-md-offset-2 col-md-9">
                                  <input type="submit" class="btn btn-circle blue"  name="new_vendor" value="Register" />
                                <!--<input type="button" class="btn btn-circle blue" value="Register" onclick="formValidJson()" />-->
								<input type="reset" id="reset" class="btn btn-circle default">
                              </div>
                            </div>
                          </div>
                        </div>
                      </form><!----------- ENDS : ADD VENDOR FORM ----------->
                    </div>
                  </div>
                </div>
        </div>
                
        <!---------------------------------------End Add New Vendor--------------------------->
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Add Product/Service Details
                        </div>
                      </div>
                      <div class="portlet-body form">
                        
						<!-- BEGIN FORM-->
                        <!--<form method="post" action="purchase_add.php?p=1" class="horizontal-form">-->
                          <div class="form-body">
                              <div class="row" style="">
                                
						            <div class="row">
									<?php
									if($_POST['userid']=='')
									{
									?>
  <div class="col-md-12">
      <form role="form" method="post" action="purchase_add.php?p=1">
          <div class="col-md-3">
              <div class="form-group">
                  <select name="userid" id="userid" class="form-control" placeholder="Vendor Name" style="height:35px;" required><option value="">-- Select Vendor From List --</option><?php echo $ven ?></select>
              </div>
</div>
          <div class="form-group col-md-1">
              <div class="input-group " data-toggle="modal" data-target="#myModal">
                      <span class="input-group-addon form-control ">
                        <i class="fa fa-plus" ></i>
                      </span>
                </div>
          </div>
          <div class="col-md-2">
              <div class="form-group"> 
                  <select  name="gst_type" id="gst_type" onchange="change_gst_status();" required class="form-control no-border-radius">
                      <option value="">Select GST Type</option>
                      <option value="(CGST + SGST)">(CGST + SGST)</option>
                      <option value="IGST">IGST</option>
                      <option value="UTGST">UTGST</option>
                  </select>
              </div>
</div>
          <div class="col-md-2">
              <div class="form-group">
                <!--<label>Invoice No.</label>-->
                <input type="text" name="invoice1" id="invoice" minlength="3"  class="form-control" autocomplete="off" placeholder="Invoice No." required>
              </div>
            </div>
            <!--/span-->
            <div class="col-md-2">
              <div class="form-group">
                <!--<label>Select Date</label>-->
                <input type="text" name="p_date1" id="p_date"  class="form-control" value="" autocomplete="off" placeholder="dd-mm-yyyy" required>
              </div>
            </div>
<!-- Modal for adding vendor, 
Added on 10-Oct-2015 by Deepak Jangir-->

      <div class="form-group col-md-2">
<input type="submit" name="submit_ven" value="Submit" class="btn btn-primary btn-block">
      </div>
                                    
<!--                                    <div class="form-group" style="float:left;margin-left:-10px;">
									<a class="btn btn-info btn-block" data-toggle="modal" data-target="#myModalVen">
									Add New
									</a>
									</div>-->
									
									</form>	
                                                                </DIV>
									
									
									
									<?php
									}
									else {
									?>
<!--									<div class="form-group col-xs-3">
									<button class="btn btn-primary btn-block" data-toggle="modal" data-target="#myModal">
									Add Product/Service Details
									</button>
									</div>-->
									<?php
									}
									?>
			    					</div>
 
<?php // if($_POST['userid']!='') { ?>									
<!-- Modal Ends -->
<div class="col-md-12">
    <form role="form" method="post" action="purchase_add.php?p=1">
                <?php
            if($_POST['userid']!='')
            { ?>
			    			<div class="form-group col-md-3">
                                                    <label>Vendor Name</label> 
                                                    <input type="text" id="selected_cus" value="<?php echo $_POST['userid']; ?>" class="form-control" readonly="true">
                                                </div>
			    			<div class="form-group col-md-3">
                                                    <label>Invoice No</label> 
                                                    <input type="text"  value="<?php echo $_POST['invoice1']; ?>" class="form-control" readonly="true">
                                                </div>
			    			<div class="form-group col-md-3">
                                                    <label>Invoice Date</label> 
                                                    <input type="text"  value="<?php echo $_POST['p_date1']; ?>" class="form-control" readonly="true">
                                                </div>
			    			<div class="form-group col-md-3">
                                                    <label>GST Type</label> 
                                                    <input type="text"  value="<?php echo $_POST['gst_type']; ?>" class="form-control" readonly="true">
                                                </div>
            <?php } ?>
			
			
			<div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Select Customer</label>
								<select name="customer" id="" class="form-control input-sm" onchange="get_order(this.value)">
								<option selected disabled>--Select Customer</option>
								<?php
								
			    $qrytra="select * from customer where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      while($rst = mysql_fetch_assoc($rstr))
      {
		  ?>
         <option value="<?php echo $rst['name']?>"><?php echo $rst['name']?></option>
		  <?php
      
      }
	  ?>
	  </select>
	  </div>
	  </div>
	  
							<div class="col-md-3">
                              <div class="form-group">
                                <label class="control-label">Select Ticket</label>
                                <select name="ticket_id" id="ticket_no" class="form-control input-sm" required>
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
function get_order(pat2)
{
   // var pat2 = document.getElementById("selected_cus").value;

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
                                       <input type="hidden" name="invoice1" value="<?php echo $_POST['invoice1'];?>">
                                                                            <input type="hidden" name="p_date1" value="<?php echo $_POST['p_date1'];?>">
									<input type="hidden" name="userid" value="<?php echo $_POST['userid']; ?>">
									<input type="hidden" name="gst_type" value="<?php echo $gst_type; ?>">
									<input type="hidden" name="category" value="">
                                                                                <select name="s_type" id="s_type"  onchange="change_inv_type();" class="form-control input-sm" required><option value="">-- Select Purchase Type --</option>
										<option value="Product">Product</option>
										<option value="Service">Service</option>
									</select>
			    					</div>
								<div class="form-group col-md-3">
									<label>Select Category</label>
			    						<select name="category" id="category" class="form-control input-sm" onchange="showCategory(this.value)" required><option value="">-- Select Category --</option>
										<?php// echo $cat; ?>
										</select>
									
			    					</div>
								
								 <div class="form-group col-md-3">
										<div id="product1">
										<label>Select Product/Service</label>
										<select name="product" id="product" class="form-control input-sm" required>
                                                                                    <option value="">-- Select Product/Service --</option>
                                                                                </select>
										
										</div>
										
			    					</div>  
									
									
									<div class="form-group col-md-3">
                                                                    <label>Description</label>
                                                                    <input type="text"   name="description" id="description" class="form-control input-sm" autocomplete="off" placeholder="Description" >
                                                                </div>
                                                                <div class="form-group col-md-3">
                                                                    <label>Total Units</label>
                                                                    <input type="number" step="0.0001" name="unit" id="unit" class="form-control input-sm" autocomplete="off" placeholder="Total Units" onkeyup="add();divide();" required>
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
                                                                    <?php
									if($_POST['userid']=='')
									{
                                                                        echo '<span class="btn blue no-border-radius" onclick="add_product_msg();">Add Product</span>';  
                                                                        }
                                                                        else{
                                                                          echo '<input type="submit" name="submit_pre" value="Add Product" class="btn blue no-border-radius">';  
                                                                        }
                                                                    ?>
                                                
                                                <input type="reset" name="reset" value="Reset" class="btn blue no-border-radius">
							</div>
									
								 
							</div>
			    		</form>
</div>	
<div class="col-md-12">
    <table style="width: 100%;">
     <?php               
 $total=0;
  $qry_pre="select * from purchase_pre where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$_POST['userid']."'";
$rs_pre=mysql_query($qry_pre) or die(mysql_error($db));
if($_POST['gst_type'] == 'IGST')
{
//    echo "Testtest";
  echo "<tr style='border-bottom:1px solid grey;'><th style='text-align:left;width:22%'>Product/Service</th><th style='text-align:left;width:5%'>Ticket ID</th><th style='text-align:left;width:20%'>Account Name</th>"
    . "<th style='text-align:center;width:13%'>Description</th><th style='text-align:center;width:13%'>Rate</th><th style='text-align:center;width:13%'>Unit</th>"
    . "<th style='text-align:center;width:18%'>Price</th><th style='text-align:center;width:10%'>IGST %</th>"
    . "<th style='text-align:center;width:14%'>IGST</th><th style='text-align:center;width:10%'>Delete</th></tr>";
   while($row_pre=mysql_fetch_array($rs_pre))
    { 
        $total +=$row_pre['amt'];
        $igst_amt +=$row_pre['igst_amt'];
        echo "<form method='post' action='purchase_add.php'>";
       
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
         <input type="hidden" name="invoice1" value="<?php echo $_POST['invoice1'];?>">
        <input type="hidden" name="p_date1" value="<?php echo $_POST['p_date1'];?>">
        <input type="hidden" name="userid" value="<?php echo $_POST['userid']; ?>">
        <input type="hidden" name="gst_type" value="<?php echo $_POST['gst_type']; ?>">
        <?php
                echo "<input type='hidden' name='userid' value='".$_POST['userid']."'><input type='hidden' name='dlt_id' value=".$row_pre['sno']." /><input type='submit' name='dlt_trans' value='Delete' /></td>"
                . "</tr></form>";
   }
    echo "<tr><td colspan='3'>Total</td><td style='text-align:center;'>".$total."</td><td>&nbsp;</td>"
        . "<td style='text-align:center;'>".$igst_amt."</td>" 
        . "<td>&nbsp;</td>" 
        . "</tr>";
       $net_pay = $igst_amt+$total;
       echo "<tr><td colspan='6' style='text-align:right'><b>Total Amount After Tax</b></td>"
               . "<td style='text-align:center;'>".$net_pay."</td>" 
               . "</tr>";
  
}
elseif($_POST['gst_type'] == 'UTGST'){
    echo "<tr style='border-bottom:1px solid grey;'><th style='text-align:left;width:22%'>Product/Service</th><th style='text-align:left;width:5%'>Ticket ID</th><th style='text-align:left;width:20%'>Account Name</th>"
    . "<th style='text-align:center;width:13%'>Description</th><th style='text-align:center;width:13%'>Rate</th><th style='text-align:center;width:13%'>Unit</th>"
    . "<th style='text-align:center;width:18%'>Price</th><th style='text-align:center;width:10%'>UTGST %</th>"
    . "<th style='text-align:center;width:14%'>UTGST</th><th style='text-align:center;width:10%'>Delete</th></tr>";
    while($row_pre=mysql_fetch_array($rs_pre))
    { 
         $total +=$row_pre['amt'];
          $utgst_amt +=$row_pre['utgst_amt'];
        echo "<form method='post' action='purchase_add.php'>"
        . "<tr style='border-bottom:1px solid grey;'><td style='text-align:left;'>".$row_pre['service']."</td>"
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
         <input type="hidden" name="invoice1" value="<?php echo $_POST['invoice1'];?>">
        <input type="hidden" name="p_date1" value="<?php echo $_POST['p_date1'];?>">
        <input type="hidden" name="userid" value="<?php echo $_POST['userid']; ?>">
        <input type="hidden" name="gst_type" value="<?php echo $_POST['gst_type']; ?>">
        <?php
                echo "<input type='hidden' name='userid' value='".$_POST['userid']."'><input type='hidden' name='dlt_id' value=".$row_pre['sno']." /><input type='submit' name='dlt_trans' value='Delete' /></td>"
                . "</tr></form>";
    }
     echo "<tr><td colspan='3'>Total</td><td style='text-align:center;'>".$total."</td><td>&nbsp;</td>"
               . "<td style='text-align:center;'>".$utgst_amt."</td>"
               . "<td>&nbsp;</td>" 
               . "</tr>";
      $net_pay = $utgst_amt+$total;
       echo "<tr><td colspan='6'  style='text-align:right'><b>Total Amount After Tax</b></td>"
               . "<td style='text-align:center;'>".$net_pay."</td>" 
               . "</tr>";
}
else{    
 echo "<tr style='border-bottom:1px solid grey;'><th style='text-align:left;width:20%'>Product/Service</th><th style='text-align:left;width:5%'>Ticket ID</th><th style='text-align:left;width:20%'>Account Name</th>"
    . "<th style='text-align:center;width:10%'>Description</th><th style='text-align:center;width:10%'>Rate</th><th style='text-align:center;width:10%'>Unit</th>"
    . "<th style='text-align:center;width:10%'>Price</th><th style='text-align:center;width:10%'>CGST %</th>"
    . "<th style='text-align:center;width:10%'>CGST</th><th style='text-align:center;width:10%'>SGST %</th>"
    . "<th style='text-align:center;width:10%'>SGST</th>"
    . "<th style='text-align:center;width:10%'>Delete</th></tr>";   
        while($row_pre=mysql_fetch_array($rs_pre))
       { 
            $total +=$row_pre['amt'];
            $cgst_amt +=$row_pre['cgst_amt'];
            $sgst_amt +=$row_pre['sgst_amt'];
           echo "<form method='post' action='purchase_add.php'>"
           . "<tr style='border-bottom:1px solid grey;'>
		   <td style='text-align:left;'>".$row_pre['service']."</td>"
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
         <input type="hidden" name="invoice1" value="<?php echo $_POST['invoice1'];?>">
        <input type="hidden" name="p_date1" value="<?php echo $_POST['p_date1'];?>">
        <input type="hidden" name="userid" value="<?php echo $_POST['userid']; ?>">
        <input type="hidden" name="gst_type" value="<?php echo $_POST['gst_type']; ?>">
        <?php
                echo "<input type='hidden' name='userid' value='".$_POST['userid']."'><input type='hidden' name='dlt_id' value=".$row_pre['sno']." /><input type='submit' name='dlt_trans' value='Delete' /></td>"
                . "</tr></form>";
       }
       echo "<tr><td colspan='3'>Total</td><td style='text-align:center;'>".$total."</td><td>&nbsp;</td>"
               . "<td style='text-align:center;'>".$cgst_amt."</td>"
               . "<td>&nbsp;</td>"
               . "<td style='text-align:center;'>".$sgst_amt."</td>"
               . "<td>&nbsp;</td>" 
               . "</tr>";
       $net_pay = $sgst_amt+$cgst_amt+$total;
       echo "<tr><td colspan='8'  style='text-align:right'><b>Total Amount After Tax</b></td>"
               . "<td style='text-align:center;'>".$net_pay."</td>" 
               . "</tr>";
}



?>
</table>   
</div>
  </div>
                        <!--</form>-->
                        <!-- END FORM-->
                      </div>
                    </div>
                  </div>
                </div>
 <div class="col-md-12">
                        <div class="portlet box yellow">
<!--                            <div class="portlet-title">
                              <div class="caption">
                                <i class="fa fa-gift"></i>Add Purchase Bill
                              </div>
                            </div>-->
                            <div class="portlet-body form">
                                <div class="row">
                                    <div class="col-md-12">
                                         <form method="post" action="purchase_add.php?p=1" class="horizontal-form">
                          <div class="form-body">
                              <!--<div class="row" style="padding-top: 50px;">-->
                               
                             <?php
                                        $qry_amt="select sum(amt) as amt from purchase_pre where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$_POST['userid']."'";
                                        $rs_amt=mysql_query($qry_amt,$db) or die(mysql_error($db));
                                        $row_amt=mysql_fetch_array($rs_amt);
                                        $total_amt=$row_amt['amt'];
                            ?>
                              <div class="col-md-6">
                              <div class="form-group">
                                <label>Remarks:</label>
                                <input type="text" name="remark" class="form-control" value="" >
                              </div>
                            </div>
                              <div class="clearfix"></div>
                            <div class="form-actions right" style="text-align:right;"> 
                                <input type="hidden" name="amt" value="<?php echo $total_amt; ?>">
                                <?php
                                    if($gst_type =='IGST')
                                    {
                                      $qry_tax_amt="select sum(igst_amt) as tax_amt from purchase_pre where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$_POST['userid']."'";
                                    }
                                    elseif($gst_type=='UTGST')
                                    {
                                      $qry_tax_amt="select sum(utgst_amt) as tax_amt from purchase_pre where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$_POST['userid']."'";
                                    }
                                    else{
                                        $qry_tax_amt="select sum(cgst_amt)+sum(sgst_amt) as tax_amt from purchase_pre where session_id='".$session_id."' and maxid='".$maxid."' and vendor='".$_POST['userid']."'";
                                    }

                                     $rs_tax_amt=mysql_query($qry_tax_amt,$db) or die(mysql_error($db));
                                     $row_tax_amt=mysql_fetch_array($rs_tax_amt);
                                     $total_tax_amt=$row_tax_amt['tax_amt'];
                                    ?>
                                <input type="hidden" name="samt" value="<?php echo $total_tax_amt; ?>">
                                <input type="hidden" name="price" value="<?php echo $total_tax_amt+$total_amt; ?>">
<!--                                <input type="hidden" name="remark" value="">-->
                                <input type="hidden" name="gst_type" value="<?php echo $gst_type; ?>">
                                <input type="hidden" name="userid" value="<?php echo $_POST['userid']; ?>">
                                <input type="hidden" name="invoice" value="<?php echo $_POST['invoice1'];?>">
                                <input type="hidden" name="p_date" value="<?php echo $_POST['p_date1'];?>">
                                <?php if($total_amt >0) {?>
                                <button type="submit" name="submit" class="btn blue no-border-radius">Add Purchase</button>
                                <?php } else { echo '<span class="btn blue no-border-radius" onclick="add_product_msg1();">Add Purchase</span>';   }?>
                                <button type="reset" class="btn default no-border-radius">Reset</button>
                            </div>
                          </div>
                        </form> 
                                    </div>
                            </div>
                        </div>
                    </div>
                              
            </div>
<?php // } ?>
                        
                   
          </div>
        </section>
        <!--END TAB INFO-->
      </div>
	  
	  <!-- Modal for add new vendor start
Added on 10-Oct-2015 by Deepak Jangir-->
<div class="modal fade" id="myModalVen" tabindex="-1" role="dialog" aria-labelledby="myModalVen" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title" id="myModalLabel">Add New Vendor</h4>
      </div>
      <div class="modal-body">
        <!-- form code starts -->
		
		<div class="panel-body">
			    		<form role="form" method="post" action="purchase_add.php?p=1">
			    			
									<div class="row">
			    					<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
									<label>Company Name</label>
			                <input type="text" name="name" id="name" value="<?php echo $_POST['name']; ?>" class="form-control" placeholder="Company Name" required>
			    					</div>
									
									<div class="form-group col-xs-5 col-sm-5 col-md-5">
									<label>Contact Person Name</label>
			    						<input type="text" name="userid1" value="<?php echo $_POST['userid1']; ?>" class="form-control" placeholder="Contact Person Name" required>
			    					</div>
																		
			    					</div>
									
									<div class="row">
									<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
									<label>Mobile No</label>
			    						<input type="text" name="contact" id="contact" value="<?php echo $_POST['contact']; ?>" class="form-control" placeholder="Mobile No" required>
			    					</div>
									
									
									 <div class="form-group col-xs-5 col-sm-5 col-md-5">
										<label>Email Address</label>
			    				<input type="email" name="email" id="email" value="<?php echo $_POST['email']; ?>" class="form-control" placeholder="Email Address" required>
			    					</div> 
			    					</div> 
								
							<div class="row">
							<div class="form-group col-xs-3 col-md-offset-3">			    			
			    			<input type="submit" name="submit_venAdd" value="Submit" class="btn btn-primary btn-block">
							</div>
								
								<div class="form-group col-xs-3">
			    			<input type="reset" name="reset" value="Reset" class="btn btn-default btn-block">	
							</div>
							</div>
			    		</form>
			    	</div>
		
		<!--form code ends-->
		
				
      </div>
      <div class="modal-footer">
        
      </div>
    </div>
  </div>
</div>
									
<!-- Modal for add new vendor end-->

	  
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
  <script>
      function add_product_msg()
      {
          alert("Please Submit Vender Details Frist");
      }
      function add_product_msg1()
      {
          alert("Please Add Product/Service Details");
      }
      </script>
<?php
} //end of check login if condition
?>