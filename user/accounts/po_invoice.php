<?php 
include_once('chklogin.php');
//echo $val;
if ($val == 1) {
//if ($val == $val) {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Invoice Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     

  
include_once('../menu/check_free_ac.php');
//if ($val == 1) {

    ?>

    <?php
   if (isset($_POST['invoicepage']))
         {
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
 $queryck="select * from po_invoice where company= '".$_SESSION['company']."' and invoice_cat='sales' and invoice_no='".$nid."'";
//$queryck="select * from invoice where company= '".$_SESSION['company']."' and invoice_no='".$nid."' and invoice_to<>'CASH'";
$rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
$num=  mysql_num_rows($rstrans); 
  if ($num==0){ 
           
            $session_id=session_id();
            $qry_maxid="select max(sno) as maxid from po_sales";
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

$rowdata = "";
$i = 1;       //-- intializing 
while($i <= $rno) //-- Condition
{                       //---S.No.  Particulars Tax Unit Price Quantity  Net Value Tax Amnt Amount(INR)
  $inv_particulars = "inv_particulars"."$i" ;
  $inv_hsn = "hsn_number"."$i" ;
  $inv_tax = "inv_tax"."$i" ;
  $inv_rate = "inv_rate"."$i" ;
  $inv_quantity = "inv_quantity"."$i" ;
  $inv_netvalue = $_POST[$inv_rate] * $_POST[$inv_quantity]; //- Net Value 
  $inv_nettax = "inv_nettax"."$i" ;
  $inv_discount = "inv_discount"."$i" ;
        $inv_dis_amt = $_POST[$inv_discount]*$inv_netvalue/100;
  $inv_total = "inv_total"."$i";
  $inv_description = "inv_description"."$i" ;
  $invamount = $inv_netvalue + $_POST[$inv_nettax] ;  // - Amount value
  
        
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
            $qry_sales_pre="insert into po_pre(customer,hsn,s_type,service,category,description,rate,unit,amt,igst,igst_amt,dis_prsnt,dis_amt,maxid,session_id,company_id)values('".$_POST['userid']."','".$_POST[$inv_hsn]."','".$_POST['inv_type']."','".$_POST[$inv_particulars]."','".$category."','".$_POST[$inv_description]."','".$_POST[$inv_rate]."','".$_POST[$inv_quantity]."','".$inv_netvalue."','".$_POST[$inv_tax]."','".$_POST[$inv_nettax]."','".$_POST[$inv_discount]."','".$inv_dis_amt."','".$maxid."','".$session_id."','".$_SESSION['company_id']."')";
            $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db)); 
        }
        elseif($gst_type == 'UTGST')
        {
             $qry_sales_pre="insert into po_pre(customer,hsn,s_type,service,category,description,rate,unit,amt,utgst,utgst_amt,dis_prsnt,dis_amt,maxid,session_id,company_id)values('".$_POST['userid']."','".$_POST[$inv_hsn]."','".$_POST['inv_type']."','".$_POST[$inv_particulars]."','".$category."','".$_POST[$inv_description]."','".$_POST[$inv_rate]."','".$_POST[$inv_quantity]."','".$inv_netvalue."','".$_POST[$inv_tax]."','".$_POST[$inv_nettax]."','".$_POST[$inv_discount]."','".$inv_dis_amt."','".$maxid."','".$session_id."','".$_SESSION['company_id']."')";
            $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
             
         }
        else{
            $sgst =  $cgst = $_POST[$inv_tax]/2; 
            $sgst_amt =  $cgst_amt = $_POST[$inv_nettax]/2;   
           $qry_sales_pre="insert into po_pre"
                    . "(customer,hsn,s_type,service,category,description,rate,unit,amt,cgst,cgst_amt,sgst,sgst_amt,dis_prsnt,dis_amt,maxid,session_id,company_id)"
                    . "values('".$_POST['userid']."','".$_POST[$inv_hsn]."','".$_POST['inv_type']."','".$_POST[$inv_particulars]."','".$category."','".$_POST[$inv_description]."','".$_POST[$inv_rate]."','".$_POST[$inv_quantity]."','".$inv_netvalue."',"
                    . "'".$cgst."','".$cgst_amt."',"
                    . "'".$sgst."','".$sgst_amt."',"
                    . "'".$_POST[$inv_discount]."','".$inv_dis_amt."','".$maxid."','".$session_id."','".$_SESSION['company_id']."')";
            $rs_sales_pre=mysql_query($qry_sales_pre, $db) or die (mysql_error($db));
                    
    
        }
           
        /*************************************
        * END insert data into sales_pre & sales_pre_tmp
        *************************************/     
        
  
  $inv_cGrossTotal += $inv_netvalue;
  $inv_cVatstax    +=  $_POST[$inv_nettax];
  $inv_cnvDiscount += ($inv_netvalue * $_POST[$inv_discount])/100 ;
  $inv_cTotal     = $inv_cGrossTotal + $inv_cVatstax - $inv_cnvDiscount + $inv_cCredit;
        $amt = $inv_cGrossTotal + $inv_cVatstax - $inv_cnvDiscount;
  $i++;
  

}
            
        //check no of rows for this transaction in sales_pre table
  $qry_num="select count(*) as num_row,s_type from po_pre where session_id='".$session_id."' and maxid='".$maxid."' and customer='".$_POST['userid']."'";
  $rs_num=mysql_query($qry_num,$db) or die(mysql_error($db));
  $row_num=mysql_fetch_array($rs_num);
  $num_row=$row_num['num_row'];    
    $s_type =   $row_num['s_type'];      
  if($num_row==1)
   {
  $qry_details="select * from po_pre where session_id='".$session_id."' and maxid='".$maxid."' and customer='".$_POST['userid']."'";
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
    $query1="insert into po_sales (customer,s_type,gst_type,service,invoice,p_date,due_date,rate,unit,amt,percent,samt,total,od,status,remark,description,inv_dis_pr,inv_dis,company,category,maxid,session_id) "
            . "values ('".mysql_real_escape_string($_POST['userid'])."','".$s_type."','".$gst_type."','".$service."','".trim($_POST['invoice'])."','".$p_date."','".$e_date."' ,'".$rate."','".$unit."','".$inv_cGrossTotal."' ,'".$tax_prsnt."','".$inv_cVatstax."','".$amt."','".$amt."',
    'Pending' ,'".mysql_real_escape_string($_POST['remark'])."','".mysql_real_escape_string($description)."','".$inv_dis_pr."','".$inv_cnvDiscount."','".$_SESSION['company']."','".$category."','".$maxid."','".$session_id."')";
    $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
    
    $qrytrans3p="select max(sno) as sid from po_sales where company='".$_SESSION['company']."'";
    $result3p=  mysql_query($qrytrans3p); 
    while($row3p = mysql_fetch_array($result3p))
    {
    $sid = $row3p['sid'];
    }
     
         

               /******************************
                *BEGIN Invoice table insert
                ******************************/ 
                $qrytra1="select email,address from customer where name='".$_POST['userid']."' and company='".$_SESSION['company']."'";
      $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
      $rst1 = mysql_fetch_array($rstr1);
                $mode = implode(" / ", $_POST['check_list1']);

$query3 = "insert into po_invoice (invoice_no,sales_id,invoice_type,invoice_to,inv_note,s_date,due_date,purchase_no,order_by,company) values ('".$nid."','".$sid."','".$_POST['inv_type']."','".$_POST['userid']."','".mysql_real_escape_string($_POST['inv_note'])."','".$p_date."','".$e_date."','".$_POST['inv_orderno']."','".$_POST['inv_orderby']."','".$_SESSION['company']."')";
    $rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));

$query4 = "update po_invoice set invoice_cat='sales', amt='".$inv_cGrossTotal."',samt='".$inv_cVatstax."',credit=0,inv_note='".mysql_real_escape_string($_POST['inv_note'])."',total='".$_POST['grandTotalCal']."',inwords='".$_POST['dddd']."',mode='".$mode."',e_note='".mysql_real_escape_string($_POST['e_note'])."',e_cc='".$_POST['e_cc']."' where `invoice_no`='".$nid."' and company='".$_SESSION['company']."'";
//$query4 = "update invoice set amt='".$inv_cGrossTotal."',samt='".$inv_cVatstax."',credit=0,inv_note='".mysql_real_escape_string($_POST['inv_note'])."',total='".$_POST['grandTotalCal']."',inwords='".$_POST['dddd']."',mode='".$mode."',e_note='".mysql_real_escape_string($_POST['e_note'])."',e_cc='".$_POST['e_cc']."' where `invoice_no`='".$nid."' and invoice_to<>'CASH' and company='".$_SESSION['company']."'";
    $rstrans4 = mysql_query($query4, $db) or die (mysql_error($db));
                
                /******************************
                *END Invoice table insert
                ******************************/ 
}
        
        visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Invoice Page/Invoice Added ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);   
             print'<script>alert ("Proforma Invoice Generated successfully");window.location="list_po_invoice.php?p=1";</script>';
         }
         else{
             visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Invoice Page/Invoice already Added ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);   
  print'<script>alert ("This Proforma Invoice No already exists");history.back();</script>';  
}
         } 
         else{
             
             visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Proforma Invoice Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     
   }
  

$qry_ser="select * from services where company='".$_SESSION['company']."' order by service";
      $rs_ser = mysql_query($qry_ser) or die (mysql_error($db));
      $ser='';
    while($row_ser = mysql_fetch_assoc($rs_ser))
      {
          $ser.='<option value="'.$row_ser['service'].'">'.$row_ser['service'].'</option>';
    }
          $qry_pro="select * from products where company='".$_SESSION['company']."' order by product";
      $rs_pro = mysql_query($qry_pro) or die (mysql_error($db));
      while($row_pro = mysql_fetch_assoc($rs_pro))
      {
          $ser.='<option value="'.$row_pro['product'].'">'.$row_pro['product'].'</option>';
  }
          
    
//    $qrytra="select * from customer where company='".$_SESSION['company']."'";
   $qrytra="select * from vendor where company='".$_SESSION['company']."' order by name";
//    $qrytra="select * from customer where company='".$_SESSION['company']."' and name<>'CASH' order by name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $cus='';
    $id='';
    $cus.='<option value="CASH">CASH</option>';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>'; 
      $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
      }
    
        $qry_company="select * from user where level='admin' and company='".$_SESSION['company']."'";
      $rs_company = mysql_query($qry_company) or die (mysql_error($db));
      $row_company = mysql_fetch_array($rs_company);
  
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
                                print'<script>alert ("Vendor successfully added");window.location="po_invoice.php?p=1";</script>';  
                        }
                        else
                        {                               
                            print'<script>alert ("This email is already exists, use another email");window.location="po_invoice.php?p=1";</script>';  
//                            print "This email is already exists, use another email.";  
                        }	
                }
                else
                {
//                        print "Vendor already exists"; 
                        print'<script>alert ("Vendor already exists");window.location="po_invoice.php";</script>'; 
                }    
                }
//  ------------------------------Insert Customer Code------------------------------
   if (isset($_POST['new_customer']))
                {
                $queryck="select * from customer where name= '".mysql_real_escape_string($_POST['ename'])."' and company_id='".$_SESSION['company_id']."'";
                $rstrans = $conn->query($queryck);
                $num=  $rstrans->num_rows;

                if ($num==0 && $_POST['ename']!='' && $_POST['ename']!=' ')
                {	 

                         $qry_email="select * from customer where email='".$_POST['e_email']."'";
                        $rs_email=$conn->query($qry_email);
                         $num_email=$rs_email->num_rows;
                        if($num_email==0)
                        {

                          $query1="insert into customer (name,userid,contact,email,gst,
                            tin,address,pan,company,company_id) 
                        values ('".mysql_real_escape_string($_POST['ename'])."','".mysql_real_escape_string($_POST['name'])."',
                                '".mysql_real_escape_string($_POST['phone'])."' ,'".mysql_real_escape_string($_POST['e_email'])."' ,"
                            . "'".mysql_real_escape_string($_POST['gst_no'])."' ,"
                                  . "'".mysql_real_escape_string($_POST['tin_no'])."' ,"
                                  . "'".mysql_real_escape_string($_POST['address'])."' ,"
                                . "'".mysql_real_escape_string($_POST['pan_no'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";

                                        $conn->query($query1);
                                visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Invoice/Add customers/customers Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
//                                print "Vendor successfully added"; 
                               print'<script>alert ("Customer successfully added");window.location="po_invoice.php?p=1";</script>';  
                        }
                        else
                        {                               
                           print'<script>alert ("This email is already exists, use another email");window.location="po_invoice.php?p=1";</script>';  
//                            print "This email is already exists, use another email.";  
                        }	
                }
                else
                {
//                        print "Vendor already exists"; 
                       print'<script>alert ("Customer already exists");window.location="po_invoice.php?p=1";</script>'; 
                }    
                }
//  ------------------------------Insert Customer Code------------------------------

//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar.php");  /* ---------- */
//==============================================================// 
  $po_inv_link ='../../common/accounts/po_invoice.php';
  include $po_inv_link;
  
  include_once("footer.php");
  
} //end of check login if condition
?>
<!---------------------------------------Start Add New Vendor--------------------------->
        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
 <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header cus-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                      <h4 class="modal-title" id="myModalLabel">Register New Vendor </h4>
                    </div>
                    <div class="modal-body mart15">
                       <form class="form-horizontal" action="po_invoice.php" method="post"><!----------- STARTS : ADD VENDOR FORM ----------->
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
<script type="text/javascript">
//    -------------------------get HSN
function get_hsn(obj)
{
   var pat = $(obj).val();
   var pat2 = '#'+$(obj).data('id');
//    alert(pat2+''+pat);
    $.post('get_hsn.php', {id:pat}, function(result){            
            $(pat2).val(result);
//            alert(result); 
//             window.location=document.URL;
            
        });
}
    
    
  //-------------- CHANGE AMOUNT MONEY NUMBER INTO WORDS FUNCTION  -----------------------------------------
  var sampleValue =0;
  function test_skill() {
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
    document.getElementById('dddd').value=finalWord;
}
   function overAllGrand ()         //- function to calculate Grand total 
   {
    var rowfinalCounter = 0;
      var rowfinalCounter = $('#addedRows tr').length-2; //--Calculatin exact rows after being added
      var start = 1;
      var allTotal = 0;
      for(start ; start <= rowfinalCounter; start++)
    { 
       allTotal += parseFloat($("#inv_total" + start).val());//parseFloat($("#inv_total" + start).val());
    }
    $("#grandTotalCal").val(allTotal.toFixed(2));

   
   }
 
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
